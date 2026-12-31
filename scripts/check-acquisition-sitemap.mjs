/**
 * Safe release-gated discovery check for the newest practical SEO guide.
 * This checks WordPress/Yoast public XML, not Google indexation or ranking.
 * Read-only: no WordPress credentials, writes or user answer data.
 */
import "./lib/identify-public-checks.mjs";
import { fileURLToPath } from "node:url";
import { resolve } from "node:path";
import { auditPublicSitemap } from "./audit-public-sitemap.mjs";

export const newGuide = Object.freeze({
  path: "/senior-spadl-doma/",
  release: "0.8.156"
});

export function compareRelease(left, right) {
  if (!/^\d+\.\d+\.\d+$/.test(left) || !/^\d+\.\d+\.\d+$/.test(right)) {
    throw new Error("Invalid three-part release version");
  }
  const a = left.split(".").map(Number), b = right.split(".").map(Number);
  for (let i = 0; i < 3; i++) {
    if (!Number.isSafeInteger(a[i]) || !Number.isSafeInteger(b[i])) throw new Error("Invalid release component");
    if (a[i] !== b[i]) return a[i] > b[i] ? 1 : -1;
  }
  return 0;
}

export function assessAcquisitionDiscovery(readiness, sitemap) {
  if (!readiness || readiness.integrity !== "ok") {
    throw new Error("Live theme deployment integrity is not OK");
  }
  const deployed = compareRelease(readiness.release, newGuide.release) >= 0;
  if (!deployed) return {
    status: "awaiting_deploy",
    release: readiness.release,
    expected_after: newGuide.release,
    path: newGuide.path,
    note: "Do not infer published content from a merged pull request."
  };
  const location = sitemap?.required_decision_path_locations?.[newGuide.path];
  if (!location) throw new Error("Deployed acquisition guide missing from public sitemap: " + newGuide.path);
  if (location.noncanonical) throw new Error("Acquisition guide has noncanonical sitemap loc: " + newGuide.path);
  if (!/^\/page-sitemap\d*\.xml$/.test(location.sitemap)) {
    throw new Error("Guide not in a Yoast page sitemap: " + location.sitemap);
  }
  if (location.url !== "https://zaprazi.cz" + newGuide.path) {
    throw new Error("Guide XML loc is not the clean HTTPS canonical URL: " + location.url);
  }
  return {status: "discovered", release: readiness.release,
    path: newGuide.path, sitemap: location.sitemap,
    note: "Discovered in public XML; Google indexing and traffic remain unverified."};
}

export async function checkAcquisitionDiscovery(fetcher = fetch, origin = "https://zaprazi.cz") {
  if (origin !== "https://zaprazi.cz") throw new Error("Refuse non-production origin");
  const endpoint = origin + "/wp-json/zaprazi/v1/affiliate-readiness";
  // The release gate must verify this exact production API response, not a
  // redirected login page or a JSON response from another host. No credentials
  // or visitor answers are sent. Never echo upstream errors into CI logs.
  let res;
  try {
    res = await fetcher(endpoint, {
      signal: AbortSignal.timeout(15000),
      headers: {Accept: "application/json"},
      redirect: "manual"
    });
  } catch {
    throw new Error("Live release readiness request failed");
  }
  if (!res || !Number.isInteger(res.status)) {
    throw new Error("Invalid live release readiness HTTP response");
  }
  if (res.status !== 200) {
    throw new Error("Cannot verify live deployment release: HTTP " + res.status);
  }
  if (res.redirected || res.url !== endpoint) {
    throw new Error("Live release readiness response is not from the exact production endpoint");
  }
  let readiness;
  try {
    readiness = await res.json();
  } catch {
    throw new Error("Invalid live release readiness JSON");
  }
  const audit = await auditPublicSitemap(fetcher, origin);
  return assessAcquisitionDiscovery(readiness, audit);
}

if (process.argv[1] && fileURLToPath(import.meta.url) === resolve(process.argv[1])) {
  checkAcquisitionDiscovery().then(result => {
    console.log("ACQUISITION_SITEMAP_GATE", JSON.stringify(result));
    if (process.env.ZP_REQUIRE_DISCOVERY === "1" && result.status !== "discovered") {
      throw new Error("Expected deployed guide in HTTPS page sitemap; observed: " + result.status);
    }
  }).catch(error => {
    console.error("ACQUISITION_SITEMAP_GATE_FAILED", error.message);
    process.exitCode = 1;
  });
}
