import test from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { fileURLToPath } from 'node:url';

const root = fileURLToPath(new URL('../', import.meta.url));

test('actual empty search template offers a labelled same-origin retry', () => {
  const page = execFileSync('php', ['-r', `
    function get_theme_file_path($path) { return getcwd() . $path; }
    function get_search_query($escaped=true) { return 'zzbezvysledku & "dvoma slovami"'; }
    function remove_accents($value) { return $value; }
    function get_header() {}
    function get_footer() {}
    function esc_html($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
    function esc_attr($value) { return esc_html($value); }
    function esc_url($value) { return esc_html($value); }
    function home_url($path) { return 'https://zaprazi.cz' . $path; }
    function have_posts() { return false; }
    include 'search.php';
  `], { cwd: root, encoding: 'utf8' });
  assert.match(page, /žádnou odpovídající stránku nenašli/);
  const retry = page.match(/<form role="search" method="get" action="https:\/\/zaprazi\.cz\/">([\s\S]*?)<\/form>/);
  assert.ok(retry);
  assert.match(retry[1], /<label for="zp-search-retry">Zkusit jiný dotaz<\/label>/);
  assert.match(retry[1], /type="search" name="s" value="zzbezvysledku &amp; &quot;dvoma slovami&quot;" required/);
  assert.match(retry[1], /type="submit">Hledat znovu<\/button>/);
  assert.match(page, /href="https:\/\/zaprazi\.cz\/#poradce"/);
});
