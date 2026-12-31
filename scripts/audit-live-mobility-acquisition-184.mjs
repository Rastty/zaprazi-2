/**
 * Strict, read-only post-deploy acceptance for Mobility acquisition UX #541/#543/#545.
 * Never submits Advisor answers, clicks merchants or writes to WordPress.
 * Only invoke after an authorized WordPress Pull + Deploy.
 */
import "./lib/identify-public-checks.mjs";
import assert from "node:assert/strict";
import {pathToFileURL} from "node:url";
import {resolve} from "node:path";
import {readFileSync} from "node:fs";
import {SOURCE_THEME_RELEASE} from "./lib/live-release.mjs";
import {checkReadiness,isExactAnchor} from "./verify-live-release-and-guides.mjs";

const origin="https://zaprazi.cz";
const paths=Object.freeze({
  hub:"/choditka-pro-seniory/",
  insurance:"/choditko-na-pojistovnu/",
  rental:"/pujceni-choditka/",
  measuring:"/co-zmerit-pred-vyberem-choditka/"
});

function attr(tag,name){
  const matches=[...String(tag).matchAll(/\b([a-z-]+)\s*=\s*(["'])(.*?)\2/gi)];
  return matches.find(m=>m[1].toLowerCase()===name)?.[3]??null;
}
function clean(html){
  return String(html).replace(/<!--[\s\S]*?-->/g,"")
    .replace(/<(script|style|template)\b[^>]*>[\s\S]*?<\/\1\s*>/gi,"");
}
function section(html,id){
  const doc=clean(html);
  for(const m of doc.matchAll(/<section\b([^>]*)>([\s\S]*?)<\/section\s*>/gi)){
    if(attr(m[1],"id")===id)return m[2];
  }
  assert.fail("Missing real editorial section #"+id);
}
function links(html,basePath="/"){
  return [...clean(html).matchAll(/<a\b[^>]*>/gi)]
    .map(m=>attr(m[0],"href")).filter(Boolean)
    .map(href=>new URL(href,origin+basePath));
}
function requireLinks(html,targets,label){
  const actual=links(html).map(u=>u.href);
  for(const path of targets){
    assert.ok(actual.includes(origin+path),"Missing safe "+label+" link: "+path);
  }
}
function meta(html,name){
  const tags=[...clean(html).split(/<\/head\s*>/i)[0].matchAll(/<meta\b[^>]*>/gi)];
  return tags.map(m=>m[0]).filter(tag=>attr(tag,"name")===name).map(tag=>attr(tag,"content"));
}
function assertPublicPage(html,path,release){
  assert.deepEqual(meta(html,"zaprazi-release"),[release],"Stale/missing page release: "+path);
  assert.deepEqual(meta(html,"zaprazi-integrity"),["ok"],"Partial page integrity: "+path);
  const canonical=[...clean(html).split(/<\/head\s*>/i)[0].matchAll(/<link\b[^>]*>/gi)]
    .map(m=>m[0]).filter(tag=>attr(tag,"rel")==="canonical")
    .map(tag=>attr(tag,"href"));
  assert.deepEqual(canonical,[origin+path],"Missing/incorrect canonical: "+path);
}
// A monthly SÚKL amount must never look current after its validity ends.
// Check only server-rendered public HTML; do not fetch medical/visitor data.
export function assertExpiredSuklEvidence(html,pragueDate){
  assert.match(pragueDate,/^\d{4}-\d{2}-\d{2}$/,"Expected Prague calendar date");
  if(pragueDate<="2026-10-31")return {status:"not_yet_expired"};
  const rendered=clean(html);
  assert.match(rendered,/<h2>\s*Říjnový záznam už není aktuální\./i,
    "Expired SÚKL record still presented without a prominent stale headline");
  assert.match(rendered,/class=["']zp-stale-evidence["']/,
    "Expired SÚKL amount lacks a visible historical-data warning");
  assert.match(rendered,/Historická úhrada v říjnovém seznamu/i,
    "Expired SÚKL amount lacks a historical label");
  assert.doesNotMatch(rendered,/MEYRA Ideal:\s*3\s*408\s*Kč/i,
    "Expired SÚKL amount still appears as a current hero claim");
  assert.doesNotMatch(rendered,/Úhrada v aktuálním říjnovém seznamu/i,
    "Expired SÚKL amount still appears current in the fact card");
  return {status:"expired_record_clearly_historical"};
}


/**
 * Track the source release's monthly SÚKL evidence, not a permanently frozen
 * October 2026 milestone. Keep strict October acceptance for <=0.8.214;
 * 0.8.215+ has a separately verified November row that must appear current
 * ONLY during November, and historical after 30 November.
 *
 * This is rendered public-page QA only, never an entitlement decision.
 */
export function assertMonthlySuklEvidence(html,pragueDate,release=SOURCE_THEME_RELEASE){
  assert.match(pragueDate,/^\d{4}-\d{2}-\d{2}$/,"Expected Prague calendar date");
  assert.match(release,/^\d+\.\d+\.\d+$/,"Expected source release");
  const [major,minor,patch]=release.split(".").map(Number);
  if(!(major>0||minor>8||(minor===8&&patch>=215)))
    return assertExpiredSuklEvidence(html,pragueDate);
  if(pragueDate<"2026-11-01")return assertExpiredSuklEvidence(html,pragueDate);

  const rendered=clean(html);
  const decemberRelease=major>0||minor>8||(minor===8&&patch>=250);
  // 0.8.269 adds the separately verified January 2027 record.
  const januaryRelease=major>0||minor>8||(minor===8&&patch>=269);
  if(januaryRelease && pragueDate>="2027-01-01"){
    assert.doesNotMatch(rendered,/Úhrada v aktuálním prosincovém seznamu|<h2>\s*Prosinec 2026: úhrada/i,"December no longer current");
    if(pragueDate<="2027-01-31"){
      assert.match(rendered,/<h2>\s*Leden 2027: úhrada 3\s*408 Kč\./i,"Current January headline missing");
      assert.match(rendered,/IDEAL ROLLATOR 3061982,\s*kód 5005963/i,"January model and code missing");
      assert.match(rendered,/Úhrada v aktuálním lednovém seznamu/i,"January month label missing");
      assert.match(rendered,/sukl374803\/2026/i,"Exact January notice missing");
      assert.ok(rendered.includes("https://eud.sukl.gov.cz/pub/deska/40000001/athena/26V01CGV@SUKLAA/26D0WH9O@SUKLAA/ZPSCAU_20270101.pdf"),"Exact January official PDF missing");
      return {status:"january_record_verified_current_month"};
    }
    assert.match(rendered,/<h2>\s*Poslední ověřený záznam už není aktuální\./i,"Expired January stale headline missing");
    assert.match(rendered,/class=["']zp-stale-evidence["']/i,"Expired January warning missing");
    assert.match(rendered,/Historická úhrada v lednovém seznamu/i,"January historical label missing");
    assert.doesNotMatch(rendered,/Úhrada v aktuálním lednovém seznamu|<h2>\s*Leden 2027: úhrada/i,"January amount still current");
    return {status:"january_record_expired_fail_closed"};
  }
  if(decemberRelease && pragueDate>="2026-12-01"){
    assert.doesNotMatch(rendered,/Úhrada v aktuálním listopadovém seznamu|<h2>\s*Listopad 2026: úhrada/i,"November no longer current");
    if(pragueDate<="2026-12-31"){
      assert.match(rendered,/<h2>\s*Prosinec 2026: úhrada 3\s*408 Kč\./i,"Current December headline missing");
      assert.match(rendered,/IDEAL ROLLATOR 3061982,\s*kód 5005963/i,"December model and code missing");
      assert.match(rendered,/Úhrada v aktuálním prosincovém seznamu/i,"December month label missing");
      assert.match(rendered,/sukl343339\/2026/i,"Exact December notice missing");
      assert.ok(rendered.includes("https://eud.sukl.gov.cz/pub/deska/40000001/athena/26V01BJW@SUKLAA/26D0VOL8@SUKLAA/ZPSCAU_20261201.pdf"),"Exact December official PDF missing");
      return {status:"december_record_verified_current_month"};
    }
    assert.match(rendered,/<h2>\s*Poslední ověřený záznam už není aktuální\./i,"Expired December stale headline missing");
    assert.match(rendered,/class=["']zp-stale-evidence["']/i,"Expired December warning missing");
    assert.match(rendered,/Historická úhrada v prosincovém seznamu/i,"December historical label missing");
    assert.doesNotMatch(rendered,/Úhrada v aktuálním prosincovém seznamu|<h2>\s*Prosinec 2026: úhrada/i,"December amount still current");
    return {status:"december_record_expired_fail_closed"};
  }
  if(pragueDate<="2026-11-30"){
    if(decemberRelease && pragueDate>="2026-11-27"){
      assert.doesNotMatch(rendered,/Úhrada v aktuálním prosincovém seznamu|<h2>\s*Prosinec 2026: úhrada/i,"December cannot start before December");
      assert.match(rendered,/platnost nezačíná před 1\. prosincem/i,"Future record needs clear effective date");
      assert.ok(rendered.includes("https://eud.sukl.gov.cz/pub/deska/40000001/athena/26V01BJW@SUKLAA/26D0VOL8@SUKLAA/ZPSCAU_20261201.pdf"),"Missing published December PDF");
    }
    assert.match(rendered,/<h2>\s*Listopad 2026: úhrada 3\s*408 Kč\./i,
      "Current verified November SÚKL headline missing");
    assert.match(rendered,/IDEAL ROLLATOR 3061982,\s*kód 5005963/i,
      "November source model and SÚKL code missing");
    assert.match(rendered,/Úhrada v aktuálním listopadovém seznamu/i,
      "November SÚKL row must be labeled with the valid month");
    assert.doesNotMatch(rendered,/Úhrada v aktuálním říjnovém seznamu/i,
      "Expired October record must not appear current in November");
    return {status:"november_record_verified_current_month"};
  }
  assert.match(rendered,/<h2>\s*Poslední ověřený záznam už není aktuální\./i,
    "Expired November SÚKL record missing prominent stale headline");
  assert.match(rendered,/class=["']zp-stale-evidence["']/i,
    "Expired November SÚKL record missing visible stale-evidence warning");
  assert.match(rendered,/Historická úhrada v listopadovém seznamu/i,
    "Expired November SÚKL amount missing historical label");
  assert.doesNotMatch(rendered,/Úhrada v aktuálním listopadovém seznamu/i,
    "Expired November SÚKL amount is still presented as current");
  assert.doesNotMatch(rendered,/<h2>\s*Listopad 2026: úhrada 3\s*408 Kč\./i,
    "Expired November amount remains in the current-summary headline");
  return {status:"november_record_expired_fail_closed"};
}

export function assertMobilityAcquisition(pages,release){
  for(const [key,path] of Object.entries(paths)){
    assertPublicPage(pages[key],path,release);
  }
  assert.ok(isExactAnchor(pages.hub,"jak-ziskat-choditko"),"Missing acquisition anchor");
  assert.ok(isExactAnchor(pages.hub,"choditko-pred-ziskanim-nadpis"),"Missing four-point checklist");
  const acquisition=section(pages.hub,"jak-ziskat-choditko");
  assert.match(acquisition,/Čtyři věci, které si ověřit/i,"Missing practical checklist");
  requireLinks(acquisition,[
    "/#poradce",
    "/co-zmerit-pred-vyberem-choditka/#co-zmerit",
    "/pujceni-choditka/",
    "/choditko-na-pojistovnu/"
  ],"walker acquisition");
  assert.ok(isExactAnchor(pages.insurance,"kdyz-cekate-na-epoukaz"),"Missing ePoukaz waiting guidance");
  const waiting=section(pages.insurance,"kdyz-cekate-na-epoukaz");
  assert.match(waiting,/půjčení/i,"Waiting guidance must mention rental");
  assert.match(waiting,/bezpečn/i,"Waiting guidance must explain safety");
  requireLinks(waiting,[
    "/pujceni-choditka/",
    "/co-zmerit-pred-vyberem-choditka/#co-zmerit"
  ],"ePoukaz waiting");
  assert.ok(links(section(pages.insurance,"postup"),paths.insurance).some(u=>u.hash==="#kdyz-cekate-na-epoukaz"&&
    u.pathname===paths.insurance),"Missing jump to interim options");
  assert.ok(isExactAnchor(pages.rental,"rozpocet-pujceni-choditka"),"Rental budget target missing");
  assert.ok(isExactAnchor(pages.measuring,"co-zmerit"),"Measurement target missing");
  return {release,pages_checked:4,acquisition_links_checked:4,waiting_links_checked:2,
    section_targets_checked:4};
}

// 0.8.185 acceptance must inspect the *deployed HTML*, not only the PHP
// templates or the old 0.8.184 production seen by pull-request CI.
// It is intentionally read-only: no Advisor answers, merchant clicks or storage.
export function assertMobility185UX(pages,pragueDate,rentalFreshThrough="2026-11-06"){
  assert.match(pragueDate,/^\d{4}-\d{2}-\d{2}$/,"Expected Prague calendar date");
  assert.ok(["2026-11-06","2026-12-09","2026-12-29","2027-01-30"].includes(rentalFreshThrough),
    "Accept only source-verified rental evidence expiry");
  const rental=clean(pages.rental),measuring=clean(pages.measuring);
  assert.ok(isExactAnchor(rental,"zp-otazky-pujcovna"),
    "0.8.185 rental call-preparation anchor not deployed");
  const callStart=rental.indexOf('id="zp-otazky-pujcovna"');
  const callEnd=rental.indexOf("</section>",callStart);
  assert.ok(callStart>=0&&callEnd>callStart,"Rental call preparation section missing");
  const call=rental.slice(callStart,callEnd);
  assert.match(call,/role="region"[^>]*tabindex="-1"[^>]*aria-labelledby="otazky-pujcovna-nadpis"/,
    "Rental call questions must be keyboard-focusable and named");
  const list=call.match(/<ol\b[^>]*class="zp-checklist"[^>]*>([\s\S]*?)<\/ol>/i)?.[1];
  assert.ok(list,"Rental call questions must be a visible ordered list");
  assert.equal((list.match(/<li\b/gi)||[]).length,5,
    "All five rental call questions must be present");
  for(const topic of ["Typ a dostupnost","Technická kontrola","Celkové náklady",
    "Předání a zaučení","Vrácení a závady"]){
    assert.ok(list.includes(topic),"Missing rental call question: "+topic);
  }
  assert.match(call,/Neberte automaticky jiný typ/,
    "Unavailable rental type must not silently become a substitute");
  assert.match(call,/pomůcku k převozu nepoužívejte/,
    "Rollator seat must not imply transport suitability");
  requireLinks(call,["/co-zmerit-pred-vyberem-choditka/#co-zmerit","/#poradce"],
    "rental call preparation");
  assert.doesNotMatch(call,/<form\b|<input\b|data-zp-merchant-link/i,
    "Call preparation must not collect answers or bypass fit gate");

  // The printable rental worksheet must ship with the release, stay blank,
  // and never smuggle prices, personal answers or merchant offers into print.
  assert.match(rental,/data-zp-paper-print hidden>Vytisknout otázky pro půjčovnu<\/button>/,
    "Printable rental questions button must be hidden without JavaScript");
  const printStart=rental.indexOf('data-zp-paper-checklist="walker-rental-call"');
  const printEnd=rental.indexOf("</section>",printStart);
  assert.ok(printStart>=0&&printEnd>printStart,
    "Printable rental call worksheet not deployed");
  const paper=rental.slice(printStart,printEnd);
  const printList=paper.match(/<ol class="zp-paper-questions">([\s\S]*?)<\/ol>/i)?.[1];
  assert.ok(printList,"Printable rental call worksheet must have an ordered list");
  assert.equal((printList.match(/<li\b/gi)||[]).length,5,
    "Printable rental worksheet must include all five questions");
  // A printed worksheet is the only copy a family may take to the rental desk.
  // Verify the handover and return safeguards, not merely the question count.
  for(const detail of ["nastavení, brzdy, koncovky",
    "návod ke konkrétnímu modelu","Kdy a jak vrátit pomůcku",
    "závadě nebo poškození"]){
    assert.ok(printList.includes(detail),
      "Printable rental worksheet missing safety/return detail: "+detail);
  }
  assert.match(paper,/Vadné brzdy, koncovky nebo nestabilní pomůcku nepoužívejte/,
    "Printable rental worksheet must retain the safety warning");
  assert.doesNotMatch(paper,/<form\b|<input\b|<textarea\b|data-zp-merchant-link|data-monthly-price/i,
    "Printable rental worksheet must remain blank and offer-free");

  const measureStart=measuring.indexOf("Kontrolní seznam pro rodinu");
  const measureEnd=measuring.indexOf("Teď zvolte správnou cestu",measureStart);
  assert.ok(measureStart>=0&&measureEnd>measureStart,
    "Seven-point home checklist not deployed");
  const checklist=measuring.slice(measureStart,measureEnd);
  assert.match(checklist,/<h2\b[^>]*id="zp-home-checklist-title"[^>]*>/,
    "Home checklist must have an accessible heading");
  assert.match(checklist,/<div class="zp-check-grid" role="list" aria-labelledby="zp-home-checklist-title">/,
    "Home checklist must expose a named list to assistive technology");
  const steps=[...checklist.matchAll(/<div role="listitem">\s*<span>(\d{2})<\/span>\s*<strong>/g)]
    .map(m=>m[1]);
  assert.deepEqual(steps,["01","02","03","04","05","06","07"],
    "Seven visible home checks must be in sequence");
  // Seven numbered cards alone are insufficient: a deployed template could
  // silently duplicate a topic and omit a safety-critical check.
  for(const topic of ["Nejužší průchod","Místo pro otočení","Výška madel",
    "Prahy a podlaha","Brzdy a sedátko","Nosnost a návod",
    "Složení a převoz"]){
    assert.ok(checklist.includes("<strong>"+topic+"</strong>"),
      "Missing live home checklist topic: "+topic);
  }
  assert.match(checklist,/Prahy a podlaha/);
  assert.match(checklist,/mokrá místa/);
  requireLinks(checklist,["/prahy-pro-choditko-a-vozik/#mereni-prahu"],
    "threshold measuring guidance");
  assert.doesNotMatch(checklist,/<form\b|<input\b|data-zp-merchant-link/i,
    "Home checklist must not collect private answers or show offers");

  if(pragueDate>rentalFreshThrough){
    // The calculator can be disabled while individual price cards silently
    // revert to undated, apparently current amounts. Check the *rendered*
    // nine card values as well as the visible historical-evidence warning.
    const priceSection=section(rental,"ceny");
    assert.match(priceSection,/class=["']zp-stale-evidence["']/i,
      "Expired rental price cards need a visible stale-evidence warning");
    const priceValues=[...priceSection.matchAll(/<dd\b[^>]*>([\s\S]*?)<\/dd>/gi)]
      .map(m=>m[1].replace(/<[^>]*>/g,"").replace(/\s+/g," ").trim());
    const expanded=rentalFreshThrough>="2026-12-29";
    assert.equal(priceValues.length,expanded?24:9,
      expanded?"Expected all 24 displayed rental rates/deposits in eight cards":"Expected all nine displayed rental rates/deposits in three provider cards");
    for(const value of priceValues){
      assert.match(value,expanded?/^(?:historicky\b|ověřit u půjčovny \(starší příklad:|ověřit$)/i:/^(?:historicky\b|ověřit u půjčovny \(starší příklad:)/i,
        "Expired rental rate/deposit appears current instead of historical");
    }
    assert.doesNotMatch(rental,/<form\b[^>]*id="zp-walker-rental-budget"/i,
      "Expired rental calculator must be absent from rendered HTML");
    assert.doesNotMatch(rental,/data-monthly-price=/i,
      "Expired rates must not remain in calculator attributes");
    assert.match(rental,/Přepočet není k dispozici/);
    assert.match(rental,/historicky 360 Kč/);
    assert.match(rental,/Historické příklady, nikoli aktuální nabídka/);
    assert.doesNotMatch(rental,/>Spočítat orientační půjčovné</,
      "Expired rental CTA must not imply a current rate");
  }else{
    assert.match(rental,/<form\b[^>]*id="zp-walker-rental-budget"/i,
      "Current-window calculator unexpectedly missing");
    if(rentalFreshThrough>="2026-12-29"){
      const rates=[...rental.matchAll(/data-monthly-price="(\d+)"/g)].map(m=>Number(m[1]));
      assert.deepEqual(rates,[360,300,330,480,480,360,360,600],"Eight exact verified rental rate choices");
    }
  }
  return {rental_call_questions:5,home_checks:7,
    rental_prices:pragueDate>rentalFreshThrough?"expired_fail_closed":"within_review_window"};
}

// A hidden print button is only usable if WordPress actually enqueues the
// local helper on the published page. Source-level enqueue tests cannot catch
// a production template/slug mismatch. Check real HTML, not PHP fixtures.
function mobility185PrintAssets(html){
  const tags=[...String(html).replace(/<!--[\s\S]*?-->/g,"")
    .matchAll(/<script\b[^>]*>/gi)].map(m=>m[0]);
  return tags.map(tag=>attr(tag,"src")).filter(Boolean).flatMap(src=>{
    try{
      const url=new URL(src,origin+"/pujceni-choditka/");
      return url.origin===origin&&
        url.pathname==="/wp-content/themes/zaprazi-2/assets/js/family-checklist-print.js"&&
        !url.username&&!url.password&&!url.hash?[url]:[];
    }catch{return [];}
  });
}
export function assertMobility185PrintAsset(html){
  assert.equal(mobility185PrintAssets(html).length,1,
    "0.8.185 printable rental questions require one live print helper script");
  return {print_helper_script:"present"};
}

// A script tag can exist while its URL returns 404 or a stale cached release.
// Check the public first-party asset itself, without clicking or sending answers.
export async function assertMobility185PrintAssetLoaded(html,fetcher=fetch,release=SOURCE_THEME_RELEASE){
  // This feature originated in 0.8.185, but every later coordinated release
  // re-stamps all 100 runtime files. The same-version asset check must follow
  // the checked-out release and FAIL on a stale cached helper, never hard-code
  // the feature's introduction version.
  assert.match(release,/^\d+\.\d+\.\d+$/,"Malformed checked-out release");
  assertMobility185PrintAsset(html);
  const url=mobility185PrintAssets(html)[0];
  const response=await fetcher(url.href,{
    redirect:"manual",headers:{Accept:"text/javascript"},
    signal:AbortSignal.timeout(25000)
  });
  assert.equal(response.status,200,
    "Printable rental helper asset is not publicly reachable");
  const body=await response.text();
  assert.ok(body.length>100&&body.length<50000,
    "Printable rental helper returned empty or unexpected content");
  const expected="ZP_RELEASE_"+release.replaceAll(".","_");
  assert.match(body,new RegExp("^// "+expected+"\\b","m"),
    "Printable rental helper is stale or does not match deployed release "+release);
  assert.match(body,/data-zp-paper-print/,
    "Printable rental helper lacks the printable button handler");
  return {print_helper_response:"verified_"+release};
}

async function get(path){
  assert.ok(Object.values(paths).includes(path)||path==="/wp-json/zaprazi/v1/affiliate-readiness");
  const url=origin+path;
  const response=await fetch(url,{redirect:"manual",
    headers:{Accept:path.startsWith("/wp-json/")?"application/json":"text/html"},
    signal:AbortSignal.timeout(25000)});
  assert.equal(response.status,200,"Public GET failed: "+path+" ("+response.status+")");
  const body=await response.text();
  assert.ok(body.length>0&&body.length<2500000,"Unexpected public response size: "+path);
  return body;
}
export async function verifyLiveMobilityAcquisition(){
  const readiness=checkReadiness(JSON.parse(await get("/wp-json/zaprazi/v1/affiliate-readiness")),
    SOURCE_THEME_RELEASE);
  assert.equal(readiness.release_matches,true,
    "PENDING DEPLOY: source release is not yet live; postdeploy acceptance cannot pass");
  const pages={};
  for(const [key,path] of Object.entries(paths))pages[key]=await get(path);
  // WordPress uses local calendar time. The audit runs after the monthly
  // expiry in Europe/Prague, not according to a potentially different CI TZ.
  const pragueDate=new Intl.DateTimeFormat("sv-SE",{timeZone:"Europe/Prague",
    year:"numeric",month:"2-digit",day:"2-digit"}).format(new Date());
  const sukl=assertMonthlySuklEvidence(pages.insurance,pragueDate,SOURCE_THEME_RELEASE);
  const report=assertMobilityAcquisition(pages,SOURCE_THEME_RELEASE);
  const release185=SOURCE_THEME_RELEASE.split(".").map(Number);
  const mobility185=(release185[0]>0||release185[1]>8||
    (release185[1]===8&&release185[2]>=185))
    ?{...assertMobility185UX(pages,pragueDate,
      readFileSync(new URL("../page-pujceni-choditka.php",import.meta.url),"utf8")
        .match(/\$zp_rental_fresh_through = '(\d{4}-\d{2}-\d{2})';/)?.[1]??"UNVERIFIED"),...assertMobility185PrintAsset(pages.rental),
      ...await assertMobility185PrintAssetLoaded(pages.rental)}:null;
  console.log("ZP_MOBILITY_ACQUISITION_POSTDEPLOY",JSON.stringify({
    status:"verified",...report,integrity:"ok",affiliate_slots:25,
    sukl_monthly_evidence:sukl.status,release_185_ux:mobility185,
    note:"Public read-only acceptance; not proof of traffic, suitability or commissions"
  }));
  return report;
}
if(process.argv[1]&&import.meta.url===pathToFileURL(resolve(process.argv[1])).href){
  verifyLiveMobilityAcquisition().catch(error=>{
    console.error("ZP_MOBILITY_ACQUISITION_POSTDEPLOY_FAILED",String(error));
    process.exitCode=1;
  });
}
