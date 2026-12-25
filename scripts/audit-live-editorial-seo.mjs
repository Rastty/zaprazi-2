/**
 * Read-only browser audit of key decision/resource URLs and homepage.
 * Produces a diagnostic report, never changes content/merchant data.
 * Requires Chrome plus puppeteer-core (installed only by GitHub workflow).
 */
import { accessSync, constants } from "node:fs";
import { fileURLToPath } from "node:url";
import { resolve } from "node:path";
import puppeteer from "puppeteer-core";
import { requiredDecisionPaths } from "./audit-public-sitemap.mjs";
import { liveVerifiedProblemPaths } from "./lib/live-verified-problem-paths.mjs";
import { summarizeEditorialPages } from "./lib/editorial-seo-rules.mjs";
import {allowGuarded503Request,recoverGuardedBrowser503} from "./lib/public-origin-503.mjs";
import { publicEditorialReport,publicEditorialBrowserFailure } from "./lib/public-editorial-report.mjs";
import { yoastHttpsGraphErrors } from "./lib/yoast-https-graph.mjs";
import { isSafeMainFrameNavigation } from "./lib/internal-link-health.mjs";

const base="https://zaprazi.cz";
// All current decision/problem URLs, including the newest bed-rise guide, exactly once.
const paths=["/",...new Set([...requiredDecisionPaths,...liveVerifiedProblemPaths])];
const chrome=[process.env.CHROME_BIN,"/usr/bin/google-chrome","/usr/bin/chromium"].filter(Boolean)
  .find(path => {try {accessSync(path,constants.X_OK);return true;}catch{return false;}});
if(!chrome)throw new Error("Chrome/Chromium required for public DOM audit");

const browser=await puppeteer.launch({executablePath:chrome,headless:true,
  args:["--no-sandbox","--disable-setuid-sandbox","--disable-dev-shm-usage"]});
// Puppeteer follows HTTP redirects by default. Never let an unexpected
// redirect send this public audit to an external host, a click endpoint,
// a different document or a URL with potentially private query parameters.
// The same exact-navigation guard is used by the live internal-link audit.
async function lockEditorialMainFrame(page,path){
  await page.setRequestInterception(true);
  page.on("request",request=>{
    if(!allowGuarded503Request(page,request)){void request.abort("blockedbyclient").catch(()=>{});return;}
    const allowed=!request.isNavigationRequest() ||
      request.frame()!==page.mainFrame() ||
      isSafeMainFrameNavigation(request.url(),path);
    (allowed?request.continue():request.abort("blockedbyclient")).catch(()=>{});
  });
}
const observed=[];
try{
  for(const path of paths){
    const page=await browser.newPage();
    let httpStatus=null,stage="setup";
    try{
      await page.setViewport({width:390,height:844,deviceScaleFactor:1});
      await page.setDefaultTimeout(12000);
      // Passive diagnostics for the exact public main-frame response only.
      page.on("response",response=>{
        try{
          const request=response.request();
          if(request.isNavigationRequest()&&request.frame()===page.mainFrame()&&response.url()===base+path)
            httpStatus=response.status();
        }catch{/* Diagnostics cannot alter acceptance. */}
      });
      stage="navigation";
      const response=await (async()=>{
        await lockEditorialMainFrame(page,path);
        const response=await page.goto(base+path,{waitUntil:"domcontentloaded",timeout:25000});
        return recoverGuardedBrowser503(page,base+path,{waitUntil:"domcontentloaded",timeout:25000},response,
          async options=>await page.goto(base+path,options));
      })();
      httpStatus=response?.status()??httpStatus;
      stage="validate_response";
      if(response?.status()!==200 || page.url()!==base+path)
        throw new Error("Source page not exact HTTP 200");
      stage="render";
      const result=await page.evaluate(() => {
        const content=document.querySelector("main");
        const canonicalTags=[...document.querySelectorAll('link[rel~="canonical" i]')];
        const meta=document.querySelector('meta[name="description"]');
        // A second robots meta may silently override an innocent first tag.
        // Audit every directive, not only querySelector's first match.
        const robots=[...document.querySelectorAll('meta[name="robots" i]')]
          .map(tag=>tag.content).join(", ");
        const googlebotRobots=[...document.querySelectorAll('meta[name="googlebot" i]')]
          .map(tag=>tag.content).join(", ");
        const safeHref=a=>{
          try{const u=new URL(a.getAttribute("href"),location.href);
            if(u.hostname!=="zaprazi.cz")return null;
            if(!["https:","http:"].includes(u.protocol))return null;
            if(u.search||u.username||u.password)return null;
            return u.href;
          }catch{return null;}
        };
        return{
          title:document.title,
          h1:[...(content?.querySelectorAll("h1")||[])].map(h=>h.textContent.trim()),
          description:meta?.content||"",
          canonical:canonicalTags[0]?.href||"",
          canonicalCount:canonicalTags.length,
          ogUrl:document.querySelector('meta[property="og:url"]')?.content||"",
          release:document.querySelector('meta[name="zaprazi-release"]')?.content||"",
          robots,
          googlebotRobots,
          ids:[...document.querySelectorAll("[id]")].map(x=>x.id),
          mainWords:(content?.innerText||"").split(/\s+/).filter(Boolean).length,
          mainContentLinks:[...(content?.querySelectorAll("a[href]")||[])]
            .map(safeHref).filter(Boolean),
          mobileOverflow:document.documentElement.scrollWidth-window.innerWidth,
          yoastSchema:document.querySelector("script.yoast-schema-graph")?.textContent || ""
        };
      });
      observed.push({path,status:response?.status(),
        xRobotsTag:response?.headers()?.["x-robots-tag"]||"",...result});
      console.log("PAGE_AUDIT",JSON.stringify({
        path,status:response?.status(),h1:result.h1.length,
        description:result.description.length,canonical_matches:result.canonical===base+path,
        outgoing:result.mainContentLinks.length,mobileOverflow:result.mobileOverflow
      }));
    }catch(error){
      observed.push({path,status:"fetch_error",h1:[],title:"",description:"",
        canonical:"",canonicalCount:0,robots:"",googlebotRobots:"",xRobotsTag:"",ids:[],mainWords:0,mainContentLinks:[],yoastSchema:"",
        error:"navigation_or_render_failure"});
      console.error("PAGE_AUDIT_FAILURE",JSON.stringify(publicEditorialBrowserFailure({path,httpStatus,stage,error})));
    }finally{await page.close();}
  }
}finally{await browser.close();}
const report=summarizeEditorialPages(observed);
for (const page of observed) {
  // Yoast sometimes emitted HTTP og:url alongside an HTTP canonical.
  // Check it separately; absence may be intentional for a specific template.
  if (page.status !== 200 || !page.ogUrl) continue;
  const expected=base+page.path;
  if (page.ogUrl!==expected) {
    report.errors.push({path:page.path,code:"OG_URL_MISMATCH",details:"unexpected_og_url"});
  }
}
// Fail on a mixed-scheme Yoast WebSite graph, even when individual page
// canonical and og:url tags have already been rewritten to HTTPS. Read-only
// verification of actual published HTML, including the latest two guides.
for(const page of observed){
  if(page.status!==200)continue;
  for(const issue of yoastHttpsGraphErrors(page.yoastSchema,page.path,base))
    report.errors.push({path:page.path,...issue});
}
const knownOldCanonical=process.env.ZP_ALLOW_CANONICAL_HTTP_ON_0_8_134==="true" &&
  observed.every(page=>page.release==="0.8.134") &&
  report.errors.every(e=>e.code==="CANONICAL_MISMATCH" &&
    /^http:\/\/zaprazi\.cz\//i.test(e.details));
if(knownOldCanonical && report.errors.length) {
  console.warn("KNOWN_PREDEPLOY_0_8_134_HTTP_CANONICAL",
    "Existing release has HTTP Yoast canonical; fixed by new output filter in 0.8.135.",
    "Count:",report.errors.length);
}
const publicReport=publicEditorialReport(report);
console.log("EDITORIAL_SEO_SUMMARY",JSON.stringify(publicReport.summary));
console.log("EDITORIAL_SEO_PAGES",JSON.stringify(publicReport.pages));
if(report.errors.length && !knownOldCanonical)process.exitCode=1;
