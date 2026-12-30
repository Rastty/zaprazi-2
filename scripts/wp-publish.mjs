// Publishes one reviewed Zápraží article over the WordPress REST API, without a
// theme deploy. content/wordpress/release.json names the change; the text is an
// HTML file next to it. One write, checked in WordPress and on the public page.
// If either check fails, a new page goes back to draft and an edited one gets
// its previous text back. Logs are public: no text, credentials or replies.
import {createHash} from "node:crypto";
import {readFile} from "node:fs/promises";
import {pathToFileURL} from "node:url";

export const SITE = "https://zaprazi.cz";
const FOLDER = new URL("../content/wordpress/", import.meta.url);
const TAGS = new Set(("p h2 h3 h4 ul ol li strong em a br table thead tbody tr th td caption figure figcaption img " +
  "blockquote section div span details summary dl dt dd hr").split(" "));

export const sha256 = text => createHash("sha256").update(text).digest("hex");

export class Stop extends Error {}
const need = (condition, reason) => { if (!condition) throw new Stop(reason); };

/** Characters a reader sees, in order. Spacing is ignored: WordPress and its plugins add tags and line breaks. */
export function visible(html) {
  const named = {amp: "&", lt: "<", gt: ">", quot: '"', apos: "'", nbsp: ""};
  return html
    .replace(/<!--[\s\S]*?-->|<(script|style)\b[\s\S]*?<\/\1\s*>|<[^>]+>/gi, "")
    .replace(/&#x([0-9a-f]+);/gi, (_, n) => String.fromCodePoint(parseInt(n, 16)))
    .replace(/&#(\d+);/g, (_, n) => String.fromCodePoint(Number(n)))
    .replace(/&([a-z]+);/gi, (all, n) => named[n.toLowerCase()] ?? all)
    .replace(/[„“”«»"″]/g, '"').replace(/[‚‘’'′]/g, "'").replace(/[–—]|-{2,3}/g, "-").replace(/…/g, "...")
    .replace(/\s+/g, "");
}

export function validate(release, html) {
  need(release?.schema === 1, "schema");
  need(["create_page", "update_page", "update_post"].includes(release.action), "action");
  need(/^[a-z0-9]+(-[a-z0-9]+)*$/.test(release.slug ?? "") && release.slug.length <= 100, "slug");
  need(typeof release.title === "string" && release.title.trim().length >= 10 && !/[<>]/.test(release.title), "title");
  need(/^[a-z0-9-]+\.html$/.test(release.file ?? ""), "file");
  need(sha256(html) === release.sha256, "text_differs_from_reviewed_hash");
  need(typeof release.reviewed_by === "string" && release.reviewed_by.trim(), "review_missing");
  if (release.action !== "create_page") {
    need(Number.isInteger(release.id) && release.id > 0, "id");
    need(/^[0-9a-f]{64}$/.test(release.current_sha256 ?? ""), "current_sha256");
  }
  need(visible(html).length >= 600, "text_too_short");
  for (const [, name] of html.matchAll(/<\/?([a-z][a-z0-9-]*)/gi)) need(TAGS.has(name.toLowerCase()), "tag_not_allowed");
  need(!/\son[a-z]+\s*=|\sstyle\s*=|\[[a-z_-]+[^\]]*\]/i.test(html), "script_style_or_shortcode");
  for (const [, , url] of html.matchAll(/\s(?:href|src)\s*=\s*(["'])(.*?)\1/gi)) need(/^(https:\/\/|\/(?!\/)|#)/.test(url), "link_not_https");
  // Partner offers have their own checked slots in the theme.
  need(!/rel\s*=\s*["'][^"']*sponsored/i.test(html), "partner_link_not_allowed");
}

export async function publish(release, html, {user, password, fetcher = fetch, wait = ms => new Promise(r => setTimeout(r, ms))}) {
  validate(release, html);
  need(user && password, "secrets_missing");
  const kind = release.action === "update_post" ? "posts" : "pages";
  const auth = "Basic " + Buffer.from(`${user}:${password}`).toString("base64");
  const api = async (path, body, attempt = 1) => {
    const answer = await fetcher(`${SITE}/wp-json/wp/v2/${path}`, {
      method: body ? "POST" : "GET",
      redirect: "manual",
      headers: {authorization: auth, accept: "application/json", ...(body && {"content-type": "application/json"})},
      ...(body && {body: JSON.stringify(body)}),
      signal: AbortSignal.timeout(30000),
    });
    // The site refuses some single requests with 401. A refused request did nothing, so it may be repeated.
    if (attempt < 4 && (answer.status === 401 || (!body && [502, 503, 504].includes(answer.status)))) {
      await wait(4000 * attempt);
      return api(path, body, attempt + 1);
    }
    need(answer.status === 200 || answer.status === 201, `wordpress_http_${answer.status}`);
    return answer.json();
  };
  const read = id => api(`${kind}/${id}?context=edit`);
  const isPublic = async () => {
    for (let attempt = 0; attempt < 6; attempt++) {
      if (attempt) await wait(5000 * attempt);
      try {
        const page = await fetcher(`${SITE}/${release.slug}/`, {redirect: "manual", signal: AbortSignal.timeout(30000)});
        if (page.status === 455) return false;
        if (page.status === 200 && visible(await page.text()).includes(visible(html))) return true;
      } catch { /* the next attempt decides */ }
    }
    return false;
  };

  let id = release.id, before = null;
  if (release.action === "create_page") {
    for (const type of ["pages", "posts"]) {
      const taken = await api(`${type}?context=edit&slug=${release.slug}&status=publish,future,draft,pending,private&_fields=id`);
      need(Array.isArray(taken) && taken.length === 0, "address_already_used");
    }
    const draft = await api(kind, {status: "draft", slug: release.slug, title: release.title, content: html});
    need(Number.isInteger(draft?.id), "draft_not_confirmed");
    id = draft.id;
  } else {
    before = await read(id);
    need(before.slug === release.slug && before.status === "publish", "different_article");
    if (sha256(before.content.raw) === release.sha256 && await isPublic()) return {status: "already_published", id};
    need(sha256(before.content.raw) === release.current_sha256, "article_changed_since_review");
  }

  let failure = null;
  try {
    if (before) {
      await api(`${kind}/${id}`, {title: release.title, content: html});
    } else {
      need((await read(id)).content.raw === html, "draft_text_differs");
      await api(`${kind}/${id}`, {status: "publish"});
    }
    const now = await read(id);
    need(now.status === "publish" && now.slug === release.slug && now.content.raw === html, "saved_text_differs");
    need(await isPublic(), "not_seen_on_public_page");
  } catch (error) {
    failure = error instanceof Stop ? error.message : "network";
  }
  if (!failure) return {status: "published", id, url: `${SITE}/${release.slug}/`};

  // Undo only our own text: someone may have edited the article meanwhile.
  let undone = "failed_check_article_by_hand";
  try {
    const now = await read(id);
    if (before && now.content.raw === before.content.raw && now.title.raw === before.title.raw) undone = "nothing_was_changed";
    else if (now.content.raw !== html) undone = "skipped_someone_else_edited";
    else {
      await api(`${kind}/${id}`, before ? {title: before.title.raw, content: before.content.raw} : {status: "draft"});
      const after = await read(id);
      if (before ? after.content.raw === before.content.raw : after.status === "draft") undone = "yes";
    }
  } catch { /* reported as failed */ }
  return {status: "not_published", reason: failure, undone, id};
}

if (process.argv[1] && import.meta.url === pathToFileURL(process.argv[1]).href) {
  let result;
  try {
    const release = JSON.parse(await readFile(new URL("release.json", FOLDER), "utf8"));
    need(/^[a-z0-9-]+\.html$/.test(release.file ?? ""), "file");
    const html = await readFile(new URL(release.file, FOLDER), "utf8");
    if (process.argv[2] === "--validate") {
      validate(release, html);
      result = {status: "valid"};
    } else {
      result = await publish(release, html, {user: process.env.ZAPRAZI_WP_USER, password: process.env.ZAPRAZI_WP_APP_PASSWORD});
    }
  } catch (error) {
    result = {status: "stopped", reason: error instanceof Stop ? error.message : error?.name ?? "error"};
  }
  console.log("ZAPRAZI_WP_PUBLISH " + JSON.stringify(result));
  if (!["valid", "published", "already_published"].includes(result.status)) process.exit(1);
}
