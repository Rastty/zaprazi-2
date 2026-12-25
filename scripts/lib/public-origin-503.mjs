/**
 * WEDOS-confirmed origin-connectivity incidents: one bounded repeat of an
 * already-authorized exact public GET ONLY after a terminal HTTP 503.
 * No 401/403/429 or transport retry here, no new UA or credentials, no writes.
 */
import {requiredDecisionPaths} from "../audit-public-sitemap.mjs";
const ORIGIN="https://zaprazi.cz";
const WAIT_MS=3000;
const EXTRA_TIMEOUT_MS=15000;
const delay=ms=>new Promise(resolve=>setTimeout(resolve,ms));
const browserPaths=new Set(["/",...requiredDecisionPaths]);
const legacyPaths=new Set([
  "/efektivni-solarni-system-minimalizace-ztrat-prenosu/",
  "/solarni-panely-a-jejich-prinos-pro-ekologickou-dopravu/",
  "/solarni-panely-v-praxi-inspirace-pro-zemedelce/",
  "/retencni-nadrze-na-destovou-vodu-ekonomicke-vyhody-a-uspory-pro-domacnosti/"
]);
const reviewedQueries=new Set([
  "/?p=6801",
  "/wp-json/wp/v2/posts?status=publish&per_page=100&page=1&_fields=id,slug,content",
  "/wp-json/wp/v2/pages?per_page=1",
  "/wp-json/wp/v2/posts/6801?_fields=id,slug,content",
  "/wp-json/wp/v2/posts/8105?_fields=id,content",
  "/wp-json/wp/v2/posts/8106?_fields=id,content"
]);
const syntheticSearchTerms=["presun z postele na vozik","pecovatelska sluzba","osobni asistence","domaci zdravotni pece","hul nebo choditko","senior odmita choditko","senior nechce do sprchy","senior malo pije","babicka sama doma","senior nepije","malo pije","fotovoltaika","malo pije cerpadlo","sprcha","vozík","polohovací postel","toaletní židle","noční cesta na WC","madlo do vany","madlo do sprchy","opora ve sprše","sprchovací židle s madly","sedátko do vany s madly","madlo k WC","nástavec na WC"];
const syntheticSearch=new Set(syntheticSearchTerms.map(term=>{
  const u=new URL(ORIGIN+"/");u.searchParams.set("s",term);return u.href;
}));
function exactOrigin(raw){
  if(typeof raw!=="string")return null;
  try{
    const u=new URL(raw);
    return u.href===raw&&u.origin===ORIGIN&&!u.username&&!u.password&&!u.hash?u:null;
  }catch{return null;}
}
function approvedBrowser(raw){
  const u=exactOrigin(raw);
  return !!u&&(syntheticSearch.has(raw)||(!u.search&&browserPaths.has(u.pathname)));
}
function approvedGet(raw){
  const u=exactOrigin(raw);
  if(!u)return false;
  return approvedBrowser(raw)||reviewedQueries.has(u.pathname+u.search)||
    (!u.search&&(legacyPaths.has(u.pathname)||u.pathname==="/wp-json/zaprazi/v1/affiliate-readiness"||
      u.pathname==="/robots.txt"||u.pathname==="/sitemap_index.xml"||
      /^\/[a-z0-9_-]+-sitemap\d*\.xml$/i.test(u.pathname)));
}
function exactFetchResponse(response,url){
  return response?.url===url&&response.redirected===false;
}
function readOnlyInit(init){
  if(!init||init.method!=="GET"||!["manual","error"].includes(init.redirect)||
    init.body!=null||(init.credentials&&init.credentials!=="omit"))return false;
  if(Object.keys(init).some(key=>!["method","redirect","headers","signal","cache","credentials"].includes(key)))return false;
  const headers=new Headers(init.headers);
  for(const [name] of headers)if(!["accept","cache-control","user-agent"].includes(name))return false;
  return true;
}
export async function recoverPublicGet503(response,url,init,fetcher,{wait=delay,log=console.log}={}){
  if(response?.status!==503||!approvedGet(url)||!exactFetchResponse(response,url)||
     !readOnlyInit(init)||typeof fetcher!=="function"||init.signal?.aborted)return response;
  log("ZP_PUBLIC_GET_503_RETRY_ONCE");
  await wait(WAIT_MS);
  if(init.signal?.aborted)return response;
  const extra=AbortSignal.timeout(EXTRA_TIMEOUT_MS);
  const signal=init.signal?AbortSignal.any([init.signal,extra]):extra;
  try{
    const next=await fetcher(url,{...init,credentials:"omit",signal});
    if(!exactFetchResponse(next,url)){log("ZP_PUBLIC_GET_503_RETRY_UNEXPECTED_RESPONSE");return response;}
    return next;
  }catch{log("ZP_PUBLIC_GET_503_RETRY_TRANSPORT_FAILURE");return response;}
}
const seenGuards=new WeakSet();
const activeRetries=new WeakMap();
/**
 * Call at the start of the existing intercepted request callback.
 * Outside the single recovering navigation, no behavior changes.
 */
export function allowGuarded503Request(page,request){
  seenGuards.add(page);
  const state=activeRetries.get(page);
  if(!state)return true;
  const reject=()=>{state.blocked=true;return false;};
  try{
    const u=new URL(request.url());
    if(request.method()!=="GET"||u.origin!==ORIGIN||u.username||u.password)return reject();
    if(request.isNavigationRequest())
      return request.frame()===page.mainFrame()&&request.url()===state.url?true:reject();
    // Keep existing subresource guard authoritative; additionally refuse
    // sensitive or merchant endpoints during recovery, never widen access.
    return !/^\/(?:wp-admin|wp-login|wp-json|go|out|click|redirect|affiliate)(?:[./-]|$)/i.test(u.pathname)?true:reject();
  }catch{return reject();}
}
function exactBrowserResponse(page,response,url){
  try{
    const request=response.request();
    return response.url()===url&&page.url()===url&&request.method()==="GET"&&
      request.redirectChain().length===0;
  }catch{return false;}
}
export async function recoverGuardedBrowser503(page,url,options,response,navigate,
  {wait=delay,log=console.log}={}){
  if(response?.status()!==503||!seenGuards.has(page)||!approvedBrowser(url)||
     !exactBrowserResponse(page,response,url)||activeRetries.has(page))return response;
  log("ZP_PUBLIC_BROWSER_503_RETRY_ONCE");
  await wait(WAIT_MS);
  const state={url,blocked:false};
  activeRetries.set(page,state);
  try{
    const next=await navigate({...options,timeout:Math.min(EXTRA_TIMEOUT_MS,options.timeout||EXTRA_TIMEOUT_MS)});
    if(state.blocked){log("ZP_PUBLIC_BROWSER_503_RETRY_BLOCKED_REQUEST");return response;}
    if(!exactBrowserResponse(page,next,url)){log("ZP_PUBLIC_BROWSER_503_RETRY_UNEXPECTED_RESPONSE");return response;}
    return next;
  }catch{log("ZP_PUBLIC_BROWSER_503_RETRY_TRANSPORT_FAILURE");return response;}
  finally{activeRetries.delete(page);}
}
export async function guardedBrowserGoto503(page,url,options,navigate){
  const response=await navigate(options);
  return recoverGuardedBrowser503(page,url,options,response,navigate);
}
