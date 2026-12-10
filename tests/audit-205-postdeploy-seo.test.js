import test from "node:test";
import assert from "node:assert/strict";
import {assertHomepageCards,assertMaterialLastmod,assertBedFirstAnswer,materialLastmodDates,SOURCE_DATES,PREDEPLOY_BASELINE_DATES,PREDEPLOY_216_MATERIAL_DATES,PREDEPLOY_220_MATERIAL_DATES,PREDEPLOY_233_MATERIAL_DATES,PREDEPLOY_236_MATERIAL_DATES,PREDEPLOY_249_MATERIAL_DATES,PREDEPLOY_256_MATERIAL_DATES,PREDEPLOY_257_MATERIAL_DATES,PREDEPLOY_258_MATERIAL_DATES,PREDEPLOY_262_MATERIAL_DATES,PREDEPLOY_263_MATERIAL_DATES,PREDEPLOY_264_MATERIAL_DATES,PREDEPLOY_265_MATERIAL_DATES,PREDEPLOY_266_MATERIAL_DATES,PREDEPLOY_267_MATERIAL_DATES,selectLiveSitemapScope} from "../scripts/audit-205-postdeploy-seo.mjs";

const html=String.raw`<html><main>
<article class="zp-decision-card"><h3>Chůze a opora</h3>
<p><a class="zp-text-link" href="https://zaprazi.cz/co-zmerit-pred-vyberem-choditka/">Sedm věcí, které změřit</a></p></article>
<article class="zp-decision-card"><h3>Koupelna a WC</h3>
<a href="https://zaprazi.cz/sprchovaci-zidle-pro-seniory/">Sprchovací židle: co ověřit</a></article>
</main></html>`;
const xml='<urlset>'+Object.entries(SOURCE_DATES).map(([path,date])=>
  '<url><loc>https://zaprazi.cz'+path+'</loc><lastmod>'+date+'T00:00:00+00:00</lastmod></url>').join('')+'</urlset>';
// Historical predeploy fixtures must retain the independently accepted 0.8.242
// rollator date even when the candidate source adds a genuine later revision.
const legacyXml=('<urlset>'+Object.entries(PREDEPLOY_256_MATERIAL_DATES).map(([path,date])=>'<url><loc>https://zaprazi.cz'+path+'</loc><lastmod>'+date+'T00:00:00+00:00</lastmod></url>').join('')+'</urlset>').replace('<loc>https://zaprazi.cz/choditko-na-pojistovnu/</loc><lastmod>2026-11-27','<loc>https://zaprazi.cz/choditko-na-pojistovnu/</loc><lastmod>2026-11-16').replace(
  '<loc>https://zaprazi.cz/rollator-pro-seniory/</loc><lastmod>2026-11-27',
  '<loc>https://zaprazi.cz/rollator-pro-seniory/</loc><lastmod>2026-11-10');
test("Exact visible homepage decision cards link to matching useful guides",()=>{
  const v=assertHomepageCards(html);
  assert.equal(v.linksVerified,2);
  for(const path of ["/co-zmerit-pred-vyberem-choditka/","/sprchovaci-zidle-pro-seniory/"])
    assert.ok(v.paths.includes(path));
  assert.throws(()=>assertHomepageCards(html.replace("Sedm věcí, které změřit","Koupit hned")),
    /MISSING_CONTEXTUAL_HOME_LINK/);
  assert.throws(()=>assertHomepageCards(html.replace("https://zaprazi.cz/sprchovaci-zidle","http://zaprazi.cz/sprchovaci-zidle")),
    /MISSING_CONTEXTUAL_HOME_LINK/);
  assert.throws(()=>assertHomepageCards(html.replace("/co-zmerit-pred-vyberem-choditka/","/co-zmerit-pred-vyberem-choditka/?symptom=x")),
    /MISSING_CONTEXTUAL_HOME_LINK/);
});
test("All 28 source-declared material changes have bounded real sitemap dates",()=>{
  const v=assertMaterialLastmod(xml,"2026-12-10");
  assert.equal(v.lastmodsVerified,28);
  assert.deepEqual(v.pages.map(x=>x.path),Object.keys(SOURCE_DATES));
  assert.throws(()=>assertMaterialLastmod(xml.replaceAll("<lastmod>","<lastmid>"),"2026-12-10"),
    /SITEMAP_LASTMOD_UNVERIFIED/);
  assert.throws(()=>assertMaterialLastmod(xml.replace("2026-11-09T00","2026-10-09T00"),"2026-12-10"),
    /SITEMAP_LASTMOD_OUTSIDE_MATERIAL_WINDOW/);
  assert.throws(()=>assertMaterialLastmod(xml.replace("2026-11-09T00","2026-12-11T00"),"2026-12-10"),
    /SITEMAP_LASTMOD_OUTSIDE_MATERIAL_WINDOW/);
  assert.throws(()=>assertMaterialLastmod(xml+xml,"2026-12-10"),
    /SITEMAP_MISSING_OR_DUPLICATE_PAGE/);
  assert.throws(()=>assertMaterialLastmod(xml.replace("https://zaprazi.cz/pujceni-choditka/","https://other.example/pujceni-choditka/"),"2026-12-10"),
    /SITEMAP_MISSING_OR_DUPLICATE_PAGE/);
});


test("Only prior four changed pages are asserted before 0.8.209 deploy; full six after",()=>{
  assert.equal(Object.keys(PREDEPLOY_BASELINE_DATES).length,4);
  const pre=selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.209",liveRelease:"0.8.208",integrity:"ok"});
  assert.equal(pre.mode,"predeploy_verified_baseline_only");
  assert.equal(assertMaterialLastmod(legacyXml,"2026-11-19",pre.dates).lastmodsVerified,4);
  const pending=selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.215",liveRelease:"0.8.214",integrity:"ok"});
  assert.equal(pending.mode,"predeploy_verified_214_dates_only");
  assert.equal(assertMaterialLastmod(legacyXml,"2026-11-19",pending.dates).lastmodsVerified,10);
  assert.equal(pending.dates["/choditka-pro-seniory/"],"2026-11-10");
  assert.throws(()=>selectLiveSitemapScope({event:"schedule",sourceRelease:"0.8.215",liveRelease:"0.8.214",integrity:"ok"}),/SITEMAP_LIVE_RELEASE_MISMATCH/);
  const pending216=selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.216",liveRelease:"0.8.215",integrity:"ok"});
  assert.equal(pending216.mode,"predeploy_verified_215_dates_only");
  assert.equal(Object.keys(pending216.dates).length,10);
  const pending217=selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.217",liveRelease:"0.8.216",integrity:"ok"});
  assert.equal(pending217.mode,"predeploy_verified_216_dates_only");
  assert.equal(Object.keys(pending217.dates).length,10);
  assert.throws(()=>selectLiveSitemapScope({event:"schedule",sourceRelease:"0.8.216",liveRelease:"0.8.215",integrity:"ok"}),/SITEMAP_LIVE_RELEASE_MISMATCH/);
  assert.throws(()=>selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.216",liveRelease:"0.8.214",integrity:"ok"}),/SITEMAP_LIVE_RELEASE_MISMATCH/);
  const post=selectLiveSitemapScope({event:"schedule",sourceRelease:"0.8.215",liveRelease:"0.8.215",integrity:"ok"});
  assert.equal(post.mode,"postdeploy_exact_release");
  assert.equal(assertMaterialLastmod(xml,"2026-12-10",post.dates).lastmodsVerified,28);
  const pre220=selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.221",liveRelease:"0.8.220",integrity:"ok"});
  assert.equal(pre220.mode,"predeploy_verified_220_dates_only");
  assert.equal(pre220.dates["/choditka-pro-seniory/"],"2026-11-10");
  assert.equal(PREDEPLOY_220_MATERIAL_DATES["/rollator-pro-seniory/"],"2026-11-10");
  const live220Xml=legacyXml.replace(/(<loc>https:\/\/zaprazi\.cz\/choditka-pro-seniory\/<\/loc><lastmod>)2026-11-17/,
    (_,prefix)=>prefix+"2026-11-10");
  assert.equal(assertMaterialLastmod(live220Xml,"2026-11-19",pre220.dates).lastmodsVerified,11);
  assert.throws(()=>assertMaterialLastmod(live220Xml,"2026-11-19",SOURCE_DATES),
    /SITEMAP_MISSING_OR_DUPLICATE_PAGE|SITEMAP_LASTMOD_OUTSIDE_MATERIAL_WINDOW/);
  assert.throws(()=>selectLiveSitemapScope({event:"push",sourceRelease:"0.8.221",liveRelease:"0.8.220",integrity:"ok"}),
    /SITEMAP_LIVE_RELEASE_MISMATCH/);
  const pre234=selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.234",liveRelease:"0.8.233",integrity:"ok"});
  assert.equal(pre234.mode,"predeploy_verified_233_dates_only");
  assert.equal(Object.keys(pre234.dates).length,11);
  assert.equal(PREDEPLOY_233_MATERIAL_DATES["/senior-malo-pije/"],undefined);
  assert.equal(assertMaterialLastmod(legacyXml,"2026-11-18",pre234.dates).lastmodsVerified,11);
  assert.throws(()=>selectLiveSitemapScope({event:"schedule",sourceRelease:"0.8.234",liveRelease:"0.8.233",integrity:"ok"}),
    /SITEMAP_LIVE_RELEASE_MISMATCH/);
  assert.throws(()=>selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.234",liveRelease:"0.8.232",integrity:"ok"}),
    /SITEMAP_LIVE_RELEASE_MISMATCH/);
  const pre235=selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.235",liveRelease:"0.8.234",integrity:"ok"});
  assert.equal(pre235.mode,"predeploy_verified_234_dates_only");
  assert.equal(assertMaterialLastmod(legacyXml,"2026-11-19",pre235.dates).lastmodsVerified,12);
  const pre236=selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.236",liveRelease:"0.8.235",integrity:"ok"});
  assert.equal(pre236.mode,"predeploy_verified_235_dates_only");
  assert.equal(assertMaterialLastmod(legacyXml,"2026-11-19",pre236.dates).lastmodsVerified,12);
  const pre237=selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.237",liveRelease:"0.8.236",integrity:"ok"});
  assert.equal(pre237.mode,"predeploy_verified_236_dates_only");
  assert.deepEqual(pre237.dates,PREDEPLOY_236_MATERIAL_DATES);
  assert.equal(pre237.dates["/choditko-na-pojistovnu/"],"2026-11-10");
  assert.equal(pre237.dates["/co-zmerit-pred-vyberem-choditka/"],"2026-11-08");
  assert.equal(pre237.dates["/choditka-pro-seniory/"],"2026-11-15");
  assert.equal(assertMaterialLastmod(legacyXml,"2026-11-19",pre237.dates).lastmodsVerified,12);
  for(const wrong of [
    {event:"push",liveRelease:"0.8.236",integrity:"ok"},
    {event:"pull_request",liveRelease:"0.8.235",integrity:"ok"},
    {event:"pull_request",liveRelease:"0.8.236",integrity:"partial"}
  ])assert.throws(()=>selectLiveSitemapScope({...wrong,sourceRelease:"0.8.237"}),
    /SITEMAP_LIVE_(?:RELEASE_MISMATCH|INTEGRITY_FAILED)/);
  for(const wrong of [
    {event:"push",liveRelease:"0.8.235",integrity:"ok"},
    {event:"schedule",liveRelease:"0.8.235",integrity:"ok"},
    {event:"pull_request",liveRelease:"0.8.234",integrity:"ok"},
    {event:"pull_request",liveRelease:"0.8.235",integrity:"partial"}
  ])assert.throws(()=>selectLiveSitemapScope({...wrong,sourceRelease:"0.8.236"}),
    /SITEMAP_LIVE_(?:RELEASE_MISMATCH|INTEGRITY_FAILED)/);
  for(const wrong of [
    {event:"push",liveRelease:"0.8.234",integrity:"ok"},
    {event:"schedule",liveRelease:"0.8.234",integrity:"ok"},
    {event:"pull_request",liveRelease:"0.8.233",integrity:"ok"},
    {event:"pull_request",liveRelease:"0.8.234",integrity:"partial"}
  ])assert.throws(()=>selectLiveSitemapScope({...wrong,sourceRelease:"0.8.235"}),
    /SITEMAP_LIVE_(?:RELEASE_MISMATCH|INTEGRITY_FAILED)/);
  for(const opts of [
    {event:"schedule",sourceRelease:"0.8.209",liveRelease:"0.8.208",integrity:"ok"},
    {event:"pull_request",sourceRelease:"0.8.209",liveRelease:"0.8.207",integrity:"ok"},
    {event:"pull_request",sourceRelease:"0.8.209",liveRelease:"0.8.208",integrity:"partial"}
  ])assert.throws(()=>selectLiveSitemapScope(opts),/SITEMAP_LIVE_/);
});


const liveBed=String.raw`<!doctype html>
<head><meta name="zaprazi-release" content="0.8.211">
<meta name="zaprazi-integrity" content="ok"></head>
<main>
<section class="zp-hero"><div class="zp-wrap">
<h1>Senior nemůže vstát z postele</h1>
<p class="zp-muted-copy"><strong>Rychlá odpověď:</strong>
Když se nedokáže posadit nebo zvednout ze sedu, při náhlém zhoršení
jej nezkoušejte zvedat silou; situaci ověřte s odborníkem.
<a href="#rozhodnuti-vstavani-postel">Co udělat dnes</a>
<a href="#kontroly-postele">Co změřit</a></p>
<div class="zp-hero-actions"><a href="#rozhodnuti-vstavani-postel">Zopakovat bezpečnou navigaci</a></div>
</div></section>
<section id="rozhodnuti-vstavani-postel"></section>
<section id="kontroly-postele"></section></main>`;

test("0.8.211 actual first-screen safety answer and repeated safe navigation pass",()=>{
  const result=assertBedFirstAnswer(liveBed,"0.8.211");
  assert.equal(result.bedFirstAnswer,"verified");
  assert.equal(result.bedAnchorsVerified,2);
  for(const v of [
    liveBed.replace('content="0.8.211"','content="0.8.210"'),
    liveBed.replace('content="ok"','content="partial"'),
    liveBed.replace("Rychlá odpověď:","Něco jiného:"),
    liveBed.replace("nezkoušejte zvedat silou","zkuste jej zvednout"),
    liveBed.replace('href="#kontroly-postele"','href="#chybi-kotva"'),
    liveBed.replace('<section id="kontroly-postele"></section>',''),
    liveBed.replace('<section id="kontroly-postele"></section>',
      '<section id="kontroly-postele"></section><section id="kontroly-postele"></section>'),
    liveBed.replace('<div class="zp-hero-actions">','<form><input name="health"></form><div class="zp-hero-actions">'),
    liveBed.replace("</section>\n<section id=\"rozhodnuti",'<p class="zp-muted-copy">Rychlá odpověď: duplicitní</p></section>\n<section id="rozhodnuti')
  ])assert.throws(()=>assertBedFirstAnswer(v,"0.8.211"));
});
test("0.8.211's dated bed page must appear once, with actual verified date",()=>{
  assert.equal(Object.keys(SOURCE_DATES).length,28);
  assert.equal(PREDEPLOY_258_MATERIAL_DATES["/senior-nemuze-vstat-z-postele/"],"2026-11-09");
  assert.equal(SOURCE_DATES["/senior-nemuze-vstat-z-postele/"],"2026-11-29");
  const missing=xml.replace(/<url><loc>https:\/\/zaprazi\.cz\/senior-nemuze-vstat-z-postele\/<\/loc>[\s\S]*?<\/url>/,"");
  assert.throws(()=>assertMaterialLastmod(missing,"2026-12-10"),/SITEMAP_MISSING_OR_DUPLICATE_PAGE/);
  const invalid=xml.replace('<loc>https://zaprazi.cz/senior-nemuze-vstat-z-postele/</loc><lastmod>2026-11-29',
    '<loc>https://zaprazi.cz/senior-nemuze-vstat-z-postele/</loc><lastmod>2026-10-09');
  assert.throws(()=>assertMaterialLastmod(invalid,"2026-12-10"),/SITEMAP_LASTMOD_OUTSIDE_MATERIAL_WINDOW/);
});


test("all 28 source material lastmods are captured; no hardcoded ten-page blind spot",()=>{
  assert.equal(Object.keys(SOURCE_DATES).length,28);
  assert.equal(SOURCE_DATES["/senior-malo-pije/"],"2026-11-18");
  assert.equal(SOURCE_DATES["/choditko-na-pojistovnu/"],"2026-12-07");
  assert.equal(SOURCE_DATES["/rollator-pro-seniory/"],"2026-12-06");
  assert.equal(SOURCE_DATES["/choditka-pro-seniory/"],"2026-12-06");
  assert.equal(SOURCE_DATES["/jak-vybrat-pecovatelskou-sluzbu/"],"2026-11-10");
  assert.equal(SOURCE_DATES["/navrat-z-nemocnice/"],"2026-11-10");
  assert.equal(SOURCE_DATES["/otazky-pred-propustenim-z-nemocnice/"],"2026-11-10");
  assert.equal(Object.keys(PREDEPLOY_216_MATERIAL_DATES).length,10);
  assert.throws(()=>assertMaterialLastmod(
    xml.replace(/<url><loc>https:\/\/zaprazi\.cz\/rollator-pro-seniory\/<\/loc>[\s\S]*?<\/url>/,""),
    "2026-11-18"),/SITEMAP_MISSING_OR_DUPLICATE_PAGE/);
  const source="function zaprazi_2_material_sitemap_page_dates() { return array(\n"+
    Object.entries(SOURCE_DATES).map(([path,date])=>
      "'"+path.slice(1,-1)+"' => '"+date+"T00:00:00+00:00',").join("\n")+
    "\n); }";
  assert.deepEqual(materialLastmodDates(source),SOURCE_DATES);
  assert.throws(()=>materialLastmodDates(source.replace(
    "'pujceni-choditka' => '2026-12-06T00:00:00+00:00',",
    "'pujceni-choditka' => '2026-12-06T00:00:00+00:00',\n"+
    "'pujceni-choditka' => '2026-12-06T00:00:00+00:00',"
  )),/SITEMAP_MATERIAL_DATE_DUPLICATE/);
  assert.throws(()=>materialLastmodDates(source.replace(
    "'rollator-pro-seniory' => '2026-12-06T00:00:00+00:00',",
    "'rollator-pro-seniory' => '2026-13-10T00:00:00+00:00',"
  )),/SITEMAP_MATERIAL_DATE_INVALID/);
});

test("0.8.250 predeploy validates actual 0.8.249 material date, not the candidate",()=>{
 const s=selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.250",liveRelease:"0.8.249",integrity:"ok"});
 assert.deepEqual(s.dates,PREDEPLOY_249_MATERIAL_DATES);
 assert.equal(s.dates["/choditko-na-pojistovnu/"],"2026-11-16");
 assert.throws(()=>selectLiveSitemapScope({event:"push",sourceRelease:"0.8.250",liveRelease:"0.8.249",integrity:"ok"}));
});

test("0.8.257 predeploy uses only exact 0.8.256 dates; three substantive revisions require actual deploy",()=>{
 const pre=selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.257",liveRelease:"0.8.256",integrity:"ok"});
 assert.deepEqual(pre.dates,PREDEPLOY_256_MATERIAL_DATES);
 assert.equal(Object.keys(pre.dates).length,12);
 for(const path of ["/pujceni-choditka/","/madlo-k-wc-pro-seniory/","/sedatko-do-vany-pro-seniory/"])
   assert.equal(PREDEPLOY_263_MATERIAL_DATES[path],"2026-11-29");
 assert.equal(pre.dates["/pujceni-choditka/"],"2026-11-09");
 assert.throws(()=>selectLiveSitemapScope({event:"schedule",sourceRelease:"0.8.257",liveRelease:"0.8.256",integrity:"ok"}),/SITEMAP_LIVE_RELEASE_MISMATCH/);
});

test("0.8.258 predeploy checks exactly the 14 live 0.8.257 dates, not three new editorial dates",()=>{
 const pre=selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.258",liveRelease:"0.8.257",integrity:"ok"});
 assert.deepEqual(pre.dates,PREDEPLOY_257_MATERIAL_DATES);
 assert.equal(Object.keys(pre.dates).length,14);
 for(const path of ["/prevoz-seniora-k-lekari/","/oblekani-ponozek-a-kalhot-bez-ohybani/","/vstavani-z-kresla-pro-seniora/"]) {assert.equal(SOURCE_DATES[path],"2026-11-29");assert.equal(pre.dates[path],undefined);}
 assert.throws(()=>selectLiveSitemapScope({event:"schedule",sourceRelease:"0.8.258",liveRelease:"0.8.257",integrity:"ok"}),/SITEMAP_LIVE_RELEASE_MISMATCH/);
});

test("0.8.259 predeploy checks only exact 0.8.258 material dates; all nine revisions require deployment",()=>{
 const pre=selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.259",liveRelease:"0.8.258",integrity:"ok"});
 assert.deepEqual(pre.dates,PREDEPLOY_258_MATERIAL_DATES);
 assert.equal(Object.keys(pre.dates).length,17);
 for(const path of ["/najezdova-rampa-na-jeden-schod/","/prahy-pro-choditko-a-vozik/","/schody-pro-seniora-doma/","/choditko-do-bytu-pro-seniory/","/toaletni-zidle-pro-seniory/","/sprchovaci-zidle-pro-seniory/","/nastavec-na-wc-pro-seniory/"]){assert.equal(pre.dates[path],undefined);assert.equal(PREDEPLOY_262_MATERIAL_DATES[path],"2026-11-29");}
 assert.equal(pre.dates["/rollator-pro-seniory/"],"2026-11-27");
 assert.equal(pre.dates["/senior-nemuze-vstat-z-postele/"],"2026-11-09");
 assert.throws(()=>selectLiveSitemapScope({event:"push",sourceRelease:"0.8.259",liveRelease:"0.8.258",integrity:"ok"}),/SITEMAP_LIVE_RELEASE_MISMATCH/);
});

test("0.8.261 predeploy excludes only the new material revision until exact deploy",()=>{
 const pre=selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.261",liveRelease:"0.8.260",integrity:"ok"});
 assert.equal(Object.keys(pre.dates).length,24);
 assert.equal(pre.dates["/senior-odmita-choditko/"],undefined);
 assert.equal(PREDEPLOY_265_MATERIAL_DATES["/senior-odmita-choditko/"],"2026-11-30");
 assert.equal(SOURCE_DATES["/senior-odmita-choditko/"],"2026-12-07");
 assert.throws(()=>selectLiveSitemapScope({event:"push",sourceRelease:"0.8.261",liveRelease:"0.8.260",integrity:"ok"}),/SITEMAP_LIVE_RELEASE_MISMATCH/);
});

test("0.8.262 PR audits exactly accepted 0.8.261 material dates",()=>{
 const pre=selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.262",liveRelease:"0.8.261",integrity:"ok"});
 assert.equal(Object.keys(pre.dates).length,25);
 assert.equal(pre.dates["/choditka-pro-seniory/"],"2026-11-17");
 assert.equal(SOURCE_DATES["/choditka-pro-seniory/"],"2026-12-06");
 assert.throws(()=>selectLiveSitemapScope({event:"push",sourceRelease:"0.8.262",liveRelease:"0.8.261",integrity:"ok"}),/SITEMAP_LIVE_RELEASE_MISMATCH/);
});

test("0.8.263 predeploy retains exact 0.8.262 dates for four purchase decision pages",()=>{
 const pre=selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.263",liveRelease:"0.8.262",integrity:"ok"});
 assert.deepEqual(pre.dates,PREDEPLOY_262_MATERIAL_DATES);
 for(const path of ["/choditka-pro-seniory/","/choditko-do-bytu-pro-seniory/","/rollator-pro-seniory/","/co-zmerit-pred-vyberem-choditka/"]){assert.equal(SOURCE_DATES[path],"2026-12-06");assert.ok(pre.dates[path]<SOURCE_DATES[path]);}
 assert.throws(()=>selectLiveSitemapScope({event:"schedule",sourceRelease:"0.8.263",liveRelease:"0.8.262",integrity:"ok"}),/SITEMAP_LIVE_RELEASE_MISMATCH/);
});

test("0.8.264 predeploy retains exact 0.8.263 dates and rejects premature postdeploy",()=>{
 const pre=selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.264",liveRelease:"0.8.263",integrity:"ok"});
 assert.deepEqual(pre.dates,PREDEPLOY_263_MATERIAL_DATES);
 for(const path of ["/pujceni-choditka/","/prahy-pro-choditko-a-vozik/","/najezdova-rampa-na-jeden-schod/"]){assert.equal(pre.dates[path],"2026-11-29");assert.equal(SOURCE_DATES[path],"2026-12-06");}
 assert.throws(()=>selectLiveSitemapScope({event:"push",sourceRelease:"0.8.264",liveRelease:"0.8.263",integrity:"ok"}),/SITEMAP_LIVE_RELEASE_MISMATCH/);
});

 test("0.8.265 PR retains exact 0.8.264 live material dates; five editorial revisions require actual deploy",()=>{
 const pre=selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.265",liveRelease:"0.8.264",integrity:"ok"});
 assert.deepEqual(pre.dates,PREDEPLOY_264_MATERIAL_DATES);
 assert.equal(Object.keys(pre.dates).length,25);
 for(const path of ["/sprchovaci-zidle-pro-seniory/","/nastavec-na-wc-pro-seniory/","/madlo-k-wc-pro-seniory/","/sedatko-do-vany-pro-seniory/"]){assert.equal(pre.dates[path],"2026-11-29");assert.equal(SOURCE_DATES[path],"2026-12-06");}
 assert.equal(pre.dates["/sprchova-zidle-maly-kout-80x80/"],undefined);
 assert.equal(SOURCE_DATES["/sprchova-zidle-maly-kout-80x80/"],"2026-12-06");
 assert.throws(()=>selectLiveSitemapScope({event:"push",sourceRelease:"0.8.265",liveRelease:"0.8.264",integrity:"ok"}),/SITEMAP_LIVE_RELEASE_MISMATCH/);
 assert.throws(()=>selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.265",liveRelease:"0.8.263",integrity:"ok"}),/SITEMAP_LIVE_RELEASE_MISMATCH/);
});


test("0.8.266 PR retains exactly the accepted 0.8.265 material dates",()=>{
 const pre=selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.266",liveRelease:"0.8.265",integrity:"ok"});
 assert.deepEqual(pre.dates,PREDEPLOY_265_MATERIAL_DATES);
 assert.equal(Object.keys(pre.dates).length,26);
 assert.equal(pre.dates["/senior-odmita-choditko/"],"2026-11-30");
 assert.equal(SOURCE_DATES["/senior-odmita-choditko/"],"2026-12-07");
 assert.deepEqual(Object.entries(PREDEPLOY_266_MATERIAL_DATES).filter(([path,date])=>date!==pre.dates[path]).map(([path])=>path),["/senior-odmita-choditko/"]);
 assert.throws(()=>selectLiveSitemapScope({event:"push",sourceRelease:"0.8.266",liveRelease:"0.8.265",integrity:"ok"}),/SITEMAP_LIVE_RELEASE_MISMATCH/);
 assert.throws(()=>selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.266",liveRelease:"0.8.264",integrity:"ok"}),/SITEMAP_LIVE_RELEASE_MISMATCH/);
});

 test("0.8.267 PR verifies exact 0.8.266 predecessor; both new material edits require actual deploy",()=>{
 const pre=selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.267",liveRelease:"0.8.266",integrity:"ok"});
 assert.deepEqual(pre.dates,PREDEPLOY_266_MATERIAL_DATES);
 assert.equal(Object.keys(pre.dates).length,26);
 assert.equal(pre.dates["/choditko-na-pojistovnu/"],"2026-11-27");
 assert.equal(pre.dates["/nastupovani-seniora-do-auta/"],undefined);
 for(const path of ["/choditko-na-pojistovnu/","/nastupovani-seniora-do-auta/"])assert.equal(SOURCE_DATES[path],"2026-12-07");
 assert.deepEqual(Object.entries(PREDEPLOY_267_MATERIAL_DATES).filter(([path,date])=>date!==pre.dates[path]).map(([path])=>path),["/choditko-na-pojistovnu/","/nastupovani-seniora-do-auta/"]);
 assert.throws(()=>selectLiveSitemapScope({event:"push",sourceRelease:"0.8.267",liveRelease:"0.8.266",integrity:"ok"}),/SITEMAP_LIVE_RELEASE_MISMATCH/);
 assert.throws(()=>selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.267",liveRelease:"0.8.265",integrity:"ok"}),/SITEMAP_LIVE_RELEASE_MISMATCH/);
 });

test("0.8.268 PR validates only independently accepted live 0.8.267 sitemap dates",()=>{
  const pre=selectLiveSitemapScope({event:"pull_request",sourceRelease:"0.8.268",liveRelease:"0.8.267",integrity:"ok"});
  assert.equal(pre.mode,"predeploy_verified_267_dates_only");
  assert.deepEqual(pre.dates,PREDEPLOY_267_MATERIAL_DATES);
  assert.equal(Object.keys(pre.dates).length,27);
  assert.equal(pre.dates["/invalidni-vozik-na-pojistovnu/"],undefined);
  assert.equal(SOURCE_DATES["/invalidni-vozik-na-pojistovnu/"],"2026-12-10");
  assert.throws(()=>assertMaterialLastmod(
    '<urlset>'+Object.entries(pre.dates).map(([path,date])=>'<url><loc>https://zaprazi.cz'+path+'</loc><lastmod>'+date+'T00:00:00+00:00</lastmod></url>').join('')+'</urlset>',
    "2026-12-10",SOURCE_DATES),/SITEMAP_MISSING_OR_DUPLICATE_PAGE/);
  for(const opts of [
    {event:"push",sourceRelease:"0.8.268",liveRelease:"0.8.267",integrity:"ok"},
    {event:"schedule",sourceRelease:"0.8.268",liveRelease:"0.8.267",integrity:"ok"},
    {event:"pull_request",sourceRelease:"0.8.268",liveRelease:"0.8.266",integrity:"ok"},
    {event:"pull_request",sourceRelease:"0.8.268",liveRelease:"0.8.267",integrity:"partial"}
  ]) assert.throws(()=>selectLiveSitemapScope(opts),/SITEMAP_LIVE_/);
});