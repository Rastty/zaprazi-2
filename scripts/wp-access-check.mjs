// Read-only check of the dedicated WordPress editor. Logs are public, so only
// fixed words, HTTP codes and yes/no answers are printed.
import {pathToFileURL} from "node:url";

export const SITE = "https://zaprazi.cz";
const NEEDED = ["edit_posts", "publish_posts", "edit_others_posts", "edit_published_posts", "upload_files"];
const FORBIDDEN = ["manage_options", "install_plugins", "edit_themes", "edit_users"];

export async function check(user, password, fetcher = fetch) {
  if (!user || !password) return {ready: false, reason: "secrets_missing"};
  const auth = "Basic " + Buffer.from(`${user}:${password}`).toString("base64");
  const get = async path => {
    const answer = await fetcher(SITE + "/wp-json/wp/v2" + path, {
      redirect: "manual",
      headers: {authorization: auth, accept: "application/json"},
      signal: AbortSignal.timeout(25000),
    });
    const body = await answer.text();
    let data = null;
    try { data = JSON.parse(body); } catch { /* not WordPress JSON */ }
    // A WordPress refusal is JSON with a code; the hosting protection is not.
    const code = typeof data?.code === "string" ? data.code.replace(/[^a-z_]/g, "").slice(0, 60) : data ? "json" : "not_wordpress_json";
    const cache = (answer.headers.get("x-cdn-cache-status") ?? "none").replace(/[^a-z]/gi, "").slice(0, 12);
    return {status: answer.status, data, code, cache};
  };
  const me = await get("/users/me?context=edit&_fields=id,capabilities");
  if (me.status !== 200) {
    return {ready: false, reason: `login_http_${me.status}_${me.code}`};
  }
  const can = me.data?.capabilities ?? {};
  const missing = NEEDED.filter(name => can[name] !== true);
  if (missing.length) return {ready: false, reason: "missing_" + missing.join("_and_")};
  // The site answers some single requests with 401, so look at each kind twice.
  const seen = [];
  let readable = true;
  for (const kind of ["posts", "pages", "posts", "pages"]) {
    const answer = await get(`/${kind}?context=edit&per_page=1&_fields=id,content`);
    const ok = answer.status === 200 && Array.isArray(answer.data)
      && (answer.data.length === 0 || typeof answer.data[0]?.content?.raw === "string");
    readable &&= ok;
    seen.push(`${kind}_${answer.status}_${ok ? "ok" : answer.code}_cache_${answer.cache}`);
  }
  return {
    ready: readable,
    reason: readable ? "ok" : seen.join(" "),
    more_than_editor: FORBIDDEN.some(name => can[name] === true),
  };
}

if (process.argv[1] && import.meta.url === pathToFileURL(process.argv[1]).href) {
  let result;
  try {
    result = await check(process.env.ZAPRAZI_WP_USER, process.env.ZAPRAZI_WP_APP_PASSWORD);
  } catch (error) {
    result = {ready: false, reason: "network_" + (error?.name ?? "error")};
  }
  console.log("ZAPRAZI_WP_ACCESS " + JSON.stringify(result));
  if (!result.ready) process.exit(1);
}
