import {recoverPublicGet503} from "./lib/public-origin-503.mjs";
/**
 * Read-only preflight: catch mixed WordPress theme releases before expensive
 * production Advisor browser QA. No forms, health answers, merchant redirects,
 * analytics, writes or URLs with query parameters are used.
 */
import {fileURLToPath} from "node:url";
import {resolve} from "node:path";
import {EXPECTED_LIVE_RELEASE} from "./lib/live-release.mjs";
import {fetchPublicWithNetworkRetry} from "./lib/public-readonly-retry.mjs";

export const RELEASE_CHECK_PATHS=Object.freeze([
  "/", "/koupelna-a-wc/", "/navrat-z-nemocnice/",
  "/sprchovaci-zidle-pro-seniory/"
]);
const ORIGIN="https://zaprazi.cz";
const RELEASE_PATTERN=/^\d+\.\d+\.\d+$/;
// Only locally constructed categories may reach the CLI. Never log response
// values, URLs, exception messages or other server-controlled data.
const READINESS_PATH="/wp-json/zaprazi/v1/affiliate-readiness";
class CoherenceFailure extends Error {}
const fail=(message)=>{throw new CoherenceFailure(message);};
function contextualize(phase,path,error){
  const reason=error instanceof CoherenceFailure?error.message:"Unexpected check failure";
  return new CoherenceFailure("phase="+phase+" path="+path+" reason="+reason);
}
function checked(phase,path,check){
  try{return check();}catch(error){throw contextualize(phase,path,error);}
}

function getMeta(html,name){
  if(typeof html!=="string")fail("Invalid page response");
  const matches=[];
  for(const tag of html.match(/<meta\b[^>]*>/gi)||[]){
    const attributes={};
    for(const match of tag.matchAll(/([a-z][\w-]*)\s*=\s*(?:"([^"]*)"|'([^']*)')/gi))
      attributes[match[1].toLowerCase()]=match[2]??match[3];
    if(attributes.name===name)matches.push(attributes.content);
  }
  if(matches.length!==1||typeof matches[0]!=="string")
    fail("Missing or duplicate theme metadata");
  return matches[0];
}

export function readReleaseMarkers(html){
  const release=getMeta(html,"zaprazi-release");
  const integrity=getMeta(html,"zaprazi-integrity");
  if(!RELEASE_PATTERN.test(release))fail("Malformed theme release metadata");
  if(integrity!=="ok")fail("Page integrity is not OK");
  return {release,integrity};
}

// The REST producer totals every declared group's keys. A headline count
// alone is insufficient proof when groups are absent or internally inconsistent.
export function hasConsistentAffiliateGroups(data){
  if(!data||!Number.isSafeInteger(data.slot_total)||data.slot_total<=0||
      data.configured_total!==data.slot_total||
      !data.groups||typeof data.groups!=="object"||Array.isArray(data.groups))
    return false;
  const groups=Object.values(data.groups);
  if(!groups.length)return false;
  let total=0;
  for(const group of groups){
    if(!group||typeof group!=="object"||Array.isArray(group)||
        !Number.isSafeInteger(group.total)||group.total<=0||
        group.configured!==group.total||
        !Array.isArray(group.missing)||group.missing.length)
      return false;
    total+=group.total;
    if(!Number.isSafeInteger(total)||total>data.slot_total)return false;
  }
  return total===data.slot_total;
}

function verifyReadiness(data,expected){
  if(!data||typeof data!=="object"||Array.isArray(data))
    fail("Invalid readiness response");
  if(data.release!==expected)fail("Readiness release does not match expected live release");
  if(data.integrity!=="ok")fail("Readiness integrity is not OK");
  if(!Number.isSafeInteger(data.slot_total)||data.slot_total<25||
      data.configured_total!==data.slot_total)
    fail("Affiliate readiness slots are incomplete");
  if(!hasConsistentAffiliateGroups(data))
    fail("Affiliate readiness group totals are incomplete or inconsistent");
}

export function verifyReleaseCoherence({before,after,pages,expected}){
  if(typeof expected!=="string"||!RELEASE_PATTERN.test(expected))
    fail("Invalid expected release");
  checked("before",READINESS_PATH,()=>verifyReadiness(before,expected));
  if(!Array.isArray(pages)||pages.length!==RELEASE_CHECK_PATHS.length)
    fail("Incomplete release page sample");
  const seen=new Set();
  for(const entry of pages){
    if(!entry||!RELEASE_CHECK_PATHS.includes(entry.path)||seen.has(entry.path))
      fail("Invalid or duplicate release sample path");
    seen.add(entry.path);
    checked("page",entry.path,()=>{
      const markers=readReleaseMarkers(entry.html);
      if(markers.release!==expected)
        fail("Mixed release: public page differs from readiness/source");
    });
  }
  checked("after",READINESS_PATH,()=>verifyReadiness(after,expected));
  return {release:expected,integrity:"ok",pages:seen.size,
    affiliate_slots:after.configured_total,readiness_checks:2};
}

async function get(path,phase,accept){
  if(path!==READINESS_PATH&&!RELEASE_CHECK_PATHS.includes(path))
    throw new Error("Unexpected public monitor path");
  const url=ORIGIN+path;
  let response;
  try{
    const publicFetcher=async (target,init)=>{
      const first=await fetch(target,init);
      return recoverPublicGet503(first,target,init,fetch);
    };
    response=await fetchPublicWithNetworkRetry(publicFetcher,url,{
      method:"GET",redirect:"error",cache:"no-store",
      headers:{Accept:accept,"Cache-Control":"no-cache","User-Agent":"zaprazimonitor/1.0"}
    });
  }catch{
    throw contextualize(phase,path,new CoherenceFailure("Transport or refused redirect"));
  }
  if(response?.status!==200){
    const status=response?.status;
    const valid=Number.isInteger(status)&&status>=100&&status<=599;
    throw contextualize(phase,path,new CoherenceFailure(
      "Production preflight HTTP status is not 200"+(valid?": HTTP "+status:"")));
  }
  if(response.url&&response.url!==url)
    throw contextualize(phase,path,new CoherenceFailure("Unexpected response URL"));
  try{
    return accept==="application/json"?await response.json():await response.text();
  }catch{
    throw contextualize(phase,path,new CoherenceFailure(
      accept==="application/json"?"Invalid readiness JSON":"Unreadable page response"));
  }
}

export async function auditLiveReleaseCoherence(){
  const before=await get(READINESS_PATH,"before","application/json");
  const pages=[];
  for(const path of RELEASE_CHECK_PATHS){
    const html=await get(path,"page","text/html");
    pages.push({path,html});
  }
  const after=await get(READINESS_PATH,"after","application/json");
  return verifyReleaseCoherence({before,after,pages,expected:EXPECTED_LIVE_RELEASE});
}

if(process.argv[1]&&fileURLToPath(import.meta.url)===resolve(process.argv[1])){
  try{
    const result=await auditLiveReleaseCoherence();
    process.stdout.write("LIVE_RELEASE_COHERENCE "+JSON.stringify(result)+"\n");
  }catch(error){
    // Only fixed internal diagnostics are allowed; all unknown errors stay generic.
    const detail=error instanceof CoherenceFailure?error.message:"Unexpected check failure";
    process.stderr.write("LIVE_RELEASE_COHERENCE_FAILED: "+detail+"; STOP deploy acceptance.\n");
    process.exitCode=1;
  }
}
