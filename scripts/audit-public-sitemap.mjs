/**
 * Read-only WordPress/Yoast public sitemap audit.
 *
 * Usage: node scripts/audit-public-sitemap.mjs
 *
 * This reports XML inclusion, not Google indexation, visits or ranking.
 * Fetches only the exact Zápraží host; no WordPress credentials or mutations.
 */
import "./lib/identify-public-checks.mjs";
import { fileURLToPath } from "node:url";
import { resolve } from "node:path";
import {fetchPublicWithNetworkRetry} from "./lib/public-readonly-retry.mjs";

export const requiredDecisionPaths = Object.freeze([
  "/choditka-pro-seniory/", "/koupelna-a-wc/",
  "/navrat-z-nemocnice/", "/bezpecny-byt-pro-seniora/",
  "/co-zmerit-v-koupelne-pred-vyberem-pomucky/",
  "/nocni-cesta-z-postele-na-wc/", "/otazky-pred-propustenim-z-nemocnice/",
  "/pujceni-choditka/", "/choditko-na-pojistovnu/",
  "/polohovaci-postel/", "/polohovaci-postel-na-pojistovnu/",
  "/invalidni-vozik/", "/invalidni-vozik-na-pojistovnu/",
  "/projede-invalidni-vozik-dvermi/",
  "/sobestacnost/", "/obuv-pro-seniory/",
  "/jak-zmerit-chodidlo-pro-vyber-obuvi/",
  "/co-zmerit-pred-vyberem-choditka/",
  "/kompenzacni-pomucky-pro-seniory/",
  "/pomucky-do-koupelny-na-pojistovnu/",
  "/nastavec-na-wc-pro-seniory/", "/sprchovaci-zidle-pro-seniory/",
  "/toaletni-zidle-pro-seniory/", "/madlo-k-wc-pro-seniory/",
  "/toaletni-zidle-vedle-postele/", "/madlo-na-sadrokarton-u-wc/",
  "/sedatko-do-vany-pro-seniory/", "/choditko-do-bytu-pro-seniory/",
  "/sprchova-zidle-maly-kout-80x80/",
  "/rollator-pro-seniory/", "/jak-vznika-doporuceni/",
  "/schody-pro-seniora-doma/", "/vstavani-z-kresla-pro-seniora/",
  "/senior-nemuze-vstat-z-postele/",
  "/senior-spadl-doma/",
  "/prevoz-seniora-k-lekari/",
  "/senior-nestihne-dojit-na-wc/",
  "/prispevek-na-peci-pro-seniora/",
  "/invalidni-vozik-do-auta/",
  "/najezdova-rampa-na-jeden-schod/", "/prahy-pro-choditko-a-vozik/",
  "/prisavne-madlo-do-koupelny-bez-vrtani/",
  "/antidekubitni-matrace-na-polohovaci-postel/",
  "/myti-vlasu-na-luzku/",
  "/oblekani-ponozek-a-kalhot-bez-ohybani/",
  "/hygiena-leziciho-seniora-doma/",
  "/nastupovani-seniora-do-auta/",
  "/senior-doma-sam-sos-pomoc/",
  "/senior-odmita-choditko/",
  "/senior-odmita-koupani/",
  "/senior-malo-pije/",
  "/jak-vybrat-pecovatelskou-sluzbu/"
]);

// Add an editorial route to requiredDecisionPaths only after its publication
// has been verified in the public XML sitemap. A staged/not-yet-live URL must
// not be treated as a production failure in a predeploy pull request.
// The 2026-11-03 public audit of deployed 0.8.191 reported 54 canonical
// unique URLs; the four previously untracked problem pages are now REQUIRED.
// Future, not-yet-deployed pages belong in stagedDecisionPaths.
export const stagedDecisionPaths = Object.freeze([]);

// Only curated, non-identifying decision paths may be displayed verbatim in
// public CI. XML sitemap loc pathnames are untrusted just like query values:
// a malformed URL can contain user data even when the host is valid.
const publicPathLabel = path =>
  requiredDecisionPaths.includes(path) || stagedDecisionPaths.includes(path)
    ? path : "unlisted_path";

const decode = text => text.replace(/&(?:amp|quot|apos|lt|gt|#x[0-9a-f]+|#\d+);/gi, entity => {
  const table = { "&amp;": "&", "&quot;": '"', "&apos;": "'", "&lt;": "<", "&gt;": ">" };
  const lower = entity.toLowerCase();
  if (table[lower]) return table[lower];
  if (lower.startsWith("&#")) {
    const hex = lower.startsWith("&#x");
    const code = Number.parseInt(entity.slice(hex ? 3 : 2, -1), hex ? 16 : 10);
    return code > 0 && code <= 0x10ffff ? String.fromCodePoint(code) : entity;
  }
  return entity;
});

export function extractLocs(xml) {
  // XML comments and CDATA are not sitemap entries. Counting <loc> tags in
  // either could falsely certify an important page as discoverable in Yoast's
  // public sitemap. Fail closed on unterminated sections, without echoing XML.
  const visible = String(xml).replace(/<!--[\s\S]*?-->|<!\[CDATA\[[\s\S]*?\]\]>/g, "");
  if (/<!--|<!\[CDATA\[/.test(visible)) {
    throw new Error("Malformed sitemap XML comment or CDATA");
  }
  return [...visible.matchAll(/<loc(?:\s[^>]*)?>\s*([^<]*?)\s*<\/loc\s*>/gi)]
    .map(match => decode(match[1].trim()));
}

const sitePath = url => {
  // XML loc values are untrusted. Invalid/off-site URLs may carry tokens or
  // health-related parameters; never echo them into public GitHub Actions logs.
  let parsed;
  try { parsed = new URL(url); }
  catch { throw new Error("Invalid sitemap loc URL"); }
  if (!["http:", "https:"].includes(parsed.protocol) || parsed.hostname.toLowerCase() !== "zaprazi.cz" ||
      parsed.username || parsed.password || parsed.port) {
    throw new Error("Unexpected external or unsafe URL in sitemap");
  }
  return parsed.pathname;
};

/**
 * Detect the high-impact WordPress robots.txt misconfiguration
 * "User-agent: * / Disallow: /". Scope directives to their user-agent
 * group; a block for an unrelated crawler is not a site-wide block.
 * The exact "Allow: /" tie is allowed under longest-match robots rules.
 * Do not emit untrusted robots lines into public CI artifacts.
 */
function parseRobotsGroups(robots) {
  const groups = [];
  let agents = [], rules = [];
  const flush = () => {
    if (agents.length) groups.push({agents, rules});
    agents = [];
    rules = [];
  };
  for (const raw of String(robots).split(/\r?\n/)) {
    const line = raw.replace(/#.*$/, "").trim();
    if (!line) {
      if (rules.length) flush();
      continue;
    }
    const match = /^([a-z-]+)\s*:\s*(.*?)\s*$/i.exec(line);
    if (!match) continue;
    const key = match[1].toLowerCase();
    const value = match[2].trim().toLowerCase();
    if (key === "user-agent") {
      if (rules.length) flush();
      agents.push(value);
    } else if (agents.length && (key === "allow" || key === "disallow")) {
      rules.push({key, value});
    }
  }
  flush();
  return groups;
}

function blocksRoot(rules) {
  // Detect site-wide crawl blocks, not only the literal "Disallow: /".
  // Google also treats "/*" and "/*$" as matching every public path.
  // Only universal Allow rules can lift a site-wide block; an exception
  // such as "Allow: /$" opens the homepage, not the decision pages.
  // Resolve conflicts by longest matching rule, with Allow winning ties.
  const universal = rules.filter(r => ["/", "/*", "/*$"].includes(r.value));
  const longest = Math.max(0, ...universal.map(r => r.value.length));
  return longest > 0 &&
    universal.some(r => r.key === "disallow" && r.value.length === longest) &&
    !universal.some(r => r.key === "allow" && r.value.length === longest);
}

export function robotsHasWildcardRootBlock(robots) {
  return parseRobotsGroups(robots).some(group =>
    group.agents.includes("*") && blocksRoot(group.rules));
}

/**
 * Googlebot uses its explicit group instead of User-agent: *. A wildcard
 * Allow: / must not hide a Googlebot-specific Disallow: /, otherwise a
 * healthy sitemap could be reported while Google cannot crawl the site.
 * Multiple matching Googlebot groups are combined (same specificity).
 * This narrow guard detects an exact root-wide block, not every robots
 * wildcard pattern or Google's actual indexing decisions.
 */
export function robotsHasGooglebotRootBlock(robots) {
  const groups = parseRobotsGroups(robots);
  const specific = groups.filter(group => group.agents.includes("googlebot"));
  const applicable = specific.length ? specific :
    groups.filter(group => group.agents.includes("*"));
  return blocksRoot(applicable.flatMap(group => group.rules));
}

/**
 * Check whether Googlebot can crawl each curated decision-page pathname.
 * A root-wide robots gate misses a targeted "Disallow: /important-page/".
 * Apply Google's specific Googlebot group before the wildcard group, then
 * longest matching rule (Allow wins ties). No URLs or robots rules are logged.
 * This checks path directives only; it is not evidence of Google indexation.
 */
function robotsRuleMatchesPath(value, path) {
  if (!value || !value.startsWith("/")) return false;
  const anchored=value.endsWith("$");
  const body=anchored?value.slice(0,-1):value;
  const escaped=body.split("*").map(part=>
    [...part].map(ch=>"\\.^$+?()[]{}|".includes(ch)?"\\"+ch:ch).join("")).join(".*");
  return new RegExp("^"+escaped+(anchored?"$":"")).test(path);
}

export function robotsBlockedDecisionPaths(robots, paths=requiredDecisionPaths) {
  const groups=parseRobotsGroups(robots);
  const specific=groups.filter(group=>group.agents.includes("googlebot"));
  const applicable=specific.length?specific:
    groups.filter(group=>group.agents.includes("*"));
  const rules=applicable.flatMap(group=>group.rules);
  return paths.filter(path=>{
    let longest=-1,blocked=false;
    for(const rule of rules){
      if(!robotsRuleMatchesPath(rule.value,path))continue;
      const length=rule.value.replace(/[*$]/g,"").length;
      if(length>longest){
        longest=length;
        blocked=rule.key==="disallow";
      }else if(length===longest && rule.key==="allow"){
        blocked=false;
      }
    }
    return blocked;
  });
}

async function getText(fetcher, href) {
  // Do not follow 3xx responses: a compromised sitemap/robots endpoint must
  // never send our read-only audit to an external host.
  // Fetch/body errors are untrusted: their messages may include URLs, query
  // tokens or upstream response text. Public CI must not print them.
  let response;
  try {
    response = await fetchPublicWithNetworkRetry(fetcher,href,{redirect:"manual"});
  } catch {
    throw new Error("Sitemap request failed (network error)");
  }
  if (!response || !Number.isInteger(response.status)) {
    throw new Error("Invalid sitemap HTTP response");
  }
  if (response.status !== 200) throw new Error("Sitemap HTTP " + response.status);
  let body;
  try {
    body = await response.text();
  } catch {
    throw new Error("Sitemap response body unavailable");
  }
  if (typeof body !== "string") throw new Error("Invalid sitemap response body");
  if (body.length > 5_000_000) throw new Error("Unexpected sitemap payload size");
  return body;
}

export async function auditPublicSitemap(fetcher = fetch, origin = "https://zaprazi.cz") {
  const host = new URL(origin);
  if (host.origin !== "https://zaprazi.cz") throw new Error("Refuse non-production origin");
  const [robots, index] = await Promise.all([
    getText(fetcher, origin + "/robots.txt"),
    getText(fetcher, origin + "/sitemap_index.xml")
  ]);
  if (!/<sitemapindex\b/i.test(index)) throw new Error("Expected XML sitemap index, not an HTML page");
  const indexUrls = extractLocs(index);
  if (!indexUrls.length || indexUrls.length > 40) throw new Error("Unexpected sitemap index entry count");
  const indexPaths = indexUrls.map(sitePath);
  if (new Set(indexPaths).size !== indexPaths.length) throw new Error("Duplicate child sitemap path");

  const reports = [];
  const seenPages = new Map();
  // Never treat a query/fragment URL as the clean canonical decision-page URL.
  // Record only the path and issue type: query values may contain sensitive data.
  const noncanonicalUrls = [];
  for (const [n, path] of indexPaths.entries()) {
    // Sitemap locations can temporarily be HTTP in Yoast output.
    // Network fetches ALWAYS use HTTPS for the exact approved production host.
    if (!/^\/[a-z0-9_-]+(?:-sitemap\d*)?\.xml$/i.test(path)) {
      throw new Error("Unexpected sitemap leaf path");
    }
    const xml = await getText(fetcher, origin + path);
    if (!/<urlset\b/i.test(xml)) throw new Error("Expected XML urlset in " + path);
    const urls = extractLocs(xml);
    const schemes = { http: 0, https: 0 };
    const duplicates = [];
    for (const value of urls) {
      const localPath = sitePath(value);
      const parsed = new URL(value);
      if (parsed.search || parsed.hash) noncanonicalUrls.push({
        path: publicPathLabel(localPath),
        issue: [parsed.search ? "query" : null, parsed.hash ? "fragment" : null]
          .filter(Boolean).join("+")
      });
      schemes[parsed.protocol.replace(":", "")]++;
      if (seenPages.has(localPath)) duplicates.push(localPath);
      else seenPages.set(localPath, {
        sitemap: path,
        // Never echo query/fragment values into public reports or CI logs.
        url: parsed.origin + parsed.pathname,
        ...(parsed.search || parsed.hash ? { noncanonical: true } : {})
      });
    }
    reports.push({
      name: path.replace(/^\//, ""),
      entries: urls.length,
      http: schemes.http,
      https: schemes.https,
      duplicate_count: duplicates.length,
      duplicate_paths: duplicates.slice(0, 8).map(publicPathLabel)
    });
  }
  // Only the expected public index URL is safe to include verbatim in CI
  // artifacts. Other Sitemap: values may contain query tokens or user data.
  const advertised = robots.split(/\r?\n/).map(s => s.trim())
    .filter(s => /^Sitemap:/i.test(s)).map(s => {
      const value = s.replace(/^Sitemap:\s*/i, "");
      return value === "https://zaprazi.cz/sitemap_index.xml"
        ? value : "unexpected_or_noncanonical_sitemap";
    });
  const httpIndexCount = indexUrls.filter(u => new URL(u).protocol === "http:").length;
  const noncanonicalIndexCount = indexUrls.filter(u => {
    const parsed = new URL(u);
    return parsed.search || parsed.hash;
  }).length;
  const total = reports.reduce((sum, r) => sum + r.entries, 0);
  return {
    observed_at_utc: new Date().toISOString(),
    site: origin,
    limitations: "Public XML discovery only; not Google indexation, traffic, ranking, or backlinks.",
    robots_sitemaps: advertised,
    robots_wildcard_root_block: robotsHasWildcardRootBlock(robots),
    robots_googlebot_root_block: robotsHasGooglebotRootBlock(robots),
    // A homepage-only Disallow: /$ is not a site-wide root block.
    // Retain this separate signal for the GSC homepage watch.
    robots_googlebot_homepage_blocked: robotsBlockedDecisionPaths(robots,["/"]).length > 0,
    robots_googlebot_blocked_decision_paths: robotsBlockedDecisionPaths(robots),
    index: { total: indexUrls.length, http: httpIndexCount, https: indexUrls.length - httpIndexCount,
      noncanonical: noncanonicalIndexCount },
    leaf_sitemaps: reports,
    total_url_entries: total,
    unique_paths: seenPages.size,
    duplicate_paths_sample: reports.flatMap(r => r.duplicate_paths).slice(0, 20),
    noncanonical_urls_count: noncanonicalUrls.length,
    noncanonical_urls_sample: noncanonicalUrls.slice(0, 20),
    required_decision_paths_present: requiredDecisionPaths.filter(p => seenPages.has(p)),
    required_decision_paths_missing: requiredDecisionPaths.filter(p => !seenPages.has(p)),
    staged_decision_paths_present: stagedDecisionPaths.filter(p => seenPages.has(p)),
    staged_decision_paths_missing: stagedDecisionPaths.filter(p => !seenPages.has(p)),
    homepage_location: seenPages.get("/") ?? null,
    required_decision_path_locations: Object.fromEntries(requiredDecisionPaths
      .filter(p => seenPages.has(p)).map(p => [p, seenPages.get(p)])),
    html_pages_indexed_by_google: "unknown"
  };
}


/**
 * Make public SEO regression monitoring actionable. A healthy HTTP 200 XML
 * response alone is not enough if an important deployed decision page vanishes.
 * This is a read-only assertion, not proof of Google indexation.
 */
export function assertPublicSitemapHealthy(report) {
  if (!report || !Array.isArray(report.required_decision_paths_missing) ||
      !Array.isArray(report.robots_sitemaps) ||
      typeof report.robots_wildcard_root_block !== "boolean" ||
      typeof report.robots_googlebot_root_block !== "boolean" ||
      !Array.isArray(report.robots_googlebot_blocked_decision_paths) ||
      !Array.isArray(report.leaf_sitemaps) ||
      !Array.isArray(report.duplicate_paths_sample) || !report.index ||
      !Number.isInteger(report.noncanonical_urls_count) ||
      !Number.isInteger(report.index.noncanonical)) {
    throw new Error("Incomplete public sitemap audit report");
  }
  if (report.required_decision_paths_missing.length) {
    throw new Error("Missing required decision paths from public sitemap: " +
      report.required_decision_paths_missing.join(", "));
  }
  if (!report.robots_sitemaps.includes("https://zaprazi.cz/sitemap_index.xml")) {
    throw new Error("robots.txt does not advertise the HTTPS sitemap index");
  }
  if (report.robots_wildcard_root_block) {
    throw new Error("robots.txt blocks public crawling for wildcard user-agents");
  }
  if (report.robots_googlebot_root_block) {
    throw new Error("robots.txt blocks Googlebot crawling at the site root");
  }
  if (report.robots_googlebot_blocked_decision_paths.length) {
    throw new Error("robots.txt blocks required decision pages for Googlebot: " +
      report.robots_googlebot_blocked_decision_paths.join(", "));
  }
  if (report.index.http !== 0 || report.leaf_sitemaps.some(s => s.http !== 0)) {
    throw new Error("Public sitemap contains HTTP locs instead of HTTPS");
  }
  if (report.duplicate_paths_sample.length) {
    throw new Error("Duplicate paths detected across public sitemaps");
  }
  if (report.noncanonical_urls_count || report.index.noncanonical) {
    throw new Error("Noncanonical sitemap locs contain query strings or fragments: " +
      (report.noncanonical_urls_count + report.index.noncanonical));
  }
  // A matching pathname in an archive/post sitemap is not sufficient proof
  // that an intended decision-page URL is correctly advertised as a page.
  // Compare only static approved paths; never echo query/fragment values.
  const misplaced = requiredDecisionPaths.filter(path => {
    const location = report.required_decision_path_locations?.[path];
    return !location || !/^\/page-sitemap\d*\.xml$/.test(location.sitemap) ||
      location.url !== "https://zaprazi.cz" + path || location.noncanonical;
  });
  if (misplaced.length) {
    throw new Error("Decision pages missing exact HTTPS loc in page sitemap: " +
      misplaced.join(", "));
  }
  return { status: "healthy_public_xml", required_count: requiredDecisionPaths.length,
    unique_paths: report.unique_paths,
    limitation: "XML discovery is not Google indexation, impressions or traffic." };
}

if (process.argv[1] && fileURLToPath(import.meta.url) === resolve(process.argv[1])) {
  auditPublicSitemap()
    .then(result => {
      if (process.env.ZP_REQUIRE_REQUIRED_PATHS === "1") {
        console.log("PUBLIC_SITEMAP_HEALTH", JSON.stringify(assertPublicSitemapHealthy(result)));
      }
      process.stdout.write(JSON.stringify(result, null, 2) + "\n");
    })
    .catch(error => { process.stderr.write("SITEMAP_AUDIT_FAILED: " + error.message + "\n"); process.exitCode = 1; });
}
