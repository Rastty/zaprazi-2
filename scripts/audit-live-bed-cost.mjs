import {allowGuarded503Request,guardedBrowserGoto503} from "./lib/public-origin-503.mjs";
import {advisorMonitorGet} from "./lib/advisor-monitor-get.mjs";
/**
 * Read-only active-theme acceptance: real optional rent-vs-buy calculation, no
 * WP writes, no form transmission, no invented pricing or merchant click.
 * Purely fabricated amounts are test inputs, not user-facing price claims.
 */
import assert from "node:assert/strict";
import puppeteer from "puppeteer-core";
import { EXPECTED_LIVE_RELEASE } from "./lib/live-release.mjs";
const origin="https://zaprazi.cz",version=EXPECTED_LIVE_RELEASE;
const acquisition="/polohovaci-postel-na-pojistovnu/";
const advisor="/polohovaci-postel/";
const readyResponse=await advisorMonitorGet(origin+"/wp-json/zaprazi/v1/affiliate-readiness",{
  headers:{Accept:"application/json"},signal:AbortSignal.timeout(30000)
});
assert.equal(readyResponse.status,200,"Readiness route is unavailable");
const ready=await readyResponse.json();
assert.equal(ready.release,version,"Live WordPress version differs from checked-out theme");
assert.equal(ready.integrity,"ok","Theme deployment incomplete");
assert.equal(ready.configured_total,25,"Affiliate setup unexpectedly changed");
assert.equal(ready.slot_total,25,"Affiliate slot inventory unexpectedly changed");
const browser=await puppeteer.launch({
  executablePath:process.env.CHROME_BIN||"/usr/bin/google-chrome",
  headless:true,args:["--no-sandbox","--disable-dev-shm-usage"]
});
const activity=[],jsErrors=[];
const normalize=s=>String(s??"").replace(/\s+/g," ").trim();
async function pageFor(path,js){
  const page=await browser.newPage();
  await page.setJavaScriptEnabled(js);
  await page.setRequestInterception(true);
  page.on("pageerror",err=>jsErrors.push(String(err.message)));
  page.on("request",req=>{
      if(!allowGuarded503Request(page,req)){void req.abort("blockedbyclient").catch(()=>{});return;}
    const url=req.url(),method=req.method();
    activity.push({url,method,type:req.resourceType(),main:req.isNavigationRequest()});
    // Prevent external marketing, analytics, CDN and all outbound merchant calls.
    if(!url.startsWith(origin+"/")||method!=="GET")return req.abort();
    req.continue();
  });
  const response=await guardedBrowserGoto503(page,origin+path,{waitUntil:"domcontentloaded",timeout:30000},async options=>await page.goto(origin+path,options));
  assert.equal(response?.status(),200,"Page unavailable "+path);
  const metadata=await page.evaluate(()=>({
    release:document.querySelector('meta[name="zaprazi-release"]')?.content,
    integrity:document.querySelector('meta[name="zaprazi-integrity"]')?.content,
    canonical:document.querySelector('link[rel="canonical"]')?.href,
    h1:document.querySelectorAll("main h1").length,
    ids:[...document.querySelectorAll("[id]")].map(n=>n.id),
    links:[...document.querySelectorAll("main a[href]")].map(a=>({href:a.href,text:a.textContent?.trim()}))
  }));
  assert.equal(metadata.release,version,"Incorrect page release "+path);
  assert.equal(metadata.integrity,"ok","Incorrect integrity "+path);
  assert.equal(metadata.canonical,origin+path,"Incorrect canonical "+path);
  assert.equal(metadata.h1,1,"Unexpected H1 "+path);
  return {page,metadata};
}
try{
  const {page:entry,metadata:summary}=await pageFor(acquisition,true);
  try{
    // First-visit consent is a fixed footer overlay. A user must choose
    // Allow or Without measurement before tapping controls beneath it.
    // Exercise the privacy-preserving "Without measurement" path explicitly
    // instead of letting a simulated tap hit the consent text.
    const consentShown=await entry.$eval("#zp-analytics-consent",el=>!el.hidden);
    if(consentShown){
      await entry.click("#zp-analytics-deny");
      assert.equal(await entry.$eval("#zp-analytics-consent",el=>el.hidden),true,
        "Without-measurement choice must dismiss the consent overlay");
    }
    assert.ok(summary.ids.includes("porovnani-pujceni-postele"),"No anchor for calculator");
    assert.ok(summary.links.some(a=>a.href===origin+advisor+"#poradce-postel"),
      "Acquisition page no longer links to the fit-gated bed advisor");
    await entry.waitForSelector("#zp-bed-cost-comparison:not([hidden])",{timeout:15000});
    const fieldCount=await entry.$$eval("#zp-bed-cost-comparison input",nodes=>nodes.length);
    assert.equal(fieldCount,4,"Expected exactly four numeric inputs");
    const scriptLoaded=await entry.evaluate(()=>typeof compareBedCosts==="function");
    assert.ok(scriptLoaded,"Calculator JavaScript not running");
    const populate=async ({months,monthly,extras,purchase})=>{
      await entry.evaluate(values=>{
        for(const [id,v] of Object.entries(values)){
          const el=document.querySelector("#zp-bed-cost-"+id);
          if(!el)throw Error("No bed input "+id);
          el.value=v;
          el.dispatchEvent(new Event("input",{bubbles:true}));
        }
      },{"months":months,"monthly":monthly,"rental-extras":extras,"purchase":purchase});
    };
    const submit=async ()=>{
      await entry.click("#zp-bed-cost-comparison button[type=submit]");
      return normalize(await entry.$eval("#zp-bed-cost-result",el=>el.textContent));
    };
    const before=activity.length;
    await populate({months:"6",monthly:"900",extras:"500",purchase:"12000"});
    let result=await submit();
    assert.match(result,/Za 6 měsíců/);
    assert.match(result,/půjčení 5 ?900/);
    assert.match(result,/nákup 12 ?000/);
    assert.match(result,/6 ?100 [Kk]č levněji/);
    assert.match(result,/vratnou kauci/);
    await populate({months:"24",monthly:"950",extras:"0",purchase:"15000"});
    result=await submit();
    assert.match(result,/půjčení 22 ?800/);
    assert.match(result,/nákup 15 ?000/);
    assert.match(result,/koupě o 7 ?800 [Kk]č levněji/);
    await populate({months:"10",monthly:"1000",extras:"",purchase:"10000"});
    result=await submit();
    assert.match(result,/obě cesty finančně stejně/);
    // Regression from 0.8.139: HTML5 blocks submit on invalid months=0.
    // The old comparison must disappear already on input, before submission.
    await populate({months:"0",monthly:"900",extras:"",purchase:"10000"});
    result=normalize(await entry.$eval("#zp-bed-cost-result",el=>el.textContent));
    assert.match(result,/Vyplňte platné celé částky/);
    assert.doesNotMatch(result,/obě cesty finančně stejně|Za 10 měsíců/,
      "Old valid comparison must never remain visible after invalid edit");
    // User clicks with native form validation: submit handler is correctly
    // suppressed by the browser, but must not revive a stale total.
    const nativeValid=await entry.$eval("#zp-bed-cost-comparison",el=>el.checkValidity());
    assert.equal(nativeValid,false,"Months zero should fail native validation");
    await entry.click("#zp-bed-cost-comparison button[type=submit]");
    result=normalize(await entry.$eval("#zp-bed-cost-result",el=>el.textContent));
    assert.match(result,/Vyplňte platné celé částky/);
    assert.doesNotMatch(result,/obě cesty finančně stejně/);
    // Recover through native typing and blur, as a person actually corrects
    // an invalid numeric field. Programmatic value assignments plus synthetic
    // input alone do not simulate the browser's number-input focus/change
    // lifecycle reliably after native constraint validation blocks a submit.
    await entry.focus("#zp-bed-cost-months");
    await entry.keyboard.down("Control");
    await entry.keyboard.press("A");
    await entry.keyboard.up("Control");
    await entry.keyboard.type("12");
    await entry.keyboard.press("Tab");
    const restored=await entry.$eval("#zp-bed-cost-comparison",el=>({
      valid:el.checkValidity(),
      invalid:[...el.querySelectorAll("input")].filter(x=>!x.validity.valid)
        .map(x=>({id:x.id,value:x.value,reason:x.validationMessage}))
    }));
    assert.equal(restored.valid,true,
      "Corrected input should restore native validity: "+JSON.stringify(restored.invalid));
    result=normalize(await entry.$eval("#zp-bed-cost-result",el=>el.textContent));
    assert.match(result,/Údaje byly změněny/);
    assert.doesNotMatch(result,/Za 10 měsíců|obě cesty finančně stejně/);
    result=await submit();
    // Chrome can complete the click before the last input blur/change and
    // submit callbacks settle; require the fresh comparison, never accept
    // an obsolete or pending result as evidence of success.
    if(!/Za 12 měsíců/.test(result)) {
      await entry.waitForFunction(()=>document.querySelector("#zp-bed-cost-result")?.textContent?.includes("Za 12 měsíců"),{timeout:4000})
        .catch(async error=>{
          const state=await entry.$eval("#zp-bed-cost-comparison",el=>({valid:el.checkValidity(),activeField:document.activeElement?.id||null,resultState:el.querySelector("#zp-bed-cost-result")?.textContent?.slice(0,85)}));
          console.error("BED_COST_RECALC_STATE",JSON.stringify(state));
          throw error;
        });
      result=normalize(await entry.$eval("#zp-bed-cost-result",el=>el.textContent));
    }
    assert.match(result,/Za 12 měsíců/);
    assert.match(result,/půjčení 10 ?800/);
    assert.match(result,/nákup 10 ?000/);
    assert.match(result,/koupě o 800 [Kk]č levněji/);
    const newRequests=activity.slice(before);
    assert.ok(!newRequests.some(x=>x.method!=="GET"),"Calculator sent a non-GET request");
    assert.ok(!newRequests.some(x=>/(\?|#).*(900|12000|15000)/.test(x.url)),
      "Entered financial values leaked into a URL");
    const {page:bed,metadata:bedInfo}=await pageFor(advisor,false);
    try{
      assert.ok(bedInfo.links.some(a=>
        a.href===origin+acquisition+"#porovnani-pujceni-postele"),
        "Bed advisor missing calculator link");
    }finally{await bed.close();}
    assert.ok(!activity.some(x=>/googletagmanager\.com|google-analytics\.com/.test(x.url)),
      "Declining analytics must not load the Google Analytics runtime");
    assert.deepEqual(jsErrors,[],"JavaScript errors on real calculator page");
    console.log("LIVE_BED_COST",JSON.stringify({
      version,integrity:ready.integrity,affiliate_slots:ready.configured_total,
      page:acquisition,advisor,calculator_fields:fieldCount,
      scenarios:["rent_cheaper","buy_cheaper","equal","invalid_input_clears_stale_result","native_validation_blocks_submit","corrected_input_requires_recalculation"],
      reciprocal_advisor_link:true,
      merchant_clicks:0,post_requests_after_interaction:0,js_errors:jsErrors.length
    }));
  }finally{await entry.close();}
}finally{await browser.close();}
