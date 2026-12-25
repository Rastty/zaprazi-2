import test from "node:test";
import assert from "node:assert/strict";
import {SOURCE_THEME_RELEASE} from "../scripts/lib/live-release.mjs";
import {RELEASE_CHECK_PATHS} from "../scripts/audit-live-release-coherence.mjs";
import {inspectPendingReadiness,observePublicDeploy,verifyInsuranceFirstAnswer,verifyInsuranceSearchHero,verifyMobilityGuideHandoffs,decideDispatch,
  dispatchWhenReady,verifyChairMobilityHandoff,verifyStairsContextualJourneys,verifyWheelchairReimbursement268} from "../scripts/auto-postdeploy-qa.mjs";
import {auditLiveChairHandoff} from "../scripts/audit-live-chair-handoff-245.mjs";

const origin="https://zaprazi.cz";
const readinessUrl=origin+"/wp-json/zaprazi/v1/affiliate-readiness";
const sha="a".repeat(40),token="test-mocked-placeholder-not-real";
const readiness=(release=SOURCE_THEME_RELEASE)=>({
  release,integrity:"ok",slot_total:25,configured_total:25,
  groups:{mobility:{total:3,configured:3,missing:[]},bathroom:{total:22,configured:22,missing:[]}}
});
const html=(release=SOURCE_THEME_RELEASE,integrity="ok")=>
  '<!doctype html><head><meta name="zaprazi-release" content="'+release+
  '"><meta name="zaprazi-integrity" content="'+integrity+'"></head>';
const insurancePage=(release="0.8.199")=>html(release)+
  '<section class="zp-section" id="rychla-cesta-na-epoukaz">'+
    '<h2>Jak získat chodítko na pojišťovnu?</h2>'+
    '<ol><li>Ověřte bezpečný typ pomůcky</li>'+
      '<li>Zeptejte se předepisujícího lékaře na možnost ePoukazu</li>'+
      '<li>U oprávněného výdejce ověřte přesný model</li></ol>'+
    '<p>Neplaťte předem v očekávání zpětného proplacení.</p>'+
    '<a href="https://zaprazi.cz/#poradce">Otevřít poradce</a>'+
    '<a href="https://www.vzp.cz/o-nas/tiskove-centrum/otazky-tydne/proplaceni-choditka">VZP</a>'+
  '</section>';
const historicalRun=(status="completed",conclusion="success",head_sha=sha)=>({
  event:"workflow_dispatch",head_branch:"main",head_sha,status,conclusion
});

test("old 0.8.198 live is a pending deploy, never an accepted 0.8.199",async()=>{
  const observed=[];
  const fetchMock=async(url,options)=>{
    observed.push({url,options});
    return {status:200,url,json:async()=>readiness("0.8.198")};
  };
  const state=await observePublicDeploy(fetchMock,"0.8.199");
  assert.deepEqual(state,{status:"pending_wp_pull_and_deploy",
    source_release:"0.8.199",live_release:"0.8.198"});
  assert.equal(observed.length,1,"Do not probe all pages or request QA before deploy");
  assert.equal(observed[0].url,readinessUrl);
  assert.equal(observed[0].options.method,"GET");
  assert.equal(observed[0].options.redirect,"error");
  assert.equal(await dispatchWhenReady(state,{}),"no_dispatch_unverified_public_release");
});

test("0.8.199 must serve five coherent pages including its real ePoukaz answer before QA",async()=>{
  const called=[];
  const fetchMock=async(url,options)=>{
    called.push({url,options});
    return {status:200,url,
      json:async()=>readiness("0.8.199"),
      text:async()=>url===origin+"/choditko-na-pojistovnu/"?insurancePage():html("0.8.199")};
  };
  const state=await observePublicDeploy(fetchMock,"0.8.199");
  assert.deepEqual(state,{status:"ready_for_full_qa",source_release:"0.8.199",
    live_release:"0.8.199",pages:5,insurance_first_answer:"verified",
    affiliate_slots:25,readiness_checks:2});
  assert.deepEqual(called.map(c=>c.url),[
    readinessUrl,...RELEASE_CHECK_PATHS.map(p=>origin+p),
    origin+"/choditko-na-pojistovnu/",readinessUrl
  ]);
  assert.ok(called.every(c=>c.options.method==="GET"&&c.options.redirect==="error"));
  assert.ok(called.every(c=>c.options.headers["User-Agent"]==="zaprazimonitor/1.0"));
  assert.ok(called.every(c=>Object.keys(c.options.headers).sort().join(",")==="Accept,Cache-Control,User-Agent"));
  assert.ok(called.every(c=>!c.url.includes("?")));
  assert.ok(called.every(c=>c.url.startsWith(origin)));
});


test("0.8.199 feature gate blocks missing, stale or unsafe ePoukaz content",async()=>{
  assert.equal(verifyInsuranceFirstAnswer(insurancePage(),"0.8.199"),true);
  for(const bad of [
    html("0.8.199"),
    insurancePage("0.8.198"),
    insurancePage().replace("U oprávněného výdejce ověřte přesný model",""),
    insurancePage().replace("Neplaťte předem v očekávání zpětného proplacení.",""),
    insurancePage().replace("https://zaprazi.cz/#poradce","https://example.org/"),
    insurancePage().replace("https://www.vzp.cz/o-nas/tiskove-centrum/otazky-tydne/proplaceni-choditka",
      "https://merchant.example/"),
    insurancePage().replace("</ol>","<li>Kupte bez posouzení</li></ol>"),
    insurancePage().replace("</section>","<form><input name='health'></form></section>"),
    insurancePage()+insurancePage()
  ]) assert.throws(()=>verifyInsuranceFirstAnswer(bad,"0.8.199"));
  assert.throws(()=>verifyInsuranceFirstAnswer(insurancePage(),"0.8.200"));

  // Matching metadata on the generic four pages MUST NOT hide stale/missing
  // content on the most important changed URL in this release.
  for(const feature of [html("0.8.199"),insurancePage("0.8.198"),
    insurancePage().replace("Neplaťte předem v očekávání zpětného proplacení.","")]){
    const requested=[];
    const result=await observePublicDeploy(async url=>{
      requested.push(url);
      return {status:200,url,json:async()=>readiness("0.8.199"),
        text:async()=>url===origin+"/choditko-na-pojistovnu/"?feature:html("0.8.199")};
    },"0.8.199");
    assert.equal(result.status,"blocked_mixed_or_incomplete_live_release");
    assert.ok(requested.includes(origin+"/choditko-na-pojistovnu/"));
    assert.equal(await dispatchWhenReady(result,{}),"no_dispatch_unverified_public_release");
    assert.ok(!JSON.stringify(result).includes("health"));
  }
});

test("partial, misconfigured, duplicate or mixed release never unlocks a QA request",async()=>{
  for(const data of [
    {...readiness("0.8.199"),integrity:"partial"},
    {...readiness("0.8.199"),configured_total:24},
    {...readiness("0.8.199"),groups:{mobility:{total:3,configured:2,missing:["one"]}}},
    {...readiness("0.8.199"),release:"evil-token-or-health-payload"},
    null
  ]) {
    const safe=inspectPendingReadiness(data,"0.8.199");
    assert.ok(safe.status.startsWith("blocked"));
    assert.ok(!JSON.stringify(safe).includes("evil-token"));
  }
  let count=0;
  const mixed=await observePublicDeploy(async url=>{
    count++;
    return {status:200,url,
      json:async()=>readiness("0.8.199"),
      text:async()=>html(count===3?"0.8.198":"0.8.199")};
  },"0.8.199");
  assert.equal(mixed.status,"blocked_mixed_or_incomplete_live_release");
  assert.equal(await dispatchWhenReady(mixed,{}),"no_dispatch_unverified_public_release");

  let second=0;
  const changing=await observePublicDeploy(async url=>({
    status:200,url,
    json:async()=>readiness(++second===1?"0.8.199":"0.8.198"),
    text:async()=>html("0.8.199")
  }),"0.8.199");
  assert.equal(changing.status,"blocked_mixed_or_incomplete_live_release");
});

test("failed public probe reports its fixed path and status without logging server data",async()=>{
  const path="/choditka-pro-seniory/";
  const denied={
    status:401,url:origin+path+"?server-secret=not-for-logs",
    json(){assert.fail("must not read the denied response body");},
    text(){assert.fail("must not read the denied response body");}
  };
  const reached=[];
  await assert.rejects(observePublicDeploy(async(url,opts)=>{
    reached.push(url);
    assert.equal(opts.redirect,"error");
    assert.equal(opts.method,"GET");
    assert.equal(opts.headers.Authorization,undefined);
    if(url===readinessUrl)return {status:200,url,json:async()=>readiness("0.8.268")};
    if(url===origin+path)return denied;
    return {status:200,url,text:async()=>html("0.8.268")};
  },"0.8.268"),{message:"Public probe failed for "+path+": HTTP 401"});
  assert.equal(reached.at(-1),origin+path);

  await assert.rejects(observePublicDeploy(async()=>{
    throw new Error("transport-secret=not-for-logs");
  }),{message:"Public probe failed for /wp-json/zaprazi/v1/affiliate-readiness: transport or refused redirect"});
  await assert.rejects(observePublicDeploy(async()=>({
    status:200,url:"https://other.invalid/?token=not-for-logs"
  })),{message:"Public probe failed for /wp-json/zaprazi/v1/affiliate-readiness: unexpected response URL"});
});

test("public probes reject redirects and HTTP errors instead of trusting HTML",async()=>{
  for(const response of [{status:302},{status:500},
    {status:200,url:"https://untrusted.example/redirect",json:async()=>readiness()}]) {
    await assert.rejects(()=>observePublicDeploy(async()=>response,"0.8.199"));
  }
});

test("dispatch dedupe refuses success, active runs or more than two failed attempts",()=>{
  assert.equal(decideDispatch([],sha),"dispatch_once");
  assert.equal(decideDispatch([historicalRun()],sha),"already_verified_for_this_commit");
  for(const status of ["queued","in_progress","waiting","requested","pending"]){
    assert.equal(decideDispatch([historicalRun(status,null)],sha),
      "already_running_for_this_commit");
  }
  assert.equal(decideDispatch([historicalRun("completed","failure")],sha),"dispatch_once");
  assert.equal(decideDispatch([historicalRun("completed","failure"),
    historicalRun("completed","failure")],sha),"manual_review_required_retry_cap");
  const different=historicalRun("completed","success","b".repeat(40));
  assert.equal(decideDispatch([different],sha),"dispatch_once");
  assert.throws(()=>decideDispatch([],"not-sha"));
});

test("dispatch checks current main SHA and prior workflow_dispatch runs; never writes WordPress",async()=>{
  const urls=[],body=[];
  const api="https://api.github.com/repos/Rastty/zaprazi-2";
  const githubFetch=async(url,opts)=>{
    urls.push(url);
    assert.ok(url.startsWith(api+"/"));
    assert.ok(opts.headers.Authorization.startsWith("Bearer "));
    assert.notEqual(opts.headers["User-Agent"],"zaprazimonitor/1.0","Never attach monitor identity to authenticated GitHub API calls");
    if(opts.method==="POST")body.push(JSON.parse(opts.body));
    if(url.endsWith("/git/ref/heads/main"))return {
      status:200,json:async()=>({object:{sha}})};
    if(url.includes("/runs?"))return {
      status:200,json:async()=>({workflow_runs:[]})};
    return {status:204};
  };
  const input={status:"ready_for_full_qa"};
  const options={repo:"Rastty/zaprazi-2",ref:"refs/heads/main",sha,token};
  assert.equal(await dispatchWhenReady(input,options,githubFetch),
    "full_production_qa_requested");
  assert.deepEqual(body,[{ref:"main"}]);
  assert.equal(urls.length,3);
  assert.equal(urls[2],api+"/actions/workflows/production-advisor-qa.yml/dispatches");

  const stale=await dispatchWhenReady(input,options,async(url)=>({
    status:200,json:async()=>({object:{sha:"b".repeat(40)}})
  }));
  assert.equal(stale,"source_ref_changed_no_dispatch");
  await assert.rejects(()=>dispatchWhenReady(input,{...options,ref:"refs/heads/dev"},
    githubFetch),/Invalid GitHub Actions/);
  await assert.rejects(()=>dispatchWhenReady(input,{...options,sha:"not valid"},
    githubFetch),/Invalid GitHub Actions/);
});

test("a prior success never repeats automated QA, even if the public release is ready",async()=>{
  const requests=[],input={status:"ready_for_full_qa"};
  const result=await dispatchWhenReady(input,{
    repo:"Rastty/zaprazi-2",ref:"refs/heads/main",sha,token
  },async(url,opts)=>{
    requests.push(opts.method);
    if(url.endsWith("/git/ref/heads/main"))
      return {status:200,json:async()=>({object:{sha}})};
    return {status:200,json:async()=>({workflow_runs:[historicalRun()]})};
  });
  assert.equal(result,"already_verified_for_this_commit");
  assert.deepEqual(requests,["GET","GET"]);
});

const walkerHubPage=(release="0.8.200")=>html(release)+
 '<section><a data-zp-journey="advisor" href="https://zaprazi.cz/choditko-do-bytu-pro-seniory/#poradce-choditko-byt">Doma</a>'+
 '<a data-zp-journey="advisor" href="https://zaprazi.cz/rollator-pro-seniory/#poradce-rollator">Venku</a></section>';
const indoorPage=(release="0.8.200")=>html(release)+
 '<section id="poradce-choditko-byt"><a data-zp-journey="advisor" href="#poradce-choditko-byt">Ověřit vhodný typ</a></section>';
const insuranceTracked=(release="0.8.200")=>
  insurancePage(release).replace('href="https://zaprazi.cz/#poradce"',
    'data-zp-journey="advisor" href="https://zaprazi.cz/#poradce"');

test("0.8.200 release gate reads all seven pages and verifies the real high-intent handoffs",async()=>{
 const requested=[];
 const get=async(url,options)=>{
  requested.push({url,options});
  return {status:200,url,json:async()=>readiness("0.8.200"),text:async()=>(
    url===origin+"/choditka-pro-seniory/"?walkerHubPage():
    url===origin+"/choditko-do-bytu-pro-seniory/"?indoorPage():
    url===origin+"/choditko-na-pojistovnu/"?insuranceTracked():
    html("0.8.200"))};
 };
 const state=await observePublicDeploy(get,"0.8.200");
 assert.deepEqual(state,{status:"ready_for_full_qa",source_release:"0.8.200",
   live_release:"0.8.200",pages:7,insurance_first_answer:"verified",
   mobility_guide_handoffs:"verified",affiliate_slots:25,readiness_checks:2});
 assert.deepEqual(requested.map(x=>x.url),[
   readinessUrl,...RELEASE_CHECK_PATHS.map(path=>origin+path),
   origin+"/choditko-na-pojistovnu/",origin+"/choditka-pro-seniory/",
   origin+"/choditko-do-bytu-pro-seniory/",readinessUrl
 ]);
 assert.ok(requested.every(x=>x.options.method==="GET"&&x.options.redirect==="error"));
 assert.ok(requested.every(x=>!x.url.includes("?")));
});

test("no missing, stale or counterfeit Advisor link can unlock 0.8.200 acceptance",async()=>{
 const good={hub:walkerHubPage(),indoor:indoorPage(),insurance:insuranceTracked()};
 assert.equal(verifyMobilityGuideHandoffs(good,"0.8.200"),true);
 const bad=[
   {...good,hub:walkerHubPage().replace('data-zp-journey="advisor" href="https://zaprazi.cz/rollator','href="https://zaprazi.cz/rollator')},
   {...good,hub:walkerHubPage().replace('/#poradce-choditko-byt','/?source=sensitive#poradce-choditko-byt')},
   {...good,indoor:indoorPage().replace('data-zp-journey="advisor"','data-not-measured="1"')},
   {...good,indoor:indoorPage("0.8.199")},
   {...good,insurance:insurancePage("0.8.200")},
   {...good,insurance:insuranceTracked().replace('id="rychla-cesta-na-epoukaz"','id="old-insurance-answer"')}
 ];
 for(const sample of bad)assert.throws(()=>verifyMobilityGuideHandoffs(sample,"0.8.200"));
 assert.throws(()=>verifyMobilityGuideHandoffs(good,"0.8.199"));
 const fetchMock=async url=>({status:200,url,json:async()=>readiness("0.8.200"),
   text:async()=>(
    url===origin+"/choditka-pro-seniory/"?bad[0].hub:
    url===origin+"/choditko-do-bytu-pro-seniory/"?indoorPage():
    url===origin+"/choditko-na-pojistovnu/"?insuranceTracked():html("0.8.200"))});
 const blocked=await observePublicDeploy(fetchMock,"0.8.200");
 assert.equal(blocked.status,"blocked_mixed_or_incomplete_live_release");
 assert.equal(await dispatchWhenReady(blocked,{}),"no_dispatch_unverified_public_release");
});

const insuranceSearchPage=(release="0.8.210")=>
  insuranceTracked(release)+
  '<section class="zp-hero"><p class="zp-muted-copy"><strong>Rychlá odpověď:</strong> Některá chodítka mohou být hrazena '+
  'při splnění podmínek. Nestačí koupit chodítko v e-shopu a poslat účtenku pojišťovně. '+ 
  '<a href="#rychla-cesta-na-epoukaz">Tři kroky</a>'+
  '<a href="#zp-overit-mesicni-seznam">Platná úhrada</a></p></section>'+
  '<section id="zp-overit-mesicni-seznam"></section>'+
  '<p><a href="https://sukl.gov.cz/faq/jaka-jsou-pravidla-pro-predepisovani-a-vydej-zdravotnickych-prostredku-od-1-1-2026/">SÚKL 1</a>'+
  '<a href="https://sukl.gov.cz/faq/jaka-jsou-pravidla-pro-predepisovani-a-vydej-zdravotnickych-prostredku-od-1-1-2026/">SÚKL 2</a></p>';

test("0.8.210 exact live hero must answer the insurance query with safe next steps",async()=>{
  const good=insuranceSearchPage();
  assert.equal(verifyInsuranceSearchHero(good,"0.8.210"),true);
  const faq="https://sukl.gov.cz/faq/ovlivni-povinny-epoukaz-svobodny-vyber-vydejny-pacientem/";
  const current=insuranceSearchPage("0.8.252")+`<a href="${faq}">Výdejna</a>`;
  assert.equal(verifyInsuranceSearchHero(current,"0.8.252"),true);
  assert.throws(()=>verifyInsuranceSearchHero(insuranceSearchPage("0.8.252"),"0.8.252"));
  assert.throws(()=>verifyInsuranceSearchHero(current.replace(faq,faq+"jiny"),"0.8.252"));
  assert.throws(()=>verifyInsuranceSearchHero(current+`<a href="${faq}">Duplicate</a>`,"0.8.252"));
  const repeated=good.replace(
    '<a href="#zp-overit-mesicni-seznam">Platná úhrada</a></p></section>',
    '<a href="#zp-overit-mesicni-seznam">Platná úhrada</a></p>'+
    '<div class="zp-hero-actions"><a href="#zp-overit-mesicni-seznam">Seznam SÚKL</a></div></section>');
  assert.notEqual(repeated,good,"A second real hero CTA is present");
  assert.equal(verifyInsuranceSearchHero(repeated,"0.8.210"),true,
    "The already published extra monthly-list CTA is safe");
  const missingQuickLink=repeated.replace(
    '<a href="#zp-overit-mesicni-seznam">Platná úhrada</a></p>',
    '<a href="#missing-real-answer">Platná úhrada</a></p>');
  assert.throws(()=>verifyInsuranceSearchHero(missingQuickLink,"0.8.210"),
    "A hero action link must never substitute for the actual first answer");
  for(const bad of [
    insuranceSearchPage("0.8.209"),
    insuranceTracked("0.8.210"),
    good.replace("Rychlá odpověď:", "Co je nového?"),
    good.replace("Nestačí koupit chodítko v e-shopu a poslat účtenku pojišťovně.",""),
    good.replace('href="#rychla-cesta-na-epoukaz"','href="https://untrusted.example/"'),
    good.replace('id="zp-overit-mesicni-seznam"','id="missing-sukl-section"'),
    good.replace("pro-predepisovani-", "pro-predpisovani-"),
    good.replace("</section><section id=\"zp-overit",'<form><input name="health"></form></section><section id="zp-overit')
  ]) assert.throws(()=>verifyInsuranceSearchHero(bad,"0.8.210"));
  assert.throws(()=>verifyInsuranceSearchHero(insuranceSearchPage("0.8.209"),"0.8.209"));
});

test("0.8.210 release must expose the actual new insurance search answer before QA dispatch",async()=>{
  const calls=[];
  const fetchMock=async url=>{
    calls.push(url);
    return {status:200,url,
      json:async()=>readiness("0.8.210"),
      text:async()=>url===origin+"/choditko-na-pojistovnu/"?insuranceSearchPage():
        url===origin+"/choditka-pro-seniory/"?walkerHubPage("0.8.210"):
        url===origin+"/choditko-do-bytu-pro-seniory/"?indoorPage("0.8.210"):
        html("0.8.210")};
  };
  const state=await observePublicDeploy(fetchMock,"0.8.210");
  assert.deepEqual(state,{status:"ready_for_full_qa",source_release:"0.8.210",
    live_release:"0.8.210",pages:7,insurance_first_answer:"verified",
    insurance_search_hero:"verified",mobility_guide_handoffs:"verified",
    affiliate_slots:25,readiness_checks:2});
  assert.equal(calls.length,2+RELEASE_CHECK_PATHS.length+3);
  const broken=await observePublicDeploy(async url=>({status:200,url,
    json:async()=>readiness("0.8.210"),
    text:async()=>url===origin+"/choditko-na-pojistovnu/"?insuranceTracked("0.8.210"):
      url===origin+"/choditka-pro-seniory/"?walkerHubPage("0.8.210"):
      url===origin+"/choditko-do-bytu-pro-seniory/"?indoorPage("0.8.210"):
      html("0.8.210")}),"0.8.210");
  assert.equal(broken.status,"blocked_mixed_or_incomplete_live_release");
  assert.equal(await dispatchWhenReady(broken,{}),"no_dispatch_unverified_public_release");
});

const chairPage=(release="0.8.245")=>html(release)+
  '<section id="jak-postupovat-kreslo"><div class="zp-wrap">'+
  '<p class="zp-section-note"><strong>Vstávání je bezpečné, ale při následné chůzi chybí jistota?</strong> '+
  'Pokud člověk dokáže bez fyzického přidržování bezpečně stát a chodit, '+
  '<a class="zp-text-link" data-zp-journey="advisor" href="https://zaprazi.cz/#poradce">Otevřít poradce</a>. '+
  'Poradce nevybírá pomůcku pro zvedání z křesla. Pokud při vstávání hrozí pád, '+
  'nejprve domluvte odborné posouzení.</p></div></section>';

test("0.8.245 exact chair handoff accepts only a safe, measured first-action path",()=>{
  const valid=chairPage();
  assert.equal(verifyChairMobilityHandoff(valid,"0.8.245"),true);
  assert.throws(()=>verifyChairMobilityHandoff(valid,"0.8.244"),/Not a 0.8.245/);
  for(const sample of [
    chairPage("0.8.244"),
    html("0.8.245"),
    valid.replace('data-zp-journey="advisor"','data-zp-journey="unknown"'),
    valid.replace("https://zaprazi.cz/#poradce","https://merchant.example/#poradce"),
    valid.replace("https://zaprazi.cz/#poradce","https://zaprazi.cz/?answer=unsafe#poradce"),
    valid.replace("bez fyzického přidržování bezpečně stát a chodit",""),
    valid.replace("nejprve domluvte odborné posouzení",""),
    valid.replace("Poradce nevybírá pomůcku pro zvedání z křesla",""),
    valid.replace('data-zp-journey="advisor"','rel="sponsored" data-zp-journey="advisor"'),
    valid.replace("</p></div></section>","<form><input name='health'></form></p></div></section>"),
    valid+valid,
    valid.replace("</p></div></section>",'<a data-zp-journey="advisor" href="https://zaprazi.cz/#poradce">Duplicate</a></p></div></section>'),
    html("0.8.245")+'<section id="jak-postupovat-kreslo"><p>Bez odkazu</p></section>'+valid
  ]) assert.throws(()=>verifyChairMobilityHandoff(sample,"0.8.245"));
  const outOfContext=html("0.8.245")+
    '<section id="jak-postupovat-kreslo">Pád nejdřív řešit s odborníkem</section>'+
    valid.replace('id="jak-postupovat-kreslo"','id="unrelated-section"');
  assert.throws(()=>verifyChairMobilityHandoff(outOfContext,"0.8.245"));
});

test("0.8.245 monitor checks exact new chair page before automatic QA dispatch",async()=>{
  const requests=[];
  const fetchMock=async(url,options)=>{
    requests.push({url,options});
    return {status:200,url,
      json:async()=>readiness("0.8.245"),
      text:async()=>url===origin+"/choditko-na-pojistovnu/"?insuranceSearchPage("0.8.245"):
        url===origin+"/choditka-pro-seniory/"?walkerHubPage("0.8.245"):
        url===origin+"/choditko-do-bytu-pro-seniory/"?indoorPage("0.8.245"):
        url===origin+"/vstavani-z-kresla-pro-seniora/"?chairPage():html("0.8.245")};
  };
  const state=await observePublicDeploy(fetchMock,"0.8.245");
  assert.deepEqual(state,{status:"ready_for_full_qa",source_release:"0.8.245",
    live_release:"0.8.245",pages:8,insurance_first_answer:"verified",
    insurance_search_hero:"verified",mobility_guide_handoffs:"verified",
    chair_mobility_handoff:"verified",affiliate_slots:25,readiness_checks:2});
  assert.deepEqual(requests.map(r=>r.url),[
    readinessUrl,...RELEASE_CHECK_PATHS.map(path=>origin+path),
    origin+"/choditko-na-pojistovnu/",origin+"/choditka-pro-seniory/",
    origin+"/choditko-do-bytu-pro-seniory/",
    origin+"/vstavani-z-kresla-pro-seniora/",readinessUrl]);
  assert.ok(requests.every(r=>r.options.method==="GET"&&r.options.redirect==="error"&&
    !r.url.includes("?")));
  const blocked=await observePublicDeploy(async(url,options)=>{
    const response=await fetchMock(url,options);
    if(url===origin+"/vstavani-z-kresla-pro-seniora/")
      return {...response,text:async()=>chairPage().replace("nejprve domluvte odborné posouzení","")};
    return response;
  },"0.8.245");
  assert.equal(blocked.status,"blocked_mixed_or_incomplete_live_release");
  assert.equal(await dispatchWhenReady(blocked,{}),"no_dispatch_unverified_public_release");
  assert.ok(!JSON.stringify(blocked).includes("odborné posouzení"));
});

test("0.8.244 live must remain pending, with no newer chair probe or fake QA pass",async()=>{
  const calls=[];
  const state=await observePublicDeploy(async(url,options)=>{
    calls.push(url);
    return {status:200,url,json:async()=>readiness("0.8.244")};
  },"0.8.245");
  assert.equal(state.status,"pending_wp_pull_and_deploy");
  assert.deepEqual(calls,[readinessUrl]);
});

test("standalone chair acceptance rejects redirects, missing feature and partial release",async()=>{
  const url=origin+"/vstavani-z-kresla-pro-seniora/";
  const valid=await auditLiveChairHandoff(async(request,opts)=>{
    assert.equal(request,url);assert.equal(opts.method,"GET");assert.equal(opts.redirect,"error");
    return {status:200,url,text:async()=>chairPage()};
  },"0.8.245");
  assert.deepEqual(valid,{status:"verified",source_release:"0.8.245",
    chair_mobility_handoff:"verified",wordpress_written:false});
  for(const response of [
    {status:302,url},
    {status:200,url:"https://other.example/"},
    {status:200,url,text:async()=>html("0.8.245")},
    {status:200,url,text:async()=>chairPage("0.8.244")}
  ]) await assert.rejects(()=>auditLiveChairHandoff(async()=>response,"0.8.245"));
});


const stairsHome=(release="0.8.246")=>html(release)+
  '<main><div class="zp-decision-grid">'+
  '<article class="zp-decision-card"><h3>Chůze a opora</h3>'+
    '<a href="https://zaprazi.cz/navrat-z-nemocnice/">Připravit návrat</a></article>'+
  '<article class="zp-decision-card"><h3>Návrat z nemocnice</h3>'+
    '<p>Jsou překážkou schody do domu nebo do bytu? '+
    '<a class="zp-text-link" href="https://zaprazi.cz/schody-pro-seniora-doma/">'+
    'Nejdřív prověřit bezpečný přístup po schodech</a> — bez riskantního přenášení.</p>'+
  '</article></div></main>';
const stairsReturn=(release="0.8.246")=>html(release)+
  '<main><div class="zp-decision-grid">'+
  '<article class="zp-decision-card"><h3>1. Vstup a přesun</h3>'+
    '<p>Cestu od auta blokují schody? '+
    '<a class="zp-text-link" href="https://zaprazi.cz/schody-pro-seniora-doma/">'+
    'Co prověřit na schodišti před propuštěním</a>. '+
    'Pokud není vstup bezpečný, mluvte s nemocničním týmem; '+
    'chodítko není řešením schodiště.</p></article>'+
  '<article class="zp-decision-card"><h3>2. WC a postel</h3>'+
    '<p>První noc doma.</p></article></div></main>';
const stairsPages=(home=stairsHome(),returning=stairsReturn(),release="0.8.246")=>
  RELEASE_CHECK_PATHS.map(path=>({
    path,html:path==="/"?home:path==="/navrat-z-nemocnice/"?returning:html(release)
  }));

test("0.8.246 stairs proof requires both exact links inside their own safe decision cards",()=>{
  const valid=stairsPages();
  assert.equal(verifyStairsContextualJourneys(valid,"0.8.246"),true);
  assert.throws(()=>verifyStairsContextualJourneys(valid,"0.8.245"));
  const replaced=(home,returning)=>stairsPages(home,returning);
  for(const altered of [
    replaced(stairsHome().replace("schody-pro-seniora-doma/","jinam/"),stairsReturn()),
    replaced(stairsHome(),stairsReturn().replace("schody-pro-seniora-doma/","jinam/")),
    replaced(stairsHome().replace("bez riskantního přenášení","kupte ihned"),stairsReturn()),
    replaced(stairsHome(),stairsReturn().replace("chodítko není řešením schodiště","")),
    replaced(stairsHome().replace('href="https://zaprazi.cz/schody-pro-seniora-doma/"',
      'href="https://zaprazi.cz/schody-pro-seniora-doma/?diagnosis=private"'),stairsReturn()),
    replaced(stairsHome().replace("Nejdřív prověřit bezpečný přístup po schodech",""),
      stairsReturn()),
    replaced(stairsHome(),stairsReturn().replace(
      'href="https://zaprazi.cz/schody-pro-seniora-doma/"',
      'href="https://other.example/unsafe"')),
    replaced(stairsHome().replace('<h3>Návrat z nemocnice</h3>',
      '<h3>Nezařazený článek</h3>'),stairsReturn()),
    replaced(stairsHome().replace('<h3>Návrat z nemocnice</h3>',
      '<h3>Návrat z nemocnice</h3><form><input name="health"></form>'),stairsReturn()),
    replaced(stairsHome().replace('<a class="zp-text-link"',
      '<a rel="sponsored" class="zp-text-link"'),stairsReturn()),
    replaced(stairsHome().replace("</article></div></main>",
      '</article><article class="zp-decision-card"><h3>Návrat z nemocnice</h3><p>dup</p></article></div></main>'),
      stairsReturn()),
    replaced(stairsHome("0.8.245"),stairsReturn()),
    replaced(stairsHome(),stairsReturn("0.8.245")),
    replaced(stairsHome().replace('<a class="zp-text-link" href=',
      '<a data-zp-affiliate-target="1" class="zp-text-link" href='),stairsReturn()),
  ]) assert.throws(()=>verifyStairsContextualJourneys(altered,"0.8.246"));
  assert.throws(()=>verifyStairsContextualJourneys(stairsPages().slice(0,3),"0.8.246"));
});

test("0.8.246 monitor reuses four canonical GET pages, fails closed before auto QA dispatch",async()=>{
  const calls=[];
  const fetchMock=async (url,opts)=>{
    calls.push({url,opts});
    return {status:200,url,json:async()=>readiness("0.8.246"),
      text:async()=>url===origin+"/"?stairsHome():
        url===origin+"/navrat-z-nemocnice/"?stairsReturn():
        url===origin+"/choditko-na-pojistovnu/"?insuranceSearchPage("0.8.246"):
        url===origin+"/choditka-pro-seniory/"?walkerHubPage("0.8.246"):
        url===origin+"/choditko-do-bytu-pro-seniory/"?indoorPage("0.8.246"):
        url===origin+"/vstavani-z-kresla-pro-seniora/"?chairPage("0.8.246"):
        html("0.8.246")};
  };
  const ready=await observePublicDeploy(fetchMock,"0.8.246");
  assert.equal(ready.status,"ready_for_full_qa");
  assert.equal(ready.stairs_contextual_journeys,"verified");
  assert.equal(ready.chair_mobility_handoff,"verified");
  assert.equal(ready.pages,8,"No new source fetch: reuses homepage and return page");
  assert.equal(calls.length,2+RELEASE_CHECK_PATHS.length+4);
  assert.ok(calls.every(({url,opts})=>url.startsWith(origin)&&
    !url.includes("?")&&opts.method==="GET"&&opts.redirect==="error"));
  const bad=await observePublicDeploy(async(url,opts)=>{
    const r=await fetchMock(url,opts);
    if(url===origin+"/navrat-z-nemocnice/")
      return {...r,text:async()=>stairsReturn().replace(
        "chodítko není řešením schodiště","")};
    return r;
  },"0.8.246");
  assert.equal(bad.status,"blocked_mixed_or_incomplete_live_release");
  assert.equal(await dispatchWhenReady(bad,{}),"no_dispatch_unverified_public_release");
  assert.ok(!JSON.stringify(bad).includes("schodiště"));
  const pendingCalls=[];
  const pending=await observePublicDeploy(async(url)=>{
    pendingCalls.push(url);
    return {status:200,url,json:async()=>readiness("0.8.245")};
  },"0.8.246");
  assert.equal(pending.status,"pending_wp_pull_and_deploy");
  assert.deepEqual(pendingCalls,[readinessUrl]);
});


// The 0.8.248 two-guide safety proof is an additional release-gated action,
// not a separate crawler, WordPress deploy, or merchant click path.
const transport248=(release="0.8.248")=>html(release)+
  '<section class="zp-hero"><div class="zp-wrap">'+
  '<p class="zp-muted-copy zp-transport-mobility-route">'+
  'Potíž je hlavně dojít bezpečně k autu nebo do ordinace? '+
  'Prověřit chůzi bez fyzického přidržování. '+
  '<a class="zp-text-link" href="https://zaprazi.cz/choditka-pro-seniory/#vyber-typu">'+
  'Vybrat vhodný typ opory</a>. '+
  'Chodítko ale neřeší nemožnost bezpečně nastoupit do auta. '+
  'Při pádu doporučíme odborné posouzení.</p></div></section>';
const stairs248=(release="0.8.248")=>html(release)+
  '<main><section class="zp-section"><article class="zp-decision-card">'+
  '<h3>4. Před propuštěním z nemocnice vše domluvte</h3>'+
  '<p>Pokud schody komplikují i cestu na plánované vyšetření, '+
  '<a class="zp-text-link" href="https://zaprazi.cz/prevoz-seniora-k-lekari/#vyber-dopravy">'+
  'prověřte bezpečný způsob dopravy k lékaři</a>. '+
  'Schody automaticky nezakládají nárok na hrazenou sanitku; rozhoduje lékař.</p>'+
  '</article></section></main>';

test("0.8.248 monitor checks exactly two additional safe pages before dispatch",async()=>{
  const requested=[];
  const valid=async(url,options)=>{
    requested.push({url,options});
    const page=url===origin+"/"?stairsHome("0.8.248"):
      url===origin+"/navrat-z-nemocnice/"?stairsReturn("0.8.248"):
      url===origin+"/choditko-na-pojistovnu/"?insuranceSearchPage("0.8.248"):
      url===origin+"/choditka-pro-seniory/"?walkerHubPage("0.8.248"):
      url===origin+"/choditko-do-bytu-pro-seniory/"?indoorPage("0.8.248"):
      url===origin+"/vstavani-z-kresla-pro-seniora/"?chairPage("0.8.248"):
      url===origin+"/prevoz-seniora-k-lekari/"?transport248():
      url===origin+"/schody-pro-seniora-doma/"?stairs248():
      html("0.8.248");
    return {status:200,url,
      json:async()=>readiness("0.8.248"),text:async()=>page};
  };
  const ready=await observePublicDeploy(valid,"0.8.248");
  assert.equal(ready.status,"ready_for_full_qa");
  assert.equal(ready.transport_mobility_journeys,"verified");
  assert.equal(ready.stairs_contextual_journeys,"verified");
  assert.equal(ready.pages,10);
  assert.equal(requested.length,2+RELEASE_CHECK_PATHS.length+4+2);
  assert.deepEqual(requested.slice(-3).map(x=>x.url),[
    origin+"/prevoz-seniora-k-lekari/",
    origin+"/schody-pro-seniora-doma/",
    readinessUrl
  ]);
  assert.ok(requested.every(x=>x.options.method==="GET"&&x.options.redirect==="error"&&
    !x.url.includes("?")&&x.url.startsWith(origin)));
  assert.equal(await dispatchWhenReady(ready,{}).catch(e=>"needs_real_actions_credentials"),
    "needs_real_actions_credentials");

  for(const broken of [
    {url:origin+"/prevoz-seniora-k-lekari/",alter:html("0.8.248")},
    {url:origin+"/schody-pro-seniora-doma/",alter:stairs248().replace("rozhoduje lékař","")},
    {url:origin+"/prevoz-seniora-k-lekari/",alter:transport248().replace(
      "/choditka-pro-seniory/#vyber-typu","/shop/?answers=private")},
    {url:origin+"/schody-pro-seniora-doma/",alter:stairs248("0.8.247")},
  ]){
    const result=await observePublicDeploy(async(url,opt)=>{
      const original=await valid(url,opt);
      return url===broken.url?{...original,text:async()=>broken.alter}:original;
    },"0.8.248");
    assert.equal(result.status,"blocked_mixed_or_incomplete_live_release");
    assert.equal(await dispatchWhenReady(result,{}),"no_dispatch_unverified_public_release");
    assert.ok(!JSON.stringify(result).includes("private"));
  }
});
test("0.8.247 live remains deployment-pending and new 0.8.248 pages are never probed",async()=>{
  const calls=[];
  const result=await observePublicDeploy(async(url,options)=>{
    calls.push(url);
    return {status:200,url,json:async()=>readiness("0.8.247")};
  },"0.8.248");
  assert.equal(result.status,"pending_wp_pull_and_deploy");
  assert.deepEqual(calls,[readinessUrl]);
});


test("0.8.249 auto-postdeploy gate checks the actual homepage handoff without extra GETs",async()=>{
 const release="0.8.249";
 const hero='<section class="zp-hero zp-home-hero"><div class="zp-hero-actions">'+
 '<a href="https://zaprazi.cz/senior-spadl-doma/#prvni-krok-pad">Pád</a>'+
 '<a href="https://zaprazi.cz/navrat-z-nemocnice/">Návrat</a>'+
 '<a data-zp-journey="advisor" href="#poradce">Poradce</a></div></section>'+
 '<section id="co-resite"></section><section id="poradce" tabindex="-1"><div id="zp-mobility-advisor"></div></section>';
 const home=stairsHome(release).replace("<main>","<main>"+hero);
 const calls=[];
 const probe=async(url,options)=>{
   calls.push({url,options});
   const page=url===origin+"/"?home:
     url===origin+"/navrat-z-nemocnice/"?stairsReturn(release):
     url===origin+"/choditko-na-pojistovnu/"?insuranceSearchPage(release):
     url===origin+"/choditka-pro-seniory/"?walkerHubPage(release):
     url===origin+"/choditko-do-bytu-pro-seniory/"?indoorPage(release):
     url===origin+"/vstavani-z-kresla-pro-seniora/"?chairPage(release):
     url===origin+"/prevoz-seniora-k-lekari/"?transport248(release):
     url===origin+"/schody-pro-seniora-doma/"?stairs248(release):html(release);
   return {status:200,url,json:async()=>readiness(release),text:async()=>page};
 };
 const verified=await observePublicDeploy(probe,release);
 assert.equal(verified.status,"ready_for_full_qa");
 assert.equal(verified.home_advisor_entry,"verified");
 assert.equal(verified.pages,10);
 assert.equal(calls.length,2+RELEASE_CHECK_PATHS.length+6);
 assert.ok(calls.every(({url,options})=>url.startsWith(origin)&&!url.includes("?")&&options.method==="GET"&&options.redirect==="error"));
 for(const bad of [home.replace('href="#poradce"','href="#co-resite"'),home.replace('tabindex="-1"','tabindex="0"'),stairsHome(release)]){
   const result=await observePublicDeploy(async(url,options)=>{
     const response=await probe(url,options);
     return url===origin+"/"?{...response,text:async()=>bad}:response;
   },release);
   assert.equal(result.status,"blocked_mixed_or_incomplete_live_release");
   assert.equal(await dispatchWhenReady(result,{}),"no_dispatch_unverified_public_release");
 }
});


test("0.8.250 monitor verifies actual monthly reimbursement and rejects stale or premature current claims",async()=>{
 const release="0.8.250",pdf="https://eud.sukl.gov.cz/pub/deska/40000001/athena/26V01BJW@SUKLAA/26D0VOL8@SUKLAA/ZPSCAU_20261201.pdf";
 const hero='<section class="zp-hero zp-home-hero"><div class="zp-hero-actions">'+
 '<a href="https://zaprazi.cz/senior-spadl-doma/#prvni-krok-pad">Pád</a>'+
 '<a href="https://zaprazi.cz/navrat-z-nemocnice/">Návrat</a>'+
 '<a data-zp-journey="advisor" href="#poradce">Poradce</a></div></section>'+
 '<section id="co-resite"></section><section id="poradce" tabindex="-1"><div id="zp-mobility-advisor"></div></section>';
 const home=stairsHome(release).replace("<main>","<main>"+hero);
 const nov='<h2>Listopad 2026: úhrada 3 408 Kč.</h2><p>IDEAL ROLLATOR 3061982, kód 5005963</p>'+
 '<p>Úhrada v aktuálním listopadovém seznamu</p><p>platnost nezačíná před 1. prosincem</p><a href="'+pdf+'">PDF</a>';
 const dec='<h2>Prosinec 2026: úhrada 3 408 Kč.</h2><p>IDEAL ROLLATOR 3061982, kód 5005963</p>'+
 '<p>Úhrada v aktuálním prosincovém seznamu</p><p>sukl343339/2026</p><a href="'+pdf+'">PDF</a>';
 const jan='<h2>Poslední ověřený záznam už není aktuální.</h2><p class="zp-stale-evidence">Historická úhrada v prosincovém seznamu</p>';
 const calls=[];
 const probe=monthly=>async(url,options)=>{
   calls.push({url,options});
   const page=url===origin+"/"?home:
     url===origin+"/navrat-z-nemocnice/"?stairsReturn(release):
     url===origin+"/choditko-na-pojistovnu/"?insuranceSearchPage(release)+monthly:
     url===origin+"/choditka-pro-seniory/"?walkerHubPage(release):
     url===origin+"/choditko-do-bytu-pro-seniory/"?indoorPage(release):
     url===origin+"/vstavani-z-kresla-pro-seniora/"?chairPage(release):
     url===origin+"/prevoz-seniora-k-lekari/"?transport248(release):
     url===origin+"/schody-pro-seniora-doma/"?stairs248(release):html(release);
   return {status:200,url,json:async()=>readiness(release),text:async()=>page};
 };
 const clock=iso=>()=>new Date(iso);
 for(const [fixture,date,status] of [
  [nov,"2026-11-30T22:59:59Z","november_record_verified_current_month"],
  [dec,"2026-11-30T23:00:00Z","december_record_verified_current_month"],
  [dec,"2026-12-31T22:59:59Z","december_record_verified_current_month"],
  [jan,"2026-12-31T23:00:00Z","december_record_expired_fail_closed"]
 ]){
   calls.length=0;
   const result=await observePublicDeploy(probe(fixture),release,clock(date));
   assert.equal(result.status,"ready_for_full_qa");
   assert.equal(result.sukl_monthly_evidence,status);
   assert.equal(calls.length,2+RELEASE_CHECK_PATHS.length+6);
   assert.ok(calls.every(({url,options})=>url.startsWith(origin)&&!url.includes("?")&&options.method==="GET"&&options.redirect==="error"));
 }
 for(const [fixture,date] of [
   [dec,"2026-11-30T22:59:59Z"],[nov,"2026-11-30T23:00:00Z"],[dec,"2026-12-31T23:00:00Z"],
   [nov.replace(pdf,"https://wrong.example/"),"2026-11-30T12:00:00Z"],
   [dec.replace("sukl343339/2026","unknown"),"2026-12-01T10:00:00Z"],
   ["<!--"+dec+"-->","2026-12-01T10:00:00Z"],[jan+dec,"2027-01-01T10:00:00Z"]
 ]){
   const result=await observePublicDeploy(probe(fixture),release,clock(date));
   assert.equal(result.status,"blocked_mixed_or_incomplete_live_release");
   assert.equal(await dispatchWhenReady(result,{}),"no_dispatch_unverified_public_release");
   assert.equal(result.sukl_monthly_evidence,undefined);
 }
 const moments=["2026-11-30T22:59:59Z","2026-11-30T23:00:00Z"];
 const midnight=await observePublicDeploy(probe(nov),release,()=>new Date(moments.shift()));
 assert.equal(midnight.status,"blocked_mixed_or_incomplete_live_release");
});

test("25/25 headline cannot trigger QA if affiliate group totals are inconsistent",async()=>{
  for(const groups of [{},{mobility:{total:3,configured:3,missing:[]}},
    {mobility:{total:26,configured:26,missing:[]}},
    {mobility:{total:25,configured:25,missing:[]},empty:{total:0,configured:0,missing:[]}}]){
    let calls=0;
    const result=await observePublicDeploy(async url=>{
      calls++;
      assert.equal(url,readinessUrl);
      return {status:200,url,json:async()=>({...readiness("0.8.199"),groups})};
    },"0.8.199");
    assert.equal(result.status,"blocked_incomplete_live_integrity");
    assert.equal(calls,1);
    assert.equal(await dispatchWhenReady(result,{}),"no_dispatch_unverified_public_release");
  }
});


const wheelchair268=(release="0.8.268")=>html(release)+
  '<section id="priprava-zadosti-vozik"><div class="zp-wrap">'+
  '<div class="zp-decision-card">'+
  '<h3>Nový postup VZP z prosince 2026: na co se předem zeptat?</h3>'+
  '<p>VZP ve vysvětlení z 7. 12. 2026 upřesňuje, že žádost se podává '+
    'elektronicky přes ePoukaz. U většiny žádostí je potřeba zaměřovací protokol, '+
    'podepsaný pojištěncem a technikem dodavatele.</p>'+
  '<p>Příslušenství nad základní výbavu může vyžadovat samostatný ePoukaz. '+
    'Zápraží tyto osobní podklady nesbírá ani nepředává.</p>'+
  '<p>Pozor na rozdíl mezi půjčovnou a cirkulací. '+
    'To není běžný komerční pronájem. '+
    'Samotný ePoukaz nezaručuje schválení úhrady.</p></div>'+
  '<p class="zp-section-note">Aktuální podklad: '+
  '<a href="https://www.vzp.cz/o-nas/tiskove-centrum/otazky-tydne/uhrada-invalidniho-voziku">VZP</a> '+
  '<a href="https://sukl.gov.cz/media/tiskove-zpravy/poukaz-na-zdravotnicke-prostredky-od-1-ledna-2026-uz-jen-elektronicky/">SÚKL</a></p>'+
  '</div></section>';

test("0.8.268 real wheelchair reimbursement evidence must be source-backed and safe",()=>{
  const valid=wheelchair268();
  assert.equal(verifyWheelchairReimbursement268(valid,"0.8.268"),true);
  assert.throws(()=>verifyWheelchairReimbursement268(valid,"0.8.267"));
  for(const broken of [
    wheelchair268("0.8.267"),
    valid.replace("Nový postup VZP z prosince 2026: na co se předem zeptat?","Archivní postup"),
    valid+valid,
    "<!--"+valid+"-->",
    valid.replace("7. 12. 2026","2020"),
    valid.replace("elektronicky přes ePoukaz","papírovou žádostí"),
    valid.replace("zaměřovací protokol",""),
    valid.replace("Příslušenství nad základní výbavu",""),
    valid.replace("Zápraží tyto osobní podklady nesbírá ani nepředává",""),
    valid.replace("Samotný ePoukaz nezaručuje schválení úhrady","Úhrada je zaručena"),
    valid.replace("To není běžný komerční pronájem",""),
    valid.replace("https://www.vzp.cz/o-nas/tiskove-centrum/otazky-tydne/uhrada-invalidniho-voziku","https://other.invalid/source"),
    valid.replace("https://sukl.gov.cz/media/tiskove-zpravy/poukaz-na-zdravotnicke-prostredky-od-1-ledna-2026-uz-jen-elektronicky/","https://other.invalid/"),
    valid.replace('<p class="zp-section-note">','<p class="zp-section-note"><a data-zp-merchant-link href="https://seller.example/">Koupit</a>'),
    valid.replace('</h3>','</h3><form><input name="answers"></form>'),
    valid.replace('class="zp-decision-card"','class="hidden-copy"')
  ]) assert.throws(()=>verifyWheelchairReimbursement268(broken,"0.8.268"));
});

test("0.8.268 auto-monitor confirms the changed public guide before full QA dispatch",async()=>{
  const release="0.8.268",calls=[];
  const homeHero='<section class="zp-hero zp-home-hero"><div class="zp-hero-actions">'+
    '<a href="https://zaprazi.cz/senior-spadl-doma/#prvni-krok-pad">Pád</a>'+
    '<a href="https://zaprazi.cz/navrat-z-nemocnice/">Návrat</a>'+
    '<a data-zp-journey="advisor" href="#poradce">Poradce</a></div></section>'+
    '<section id="co-resite"></section><section id="poradce" tabindex="-1"><div id="zp-mobility-advisor"></div></section>';
  const home=stairsHome(release).replace("<main>","<main>"+homeHero);
  const pdf="https://eud.sukl.gov.cz/pub/deska/40000001/athena/26V01BJW@SUKLAA/26D0VOL8@SUKLAA/ZPSCAU_20261201.pdf";
  const dec='<h2>Prosinec 2026: úhrada 3 408 Kč.</h2><p>IDEAL ROLLATOR 3061982, kód 5005963</p>'+
    '<p>Úhrada v aktuálním prosincovém seznamu</p><p>sukl343339/2026</p><a href="'+pdf+'">PDF</a>';
  const valid=async(url,options)=>{
    calls.push({url,options});
    const page=url===origin+"/"?home:
      url===origin+"/navrat-z-nemocnice/"?stairsReturn(release):
      url===origin+"/choditko-na-pojistovnu/"?insuranceSearchPage(release)+dec+
        '<a href="https://sukl.gov.cz/faq/ovlivni-povinny-epoukaz-svobodny-vyber-vydejny-pacientem/">Výdejna</a>':
      url===origin+"/choditka-pro-seniory/"?walkerHubPage(release):
      url===origin+"/choditko-do-bytu-pro-seniory/"?indoorPage(release):
      url===origin+"/vstavani-z-kresla-pro-seniora/"?chairPage(release):
      url===origin+"/prevoz-seniora-k-lekari/"?transport248(release):
      url===origin+"/schody-pro-seniora-doma/"?stairs248(release):
      url===origin+"/invalidni-vozik-na-pojistovnu/"?wheelchair268(release):html(release);
    return {status:200,url,json:async()=>readiness(release),text:async()=>page};
  };
  const time=()=>new Date("2026-12-10T09:00:00Z");
  const ready=await observePublicDeploy(valid,release,time);
  assert.equal(ready.status,"ready_for_full_qa");
  assert.equal(ready.wheelchair_reimbursement_2026,"verified");
  assert.equal(ready.pages,11);
  assert.equal(calls.length,2+RELEASE_CHECK_PATHS.length+7);
  assert.deepEqual(calls.slice(-2).map(x=>x.url),[
    origin+"/invalidni-vozik-na-pojistovnu/",readinessUrl
  ]);
  assert.ok(calls.every(({url,options})=>url.startsWith(origin)&&
    !url.includes("?")&&options.method==="GET"&&options.redirect==="error"));

  for(const changed of [
    wheelchair268().replace("Samotný ePoukaz nezaručuje schválení úhrady",""),
    wheelchair268("0.8.267"),
    wheelchair268().replace("href=\"https://www.vzp.cz/o-nas/tiskove-centrum/otazky-tydne/uhrada-invalidniho-voziku\"",
      "href=\"https://untrusted.example/\"")
  ]){
    const state=await observePublicDeploy(async(url,options)=>{
      const original=await valid(url,options);
      return url===origin+"/invalidni-vozik-na-pojistovnu/"?
        {...original,text:async()=>changed}:original;
    },release,time);
    assert.equal(state.status,"blocked_mixed_or_incomplete_live_release");
    assert.equal(await dispatchWhenReady(state,{}),"no_dispatch_unverified_public_release");
    assert.equal(state.wheelchair_reimbursement_2026,undefined);
  }

  calls.length=0;
  const pending=await observePublicDeploy(async(url,options)=>{
    calls.push({url,options});
    return {status:200,url,json:async()=>readiness("0.8.267")};
  },release,time);
  assert.equal(pending.status,"pending_wp_pull_and_deploy");
  assert.deepEqual(calls.map(x=>x.url),[readinessUrl]);
});
