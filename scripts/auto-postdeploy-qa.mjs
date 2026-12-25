#!/usr/bin/env node
import {recoverPublicGet503} from "./lib/public-origin-503.mjs";
/**
 * Observe a manually deployed WordPress release and, only after strict public
 * integrity checks, request the existing full read-only Production Advisor QA.
 *
 * This never updates WordPress, a Git ref, site content, affiliate data, or
 * Growth Graph safety status. Green here is NOT a production QA pass.
 */
import {fileURLToPath,pathToFileURL} from "node:url";
import {resolve} from "node:path";
import {SOURCE_THEME_RELEASE} from "./lib/live-release.mjs";
import {RELEASE_CHECK_PATHS,verifyReleaseCoherence,readReleaseMarkers,hasConsistentAffiliateGroups} from "./audit-live-release-coherence.mjs";
import {verifyTransportMobility248} from "./audit-live-transport-mobility-248.mjs";
import {assertLiveHomeAdvisorEntry} from "./verify-live-release-and-guides.mjs";
import {assertMonthlySuklEvidence} from "./audit-live-mobility-acquisition-184.mjs";

const ORIGIN="https://zaprazi.cz";
const READINESS=ORIGIN+"/wp-json/zaprazi/v1/affiliate-readiness";
const INSURANCE_PATH="/choditko-na-pojistovnu/";
const WHEELCHAIR_268_PATH="/invalidni-vozik-na-pojistovnu/";
const WHEELCHAIR_268_RELEASE="0.8.268";
const VZP_WHEELCHAIR_2026="https://www.vzp.cz/o-nas/tiskove-centrum/otazky-tydne/uhrada-invalidniho-voziku";
const SUKL_EPOUKAZ_2026="https://sukl.gov.cz/media/tiskove-zpravy/poukaz-na-zdravotnicke-prostredky-od-1-ledna-2026-uz-jen-elektronicky/";
const INSURANCE_FIRST_RELEASE="0.8.199";
const MOBILITY_HANDOFF_RELEASE="0.8.200";
const INSURANCE_SEARCH_RELEASE="0.8.210";
const WALKER_HUB_PATH="/choditka-pro-seniory/";
const INDOOR_WALKER_PATH="/choditko-do-bytu-pro-seniory/";
const CHAIR_PATH="/vstavani-z-kresla-pro-seniora/";
const CHAIR_HANDOFF_RELEASE="0.8.245";
const STAIRS_ENTRY_RELEASE="0.8.246";
const TRANSPORT_MOBILITY_RELEASE="0.8.248";
const HOME_ADVISOR_ENTRY_RELEASE="0.8.249";
const DECEMBER_SUKL_RELEASE="0.8.250";
const pragueDay=now=>new Intl.DateTimeFormat("sv-SE",{timeZone:"Europe/Prague",year:"numeric",month:"2-digit",day:"2-digit"}).format(now);
const TRANSPORT_PATH="/prevoz-seniora-k-lekari/";
const STAIRS_PATH="/schody-pro-seniora-doma/";
const atLeast=(version,min)=>VERSION.test(version)&&
  version.split(".").map(Number).reduce((acc,n,i)=>acc===0?
    Math.sign(n-Number(min.split(".")[i])):acc,0)>=0;
const VZP_SOURCE="https://www.vzp.cz/o-nas/tiskove-centrum/otazky-tydne/proplaceni-choditka";
const REPO="Rastty/zaprazi-2";
const WORKFLOW="production-advisor-qa.yml";
const VERSION=/^\d+\.\d+\.\d+$/;
const SHA=/^[0-9a-f]{40}$/;
const MAX_DISPATCH_ATTEMPTS_PER_SHA=2;

function publicSummary(status,sourceRelease,liveRelease=null){
  const v={status,source_release:sourceRelease};
  if(typeof liveRelease==="string"&&VERSION.test(liveRelease))v.live_release=liveRelease;
  return v;
}

class PublicProbeFailure extends Error {
  constructor(url, reason) {
    // Constructed only after getPublic's exact URL allowlist. Neither a server
    // response URL nor an underlying exception can enter this diagnostic.
    super("Public probe failed for "+url.slice(ORIGIN.length)+": "+reason);
  }
}

async function getPublic(url,accept,fetchImpl){
  if(url!==READINESS&&url!==ORIGIN+INSURANCE_PATH&&url!==ORIGIN+WALKER_HUB_PATH&&
    url!==ORIGIN+INDOOR_WALKER_PATH&&url!==ORIGIN+CHAIR_PATH&&
    url!==ORIGIN+WHEELCHAIR_268_PATH&&
    url!==ORIGIN+TRANSPORT_PATH&&url!==ORIGIN+STAIRS_PATH&&
    !RELEASE_CHECK_PATHS.some(path=>url===ORIGIN+path))
    throw new Error("Unexpected public probe URL");
  let response;
  try {
    const init={
      method:"GET",redirect:"error",cache:"no-store",
      headers:{Accept:accept,"Cache-Control":"no-cache","User-Agent":"zaprazimonitor/1.0"},
      signal:AbortSignal.timeout(20000)
    };
    const first=await fetchImpl(url,init);
    response=await recoverPublicGet503(first,url,init,fetchImpl);
  } catch {
    throw new PublicProbeFailure(url,"transport or refused redirect");
  }
  if(response?.status!==200){
    const status=response?.status;
    const validStatus=Number.isInteger(status)&&status>=100&&status<=599;
    throw new PublicProbeFailure(url,validStatus?"HTTP "+status:"invalid HTTP response");
  }
  if(response.url&&response.url!==url)
    throw new PublicProbeFailure(url,"unexpected response URL");
  return response;
}


/**
 * Release-specific feature proof, not just a matching theme version marker.
 * The 0.8.199 value proposition is a real first-screen three-step answer
 * including a safe path to the Advisor and the official VZP warning.
 * This is deliberately NOT a clinical, merchant or conversion acceptance.
 */
export function verifyInsuranceFirstAnswer(html,expected){
  if(!atLeast(expected,INSURANCE_FIRST_RELEASE))
    throw new Error("Not a 0.8.199+ feature check");
  const metadata=readReleaseMarkers(html);
  if(metadata.release!==expected)
    throw new Error("Insurance landing release does not match source");

  const candidates=[...String(html).matchAll(/<section\b[^>]*>/gi)]
    .filter(m=>/\bid\s*=\s*(["'])rychla-cesta-na-epoukaz\1/i.test(m[0]));
  if(candidates.length!==1)
    throw new Error("Missing or duplicate ePoukaz first-answer section");
  const start=candidates[0].index+candidates[0][0].length;
  const end=html.indexOf("</section>",start);
  if(end<=start)throw new Error("Malformed ePoukaz first-answer section");
  const section=html.slice(start,end).replace(/<!--[\s\S]*?-->/g,"")
    .replace(/<(?:script|style|noscript|template)\b[^>]*>[\s\S]*?<\/(?:script|style|noscript|template)\s*>/gi,"");
  const text=section.replace(/<[^>]+>/g," ").replace(/\s+/g," ").trim();
  const required=[
    "Jak získat chodítko na pojišťovnu",
    "Ověřte bezpečný typ pomůcky",
    "Zeptejte se předepisujícího lékaře",
    "U oprávněného výdejce ověřte přesný model",
    "Neplaťte předem v očekávání zpětného proplacení"
  ];
  for(const phrase of required)
    if(!text.includes(phrase))throw new Error("ePoukaz first answer is incomplete");
  if((section.match(/<li\b/gi)||[]).length!==3||!/<ol\b/i.test(section))
    throw new Error("ePoukaz first answer must have exactly three steps");
  const links=[...section.matchAll(/<a\b[^>]*>/gi)].map(m=>
    m[0].match(/\bhref\s*=\s*(["'])([^"']+)\1/i)?.[2]).filter(Boolean);
  if(!links.includes(ORIGIN+"/#poradce")||!links.includes(VZP_SOURCE))
    throw new Error("Missing safe Advisor or primary VZP route");
  if(/<form\b|data-zp-offer|data-zp-merchant-link|affiliateMap/i.test(section))
    throw new Error("ePoukaz guidance must not bypass fit gate");
  return true;
}


/**
 * Verify the actual 0.8.210 search-first hero on the live WordPress page.
 * Read-only: no tracking URLs, clinical answers, affiliate links or user input.
 */
export function verifyInsuranceSearchHero(html,expected){
  if(!atLeast(expected,INSURANCE_SEARCH_RELEASE))
    throw new Error("Not a 0.8.210+ feature check");
  if(readReleaseMarkers(html).release!==expected)
    throw new Error("Insurance search hero release does not match source");

  const heroes=[...String(html).matchAll(/<section\s+class=["']zp-hero["']\s*>/gi)];
  if(heroes.length!==1)throw new Error("Expected exactly one insurance hero");
  const start=heroes[0].index+heroes[0][0].length;
  const end=html.indexOf("</section>",start);
  if(end<=start)throw new Error("Insurance hero malformed");
  const hero=html.slice(start,end);
  const answer=hero.match(/<p class="zp-muted-copy">([\s\S]*?)<\/p>/)?.[1];
  if(!answer)throw new Error("Missing exact quick-answer paragraph");
  const plain=answer.replace(/<!--[\s\S]*?-->/g,"").replace(/<[^>]+>/g," ")
    .replace(/\s+/g," ").trim();
  for(const phrase of ["Rychlá odpověď:", "Některá chodítka mohou být hrazena",
    "Nestačí koupit chodítko v e-shopu a poslat účtenku pojišťovně"])
    if(!plain.includes(phrase))throw new Error("Missing search-first insurance answer");
  for(const target of ["rychla-cesta-na-epoukaz","zp-overit-mesicni-seznam"]){
    const hrefs=[...answer.matchAll(/<a\b[^>]*href=["']([^"']+)["'][^>]*>/gi)].map(m=>m[1]);
    if(hrefs.filter(href=>href==="#"+target).length!==1)
      throw new Error("Missing or duplicate first-screen navigation");
    if([...html.matchAll(new RegExp('\\bid=["\\u0027]'+target+'["\\u0027]','g'))].length!==1)
      throw new Error("Missing or duplicate anchor destination");
  }
  const good="https://sukl.gov.cz/faq/jaka-jsou-pravidla-pro-predepisovani-a-vydej-zdravotnickych-prostredku-od-1-1-2026/";
  const officialFaqs=[...String(html).matchAll(/href=["'](https:\/\/sukl\.gov\.cz\/faq\/[^"']+)["']/gi)].map(m=>m[1]);
  const dispensary="https://sukl.gov.cz/faq/ovlivni-povinny-epoukaz-svobodny-vyber-vydejny-pacientem/";
  const allowed=atLeast(expected,"0.8.252")?[good,dispensary]:[good];
  if(officialFaqs.filter(url=>url===good).length<2||
     (atLeast(expected,"0.8.252")&&officialFaqs.filter(url=>url===dispensary).length!==1)||
     officialFaqs.some(url=>!allowed.includes(url)))
    throw new Error("Missing or inconsistent official FAQ source");
  if(/<form\b|data-zp-offer|data-zp-merchant-link|affiliateMap/i.test(hero))
    throw new Error("Search-first hero must never bypass the Advisor");
  return true;
}

function hasExactTrackedAnchor(html,expectedHref){
  const matches=[...String(html).matchAll(/<a\b[^>]*>/gi)]
    .filter(m=>/\bdata-zp-journey\s*=\s*(["'])advisor\1/i.test(m[0]))
    .map(m=>m[0].match(/\bhref\s*=\s*(["'])([^"']+)\1/i)?.[2])
    .filter(Boolean);
  return matches.includes(expectedHref);
}

/** Verify the specific user-facing change in 0.8.200, not a version stamp. */
export function verifyMobilityGuideHandoffs({hub,indoor,insurance},expected){
  if(!atLeast(expected,MOBILITY_HANDOFF_RELEASE))
    throw new Error("Not a 0.8.200+ feature check");
  for(const html of [hub,indoor,insurance]){
    if(readReleaseMarkers(html).release!==expected)
      throw new Error("Mobility landing has stale or mixed release");
  }
  if(!hasExactTrackedAnchor(hub,ORIGIN+"/choditko-do-bytu-pro-seniory/#poradce-choditko-byt")||
     !hasExactTrackedAnchor(hub,ORIGIN+"/rollator-pro-seniory/#poradce-rollator"))
    throw new Error("Missing exact tracked Walker hub Advisor routes");
  if(!hasExactTrackedAnchor(indoor,"#poradce-choditko-byt")||
     !indoor.includes('id="poradce-choditko-byt"'))
    throw new Error("Missing indoor Walker Advisor action or target");
  // A generic hero CTA is insufficient: this action must exist inside the
  // new first-answer section itself and must point to the original Advisor.
  const start=insurance.indexOf('id="rychla-cesta-na-epoukaz"');
  const end=start<0?-1:insurance.indexOf("</section>",start);
  if(end<=start||!hasExactTrackedAnchor(insurance.slice(start,end),ORIGIN+"/#poradce"))
    throw new Error("Missing ePoukaz first-answer Advisor handoff");
  return true;
}

/** Prove the actual safe 0.8.245+ chair-to-Mobility first action, not only a version marker. */
export function verifyChairMobilityHandoff(html,expected){
  if(!atLeast(expected,CHAIR_HANDOFF_RELEASE))
    throw new Error("Not a 0.8.245+ feature check");
  if(readReleaseMarkers(html).release!==expected)
    throw new Error("Chair guide has stale or mixed release");
  const sections=[...String(html).matchAll(/<section\b[^>]*>/gi)].filter(m=>
    /\bid\s*=\s*(["'])jak-postupovat-kreslo\1/i.test(m[0]));
  if(sections.length!==1)throw new Error("Missing or duplicate chair first-action section");
  const start=sections[0].index+sections[0][0].length;
  const end=html.indexOf("</section>",start);
  if(end<=start)throw new Error("Malformed chair first-action section");
  const section=html.slice(start,end).replace(/<!--[\s\S]*?-->/g,"")
    .replace(/<(?:script|style|noscript|template)\b[^>]*>[\s\S]*?<\/(?:script|style|noscript|template)\s*>/gi,"");
  const plain=section.replace(/<[^>]+>/g," ").replace(/\s+/g," ").trim();
  for(const phrase of [
    "Vstávání je bezpečné, ale při následné chůzi chybí jistota?",
    "bez fyzického přidržování bezpečně stát a chodit",
    "Poradce nevybírá pomůcku pro zvedání z křesla",
    "nejprve domluvte odborné posouzení"
  ]) if(!plain.includes(phrase))throw new Error("Missing chair handoff safety explanation");
  const anchors=[...section.matchAll(/<a\b[^>]*>/gi)].map(m=>m[0]);
  const tracked=anchors.filter(a=>/\bdata-zp-journey\s*=\s*(["'])advisor\1/i.test(a));
  if(tracked.length!==1||!hasExactTrackedAnchor(section,ORIGIN+"/#poradce"))
    throw new Error("Missing or duplicate exact tracked chair Advisor link");
  if(/\brel\s*=\s*(["'])[^"']*\bsponsored\b/i.test(tracked[0])||
     /<form\b|data-zp-merchant-link|data-zp-offer|\?[^"']*answer=/i.test(section))
    throw new Error("Chair first-action cannot bypass safety or merchant fit gates");
  return true;
}


/**
 * 0.8.246 changes only two existing contextual first actions. Verify the
 * exact deployed href INSIDE the named decision card rather than merely
 * finding a link in footer/sidebar. Core pages are already fetched by the
 * release-coherence gate: zero extra network traffic, no affiliate requests.
 */
export function verifyStairsContextualJourneys(pages,expected){
  if(!atLeast(expected,STAIRS_ENTRY_RELEASE))
    throw new Error("Stairs proof requires source release 0.8.246+");
  if(!Array.isArray(pages)||pages.length!==RELEASE_CHECK_PATHS.length)
    throw new Error("Incomplete core page evidence");
  const byPath=new Map();
  for(const page of pages){
    if(!page||!RELEASE_CHECK_PATHS.includes(page.path)||byPath.has(page.path))
      throw new Error("Unexpected core page evidence");
    byPath.set(page.path,page.html);
  }
  const expectedHref=ORIGIN+"/schody-pro-seniora-doma/";
  const cases=[
    {path:"/",heading:"Návrat z nemocnice",
      action:"Nejdřív prověřit bezpečný přístup po schodech",
      safety:"bez riskantního přenášení"},
    {path:"/navrat-z-nemocnice/",heading:"1. Vstup a přesun",
      action:"Co prověřit na schodišti před propuštěním",
      safety:"chodítko není řešením schodiště"}
  ];
  for(const item of cases){
    const html=byPath.get(item.path);
    if(typeof html!=="string"||readReleaseMarkers(html).release!==expected)
      throw new Error("Wrong or missing stairs journey release");
    const cards=[...html.matchAll(/<article\b[^>]*>[\s\S]*?<\/article>/gi)].map(x=>x[0]);
    const matches=cards.filter(card=>card.includes("<h3>"+item.heading+"</h3>"));
    if(matches.length!==1)throw new Error("Stairs decision card missing or duplicated");
    const card=matches[0];
    const links=[...card.matchAll(/<a\b[^>]*>/gi)].map(x=>x[0]);
    const exact=links.filter(tag=>
      /\bhref\s*=\s*(["'])https:\/\/zaprazi\.cz\/schody-pro-seniora-doma\/\1/i.test(tag));
    if(exact.length!==1||
       card.split(expectedHref).length!==2||
       links.some(tag=>/\/schody-pro-seniora-doma\/[?#]/i.test(tag)))
      throw new Error("Stairs decision card lacks one exact safe canonical href");
    const rendered=card.replace(/<!--[\s\S]*?-->/g,"")
      .replace(/<[^>]+>/g," ").replace(/\s+/g," ").trim();
    if(!rendered.includes(item.action)||!rendered.includes(item.safety))
      throw new Error("Stairs context or safety copy missing");
    if(/<form\b|data-zp-merchant-link|data-zp-affiliate-target|data-zp-offer/i.test(card)||
       /\b(?:rel\s*=\s*["'][^"']*\bsponsored\b|target\s*=\s*["']_blank)/i.test(exact[0]))
      throw new Error("Stairs context cannot become ungated merchant action");
  }
  return true;
}

/**
 * Source-locked proof of the substantive 0.8.268 reimbursement update.
 * Exact release markers alone cannot prove the public guide was updated.
 * GET-only: no answers, affiliate redirects, orders or WordPress writes.
 */
export function verifyWheelchairReimbursement268(html,expected){
  if(!atLeast(expected,WHEELCHAIR_268_RELEASE))
    throw Error("Wheelchair content probe requires 0.8.268+");
  if(typeof html!=="string"||html.length>1_500_000||
     readReleaseMarkers(html).release!==expected)
    throw Error("Wheelchair guide is not on the expected release");
  const clean=html.replace(/<!--[\s\S]*?-->/g,"")
    .replace(/<(?:script|style|template|noscript)\b[^>]*>[\s\S]*?<\/(?:script|style|template|noscript)\s*>/gi,"");
  const heading="Nový postup VZP z prosince 2026: na co se předem zeptat?";
  const blocks=[...clean.matchAll(/<div\s+class=["']zp-decision-card["']\s*>\s*<h3>([^<]*)<\/h3>([\s\S]*?)<\/div>/gi)]
    .filter(x=>x[1]===heading);
  if(blocks.length!==1)throw Error("Missing or repeated December 2026 wheelchair evidence card");
  const card=blocks[0][2];
  const visible=card.replace(/<[^>]+>/g," ").replace(/\s+/g," ").trim();
  for(const phrase of [
    "7. 12. 2026","elektronicky přes ePoukaz","zaměřovací protokol",
    "podepsaný pojištěncem a technikem dodavatele",
    "Příslušenství nad základní výbavu",
    "Zápraží tyto osobní podklady nesbírá ani nepředává",
    "To není běžný komerční pronájem",
    "Samotný ePoukaz nezaručuje schválení úhrady"
  ]) if(!visible.includes(phrase))throw Error("Wheelchair reimbursement evidence is incomplete");
  if(/<form\b|<input\b|data-zp-offer|data-zp-merchant-link|data-zp-affiliate-target|affiliateMap/i.test(card))
    throw Error("Reimbursement evidence bypasses the safe acquisition route");

  // Sources must immediately follow this card; an unrelated footer link is not proof.
  const sourceTail=clean.slice(blocks[0].index+blocks[0][0].length);
  const note=sourceTail.match(/^\s*<p\s+class=["']zp-section-note["']\s*>([\s\S]*?)<\/p>/i)?.[1];
  if(!note)throw Error("Missing current official reimbursement references");
  const links=[...note.matchAll(/<a\b[^>]*\bhref=["']([^"']+)["'][^>]*>/gi)].map(x=>x[1]);
  if(links.filter(x=>x===VZP_WHEELCHAIR_2026).length!==1||
     links.filter(x=>x===SUKL_EPOUKAZ_2026).length!==1||
     links.some(x=>!x.startsWith("https://www.vzp.cz/")&&!x.startsWith("https://sukl.gov.cz/"))||
     /data-zp-merchant-link|data-zp-affiliate-target|\brel=["'][^"']*sponsored/i.test(note))
    throw Error("Wheelchair reference destinations are incomplete or not official");
  return true;
}

export function inspectPendingReadiness(data,expected){
  if(!data||typeof data!=="object"||Array.isArray(data)||!VERSION.test(data.release))
    return publicSummary("blocked_invalid_readiness",expected);
  const live=data.release;
  const validGroups=hasConsistentAffiliateGroups(data);
  if(data.integrity!=="ok"||data.slot_total!==25||
    data.configured_total!==25||!validGroups)
    return publicSummary("blocked_incomplete_live_integrity",expected,live);
  if(live!==expected)return publicSummary("pending_wp_pull_and_deploy",expected,live);
  return publicSummary("ready_for_full_qa_probe",expected,live);
}

export async function observePublicDeploy(fetchImpl=fetch,expected=SOURCE_THEME_RELEASE,clock=()=>new Date()){
  if(typeof expected!=="string"||!VERSION.test(expected))
    throw new Error("Invalid source release");
  const before=await (await getPublic(READINESS,"application/json",fetchImpl)).json();
  const pre=inspectPendingReadiness(before,expected);
  if(pre.status!=="ready_for_full_qa_probe")return pre;
  const pages=[];
  for(const path of RELEASE_CHECK_PATHS){
    const html=await (await getPublic(ORIGIN+path,"text/html",fetchImpl)).text();
    pages.push({path,html});
  }
  // Exact 0.8.199 rollout: verify the actual newly published ePoukaz
  // feature, not just generic version metadata on unrelated pages.
  // A probe that spans local midnight must not accept a cached prior-month claim.
  const monthlyDay=atLeast(expected,DECEMBER_SUKL_RELEASE)?pragueDay(clock()):null;
  const featureHtml=atLeast(expected,INSURANCE_FIRST_RELEASE)
    ?await (await getPublic(ORIGIN+INSURANCE_PATH,"text/html",fetchImpl)).text()
    :null;
  const hubHtml=atLeast(expected,MOBILITY_HANDOFF_RELEASE)
    ?await (await getPublic(ORIGIN+WALKER_HUB_PATH,"text/html",fetchImpl)).text()
    :null;
  const indoorHtml=atLeast(expected,MOBILITY_HANDOFF_RELEASE)
    ?await (await getPublic(ORIGIN+INDOOR_WALKER_PATH,"text/html",fetchImpl)).text()
    :null;
  const chairHtml=atLeast(expected,CHAIR_HANDOFF_RELEASE)
    ?await (await getPublic(ORIGIN+CHAIR_PATH,"text/html",fetchImpl)).text()
    :null;
  // The 0.8.248 addition is on TWO existing pages not in RELEASE_CHECK_PATHS.
  // Confirm the real contextual decisions before dispatching the full browser
  // suite. Source version and a page marker alone cannot prove the handoffs.
  // The same strict read-only verifier is reused by postdeploy Chrome QA.
  const transportHtml=atLeast(expected,TRANSPORT_MOBILITY_RELEASE)
    ?await (await getPublic(ORIGIN+TRANSPORT_PATH,"text/html",fetchImpl)).text()
    :null;
  const stairsHtml=atLeast(expected,TRANSPORT_MOBILITY_RELEASE)
    ?await (await getPublic(ORIGIN+STAIRS_PATH,"text/html",fetchImpl)).text()
    :null;
  // Probe this material update only after exact public readiness. Never
  // inspect new content on an older live WordPress release.
  const wheelchair268Html=atLeast(expected,WHEELCHAIR_268_RELEASE)
    ?await (await getPublic(ORIGIN+WHEELCHAIR_268_PATH,"text/html",fetchImpl)).text()
    :null;
  const after=await (await getPublic(READINESS,"application/json",fetchImpl)).json();
  try {
    const proof=verifyReleaseCoherence({before,after,pages,expected});
    if(featureHtml!==null)verifyInsuranceFirstAnswer(featureHtml,expected);
    if(featureHtml!==null&&atLeast(expected,INSURANCE_SEARCH_RELEASE))
      verifyInsuranceSearchHero(featureHtml,expected);
    if(hubHtml!==null)
      verifyMobilityGuideHandoffs({hub:hubHtml,indoor:indoorHtml,insurance:featureHtml},expected);
    if(chairHtml!==null)verifyChairMobilityHandoff(chairHtml,expected);
    if(atLeast(expected,STAIRS_ENTRY_RELEASE))verifyStairsContextualJourneys(pages,expected);
    if(transportHtml!==null)verifyTransportMobility248({transport:transportHtml,stairs:stairsHtml},expected);
    if(wheelchair268Html!==null)verifyWheelchairReimbursement268(wheelchair268Html,expected);
    if(atLeast(expected,HOME_ADVISOR_ENTRY_RELEASE))
      assertLiveHomeAdvisorEntry(pages.find(page=>page.path==="/")?.html,expected);
    let monthlyEvidence=null;
    if(monthlyDay!==null){
      if(monthlyDay!==pragueDay(clock()))throw Error("SUKL_CALENDAR_CHANGED_DURING_PROBE");
      monthlyEvidence=assertMonthlySuklEvidence(featureHtml,monthlyDay,expected).status;
    }
    return {...publicSummary("ready_for_full_qa",expected,expected),
      pages:proof.pages+(featureHtml!==null?1:0)+(hubHtml!==null?2:0)+(chairHtml!==null?1:0)+(transportHtml!==null?2:0)+(wheelchair268Html!==null?1:0),
      ...(featureHtml!==null?{insurance_first_answer:"verified"}:{}),
      ...(featureHtml!==null&&atLeast(expected,INSURANCE_SEARCH_RELEASE)?
        {insurance_search_hero:"verified"}:{}),
      ...(hubHtml!==null?{mobility_guide_handoffs:"verified"}:{}),
      ...(chairHtml!==null?{chair_mobility_handoff:"verified"}:{}),
      ...(atLeast(expected,STAIRS_ENTRY_RELEASE)?{stairs_contextual_journeys:"verified"}:{}),
      ...(transportHtml!==null?{transport_mobility_journeys:"verified"}:{}),
      ...(wheelchair268Html!==null?{wheelchair_reimbursement_2026:"verified"}:{}),
      ...(atLeast(expected,HOME_ADVISOR_ENTRY_RELEASE)?{home_advisor_entry:"verified"}:{}),
      ...(monthlyEvidence!==null?{sukl_monthly_evidence:monthlyEvidence}:{}),
      affiliate_slots:proof.affiliate_slots,readiness_checks:proof.readiness_checks};
  }catch {
    // Never echo HTML, HTTP query strings, WordPress responses, or user data.
    return publicSummary("blocked_mixed_or_incomplete_live_release",expected);
  }
}

export function decideDispatch(runs,sha){
  if(!SHA.test(sha)||!Array.isArray(runs))throw new Error("Invalid dispatch history");
  const history=runs.filter(run=>run&&run.event==="workflow_dispatch"&&
    run.head_sha===sha&&run.head_branch==="main");
  if(history.some(run=>run.status==="completed"&&run.conclusion==="success"))
    return "already_verified_for_this_commit";
  if(history.some(run=>run.status==="queued"||run.status==="in_progress"||
    run.status==="waiting"||run.status==="requested"||run.status==="pending"))
    return "already_running_for_this_commit";
  if(history.length>=MAX_DISPATCH_ATTEMPTS_PER_SHA)
    return "manual_review_required_retry_cap";
  return "dispatch_once";
}

function githubHeaders(token){
  return {Authorization:"Bearer "+token,Accept:"application/vnd.github+json",
    "X-GitHub-Api-Version":"2022-11-28"};
}
async function githubApi(url,options,fetchImpl){
  const response=await fetchImpl(url,{
    ...options,redirect:"error",signal:AbortSignal.timeout(20000)
  });
  if(!response||response.status<200||response.status>=300)
    throw new Error("GitHub Actions API unavailable; no QA dispatch recorded");
  return response;
}

export async function dispatchWhenReady(publicState,options,fetchImpl=fetch){
  if(publicState?.status!=="ready_for_full_qa")
    return "no_dispatch_unverified_public_release";
  const {repo,ref,sha,token}=options??{};
  if(repo!==REPO||ref!=="refs/heads/main"||typeof token!=="string"||token.length<10||
    !SHA.test(sha))throw new Error("Invalid GitHub Actions dispatch context");
  const api="https://api.github.com/repos/"+REPO;
  const headers=githubHeaders(token);

  // A release probe started on an older main commit must not dispatch a QA
  // workflow against a newer, perhaps not-yet-deployed release.
  const currentRef=await (await githubApi(api+"/git/ref/heads/main",
    {method:"GET",headers},fetchImpl)).json();
  if(currentRef?.object?.sha!==sha)return "source_ref_changed_no_dispatch";

  const url=api+"/actions/workflows/"+WORKFLOW+"/runs?event=workflow_dispatch&branch=main&per_page=100";
  const history=await (await githubApi(url,{method:"GET",headers},fetchImpl)).json();
  if(!Array.isArray(history?.workflow_runs))throw new Error("Invalid workflow history");
  const decision=decideDispatch(history.workflow_runs,sha);
  if(decision!=="dispatch_once")return decision;

  await githubApi(api+"/actions/workflows/"+WORKFLOW+"/dispatches",{
    method:"POST",headers:{...headers,"Content-Type":"application/json"},
    body:JSON.stringify({ref:"main"})
  },fetchImpl);
  return "full_production_qa_requested";
}

export async function main(){
  const snapshot=await observePublicDeploy();
  if(snapshot.status!=="ready_for_full_qa"){
    process.stdout.write("ZP_DEPLOY_MONITOR "+JSON.stringify({
      ...snapshot,wordpress_written:false,full_production_qa_passed:false
    })+"\n");
    if(snapshot.status!=="pending_wp_pull_and_deploy")
      process.exitCode=1;
    return;
  }
  const action=await dispatchWhenReady(snapshot,{
    repo:process.env.GITHUB_REPOSITORY,
    ref:process.env.GITHUB_REF,
    sha:process.env.GITHUB_SHA,
    token:process.env.GITHUB_TOKEN
  });
  process.stdout.write("ZP_DEPLOY_MONITOR "+JSON.stringify({
    ...snapshot,action,wordpress_written:false,full_production_qa_passed:false
  })+"\n");
}

if(process.argv[1]&&import.meta.url===pathToFileURL(resolve(process.argv[1])).href){
  main().catch((error)=>{
    // Only the allowlisted public probe path and fixed reason may appear.
    // Keep unexpected and GitHub API errors generic.
    const detail=error instanceof PublicProbeFailure ? error.message :
      "read-only verification or guarded QA request failed.";
    process.stderr.write("ZP_DEPLOY_MONITOR_FAILED: "+detail+"\n");
    process.exitCode=1;
  });
}
