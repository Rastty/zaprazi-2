import test from "node:test";
import assert from "node:assert/strict";
import { execFileSync } from "node:child_process";
import { fileURLToPath } from "node:url";
import {isExactAnchor,checkReadiness,requireAcceptedRelease,assertGuidance,assertPrimaryGuidance,assertNoGuidance,liveSearchCases,assertLiveEditorialSeo,liveEditorialSeoCases,getPage,assertLiveHomeAdvisorEntry,verifyLiveReleaseAndGuides} from "../scripts/verify-live-release-and-guides.mjs";
import {SOURCE_THEME_RELEASE} from "../scripts/lib/live-release.mjs";
const ready={release:"0.8.182",integrity:"ok",configured_total:25,slot_total:25};

test("production readback retries only transient network errors without changing its exact-host and no-redirect contract", async()=>{
 const url="https://zaprazi.cz/senior-nemuze-vstat-z-postele/";
 let calls=0;
 const waits=[];
 const fetcher=async (requested, options)=>{
   calls++;
   assert.equal(requested,url);
   assert.equal(options.redirect,"manual");
   assert.equal(options.method,"GET");
   assert.equal(options.headers["User-Agent"],"zaprazimonitor/1.0");
   assert.deepEqual(Object.keys(options.headers).sort(),["Accept","User-Agent"]);
   assert.equal(options.headers.Accept,"text/html,application/json");
   assert.ok(options.signal instanceof AbortSignal);
   if(calls<3)throw new TypeError("temporary network interruption");
   return {status:200,text:async()=>"<html>ready</html>",
     headers:{get:()=>"index, follow"}};
 };
 const page=await getPage(url,{fetcher,wait:async ms=>waits.push(ms)});
 assert.deepEqual(page,{body:"<html>ready</html>",xRobotsTag:"index, follow"});
 assert.equal(calls,3);
 assert.deepEqual(waits,[400,800]);
});

test("production readback fails closed on unsafe hosts, HTTP errors, bad payloads and exhausted transport retries", async()=>{
 const url="https://zaprazi.cz/senior-nemuze-vstat-z-postele/";
 let calls=0;
 const response=(status,body="ok")=>({status,text:async()=>body,
   headers:{get:()=>null}});
 const fetcher=async()=>{calls++;return response(302);};
 await assert.rejects(getPage("https://other.example/page",{fetcher,wait:async()=>{}}),/Only allow same-origin/);
 assert.equal(calls,0,"A foreign host must not be contacted");
 for (const unsafeUrl of [
   "http://zaprazi.cz/", "https://zaprazi.cz.evil.example/", "https://www.zaprazi.cz/",
   "https://user:pass@zaprazi.cz/", "https://zaprazi.cz:444/",
   "https://zaprazi.cz/wp-login.php", "https://zaprazi.cz/wp-admin/",
   "https://zaprazi.cz/wp-json/wp/v2/users", "https://zaprazi.cz/wp-json/zaprazi/v1/affiliate-readiness?context=edit",
   "https://zaprazi.cz/senior-nemuze-vstat-z-postele/#private",
   "https://zaprazi.cz/?s=unknown+visitor+term", "https://zaprazi.cz/?s=fotovoltaika&private=1"
 ]) await assert.rejects(getPage(unsafeUrl,{fetcher,wait:async()=>{}}));
 assert.equal(calls,0,"Unauthorized requests must never receive the monitor identity");
 await assert.rejects(getPage(url,{fetcher,wait:async()=>{}}),/GET failed/);
 assert.equal(calls,1,"A redirect is not a transient failure");
 await assert.rejects(getPage(url,{fetcher:async()=>{calls++;return response(200,"");},wait:async()=>{}}),/Unexpected payload size/);
 assert.equal(calls,2,"Invalid HTML must never be retried");
 const waits=[];
 await assert.rejects(getPage(url,{fetcher:async()=>{calls++;throw new TypeError("internal DNS details");},
   wait:async ms=>waits.push(ms)}),/LIVE_PUBLIC_TRANSIENT_FETCH_FAILURE/);
 assert.equal(calls,5);
 assert.deepEqual(waits,[400,800]);
});
test("verify version, integrity and complete affiliate slots, distinguish pending deploy",()=>{
 assert.deepEqual(checkReadiness(ready,"0.8.182"),{expected:"0.8.182",deployed:"0.8.182",release_matches:true});
 assert.equal(checkReadiness(ready,"0.8.183").release_matches,false);
 assert.throws(()=>checkReadiness({...ready,integrity:"broken"}),"Reject partial production");
 assert.throws(()=>checkReadiness({...ready,configured_total:24}),"Reject incomplete affiliate slots");
});
test("exact IDs, not strings hidden in marketing copy",()=>{
 assert.ok(isExactAnchor('<section id="presun-z-postele-na-vozik">', "presun-z-postele-na-vozik"));
 assert.ok(isExactAnchor("<div class='hul-nebo-choditko' id='hul-nebo-choditko'>", "hul-nebo-choditko"));
 assert.ok(!isExactAnchor('<p>presun-z-postele-na-vozik</p>', "presun-z-postele-na-vozik"));
 assert.ok(!isExactAnchor('<section id="presun-z-postele-na-vozik-old">',"presun-z-postele-na-vozik"));
 assert.ok(!isExactAnchor('<section data-id="presun-z-postele-na-vozik">',"presun-z-postele-na-vozik"));
 assert.ok(!isExactAnchor('<!-- <section id="presun-z-postele-na-vozik"> -->',"presun-z-postele-na-vozik"));
 assert.ok(!isExactAnchor('<script>const html = \'<section id="presun-z-postele-na-vozik">\';</script>',"presun-z-postele-na-vozik"));
 assert.ok(!isExactAnchor('<template><section id="presun-z-postele-na-vozik"></section></template>',"presun-z-postele-na-vozik"));
 assert.ok(isExactAnchor('<!-- old <div id="presun-z-postele-na-vozik"> --><section class="guide" id="presun-z-postele-na-vozik">',"presun-z-postele-na-vozik"));
});
test("search intent detection checks actual guidance block and excludes unrelated topics",()=>{
 const positive='<section class="zp-search-guidance"><a href="https://zaprazi.cz/navrat-z-nemocnice/#domaci-zdravotni-pece-nebo-pecovatelska-sluzba">Domácí péče</a></section>';
 assert.doesNotThrow(()=>assertGuidance(positive,"https://zaprazi.cz/navrat-z-nemocnice/#domaci-zdravotni-pece-nebo-pecovatelska-sluzba"));
 assert.throws(()=>assertGuidance('<p>domaci-zdravotni-pece-nebo-pecovatelska-sluzba</p>',"https://zaprazi.cz/navrat-z-nemocnice/#domaci-zdravotni-pece-nebo-pecovatelska-sluzba"));
 const target="https://zaprazi.cz/navrat-z-nemocnice/#domaci-zdravotni-pece-nebo-pecovatelska-sluzba";
 assert.throws(()=>assertGuidance('<section class="zp-search-guidance"><p>Bez odkazu</p></section><a href="'+target+'">Mimo sekci</a>',target),/guide link/);
 assert.throws(()=>assertGuidance('<section class="zp-search-guidance"><p>'+target+'</p></section>',target),/guide link/);
 assert.throws(()=>assertGuidance('<section class="zp-search-guidance"><a href="'+target+'?s=senior">Návod</a></section>',target),/guide link/);
 assert.doesNotThrow(()=>assertNoGuidance('<main>Žádné výsledky pro fotovoltaika</main>'));
 assert.throws(()=>assertNoGuidance(positive));
});

test("live guidance CTA must lead to first safe guide without carrying search terms",()=>{
 const target="https://zaprazi.cz/senior-malo-pije/#varovne-priznaky-malo-pije";
 const section=href=>'<section class="zp-search-guidance"><p>Praktické návody</p><div class="zp-hero-actions"><a class="zp-btn" href="'+href+'">Otevřít první praktický návod</a></div><a href="'+target+'">Více</a></section>';
 assert.doesNotThrow(()=>assertPrimaryGuidance(section(target),target));
 assert.throws(()=>assertPrimaryGuidance(section("https://zaprazi.cz/sobestacnost/"),target),"Wrong primary CTA");
 assert.throws(()=>assertPrimaryGuidance(section(target+"?s=senior"),target),"No query leakage");
 assert.throws(()=>assertPrimaryGuidance('<section class="zp-search-guidance"><a href="'+target+'">Poznámka</a></section>',target),"Missing primary action");
});

test("production acceptance queries match real PHP safety-first search router",()=>{
  // Run the actual deterministic router (no WordPress, network or health data).
  // This catches stale hard-coded live expectations when a new safe guide
  // takes precedence over a generic page, without masking real live drift.
  const queries=liveSearchCases.map(({term})=>term);
  const encoded=Buffer.from(JSON.stringify(queries),"utf8").toString("base64");
  const php='require "src/seo/search-guidance.php"; '+
    '$terms=json_decode(base64_decode("'+encoded+'"),true); '+
    'echo json_encode(array_map(static fn($term) => zaprazi_2_search_guidance_for_query($term)[0][0] ?? null, $terms));';
  const stdout=execFileSync("php",["-r",php],{
    cwd:fileURLToPath(new URL("../",import.meta.url)),
    encoding:"utf8",timeout:10000
  });
  assert.deepEqual(JSON.parse(stdout),liveSearchCases.map(({target})=>target));
});


test("live SEO smoke requires unique intent-specific description and exact HTTPS canonical",()=>{
  const entry=liveEditorialSeoCases[0];
  const description="Jak zajistit zdravotnickou dopravu seniora k lékaři, kdy řešit doprovod a co předem ověřit s lékařem a poskytovatelem služby.";
  const head=(meta,canonical,robots="")=>"<html><head>"+meta+canonical+robots+"</head><body>Průvodce</body></html>";
  const meta='<meta content="'+description+'" name="description">';
  const canonical='<link href="https://zaprazi.cz'+entry.path+'" rel="canonical">';
  const valid=head(meta,canonical);
  assert.equal(assertLiveEditorialSeo(valid,entry).path,entry.path);
  assert.throws(()=>assertLiveEditorialSeo(head("",canonical),entry),/exactly one/);
  assert.throws(()=>assertLiveEditorialSeo(head(meta+meta,canonical),entry),/exactly one/);
  assert.throws(()=>assertLiveEditorialSeo(head('<meta name="description" content="Krátké">',canonical),entry),/implausible/);
  assert.throws(()=>assertLiveEditorialSeo(head(meta,canonical.replace("https:","http:")),entry),/Canonical/);
  assert.throws(()=>assertLiveEditorialSeo(head(meta,canonical,'<meta name="robots" content="noindex,follow">'),entry),/noindex/);
  assert.throws(()=>assertLiveEditorialSeo(head(meta,canonical,'<meta name="googlebot" content="nofollow noindex">'),entry),/noindex/);
  assert.throws(()=>assertLiveEditorialSeo(head(meta,canonical,'<meta name="robots" content="follow; none">'),entry),/noindex/);
  assert.throws(()=>assertLiveEditorialSeo(valid,entry,"googlebot: noindex, nofollow"),/noindex/);
  assert.throws(()=>assertLiveEditorialSeo(valid,entry,"none"),/noindex/);
  assert.doesNotThrow(()=>assertLiveEditorialSeo(valid,entry,"index, follow"));
  assert.throws(()=>assertLiveEditorialSeo(head(meta,canonical),liveEditorialSeoCases[1]),/Wrong intent|Canonical/);
  assert.equal(liveEditorialSeoCases.length,4);
});

test("pending production release may be reported in a predeploy PR but never pass scheduled acceptance",()=>{
 const pending=checkReadiness(ready,"0.8.191");
 assert.equal(pending.release_matches,false);
 assert.doesNotThrow(()=>requireAcceptedRelease(pending,"pull_request"));
 for(const event of ["schedule","workflow_dispatch","push",undefined]){
   assert.throws(()=>requireAcceptedRelease(pending,event),/PENDING_DEPLOY/);
 }
 const matched=checkReadiness(ready,"0.8.182");
 for(const event of ["schedule","workflow_dispatch","push","pull_request",undefined]){
   assert.doesNotThrow(()=>requireAcceptedRelease(matched,event));
 }
});


test("0.8.249 live homepage must prove exact version, three safe actions and the actual focusable Advisor handoff",()=>{
 const valid='<html><head><meta name="zaprazi-release" content="0.8.249"><meta name="zaprazi-integrity" content="ok"></head><body>'+
 '<section class="zp-hero zp-home-hero"><div class="zp-hero-actions">'+
 '<a href="https://zaprazi.cz/senior-spadl-doma/#prvni-krok-pad">Pád</a>'+
 '<a href="https://zaprazi.cz/navrat-z-nemocnice/">Návrat</a>'+
 '<a class="zp-text-link" data-zp-journey="advisor" href="#poradce">Poradce</a></div></section>'+
 '<section id="co-resite"></section><section id="poradce" tabindex="-1"><div id="zp-mobility-advisor"></div></section></body></html>';
 assert.deepEqual(assertLiveHomeAdvisorEntry(valid,"0.8.249"),{
  release:"0.8.249",integrity:"ok",hero_actions:3,advisor_handoff:"verified"
 });
 for(const bad of [
  valid.replace("0.8.249","0.8.248"),
  valid.replace('content="ok"','content="partial"'),
  valid.replace('href="#poradce"','href="#co-resite"'),
  valid.replace('data-zp-journey="advisor"','data-zp-journey="other"'),
  valid.replace('href="#poradce"','href="/?answer=x#poradce"'),
  valid.replace('tabindex="-1"','tabindex="0"'),
  valid.replace('<section id="poradce"','<section data-id="poradce"'),
  valid.replace('<div id="zp-mobility-advisor"></div>','<!-- <div id="zp-mobility-advisor"></div> -->'),
  valid.replace('<a href="https://zaprazi.cz/navrat-z-nemocnice/">Návrat</a>','<a href="https://zaprazi.cz/navrat-z-nemocnice/" rel="sponsored">Návrat</a>'),
  valid.replace('</a></div></section>','</a><a href="#co-resite">Fourth</a></div></section>')
 ]) assert.throws(()=>assertLiveHomeAdvisorEntry(bad,"0.8.249"));
});

test("native acceptance uses the WEDOS monitor identity for both historically rejected paths without retrying HTTP 401",async t=>{
  const origin="https://zaprazi.cz",release=SOURCE_THEME_RELEASE;
  const readiness=origin+"/wp-json/zaprazi/v1/affiliate-readiness";
  const guide=origin+"/senior-nemuze-vstat-z-postele/";
  const homepage='<html><head><meta name="zaprazi-release" content="'+release+'"><meta name="zaprazi-integrity" content="ok"></head><body>'+
    '<section class="zp-hero zp-home-hero"><div class="zp-hero-actions">'+
    '<a href="https://zaprazi.cz/senior-spadl-doma/#prvni-krok-pad">Pád</a>'+
    '<a href="https://zaprazi.cz/navrat-z-nemocnice/">Návrat</a>'+
    '<a class="zp-text-link" data-zp-journey="advisor" href="#poradce">Poradce</a></div></section>'+
    '<section id="co-resite"></section><section id="poradce" tabindex="-1"><div id="zp-mobility-advisor"></div></section></body></html>';
  let requests=[],blocked;
  t.mock.method(globalThis,"fetch",async(url,options)=>{
    requests.push(url);
    assert.equal(options.method,"GET");
    assert.equal(options.redirect,"manual");
    assert.equal(options.headers["User-Agent"],"zaprazimonitor/1.0");
    assert.deepEqual(Object.keys(options.headers).sort(),["Accept","User-Agent"]);
    if(url===blocked)return {status:401,text(){assert.fail("blocked body must not be read");}};
    if(url===readiness)return new Response(JSON.stringify({...ready,release}),{status:200});
    if(url===origin+"/")return new Response(homepage,{status:200});
    assert.fail("Unexpected fixture request");
  });
  for (const [url,expected] of [
    [origin+"/",[readiness,origin+"/"]],
    [guide,[readiness,origin+"/",guide]]
  ]) {
    blocked=url;requests=[];
    await assert.rejects(verifyLiveReleaseAndGuides(),/GET failed .*\(401\)/);
    assert.deepEqual(requests,expected,"Only one request must reach the rejected public URL");
  }
});

test("exact existing synthetic public search requests retain the monitor identity",async()=>{
  for(const term of [...liveSearchCases.map(x=>x.term),"fotovoltaika","malo pije cerpadlo"]){
    const u=new URL("https://zaprazi.cz/");
    u.searchParams.set("s",term);
    await getPage(u.href,{fetcher:async(url,options)=>{
      assert.equal(url,u.href);
      assert.equal(options.headers["User-Agent"],"zaprazimonitor/1.0");
      assert.equal(options.redirect,"manual");
      return new Response("mock public page",{status:200});
    },wait:async()=>assert.fail("No retry expected")});
  }
});
