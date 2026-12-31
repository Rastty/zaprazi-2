/**
 * Side-effect import for read-only production checks on zaprazi.cz.
 * The hosting answers 401 to requests without a real client name, so every
 * check states who it is. Only adds a missing User-Agent on zaprazi.cz; it never
 * replaces one, never touches other hosts, and adds no request or retry.
 */
export const CHECK_USER_AGENT="ZaPrazi-readonly-check/1.0";
const ORIGIN="https://zaprazi.cz";

export function identify(fetcher){
  return (input,init={})=>{
    let url;
    try{url=new URL(input instanceof Request?input.url:input)}catch{return fetcher(input,init)}
    if(url.origin!==ORIGIN)return fetcher(input,init);
    const headers=new Headers(init?.headers??(input instanceof Request?input.headers:undefined));
    if(!headers.has("user-agent"))headers.set("user-agent",CHECK_USER_AGENT);
    return fetcher(input,{...init,headers});
  };
}

globalThis.fetch=identify(globalThis.fetch);
