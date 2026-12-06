import test from "node:test";
import assert from "node:assert/strict";
import {execFileSync} from "node:child_process";
import {fileURLToPath} from "node:url";

// Render the actual article body with minimal WordPress stubs. This is a
// conservative editorial count, not a screenshot or real WordPress acceptance.
// No hidden print duplicate, form controls, navigation, hero CTA, metadata,
// SVG labels or repeated paragraph counts. Links contribute only visible text.
const root=fileURLToPath(new URL("../",import.meta.url));
const slugs=["choditka-pro-seniory","pujceni-choditka","prahy-pro-choditko-a-vozik","najezdova-rampa-na-jeden-schod","co-zmerit-pred-vyberem-choditka"];
const render=slug=>execFileSync("php",["-r",[
  'function current_time($format) { return "2026-12-06"; }',
  'function get_header() {}',
  'function get_footer() {}',
  'function home_url($path="") { return "https://example.test".$path; }',
  'function get_template_directory_uri() { return "https://example.test/theme"; }',
  'function esc_url($url) { return htmlspecialchars($url, ENT_QUOTES, "UTF-8"); }',
  'include "page-'+slug+'.php";'
].join("\n")],{cwd:root,encoding:"utf8"});
const visibleCount=html=>{
  const clean=html
    .replace(/<section\b[^>]*\bzp-paper-checklist\b[^>]*>[\s\S]*?<\/section>/gi," ")
    .replace(/<(form|nav|aside|svg|script|style)\b[^>]*>[\s\S]*?<\/\1>/gi," ")
    .replace(/<div\b[^>]*class="zp-hero-actions"[^>]*>[\s\S]*?<\/div>/gi," ");
  const blocks=[...clean.matchAll(/<(p|h[1-4]|li|figcaption)\b[^>]*>([\s\S]*?)<\/\1>/gi)]
    .map(m=>m[2].replace(/<[^>]+>/g," ").replace(/&(?:#\d+|#x[0-9a-f]+|[a-z]+);/gi," ").replace(/\s+/g," ").trim());
  return [...new Set(blocks)].reduce((n,b)=>n+(b.match(/\p{L}+(?:[-’']\p{L}+)*/gu)||[]).length,0);
};
test("five revised Mobility articles render at least 1800 distinct editorial words and one H1",()=>{
  for(const slug of slugs){
    const html=render(slug);
    assert.equal((html.match(/<h1\b/gi)||[]).length,1,slug);
    const count=visibleCount(html);
    console.log("ZP_EDITORIAL_RENDER_COUNT "+JSON.stringify({slug,count,minimum:1800,date:"2026-12-06",method:"PHP template body, unique editorial paragraphs/headings/list/figcaption, excludes forms/nav/aside/SVG/print/hero actions/numbers"}));
    assert.ok(count>=1800,slug+" has "+count+" editorial words");
    const ids=[...html.matchAll(/\bid="([^"]+)"/g)].map(m=>m[1]);
    assert.equal(new Set(ids).size,ids.length,slug+" duplicate IDs");
    for(const [,anchor] of html.matchAll(/href="#([^"]+)"/g))assert.ok(ids.includes(anchor),slug+" missing #"+anchor);
  }
});
