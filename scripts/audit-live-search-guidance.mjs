import {allowGuarded503Request,guardedBrowserGoto503} from "./lib/public-origin-503.mjs";
import {advisorMonitorGet} from "./lib/advisor-monitor-get.mjs";
/**
 * Production browser acceptance for 0.8.146–0.8.148 search rescue.
 * Read-only GET; no form submission, merchant navigation or health answers.
 */
import assert from "node:assert/strict";
import puppeteer from "puppeteer-core";
import { EXPECTED_LIVE_RELEASE } from "./lib/live-release.mjs";
import { requiresPublishedPageScope, assertPublishedPageResults } from "./lib/public-search-scope.mjs";

const origin="https://zaprazi.cz";
const checks=[
  {query:"sprcha",links:[
    "/sprchovaci-zidle-pro-seniory/#poradce-sprchovaci-zidle",
    "/koupelna-a-wc/#poradce-koupelna",
    "/co-zmerit-v-koupelne-pred-vyberem-pomucky/#mereni-sprcha"
  ]},
  {query:"vozík",links:[
    "/invalidni-vozik/",
    "/projede-invalidni-vozik-dvermi/",
    "/invalidni-vozik-na-pojistovnu/"
  ]},
  {query:"polohovací postel",links:[
    "/polohovaci-postel/",
    "/polohovaci-postel-na-pojistovnu/"
  ]},
  {query:"toaletní židle",links:[
    "/toaletni-zidle-pro-seniory/#poradce-toaletni-zidle",
    "/nocni-cesta-z-postele-na-wc/#nocni-audit"
  ]},
  {query:"noční cesta na WC",links:[
    "/nocni-cesta-z-postele-na-wc/#nocni-audit",
    "/toaletni-zidle-pro-seniory/#poradce-toaletni-zidle"
  ]},
  {query:"madlo do vany",links:[
    "/koupelna-a-wc/#poradce-koupelna",
    "/co-zmerit-v-koupelne-pred-vyberem-pomucky/#mereni-vana"
  ],gripSafety:true},
  {query:"madlo do sprchy",links:[
    "/koupelna-a-wc/#poradce-koupelna",
    "/co-zmerit-v-koupelne-pred-vyberem-pomucky/#mereni-sprcha"
  ],gripSafety:true},
  {query:"opora ve sprše",links:[
    "/koupelna-a-wc/#poradce-koupelna",
    "/co-zmerit-v-koupelne-pred-vyberem-pomucky/#mereni-sprcha"
  ],gripSafety:true},
  {query:"sprchovací židle s madly",links:[
    "/sprchovaci-zidle-pro-seniory/#poradce-sprchovaci-zidle",
    "/koupelna-a-wc/#poradce-koupelna",
    "/co-zmerit-v-koupelne-pred-vyberem-pomucky/#mereni-sprcha"
  ]},
  {query:"sedátko do vany s madly",links:[
    "/sedatko-do-vany-pro-seniory/#poradce-sedatko-vana",
    "/co-zmerit-v-koupelne-pred-vyberem-pomucky/#mereni-vana"
  ]},
  {query:"madlo k WC",links:[
    "/madlo-k-wc-pro-seniory/#poradce-opora-wc",
    "/co-zmerit-v-koupelne-pred-vyberem-pomucky/#mereni-wc",
    "/koupelna-a-wc/#poradce-koupelna"
  ]},
  {query:"nástavec na WC",links:[
    "/nastavec-na-wc-pro-seniory/#poradce-nastavec-wc",
    "/co-zmerit-v-koupelne-pred-vyberem-pomucky/#mereni-wc",
    "/koupelna-a-wc/#poradce-koupelna"
  ]},
  {query:"fotovoltaika",links:[],expectNoLegacy:true}
];
const readinessResponse=await advisorMonitorGet(origin+"/wp-json/zaprazi/v1/affiliate-readiness",{
  headers:{Accept:"application/json"},signal:AbortSignal.timeout(30000)});
assert.equal(readinessResponse.status,200,"Production readiness endpoint unavailable");
const readiness=await readinessResponse.json();
assert.equal(readiness.release,EXPECTED_LIVE_RELEASE,"Wrong live theme release");
assert.equal(readiness.integrity,"ok","Partial live release");
assert.equal(readiness.configured_total,25,"Incomplete affiliate configuration");
assert.equal(readiness.slot_total,25,"Unexpected affiliate inventory");
const browser=await puppeteer.launch({executablePath:process.env.CHROME_BIN||"/usr/bin/google-chrome",
  headless:true,args:["--no-sandbox","--disable-dev-shm-usage"]});
const report=[];
try{
  for(const check of checks){
    const page=await browser.newPage();
    await page.setJavaScriptEnabled(false);
    await page.setViewport({width:390,height:844,deviceScaleFactor:1});
    const methods=[],errors=[];
    await page.setRequestInterception(true);
    page.on("request",req=>{
      if(!allowGuarded503Request(page,req)){void req.abort("blockedbyclient").catch(()=>{});return;}
      methods.push(req.method());
      if(req.method()==="GET"&&req.url().startsWith(origin+"/")) req.continue();
      else req.abort();
    });
    page.on("pageerror",e=>errors.push(String(e)));
    try{
      // Browser/URLSearchParams produces correctly encoded Czech multiword input.
      const url=new URL(origin+"/");
      url.searchParams.set("s",check.query);
      const response=await guardedBrowserGoto503(page,url.href,{waitUntil:"domcontentloaded",timeout:30000},async options=>await page.goto(url.href,options));
      assert.equal(response?.status(),200,"Search endpoint failed for "+check.query);
      const data=await page.evaluate(()=>{
        const main=document.querySelector("main");
        const guided=document.querySelector(".zp-search-guidance");
        const old=document.querySelector(".zp-archive-list");
        // Curated decision cards are distinct from the prominent first-guide
        // CTA and the generic "all advisors" navigation added in 0.8.182.
        const links=guided?[...guided.querySelectorAll(".zp-decision-grid .zp-decision-card h3 a[href]")].map(a=>({
          href:a.href,target:a.target||"",rel:a.rel||"",text:a.textContent.trim()})):[];
        const primary=guided?.querySelector(".zp-hero-actions a.zp-btn[href]")?.href||"";
        const allAdvisors=guided?.querySelector(".zp-hero-actions a.zp-text-link[href]")?.href||"";
        return{
          searchLabel:main?.querySelector("h1")?.textContent.trim()||"",
          h1Count:main?.querySelectorAll("h1").length||0,
          release:document.querySelector('meta[name="zaprazi-release"]')?.content,
          integrity:document.querySelector('meta[name="zaprazi-integrity"]')?.content,
          canonical:document.querySelector('link[rel="canonical"]')?.href||"",
          links,primary,allAdvisors,
          guidanceCount:main?.querySelectorAll(".zp-search-guidance").length||0,
          oldExists:!!old,
          oldAfterGuidance:!guided||!old||Boolean(guided.compareDocumentPosition(old)&Node.DOCUMENT_POSITION_FOLLOWING),
          oldCount:old?.querySelectorAll(".zp-archive-card").length||0,
          resultClasses:old?[...old.querySelectorAll("article.zp-archive-card")].map(
            article=>article.getAttribute("class")||""):[],
          pagination:!!main?.querySelector(".zp-pagination"),
          wronglyClaimsNoResults:!!guided&&!!main?.querySelector(".zp-system-empty")&&
            main.querySelector(".zp-system-empty").textContent.includes("Pro tento dotaz jsme nic nenašli.")
        };
      });
      assert.equal(data.release,EXPECTED_LIVE_RELEASE,"Unexpected per-page release");
      assert.equal(data.integrity,"ok","Live search render has partial integrity");
      assert.equal(data.h1Count,1,"Search page must have one H1");
      assert.ok(data.searchLabel.toLowerCase().includes(check.query.toLowerCase()),
        "Search query changed in rendered heading: "+check.query+" -> "+data.searchLabel);
      assert.equal(data.guidanceCount,check.links.length?1:0,
        "Incorrect contextual guidance for "+check.query);
      assert.deepEqual(data.links.map(a=>a.href),check.links.map(x=>origin+x),
        "Search intent must show exact safe curated Advisor links");
      if (check.links.length) {
        assert.equal(data.primary,origin+check.links[0],
          "Prominent first-guide CTA must match the first curated safe route: "+check.query);
        assert.equal(data.allAdvisors,origin+"/#poradce",
          "All-advisors CTA must remain a same-site navigation: "+check.query);
      } else {
        assert.equal(data.primary,"","Unrelated query must not show a first-guide CTA");
        assert.equal(data.allAdvisors,"","Unrelated query must not show curated navigation");
      }
      assert.ok(data.links.every(a=>a.href.startsWith(origin+"/")&&!a.href.includes("?")&&
        !/ehub|awin|merchant|desturl|click\.php|affiliate/i.test(a.href)),
        "Guide must not directly link merchants or echo search terms");
      if(check.gripSafety) {
        const forbidden=[
          "/sedatko-do-vany-pro-seniory/#poradce-sedatko-vana",
          "/sprchovaci-zidle-pro-seniory/#poradce-sprchovaci-zidle",
          "/madlo-k-wc-pro-seniory/#poradce-opora-wc"
        ].map(x=>origin+x);
        assert.ok(data.links.every(a=>!forbidden.includes(a.href)),
          "Searching for shower/bath support cannot substitute a seat or WC bar: "+check.query);
      }
      assert.equal(data.wronglyClaimsNoResults,false,
        "A contextual match must not simultaneously claim nothing was found: "+check.query);
      assert.equal(data.oldAfterGuidance,true,"Search results must remain below guidance");
      // This check is gated on the actual deployed release, not the next
      // Git source version. A predeploy PR can still read older 0.8.246 live.
      if (requiresPublishedPageScope(data.release)) {
        assert.equal(data.resultClasses.length,data.oldCount,
          "Search result DOM must consist of actual archive cards");
        assertPublishedPageResults(data.resultClasses);
      }
      // After retiring 4,359 unrelated legacy posts, empty archive results are intentional.
      // Never require the old off-topic search hits to remain merely for QA compatibility.
      if(check.expectNoLegacy)assert.equal(data.oldCount,0,
        "Retired off-topic archives must not reappear for "+check.query);
      assert.deepEqual(errors,[],"Search produced runtime JS errors");
      assert.ok(methods.every(method=>method==="GET"),"Browser must never submit search form");
      report.push({query:check.query,guided:data.links.length,legacyResults:data.oldCount,
        oldResultsPreserved:data.oldAfterGuidance});
    }finally{await page.close();}
  }
  console.log("LIVE_SEARCH_GUIDANCE",JSON.stringify({release:readiness.release,
    integrity:readiness.integrity,affiliate_slots:readiness.configured_total,
    queries:report,post_requests:0,merchant_clicks:0}));
}finally{await browser.close();}
