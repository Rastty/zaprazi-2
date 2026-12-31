#!/usr/bin/env node
/**
 * Exact read-only 0.8.205 postdeploy SEO check.
 * Proves contextual homepage links, ALL source-declared material Yoast
 * lastmod signals and the live 0.8.211+ bed first answer. A predeploy PR can
 * check the exact vetted 0.8.214 baseline for source 0.8.215. The audit is
 * read-only: no URLs are submitted to Google, and raw HTML/XML is not logged.
 */
import "./lib/identify-public-checks.mjs";
import {pathToFileURL} from "node:url";
import {readFileSync} from "node:fs";
import {SOURCE_THEME_RELEASE} from "./lib/live-release.mjs";

const ORIGIN="https://zaprazi.cz";
/**
 * Bound public SEO acceptance to the SAME canonical source-of-truth list
 * actually used by WordPress/Yoast; never silently omit new material pages.
 * Fail closed on unrecognized PHP structure, duplicate slugs, dates or paths.
 * Extract only static curated literals; no PHP execution or remote input.
 */
export function materialLastmodDates(source) {
  if(typeof source!=="string")throw Error("SITEMAP_SOURCE_UNAVAILABLE");
  const block=source.match(/function\s+zaprazi_2_material_sitemap_page_dates\(\)\s*\{\s*return\s+array\(([\s\S]*?)\);\s*\}/);
  if(!block)throw Error("SITEMAP_MATERIAL_DATE_DECLARATION_MISSING");
  const raw=block[1].replace(/\/\*[\s\S]*?\*\/|\/\/[^\n]*/g,"");
  const lines=raw.split("\n").map(x=>x.trim()).filter(Boolean);
  const dates={};
  for(const line of lines){
    const found=line.match(/^'([a-z0-9]+(?:-[a-z0-9]+)*)'\s*=>\s*'(\d{4}-\d{2}-\d{2})T00:00:00\+00:00',?$/);
    if(!found)throw Error("SITEMAP_MATERIAL_DATE_ENTRY_INVALID");
    const [_,slug,date]=found;
    if(Object.hasOwn(dates,"/"+slug+"/"))throw Error("SITEMAP_MATERIAL_DATE_DUPLICATE");
    if(!Number.isFinite(Date.parse(date+"T00:00:00.000Z"))||
       new Date(date+"T00:00:00.000Z").toISOString().slice(0,10)!==date)
      throw Error("SITEMAP_MATERIAL_DATE_INVALID");
    dates["/"+slug+"/"]=date;
  }
  if(lines.length<7||lines.length>53)throw Error("SITEMAP_MATERIAL_DATE_COUNT_INVALID");
  return Object.freeze(dates);
}
export const SOURCE_DATES=materialLastmodDates(
  readFileSync(new URL("../src/seo/https-sitemaps.php",import.meta.url),"utf8")
);
// The new wheelchair reimbursement article revision is NOT deployed in 0.8.267.
// Keep its new material date out of EVERY independently accepted historical map.
export const PREDEPLOY_267_MATERIAL_DATES=Object.freeze(Object.fromEntries(
  Object.entries(SOURCE_DATES).filter(([path])=>path!=="/invalidni-vozik-na-pojistovnu/")
));
// Exact accepted 0.8.266 dates before car and ePoukaz editorial changes.
export const PREDEPLOY_266_MATERIAL_DATES=Object.freeze(Object.fromEntries(Object.entries(PREDEPLOY_267_MATERIAL_DATES).filter(([path])=>path!=="/nastupovani-seniora-do-auta/").map(([path,date])=>[path,path==="/choditko-na-pojistovnu/"?"2026-11-27":date])));
// Exact accepted 0.8.265 dates before the family walker-refusal revision.
export const PREDEPLOY_265_MATERIAL_DATES=Object.freeze({...PREDEPLOY_266_MATERIAL_DATES,"/senior-odmita-choditko/":"2026-11-30"});
// Exact accepted 0.8.264 dates before five bathroom editorial revisions.
export const PREDEPLOY_264_MATERIAL_DATES=Object.freeze(Object.fromEntries(
  Object.entries(PREDEPLOY_265_MATERIAL_DATES).filter(([path])=>path!=="/sprchova-zidle-maly-kout-80x80/").map(([path,date])=>[path,["/sprchovaci-zidle-pro-seniory/","/nastavec-na-wc-pro-seniory/","/madlo-k-wc-pro-seniory/","/sedatko-do-vany-pro-seniory/"].includes(path)?"2026-11-29":date])
));
export const PREDEPLOY_263_MATERIAL_DATES=Object.freeze({...PREDEPLOY_264_MATERIAL_DATES,"/pujceni-choditka/":"2026-11-29","/prahy-pro-choditko-a-vozik/":"2026-11-29","/najezdova-rampa-na-jeden-schod/":"2026-11-29"});
export const PREDEPLOY_262_MATERIAL_DATES=Object.freeze({...PREDEPLOY_263_MATERIAL_DATES,"/choditka-pro-seniory/":"2026-11-30","/choditko-do-bytu-pro-seniory/":"2026-11-29","/rollator-pro-seniory/":"2026-11-29","/co-zmerit-pred-vyberem-choditka/":"2026-11-16"});
export const PREDEPLOY_261_MATERIAL_DATES=Object.freeze({...PREDEPLOY_262_MATERIAL_DATES,"/choditka-pro-seniory/":"2026-11-17"});
// Exact 0.8.260 predecessor, before the unused-walker material revision.
export const PREDEPLOY_260_MATERIAL_DATES=Object.freeze(Object.fromEntries(
  Object.entries(PREDEPLOY_261_MATERIAL_DATES).filter(([path])=>path!=="/senior-odmita-choditko/")
));
// Exact observed 0.8.258 material baseline; seven new URLs and two revised dates belong only to 0.8.259.
export const PREDEPLOY_258_MATERIAL_DATES=Object.freeze(Object.fromEntries(
  Object.entries(PREDEPLOY_260_MATERIAL_DATES).filter(([path])=>!["/najezdova-rampa-na-jeden-schod/","/prahy-pro-choditko-a-vozik/","/schody-pro-seniora-doma/","/choditko-do-bytu-pro-seniory/","/toaletni-zidle-pro-seniory/","/sprchovaci-zidle-pro-seniory/","/nastavec-na-wc-pro-seniory/"].includes(path))
    .map(([path,date])=>[path,path==="/rollator-pro-seniory/"?"2026-11-27":path==="/senior-nemuze-vstat-z-postele/"?"2026-11-09":date])
));
// Exact observed 0.8.257 material set, before three editorial expansions in 0.8.258.
export const PREDEPLOY_257_MATERIAL_DATES=Object.freeze(Object.fromEntries(
  Object.entries(PREDEPLOY_258_MATERIAL_DATES).filter(([path])=>!["/prevoz-seniora-k-lekari/","/oblekani-ponozek-a-kalhot-bez-ohybani/","/vstavani-z-kresla-pro-seniora/"].includes(path))
));
// Exact observed predecessor of the three substantive 0.8.257 edits.
export const PREDEPLOY_256_MATERIAL_DATES=Object.freeze(Object.fromEntries(
  Object.entries(PREDEPLOY_257_MATERIAL_DATES)
    .filter(([path])=>!["/madlo-k-wc-pro-seniory/","/sedatko-do-vany-pro-seniory/"].includes(path))
    .map(([path,date])=>[path,path==="/pujceni-choditka/"?"2026-11-09":date])
));
// Live 0.8.242 predates this evidence-backed rollator editorial lastmod.
// A 0.8.243 PR may inspect its verified predecessor but must never treat the
// new material date as deployed until real WordPress Pull + Deploy occurs.
export const PREDEPLOY_250_MATERIAL_DATES=Object.freeze({
  ...PREDEPLOY_256_MATERIAL_DATES,
  "/rollator-pro-seniory/":"2026-11-20"
});
export const PREDEPLOY_249_MATERIAL_DATES=Object.freeze({
  ...PREDEPLOY_250_MATERIAL_DATES,
  "/choditko-na-pojistovnu/":"2026-11-16"
});
export const PREDEPLOY_242_MATERIAL_DATES=Object.freeze({
  ...PREDEPLOY_249_MATERIAL_DATES,
  "/rollator-pro-seniory/":"2026-11-10"
});
// A candidate 0.8.237 corrects three confirmed live per-page Yoast dates.
// Predeploy tests must compare 0.8.236 against its actual older values, not
// confuse the candidate timestamps with what is already public.
export const PREDEPLOY_236_MATERIAL_DATES=Object.freeze({
  ...PREDEPLOY_242_MATERIAL_DATES,
  "/choditko-na-pojistovnu/":"2026-11-10",
  "/co-zmerit-pred-vyberem-choditka/":"2026-11-08",
  "/choditka-pro-seniory/":"2026-11-15"
});
// The eating-refusal editorial block is new in candidate 0.8.234. A PR
// against independently verified live 0.8.233 must not claim its new Yoast
// date is deployed. Keep every older page in the live acceptance scope.
const PRE_234_MATERIAL_DATES=Object.freeze(Object.fromEntries(
  Object.entries(PREDEPLOY_236_MATERIAL_DATES).filter(([path])=>path!=="/senior-malo-pije/")
));
// Legacy exact 0.8.208 baseline for the one historic 0.8.209 PR gate.
// Do not extend this allowlist when later releases add new canonical pages.
const LEGACY_208_MATERIAL_PATHS=new Set([
  "/pujceni-choditka/","/choditko-na-pojistovnu/",
  "/koupelna-a-wc/","/kompenzacni-pomucky-pro-seniory/"
]);
export const PREDEPLOY_216_MATERIAL_DATES=Object.freeze(Object.fromEntries(
  Object.entries(PRE_234_MATERIAL_DATES).filter(([path])=>path!=="/otazky-pred-propustenim-z-nemocnice/")
    .map(([path,date])=>[path,path==="/choditka-pro-seniory/"?"2026-11-10":date])
));
// Exact live 0.8.220 has the old 10 November walker metadata, even though
// its substantive decision routing was deployed on 15 November. The 0.8.221
// PR must validate only this independently observed predecessor value, not
// pretend that the new candidate metadata has reached WordPress.
export const PREDEPLOY_220_MATERIAL_DATES=Object.freeze({
  ...PRE_234_MATERIAL_DATES,
  "/choditka-pro-seniory/":"2026-11-10"
});
export const PREDEPLOY_233_MATERIAL_DATES=PRE_234_MATERIAL_DATES;
export const PREDEPLOY_BASELINE_DATES=Object.freeze(Object.fromEntries(
  Object.entries(PREDEPLOY_236_MATERIAL_DATES).filter(([path])=>LEGACY_208_MATERIAL_PATHS.has(path))
));
const HOME_CARDS=Object.freeze([
  {heading:"Chůze a opora",path:"/co-zmerit-pred-vyberem-choditka/",word:"změřit"},
  {heading:"Koupelna a WC",path:"/sprchovaci-zidle-pro-seniory/",word:"sprchovací"}
]);
const toText=x=>x.replace(/<[^>]*>/g," ").replace(/&nbsp;/gi," ").replace(/\s+/g," ").trim();
function urlPath(href) {
  try {
    const u=new URL(href,ORIGIN);
    if(u.origin!==ORIGIN||u.protocol!=="https:"||u.search||u.hash||u.username||u.password)
      return null;
    return u.pathname;
  }catch{return null;}
}
export function assertHomepageCards(html) {
  if(typeof html!=="string"||html.length<200)throw Error("HOMEPAGE_HTML_UNAVAILABLE");
  const cards=[...html.matchAll(/<article\b[^>]*class=["'][^"']*\bzp-decision-card\b[^"']*["'][^>]*>([\s\S]*?)<\/article>/gi)].map(x=>x[1]);
  for(const target of HOME_CARDS) {
    const card=cards.find(c=>new RegExp("<h3[^>]*>\\s*"+target.heading+"\\s*</h3>","i").test(c));
    if(!card)throw Error("MISSING_HOME_CARD");
    const anchors=[...card.matchAll(/<a\b[^>]*href=["']([^"']+)["'][^>]*>([\s\S]*?)<\/a>/gi)];
    const matches=anchors.filter(x=>urlPath(x[1])===target.path&&
      toText(x[2]).toLowerCase().includes(target.word));
    if(matches.length!==1)throw Error("MISSING_CONTEXTUAL_HOME_LINK");
  }
  return {linksVerified:HOME_CARDS.length,paths:HOME_CARDS.map(x=>x.path)};
}
export function assertMaterialLastmod(xml, now="2026-11-09", expectedDates=SOURCE_DATES) {
  if(typeof xml!=="string"||!/<urlset\b/i.test(xml)||xml.length<100)
    throw Error("SITEMAP_XML_UNAVAILABLE");
  const validNow=/^\d{4}-\d{2}-\d{2}$/.test(now)?now:null;
  if(!validNow)throw Error("INVALID_EVIDENCE_DATE");
  const rows=[...xml.matchAll(/<url>([\s\S]*?)<\/url>/gi)];
  if(rows.length<4)throw Error("SITEMAP_MISSING_URLS");
  const verified=[];
  const stale=[];
  for(const [path,minimumDate] of Object.entries(expectedDates)) {
    const hits=rows.filter(x=>{
      const loc=x[1].match(/<loc>([^<]+)<\/loc>/i)?.[1];
      return loc&&urlPath(loc)===path;
    });
    if(hits.length!==1)throw Error("SITEMAP_MISSING_OR_DUPLICATE_PAGE");
    const raw=hits[0][1].match(/<lastmod>([^<]+)<\/lastmod>/i)?.[1];
    const valid=raw&&/^\d{4}-\d{2}-\d{2}(?:T\d{2}:\d{2}:\d{2}(?:Z|[+-]\d{2}:\d{2}))?$/.test(raw);
    if(!valid||!Number.isFinite(Date.parse(raw)))throw Error("SITEMAP_LASTMOD_UNVERIFIED");
    const recorded=new Date(raw).toISOString().slice(0,10);
    if(recorded<minimumDate||recorded>validNow)
      stale.push({path,lastmod:recorded});
    else verified.push({path,lastmod:recorded});
  }
  if(stale.length)throw Error("SITEMAP_LASTMOD_OUTSIDE_MATERIAL_WINDOW "+
    JSON.stringify(stale));
  return {lastmodsVerified:verified.length,pages:verified};
}
/**
 * Live 0.8.211 specific proof: exact first-screen decision guidance, safety
 * wording and real in-page targets. This is NOT a clinical suitability check.
 * No merchant links, forms, visitor answers or page HTML enter CI artifacts.
 */
export function assertBedFirstAnswer(html, expectedRelease=SOURCE_THEME_RELEASE) {
  if(typeof html!=="string"||html.length<350)throw Error("BED_HTML_UNAVAILABLE");
  const version=html.match(/<meta\s+name=["']zaprazi-release["']\s+content=["']([^"']+)["'][^>]*>/i)?.[1];
  const integrity=html.match(/<meta\s+name=["']zaprazi-integrity["']\s+content=["']([^"']+)["'][^>]*>/i)?.[1];
  if(version!==expectedRelease||integrity!=="ok")throw Error("BED_RELEASE_INTEGRITY_MISMATCH");
  const heroes=[...html.matchAll(/<section\s+class=["']zp-hero["']\s*>/gi)];
  if(heroes.length!==1)throw Error("BED_HERO_MISSING_OR_DUPLICATE");
  const start=heroes[0].index+heroes[0][0].length;
  const end=html.indexOf("</section>",start);
  if(end<=start)throw Error("BED_HERO_INCOMPLETE");
  const hero=html.slice(start,end);
  const answers=[...hero.matchAll(/<p\s+class=["']zp-muted-copy["']\s*>([\s\S]*?)<\/p>/gi)]
    .map(m=>m[1]).filter(v=>toText(v).includes("Rychlá odpověď:"));
  if(answers.length!==1)throw Error("BED_FIRST_ANSWER_MISSING_OR_DUPLICATE");
  const answer=answers[0];
  const plain=toText(answer.replace(/<!--[\s\S]*?-->/g,""));
  for(const phrase of ["Rychlá odpověď:","nedokáže posadit","zvednout ze sedu",
    "nezkoušejte zvedat silou","odborníkem"])
    if(!plain.includes(phrase))throw Error("BED_FIRST_ANSWER_INCOMPLETE");
  for(const id of ["rozhodnuti-vstavani-postel","kontroly-postele"]){
    const links=[...answer.matchAll(/<a\b[^>]*href=["']([^"']+)["'][^>]*>/gi)]
      .map(match=>match[1]);
    if(links.filter(href=>href==="#"+id).length!==1)
      throw Error("BED_FIRST_ANSWER_NAVIGATION_MISSING");
    const destinations=[...html.matchAll(new RegExp('\\bid=["\\u0027]'+id+'["\\u0027]','g'))];
    if(destinations.length!==1)throw Error("BED_DESTINATION_MISSING_OR_DUPLICATE");
  }
  if(/<form\b|data-zp-merchant-link|data-zp-offer|affiliateMap/i.test(hero))
    throw Error("BED_HERO_UNSAFE_MERCHANT_OR_FORM");
  return {bedFirstAnswer:"verified",bedAnchorsVerified:2};
}

export function selectLiveSitemapScope({event,sourceRelease=SOURCE_THEME_RELEASE,liveRelease,integrity}) {
  if(integrity!=="ok")throw Error("SITEMAP_LIVE_INTEGRITY_FAILED");
  if(liveRelease===sourceRelease)return {dates:SOURCE_DATES,mode:"postdeploy_exact_release"};
  if(event==="pull_request"&&sourceRelease==="0.8.209"&&liveRelease==="0.8.208")
    return {dates:PREDEPLOY_BASELINE_DATES,mode:"predeploy_verified_baseline_only"};
  // The merged 0.8.215 theme may still await WordPress Pull & Deploy.
  // 0.8.214 and 0.8.215 share this EXACT same material date map, as
  // confirmed by the release commits. PR tests may audit the live 0.8.214
  // without granting production acceptance to the undeployed 0.8.215.
  if(event==="pull_request"&&sourceRelease==="0.8.215"&&liveRelease==="0.8.214")
    return {dates:PREDEPLOY_216_MATERIAL_DATES,mode:"predeploy_verified_214_dates_only"};
  // 0.8.216 changes only WebPage metadata using the SAME verified ten
  // content dates. Only the exact live 0.8.215 predecessor is PR-safe.
  if(event==="pull_request"&&sourceRelease==="0.8.216"&&liveRelease==="0.8.215")
    return {dates:PREDEPLOY_216_MATERIAL_DATES,mode:"predeploy_verified_215_dates_only"};
  // 0.8.217 adds one material hospital-return date; PR audits the prior
  // exact 0.8.216 ten-date deployed baseline only.
  if(event==="pull_request"&&sourceRelease==="0.8.217"&&liveRelease==="0.8.216")
    return {dates:PREDEPLOY_216_MATERIAL_DATES,mode:"predeploy_verified_216_dates_only"};
  if(event==="pull_request"&&sourceRelease==="0.8.221"&&liveRelease==="0.8.220")
    return {dates:PREDEPLOY_220_MATERIAL_DATES,mode:"predeploy_verified_220_dates_only"};
  if(event==="pull_request"&&sourceRelease==="0.8.234"&&liveRelease==="0.8.233")
    return {dates:PREDEPLOY_233_MATERIAL_DATES,mode:"predeploy_verified_233_dates_only"};
  // CSS-only 0.8.235 preserves all twelve material source revisions. Audit
  // exactly the verified live predecessor; do not accept other old releases.
  if(event==="pull_request"&&sourceRelease==="0.8.235"&&liveRelease==="0.8.234")
    return {dates:PREDEPLOY_236_MATERIAL_DATES,mode:"predeploy_verified_234_dates_only"};
  // 0.8.236 only changes opt-in GA4 consent metadata and source integrity
  // markers, with no page/Yoast material edit. PR checks the exact observed
  // 0.8.235 predecessor without pretending that 0.8.236 is deployed.
  if(event==="pull_request"&&sourceRelease==="0.8.236"&&liveRelease==="0.8.235")
    return {dates:PREDEPLOY_236_MATERIAL_DATES,mode:"predeploy_verified_235_dates_only"};
  // 0.8.237 repairs exactly three materially edited page-level timestamps.
  // Audit the independently verified 0.8.236 predecessor; never claim that
  // the corrected XML/schema dates have reached WordPress before owner deploy.
  if(event==="pull_request"&&sourceRelease==="0.8.237"&&liveRelease==="0.8.236")
    return {dates:PREDEPLOY_236_MATERIAL_DATES,mode:"predeploy_verified_236_dates_only"};
  if(event==="pull_request"&&sourceRelease==="0.8.243"&&liveRelease==="0.8.242")
    return {dates:PREDEPLOY_242_MATERIAL_DATES,mode:"predeploy_verified_242_dates_only"};
  if(event==="pull_request"&&sourceRelease==="0.8.250"&&liveRelease==="0.8.249")
    return {dates:PREDEPLOY_249_MATERIAL_DATES,mode:"predeploy_verified_249_dates_only"};
  if(event==="pull_request"&&sourceRelease==="0.8.251"&&liveRelease==="0.8.250")
    return {dates:PREDEPLOY_250_MATERIAL_DATES,mode:"predeploy_verified_250_dates_only"};
  if(event==="pull_request"&&sourceRelease==="0.8.252"&&liveRelease==="0.8.251")
    return {dates:PREDEPLOY_256_MATERIAL_DATES,mode:"predeploy_verified_251_dates_only"};
  if(event==="pull_request"&&sourceRelease==="0.8.253"&&liveRelease==="0.8.252")
    return {dates:PREDEPLOY_256_MATERIAL_DATES,mode:"predeploy_verified_252_dates_only"};
  if(event==="pull_request"&&sourceRelease==="0.8.254"&&liveRelease==="0.8.253")
    return {dates:PREDEPLOY_256_MATERIAL_DATES,mode:"predeploy_verified_253_dates_only"};
  if(event==="pull_request"&&sourceRelease==="0.8.255"&&liveRelease==="0.8.254")
    return {dates:PREDEPLOY_256_MATERIAL_DATES,mode:"predeploy_verified_254_dates_only"};
  if(event==="pull_request"&&sourceRelease==="0.8.256"&&liveRelease==="0.8.255")
    return {dates:PREDEPLOY_256_MATERIAL_DATES,mode:"predeploy_verified_255_dates_only"};
  if(event==="pull_request"&&sourceRelease==="0.8.257"&&liveRelease==="0.8.256")
    return {dates:PREDEPLOY_256_MATERIAL_DATES,mode:"predeploy_verified_256_dates_only"};
  if(event==="pull_request"&&sourceRelease==="0.8.258"&&liveRelease==="0.8.257")
    return {dates:PREDEPLOY_257_MATERIAL_DATES,mode:"predeploy_verified_257_dates_only"};
  if(event==="pull_request"&&sourceRelease==="0.8.259"&&liveRelease==="0.8.258")
    return {dates:PREDEPLOY_258_MATERIAL_DATES,mode:"predeploy_verified_258_dates_only"};
  if(event==="pull_request"&&sourceRelease==="0.8.261"&&liveRelease==="0.8.260")
    return {dates:PREDEPLOY_260_MATERIAL_DATES,mode:"predeploy_verified_260_dates_only"};
  if(event==="pull_request"&&sourceRelease==="0.8.262"&&liveRelease==="0.8.261")
    return {dates:PREDEPLOY_261_MATERIAL_DATES,mode:"predeploy_verified_261_dates_only"};
  if(event==="pull_request"&&sourceRelease==="0.8.263"&&liveRelease==="0.8.262")
    return {dates:PREDEPLOY_262_MATERIAL_DATES,mode:"predeploy_verified_262_dates_only"};
  if(event==="pull_request"&&sourceRelease==="0.8.264"&&liveRelease==="0.8.263")
    return {dates:PREDEPLOY_263_MATERIAL_DATES,mode:"predeploy_verified_263_dates_only"};
  if(event==="pull_request"&&sourceRelease==="0.8.265"&&liveRelease==="0.8.264")
    return {dates:PREDEPLOY_264_MATERIAL_DATES,mode:"predeploy_verified_264_dates_only"};
  if(event==="pull_request"&&sourceRelease==="0.8.266"&&liveRelease==="0.8.265")
    return {dates:PREDEPLOY_265_MATERIAL_DATES,mode:"predeploy_verified_265_dates_only"};
  if(event==="pull_request"&&sourceRelease==="0.8.267"&&liveRelease==="0.8.266")
    return {dates:PREDEPLOY_266_MATERIAL_DATES,mode:"predeploy_verified_266_dates_only"};
  // PR-only predecessor readback; never certify 28 newly dated pages on live 0.8.267.
  if(event==="pull_request"&&sourceRelease==="0.8.268"&&liveRelease==="0.8.267")
    return {dates:PREDEPLOY_267_MATERIAL_DATES,mode:"predeploy_verified_267_dates_only"};
  // 0.8.269 re-verifies dated prices and the monthly SÚKL row; no material date changes.
  if(event==="pull_request"&&sourceRelease==="0.8.269"&&liveRelease==="0.8.268")
    return {dates:SOURCE_DATES,mode:"predeploy_verified_268_dates_only"};
  // 0.8.270 moves insurance titles to 2027 and refreshes rental prices; material dates stay.
  if(event==="pull_request"&&sourceRelease==="0.8.270"&&["0.8.268","0.8.269"].includes(liveRelease))
    return {dates:SOURCE_DATES,mode:`predeploy_verified_${liveRelease.slice(-3)}_dates_only`};
  throw Error("SITEMAP_LIVE_RELEASE_MISMATCH");
}
async function fetchPublic(path,accept="text/html,application/xml,text/xml") {
  const url=ORIGIN+path;
  const response=await fetch(url,{redirect:"error",signal:AbortSignal.timeout(15000),
    headers:{"Accept":accept}});
  if(response.status!==200)throw Error("PUBLIC_SEO_HTTP_NOT_200");
  const content=await response.text();
  if(content.length>4_000_000)throw Error("PUBLIC_SEO_BODY_TOO_LARGE");
  return content;
}
export async function verifyPublicSeo205(now=new Date().toISOString().slice(0,10)) {
  const [html,xml,json,bedHtml]=await Promise.all([
    fetchPublic("/"),fetchPublic("/page-sitemap.xml"),
    fetchPublic("/wp-json/zaprazi/v1/affiliate-readiness","application/json"),
    fetchPublic("/senior-nemuze-vstat-z-postele/")
  ]);
  const readiness=JSON.parse(json);
  if(readiness?.configured_total!==25||readiness?.slot_total!==25)
    throw Error("SITEMAP_READINESS_INCOMPLETE");
  const scope=selectLiveSitemapScope({event:process.env.GITHUB_EVENT_NAME,
    liveRelease:readiness.release,integrity:readiness.integrity});
  return {...assertHomepageCards(html),...assertMaterialLastmod(xml,now,scope.dates),
    ...assertBedFirstAnswer(bedHtml,readiness.release),
    source_release:SOURCE_THEME_RELEASE,live_release:readiness.release,
    check_scope:scope.mode,status:"verified_read_only",
    limitations:"Public links and sitemap freshness signals; NOT evidence of Google indexing, traffic or commission"};
}
if(process.argv[1]&&import.meta.url===pathToFileURL(process.argv[1]).href) {
  verifyPublicSeo205().then(r=>console.log("ZP_205_PUBLIC_SEO_ACCEPTANCE "+JSON.stringify(r)))
  .catch(e=>{console.error("ZP_205_PUBLIC_SEO_FAILED "+e.message);process.exitCode=1;});
}
