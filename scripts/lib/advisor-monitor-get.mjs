import {recoverPublicGet503} from "./public-origin-503.mjs";
/**
 * WEDOS-approved identity for existing Production Advisor public Node GETs only.
 * Never use for WP writes, authentication, browser navigation or merchant links.
 * Do not pass an unreviewed route merely because the hostname matches.
 */
const ORIGIN="https://zaprazi.cz";
const UA="zaprazimonitor/1.0";
const fixedRoutes=new Set([
  "/wp-json/zaprazi/v1/affiliate-readiness",
  "/robots.txt","/sitemap_index.xml","/wp-sitemap.xml","/page-sitemap.xml",
  "/?p=6801","/efektivni-solarni-system-minimalizace-ztrat-prenosu/",
  "/solarni-panely-a-jejich-prinos-pro-ekologickou-dopravu/",
  "/solarni-panely-v-praxi-inspirace-pro-zemedelce/",
  "/retencni-nadrze-na-destovou-vodu-ekonomicke-vyhody-a-uspory-pro-domacnosti/",
  "/wp-json/wp/v2/posts?status=publish&per_page=100&page=1&_fields=id,slug,content",
  "/wp-json/wp/v2/pages?per_page=1",
  "/wp-json/wp/v2/posts/6801?_fields=id,slug,content",
  "/wp-json/wp/v2/posts/8105?_fields=id,content",
  "/wp-json/wp/v2/posts/8106?_fields=id,content",
  "/choditka-pro-seniory/","/choditko-na-pojistovnu/","/pujceni-choditka/",
  "/co-zmerit-pred-vyberem-choditka/","/vstavani-z-kresla-pro-seniora/",
  "/prevoz-seniora-k-lekari/","/schody-pro-seniora-doma/"
]);
const reviewedRedirects=new Map([
  ["/?p=6801","/efektivni-solarni-system-minimalizace-ztrat-prenosu/"],
  ["/wp-sitemap.xml","/sitemap_index.xml"]
]);
function route(input, extraPaths, xmlLeaf){
  let u;
  try { u=new URL(input); } catch { throw Error("MONITOR_INVALID_URL"); }
  if(typeof input!=="string"||u.origin!==ORIGIN||u.username||u.password||u.hash||
     u.href!==input||!input.startsWith(ORIGIN+"/"))
    throw Error("MONITOR_UNAUTHORIZED_URL");
  const path=u.pathname+u.search;
  const extra=!u.search&&extraPaths.includes(u.pathname)&&/^\/[a-z0-9]+(?:-[a-z0-9]+)*\/$/.test(u.pathname)&&
    !/^\/(?:wp-admin|wp-login|wp-json|wp-content|go|out|click|redirect|affiliate)(?:[-/]|$)/.test(u.pathname);
  const sitemap=!u.search&&( /^\/page-sitemap\d*\.xml$/.test(u.pathname)||
    (xmlLeaf&&/^\/[a-z0-9_-]+-sitemap\d*\.xml$/i.test(u.pathname)));
  if(!fixedRoutes.has(path)&&!extra&&!sitemap)throw Error("MONITOR_UNAUTHORIZED_PATH");
  return {u,path};
}
export function createAdvisorMonitorGet({fetcher=globalThis.fetch,extraPaths=[],xmlLeaf=false,wait}={}){
  return async function advisorMonitorGet(input,options={}){
    const target=route(input,extraPaths,xmlLeaf);
    if((options.method&&options.method!=="GET")||options.body!=null||
       (options.credentials&&options.credentials!=="omit"))
      throw Error("MONITOR_READONLY_REQUIRED");
    if(Object.keys(options).some(k=>!["method","redirect","headers","signal","cache","credentials"].includes(k)))
      throw Error("MONITOR_UNEXPECTED_OPTION");
    const headers=new Headers(options.headers);
    for(const [name] of headers)if(!["accept","cache-control"].includes(name))
      throw Error("MONITOR_UNEXPECTED_HEADER");
    headers.set("User-Agent",UA);
    const requested=options.redirect??"follow";
    if(!["error","manual","follow"].includes(requested))throw Error("MONITOR_INVALID_REDIRECT_MODE");
    const init={...options,method:"GET",credentials:"omit",headers,
      signal:options.signal??AbortSignal.timeout(25000),redirect:requested==="error"?"error":"manual"};
    let used503=false;
    const request=async url=>{
      const first=await fetcher(url,init);
      if(first.status!==503||used503)return first;
      used503=true;
      return recoverPublicGet503(first,url,init,fetcher,wait?{wait}:{});
    };
    const first=await request(target.u.href);
    if(first.url&&first.url!==target.u.href)throw Error("MONITOR_UNEXPECTED_RESPONSE_URL");
    if(requested!=="follow"||![301,302,303,307,308].includes(first.status))return first;
    // Preserve the two source-reviewed canonical redirect cases, one hop.
    // Unknown destination, another redirect, and cross-host redirect fail closed.
    const expected=reviewedRedirects.get(target.path);
    let next;
    try{next=new URL(first.headers.get("location")??"",target.u.href).href;}
    catch{throw Error("MONITOR_UNAPPROVED_REDIRECT")}
    if(!expected||next!==ORIGIN+expected)throw Error("MONITOR_UNAPPROVED_REDIRECT");
    const second=await request(route(next,extraPaths,xmlLeaf).u.href);
    if((second.url&&second.url!==next)||[301,302,303,307,308].includes(second.status))
      throw Error("MONITOR_UNAPPROVED_REDIRECT");
    return second;
  }
}
export const advisorMonitorGet=createAdvisorMonitorGet();
