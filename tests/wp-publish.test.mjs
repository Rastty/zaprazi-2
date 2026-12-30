import test from "node:test";
import assert from "node:assert/strict";
import {publish, sha256, validate, visible} from "../scripts/wp-publish.mjs";

const text = "<h2>Jak na „bezpečný“ byt</h2>\n<p>" + "Změřte dveře, prahy a místo u postele. ".repeat(25) + "</p>";
const release = (more = {}) => ({schema: 1, action: "create_page", slug: "zkusebni-clanek", title: "Zkušební článek pro test", file: "a.html", sha256: sha256(text), reviewed_by: "Petr", ...more});

/** A small WordPress: stored articles, and a public page that adds links as plugins do. */
function site({items = {}, broken = false, stale = false} = {}) {
  const writes = [];
  const reply = (status, data) => new Response(typeof data === "string" ? data : JSON.stringify(data), {status});
  const fetcher = async (url, {method = "GET", body} = {}) => {
    const {pathname, searchParams} = new URL(url);
    if (!pathname.startsWith("/wp-json/")) {
      const item = Object.values(items).find(i => `/${i.slug}/` === pathname && i.status === "publish");
      if (broken || !item) return reply(broken ? 503 : 404, "x");
      const shown = stale ? "<p>starý text</p>" : item.content.raw.replace(/postele\./g, '<a href="/x/">postele</a>.');
      return reply(200, `<html><body>${shown}</body></html>`);
    }
    const [, , , , type, id] = pathname.split("/");
    if (method === "GET" && !id) return reply(200, Object.values(items).filter(i => i.type === type && i.slug === searchParams.get("slug")));
    if (method === "GET") return items[id] ? reply(200, items[id]) : reply(404, {});
    const change = JSON.parse(body);
    writes.push(change);
    const key = id ?? "7";
    const old = items[key] ?? {id: 7, type, title: {raw: ""}, content: {raw: ""}};
    items[key] = {...old, ...("status" in change && {status: change.status}), ...(change.slug && {slug: change.slug}),
      ...(change.title && {title: {raw: change.title}}), ...("content" in change && {content: {raw: change.content}})};
    return reply(200, items[key]);
  };
  return {items, writes, options: {user: "u", password: "p", fetcher, wait: async () => {}}};
}
const existing = () => ({5: {id: 5, type: "posts", slug: "zkusebni-clanek", status: "publish", title: {raw: "Starý titulek článku"}, content: {raw: "<p>starý text</p>"}}});
const update = (more = {}) => release({action: "update_post", id: 5, current_sha256: sha256("<p>starý text</p>"), ...more});

test("creates a page as a draft first and then publishes it", async () => {
  const s = site();
  assert.equal((await publish(release(), text, s.options)).status, "published");
  assert.deepEqual(s.writes.map(w => w.status), ["draft", "publish"]);
});
test("never touches an address that is already used", async () => {
  const s = site({items: existing()});
  await assert.rejects(publish(release(), text, s.options), /address_already_used/);
  assert.equal(s.writes.length, 0);
});
test("puts a new page back to draft when the public page fails", async () => {
  const s = site({broken: true});
  const result = await publish(release(), text, s.options);
  assert.deepEqual([result.status, result.reason, result.undone], ["not_published", "not_seen_on_public_page", "yes"]);
  assert.equal(s.items[7].status, "draft");
});
test("updates an article, and a repeated run writes nothing", async () => {
  const s = site({items: existing()});
  assert.equal((await publish(update(), text, s.options)).status, "published");
  assert.equal(s.writes.length, 1);
  assert.equal((await publish(update(), text, s.options)).status, "already_published");
  assert.equal(s.writes.length, 1);
});
test("returns the previous text when the public page keeps the old one", async () => {
  const s = site({items: existing(), stale: true});
  assert.equal((await publish(update(), text, s.options)).undone, "yes");
  assert.equal(s.items[5].content.raw, "<p>starý text</p>");
  assert.equal(s.items[5].title.raw, "Starý titulek článku");
});
test("does not overwrite an article changed since the review", async () => {
  const s = site({items: existing()});
  await assert.rejects(publish(update({current_sha256: "0".repeat(64)}), text, s.options), /article_changed_since_review/);
  assert.equal(s.writes.length, 0);
});
test("refuses unsafe or unreviewed text", () => {
  const cases = {
    tag_not_allowed: text + "<script>x</script>", script_style_or_shortcode: text + '<p onclick="x">a</p>',
    link_not_https: text + '<a href="javascript:x">a</a>', partner_link_not_allowed: text + '<a rel="sponsored" href="https://a.cz">a</a>',
    text_too_short: "<p>krátké</p>",
  };
  for (const [reason, html] of Object.entries(cases)) assert.throws(() => validate(release({sha256: sha256(html)}), html), new RegExp(reason));
  assert.throws(() => validate(release(), text + " "), /text_differs/);
  assert.throws(() => validate(release({reviewed_by: ""}), text), /review_missing/);
});
test("reads WordPress typography as the same text", () => {
  assert.equal(visible("<p>„Práh“ &#8211; 5 cm&nbsp;…</p>"), visible('<p>"Práh" - 5 cm...</p>'));
});
test("repeats a request that the site refused with 401, but not an uncertain write", async () => {
  const s = site();
  const real = s.options.fetcher;
  let calls = 0;
  const flaky = async (url, options) => url.includes("/wp-json/") && ++calls % 2 ? new Response("{}", {status: 401}) : real(url, options);
  assert.equal((await publish(release(), text, {...s.options, fetcher: flaky})).status, "published");
  assert.equal(s.writes.length, 2);
  const lost = site({items: existing()});
  let posts = 0;
  const uncertain = async (url, options) => options?.method === "POST" ? (posts++, new Response("", {status: 502})) : lost.options.fetcher(url, options);
  const result = await publish(update(), text, {...lost.options, fetcher: uncertain});
  assert.deepEqual([posts, result.reason, result.undone], [1, "wordpress_http_502", "nothing_was_changed"]);
});
