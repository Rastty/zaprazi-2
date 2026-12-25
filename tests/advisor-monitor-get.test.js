import test from "node:test";
import assert from "node:assert/strict";
import {readFileSync} from "node:fs";
import {createAdvisorMonitorGet} from "../scripts/lib/advisor-monitor-get.mjs";

const origin="https://zaprazi.cz";
const ready=origin+"/wp-json/zaprazi/v1/affiliate-readiness";
function fixture(records=[]){
  const calls=[];
  const get=createAdvisorMonitorGet({fetcher:async(url,init)=>{
    calls.push({url,init});
    const result=records.shift()??{status:200};
    return {...result,url,status:result.status,headers:new Headers(result.headers)};
  }});
  return {calls,get};
}
test("existing public GETs receive the approved monitor identity with no credentials or redirects",async()=>{
  const {calls,get}=fixture();
  const routes=["/wp-json/zaprazi/v1/affiliate-readiness","/sitemap_index.xml","/page-sitemap2.xml",
    "/robots.txt","/wp-sitemap.xml","/?p=6801","/wp-json/wp/v2/posts?status=publish&per_page=100&page=1&_fields=id,slug,content",
    "/wp-json/wp/v2/pages?per_page=1","/wp-json/wp/v2/posts/6801?_fields=id,slug,content",
    "/wp-json/wp/v2/posts/8105?_fields=id,content","/wp-json/wp/v2/posts/8106?_fields=id,content",
    "/solarni-panely-v-praxi-inspirace-pro-zemedelce/","/choditka-pro-seniory/","/vstavani-z-kresla-pro-seniora/","/prevoz-seniora-k-lekari/","/schody-pro-seniora-doma/"];
  for(const path of routes)await get(origin+path,{headers:{Accept:"application/json"},redirect:"manual"});
  for(const {init} of calls){
    assert.equal(init.method,"GET");assert.equal(init.credentials,"omit");assert.equal(init.redirect,"manual");
    assert.equal(init.headers.get("User-Agent"),"zaprazimonitor/1.0");
    assert.equal(init.headers.get("Accept"),"application/json");assert.equal(init.headers.has("Authorization"),false);
  }
  assert.equal(calls.length,routes.length);
});
test("deny off-host, HTTP, credentials, protected paths, arbitrary queries and mutations before network",async()=>{
  const {calls,get}=fixture();
  for(const url of ["https://evil.example/robots.txt","http://zaprazi.cz/robots.txt","https://zaprazi.cz:444/robots.txt",
    "https://x@zaprazi.cz/robots.txt","https://zaprazi.cz.evil.example/robots.txt",origin+"/wp-admin/",
    origin+"/wp-login.php",origin+"/wp-json/wp/v2/users",origin+"/go/x/",origin+"/robots.txt#secret",
    origin+"/?p=6802",origin+"/?p=6801&preview=true",origin+"/wp-json/wp/v2/posts?status=draft",
    origin+"/sitemap_index.xml?token=x",origin+"/some-other-public-page/"])await assert.rejects(get(url),/MONITOR_/);
  for(const opt of [{method:"POST"},{body:"x"},{headers:{Authorization:"token"}},{headers:{Cookie:"secret"}},
    {headers:{"X-API-Key":"secret"}},{credentials:"include"},{headers:{"User-Agent":"pretend"}},{mode:"cors"}])
    await assert.rejects(get(ready,opt),/MONITOR_/);
  assert.equal(calls.length,0);
});
test("archive tombstone preserves 404/410 and exact recorded one-hop canonical redirect only",async()=>{
  for(const status of [404,410]){
    const f=fixture([{status}]);assert.equal((await f.get(origin+"/?p=6801")).status,status);
    assert.equal(f.calls.length,1);
    const redirected=fixture([{status:301,headers:{location:"/efektivni-solarni-system-minimalizace-ztrat-prenosu/"}},{status}]);
    assert.equal((await redirected.get(origin+"/?p=6801",{redirect:"follow"})).status,status);
    assert.equal(redirected.calls.length,2);
  }
  for(const status of [200,401,429]){
    const f=fixture([{status}]);assert.equal((await f.get(origin+"/?p=6801")).status,status);
    assert.equal(f.calls.length,1);
  }
  for(const location of ["https://evil.example/","/wp-admin/","/efektivni-solarni-system-minimalizace-ztrat-prenosu/?secret=x","/"]){
    const f=fixture([{status:302,headers:{location}}]);await assert.rejects(f.get(origin+"/?p=6801"),/MONITOR_UNAPPROVED_REDIRECT/);
    assert.equal(f.calls.length,1);
  }
  const f=fixture([{status:302,headers:{location:"/efektivni-solarni-system-minimalizace-ztrat-prenosu/"}},{status:302}]);
  await assert.rejects(f.get(origin+"/?p=6801"),/MONITOR_UNAPPROVED_REDIRECT/);assert.equal(f.calls.length,2);
});
test("manual and error redirect modes stay non-following; 401/429 never retry",async()=>{
  const f=fixture([{status:302,headers:{location:"https://evil.example"}},{status:401},{status:429}]);
  assert.equal((await f.get(ready,{redirect:"manual"})).status,302);
  assert.equal((await f.get(ready,{redirect:"error"})).status,401);
  assert.equal((await f.get(ready,{redirect:"manual"})).status,429);
  assert.deepEqual(f.calls.map(x=>x.init.redirect),["manual","error","manual"]);
});
test("allow only separately source-scoped material pages and sitemap leaves; all media stays outside monitor identity",async()=>{
  const calls=[];
  const get=createAdvisorMonitorGet({extraPaths:["/material-guide/","/wp-admin/","/go/"],xmlLeaf:true,
    fetcher:async(url)=>{calls.push(url);return {url,status:200};}});
  for(const path of ["/material-guide/","/post-sitemap3.xml"])
    await get(origin+path);
  for(const path of ["/wp-admin/","/go/","/other-guide/","/wp-config.xml",
     "/wp-content/uploads/2026/10/private.png","/wp-content/uploads/2026/10/Zaprazi-2.0-%E2%80%94-ikona-webu-512-px-340x340.png","/wp-content/uploads/2026/10/cropped-zaprazi-site-icon-512-32x32.png","/material-guide/?private=x", "/post-sitemap3.xml?private=x"])
    await assert.rejects(get(origin+path),/MONITOR_/);
  assert.equal(calls.length,2);
});
test("all approved direct source readers use the scoped helper, no browser/merchant interception added",()=>{
  const files=["scripts/audit-live-basic-consent-236.mjs","scripts/audit-live-bed-cost.mjs","scripts/audit-live-night-wc-navigation.mjs","scripts/audit-live-search-guidance.mjs","scripts/audit-live-problem-guides.mjs","scripts/audit-live-care-workday-212.mjs","scripts/audit-live-rollator-doorway-213.mjs","scripts/audit-live-schema-material-dates-216.mjs","scripts/audit-live-walker-hub.mjs","scripts/audit-live-wheelchair-doorway.mjs","scripts/audit-live-bathroom-measurements.mjs","scripts/audit-live-bathroom-result-handoff.mjs","scripts/audit-live-result-measurement-tab.mjs","scripts/audit-live-reimbursement-tab.mjs","scripts/audit-live-bathroom-product-provenance.mjs","scripts/audit-live-mobility-acquisition-184.mjs","scripts/audit-live-mobility-direct-entry-193.mjs","scripts/audit-live-mobility-hub-194.mjs","scripts/audit-live-consent-footer-195.mjs","scripts/audit-live-insurance-model-identity-196.mjs","scripts/audit-live-walker-safety-197.mjs","scripts/audit-live-walker-hero-198.mjs","scripts/audit-live-insurance-first-199.mjs","scripts/audit-live-mobility-guide-handoff-200.mjs","scripts/audit-live-mobility-first-action-187.mjs","scripts/audit-live-editorial-advisor-funnel-188.mjs","scripts/audit-live-sukl-handoff-189.mjs","scripts/audit-live-indoor-walker-doorway-190.mjs","scripts/audit-live-indoor-walker-threshold-191.mjs","scripts/audit-legacy-cohort-preflight.mjs","tests/production-advisor-smoke.mjs","scripts/audit-live-chair-handoff-245.mjs","scripts/audit-live-transport-mobility-248.mjs"];
  for(const path of files){
    const s=readFileSync(new URL("../"+path,import.meta.url),"utf8");
    assert.match(s,/advisor-monitor-get\.mjs/,path);
    const direct=[...s.matchAll(/\bfetch\s*\(/g)];
    if(path==="tests/production-advisor-smoke.mjs"){
      assert.equal(direct.length,1,"existing public favicon GET must stay unchanged, not get monitor identity");
      assert.match(s,/const iconResponse = await fetch\(brand\.icons\[0\]\.href\);/);
    }else assert.equal(direct.length,0,path);
    assert.match(s,/\b(?:advisorMonitorGet|schemaMonitorGet|publicFetch)\b/,path);
    assert.doesNotMatch(s,/setUserAgent\(|setExtraHTTPHeaders\(/,path);
  }
  const legacy=readFileSync(new URL("../scripts/audit-legacy-cohort-preflight.mjs",import.meta.url),"utf8");
  assert.match(legacy,/old\.status!==404&&old\.status!==410/);
  const smoke=readFileSync(new URL("../tests/production-advisor-smoke.mjs",import.meta.url),"utf8");
  assert.match(smoke,/assert\.equal\(response\.status, 200, "SEO endpoint must be public:/);
  assert.match(smoke,/base==="https:\/\/zaprazi\.cz"\?advisorMonitorGet:fetch/);
  assert.match(smoke,/auditPublicSitemap\(createAdvisorMonitorGet\(\{xmlLeaf:true\}\)\)/);
});
