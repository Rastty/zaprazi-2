import test from "node:test";
import assert from "node:assert/strict";
import {check} from "../scripts/wp-access-check.mjs";

const editor = {edit_posts: true, publish_posts: true, edit_others_posts: true, edit_published_posts: true, upload_files: true};
const site = (me, posts) => async (url, options) => {
  assert.ok(url.startsWith("https://zaprazi.cz/wp-json/wp/v2/"));
  assert.equal(options.method ?? "GET", "GET");
  assert.equal(options.redirect, "manual");
  const [status, body] = url.includes("/users/me") ? me : posts;
  return new Response(typeof body === "string" ? body : JSON.stringify(body), {status});
};
const post = [200, [{id: 1, content: {raw: "x"}}]];

test("accepts an editor", async () => {
  assert.deepEqual(await check("u", "p", site([200, {capabilities: editor}], post)),
    {ready: true, reason: "ok", more_than_editor: false});
});
test("reports an administrator as more than an editor", async () => {
  const result = await check("u", "p", site([200, {capabilities: {...editor, manage_options: true}}], post));
  assert.equal(result.more_than_editor, true);
});
test("tells a WordPress refusal from the hosting protection", async () => {
  const refused = await check("u", "p", site([401, {code: "incorrect_password", message: "secret text"}], post));
  assert.equal(refused.reason, "login_http_401_incorrect_password");
  const blocked = await check("u", "p", site([401, "<html>protected</html>"], post));
  assert.equal(blocked.reason, "login_http_401_not_wordpress_json");
});
test("names missing rights and missing secrets", async () => {
  assert.equal((await check("u", "p", site([200, {capabilities: {...editor, publish_posts: false}}], post))).reason, "missing_publish_posts");
  assert.equal((await check("", "", null)).reason, "secrets_missing");
});
test("shows which kind of article could not be read", async () => {
  const result = await check("u", "p", site([200, {capabilities: editor}], [401, {code: "rest_forbidden_context"}]));
  assert.equal(result.ready, false);
  assert.match(result.reason, /^posts_401_rest_forbidden_context_cache_none pages_401/);
});
