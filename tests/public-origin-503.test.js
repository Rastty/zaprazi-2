import test from "node:test";
import assert from "node:assert/strict";
import {readFileSync} from "node:fs";
import {recoverPublicGet503,recoverGuardedBrowser503,allowGuarded503Request}
  from "../scripts/lib/public-origin-503.mjs";
import {getPage} from "../scripts/verify-live-release-and-guides.mjs";
import {createAdvisorMonitorGet} from "../scripts/lib/advisor-monitor-get.mjs";
const origin="https://zaprazi.cz", url=origin+"/madlo-k-wc-pro-seniory/";
const init={method:"GET",redirect:"manual",headers:{Accept:"text/html"}};
const fixed=(status,url)=>({status,url,redirected:false,headers:new Headers(),text:async()=>"<html>verified</html>"});
const quiet=()=>{};
const repeat=(calls,status=200)=>async (url,options)=>{calls.push({url,options});return fixed(status,url);};
test("an exact terminal public GET 503 repeats exactly once after 3s with a bounded noncredentialed GET",async()=>{
 const calls=[],waits=[];
 const next=await recoverPublicGet503(fixed(503,url),url,init,repeat(calls),{wait:async ms=>waits.push(ms),log:quiet});
 assert.equal(next.status,200);assert.deepEqual(waits,[3000]);assert.equal(calls.length,1);
 assert.equal(calls[0].url,url);assert.equal(calls[0].options.method,"GET");
 assert.equal(calls[0].options.redirect,"manual");assert.equal(calls[0].options.credentials,"omit");
 assert.ok(calls[0].options.signal instanceof AbortSignal);
 const persistent=await recoverPublicGet503(fixed(503,url),url,init,repeat(calls,503),{wait:async()=>{},log:quiet});
 assert.equal(persistent.status,503);assert.equal(calls.length,2);
});
test("no HTTP other than 503, unverified response/redirect, protected path, query, credentials or expired request can repeat",async()=>{
 const calls=[],opts={wait:async()=>assert.fail("no wait"),log:quiet};
 for(const status of [200,401,403,404,429,500,502,504])assert.equal((await recoverPublicGet503(fixed(status,url),url,init,repeat(calls),opts)).status,status);
 for(const u of ["http://zaprazi.cz/","https://evil.example/","https://x@zaprazi.cz/","https://zaprazi.cz:444/","https://zaprazi.cz/go/merchant/","https://zaprazi.cz/wp-admin/","https://zaprazi.cz/wp-json/wp/v2/users","https://zaprazi.cz/?s=private","https://zaprazi.cz/?p=6801&preview=true","https://zaprazi.cz/#secret"])
   await recoverPublicGet503(fixed(503,u),u,init,repeat(calls),opts);
 for(const res of [{...fixed(503,url),redirected:true},{...fixed(503,url),url:""},fixed(503,origin+"/")])
   await recoverPublicGet503(res,url,init,repeat(calls),opts);
 for(const altered of [{...init,method:"POST"},{...init,redirect:"follow"},{...init,credentials:"include"},{...init,headers:{Authorization:"token"}},{...init,headers:{Cookie:"cookie"}},{...init,headers:{"X-Anything":"private"}},{...init,body:"x"},{...init,signal:AbortSignal.abort()}])
   await recoverPublicGet503(fixed(503,url),url,altered,repeat(calls),opts);
 assert.equal(calls.length,0);
});
test("transport failure or redirect on the one repeat retains failure, never accepts challenge/degraded content",async()=>{
 const first=fixed(503,url),wait=async()=>{};
 assert.equal(await recoverPublicGet503(first,url,init,async()=>{throw Error("transport");},{wait,log:quiet}),first);
 assert.equal(await recoverPublicGet503(first,url,init,async()=>({...fixed(200,url),redirected:true}),{wait,log:quiet}),first);
 assert.equal((await recoverPublicGet503(first,url,init,async()=>fixed(401,url),{wait,log:quiet})).status,401);
 const controller=new AbortController();
 assert.equal(await recoverPublicGet503(first,url,{...init,signal:controller.signal},async()=>assert.fail("cancelled"),{wait:async()=>controller.abort(),log:quiet}),first);
});
test("native acceptance fetch and advisor reader recover the verified 503, preserving 401/403 failure and one budget",async()=>{
 const calls=[],waits=[];
 const html=await getPage(origin+"/",{fetcher:async(u,o)=>{calls.push([u,o.method,o.redirect]);return fixed(calls.length===1?503:200,u);},wait:async ms=>waits.push(ms)});
 assert.match(html.body,/verified/);assert.equal(calls.length,2);assert.deepEqual(waits,[3000]);
 let n=0;const get=createAdvisorMonitorGet({fetcher:async(u,o)=>{n++;assert.equal(o.credentials,"omit");return fixed(n===1?503:200,u);},wait:async ms=>assert.equal(ms,3000)});
 assert.equal((await get(origin+"/wp-json/zaprazi/v1/affiliate-readiness")).status,200);assert.equal(n,2);
 n=0;const fail=createAdvisorMonitorGet({fetcher:async u=>{n++;return fixed(503,u);},wait:async()=>{}});
 assert.equal((await fail(origin+"/wp-json/zaprazi/v1/affiliate-readiness")).status,503);assert.equal(n,2);
 n=0;const deny=createAdvisorMonitorGet({fetcher:async u=>{n++;return fixed(401,u);},wait:async()=>assert.fail("401 wait")});
 assert.equal((await deny(origin+"/wp-json/zaprazi/v1/affiliate-readiness")).status,401);assert.equal(n,1);
});
function browserFixture(target=url){
 const frame={},page={url:()=>target,mainFrame:()=>frame};
 const request=(u=target,method="GET",nav=true,redirects=[])=>({url:()=>u,method:()=>method,frame:()=>frame,isNavigationRequest:()=>nav,redirectChain:()=>redirects});
 const response=(status=503,u=target,redirects=[])=>({status:()=>status,url:()=>u,request:()=>request(u,"GET",true,redirects)});
 return {page,request,response};
}
test("exact existing guarded browser HTTP 503 retries same GET once with shorter navigation timeout",async()=>{
 const {page,request,response}=browserFixture();
 const waits=[],calls=[];
 assert.equal(allowGuarded503Request(page,request()),true);
 const result=await recoverGuardedBrowser503(page,url,{waitUntil:"networkidle2",timeout:35000},response(),async options=>{
   calls.push(options);assert.equal(allowGuarded503Request(page,request()),true);
   assert.equal(allowGuarded503Request(page,request(origin+"/wp-content/theme.js","GET",false)),true);
   return response(200);
 },{wait:async ms=>waits.push(ms),log:quiet});
 assert.equal(result.status(),200);assert.deepEqual(waits,[3000]);assert.deepEqual(calls,[{waitUntil:"networkidle2",timeout:15000}]);
});
test("browser cannot recover unguarded, private, redirected, wrong-status navigation; unsafe repeat fails closed",async()=>{
 const {page,request,response}=browserFixture();
 const first=response();const never={wait:async()=>assert.fail("unexpected wait"),log:quiet};
 assert.equal(await recoverGuardedBrowser503(page,url,{},first,async()=>assert.fail("unguarded"),never),first);
 allowGuarded503Request(page,request());
 for(const status of [401,403,404,429,500,502,504])assert.equal((await recoverGuardedBrowser503(page,url,{},response(status),async()=>assert.fail("wrong status"),never)).status(),status);
 assert.equal((await recoverGuardedBrowser503(page,url,{},response(503,url,[{}]),async()=>assert.fail("redirect chain"),never)).status(),503);
 for(const unsafe of [origin+"/wp-admin/",origin+"/go/merchant/",origin+"/?s=private",url+"#answers"]){
   const f=browserFixture(unsafe);allowGuarded503Request(f.page,f.request());
   assert.equal((await recoverGuardedBrowser503(f.page,unsafe,{},f.response(),async()=>assert.fail("unsafe route"),never)).status(),503);
 }
 for(const bad of [request("https://evil.example/"),request(origin+"/"),request(url,"POST"),request(origin+"/wp-admin/a","GET",false),request(origin+"/go/merchant/","GET",false)]){
   let n=0;
   const result=await recoverGuardedBrowser503(page,url,{timeout:35000},first,async()=>{
     n++;assert.equal(allowGuarded503Request(page,bad),false);return response(200);
   },{wait:async()=>{},log:quiet});
   assert.equal(result,first);assert.equal(n,1);
 }
 const persistent=await recoverGuardedBrowser503(page,url,{timeout:10000},first,async()=>response(),{wait:async()=>{},log:quiet});
 assert.equal(persistent.status(),503);
});
test("source contracts: every new browser retry has its original interception and exact direct navigation",()=>{
 const files=["scripts/audit-live-basic-consent-236.mjs","scripts/audit-live-bed-cost.mjs","scripts/audit-live-mobility-offer-parity.mjs","scripts/audit-live-mobility-specialist-offers-230.mjs","scripts/audit-live-night-wc-navigation.mjs","scripts/audit-live-search-guidance.mjs","scripts/audit-live-care-workday-212.mjs","scripts/audit-live-rollator-doorway-213.mjs","scripts/audit-live-transport-rate-214.mjs","scripts/audit-live-sukl-november-215.mjs","scripts/audit-live-walker-hub.mjs","scripts/audit-live-wheelchair-doorway.mjs","scripts/audit-live-bathroom-measurements.mjs","scripts/audit-live-bathroom-result-handoff.mjs","scripts/audit-live-result-measurement-tab.mjs","scripts/audit-live-reimbursement-tab.mjs","scripts/audit-live-bathroom-product-provenance.mjs","scripts/audit-live-mobility-direct-entry-193.mjs","scripts/audit-live-mobility-hub-194.mjs","scripts/audit-live-consent-footer-195.mjs","scripts/audit-live-insurance-model-identity-196.mjs","scripts/audit-live-walker-safety-197.mjs","scripts/audit-live-walker-hero-198.mjs","scripts/audit-live-insurance-first-199.mjs","scripts/audit-live-mobility-guide-handoff-200.mjs","scripts/audit-live-insurance-prep-201.mjs","scripts/audit-live-walker-acquisition-202.mjs","scripts/audit-live-walker-next-step-events-203.mjs","scripts/audit-live-mobility-first-action-187.mjs","scripts/audit-live-editorial-advisor-funnel-188.mjs","scripts/audit-live-sukl-handoff-189.mjs","scripts/audit-live-indoor-walker-doorway-190.mjs","scripts/audit-live-indoor-walker-threshold-191.mjs","scripts/audit-live-editorial-seo.mjs"];
 for(const path of files){
   const s=readFileSync(new URL("../"+path,import.meta.url),"utf8");
   assert.match(s,/setRequestInterception\(true\)/,path);
   assert.match(s,/allowGuarded503Request\(/,path);
   assert.match(s,/(?:guardedBrowserGoto503|recoverGuardedBrowser503)\(/,path);
   assert.match(s,/await \w+\.goto\(/,path);
   assert.doesNotMatch(s,/setUserAgent\(|setExtraHTTPHeaders\(/,path);
 }
 const actual=readFileSync(new URL("../scripts/audit-live-bathroom-product-provenance.mjs",import.meta.url),"utf8");
 assert.match(actual,/path:"\/madlo-k-wc-pro-seniory\//);
 assert.match(actual,/assert\.equal\(response\?\.status\(\),200\);/);
 const editorial=readFileSync(new URL("../scripts/audit-live-editorial-seo.mjs",import.meta.url),"utf8");
 assert.match(editorial,/await lockEditorialMainFrame\(page,path\);\s*const response=await page\.goto\(base\+path/);
});
