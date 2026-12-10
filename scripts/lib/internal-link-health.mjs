/**
 * Read-only, exact-host internal HTML link checker for curated core pages.
 * Never follow redirects, merchant click routes or authenticated endpoints.
 * HTTP read requests are GET with redirect:'manual'; no writes are performed.
 */

// Percent-encoded path segments are intentionally excluded from public GET audits:
// a server may decode /%67o/ or /go%2Fmerchant/ into a click/affiliate route.
// Only plain ASCII public page slugs are eligible for network probing.
const blockedPath = /^\/(?:wp-|wp\/|go(?:\/|-|$)|out(?:\/|-|$)|click(?:\/|-|$)|affiliate(?:\/|-|$)|redirect(?:\/|-|$)|visit(?:\/|-|$)|track(?:\/|-|$))/i;

// Public CI reports must never echo raw link parameters or Location headers.
// They can contain tracking tokens or user-provided sensitive answers.
function classifyRedirect(location, origin) {
  if (!location) return "missing";
  try {
    const target = new URL(location, origin);
    // Even a first-party redirect can escape to a click route, an HTTP
    // downgrade or a URL carrying user data. Never follow or certify it.
    return target.origin === origin && !target.username && !target.password &&
      !target.search && !target.hash && !blockedPath.test(target.pathname) &&
      /^\/(?:[a-z0-9_-]+\/)*$/i.test(target.pathname)
      ? "same_origin" : "off_origin_or_unsafe";
  } catch {
    return "invalid";
  }
}

/** Only the exact expected first-party document may navigate the top frame.
 * Browser page.goto follows redirects by default, unlike our fetch probes.
 * Use this predicate with Puppeteer request interception before navigation. */
export function isSafeMainFrameNavigation(url, expectedPath, origin="https://zaprazi.cz") {
  if (origin!=="https://zaprazi.cz" ||
      !/^\/(?:[a-z0-9_-]+\/)*$/i.test(expectedPath) ||
      blockedPath.test(expectedPath)) return false;
  try {
    const target=new URL(url);
    return target.href===origin+expectedPath && !target.username && !target.password &&
      !target.search && !target.hash;
  } catch {return false;}
}

function assertCanonicalSourcePage(path) {
  // Source labels enter public CI reports; never allow private URL parameters,
  // fragments or commerce routes to masquerade as editorial page paths.
  if (typeof path !== "string" || !/^\/(?:[a-z0-9_-]+\/)*$/i.test(path) ||
      blockedPath.test(path)) throw new Error("Unsafe source page path");
}

export function prepareInternalLinks(sourcePages, origin="https://zaprazi.cz") {
  if (origin !== "https://zaprazi.cz") throw new Error("Only exact production origin is allowed");
  const targets=new Map(), excluded=[], insecureInternalSources=new Set(), noncanonicalInternalSources=new Set(), unsafeFirstPartySources=new Set(), slashlessInternalSources=new Set();
  let insecureInternalCount=0, noncanonicalInternalCount=0, unsafeFirstPartyCount=0, slashlessInternalCount=0;
  for (const page of sourcePages) {
    assertCanonicalSourcePage(page.path);
    for (const href of page.links || []) {
      let u;
      try {u=new URL(href,origin+page.path);} catch {
        excluded.push({source:page.path,why:"invalid_url"});continue;
      }
      if (!["zaprazi.cz","www.zaprazi.cz"].includes(u.hostname) ||
          u.protocol==="mailto:" || u.protocol==="tel:") continue;
      if (u.protocol!=="https:" && u.protocol!=="http:") {
        excluded.push({source:page.path,why:"unsafe_protocol"});continue;
      }
      if (u.protocol==="http:") {
        // A working HTTPS target does not make an insecure authored href safe.
        // Keep auditing the canonical target, but fail the public link gate.
        insecureInternalCount++;
        insecureInternalSources.add(page.path);
        excluded.push({source:page.path,why:"http_internal"});
      }
      // A www first-party URL is not the canonical host. Do not fetch the
      // alias or assume a redirect works: flag the authored href for repair.
      if (u.hostname==="www.zaprazi.cz") {
        noncanonicalInternalCount++;
        noncanonicalInternalSources.add(page.path);
        excluded.push({source:page.path,why:"noncanonical_www_host"});
        continue;
      }
      const path=u.pathname;
      // First-party document links carrying a query, credentials or a custom
      // port are not canonical navigation. In particular a query may expose
      // private Advisor answers through URLs, logs or analytics. Never print
      // the raw href or its parameters in public CI reports. Commerce/click
      // routes remain excluded from this document-link gate.
      // WordPress page links without a trailing slash can redirect to the
      // canonical URL. A query or credential must be flagged before any
      // redirect: /guide?answer=... is no safer than /guide/?answer=....
      const pageLikePath=/^\/(?:[a-z0-9_-]+\/)*(?:[a-z0-9_-]+)?$/i.test(path);
      if ((u.search || u.username || u.password || u.port) &&
          !blockedPath.test(path) && pageLikePath) {
        unsafeFirstPartyCount++;
        unsafeFirstPartySources.add(page.path);
        excluded.push({source:page.path,why:"unsafe_first_party_page_url"});
        continue;
      }
      // Clean slashless WordPress document links normally redirect to their
      // canonical /slug/ form. Report the authored noncanonical link instead
      // of silently excluding it or probing the redirect. Never classify
      // commerce, WordPress API or other non-page routes as documents.
      if (!blockedPath.test(path) && pageLikePath && path!=="/" && !path.endsWith("/")) {
        slashlessInternalCount++;
        slashlessInternalSources.add(page.path);
        excluded.push({source:page.path,why:"noncanonical_slashless_page"});
        continue;
      }
      // Only benign page-like paths. Do not request search, REST, routes
      // for click tracking or files that might trigger downloads.
      if (u.search || u.username || u.password || u.port || blockedPath.test(path) ||
          !/^\/(?:[a-z0-9_-]+\/)*$/i.test(path)) {
        excluded.push({source:page.path,why:"not_safe_public_page"});
        continue;
      }
      if (!targets.has(path))targets.set(path,new Set());
      targets.get(path).add(page.path);
    }
  }
  return {targets:[...targets].map(([path,sources])=>({path,sources:[...sources].sort()})),
    excluded:excluded.slice(0,60),
    insecure_internal_links:{count:insecureInternalCount,sources:[...insecureInternalSources].sort()},
    noncanonical_internal_links:{count:noncanonicalInternalCount,sources:[...noncanonicalInternalSources].sort()},
    unsafe_first_party_links:{count:unsafeFirstPartyCount,sources:[...unsafeFirstPartySources].sort()},
    noncanonical_slashless_links:{count:slashlessInternalCount,sources:[...slashlessInternalSources].sort()}};
}

function assertSafeAuditSources(targets) {
  // These labels are copied into public CI artifacts. Defend against callers
  // bypassing prepareInternalLinks with sensitive or noncanonical source URLs.
  for (const target of targets) {
    if (!Array.isArray(target.sources) || target.sources.length === 0 ||
        target.sources.some(source => {
          try { assertCanonicalSourcePage(source); return false; }
          catch { return true; }
        })) throw new Error("Unsafe audit source labels");
  }
}

export async function auditInternalTargets(targets,fetcher=fetch,origin="https://zaprazi.cz") {
  if (origin!=="https://zaprazi.cz") throw new Error("Only exact production origin is allowed");
  if (targets.length>120)throw new Error("Refusing unbounded crawl");
  assertSafeAuditSources(targets);
  const checked=[];
  // Small batches avoid hammering a production WP instance.
  for(let offset=0;offset<targets.length;offset+=4){
    const batch=targets.slice(offset,offset+4);
    const rows=await Promise.all(batch.map(async item=>{
      if(!/^\/(?:[a-z0-9_-]+\/)*$/i.test(item.path) || blockedPath.test(item.path))
        throw new Error("Unsafe path selected for GET");
      try{
        const response=await fetcher(origin+item.path,{
          method:"GET",redirect:"manual",signal:AbortSignal.timeout(16000),
          headers:{Accept:"text/html"}
        });
        const status=response.status;
        const location=response.headers?.get("location") || "";
        // Response headers are untrusted; never echo arbitrary header values to public CI logs.
        const contentType=(response.headers?.get("content-type") || "").split(";")[0].trim().toLowerCase();
        const type=contentType==="text/html"||contentType==="application/xhtml+xml"
          ? contentType : contentType ? "other" : "missing";
        if(response.body?.cancel)await response.body.cancel();
        const redirect=classifyRedirect(location,origin);
        return {path:item.path,sources:item.sources,status,redirect,type,
          // Unsafe redirect targets are broken internal navigation, even if
          // the server responds with a technically valid 301/302 status.
          outcome:status===200
            ? (type==="text/html"||type==="application/xhtml+xml"?"ok":"non_html_200")
            : status>=300&&status<400
              ? (redirect==="same_origin"?"redirect":"unsafe_redirect") : "bad_status"};
      }catch(error){
        return {path:item.path,sources:item.sources,status:null,outcome:"network_error",
          // Fetch errors may embed request URLs, headers or tokens. Keep only a safe class.
          reason:error?.name==="TimeoutError"||error?.name==="AbortError"
            ? "timeout_or_aborted" : "request_failed"};
      }
    }));
    checked.push(...rows);
  }
  return {
    checked:checked.length,ok:checked.filter(x=>x.outcome==="ok").length,
    // Any redirect from an authored canonical internal page is an SEO/UX defect:
    // even a same-origin 301 can point to an unrelated page or mask a removed guide.
    // Do not follow Location; report only the safe outcome classification.
    broken:checked.filter(x=>["bad_status","network_error","non_html_200","unsafe_redirect","redirect"].includes(x.outcome)),
    redirects:checked.filter(x=>x.outcome==="redirect"||x.outcome==="unsafe_redirect"), checked_paths:checked,
    limitations:"Only hrefs in main on homepage and the required decision pages; read-only GET, redirects not followed. Not a scan of all legacy posts or external backlinks."
  };
}


/**
 * Validate live first-party fragment navigation, not just the destination HTTP
 * status. A 200 page with a missing #section is a dead end for visitors.
 * Only curated public page links are inspected; no commerce routes, queries,
 * cross-origin URLs or user-provided answer payloads are requested or logged.
 */
// Fragment checks compare in-memory IDs; the number of network page paths is
// separately bounded. A growing catalogue exceeded the original 240 unique
// anchor limit, hiding all link-health results despite safe source pages.
// Keep a finite ceiling and fail closed on unexpected page proliferation.
const MAX_FRAGMENT_TARGETS = 1024;
const MAX_FRAGMENT_PATHS = 120;

export function prepareInternalFragments(sourcePages,origin="https://zaprazi.cz") {
  if (origin!=="https://zaprazi.cz") throw new Error("Only exact production origin is allowed");
  const targets=new Map();
  for(const page of sourcePages){
    assertCanonicalSourcePage(page.path);
    for(const href of page.links||[]){
      let url;
      try {url=new URL(href,origin+page.path);} catch {continue;}
      if(url.origin!==origin || !url.hash || url.search || url.username || url.password ||
          url.port || blockedPath.test(url.pathname) ||
          !/^\/(?:[a-z0-9_-]+\/)*$/i.test(url.pathname))continue;
      let fragment;
      try {fragment=decodeURIComponent(url.hash.slice(1));} catch {continue;}
      if(!fragment || fragment.length>120 || /[\x00-\x1f\x7f]/.test(fragment))continue;
      const key=JSON.stringify([url.pathname,fragment]);
      if(!targets.has(key))targets.set(key,{path:url.pathname,fragment,sources:new Set()});
      targets.get(key).sources.add(page.path);
    }
  }
  if(targets.size>MAX_FRAGMENT_TARGETS || new Set([...targets.values()].map(t=>t.path)).size>MAX_FRAGMENT_PATHS)
    throw new Error("Refusing unbounded fragment scan");
  return [...targets.values()].map(t=>({
    path:t.path,fragment:t.fragment,sources:[...t.sources].sort()
  }));
}

export function auditInternalFragments(targets,idsByPath) {
  if(targets.length>MAX_FRAGMENT_TARGETS || new Set(targets.map(t=>t.path)).size>MAX_FRAGMENT_PATHS)
    throw new Error("Refusing unbounded fragment scan");
  assertSafeAuditSources(targets);
  const broken=[],unchecked=[];
  for(const target of targets){
    const ids=idsByPath.get(target.path);
    if(!ids){unchecked.push({path:target.path,fragment:target.fragment,
      sources:target.sources,reason:"target_not_scanned"});continue;}
    if(!ids.has(target.fragment))broken.push({path:target.path,
      fragment:target.fragment,sources:target.sources,reason:"missing_dom_id"});
  }
  return {total:targets.length,checked:targets.length-unchecked.length,
    broken,unchecked,limitations:"Live DOM fragment IDs only on curated public pages; not a crawl of legacy posts or proof of Google indexing."};
}

/**
 * Public Actions logs must never include fragment IDs from hrefs. A broken
 * anchor can contain an answer, identifier or token even without a query
 * string. Preserve counts and curated source pages for triage; inspect the
 * actual href only in a controlled local run.
 */
export function publicFragmentReport(report) {
  const issues=[...report.broken,...report.unchecked];
  return {
    total:report.total,
    checked:report.checked,
    broken_count:report.broken.length,
    unchecked_count:report.unchecked.length,
    affected_source_pages:[...new Set(issues.flatMap(x=>x.sources))].sort(),
    limitations:report.limitations
  };
}
