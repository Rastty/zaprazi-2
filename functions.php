<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * Front-end site search only: avoid returning the retired mixed-topic blog.
 * This does not change historical URLs, archives, direct links or admin queries.
 */
function zaprazi_2_scope_public_search_to_pages( $query ) {
  if ( is_admin() || ! $query->is_main_query() || ! $query->is_search() ) {
    return;
  }
  $query->set( 'post_type', 'page' );
  $query->set( 'post_status', 'publish' );
}
add_action( 'pre_get_posts', 'zaprazi_2_scope_public_search_to_pages', 10, 1 );


if ( ! defined( 'ZAPRAZI_RELEASE' ) ) {
  define( 'ZAPRAZI_RELEASE', '0.8.263' );
}

function zaprazi_2_release_integrity_ok() {
  $marker = 'ZP_RELEASE_' . str_replace( '.', '_', ZAPRAZI_RELEASE );
  $files = array(
    'header.php',
    'footer.php',
    'front-page.php',
    'page-choditko-na-pojistovnu.php',
    'page-pujceni-choditka.php',
    'page-ochrana-soukromi.php',
    'page-jak-vznika-doporuceni.php',
    'page-koupelna-a-wc.php',
    'page-co-zmerit-v-koupelne-pred-vyberem-pomucky.php',
    'page-pomucky-do-koupelny-na-pojistovnu.php',
    'page-polohovaci-postel.php',
    'page-polohovaci-postel-na-pojistovnu.php',
    'page-invalidni-vozik.php',
    'page-invalidni-vozik-na-pojistovnu.php',
    'page-navrat-z-nemocnice.php',
    'page-otazky-pred-propustenim-z-nemocnice.php',
    'page-sobestacnost.php',
    'page-kompenzacni-pomucky-pro-seniory.php',
    'page-bezpecny-byt-pro-seniora.php',
    'page-schody-pro-seniora-doma.php',
    'page-vstavani-z-kresla-pro-seniora.php',
    'page-senior-nemuze-vstat-z-postele.php',
    'page-senior-spadl-doma.php',
    'page-prahy-pro-choditko-a-vozik.php',
    'page-sprchova-zidle-maly-kout-80x80.php',
    'page-madlo-na-sadrokarton-u-wc.php',
    'page-toaletni-zidle-vedle-postele.php',
    'page-nocni-cesta-z-postele-na-wc.php',
    'page-obuv-pro-seniory.php',
    'page-jak-zmerit-chodidlo-pro-vyber-obuvi.php',
    'assets/js/footwear-measurement-print.js',
    'assets/js/family-checklist-print.js',
    'assets/js/walker-rental-budget.js',
    'assets/js/bed-cost-comparison.js',
    'page-nastavec-na-wc-pro-seniory.php',
    'page-sprchovaci-zidle-pro-seniory.php',
    'page-toaletni-zidle-pro-seniory.php',
    'page-madlo-k-wc-pro-seniory.php',
    'page-sedatko-do-vany-pro-seniory.php',
    'page-choditko-do-bytu-pro-seniory.php',
    'page-rollator-pro-seniory.php',
    'page-choditka-pro-seniory.php',
    'page-co-zmerit-pred-vyberem-choditka.php',
    'page-projede-invalidni-vozik-dvermi.php',
    'page-invalidni-vozik-do-auta.php',
    'page-najezdova-rampa-na-jeden-schod.php',
    'page-prisavne-madlo-do-koupelny-bez-vrtani.php',
    'page-myti-vlasu-na-luzku.php',
    'page-oblekani-ponozek-a-kalhot-bez-ohybani.php',
    'page-hygiena-leziciho-seniora-doma.php',
    'page-nastupovani-seniora-do-auta.php',
    'page-prevoz-seniora-k-lekari.php',
    'page-senior-doma-sam-sos-pomoc.php',
    'page-senior-odmita-choditko.php',
    'page-senior-odmita-koupani.php',
    'page-senior-malo-pije.php',
    'page-senior-nestihne-dojit-na-wc.php',
    'page-prispevek-na-peci-pro-seniora.php',
    'page-jak-vybrat-pecovatelskou-sluzbu.php',
    'page-antidekubitni-matrace-na-polohovaci-postel.php',
    'assets/js/wheelchair-doorway-check.js',
    'assets/js/analytics-consent.js',
    'assets/js/mobility-advisor.js',
    'assets/js/bathroom-advisor.js',
    'assets/js/bed-advisor.js',
    'assets/js/wheelchair-advisor.js',
    'assets/js/return-home-advisor.js',
    'assets/js/adl-advisor.js',
    'assets/js/footwear-advisor.js',
    'assets/js/toilet-riser-advisor.js',
    'assets/js/shower-chair-advisor.js',
    'assets/js/toilet-chair-advisor.js',
    'assets/js/toilet-support-advisor.js',
    'assets/js/bath-transfer-advisor.js',
    'assets/js/indoor-walker-advisor.js',
    'assets/js/rollator-advisor.js',
    'src/bathroom/product-facts-display.js',
    'src/bathroom/source-transparency.js',
    'src/bathroom/acquisition-view.js',
    'src/bathroom/measurement-next-step.js',
    'src/bed/engine.js',
    'src/bed/catalog.js',
    'src/decision/product-preview.js',
    'src/wheelchair/engine.js',
    'src/wheelchair/catalog.js',
    'src/adl/engine.js',
    'src/return-home/engine.js',
    'src/return-home/checklist.js',
    'src/bathroom/variant-fit.js',
    'src/bathroom/micro-staging.js',
    'src/bathroom/catalog.js',
    'src/mobility/engine.js',
    'src/mobility/catalog.js',
    'src/decision/product-identity-gate.js',
    'src/mobility/offer-fit-gate.js',
    'src/mobility/next-steps.js',
    'assets/js/runtime-config.js',
    'src/seo/https-sitemaps.php',
    'src/seo/legacy-document-shell.php',
    'style.css',
  );

  // Fail closed on mixed WordPress deployments: the bathroom decision engine
  // and discovery preview must be the exact Git blobs reviewed together.
  // Update both hashes from `git hash-object <path>` when these files change.
  $bathroom_git_blobs = array(
    'src/bathroom/engine.js' => 'e29555aef72f943429110692710c6f039c1c80b4',
    'src/bathroom/preview.js' => 'd560bd9fb0521d969e6782b613e7468fa634b048',
  );
  // Mobility engine and model-specific offer gate must also match the exact
  // reviewed Git blobs. Release markers alone cannot distinguish an older
  // file left behind by a partial deploy of the same theme version.
  $critical_git_blobs = array_merge( $bathroom_git_blobs, array(
    'src/mobility/engine.js' => '552d17fa036641b048982781930bb20334906d75',
    'src/mobility/offer-fit-gate.js' => '41052a2b81877390ae08fe6e7be8f2c7b59edf03',
    'src/evidence/freshness.js' => '74e1de204923df377c765f2e694c6783bfb2b3ff',
    'src/mobility/acquisition.js' => '0da64640a60178a862e8b5087aa91ffc293bde6f',
  ) );
  $files = array_merge( $files, array_keys( $critical_git_blobs ) );

  foreach ( $files as $relative_path ) {
    $path = get_template_directory() . '/' . $relative_path;
    if ( ! is_readable( $path ) ) {
      return false;
    }

    $contents = file_get_contents( $path );
    if ( false === $contents ) {
      return false;
    }

    if ( isset( $critical_git_blobs[ $relative_path ] ) ) {
      // Same byte-level identity used by Git; release markers alone cannot
      // detect a stale preview.js left behind after PR #500.
      $actual_blob = sha1( 'blob ' . strlen( $contents ) . "\0" . $contents );
      if ( ! hash_equals( $critical_git_blobs[ $relative_path ], $actual_blob ) ) {
        return false;
      }
    } elseif ( false === strpos( $contents, $marker ) ) {
      return false;
    }
  }

  return true;
}

function zaprazi_2_release_meta() {
  echo '<meta name="zaprazi-release" content="' . esc_attr( ZAPRAZI_RELEASE ) . '">' . "\n";
  echo '<meta name="zaprazi-integrity" content="' . ( zaprazi_2_release_integrity_ok() ? 'ok' : 'partial' ) . '">' . "\n";
}
add_action( 'wp_head', 'zaprazi_2_release_meta', 1 );

function zaprazi_2_release_integrity_admin_notice() {
  if ( ! current_user_can( 'manage_options' ) || zaprazi_2_release_integrity_ok() ) {
    return;
  }

  echo '<div class="notice notice-error"><p><strong>Zápraží deployment partial.</strong> Některý kritický runtime soubor neodpovídá release ' . esc_html( ZAPRAZI_RELEASE ) . '. Nespouštějte další změny, dokud se neprovede úplný Deploy z větve dev.</p></div>';
}
add_action( 'admin_notices', 'zaprazi_2_release_integrity_admin_notice' );

// Narrow sitemap protocol fix; intentionally never alters WordPress admin URLs.
$zp_https_sitemaps_file = get_template_directory() . '/src/seo/https-sitemaps.php';
if ( is_readable( $zp_https_sitemaps_file ) ) {
  require_once $zp_https_sitemaps_file;
}

// Canary-only display repair for malformed archived post HTML.
$zp_legacy_shell_file = get_template_directory() . '/src/seo/legacy-document-shell.php';
if ( is_readable( $zp_legacy_shell_file ) ) {
  require_once $zp_legacy_shell_file;
}




function zaprazi_2_setup() {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('custom-logo', array(
    'height'      => 92,
    'width'       => 248,
    'flex-height' => true,
    'flex-width'  => true,
  ));
  add_theme_support('html5', array('search-form','gallery','caption','style','script'));
  add_theme_support('woocommerce');
  add_theme_support('wc-product-gallery-zoom');
  add_theme_support('wc-product-gallery-lightbox');
  add_theme_support('wc-product-gallery-slider');
  register_nav_menus(array(
    'primary' => __('Hlavní menu', 'zaprazi-2'),
  ));
}
add_action('after_setup_theme', 'zaprazi_2_setup');

function zaprazi_2_affiliate_fields() {
  return array(
    'rehabilitacni-pomucky-cz:besco-wa17' => 'RehabilitačníPomůcky.cz — BESCO WA17',
    'rehabilitacni-pomucky-cz:besco-wa21' => 'RehabilitačníPomůcky.cz — BESCO WA21',
    'lekarna-cz:meyra-ideal-3061982' => 'Lékárna.cz — MEYRA Ideal 3061982',
    'unizdrav-cz:p2868' => 'UNIZDRAV — P2868 zvyšovač WC 15 cm',
    'unizdrav-cz:p2015' => 'UNIZDRAV — P2015 toaletní opora',
    'unizdrav-cz:p2807' => 'UNIZDRAV — P2807 toaletní židle',
    'unizdrav-cz:p2062' => 'UNIZDRAV — P2062 sprchovací židle',
    'unizdrav-cz:p2131' => 'UNIZDRAV — P2131 pevné madlo',
    'rehabilitacni-pomucky-cz:besco-bs008' => 'RehabilitačníPomůcky.cz — BESCO BS008 sedačka na vanu s madlem',
    'rehabilitacni-pomucky-cz:besco-bs15' => 'RehabilitačníPomůcky.cz — BESCO BS15 nástavec na WC s madly',
    'drmax-cz:dma-eh-cmda' => 'Dr.Max — DMA EH-CMDA toaletní židle 4v1',
    'unizdrav-cz:p2203' => 'UNIZDRAV — P2203 transferová židle přes vanu',
    'unizdrav-cz:p2777' => 'UNIZDRAV — P2777 polohovací postel CLASSIC',
    'unizdrav-cz:p4707' => 'UNIZDRAV — P4707 polohovací postel Hospital',
    'unizdrav-cz:p4044' => 'UNIZDRAV — P4044 polohovací postel Multibed',
    'unizdrav-cz:p4384' => 'UNIZDRAV — P4384 invalidní vozík Basic',
    'unizdrav-cz:p3641' => 'UNIZDRAV — P3641 odlehčený mechanický vozík',
    'unizdrav-cz:p2961' => 'UNIZDRAV — P2961 elektrický invalidní vozík 46 cm',
    'rehavita-cz:upcup-15-050101' => 'RehaVita.cz (eHUB 18119967) — UpCup 15-050101',
    'rehavita-cz:beat-it-15-050102' => 'RehaVita.cz (eHUB 18119967) — Beat It 15-050102',
    'rehavita-cz:theomatik-15-050103' => 'RehaVita.cz (eHUB 18119967) — Theomatik 15-050103',
    'rehavita-cz:open-it-15-050105' => 'RehaVita.cz (eHUB 18119967) — MVS Open-It 15-050105',
    'zdrava-obuv-cz:arsene' => 'Zdravá Obuv — PodoWell ARSENE',
    'zdrava-obuv-cz:xavier' => 'Zdravá Obuv — PodoWell XAVIER',
    'zdrava-obuv-cz:altitude' => 'Zdravá Obuv — PodoWell ALTITUDE',
  );
}

function zaprazi_2_affiliate_targets() {
  return array(
    'rehabilitacni-pomucky-cz:besco-wa17' => 'https://www.rehabilitacnipomucky.cz/besco-ctyrbodove-choditko-skladaci/',
    'rehabilitacni-pomucky-cz:besco-wa21' => 'https://www.rehabilitacnipomucky.cz/besco-dvoukolove-choditko-skladaci/',
    'lekarna-cz:meyra-ideal-3061982' => 'https://www.lekarna.cz/meyra-ideal-rollator-ctyrkolove-choditko/',
    'unizdrav-cz:p2868' => 'https://unizdrav.cz/zbozi/2868/zvysovac-wc-s-priklopem-unizdrav-15-cm',
    'unizdrav-cz:p2015' => 'https://unizdrav.cz/zbozi/2015/toaletni-opora',
    'unizdrav-cz:p2807' => 'https://unizdrav.cz/zbozi/2807/toaletni-zidle-vyskove-nastavitelna-unizdrav',
    'unizdrav-cz:p2062' => 'https://unizdrav.cz/zbozi/2062/sprchovaci-zidle-s-ruckami',
    'unizdrav-cz:p2131' => 'https://unizdrav.cz/zbozi/2131/protiskluzove-madlo-do-koupelny-a-toalety-od-30-do-45-cm',
    'rehabilitacni-pomucky-cz:besco-bs008' => 'https://www.rehabilitacnipomucky.cz/besco-sedacka-na-vanu-s-madlem/',
    'rehabilitacni-pomucky-cz:besco-bs15' => 'https://www.rehabilitacnipomucky.cz/besco-nastavec-na-wc-s-odnimatelnymi-madly/',
    'drmax-cz:dma-eh-cmda' => 'https://www.drmax.cz/dma-eh-cmda-toaletni-zidle-4v1',
    'unizdrav-cz:p2203' => 'https://unizdrav.cz/zbozi/2203/sprchovaci-zidle-do-vany',
    'unizdrav-cz:p2777' => 'https://unizdrav.cz/zbozi/2777/elektricka-polohovaci-postel-classic',
    'unizdrav-cz:p4707' => 'https://unizdrav.cz/zbozi/4707/elektricka-polohovaci-postel-hospital',
    'unizdrav-cz:p4044' => 'https://unizdrav.cz/zbozi/4044/elektricka-polohovaci-postel-s-matraci-multibed',
    'unizdrav-cz:p4384' => 'https://unizdrav.cz/zbozi/4384/invalidni-vozik-unizdrav-basic',
    'unizdrav-cz:p3641' => 'https://unizdrav.cz/zbozi/3641/invalidni-vozik-odlehceny-s-brzdami-pro-doprovod',
    'unizdrav-cz:p2961' => 'https://unizdrav.cz/zbozi/2961/elektricky-invalidni-vozik-46-cm',
    'rehavita-cz:upcup-15-050101' => 'https://www.rehavita.cz/upcup-pomucka-pro-snadne-piti/',
    'rehavita-cz:beat-it-15-050102' => 'https://www.rehavita.cz/beat-it-drzak-pro-stabilizaci-nadob-moves/',
    'rehavita-cz:theomatik-15-050103' => 'https://www.rehavita.cz/theomatik-multifunkcni-jidelni-podnos-pro-obsluhu-jednou-rukou-moves/',
    'rehavita-cz:open-it-15-050105' => 'https://www.rehavita.cz/mvs-open-it-multifunkcni-oteviraci-pomucka-5-v-1/',
    'zdrava-obuv-cz:arsene' => 'https://www.zdrava-obuv-eshop.cz/arsene-zdravotni-sandalek-unisex-modra-podowell/',
    'zdrava-obuv-cz:xavier' => 'https://www.zdrava-obuv-eshop.cz/xavier-ortopedicka-obuv-extrasiroka-pro-otekle-nohy-unisex-cerna-podowell/',
    'zdrava-obuv-cz:altitude' => 'https://www.zdrava-obuv-eshop.cz/altitude-zdravotni-obuv-pro-extremne-otekle-nohy-unisex-cerna-podowell/',
  );
}

function zaprazi_2_is_plain_product_target( $key, $url ) {
  $targets = zaprazi_2_affiliate_targets();
  if ( ! is_string( $url ) || ! isset( $targets[ $key ] ) ) return false;
  $candidate = wp_parse_url( trim( $url ) );
  $original = wp_parse_url( $targets[ $key ] );
  if ( ! is_array( $candidate ) || ! is_array( $original ) || ! empty( $candidate['query'] ) ) return false;
  return strtolower( $candidate['scheme'] ?? '' ) === strtolower( $original['scheme'] ?? '' )
    && strtolower( $candidate['host'] ?? '' ) === strtolower( $original['host'] ?? '' )
    && rtrim( $candidate['path'] ?? '', '/' ) === rtrim( $original['path'] ?? '', '/' );
}

function zaprazi_2_effective_affiliate_map() {
  $stored = get_option( 'zaprazi_affiliate_map', array() );
  if ( ! is_array( $stored ) ) return array();
  $allowed = zaprazi_2_affiliate_fields();
  $active = array();
  foreach ( $stored as $key => $url ) {
    if ( ! isset( $allowed[ $key ] ) || ! is_string( $url ) || 0 !== strpos( $url, 'https://' ) ) continue;
    $parts = wp_parse_url( $url );
    if ( ! is_array( $parts ) || empty( $parts['host'] ) || zaprazi_2_is_plain_product_target( $key, $url ) ) continue;
    $active[ $key ] = $url;
  }
  return $active;
}

function zaprazi_2_affiliate_groups() {
  return array(
    'mobility' => array(
      'label' => 'Mobility',
      'keys' => array(
        'rehabilitacni-pomucky-cz:besco-wa17',
        'rehabilitacni-pomucky-cz:besco-wa21',
        'lekarna-cz:meyra-ideal-3061982',
      ),
    ),
    'bathroom' => array(
      'label' => 'Koupelna a WC',
      'keys' => array(
        'unizdrav-cz:p2868',
        'unizdrav-cz:p2015',
        'unizdrav-cz:p2807',
        'unizdrav-cz:p2062',
        'unizdrav-cz:p2131',
        'rehabilitacni-pomucky-cz:besco-bs008',
        'rehabilitacni-pomucky-cz:besco-bs15',
        'drmax-cz:dma-eh-cmda',
        'unizdrav-cz:p2203',
      ),
    ),
    'bed' => array(
      'label' => 'Polohovací postel',
      'keys' => array(
        'unizdrav-cz:p2777',
        'unizdrav-cz:p4707',
        'unizdrav-cz:p4044',
      ),
    ),
    'wheelchair' => array(
      'label' => 'Invalidní vozík',
      'keys' => array(
        'unizdrav-cz:p4384',
        'unizdrav-cz:p3641',
        'unizdrav-cz:p2961',
      ),
    ),
    'adl' => array(
      'label' => 'Soběstačnost',
      'keys' => array(
        'rehavita-cz:upcup-15-050101',
        'rehavita-cz:beat-it-15-050102',
        'rehavita-cz:theomatik-15-050103',
        'rehavita-cz:open-it-15-050105',
      ),
    ),
    'footwear' => array(
      'label' => 'Obuv pro seniory',
      'keys' => array(
        'zdrava-obuv-cz:arsene',
        'zdrava-obuv-cz:xavier',
        'zdrava-obuv-cz:altitude',
      ),
    ),
  );
}

function zaprazi_2_affiliate_merchant_networks() {
  return array(
    'rehabilitacni-pomucky-cz' => array(
      'network' => 'VIV/CJ',
      'program' => '',
    ),
    'lekarna-cz' => array(
      'network' => 'VIV/CJ',
      'program' => '',
    ),
    'unizdrav-cz' => array(
      'network' => 'VIV/CJ',
      'program' => 'CJ program 5654758',
    ),
    'drmax-cz' => array(
      'network' => 'VIV/CJ',
      'program' => '',
    ),
    'rehavita-cz' => array(
      'network' => 'eHUB',
      'program' => 'eHUB kampaň 18119967',
    ),
    'zdrava-obuv-cz' => array(
      'network' => 'VIV/CJ',
      'program' => '',
    ),
  );
}

function zaprazi_2_affiliate_network_for_key( $key ) {
  $merchant = strstr( $key, ':', true );
  if ( false === $merchant ) {
    $merchant = $key;
  }

  $networks = zaprazi_2_affiliate_merchant_networks();
  if ( isset( $networks[ $merchant ] ) ) {
    return $networks[ $merchant ];
  }

  return array(
    'network' => 'Ověřit síť',
    'program' => '',
  );
}

function zaprazi_2_affiliate_readiness_payload() {
  $values = zaprazi_2_effective_affiliate_map();

  $fields = zaprazi_2_affiliate_fields();
  $targets = zaprazi_2_affiliate_targets();
  $groups = zaprazi_2_affiliate_groups();

  $configured_total = 0;
  $slot_total = 0;
  $payload_groups = array();

  foreach ( $groups as $group_id => $group ) {
    $configured = 0;
    $missing = array();

    foreach ( $group['keys'] as $key ) {
      $slot_total++;
      if ( ! empty( $values[ $key ] ) ) {
        $configured++;
        $configured_total++;
        continue;
      }

      $network = zaprazi_2_affiliate_network_for_key( $key );
      $missing[] = array(
        'key'     => $key,
        'label'   => isset( $fields[ $key ] ) ? $fields[ $key ] : $key,
        'target'  => isset( $targets[ $key ] ) ? $targets[ $key ] : '',
        'network' => $network['network'],
        'program' => $network['program'],
      );
    }

    $payload_groups[ $group_id ] = array(
      'label'      => $group['label'],
      'configured' => $configured,
      'total'      => count( $group['keys'] ),
      'missing'    => $missing,
    );
  }

  return array(
    'release'          => ZAPRAZI_RELEASE,
    'integrity'        => zaprazi_2_release_integrity_ok() ? 'ok' : 'partial',
    'configured_total' => $configured_total,
    'slot_total'       => $slot_total,
    'groups'           => $payload_groups,
  );
}

function zaprazi_2_register_affiliate_readiness_route() {
  register_rest_route(
    'zaprazi/v1',
    '/affiliate-readiness',
    array(
      'methods'             => WP_REST_Server::READABLE,
      'callback'            => static function () {
        $response = rest_ensure_response( zaprazi_2_affiliate_readiness_payload() );
        $response->header( 'Cache-Control', 'no-store, max-age=0' );
        return $response;
      },
      'permission_callback' => '__return_true',
    )
  );
}
add_action( 'rest_api_init', 'zaprazi_2_register_affiliate_readiness_route' );

function zaprazi_2_sanitize_affiliate_map( $value ) {
  $previous = get_option( 'zaprazi_affiliate_map', array() );
  if ( ! is_array( $previous ) ) $previous = array();
  if ( ! is_array( $value ) ) {
    add_settings_error( 'zaprazi_affiliate_map', 'zaprazi_affiliate_invalid', 'Affiliate odkazy nebyly uloženy: neplatný formát. Původní nastavení zůstává beze změny.', 'error' );
    return $previous;
  }
  $allowed = zaprazi_2_affiliate_fields();
  $clean = array();
  $invalid = 0;
  foreach ( $allowed as $key => $label ) {
    if ( ! isset( $value[ $key ] ) ) continue;
    if ( ! is_string( $value[ $key ] ) ) { $invalid++; continue; }
    if ( '' === trim( $value[ $key ] ) ) continue;
    $url = esc_url_raw( trim( $value[ $key ] ), array( 'https' ) );
    $parts = $url ? wp_parse_url( $url ) : false;
    if ( ! $url || 0 !== strpos( $url, 'https://' ) || ! is_array( $parts ) || empty( $parts['host'] ) || zaprazi_2_is_plain_product_target( $key, $url ) ) {
      $invalid++;
      continue;
    }
    $clean[ $key ] = $url;
  }
  if ( $invalid ) {
    add_settings_error( 'zaprazi_affiliate_map', 'zaprazi_affiliate_invalid', 'Affiliate odkazy nebyly uloženy: ' . (int) $invalid . ' neplatných položek (HTTP, neplatná URL nebo běžná produktová URL). Původní nastavení zůstává beze změny.', 'error' );
    return $previous;
  }
  return $clean;
}

function zaprazi_2_register_settings() {
  register_setting(
    'zaprazi_affiliate',
    'zaprazi_affiliate_map',
    array(
      'type' => 'array',
      'sanitize_callback' => 'zaprazi_2_sanitize_affiliate_map',
      'default' => array(),
    )
  );
}
add_action('admin_init', 'zaprazi_2_register_settings');

function zaprazi_2_add_settings_page() {
  add_options_page(
    'Zápraží affiliate routing',
    'Zápraží affiliate',
    'manage_options',
    'zaprazi-affiliate',
    'zaprazi_2_render_settings_page'
  );
}
add_action('admin_menu', 'zaprazi_2_add_settings_page');

function zaprazi_2_render_settings_page() {
  if ( ! current_user_can( 'manage_options' ) ) {
    return;
  }

  $values = zaprazi_2_effective_affiliate_map();

  $fields = zaprazi_2_affiliate_fields();
  $targets = zaprazi_2_affiliate_targets();
  $groups = zaprazi_2_affiliate_groups();
  $readiness = array();

  foreach ( $groups as $group_id => $group ) {
    $configured = 0;
    foreach ( $group['keys'] as $key ) {
      if ( ! empty( $values[ $key ] ) ) {
        $configured++;
      }
    }

    $readiness[ $group_id ] = array(
      'label'      => $group['label'],
      'configured' => $configured,
      'total'      => count( $group['keys'] ),
    );
  }

  $missing_workbench = array();
  foreach ( $fields as $key => $label ) {
    if ( ! empty( $values[ $key ] ) ) {
      continue;
    }

    $network = zaprazi_2_affiliate_network_for_key( $key );
    $missing_workbench[] = array(
      'key'     => $key,
      'label'   => $label,
      'target'  => isset( $targets[ $key ] ) ? $targets[ $key ] : '',
      'network' => $network['network'],
      'program' => $network['program'],
    );
  }
  $workbench_networks = array_values( array_unique( array_column( $missing_workbench, 'network' ) ) );
  sort( $workbench_networks );
  ?>
  <div class="wrap">
    <h1>Zápraží affiliate routing</h1>
    <?php settings_errors( 'zaprazi_affiliate_map' ); ?>
    <p><strong>Kontrola odkazů:</strong> obyčejné produktové URL ze seznamu cílů nejsou partnerské odkazy. Pokud je některá nová položka neplatná, WordPress neuloží žádnou změnu a původní odkazy zůstanou zachované.</p>
    <p>Vkládejte pouze přesné, ověřené partnerské deeplinky vygenerované schváleným affiliate účtem. Prázdné pole znamená bezpečný fallback na běžný produktový odkaz.</p>

    <div class="notice notice-info inline" style="margin:16px 0 18px">
      <p><strong>Jak získat přesný deeplink:</strong> v affiliate účtu otevřete správného inzerenta. Pokud síť nabízí deeplink nástroj (např. VIV/CJ Deep Link Generator), vložte níže uvedenou cílovou produktovou URL a vygenerovaný partnerský odkaz vložte do příslušného pole. Tracking URL ručně neskládejte.</p>
    </div>

    <div class="notice notice-info inline" style="margin:16px 0 18px">
      <p><strong>Sítě ověřené 7. 10. 2026:</strong> RehabilitačníPomůcky.cz, Lékárna.cz, UNIZDRAV, Dr.Max a Zdravá Obuv používají VIV/CJ. UNIZDRAV má veřejně uvedený CJ program <strong>5654758</strong>. RehaVita.cz používá eHUB kampaň <strong>18119967</strong>. Tracking URL vždy generujte v příslušné síti; ručně je neskládejte.</p>
    </div>

    <div class="notice notice-warning inline" style="margin:16px 0 18px">
      <p><strong>RehaVita.cz:</strong> eHUB uvádí doménové trackování, ale Zápraží ho nepovažuje za náhradu přesného affiliate odkazu. Pro UpCup, Beat It, Theomatik a Open-It vytvořte standardní eHUB deeplink pro odpovídající cílovou URL.</p>
    </div>

    <h2>Deeplink workbench</h2>
    <p>Chybějící affiliate sloty jsou seskupené v jednom seznamu. Zkopírujte cílovou URL, vygenerujte deeplink v uvedené síti a výsledek vložte do odpovídajícího pole níže.</p>
    <?php if ( $missing_workbench ) : ?>
      <p>
        <label for="zp-affiliate-network-filter"><strong>Filtrovat podle sítě:</strong></label>
        <select id="zp-affiliate-network-filter">
          <option value="">Všechny sítě</option>
          <?php foreach ( $workbench_networks as $network_name ) : ?>
            <option value="<?php echo esc_attr( $network_name ); ?>"><?php echo esc_html( $network_name ); ?></option>
          <?php endforeach; ?>
        </select>
        <span id="zp-affiliate-visible-count" role="status" aria-live="polite"></span>
      </p>
      <p><button type="button" id="zp-affiliate-export-missing" class="button button-secondary">Připravit přehled chybějících produktů (TSV)</button></p>
      <p id="zp-affiliate-export-status" role="status" aria-live="polite"></p>
      <label for="zp-affiliate-export-text"><strong>Přehled pro generování partnerských odkazů</strong></label>
      <textarea id="zp-affiliate-export-text" rows="6" style="width:100%;max-width:860px;display:block;margin:8px 0" readonly hidden></textarea>
      <p><small>Export obsahuje pouze síť, program, slot a běžnou produktovou URL. <strong>Nevkládejte ho zpět do hromadného vložení.</strong> Tam patří až nové partnerské odkazy vytvořené ve schválené síti.</small></p>
      <table class="widefat striped" style="margin:12px 0 22px">
        <thead>
          <tr>
            <th>Síť</th>
            <th>Produkt</th>
            <th>Cílová URL</th>
            <th>Slot</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ( $missing_workbench as $item ) : ?>
          <tr data-zp-affiliate-network="<?php echo esc_attr( $item['network'] ); ?>" data-zp-affiliate-program="<?php echo esc_attr( $item['program'] ); ?>" data-zp-affiliate-key="<?php echo esc_attr( $item['key'] ); ?>" data-zp-affiliate-target="<?php echo esc_attr( $item['target'] ); ?>">
            <td>
              <strong><?php echo esc_html( $item['network'] ); ?></strong>
              <?php if ( $item['program'] ) : ?><br><small><?php echo esc_html( $item['program'] ); ?></small><?php endif; ?>
            </td>
            <td><?php echo esc_html( $item['label'] ); ?></td>
            <td>
              <?php if ( $item['target'] ) : ?>
                <code style="word-break:break-all"><?php echo esc_html( $item['target'] ); ?></code><br>
                <button type="button" class="button button-small zp-copy-affiliate-target" data-zp-copy-target="<?php echo esc_attr( $item['target'] ); ?>">Kopírovat URL</button>
                <a class="button button-small" href="<?php echo esc_url( $item['target'] ); ?>" target="_blank" rel="noopener noreferrer">Otevřít produkt ↗</a>
              <?php else : ?>
                <em>Chybí canonical target</em>
              <?php endif; ?>
            </td>
            <td>
              <code><?php echo esc_html( $item['key'] ); ?></code><br>
              <a href="#<?php echo esc_attr( 'zp-aff-' . md5( $item['key'] ) ); ?>" class="zp-focus-affiliate-field">Přejít na pole ↓</a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <h3>Hromadné vložení ověřených odkazů</h3>
      <p>Do každého řádku vložte přesný klíč slotu, tabulátor a HTTPS partnerský odkaz vytvořený v příslušné affiliate síti. Například: <code>unizdrav-cz:p2868[TAB]https://...</code>. Při chybě se nezmění žádné pole a již vyplněné odkazy se nepřepisují.</p>
      <label for="zp-affiliate-batch-input"><strong>Slot a partnerský odkaz (TSV; jeden na řádek)</strong></label>
      <textarea id="zp-affiliate-batch-input" rows="5" style="width:100%;max-width:860px;display:block;margin:8px 0" placeholder="merchant-id:product-id[TAB]https://partnersky-odkaz..." spellcheck="false" autocomplete="off"></textarea>
      <button type="button" class="button button-secondary" id="zp-affiliate-batch-apply">Zkontrolovat a vložit do polí</button>
      <p id="zp-affiliate-batch-feedback" role="status" aria-live="polite"></p>
      <p><strong>Pozor:</strong> Toto pouze vyplní pole formuláře níže. Pro skutečné uložení musíte zkontrolovat odkazy a kliknout na <strong>Uložit affiliate odkazy</strong>.</p>
      <script>
        (function () {
          var filter = document.getElementById("zp-affiliate-network-filter");
          var count = document.getElementById("zp-affiliate-visible-count");
          var rows = Array.prototype.slice.call(document.querySelectorAll("tr[data-zp-affiliate-network]"));
          function updateFilter() {
            var visible = 0;
            rows.forEach(function (row) {
              var match = !filter.value || row.getAttribute("data-zp-affiliate-network") === filter.value;
              row.hidden = !match;
              if (match) visible++;
            });
            count.textContent = "Zobrazeno " + visible + " z " + rows.length + " chybějících odkazů";
          }
          filter.addEventListener("change", updateFilter);
          updateFilter();
        })();
        (function () {
          var button = document.getElementById("zp-affiliate-batch-apply");
          var source = document.getElementById("zp-affiliate-batch-input");
          var feedback = document.getElementById("zp-affiliate-batch-feedback");
          var fields = Object.create(null);
          var canonical = Object.create(null);
          Array.prototype.forEach.call(document.querySelectorAll("input[data-zp-affiliate-key]"), function (input) {
            var key = input.getAttribute("data-zp-affiliate-key");
            fields[key] = input;
            canonical[key] = input.getAttribute("data-zp-affiliate-target") || "";
          });
          if (!button || !source || !feedback) return;
          button.addEventListener("click", function () {
            var entries = source.value.replace(/\r/g, "").split("\n");
            var seen = Object.create(null);
            var pending = [];
            var errors = [];
            var count = 0;
            entries.forEach(function (line, index) {
              if (!line.trim()) return;
              count++;
              var cells = line.split("\t");
              var key = cells[0] ? cells[0].trim() : "";
              var value = cells[1] ? cells[1].trim() : "";
              var lineNumber = index + 1;
              if (cells.length !== 2 || !key || !value) {
                errors.push("Řádek " + lineNumber + ": použijte klíč, TAB a URL.");
                return;
              }
              if (!Object.prototype.hasOwnProperty.call(fields, key)) {
                errors.push("Řádek " + lineNumber + ": neznámý slot.");
                return;
              }
              if (seen[key]) {
                errors.push("Řádek " + lineNumber + ": stejný slot je uveden vícekrát.");
                return;
              }
              seen[key] = true;
              var parsed;
              try {
                parsed = new URL(value);
              } catch (error) {
                errors.push("Řádek " + lineNumber + ": neplatná URL.");
                return;
              }
              if (parsed.protocol !== "https:" || !parsed.hostname || parsed.username || parsed.password || /[\s<>"']/.test(value)) {
                errors.push("Řádek " + lineNumber + ": povolen je pouze čistý HTTPS odkaz.");
                return;
              }
              if (canonical[key]) {
                var original = new URL(canonical[key]);
                if (parsed.protocol === original.protocol &&
                    parsed.hostname.toLowerCase() === original.hostname.toLowerCase() &&
                    parsed.pathname.replace(/\/+$/, "") === original.pathname.replace(/\/+$/, "") &&
                    !parsed.search) {
                  errors.push("Řádek " + lineNumber + ": běžná produktová URL není partnerský odkaz.");
                  return;
                }
              }
              if (fields[key].value && fields[key].value !== value) {
                errors.push("Řádek " + lineNumber + ": již vyplněný slot nebude přepsán.");
                return;
              }
              if (!fields[key].value) pending.push({ input: fields[key], value: value });
            });
            if (!count) {
              feedback.textContent = "Vložte alespoň jeden řádek ve formátu klíč, TAB a HTTPS odkaz.";
              return;
            }
            if (errors.length) {
              feedback.textContent = "Nic se nezměnilo. " + errors.slice(0, 5).join(" ");
              return;
            }
            pending.forEach(function (entry) { entry.input.value = entry.value; });
            feedback.textContent = "Připraveno " + pending.length + " nových odkazů. Zkontrolujte je níže a potom uložte formulář.";
          });
        })();
        document.addEventListener("click", function (event) {
          var jump = event.target.closest(".zp-focus-affiliate-field");
          if (jump) {
            var field = document.getElementById(jump.getAttribute("href").slice(1));
            if (field) {
              event.preventDefault();
              field.scrollIntoView({ block: "center" });
              field.focus();
            }
            return;
          }
          var button = event.target.closest(".zp-copy-affiliate-target");
          if (!button) return;
          var target = button.getAttribute("data-zp-copy-target") || "";
          if (!target || !navigator.clipboard) return;
          navigator.clipboard.writeText(target).then(function () {
            var original = button.textContent;
            button.textContent = "Zkopírováno";
            window.setTimeout(function () { button.textContent = original; }, 1400);
          });
        });
      </script>
      <script>
        (function () {
          var button = document.getElementById("zp-affiliate-export-missing");
          var output = document.getElementById("zp-affiliate-export-text");
          var status = document.getElementById("zp-affiliate-export-status");
          var filter = document.getElementById("zp-affiliate-network-filter");
          if (!button || !output || !status || !filter) return;

          button.addEventListener("click", function () {
            var entries = Array.prototype.slice.call(document.querySelectorAll("tr[data-zp-affiliate-network]"))
              .filter(function (row) {
                return !filter.value || row.getAttribute("data-zp-affiliate-network") === filter.value;
              })
              .map(function (row) {
                var values = [
                  row.getAttribute("data-zp-affiliate-network"),
                  row.getAttribute("data-zp-affiliate-program"),
                  row.getAttribute("data-zp-affiliate-key"),
                  row.getAttribute("data-zp-affiliate-target")
                ];
                if (!values[2] || !values[3] || !/^https:\/\//.test(values[3])) return null;
                return values.map(function (value) {
                  return String(value || "").replace(/[\t\r\n]/g, " ");
                }).join("\t");
              }).filter(Boolean);

            if (!entries.length) {
              output.hidden = true;
              output.value = "";
              status.textContent = "Pro vybranou síť nejsou žádné chybějící produktové adresy.";
              return;
            }

            var text = ["Síť\tProgram\tSlot\tCílová produktová URL"].concat(entries).join("\n");
            output.value = text;
            output.hidden = false;
            output.focus();
            output.select();

            status.textContent = "Připraven přehled " + entries.length + " produktů. Text můžete zkopírovat ručně.";
            if (navigator.clipboard && navigator.clipboard.writeText) {
              navigator.clipboard.writeText(text).then(function () {
                status.textContent = "Zkopírován přehled " + entries.length + " produktů. Partnerské odkazy vytvořte až v příslušné síti.";
              }).catch(function () {
                status.textContent = "Přehled je označený. Zkopírujte ho ručně.";
              });
            }
          });
        })();
      </script>
    <?php else : ?>
      <div class="notice notice-success inline"><p><strong>Všechny affiliate sloty jsou vyplněné.</strong></p></div>
    <?php endif; ?>

    <div style="display:flex;gap:12px;flex-wrap:wrap;margin:18px 0 22px">
      <?php foreach ( $readiness as $item ) : ?>
        <div style="padding:14px 16px;background:#fff;border:1px solid #dcdcde;border-radius:8px;min-width:180px">
          <strong><?php echo esc_html( $item['label'] ); ?></strong><br>
          <span style="font-size:24px;font-weight:700"><?php echo esc_html( $item['configured'] . ' / ' . $item['total'] ); ?></span>
        </div>
      <?php endforeach; ?>
      <div style="padding:14px 16px;background:#fff;border:1px solid #dcdcde;border-radius:8px;min-width:300px">
        <strong>Produkční chování</strong><br>
        <span>Prázdný slot vždy bezpečně používá ověřený běžný produktový odkaz. Affiliate readiness nemění doporučení ani pořadí výrobků.</span>
      </div>
    </div>

    <form method="post" action="options.php">
      <?php settings_fields( 'zaprazi_affiliate' ); ?>
      <table class="form-table" role="presentation">
        <tbody>
        <?php foreach ( $fields as $key => $label ) : ?>
          <tr>
            <th scope="row"><label for="<?php echo esc_attr( 'zp-aff-' . md5( $key ) ); ?>"><?php echo esc_html( $label ); ?></label></th>
            <td>
              <?php
              $current_url = isset( $values[ $key ] ) ? $values[ $key ] : '';
              $target_url = isset( $targets[ $key ] ) ? $targets[ $key ] : '';
              ?>
              <input
                type="url"
                class="regular-text code"
                id="<?php echo esc_attr( 'zp-aff-' . md5( $key ) ); ?>"
                data-zp-affiliate-key="<?php echo esc_attr( $key ); ?>"
                data-zp-affiliate-target="<?php echo esc_attr( $target_url ); ?>"
                name="zaprazi_affiliate_map[<?php echo esc_attr( $key ); ?>]"
                value="<?php echo esc_attr( $current_url ); ?>"
                placeholder="https://..."
                inputmode="url"
                autocomplete="off"
              />
              <?php if ( $target_url ) : ?>
                <p style="margin:6px 0 0">
                  <strong>Cílová URL pro Deep Link Generator:</strong><br>
                  <code style="word-break:break-all"><?php echo esc_html( $target_url ); ?></code>
                  · <a href="<?php echo esc_url( $target_url ); ?>" target="_blank" rel="noopener noreferrer">Otevřít produkt ↗</a>
                </p>
              <?php endif; ?>
              <p style="margin:6px 0 0">
                <?php if ( $current_url ) : ?>
                  <strong style="color:#008a20">Partnerský odkaz aktivní</strong>
                  · <a href="<?php echo esc_url( $current_url ); ?>" target="_blank" rel="noopener noreferrer">Otestovat deeplink ↗</a>
                <?php else : ?>
                  <strong>Fallback</strong> — poradce používá běžný ověřený produktový odkaz.
                <?php endif; ?>
              </p>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php submit_button( 'Uložit affiliate odkazy' ); ?>
    </form>
  </div>
  <?php
}

function zaprazi_2_is_bathroom_page() {
  return is_page( 'koupelna-a-wc' );
}

function zaprazi_2_is_bed_page() {
  return is_page( 'polohovaci-postel' );
}

function zaprazi_2_is_wheelchair_page() {
  return is_page( 'invalidni-vozik' );
}

function zaprazi_2_is_return_home_page() {
  return is_page( 'navrat-z-nemocnice' );
}

function zaprazi_2_is_adl_page() {
  return is_page( 'sobestacnost' );
}

function zaprazi_2_is_compensatory_aids_page() {
  return is_page( 'kompenzacni-pomucky-pro-seniory' );
}

function zaprazi_2_is_safe_home_page() {
  return is_page( 'bezpecny-byt-pro-seniora' );
}

function zaprazi_2_is_footwear_page() {
  return is_page( 'obuv-pro-seniory' );
}

function zaprazi_2_is_toilet_riser_page() {
  return is_page( 'nastavec-na-wc-pro-seniory' );
}

function zaprazi_2_is_shower_chair_page() {
  return is_page( 'sprchovaci-zidle-pro-seniory' );
}

function zaprazi_2_is_toilet_chair_page() {
  return is_page( 'toaletni-zidle-pro-seniory' );
}

function zaprazi_2_is_toilet_support_page() {
  return is_page( 'madlo-k-wc-pro-seniory' );
}

function zaprazi_2_is_bath_transfer_page() {
  return is_page( 'sedatko-do-vany-pro-seniory' );
}

function zaprazi_2_is_indoor_walker_page() {
  return is_page( 'choditko-do-bytu-pro-seniory' );
}

function zaprazi_2_is_rollator_page() {
  return is_page( 'rollator-pro-seniory' );
}

function zaprazi_2_is_mobility_hub_page() {
  return is_page( 'choditka-pro-seniory' );
}

/**
 * The seven custom-rendered Mobility entry templates do not call the block
 * renderer or the_content(). WordPress nevertheless adds its full Gutenberg
 * stylesheet to every one of their frontend requests. Drop only that unused
 * stylesheet, only when the exact expected template is still assigned.
 *
 * All normal posts, other pages, editor previews, feeds and a page switched
 * back to the default template keep WordPress block styling. Never deregister
 * the handle globally: plugins may depend on it elsewhere.
 */
function zaprazi_2_dequeue_unused_mobility_block_css() {
  if ( is_admin() || is_preview() || is_customize_preview() || is_feed() ) {
    return;
  }

  if ( is_front_page() ) {
    // WordPress selects our source-bound front-page.php, which renders HTML
    // directly rather than showing blocks from the page editor.
    wp_dequeue_style( 'wp-block-library' );
    return;
  }

  if ( ! is_page() ) {
    return;
  }

  $templates = array(
    'choditka-pro-seniory'                => 'page-choditka-pro-seniory.php',
    'choditko-do-bytu-pro-seniory'        => 'page-choditko-do-bytu-pro-seniory.php',
    'rollator-pro-seniory'                => 'page-rollator-pro-seniory.php',
    'co-zmerit-pred-vyberem-choditka'     => 'page-co-zmerit-pred-vyberem-choditka.php',
    'choditko-na-pojistovnu'             => 'page-choditko-na-pojistovnu.php',
    'pujceni-choditka'                   => 'page-pujceni-choditka.php',
  );
  $page_id = get_queried_object_id();
  $slug = get_post_field( 'post_name', $page_id );

  if ( ! isset( $templates[ $slug ] ) ||
       get_page_template_slug( $page_id ) !== $templates[ $slug ] ) {
    return;
  }

  wp_dequeue_style( 'wp-block-library' );
}
add_action( 'wp_enqueue_scripts', 'zaprazi_2_dequeue_unused_mobility_block_css', 1000 );

function zaprazi_2_assets() {
  $dir = get_template_directory();
  $uri = get_template_directory_uri();

  wp_enqueue_style(
    'zaprazi-2-style',
    get_stylesheet_uri(),
    array(),
    file_exists($dir . '/style.css') ? filemtime($dir . '/style.css') : null
  );

  wp_enqueue_script(
    'zaprazi-analytics-consent',
    $uri . '/assets/js/analytics-consent.js',
    array(),
    file_exists($dir . '/assets/js/analytics-consent.js') ? filemtime($dir . '/assets/js/analytics-consent.js') : null,
    true // Nonessential opt-in adapter after the HTML and consent controls
  );

  wp_add_inline_script(
    'zaprazi-analytics-consent',
    'window.ZaPraziAnalyticsConfig=' . wp_json_encode(
      array(
        'measurementId' => 'G-WM86QVXVST',
        'storageKey'    => 'zaprazi_analytics_consent_v1',
      )
    ) . ';',
    'before'
  );

  if (
    is_front_page() ||
    zaprazi_2_is_bathroom_page() ||
    zaprazi_2_is_bed_page() ||
    zaprazi_2_is_wheelchair_page() ||
    zaprazi_2_is_return_home_page() ||
    zaprazi_2_is_adl_page() ||
    zaprazi_2_is_footwear_page() ||
    zaprazi_2_is_toilet_riser_page() ||
    zaprazi_2_is_shower_chair_page() ||
    zaprazi_2_is_toilet_chair_page() ||
    zaprazi_2_is_toilet_support_page() ||
    zaprazi_2_is_bath_transfer_page() ||
    zaprazi_2_is_indoor_walker_page() ||
    zaprazi_2_is_rollator_page()
  ) {
    wp_enqueue_script(
      'zaprazi-runtime-config',
      $uri . '/assets/js/runtime-config.js',
      array(),
      file_exists($dir . '/assets/js/runtime-config.js') ? filemtime($dir . '/assets/js/runtime-config.js') : null,
      false
    );

    $affiliate_map = zaprazi_2_effective_affiliate_map();

    wp_add_inline_script(
      'zaprazi-runtime-config',
      'window.ZaPraziRuntime = Object.assign({}, window.ZaPraziRuntime || {}, {affiliateMap:' . wp_json_encode( $affiliate_map ) . '});',
      'after'
    );

    if ( function_exists( 'wp_enqueue_script_module' ) ) {
      $module = null;

      if ( is_front_page() ) {
        $module = array( 'zaprazi-mobility-advisor', 'assets/js/mobility-advisor.js' );
      } elseif ( zaprazi_2_is_bathroom_page() ) {
        $module = array( 'zaprazi-bathroom-advisor', 'assets/js/bathroom-advisor.js' );
      } elseif ( zaprazi_2_is_bed_page() ) {
        $module = array( 'zaprazi-bed-advisor', 'assets/js/bed-advisor.js' );
      } elseif ( zaprazi_2_is_wheelchair_page() ) {
        $module = array( 'zaprazi-wheelchair-advisor', 'assets/js/wheelchair-advisor.js' );
      } elseif ( zaprazi_2_is_return_home_page() ) {
        $module = array( 'zaprazi-return-home-advisor', 'assets/js/return-home-advisor.js' );
      } elseif ( zaprazi_2_is_adl_page() ) {
        $module = array( 'zaprazi-adl-advisor', 'assets/js/adl-advisor.js' );
      } elseif ( zaprazi_2_is_footwear_page() ) {
        $module = array( 'zaprazi-footwear-advisor', 'assets/js/footwear-advisor.js' );
      } elseif ( zaprazi_2_is_toilet_riser_page() ) {
        $module = array( 'zaprazi-toilet-riser-advisor', 'assets/js/toilet-riser-advisor.js' );
      } elseif ( zaprazi_2_is_shower_chair_page() ) {
        $module = array( 'zaprazi-shower-chair-advisor', 'assets/js/shower-chair-advisor.js' );
      } elseif ( zaprazi_2_is_toilet_chair_page() ) {
        $module = array( 'zaprazi-toilet-chair-advisor', 'assets/js/toilet-chair-advisor.js' );
      } elseif ( zaprazi_2_is_toilet_support_page() ) {
        $module = array( 'zaprazi-toilet-support-advisor', 'assets/js/toilet-support-advisor.js' );
      } elseif ( zaprazi_2_is_bath_transfer_page() ) {
        $module = array( 'zaprazi-bath-transfer-advisor', 'assets/js/bath-transfer-advisor.js' );
      } elseif ( zaprazi_2_is_indoor_walker_page() ) {
        $module = array( 'zaprazi-indoor-walker-advisor', 'assets/js/indoor-walker-advisor.js' );
      } elseif ( zaprazi_2_is_rollator_page() ) {
        $module = array( 'zaprazi-rollator-advisor', 'assets/js/rollator-advisor.js' );
      }

      if ( $module ) {
        $module_path = $module[1];
        wp_enqueue_script_module(
          $module[0],
          $uri . '/' . $module_path,
          array(),
          file_exists( $dir . '/' . $module_path ) ? filemtime( $dir . '/' . $module_path ) : null
        );
      }
    }
  }
}
/**
 * Load the local, no-tracking print control only on the educational guide.
 * This is deliberately separate from the affiliate decision engine.
 */
function zaprazi_2_footwear_guide_print_asset() {
  if ( ! zaprazi_2_is_footwear_measurement_page() ) {
    return;
  }
  $dir = get_template_directory();
  $uri = get_template_directory_uri();
  wp_enqueue_script(
    'zaprazi-footwear-measurement-print',
    $uri . '/assets/js/footwear-measurement-print.js',
    array(),
    file_exists( $dir . '/assets/js/footwear-measurement-print.js' ) ? filemtime( $dir . '/assets/js/footwear-measurement-print.js' ) : null,
    true
  );
}
add_action( 'wp_enqueue_scripts', 'zaprazi_2_footwear_guide_print_asset', 20 );

/**
 * Seven blank family worksheets; no forms, storage, analytics or network I/O.
 * The print button is hidden until its local JavaScript action is available.
 */
function zaprazi_2_family_checklist_print_asset() {
  if ( ! is_page( array(
    'nocni-cesta-z-postele-na-wc',
    'otazky-pred-propustenim-z-nemocnice',
    'co-zmerit-pred-vyberem-choditka',
    'pujceni-choditka',
    'prispevek-na-peci-pro-seniora',
    'jak-vybrat-pecovatelskou-sluzbu',
    'choditko-na-pojistovnu',
  ) ) ) {
    return;
  }
  $dir = get_template_directory();
  $uri = get_template_directory_uri();
  wp_enqueue_script(
    'zaprazi-family-checklist-print',
    $uri . '/assets/js/family-checklist-print.js',
    array(),
    file_exists( $dir . '/assets/js/family-checklist-print.js' ) ? filemtime( $dir . '/assets/js/family-checklist-print.js' ) : null,
    true
  );
}
add_action( 'wp_enqueue_scripts', 'zaprazi_2_family_checklist_print_asset', 20 );

/**
 * Rental budget estimates are based only on time-limited, explicitly sourced
 * monthly prices. No personal details or server requests are collected.
 */
function zaprazi_2_walker_rental_budget_asset() {
  if ( ! is_page( 'pujceni-choditka' ) ) {
    return;
  }
  $dir = get_template_directory();
  $uri = get_template_directory_uri();
  wp_enqueue_script(
    'zaprazi-walker-rental-budget',
    $uri . '/assets/js/walker-rental-budget.js',
    array(),
    file_exists( $dir . '/assets/js/walker-rental-budget.js' ) ? filemtime( $dir . '/assets/js/walker-rental-budget.js' ) : null,
    true
  );
}
add_action( 'wp_enqueue_scripts', 'zaprazi_2_walker_rental_budget_asset', 20 );



/** Voluntary bed rent/buy calculator only on its acquisition guidance page. */
function zaprazi_2_bed_cost_comparison_asset() {
  if ( ! is_page( 'polohovaci-postel-na-pojistovnu' ) ) {
    return;
  }
  $dir = get_template_directory();
  $uri = get_template_directory_uri();
  wp_enqueue_script(
    'zaprazi-bed-cost-comparison',
    $uri . '/assets/js/bed-cost-comparison.js',
    array(),
    file_exists( $dir . '/assets/js/bed-cost-comparison.js' ) ? filemtime( $dir . '/assets/js/bed-cost-comparison.js' ) : null,
    true
  );
}
add_action( 'wp_enqueue_scripts', 'zaprazi_2_bed_cost_comparison_asset', 20 );

add_action('wp_enqueue_scripts', 'zaprazi_2_assets');


function zaprazi_2_front_title( $title ) {
  if ( is_front_page() ) {
    return 'Zápraží: domácí poradce pro bezpečný a samostatný život doma';
  }
  if ( is_page( 'choditko-na-pojistovnu' ) ) {
    return 'Chodítko na pojišťovnu 2026: ePoukaz a postup | Zápraží';
  }
  if ( is_page( 'pujceni-choditka' ) ) {
    return 'Půjčení chodítka: cena, kauce a postup | Zápraží';
  }
  if ( zaprazi_2_is_bathroom_page() ) {
    return 'Pomůcky do koupelny pro seniory: WC, sprcha a vana | Zápraží';
  }
  if ( zaprazi_2_is_bed_page() ) {
    return 'Polohovací postel pro seniory: elektrická a jak vybrat | Zápraží';
  }
  if ( zaprazi_2_is_pressure_relief_mattress_page() ) {
    return 'Antidekubitní matrace na polohovací postel | Zápraží';
  }
  if ( zaprazi_2_is_one_step_ramp_page() ) {
    return 'Nájezdová rampa na jeden schod: délka a sklon | Zápraží';
  }
  if ( zaprazi_2_is_suction_grab_bar_page() ) {
    return 'Madlo do koupelny bez vrtání: přísavka nestačí? | Zápraží';
  }
  if ( zaprazi_2_is_wheelchair_car_guide() ) {
    return 'Invalidní vozík do auta: vejde se do kufru? | Zápraží';
  }
  if ( zaprazi_2_is_wheelchair_page() ) {
    return 'Invalidní vozík pro seniory: mechanický nebo elektrický | Zápraží';
  }
  if ( zaprazi_2_is_return_home_page() ) {
    return 'Návrat z nemocnice domů: co zařídit po propuštění | Zápraží';
  }
  if ( zaprazi_2_is_adl_page() ) {
    return 'Pomůcky pro sebeobsluhu seniorů: jak vybrat | Zápraží';
  }
  if ( zaprazi_2_is_compensatory_aids_page() ) {
    return 'Kompenzační pomůcky pro seniory: jak vybrat | Zápraží';
  }
  if ( zaprazi_2_is_safe_home_page() ) {
    return 'Jak upravit byt pro seniora a předcházet pádům | Zápraží';
  }
  if ( zaprazi_2_is_footwear_page() ) {
    return 'Obuv pro seniory: široké boty na suchý zip | Zápraží';
  }
  if ( zaprazi_2_is_toilet_riser_page() ) {
    return 'Nástavec na WC pro seniory: jak vybrat výšku a madla | Zápraží';
  }
  if ( zaprazi_2_is_shower_chair_page() ) {
    return 'Sprchovací židle pro seniory: jak vybrat rozměr a výšku | Zápraží';
  }
  if ( zaprazi_2_is_toilet_chair_page() ) {
    return 'Toaletní židle pro seniory: jak vybrat správný typ | Zápraží';
  }
  if ( zaprazi_2_is_toilet_support_page() ) {
    return 'Madlo k WC pro seniory: do zdi, nebo toaletní opora? | Zápraží';
  }
  if ( zaprazi_2_is_bath_transfer_page() ) {
    return 'Sedátko do vany pro seniory: sedačka, nebo transferová lavice? | Zápraží';
  }
  if ( zaprazi_2_is_indoor_walker_page() ) {
    return 'Chodítko do bytu pro seniory: čtyřbodové, nebo dvoukolové? | Zápraží';
  }
  if ( zaprazi_2_is_rollator_page() ) {
    return 'Rollátor se sedátkem pro seniory: brzdy a výběr | Zápraží';
  }
  if ( zaprazi_2_is_mobility_hub_page() ) {
    return 'Chodítka pro seniory: jak vybrat správný typ | Zápraží';
  }
  return $title;
}
add_filter( 'pre_get_document_title', 'zaprazi_2_front_title', 20 );

function zaprazi_2_wpseo_title( $title ) {
  if ( is_front_page() ) {
    return 'Zápraží: domácí poradce pro bezpečný a samostatný život doma';
  }
  if ( is_page( 'choditko-na-pojistovnu' ) ) {
    return 'Chodítko na pojišťovnu 2026: ePoukaz a postup | Zápraží';
  }
  if ( is_page( 'pujceni-choditka' ) ) {
    return 'Půjčení chodítka: cena, kauce a postup | Zápraží';
  }
  if ( zaprazi_2_is_bathroom_page() ) {
    return 'Pomůcky do koupelny pro seniory: WC, sprcha a vana | Zápraží';
  }
  if ( zaprazi_2_is_bed_page() ) {
    return 'Polohovací postel pro seniory: elektrická a jak vybrat | Zápraží';
  }
  if ( zaprazi_2_is_pressure_relief_mattress_page() ) {
    return 'Antidekubitní matrace na polohovací postel | Zápraží';
  }
  if ( zaprazi_2_is_one_step_ramp_page() ) {
    return 'Nájezdová rampa na jeden schod: délka a sklon | Zápraží';
  }
  if ( zaprazi_2_is_suction_grab_bar_page() ) {
    return 'Madlo do koupelny bez vrtání: přísavka nestačí? | Zápraží';
  }
  if ( zaprazi_2_is_wheelchair_car_guide() ) {
    return 'Invalidní vozík do auta: vejde se do kufru? | Zápraží';
  }
  if ( zaprazi_2_is_wheelchair_page() ) {
    return 'Invalidní vozík pro seniory: mechanický nebo elektrický | Zápraží';
  }
  if ( zaprazi_2_is_return_home_page() ) {
    return 'Návrat z nemocnice domů: co zařídit po propuštění | Zápraží';
  }
  if ( zaprazi_2_is_adl_page() ) {
    return 'Pomůcky pro sebeobsluhu seniorů: jak vybrat | Zápraží';
  }
  if ( zaprazi_2_is_compensatory_aids_page() ) {
    return 'Kompenzační pomůcky pro seniory: jak vybrat | Zápraží';
  }
  if ( zaprazi_2_is_safe_home_page() ) {
    return 'Jak upravit byt pro seniora a předcházet pádům | Zápraží';
  }
  if ( zaprazi_2_is_footwear_page() ) {
    return 'Obuv pro seniory: široké boty na suchý zip | Zápraží';
  }
  if ( zaprazi_2_is_toilet_riser_page() ) {
    return 'Nástavec na WC pro seniory: jak vybrat výšku a madla | Zápraží';
  }
  if ( zaprazi_2_is_shower_chair_page() ) {
    return 'Sprchovací židle pro seniory: jak vybrat rozměr a výšku | Zápraží';
  }
  if ( zaprazi_2_is_toilet_chair_page() ) {
    return 'Toaletní židle pro seniory: jak vybrat správný typ | Zápraží';
  }
  if ( zaprazi_2_is_toilet_support_page() ) {
    return 'Madlo k WC pro seniory: do zdi, nebo toaletní opora? | Zápraží';
  }
  if ( zaprazi_2_is_bath_transfer_page() ) {
    return 'Sedátko do vany pro seniory: sedačka, nebo transferová lavice? | Zápraží';
  }
  if ( zaprazi_2_is_indoor_walker_page() ) {
    return 'Chodítko do bytu pro seniory: čtyřbodové, nebo dvoukolové? | Zápraží';
  }
  if ( zaprazi_2_is_rollator_page() ) {
    return 'Rollátor se sedátkem pro seniory: brzdy a výběr | Zápraží';
  }
  if ( zaprazi_2_is_mobility_hub_page() ) {
    return 'Chodítka pro seniory: jak vybrat správný typ | Zápraží';
  }

  return str_replace( 'Rady a tipy pro Váš dům', 'Zápraží', $title );
}
add_filter( 'wpseo_title', 'zaprazi_2_wpseo_title', 20 );

function zaprazi_2_wpseo_description( $description ) {
  if ( is_front_page() ) {
    return 'Praktický domácí poradce pro chůzi, koupelnu a WC, polohovací postel, invalidní vozík, návrat z nemocnice a každodenní soběstačnost.';
  }
  if ( is_page( 'choditko-na-pojistovnu' ) ) {
    return 'Chodítko na pojišťovnu v roce 2026: jak řešit ePoukaz, u koho ověřit úhradu a doplatek a proč nekupovat pomůcku předem. Praktický postup.';
  }
  if ( is_page( 'pujceni-choditka' ) ) {
    return 'Půjčení chodítka či rollátoru: 11 příkladů sazeb, kalkulačka na 1, 3 a 6 měsíců, kauce, půjčovny podle města a porovnání nákladů s koupí.';
  }
  if ( zaprazi_2_is_bathroom_page() ) {
    return 'Jak vybrat pomůcky do koupelny pro seniory: nástavec na WC, madlo, sprchovací či toaletní židli a sedátko do vany podle přesunu, prostoru a stability.';
  }
  if ( zaprazi_2_is_bed_page() ) {
    return 'Jak vybrat elektrickou polohovací postel pro seniora podle účelu, přesunu, nosnosti a prostoru. Půjčení, koupě a pojišťovna zůstávají oddělené cesty.';
  }
  if ( zaprazi_2_is_pressure_relief_mattress_page() ) {
    return 'Antidekubitní matrace na polohovací postel: 3 modely, pěna a kompresor, rozměry, zatížení, kompatibilita zábran, pronájem a kontrolní seznam.';
  }
  if ( zaprazi_2_is_one_step_ramp_page() ) {
    return 'Nájezdová rampa na jeden schod: výpočet sklonu, 5 katalogových příkladů s cenami, nosností a půjčením. Co změřit a ověřit před nákupem.';
  }
  if ( zaprazi_2_is_suction_grab_bar_page() ) {
    return 'Přísavné madlo do koupelny bez vrtání: proč nestačí jako nosná opora, jak bezpečně řešit vstávání z WC či vany a co ověřit před koupí.';
  }
  if ( zaprazi_2_is_wheelchair_car_guide() ) {
    return 'Jak vybrat skládací invalidní vozík do kufru auta: měření otvoru, složené rozměry, hmotnost, bezpečné naložení a sedmibodový pracovní list.';
  }
  if ( zaprazi_2_is_wheelchair_page() ) {
    return 'Jak vybrat invalidní vozík pro seniora podle pohonu, šířky sedu, průchodů a nosnosti. Mechanický vs. elektrický, půjčení, koupě a pojišťovna.';
  }
  if ( zaprazi_2_is_return_home_page() ) {
    return 'Co zařídit před návratem z nemocnice domů: bezpečný vstup, přesuny, chůze, WC, postel, koupelna, pomůcky a návazná domácí péče.';
  }
  if ( zaprazi_2_is_adl_page() ) {
    return 'Jak vybrat pomůcky pro sebeobsluhu seniorů podle konkrétního úkonu: pití, stabilizace nádoby, jídlo jednou rukou a otevírání běžných obalů.';
  }
  if ( zaprazi_2_is_compensatory_aids_page() ) {
    return 'Praktický průvodce kompenzačními pomůckami pro seniory: chůze, koupelna a WC, postel, vozík, soběstačnost a rozdíl mezi koupí, půjčením a pojišťovnou.';
  }
  if ( zaprazi_2_is_safe_home_page() ) {
    return 'Jak upravit byt pro seniora a předcházet pádům doma: audit vstupu, trasy postel–WC, koupelny, osvětlení, překážek a vhodných pomůcek.';
  }
  if ( zaprazi_2_is_footwear_page() ) {
    return 'Jak vybrat obuv pro seniory: široké boty na suchý zip podle otevření, šířky, špičky a aktuální velikosti obou chodidel.';
  }
  if ( zaprazi_2_is_toilet_riser_page() ) {
    return 'Jak vybrat nástavec na WC pro seniora: výška zvýšení, madla, kompatibilita a nosnost. 4 cenové příklady a postup ověření úhrady.';
  }
  if ( zaprazi_2_is_shower_chair_page() ) {
    return 'Jak vybrat sprchovací židli pro seniora: rozměr sprchy, výška sedu, boční opory a nosnost. 4 cenové příklady, půjčení a bezpečný přesun.';
  }
  if ( zaprazi_2_is_toilet_chair_page() ) {
    return 'Jak vybrat toaletní židli pro seniora: statická židle u lůžka nebo 4v1 pro WC i sprchu. 4 modely s cenami, 3 půjčovny, rozměry a bezpečný přesun.';
  }
  if ( zaprazi_2_is_toilet_support_page() ) {
    return 'Madlo k WC nebo samostatná toaletní opora? Porovnejte 2 modely, rozměry, nosnost, kotvení a ceny. Poradce pomůže ověřit další bezpečný krok.';
  }
  if ( zaprazi_2_is_bath_transfer_page() ) {
    return 'Sedátko do vany nebo transferová lavice? Srovnání 2 modelů, šířka vany, nosnost, prostor vedle vany a praktická kontrola před výběrem.';
  }
  if ( zaprazi_2_is_indoor_walker_page() ) {
    return 'Jak vybrat chodítko do bytu pro seniora: čtyřbodové nebo dvoukolové? Srovnání BESCO WA17 a WA21, rozměry, orientační ceny a bezpečný výběr.';
  }
  if ( zaprazi_2_is_rollator_page() ) {
    return 'Rollátor se sedátkem pro seniory: kdy lze bezpečně odpočívat, jak vybrat brzdy a rozměry. MEYRA Ideal a Rollator 2: ceny a možnosti pořízení.';
  }
  if ( zaprazi_2_is_mobility_hub_page() ) {
    return 'Průvodce chodítky pro seniory: rozdíl mezi čtyřbodovým, dvoukolovým chodítkem a rollátorem, parametry před nákupem, půjčení a pojišťovna.';
  }
  return $description;
}
add_filter( 'wpseo_metadesc', 'zaprazi_2_wpseo_description', 20 );

function zaprazi_2_front_meta_fallback() {
  if ( ! is_front_page() || defined( 'WPSEO_VERSION' ) ) {
    return;
  }

  $description = 'Praktický domácí poradce pro chůzi, koupelnu a WC, polohovací postel, invalidní vozík, návrat z nemocnice a každodenní soběstačnost.';
  echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";

  $schema = array(
    '@context' => 'https://schema.org',
    '@type' => 'WebPage',
    'name' => 'Zápraží: domácí poradce pro bezpečný a samostatný život doma',
    'description' => $description,
    'url' => home_url( '/' ),
    'isPartOf' => array(
      '@type' => 'WebSite',
      'name' => 'Zápraží',
      'url' => home_url( '/' ),
    ),
  );

  echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'zaprazi_2_front_meta_fallback', 5 );

function zaprazi_2_front_faq_schema() {
  if ( ! is_front_page() ) {
    return;
  }

  $faq = array(
    array(
      'question' => 'Jaké chodítko pro seniora do bytu?',
      'answer'   => 'Nejdřív je potřeba řešit, kolik opory člověk potřebuje, zda zvládne chodítko lehce nadzvednout a jak široké jsou průchody doma. Zápraží proto nerozhoduje jen podle věku nebo označení „pro seniora“.',
    ),
    array(
      'question' => 'Jaké chodítko nebo rollátor na ven?',
      'answer'   => 'U venkovní větve je zásadní ovládání brzd a praktické parametry konkrétního rollátoru. Pokud člověk ruční brzdy bezpečně nezvládá, poradce brzděný rollátor automaticky nedoporučí.',
    ),
    array(
      'question' => 'Je lepší chodítko půjčit, nebo koupit?',
      'answer'   => 'Záleží hlavně na očekávané délce používání, ceně, dostupnosti půjčovny a servisu. U dočasné potřeby proto Zápraží porovnává půjčení s koupí místo automatického nákupu.',
    ),
    array(
      'question' => 'Hradí chodítko zdravotní pojišťovna?',
      'answer'   => 'Některé zdravotnické prostředky mohou mít úhradu při splnění podmínek a správném postupu. Zápraží ukazuje ověřovací cestu a zdroje, ale nepotvrzuje individuální nárok konkrétního člověka.',
    ),
  );

  $schema = array(
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(
      static function ( $item ) {
        return array(
          '@type'          => 'Question',
          'name'           => $item['question'],
          'acceptedAnswer' => array(
            '@type' => 'Answer',
            'text'  => $item['answer'],
          ),
        );
      },
      $faq
    ),
  );

  echo '<script type="application/ld+json" data-zaprazi-schema="faq">' .
    wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) .
    '</script>' . "\n";
}
add_action( 'wp_head', 'zaprazi_2_front_faq_schema', 6 );

function zaprazi_2_resource_faq_schema() {
  $faq = array();

  if ( zaprazi_2_is_insurance_walker_page() ) {
    $faq = array(
      array(
        'question' => 'Je každé chodítko hrazené pojišťovnou?',
        'answer'   => 'Ne. Rozhoduje konkrétní zdravotnický prostředek, jeho zařazení a úhradové podmínky. Nestačí, že se výrobek obecně jmenuje chodítko nebo rollátor.',
      ),
      array(
        'question' => 'Musím mít od roku 2026 papírový poukaz?',
        'answer'   => 'Standardně ne. Od 1. ledna 2026 je běžnou formou ePoukaz. Papírový poukaz zůstává jen pro stanovené výjimky.',
      ),
      array(
        'question' => 'Mohu chodítko s ePoukazem koupit v libovolném e-shopu?',
        'answer'   => 'Ne automaticky. Maloobchodní prodej a výdej prostředku na poukaz jsou odlišné cesty. Před objednáním ověřte, zda konkrétní výdejce ePoukaz pro daný prostředek zpracuje.',
      ),
      array(
        'question' => 'Je listopadová úhrada 3 408 Kč automatickým nárokem bez doplatku?',
        'answer'   => 'Ne. SÚKL v oficiálním listopadovém seznamu uvádí u IDEAL ROLLATOR 3061982, kód 5005963, úhradu 3 408 Kč. To ale nepotvrzuje individuální nárok ani konečný doplatek, možnost uplatnit ePoukaz u libovolného e-shopu nebo zaměnitelnost podobně pojmenovaných modelů. Po 30. 11. 2026 už jde o historický údaj.',
      ),
    );
  } elseif ( zaprazi_2_is_rental_walker_page() ) {
    $faq = array(
      array(
        'question' => 'Kolik stojí půjčení rollátoru na měsíc?',
        'answer'   => 'V ověřeném ceníku RehaKomp bylo 6. 10. 2026 čtyřkolové venkovní chodítko za 360 Kč měsíčně. MEYRA uváděla kategorii chodítek za 600 Kč měsíčně. Ceny a dostupnost se mohou změnit.',
      ),
      array(
        'question' => 'Platí se při půjčení chodítka kauce?',
        'answer'   => 'U ověřených příkladů RehaKomp i MEYRA byla vratná kauce 1 000 Kč. Vždy ověřte podmínky konkrétní půjčovny a modelu.',
      ),
      array(
        'question' => 'Vyplatí se půjčení po operaci?',
        'answer'   => 'Často může být praktické, pokud je potřeba dočasná. Nejdřív ale musí sedět typ pomůcky; cena pronájmu sama o sobě není důvod používat nevhodné chodítko.',
      ),
      array(
        'question' => 'Mohu si půjčit chodítko, než vyřídím ePoukaz?',
        'answer'   => 'Ano, půjčení může sloužit jako dočasná cesta. Podmínky konkrétní půjčovny a případný vztah půjčovného k následnému nákupu nebo výdeji se ale liší.',
      ),
    );
  } elseif ( zaprazi_2_is_bathroom_insurance_page() ) {
    $faq = array(
      array(
        'question' => 'Hradí pojišťovna sprchovací nebo toaletní židli?',
        'answer'   => 'Některé zdravotnické prostředky tohoto typu mohou být hrazené při splnění indikačních a úhradových podmínek. VZP tuto skupinu aktuálně popisuje, ale konkrétní výrobek musí být ověřen v aktuálním seznamu SÚKL a předpis podléhá schválení pojišťovny.',
      ),
      array(
        'question' => 'Mohu si koupit pomůcku a potom požádat pojišťovnu o proplacení?',
        'answer'   => 'Na takový postup se nespoléhejte. Hrazená cesta začíná správným předpisem, případným schválením a výdejem přes oprávněného výdejce; běžný maloobchodní nákup je jiná cesta.',
      ),
      array(
        'question' => 'Může pomůcku do koupelny předepsat praktický lékař?',
        'answer'   => 'U skupiny kompenzačních prostředků popsané VZP je praktický lékař mezi uvedenými odbornostmi. Přesto musí být splněny konkrétní podmínky a u této skupiny je vyžadováno schválení zdravotní pojišťovny.',
      ),
      array(
        'question' => 'Je nástavec na WC automaticky hrazený?',
        'answer'   => 'Ne. Zápraží neodvozuje úhradu jen z názvu kategorie. Pro konkrétní nástavec je potřeba ověřit přesný prostředek, jeho kód a aktuální úhradový záznam v seznamu SÚKL.',
      ),
    );
  } elseif ( zaprazi_2_is_return_home_page() ) {
    $faq = array(
      array(
        'question' => 'Co je potřeba zařídit před návratem z nemocnice domů?',
        'answer'   => 'Nejdřív ověřte bezpečný vstup do bytu nebo domu, přesun mezi postelí, židlí a WC, krátké domácí přesuny, použitelné WC a postel. Teprve potom řešte méně akutní vybavení a pohodlí.',
      ),
      array(
        'question' => 'Jaké pomůcky mohou být potřeba po propuštění z nemocnice?',
        'answer'   => 'Záleží na skutečné situaci doma. Může jít například o chodítko nebo rollátor, pomůcku k WC, sprchovací židli, polohovací postel nebo invalidní vozík. Každá z těchto kategorií má vlastní bezpečnostní a rozměrové podmínky.',
      ),
      array(
        'question' => 'Co musí fungovat první noc doma?',
        'answer'   => 'Člověk se musí bezpečně dostat dovnitř, zvládnout potřebné přesuny, použít WC a uložit se do postele. Pokud je některý z těchto kroků nevyřešený, má přednost před méně urgentními nákupy.',
      ),
      array(
        'question' => 'Kdy řešit domácí zdravotní péči?',
        'answer'   => 'Potřebu domácí zdravotní péče je vhodné projednat už během plánování propuštění. Národní zdravotnický informační portál uvádí, že nemocniční lékař ji může po hospitalizaci indikovat na 14 dní.',
      ),
      array(
        'question' => 'Je lepší pomůcku půjčit, koupit, nebo řešit přes pojišťovnu?',
        'answer'   => 'Záleží na délce používání, dostupnosti a konkrétním prostředku. Půjčovna, přímý nákup a cesta přes pojišťovnu jsou tři odlišné možnosti a Zápraží je neoznačuje automaticky za zaměnitelné.',
      ),
    );
  } elseif ( zaprazi_2_is_footwear_page() ) {
    $faq = array(
      array(
        'question' => 'Jak vybrat obuv pro seniora?',
        'answer'   => 'Začněte tím, jak snadno se musí bota otevřít a nazout. Potom řešte potřebnou šířku, otevřenou nebo uzavřenou špičku, ovladatelnost suchého zipu a velikost podle aktuálního změření obou chodidel.',
      ),
      array(
        'question' => 'Jsou boty na suchý zip pro seniory vždy nejlepší?',
        'answer'   => 'Ne vždy, ale často usnadní obouvání a dovolí upravit objem boty. Smysl dávají jen tehdy, když člověk zvládne pásek bezpečně otevřít a zapnout a konkrétní model odpovídá šířkou i velikostí.',
      ),
      array(
        'question' => 'Jak vybrat boty pro širokou nebo objemnější nohu?',
        'answer'   => 'Nespoléhejte jen na běžnou konfekční velikost. Sledujte šířku konkrétního modelu, velikost vstupního otvoru a možnost regulace přes nárt. Obě chodidla změřte a porovnejte s tabulkou výrobce.',
      ),
      array(
        'question' => 'Je lepší otevřená, nebo uzavřená špička?',
        'answer'   => 'Otevřená špička může usnadnit nazutí a nabídnout více prostoru. Uzavřená špička dává větší ochranu prstům. Volba proto závisí na praktickém používání, ne jen na vzhledu.',
      ),
      array(
        'question' => 'Kdy nestačí jen koupit širší botu?',
        'answer'   => 'Pokud se tvar nebo velikost chodidla rychle změnil, je přítomná rána, výrazná bolest nebo rychle vzniklý otok, Zápraží situaci nepovažuje jen za problém výběru obuvi a nedoporučuje řešit ji pouze nákupem širšího modelu.',
      ),
    );
  } elseif ( zaprazi_2_is_bathroom_page() ) {
    $faq = array(
      array(
        'question' => 'Jaké pomůcky do koupelny pro seniory dávají nejčastěji smysl?',
        'answer'   => 'Záleží na konkrétním problému. Nízké WC může řešit nástavec, chybějící oporu madlo nebo rám, delší stání ve sprše sprchovací židle, obtížnou cestu na WC toaletní židle a bezpečný přesun přes okraj vany sedačka nebo transferová lavice.',
      ),
      array(
        'question' => 'Jak vybrat pomůcku k WC pro seniora?',
        'answer'   => 'Nejdřív rozlište, zda je problém hlavně nízký sed, chybějící opora, nebo samotná cesta na toaletu. Potom ověřte přesun, rozměry, nosnost a podle typu pomůcky také bezpečné kotvení nebo stabilní podklad.',
      ),
      array(
        'question' => 'Je lepší sprchovací židle, nebo toaletní židle 4v1?',
        'answer'   => 'Sprchovací židle dává smysl, když je hlavní problém delší stání při hygieně. Multifunkční židle 4v1 může být praktičtější, když má jedna pomůcka sloužit i nad WC. Rozhodují rozměry, stabilní podklad, bezpečný přesun a nosnost.',
      ),
      array(
        'question' => 'Je do koupelny vždy lepší nástěnné madlo?',
        'answer'   => 'Ne. Pevné madlo má smysl jen tehdy, když lze bezpečně ověřit vhodný podklad a kotvení. Když to možné není, je potřeba zvažovat jiný typ opory, například stabilní toaletní rám.',
      ),
      array(
        'question' => 'Může být pomůcka do koupelny hrazená pojišťovnou?',
        'answer'   => 'Některé zdravotnické prostředky mohou mít hrazenou cestu, ale neplatí to automaticky pro každý maloobchodní výrobek. Je potřeba ověřit konkrétní prostředek, aktuální úhradové podmínky a způsob výdeje.',
      ),
    );
  } elseif ( zaprazi_2_is_bed_page() ) {
    $faq = array(
      array(
        'question' => 'Jak vybrat polohovací postel pro seniora?',
        'answer'   => 'Začněte tím, co má postel doma prakticky vyřešit: běžné elektrické polohování, snazší přístup pečující osoby, vyšší nosnost nebo náročnější péči na lůžku. Potom ověřte způsob přesunu, nosnost, prostor a teprve nakonec způsob pořízení.',
      ),
      array(
        'question' => 'Je vždy potřeba elektrická polohovací postel?',
        'answer'   => 'Ne. Pokud jde jen o pohodlnější vstávání, nemusí být specializované elektrické lůžko automaticky nejlepší řešení. Elektrická polohovací postel dává smysl tehdy, když je potřeba měnit výšku lůžka, polohu zad nebo nohou či usnadnit každodenní péči.',
      ),
      array(
        'question' => 'Jaké rozměry změřit před koupí polohovací postele?',
        'answer'   => 'Změřte místo v pokoji, nejužší dveře a chodby na trase dopravy i prostor kolem postele pro bezpečný přístup. Nestačí znát jen rozměr matrace; rozhoduje celkový půdorys konkrétního lůžka a reálná cesta pro montáž.',
      ),
      array(
        'question' => 'Jak ověřit nosnost polohovací postele?',
        'answer'   => 'Porovnejte technickou nosnost konkrétního modelu s reálnou potřebou a ponechte bezpečnou rezervu podle údajů výrobce. Přesnou hmotnost člověka do poradce Zápraží zadávat nemusíte.',
      ),
      array(
        'question' => 'Je lepší polohovací postel půjčit, koupit, nebo řešit přes pojišťovnu?',
        'answer'   => 'U dočasné nebo nejisté potřeby bývá rozumné nejdřív prověřit půjčení. U dlouhodobé potřeby má smysl před nákupem prověřit také pojišťovnu. Přímý nákup, půjčovna a hrazená cesta jsou tři odlišné způsoby pořízení.',
      ),
    );
  } elseif ( zaprazi_2_is_bed_acquisition_page() ) {
    $faq = array(
      array(
        'question' => 'Hradí pojišťovna polohovací postel?',
        'answer'   => 'Může, pokud jsou splněny podmínky pro konkrétního člověka a konkrétní zdravotnický prostředek. VZP popisuje předpis lékařem a předchozí schválení pojišťovnou. Zápraží individuální nárok nepotvrzuje.',
      ),
      array(
        'question' => 'Může polohovací postel předepsat praktický lékař?',
        'answer'   => 'VZP mezi uvedenými odbornostmi zmiňuje také praktického lékaře. Samotný předpis ale nestačí: u popsané cesty je potřeba předchozí schválení zdravotní pojišťovnou.',
      ),
      array(
        'question' => 'Kolik stojí půjčení elektrické polohovací postele?',
        'answer'   => 'Ve veřejných cenících ověřených 7. 10. 2026 jsme našli například 750 Kč za měsíc, 900 Kč za měsíc nebo 40 Kč za den. K ceně se může přidat kauce, doprava, montáž nebo jednorázový poplatek.',
      ),
      array(
        'question' => 'Je lepší postel půjčit, nebo koupit?',
        'answer'   => 'U krátkodobé nebo nejisté potřeby bývá rozumné nejdřív prověřit půjčení. U dlouhodobé potřeby má smysl nejdřív prověřit pojišťovnu a teprve potom porovnat přímý nákup. Vždy musí sedět technické parametry konkrétní postele.',
      ),
      array(
        'question' => 'Dostanu od pojišťovny novou postel?',
        'answer'   => 'Ne nutně. VZP popisuje možnost cirkulace, kdy postel zůstává ve vlastnictví pojišťovny a pojištěnci je zapůjčena; může proto jít i o repasované lůžko.',
      ),
    );
  } elseif ( zaprazi_2_is_wheelchair_page() ) {
    $faq = array(
      array(
        'question' => 'Jak vybrat invalidní vozík pro seniora?',
        'answer'   => 'Začněte tím, kdo bude vozík běžně pohánět. Potom ověřte šířku sedu, celkovou šířku v nejužších průchodech a technickou nosnost; u elektrického vozíku navíc bezpečné ovládání joysticku a místo pro nabíjení.',
      ),
      array(
        'question' => 'Je lepší mechanický, nebo elektrický invalidní vozík?',
        'answer'   => 'Mechanický vozík dává smysl, když ho bezpečně zvládne uživatel rukama nebo doprovod. Elektrický vozík je kandidát až po potvrzení bezpečného ovládání joysticku, prostoru pro manévrování a pravidelného nabíjení.',
      ),
      array(
        'question' => 'Jak poznat správnou šířku sedu a vozíku?',
        'answer'   => 'Šířka sedu musí vyhovovat konkrétnímu člověku a celková šířka vozíku musí projít nejužšími dveřmi a umožnit otočení v běžné trase doma. Rozměry proto změřte před objednávkou.',
      ),
      array(
        'question' => 'Je lepší invalidní vozík půjčit, koupit, nebo řešit přes pojišťovnu?',
        'answer'   => 'U krátkodobé potřeby často dává smysl nejdřív půjčovna. U dlouhodobé potřeby je vhodné prověřit pojišťovnu před přímým nákupem. Retail nákup a hrazená cesta jsou oddělené procesy.',
      ),
      array(
        'question' => 'Kdy Zápraží nedoporučí konkrétní vozík?',
        'answer'   => 'Konkrétní produkt neukazujeme, pokud není potvrzená šířka sedu, průchod nebo nosnost, při běžně fyzicky asistovaném přesunu a u elektrického vozíku také tehdy, když není potvrzené bezpečné ovládání nebo nabíjení.',
      ),
    );
  } elseif ( zaprazi_2_is_wheelchair_acquisition_page() ) {
    $faq = array(
      array(
        'question' => 'Hradí pojišťovna mechanický invalidní vozík?',
        'answer'   => 'Může, pokud jsou splněny zákonné indikační podmínky a schvalovací postup. VZP uvádí, že žádost často řeší praktický lékař nebo příslušný specialista. Zápraží individuální nárok nepotvrzuje.',
      ),
      array(
        'question' => 'Dostanu hrazený vozík do vlastnictví?',
        'answer'   => 'Ne nutně. VZP uvádí, že většina invalidních vozíků zůstává majetkem zdravotní pojišťovny a pacientovi je zapůjčena.',
      ),
      array(
        'question' => 'Kolik stojí půjčení mechanického invalidního vozíku?',
        'answer'   => 'Cena půjčení se liší podle lokality, typu vozíku a délky nájmu. Předem ověřte aktuální sazbu, kauci, dopravu a dostupnost.',
      ),
      array(
        'question' => 'Je elektrický vozík na pojišťovnu složitější?',
        'answer'   => 'Ano. VZP u žádosti o elektrický vozík uvádí další podklady včetně zaměřovacího protokolu s datem a podpisem pacienta a technika.',
      ),
      array(
        'question' => 'Mohu si nejdřív koupit vozík a potom chtít proplacení?',
        'answer'   => 'Na takový postup se nespoléhejte. Retail nákup a hrazená cesta přes předpis, schválení a výdej zdravotnického prostředku jsou odlišné procesy.',
      ),
    );
  } elseif ( zaprazi_2_is_toilet_riser_page() ) {
    $faq = array(
      array(
        'question' => 'Jak vysoký nástavec na WC vybrat?',
        'answer'   => 'Ne podle toho, který je nejvyšší. Výsledná výška musí umožnit bezpečné sednutí a vstávání a po zvýšení musí zůstat stabilní opora chodidel o podlahu.',
      ),
      array(
        'question' => 'Kdy má smysl nástavec s madly?',
        'answer'   => 'Když člověk přesedá bez fyzické pomoci druhé osoby, ale při sedání nebo vstávání potřebuje stabilní oporu rukama. Pokud je běžně potřeba zvedání nebo výrazné jištění druhou osobou, online poradce konkrétní nástavec nevybírá.',
      ),
      array(
        'question' => 'Pasuje nástavec na každý záchod?',
        'answer'   => 'Ne. Je potřeba ověřit tvar a rozměry konkrétní WC mísy i způsob upevnění. Nástavec musí po instalaci zůstat pevný a bez posunu.',
      ),
      array(
        'question' => 'Hradí nástavec na WC zdravotní pojišťovna?',
        'answer'   => 'Některé konkrétní zdravotnické prostředky hrazené být mohou, ale nelze to určit jen podle názvu kategorie. Před tvrzením o úhradě je potřeba ověřit přesný prostředek a aktuální záznam v seznamu SÚKL.',
      ),
    );
  } elseif ( zaprazi_2_is_shower_chair_page() ) {
    $faq = array(
      array(
        'question' => 'Jak vysoká má být sprchovací židle?',
        'answer'   => 'Výška má umožnit bezpečné sednutí a vstávání a zároveň stabilní oporu chodidel. Prakticky je důležitější správně nastavená výška než maximálně vysoký sed.',
      ),
      array(
        'question' => 'Jak změřit, zda se sprchovací židle vejde?',
        'answer'   => 'Měřte celkovou šířku a hloubku sprchového prostoru a ponechte místo pro bezpečné přesednutí. U ověřeného P2062 je celková šířka 55 cm a hloubka 48 cm.',
      ),
      array(
        'question' => 'Kdy online poradce konkrétní židli nedoporučí?',
        'answer'   => 'Když je potřeba fyzické zvedání nebo výrazné jištění druhou osobou, není potvrzen stabilní podklad, prostor nebo nosnost. V takovém případě je nejdřív potřeba bezpečný způsob přesunu a vhodný typ pomůcky.',
      ),
      array(
        'question' => 'Hradí sprchovací židli zdravotní pojišťovna?',
        'answer'   => 'Některé konkrétní zdravotnické prostředky tohoto typu mohou být hrazené, ale záleží na přesném prostředku, podmínkách a schválení. Běžný produkt z e-shopu není automaticky hrazený jen podle názvu kategorie.',
      ),
    );
  } elseif ( zaprazi_2_is_toilet_chair_page() ) {
    $faq = array(
      array(
        'question' => 'Kdy má smysl samostatná toaletní židle?',
        'answer'   => 'Když je hlavní problém obtížná cesta na běžné WC a člověk zvládne bezpečný přesun na stabilní židli bez fyzického zvedání druhou osobou.',
      ),
      array(
        'question' => 'Jaký je rozdíl mezi toaletní židlí a 4v1?',
        'answer'   => 'Statická toaletní židle řeší hlavně toaletu poblíž lůžka nebo místnosti. Židle 4v1 je navržená i pro další použití, například sprchování nebo umístění nad WC, takže je potřeba ověřit oba prostory.',
      ),
      array(
        'question' => 'Jak vysoká má být toaletní židle?',
        'answer'   => 'Tak, aby bylo sedání a vstávání stabilní a chodidla měla jistou oporu. U nastavitelných modelů vybírejte výšku podle konkrétního člověka a prostoru, ne podle maxima výrobku.',
      ),
      array(
        'question' => 'Hradí toaletní židli zdravotní pojišťovna?',
        'answer'   => 'Některé konkrétní zdravotnické prostředky tohoto typu hrazené být mohou, ale záleží na přesném prostředku, indikačních podmínkách, předpisu a případném schválení. Retail nákup není automaticky hrazená cesta.',
      ),
    );
  } elseif ( zaprazi_2_is_toilet_support_page() ) {
    $faq = array(
      array(
        'question' => 'Je lepší madlo do zdi, nebo toaletní opora?',
        'answer'   => 'Záleží hlavně na prostoru a bezpečném kotvení. Pokud je nosný podklad spolehlivě ověřený, může být pevné madlo jednoduché řešení. Pokud kotvení jisté není, dává větší smysl porovnat samostatnou toaletní oporu.',
      ),
      array(
        'question' => 'Jak vysoko umístit madlo k WC?',
        'answer'   => 'Výška a poloha musí odpovídat konkrétnímu úchopu při sedání a vstávání. Univerzální výška neexistuje; důležitější je bezpečný dosah a správné kotvení.',
      ),
      array(
        'question' => 'Stačí znát nosnost madla?',
        'answer'   => 'Ne. Deklarovaná nosnost výrobku neznamená automaticky stejnou nosnost montáže ve zdi. Je potřeba ověřit materiál podkladu, spojovací materiál a způsob instalace.',
      ),
      array(
        'question' => 'Kdy online poradce konkrétní oporu nedoporučí?',
        'answer'   => 'Pokud je při přesunu běžně potřeba fyzické zvedání druhou osobou nebo není ověřená potřebná nosnost. V takové situaci je nejdřív potřeba bezpečný postup přesunu a vhodný typ pomůcky.',
      ),
    );
  } elseif ( zaprazi_2_is_bath_transfer_page() ) {
    $faq = array(
      array(
        'question' => 'Jak změřit vanu pro sedátko?',
        'answer'   => 'U sedačky přes okraj vany změřte vnitřní vzdálenost mezi okraji vany a ověřte rozsah výrobku. U BESCO BS008 je ověřený rozsah 41–65 cm.',
      ),
      array(
        'question' => 'Kdy dává smysl transferová lavice přes vanu?',
        'answer'   => 'Když klasická sedačka na okraj vany rozměrově nepasuje, ale je dostatek prostoru pro konstrukci, která stojí částečně ve vaně a částečně na podlaze mimo vanu.',
      ),
      array(
        'question' => 'Kdy online poradce konkrétní sedátko nedoporučí?',
        'answer'   => 'Pokud člověk nezvládne bezpečně samostatný přesun přes okraj vany nebo je běžně potřeba fyzické zvedání druhou osobou. V takové situaci je nejdřív potřeba bezpečný postup přesunu.',
      ),
      array(
        'question' => 'Hradí sedátko do vany zdravotní pojišťovna?',
        'answer'   => 'Některé konkrétní koupelnové zdravotnické prostředky hrazené být mohou, ale retail produkt není automaticky hrazený. Úhrada se musí ověřit podle přesného prostředku a aktuálních podmínek.',
      ),
    );
  } elseif ( zaprazi_2_is_mobility_hub_page() ) {
    $faq = array(
      array('question'=>'Jaký je rozdíl mezi chodítkem a rollátorem?','answer'=>'Pevné nebo dvoukolové chodítko dává větší smysl hlavně doma a pro stabilnější oporu. Rollátor má čtyři kola a ruční brzdy a je určený pro plynulejší chůzi, často i venku.'),
      array('question'=>'Jaké chodítko je nejlepší do bytu?','answer'=>'Neexistuje jeden univerzální model. Rozhoduje potřebná opora, schopnost rám nadzvednout nebo posouvat a šířka dveří a průchodů.'),
      array('question'=>'Kdy dává smysl rollátor se sedátkem?','answer'=>'Pokud člověk zvládá ruční brzdy a při delší chůzi potřebuje odpočívat. Při usedání musí být brzdy podle návodu bezpečně zajištěné.'),
      array('question'=>'Hradí chodítko zdravotní pojišťovna?','answer'=>'Některé konkrétní prostředky mohou být hrazené při splnění podmínek. Nestačí ale jen název kategorie; je potřeba řešit konkrétní prostředek, předpis a správnou cestu výdeje.'),
      array('question'=>'Je lepší chodítko půjčit, nebo koupit?','answer'=>'U krátkodobé nebo nejisté potřeby může být výhodnější půjčení. U dlouhodobé potřeby je rozumné před nákupem prověřit také pojišťovnu.'),
    );
  } elseif ( zaprazi_2_is_indoor_walker_page() ) {
    $faq = array(
      array('question'=>'Jaké chodítko je vhodnější do bytu?','answer'=>'Záleží hlavně na tom, zda člověk potřebuje stabilní oporu a zvládne chodítko při kroku lehce nadzvednout. Pokud ne, může být praktičtější dvoukolové provedení.'),
      array('question'=>'Kolik místa chodítko potřebuje?','answer'=>'WA17 má celkovou šířku 59 cm a WA21 60 cm. Před nákupem proto změřte nejužší dveře a průchody v místě použití.'),
      array('question'=>'Je lehčí chodítko automaticky lepší?','answer'=>'Ne. Nižší hmotnost usnadňuje manipulaci, ale typ chodítka musí odpovídat způsobu chůze a potřebné opoře.'),
      array('question'=>'Kdy online poradce konkrétní chodítko nedoporučí?','answer'=>'Pokud člověk při chůzi běžně potřebuje fyzickou pomoc druhé osoby nebo není jasné, jak velkou oporu skutečně potřebuje.'),
    );
  } elseif ( zaprazi_2_is_rollator_page() ) {
    $faq = array(
      array('question'=>'Jak poznat, že je rollátor vhodnější než chodítko bez brzd?','answer'=>'Rollátor je určený pro plynulejší pohyb po kolečkách a typicky pro použití venku nebo doma i venku. Podmínkou je bezpečné ovládání ručních brzd.'),
      array('question'=>'Musí mít rollátor sedátko?','answer'=>'Nemusí, ale sedátko je praktické pro člověka, který při delší chůzi potřebuje odpočívat. Při usedání musí být brzdy podle návodu bezpečně zajištěné.'),
      array('question'=>'Hradí rollátor zdravotní pojišťovna?','answer'=>'Některé konkrétní modely ano. MEYRA aktuálně uvádí u modelu Ideal Rollator kód ZP 07-5005963 a plnou úhradu. Individuální nárok a správný postup je ale potřeba ověřit před nákupem.'),
      array('question'=>'Kdy online poradce rollátor nedoporučí?','answer'=>'Pokud člověk nezvládá ruční brzdy nebo při chůzi běžně potřebuje fyzickou pomoc druhé osoby.'),
    );
  } elseif ( zaprazi_2_is_adl_page() ) {
    $faq = array(
      array(
        'question' => 'Jak vybrat pomůcku pro soběstačnost seniora?',
        'answer'   => 'Začněte konkrétní činností, která je obtížná: pití, stabilizace nádoby, jídlo jednou rukou nebo otevírání běžného obalu. Zápraží nevybírá podle věku nebo diagnózy, ale podle praktického úkonu a ověřitelných podmínek použití.',
      ),
      array(
        'question' => 'Co může pomoci při jídle jednou rukou?',
        'answer'   => 'Pokud je hlavní problém opravdu obsluha jídla jednou rukou, může dávat smysl stabilní multifunkční podnos. Před nákupem je potřeba ověřit pracovní plochu a zda pomůcka řeší konkrétní činnost, která doma omezuje samostatnost.',
      ),
      array(
        'question' => 'Co dělat, když se člověk při pití zakuckává nebo má problém polykat?',
        'answer'   => 'To už není běžný problém s úchopem nádoby. Zápraží v této větvi konkrétní produkt nedoporučí. Poruchu polykání je potřeba odborně posoudit; NZIP uvádí, že příčiny dysfagie má objasnit lékař.',
      ),
      array(
        'question' => 'Existuje pomůcka na otevírání lahví a obalů při slabším úchopu?',
        'answer'   => 'Ano, existují multifunkční otevírací pomůcky pro běžné uzávěry, jazýčky plechovek, zipy a obaly. Zápraží tuto větev používá pouze pro praktický úkon otevírání a neposkytuje rady k výběru, dávkování ani bezpečnosti léků.',
      ),
      array(
        'question' => 'Jaké pomůcky pro sebeobsluhu seniorů existují?',
        'answer'   => 'Patří sem například pomůcky pro pití, stabilizaci nádob, přípravu jídla jednou rukou, otevírání běžných obalů, oblékání, obouvání nebo podávání předmětů. Zápraží v této stránce řeší jen úzkou část kolem pití, jídla a otevírání a ostatní potřeby směruje do samostatných cest.',
      ),
    );
  } elseif ( zaprazi_2_is_compensatory_aids_page() ) {
    $faq = array(
      array(
        'question' => 'Co jsou kompenzační pomůcky pro seniory?',
        'answer'   => 'Jsou to pomůcky, které pomáhají podpořit omezenou schopnost zvládat konkrétní každodenní činnost, například chůzi, přesun, hygienu, sezení, ležení nebo sebeobsluhu. Prakticky je důležitější konkrétní problém než samotný název kategorie.',
      ),
      array(
        'question' => 'Jak vybrat správnou kompenzační pomůcku?',
        'answer'   => 'Začněte konkrétním úkonem, prostředím a rozměry. Teprve potom vybírejte typ pomůcky a konkrétní výrobek. Zápraží proto nejprve rozděluje situaci a až následně vede k vhodnému dalšímu kroku.',
      ),
      array(
        'question' => 'Hradí kompenzační pomůcky zdravotní pojišťovna?',
        'answer'   => 'Některé ano, ale ne automaticky. Záleží na konkrétním zdravotnickém prostředku, indikačních a úhradových podmínkách, předpisu a někdy i předchozím schválení pojišťovny. Maloobchodní produkt nelze považovat za hrazený jen podle názvu kategorie.',
      ),
      array(
        'question' => 'Znamená ePoukaz automaticky, že pomůcku pojišťovna zaplatí?',
        'answer'   => 'Ne. SÚKL uvádí, že zavedení ePoukazu nemá vliv na výši cen ani úhrad. ePoukaz je způsob elektronického předpisu a výdeje, nikoli automatické potvrzení nároku na úhradu.',
      ),
      array(
        'question' => 'Je lepší pomůcku půjčit, nebo koupit?',
        'answer'   => 'U krátkodobé nebo nejisté potřeby může být půjčení praktičtější. U dlouhodobé potřeby je rozumné nejdřív prověřit pojišťovnu a pak porovnat přímý nákup. Vždy ale musí sedět typ a technické parametry pomůcky.',
      ),
    );
  } elseif ( zaprazi_2_is_safe_home_page() ) {
    $faq = array(
      array(
        'question' => 'Co upravit v bytě pro seniora jako první?',
        'answer'   => 'Začněte trasami, které používá denně: vstup, postel k WC a koupelna. Odstraňte překážky na zemi, ověřte osvětlení a sledujte, kde se člověk přidržuje nábytku nebo potřebuje pomoc.',
      ),
      array(
        'question' => 'Jak předcházet pádům seniorů doma?',
        'answer'   => 'NZIP doporučuje mimo jiné odstranit překážky a volné kabely, použít protiskluzové prvky v koupelně, zajistit dostatečné osvětlení a podle potřeby používat vhodnou pomůcku při chůzi.',
      ),
      array(
        'question' => 'Je lepší přidat madla, nebo koupit chodítko?',
        'answer'   => 'Řeší jiný problém. Madlo pomáhá v konkrétním místě, zatímco chodítko poskytuje oporu při pohybu. Nejprve zjistěte, kdy a kde člověk oporu skutečně potřebuje.',
      ),
      array(
        'question' => 'Kdy má smysl polohovací postel?',
        'answer'   => 'Pokud je problém s bezpečným vstáváním, polohováním nebo péčí u lůžka, má smysl prověřit technické požadavky a způsob pořízení. Samotný věk není důvodem pro výběr polohovací postele.',
      ),
      array(
        'question' => 'Co řešit před návratem seniora z nemocnice?',
        'answer'   => 'Nejdřív bezpečný vstup, přesun, toaletu, postel a návaznou péči. Zápraží má pro první noc doma samostatný plán, aby rodina nezačínala náhodným nákupním seznamem.',
      ),
    );
  }

  if ( ! $faq ) {
    return;
  }

  $schema = array(
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(
      static function ( $item ) {
        return array(
          '@type'          => 'Question',
          'name'           => $item['question'],
          'acceptedAnswer' => array(
            '@type' => 'Answer',
            'text'  => $item['answer'],
          ),
        );
      },
      $faq
    ),
  );

  echo '<script type="application/ld+json" data-zaprazi-schema="resource-faq">' .
    wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) .
    '</script>' . "\n";
}
add_action( 'wp_head', 'zaprazi_2_resource_faq_schema', 7 );


function zaprazi_2_is_broken_legacy_external_url( $url ) {
  $decoded = html_entity_decode( (string) $url, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
  $decoded = rawurldecode( $decoded );
  return false !== stripos( $decoded, 'nazev-webu-affilbox' );
}

function zaprazi_2_guard_legacy_loop_external_cta( $html, $product, $args ) {
  if ( ! is_a( $product, 'WC_Product_External' ) ) {
    return $html;
  }

  if ( ! zaprazi_2_is_broken_legacy_external_url( $product->get_product_url() ) ) {
    return $html;
  }

  return '<span class="button zp-legacy-offer-unverified" aria-disabled="true">Původní nabídka se ověřuje</span>';
}
add_filter( 'woocommerce_loop_add_to_cart_link', 'zaprazi_2_guard_legacy_loop_external_cta', 20, 3 );


function zaprazi_2_wpseo_schema_website( $data ) {
  if ( is_array( $data ) ) {
    $data['name'] = 'Zápraží';
    $data['description'] = 'Bezpečně a samostatně doma.';
  }
  return $data;
}
add_filter( 'wpseo_schema_website', 'zaprazi_2_wpseo_schema_website', 20 );

function zaprazi_2_wpseo_og_site_name( $name ) {
  return 'Zápraží';
}
add_filter( 'wpseo_opengraph_site_name', 'zaprazi_2_wpseo_og_site_name', 20 );


/**
 * Legacy posts were imported with generated whole HTML documents appended to
 * otherwise useful post_content. Clean only at render time; never mutate storage.
 */
function zaprazi_2_sanitize_legacy_document_markup( $content ) {
  if ( is_admin() || ! is_singular( 'post' ) ) {
    return $content;
  }

  if (
    false === stripos( $content, '<!doctype' ) &&
    false === stripos( $content, '<html' ) &&
    false === stripos( $content, '<head' ) &&
    false === stripos( $content, '<body' )
  ) {
    return $content;
  }

  // Preserve both canary posts in full so the guarded late renderer can
  // clean document wrappers without losing all content after the first DOCTYPE.
  if ( zaprazi_2_legacy_document_repair_active() ) {
    return $content;
  }

  $original = $content;
  $doctype_position = stripos( $content, '<!doctype html' );

  if ( false !== $doctype_position && $doctype_position > 0 ) {
    $prefix = substr( $content, 0, $doctype_position );
    $tail = substr( $content, $doctype_position );

    $looks_like_appended_document =
      false !== stripos( $tail, '<html' ) &&
      false !== stripos( $tail, '<head' ) &&
      false !== stripos( $tail, '<body' );

    $prefix_text = trim( wp_strip_all_tags( $prefix ) );

    if ( $looks_like_appended_document && strlen( $prefix_text ) >= 40 ) {
      return rtrim( $prefix );
    }
  }

  $content = preg_replace( '/<!doctype\b[^>]*>/i', '', $content );
  $content = preg_replace( '/<head\b[^>]*>.*?<\/head\s*>/is', '', $content );
  $content = preg_replace( '/<\/?html\b[^>]*>/i', '', $content );
  $content = preg_replace( '/<\/?body\b[^>]*>/i', '', $content );

  return null === $content ? $original : $content;
}
add_filter( 'the_content', 'zaprazi_2_sanitize_legacy_document_markup', 3 );


/**
 * Create high-intent Zápraží resource pages once, without overwriting existing content.
 */
function zaprazi_2_ensure_resource_pages() {
  if ( '1' === get_option( 'zaprazi_resource_pages_v21' ) ) {
    return;
  }

  $pages = array(
    'choditko-na-pojistovnu' => array(
      'title'    => 'Chodítko na pojišťovnu 2026: ePoukaz, úhrada a postup',
      'excerpt'  => 'Jak v roce 2026 funguje ePoukaz na chodítko, co skutečně znamená úhrada a jak postupovat před nákupem.',
      'template' => 'page-choditko-na-pojistovnu.php',
    ),
    'pujceni-choditka' => array(
      'title'    => 'Půjčení chodítka a rollátoru 2026: ceny, kauce a kdy se vyplatí',
      'excerpt'  => 'Aktuální příklady cen pronájmu chodítek, kauce, doprava a praktické rozhodnutí, kdy půjčit a kdy raději koupit.',
      'template' => 'page-pujceni-choditka.php',
    ),
    'ochrana-soukromi' => array(
      'title'    => 'Ochrana soukromí a měření návštěvnosti',
      'excerpt'  => 'Jak Zápraží pracuje s odpověďmi z poradce, volitelným Google Analytics a nastavením souhlasu.',
      'template' => 'page-ochrana-soukromi.php',
    ),
    'koupelna-a-wc' => array(
      'title'    => 'Koupelna a WC: bezpečnější řešení doma',
      'excerpt'  => 'Praktický poradce pro zvýšení WC, opory, toaletní a sprchovací židle a bezpečné rozhodnutí mezi koupí, půjčením a hrazenou alternativou.',
      'template' => 'page-koupelna-a-wc.php',
    ),
    'pomucky-do-koupelny-na-pojistovnu' => array(
      'title'    => 'Pomůcky do koupelny a na WC na pojišťovnu 2026',
      'excerpt'  => 'Které koupelnové a toaletní pomůcky mohou být hrazené, kdy je potřeba schválení pojišťovny a jak ověřit aktuální seznam SÚKL.',
      'template' => 'page-pomucky-do-koupelny-na-pojistovnu.php',
    ),
    'polohovaci-postel' => array(
      'title'    => 'Polohovací postel: koupit, půjčit nebo řešit pojišťovnu',
      'excerpt'  => 'Praktický poradce pro výběr elektrické polohovací postele a rozhodnutí mezi koupí, půjčením a prověřením úhrady.',
      'template' => 'page-polohovaci-postel.php',
    ),
    'polohovaci-postel-na-pojistovnu' => array(
      'title'    => 'Polohovací postel na pojišťovnu 2026: půjčit, koupit nebo řešit úhradu',
      'excerpt'  => 'Praktické porovnání pojišťovny, půjčovny a přímého nákupu polohovací postele včetně aktuálních příkladů cen.',
      'template' => 'page-polohovaci-postel-na-pojistovnu.php',
    ),
    'invalidni-vozik' => array(
      'title'    => 'Invalidní vozík pro seniory: jak vybrat vhodný typ',
      'excerpt'  => 'Praktický poradce pro mechanický nebo elektrický invalidní vozík podle způsobu pohonu, rozměrů, nosnosti a způsobu pořízení.',
      'template' => 'page-invalidni-vozik.php',
    ),
    'invalidni-vozik-na-pojistovnu' => array(
      'title'    => 'Invalidní vozík na pojišťovnu 2026: půjčit, koupit nebo řešit úhradu',
      'excerpt'  => 'Praktické porovnání pojišťovny, půjčovny a přímého nákupu mechanického nebo elektrického invalidního vozíku.',
      'template' => 'page-invalidni-vozik-na-pojistovnu.php',
    ),
    'navrat-z-nemocnice' => array(
      'title'    => 'Návrat z nemocnice domů: co připravit první noc',
      'excerpt'  => 'Praktický plán bezpečného návratu domů: vstup, přesuny, chůze, WC, postel, koupelna a návazná domácí péče.',
      'template' => 'page-navrat-z-nemocnice.php',
    ),
    'sobestacnost' => array(
      'title'    => 'Pomůcky pro soběstačnost: pití a jídlo jednou rukou',
      'excerpt'  => 'Praktický poradce pro samostatné pití, stabilizaci nádoby a přípravu jednoduchého jídla jednou rukou.',
      'template' => 'page-sobestacnost.php',
    ),
    'kompenzacni-pomucky-pro-seniory' => array(
      'title'    => 'Kompenzační pomůcky pro seniory: jak vybrat podle situace',
      'excerpt'  => 'Praktický rozcestník pro chůzi, koupelnu a WC, polohovací postel, invalidní vozík, návrat z nemocnice a každodenní soběstačnost.',
      'template' => 'page-kompenzacni-pomucky-pro-seniory.php',
    ),
    'bezpecny-byt-pro-seniora' => array(
      'title'    => 'Jak upravit byt pro seniora: bezpečný domov krok za krokem',
      'excerpt'  => 'Praktický audit vstupu, cesty z postele na WC, koupelny, osvětlení, překážek a návazných pomůcek.',
      'template' => 'page-bezpecny-byt-pro-seniora.php',
    ),
    'obuv-pro-seniory' => array(
      'title'    => 'Boty pro seniory na suchý zip: jak vybrat širší a snadno obouvatelnou obuv',
      'excerpt'  => 'Praktický poradce podle otevření boty, šířky, špičky, ovládání suchého zipu a změřené velikosti.',
      'template' => 'page-obuv-pro-seniory.php',
    ),
    'nastavec-na-wc-pro-seniory' => array(
      'title'    => 'Nástavec na WC pro seniory: jak vybrat výšku a madla',
      'excerpt'  => 'Praktický poradce pro výběr nástavce podle přesunu, kompatibility WC, výsledné výšky, nosnosti a potřeby madel.',
      'template' => 'page-nastavec-na-wc-pro-seniory.php',
    ),
    'sprchovaci-zidle-pro-seniory' => array(
      'title'    => 'Sprchovací židle pro seniory: jak vybrat rozměr a výšku',
      'excerpt'  => 'Praktický poradce podle bezpečného přesunu, stabilního podkladu, prostoru, výšky sedu a nosnosti.',
      'template' => 'page-sprchovaci-zidle-pro-seniory.php',
    ),
    'toaletni-zidle-pro-seniory' => array(
      'title'    => 'Toaletní židle pro seniory: statická, nebo 4v1?',
      'excerpt'  => 'Praktický poradce pro rozdíl mezi samostatnou toaletní židlí a 4v1 řešením podle přesunu, prostoru, podkladu a nosnosti.',
      'template' => 'page-toaletni-zidle-pro-seniory.php',
    ),
    'madlo-k-wc-pro-seniory' => array(
      'title'    => 'Madlo k WC pro seniory: pevné do zdi, nebo toaletní opora?',
      'excerpt'  => 'Praktický poradce podle bezpečného kotvení, prostoru, způsobu úchopu a nosnosti konkrétní pomůcky.',
      'template' => 'page-madlo-k-wc-pro-seniory.php',
    ),
    'sedatko-do-vany-pro-seniory' => array(
      'title'    => 'Sedátko do vany pro seniory: sedačka, nebo transferová lavice?',
      'excerpt'  => 'Praktický poradce podle samostatnosti přesunu, šířky vany, prostoru pro transferovou konstrukci a nosnosti.',
      'template' => 'page-sedatko-do-vany-pro-seniory.php',
    ),
    'choditko-do-bytu-pro-seniory' => array(
      'title'    => 'Chodítko do bytu pro seniory: čtyřbodové, nebo dvoukolové?',
      'excerpt'  => 'Praktický poradce podle potřebné opory, schopnosti chodítko nadzvednout, šířky průchodů a manipulace.',
      'template' => 'page-choditko-do-bytu-pro-seniory.php',
    ),
    'rollator-pro-seniory' => array(
      'title'    => 'Rollátor pro seniory: jak vybrat čtyřkolové chodítko',
      'excerpt'  => 'Praktický poradce podle bezpečného ovládání brzd, výšky, šířky, nosnosti, sedátka a převozu.',
      'template' => 'page-rollator-pro-seniory.php',
    ),
    'choditka-pro-seniory' => array(
      'title'    => 'Chodítka pro seniory: jak vybrat správný typ doma i venku',
      'excerpt'  => 'Průvodce čtyřbodovým, dvoukolovým chodítkem a rollátorem včetně parametrů, půjčení a pojišťovny.',
      'template' => 'page-choditka-pro-seniory.php',
    ),
  );

  $all_ready = true;

  foreach ( $pages as $slug => $page ) {
    $existing = get_page_by_path( $slug, OBJECT, 'page' );

    if ( $existing ) {
      continue;
    }

    $page_id = wp_insert_post(
      array(
        'post_type'    => 'page',
        'post_status'  => 'publish',
        'post_title'   => $page['title'],
        'post_name'    => $slug,
        'post_content' => '',
        'post_excerpt' => $page['excerpt'],
        'meta_input'   => array(
          '_wp_page_template' => $page['template'],
        ),
      ),
      true
    );

    if ( is_wp_error( $page_id ) || ! $page_id ) {
      $all_ready = false;
    }
  }

  if ( $all_ready ) {
    update_option( 'zaprazi_resource_pages_v21', '1', false );
  }
}
add_action( 'init', 'zaprazi_2_ensure_resource_pages', 30 );

/**
 * Non-destructive publication of the editorial-methodology page.
 * Never overwrite an existing WordPress page at this slug.
 */
function zaprazi_2_ensure_methodology_page() {
  if ( '1' === get_option( 'zaprazi_methodology_page_v1' ) ) {
    return;
  }

  $existing = get_page_by_path( 'jak-vznika-doporuceni', OBJECT, 'page' );
  if ( $existing ) {
    if ( 'page-jak-vznika-doporuceni.php' === get_post_meta( $existing->ID, '_wp_page_template', true ) ) {
      update_option( 'zaprazi_methodology_page_v1', '1', false );
    }
    return;
  }

  $created = wp_insert_post(
    array(
      'post_type'    => 'page',
      'post_status'  => 'publish',
      'post_title'   => 'Jak vzniká doporučení v Zápraží',
      'post_name'    => 'jak-vznika-doporuceni',
      'post_content' => '',
      'post_excerpt' => 'Transparentní metodika, zdroje informací, hranice poradce a informace o odborné revizi.',
      'meta_input'   => array(
        '_wp_page_template' => 'page-jak-vznika-doporuceni.php',
      ),
    ),
    true
  );

  if ( ! is_wp_error( $created ) && $created ) {
    update_option( 'zaprazi_methodology_page_v1', '1', false );
  }
}
add_action( 'init', 'zaprazi_2_ensure_methodology_page', 31 );

/**
 * A separate editorial-intent page: practical questions for hospital staff
 * BEFORE discharge, rather than a duplicate of the first-night home Advisor.
 * Create once, do not overwrite older WordPress page content or URLs.
 */
function zaprazi_2_ensure_discharge_questions_page() {
  if ( '1' === get_option( 'zaprazi_discharge_questions_v1' ) ) {
    return;
  }

  $slug = 'otazky-pred-propustenim-z-nemocnice';
  $existing = get_page_by_path( $slug, OBJECT, 'page' );
  if ( $existing ) {
    // Never repurpose/overwrite existing page content via automatic deployment.
    return;
  }

  $created = wp_insert_post(
    array(
      'post_type'    => 'page',
      'post_status'  => 'publish',
      'post_title'   => 'Na co se zeptat před propuštěním z nemocnice: otázky pro rodinu',
      'post_name'    => $slug,
      'post_content' => '',
      'post_excerpt' => 'Praktické otázky na propouštěcí zprávu, domácí péči, dopravu a první den doma. Ověřené české zdroje a návazný plán návratu.',
      'meta_input'   => array(
        '_wp_page_template' => 'page-otazky-pred-propustenim-z-nemocnice.php',
      ),
    ),
    true
  );
  if ( ! is_wp_error( $created ) && $created ) {
    update_option( 'zaprazi_discharge_questions_v1', '1', false );
  }
}
add_action( 'init', 'zaprazi_2_ensure_discharge_questions_page', 32 );

/**
 * A narrow editorial page on the night-time route bed -> toilet, not another
 * generic 'safe home' or post-discharge landing page.
 * Create only if the canonical slug is unused; never edit legacy pages.
 */
// Idempotent publication: never rewrite or replace an existing legacy page.
function zaprazi_2_ensure_walker_measurements_page() {
  if ( '1' === get_option( 'zaprazi_walker_measurements_page_v1' ) ) {
    return;
  }
  $slug = 'co-zmerit-pred-vyberem-choditka';
  if ( get_page_by_path( $slug, OBJECT, 'page' ) ) {
    return;
  }
  $created = wp_insert_post(
    array(
      'post_type'    => 'page',
      'post_status'  => 'publish',
      'post_title'   => 'Co změřit před výběrem chodítka nebo rollátoru',
      'post_name'    => $slug,
      'post_content' => '',
      'post_excerpt' => 'Sedm praktických kontrol před výběrem chodítka: výška madel, průchody, podlaha, brzdy, sed, nosnost a převoz.',
      'meta_input'   => array(
        '_wp_page_template' => 'page-co-zmerit-pred-vyberem-choditka.php',
      ),
    ),
    true
  );
  if ( ! is_wp_error( $created ) && $created ) {
    update_option( 'zaprazi_walker_measurements_page_v1', '1', false );
  }
}
add_action( 'init', 'zaprazi_2_ensure_walker_measurements_page', 34 );

function zaprazi_2_is_walker_measurements_page() {
  return is_page( 'co-zmerit-pred-vyberem-choditka' );
}

/**
 * New, source-backed, noncommercial footwear measuring guide. It must not
 * overwrite an existing WordPress page or migrate an unrelated legacy URL.
 */
function zaprazi_2_ensure_footwear_measurement_page() {
  if ( '1' === get_option( 'zaprazi_footwear_measurement_page_v1' ) ) {
    return;
  }
  $slug = 'jak-zmerit-chodidlo-pro-vyber-obuvi';
  if ( get_page_by_path( $slug, OBJECT, 'page' ) ) {
    return;
  }
  $created = wp_insert_post(
    array(
      'post_type'    => 'page',
      'post_status'  => 'publish',
      'post_title'   => 'Jak změřit chodidlo před výběrem obuvi pro seniora',
      'post_name'    => $slug,
      'post_content' => '',
      'post_excerpt' => 'Šest bezpečných kroků: změřte délku a šířku obou chodidel, vyberte správnou velikost podle tabulky modelu a vraťte se k poradci.',
      'meta_input'   => array(
        '_wp_page_template' => 'page-jak-zmerit-chodidlo-pro-vyber-obuvi.php',
      ),
    ),
    true
  );
  if ( ! is_wp_error( $created ) && $created ) {
    update_option( 'zaprazi_footwear_measurement_page_v1', '1', false );
  }
}
add_action( 'init', 'zaprazi_2_ensure_footwear_measurement_page', 35 );

function zaprazi_2_is_footwear_measurement_page() {
  return is_page( 'jak-zmerit-chodidlo-pro-vyber-obuvi' );
}

/**
 * Standalone physical-doorway guide; never overwrite a pre-existing CMS URL.
 * New page has a different problem intent from the wheelchair type advisor.
 */
/** Create the focused car-boot guide once, without changing any existing content. */
/** Non-destructively publish the specialized one-step ramp SEO guide. */
/** Seed a detailed bed-mattress safety guide only when its slug does not exist. */
function zaprazi_2_ensure_pressure_relief_mattress_page() {
  if ( '1' === get_option( 'zaprazi_pressure_relief_mattress_page_v1' ) ) {
    return;
  }
  $slug = 'antidekubitni-matrace-na-polohovaci-postel';
  if ( get_page_by_path( $slug, OBJECT, 'page' ) ) {
    return;
  }
  $created = wp_insert_post(
    array(
      'post_type' => 'page',
      'post_status' => 'publish',
      'post_name' => $slug,
      'post_title' => 'Antidekubitní matrace na polohovací postel: jaký typ a jak ověřit bezpečnost',
      'post_content' => '',
      'post_excerpt' => 'Pěnová či vzduchová antidekubitní matrace: odborná vhodnost, rozměry, výška, kompatibilita zábran a pracovní list před výběrem.',
      'meta_input' => array( '_wp_page_template' => 'page-antidekubitni-matrace-na-polohovaci-postel.php' ),
    ), true
  );
  if ( ! is_wp_error( $created ) && $created ) {
    update_option( 'zaprazi_pressure_relief_mattress_page_v1', '1', false );
  }
}
add_action( 'init', 'zaprazi_2_ensure_pressure_relief_mattress_page', 49 );
function zaprazi_2_is_pressure_relief_mattress_page() {
  return is_page( 'antidekubitni-matrace-na-polohovaci-postel' );
}

/** Idempotent, non-destructive publication of the bed hair-washing guide. */
/** Publish a narrow dressing decision guide only if its slug does not exist. */
/** Publish the bedbound hygiene guide only when the path does not already exist. */
function zaprazi_2_ensure_bedbound_hygiene_page() {
  if ( '1' === get_option( 'zaprazi_bedbound_hygiene_page_v1' ) ) return;
  $slug = 'hygiena-leziciho-seniora-doma';
  if ( get_page_by_path( $slug, OBJECT, 'page' ) ) return;
  $created = wp_insert_post(
    array(
      'post_type' => 'page',
      'post_status' => 'publish',
      'post_name' => $slug,
      'post_title' => 'Hygiena ležícího seniora doma: postup, bezpečnost a pomůcky',
      'post_content' => '',
      'post_excerpt' => 'Jak zvládnout běžnou hygienu člověka na lůžku? Rozhodnutí podle situace, sedm kroků, osm kontrol, ochrana kůže a vhodné pomůcky.',
      'meta_input' => array( '_wp_page_template' => 'page-hygiena-leziciho-seniora-doma.php' ),
    ), true
  );
  if ( ! is_wp_error( $created ) && $created ) update_option( 'zaprazi_bedbound_hygiene_page_v1', '1', false );
}
add_action( 'init', 'zaprazi_2_ensure_bedbound_hygiene_page', 52 );
function zaprazi_2_is_bedbound_hygiene_page() {
  return is_page( 'hygiena-leziciho-seniora-doma' );
}
/** Non-destructive publication of senior passenger car access decision guide. */
/** A new problem-based guide only: never modify an existing editorial WP page. */
function zaprazi_2_ensure_senior_sos_page() {
  if ( '1' === get_option( 'zaprazi_senior_sos_page_v1' ) ) return;
  $slug = 'senior-doma-sam-sos-pomoc';
  if ( get_page_by_path( $slug, OBJECT, 'page' ) ) return;
  $created = wp_insert_post(
    array(
      'post_type' => 'page',
      'post_status' => 'publish',
      'post_name' => $slug,
      'post_title' => 'Senior žije sám: jak přivolat pomoc doma při pádu nebo potížích?',
      'post_content' => '',
      'post_excerpt' => 'SOS tlačítko, hodinky, detektor pádu nebo tísňová péče? Výběr podle skutečné reakce, devět kontrol a odkazy na registr MPSV.',
      'meta_input' => array( '_wp_page_template' => 'page-senior-doma-sam-sos-pomoc.php' ),
    ), true
  );
  if ( ! is_wp_error( $created ) && $created ) update_option( 'zaprazi_senior_sos_page_v1', '1', false );
}
add_action( 'init', 'zaprazi_2_ensure_senior_sos_page', 54 );
function zaprazi_2_is_senior_sos_page() {
  return is_page( 'senior-doma-sam-sos-pomoc' );
}
/** Publish the walker reluctance conversation guide once, without overwriting existing WordPress pages. */
/** New problem-first hygiene refusal guide; create slug once, never modify existing posts. */
/** Create the dehydration-prevention guide only when its WordPress slug is absent. */
/** Publish a practical WC-reach problem guide once; never overwrite existing WordPress pages. */
function zaprazi_2_ensure_senior_cannot_reach_wc_page() {
  if ( '1' === get_option( 'zaprazi_senior_cannot_reach_wc_page_v1' ) ) return;
  $slug = 'senior-nestihne-dojit-na-wc';
  $existing = get_page_by_path( $slug, OBJECT, 'page' );
  if ( $existing ) return;
  $created = wp_insert_post(
    array(
      'post_type' => 'page',
      'post_status' => 'publish',
      'post_name' => $slug,
      'post_title' => 'Senior nestihne dojít na WC: co dělat a jak bezpečně pomoci?',
      'post_content' => '',
      'post_excerpt' => 'Rozlište náhlé nucení, dlouhou cestu, nízké WC a nebezpečný přesun. Sedm domácích kontrol, varovné příznaky a bezpečné další kroky.',
      'meta_input' => array( '_wp_page_template' => 'page-senior-nestihne-dojit-na-wc.php' ),
    ), true
  );
  if ( ! is_wp_error( $created ) && $created ) {
    update_option( 'zaprazi_senior_cannot_reach_wc_page_v1', '1', false );
  }
}
add_action( 'init', 'zaprazi_2_ensure_senior_cannot_reach_wc_page', 58 );

function zaprazi_2_ensure_low_fluid_intake_page() {
  if ( '1' === get_option( 'zaprazi_low_fluid_intake_v1' ) ) return;
  $slug = 'senior-malo-pije';
  if ( get_page_by_path( $slug, OBJECT, 'page' ) ) return;
  $created = wp_insert_post(
    array(
      'post_type' => 'page',
      'post_status' => 'publish',
      'post_name' => $slug,
      'post_title' => 'Senior málo pije: jak mu pomoci doma a kdy volat lékaře?',
      'post_content' => '',
      'post_excerpt' => 'Čtyři časté příčiny malého pití seniora, sedm kroků, osm kontrol pro rodinu a bezpečný postup při varovných příznacích.',
      'meta_input' => array( '_wp_page_template' => 'page-senior-malo-pije.php' ),
    ), true
  );
  if ( ! is_wp_error( $created ) && $created ) update_option( 'zaprazi_low_fluid_intake_v1', '1', false );
}
add_action( 'init', 'zaprazi_2_ensure_low_fluid_intake_page', 57 );
function zaprazi_2_is_low_fluid_intake_page() {
  return is_page( 'senior-malo-pije' );
}

function zaprazi_2_ensure_hygiene_reluctance_page() {
  if ( '1' === get_option( 'zaprazi_hygiene_reluctance_v1' ) ) return;
  $slug = 'senior-odmita-koupani';
  if ( get_page_by_path( $slug, OBJECT, 'page' ) ) return;
  $created = wp_insert_post(
    array(
      'post_type' => 'page', 'post_status' => 'publish',
      'post_name' => $slug,
      'post_title' => 'Senior odmítá koupání nebo sprchování: jak pomoci bez nátlaku',
      'post_content' => '',
      'post_excerpt' => 'Čtyři důvody odmítání hygieny, klidný rozhovor, sedm kroků a bezpečné alternativy sprchování pro pečující rodiny.',
      'meta_input' => array( '_wp_page_template' => 'page-senior-odmita-koupani.php' ),
    ), true
  );
  if ( ! is_wp_error( $created ) && $created ) update_option( 'zaprazi_hygiene_reluctance_v1', '1', false );
}
add_action( 'init', 'zaprazi_2_ensure_hygiene_reluctance_page', 56 );
function zaprazi_2_is_hygiene_reluctance_page() {
  return is_page( 'senior-odmita-koupani' );
}

function zaprazi_2_ensure_walker_reluctance_page() {
  if ( '1' === get_option( 'zaprazi_walker_reluctance_page_v1' ) ) return;
  $slug = 'senior-odmita-choditko';
  if ( get_page_by_path( $slug, OBJECT, 'page' ) ) return;
  $created = wp_insert_post(
    array(
      'post_type' => 'page',
      'post_status' => 'publish',
      'post_name' => $slug,
      'post_title' => 'Senior odmítá chodítko: jak pomoci bez nátlaku a vybrat bezpečnou oporu',
      'post_content' => '',
      'post_excerpt' => 'Proč senior nechce chodítko? Čtyři časté důvody, konkrétní věty pro rozhovor, sedm kroků a odborné ověření vhodné pomůcky.',
      'meta_input' => array( '_wp_page_template' => 'page-senior-odmita-choditko.php' ),
    ), true
  );
  if ( ! is_wp_error( $created ) && $created ) update_option( 'zaprazi_walker_reluctance_page_v1', '1', false );
}
add_action( 'init', 'zaprazi_2_ensure_walker_reluctance_page', 55 );
function zaprazi_2_is_walker_reluctance_page() {
  return is_page( 'senior-odmita-choditko' );
}

function zaprazi_2_ensure_senior_car_access_page() {
  if ( '1' === get_option( 'zaprazi_senior_car_access_v1' ) ) return;
  $slug = 'nastupovani-seniora-do-auta';
  if ( get_page_by_path( $slug, OBJECT, 'page' ) ) return;
  $created = wp_insert_post(
    array(
      'post_type' => 'page',
      'post_status' => 'publish',
      'post_name' => $slug,
      'post_title' => 'Jak pomoci seniorovi nastoupit a vystoupit z auta: bezpečný postup a pomůcky',
      'post_content' => '',
      'post_excerpt' => 'Otočný podsedák, přenosné madlo nebo pomoc s přesunem nohou? Čtyři situace, rizika při jízdě, sedm kontrol a doporučení odborníků.',
      'meta_input' => array( '_wp_page_template' => 'page-nastupovani-seniora-do-auta.php' ),
    ), true
  );
  if ( ! is_wp_error( $created ) && $created ) update_option( 'zaprazi_senior_car_access_v1', '1', false );
}
add_action( 'init', 'zaprazi_2_ensure_senior_car_access_page', 53 );

/**
 * Publish the senior transport problem page exactly once on a normal WordPress
 * request after the theme is deployed. Never overwrite an editor-owned page.
 */
/**
 * Publish the care-allowance reference page exactly once after theme deploy.
 * Never overwrite an editor-owned page or insert when its template is missing.
 */
function zaprazi_2_ensure_care_allowance_guide_page() {
  $slug = 'prispevek-na-peci-pro-seniora';
  if ( get_page_by_path( $slug, OBJECT, 'page' ) ) return;
  if ( ! file_exists( get_theme_file_path( '/page-prispevek-na-peci-pro-seniora.php' ) ) ) return;
  wp_insert_post(
    array(
      'post_type' => 'page',
      'post_status' => 'publish',
      'post_name' => $slug,
      'post_title' => 'Příspěvek na péči pro seniora: žádost, sociální šetření a postup',
      'post_excerpt' => 'Jak vyřídit příspěvek na péči: žádost a přílohy, plná moc, sociální šetření, změna příspěvku a oficiální formuláře. Praktický návod pro rodinu.',
      'post_content' => '',
      'meta_input' => array( '_wp_page_template' => 'page-prispevek-na-peci-pro-seniora.php' ),
    ),
    true
  );
}
add_action( 'init', 'zaprazi_2_ensure_care_allowance_guide_page', 59 );

/**
 * A practical local-care-services guide: publish once, without changing any
 * existing page or running destructive updates on the mixed-topic archive.
 */
function zaprazi_2_ensure_care_services_guide_page() {
  $slug = 'jak-vybrat-pecovatelskou-sluzbu';
  if ( get_page_by_path( $slug, OBJECT, 'page' ) ) return;
  if ( ! file_exists( get_theme_file_path( '/page-jak-vybrat-pecovatelskou-sluzbu.php' ) ) ) return;
  wp_insert_post(
    array(
      'post_type' => 'page',
      'post_status' => 'publish',
      'post_name' => $slug,
      'post_title' => 'Jak najít pečovatelskou službu pro seniora: registr, výběr a cena',
      'post_excerpt' => 'Sedm kroků k dostupné pečovatelské službě: oficiální registr MPSV, osm otázek před smlouvou, kapacita, cena a prázdný pracovní list k vytisknutí.',
      'post_content' => '',
      'meta_input' => array( '_wp_page_template' => 'page-jak-vybrat-pecovatelskou-sluzbu.php' ),
    ),
    true
  );
}
add_action( 'init', 'zaprazi_2_ensure_care_services_guide_page', 60 );

function zaprazi_2_ensure_senior_transport_page() {
  $slug = 'prevoz-seniora-k-lekari';
  if ( get_page_by_path( $slug, OBJECT, 'page' ) ) return;
  if ( ! file_exists( get_theme_file_path( '/page-prevoz-seniora-k-lekari.php' ) ) ) return;
  wp_insert_post(
    array(
      'post_type' => 'page',
      'post_status' => 'publish',
      'post_name' => $slug,
      'post_title' => 'Převoz seniora k lékaři: kdy sanita, vlastní auto a co pojišťovna',
      'post_excerpt' => 'Jak zařídit převoz seniora na vyšetření: zdravotní transport na příkaz lékaře, vlastní auto, vozík, schody a sedm otázek pro rodinu.',
      'post_content' => '',
      'meta_input' => array( '_wp_page_template' => 'page-prevoz-seniora-k-lekari.php' ),
    ),
    true
  );
}
add_action( 'init', 'zaprazi_2_ensure_senior_transport_page', 58 );
function zaprazi_2_is_senior_car_access_page() {
  return is_page( 'nastupovani-seniora-do-auta' );
}
function zaprazi_2_ensure_dressing_without_bending_page() {
  if ( '1' === get_option( 'zaprazi_dressing_without_bending_v1' ) ) return;
  $slug = 'oblekani-ponozek-a-kalhot-bez-ohybani';
  if ( get_page_by_path( $slug, OBJECT, 'page' ) ) return;
  $created = wp_insert_post(
    array(
      'post_type' => 'page',
      'post_status' => 'publish',
      'post_name' => $slug,
      'post_title' => 'Jak si obléct ponožky a kalhoty bez ohýbání: pomůcky a bezpečný postup',
      'post_content' => '',
      'post_excerpt' => 'Výběr navlékače ponožek, podavače kalhot nebo jiné pomoci podle situace. Praktický postup, sedm kontrol, FAQ a odborné zdroje.',
      'meta_input' => array( '_wp_page_template' => 'page-oblekani-ponozek-a-kalhot-bez-ohybani.php' ),
    ), true
  );
  if ( ! is_wp_error( $created ) && $created ) update_option( 'zaprazi_dressing_without_bending_v1', '1', false );
}
add_action( 'init', 'zaprazi_2_ensure_dressing_without_bending_page', 51 );
function zaprazi_2_is_dressing_without_bending_page() {
  return is_page( 'oblekani-ponozek-a-kalhot-bez-ohybani' );
}
function zaprazi_2_ensure_bed_hair_washing_page() {
  if ( '1' === get_option( 'zaprazi_bed_hair_washing_page_v1' ) ) {
    return;
  }
  $slug = 'myti-vlasu-na-luzku';
  if ( get_page_by_path( $slug, OBJECT, 'page' ) ) {
    return; // Never alter a pre-existing editorial page or legacy content.
  }
  $created = wp_insert_post(
    array(
      'post_type' => 'page',
      'post_status' => 'publish',
      'post_name' => $slug,
      'post_title' => 'Mytí vlasů na lůžku: bezpečný postup a vhodné pomůcky',
      'post_content' => '',
      'post_excerpt' => 'Jak doma umýt vlasy ležícímu člověku: výběr vaničky nebo bezoplachové čepice, bezpečný postup, sedm kontrol a FAQ.',
      'meta_input' => array( '_wp_page_template' => 'page-myti-vlasu-na-luzku.php' ),
    ),
    true
  );
  if ( ! is_wp_error( $created ) && $created ) {
    update_option( 'zaprazi_bed_hair_washing_page_v1', '1', false );
  }
}
add_action( 'init', 'zaprazi_2_ensure_bed_hair_washing_page', 50 );
function zaprazi_2_is_bed_hair_washing_page() {
  return is_page( 'myti-vlasu-na-luzku' );
}

function zaprazi_2_ensure_one_step_ramp_page() {
  if ( '1' === get_option( 'zaprazi_one_step_ramp_page_v1' ) ) {
    return;
  }
  $slug = 'najezdova-rampa-na-jeden-schod';
  if ( get_page_by_path( $slug, OBJECT, 'page' ) ) {
    return;
  }
  $id = wp_insert_post(
    array(
      'post_type' => 'page',
      'post_status' => 'publish',
      'post_name' => $slug,
      'post_title' => 'Nájezdová rampa na jeden schod: délka, sklon a bezpečný výběr',
      'post_content' => '',
      'post_excerpt' => 'Jeden schod před domem: čtyři rozhodovací scénáře, příklady sklonu, sedm měření a osmibodový pracovní list.',
      'meta_input' => array( '_wp_page_template' => 'page-najezdova-rampa-na-jeden-schod.php' ),
    ), true
  );
  if ( ! is_wp_error( $id ) && $id ) {
    update_option( 'zaprazi_one_step_ramp_page_v1', '1', false );
  }
}
add_action( 'init', 'zaprazi_2_ensure_one_step_ramp_page', 47 );
function zaprazi_2_is_one_step_ramp_page() {
  return is_page( 'najezdova-rampa-na-jeden-schod' );
}

/** Non-destructively publish the suction grab-bar safety decision guide. */
function zaprazi_2_ensure_suction_grab_bar_page() {
  if ( '1' === get_option( 'zaprazi_suction_grab_bar_page_v1' ) ) {
    return;
  }
  $slug = 'prisavne-madlo-do-koupelny-bez-vrtani';
  if ( get_page_by_path( $slug, OBJECT, 'page' ) ) {
    return;
  }
  $id = wp_insert_post(
    array(
      'post_type' => 'page',
      'post_status' => 'publish',
      'post_name' => $slug,
      'post_title' => 'Madlo do koupelny bez vrtání: přísavné madlo a bezpečné alternativy',
      'post_content' => '',
      'post_excerpt' => 'Kdy je přísavné madlo nevhodné, jak zvolit bezpečnou oporu bez vrtání a co změřit před výběrem.',
      'meta_input' => array( '_wp_page_template' => 'page-prisavne-madlo-do-koupelny-bez-vrtani.php' ),
    ), true
  );
  if ( ! is_wp_error( $id ) && $id ) {
    update_option( 'zaprazi_suction_grab_bar_page_v1', '1', false );
  }
}
add_action( 'init', 'zaprazi_2_ensure_suction_grab_bar_page', 48 );
function zaprazi_2_is_suction_grab_bar_page() {
  return is_page( 'prisavne-madlo-do-koupelny-bez-vrtani' );
}

function zaprazi_2_ensure_wheelchair_car_guide() {
  if ( '1' === get_option( 'zaprazi_wheelchair_car_guide_v1' ) ) {
    return;
  }
  $slug = 'invalidni-vozik-do-auta';
  if ( get_page_by_path( $slug, OBJECT, 'page' ) ) {
    return;
  }
  $created = wp_insert_post(
    array(
      'post_type' => 'page',
      'post_status' => 'publish',
      'post_title' => 'Invalidní vozík do auta: co změřit, aby se vešel do kufru',
      'post_name' => $slug,
      'post_content' => '',
      'post_excerpt' => 'Změřte kufr, skutečný rozměr složeného vozíku, hmotnost a bezpečné nakládání. Rozhodovací průvodce a pracovní list pro rodinu.',
      'meta_input' => array( '_wp_page_template' => 'page-invalidni-vozik-do-auta.php' ),
    ),
    true
  );
  if ( ! is_wp_error( $created ) && $created ) {
    update_option( 'zaprazi_wheelchair_car_guide_v1', '1', false );
  }
}
add_action( 'init', 'zaprazi_2_ensure_wheelchair_car_guide', 46 );

function zaprazi_2_is_wheelchair_car_guide() {
  return is_page( 'invalidni-vozik-do-auta' );
}

function zaprazi_2_ensure_wheelchair_doorway_page() {
  if ( '1' === get_option( 'zaprazi_wheelchair_doorway_page_v1' ) ) {
    return;
  }
  $slug = 'projede-invalidni-vozik-dvermi';
  if ( get_page_by_path( $slug, OBJECT, 'page' ) ) {
    return;
  }
  $created = wp_insert_post(
    array(
      'post_type' => 'page',
      'post_status' => 'publish',
      'post_title' => 'Projde invalidní vozík dveřmi? Jak změřit průchod',
      'post_name' => $slug,
      'post_content' => '',
      'post_excerpt' => 'Změřte skutečný volný průchod, celkovou šířku vozíku a místo pro otočení. Orientační přepočet bez potvrzení bezpečnosti.',
      'meta_input' => array( '_wp_page_template' => 'page-projede-invalidni-vozik-dvermi.php' ),
    ),
    true
  );
  if ( ! is_wp_error( $created ) && $created ) {
    update_option( 'zaprazi_wheelchair_doorway_page_v1', '1', false );
  }
}
add_action( 'init', 'zaprazi_2_ensure_wheelchair_doorway_page', 36 );

function zaprazi_2_is_wheelchair_doorway_page() {
  return is_page( 'projede-invalidni-vozik-dvermi' );
}

/** No API calls or persisted questionnaire / body measurements. */
function zaprazi_2_wheelchair_doorway_asset() {
  if ( ! zaprazi_2_is_wheelchair_doorway_page() ) {
    return;
  }
  $dir = get_template_directory();
  $uri = get_template_directory_uri();
  wp_enqueue_script(
    'zaprazi-wheelchair-doorway-check',
    $uri . '/assets/js/wheelchair-doorway-check.js',
    array(),
    file_exists( $dir . '/assets/js/wheelchair-doorway-check.js' ) ? filemtime( $dir . '/assets/js/wheelchair-doorway-check.js' ) : null,
    true
  );
}
add_action( 'wp_enqueue_scripts', 'zaprazi_2_wheelchair_doorway_asset', 20 );

/** Safe, non-destructive publication of a separate bathroom measuring resource. */
function zaprazi_2_ensure_bathroom_measurements_page() {
  if ( '1' === get_option( 'zaprazi_bathroom_measurements_page_v1' ) ) return;
  $slug = 'co-zmerit-v-koupelne-pred-vyberem-pomucky';
  if ( get_page_by_path( $slug, OBJECT, 'page' ) ) return;
  $created = wp_insert_post(
    array(
      'post_type' => 'page', 'post_status' => 'publish',
      'post_title' => 'Co změřit v koupelně před výběrem pomůcky pro seniora',
      'post_name' => $slug, 'post_content' => '',
      'post_excerpt' => 'Praktické měření kolem WC, ve sprše a u vany: sed, prostor, bezpečná opora, uchycení a cesta do odpovídajícího poradce.',
      'meta_input' => array( '_wp_page_template' => 'page-co-zmerit-v-koupelne-pred-vyberem-pomucky.php' ),
    ),
    true
  );
  if ( ! is_wp_error( $created ) && $created ) update_option( 'zaprazi_bathroom_measurements_page_v1', '1', false );
}
add_action( 'init', 'zaprazi_2_ensure_bathroom_measurements_page', 37 );
function zaprazi_2_is_bathroom_measurements_page() {
  return is_page( 'co-zmerit-v-koupelne-pred-vyberem-pomucky' );
}

function zaprazi_2_ensure_night_wc_page() {
  if ( '1' === get_option( 'zaprazi_night_wc_page_v1' ) ) {
    return;
  }
  $slug = 'nocni-cesta-z-postele-na-wc';
  if ( get_page_by_path( $slug, OBJECT, 'page' ) ) {
    return;
  }
  $created = wp_insert_post(
    array(
      'post_type'    => 'page',
      'post_status'  => 'publish',
      'post_title'   => 'Noční cesta z postele na WC: 7 bodů bezpečné trasy',
      'post_name'    => $slug,
      'post_content' => '',
      'post_excerpt' => 'Sedmibodový kontrolní seznam: vstání z postele, osvětlení, průchody, opora, WC a bezpečný návrat. Kdy řešit úpravu bytu a kdy odbornou pomoc.',
      'meta_input'   => array(
        '_wp_page_template' => 'page-nocni-cesta-z-postele-na-wc.php',
      ),
    ),
    true
  );
  if ( ! is_wp_error( $created ) && $created ) {
    update_option( 'zaprazi_night_wc_page_v1', '1', false );
  }
}
add_action( 'init', 'zaprazi_2_ensure_night_wc_page', 33 );

/**
 * Create only this new editorial resource if its slug has no page.
 * Keep all existing pages, templates and historical posts untouched.
 */
function zaprazi_2_ensure_stairs_page() {
  $slug = 'schody-pro-seniora-doma';
  if ( get_page_by_path( $slug, OBJECT, 'page' ) ) {
    return;
  }
  if ( ! file_exists( get_theme_file_path( '/page-schody-pro-seniora-doma.php' ) ) ) {
    return;
  }
  wp_insert_post(
    array(
      'post_type' => 'page',
      'post_status' => 'publish',
      'post_name' => $slug,
      'post_title' => 'Senior nezvládá schody doma: bezpečný postup a možnosti',
      'post_excerpt' => 'Bezpečný postup při schodech pro seniora: co udělat hned, sedm kontrol před volbou schodišťové sedačky, plošiny či schodolezu a jak ověřit příspěvek.',
      'post_content' => '',
      'meta_input' => array(
        '_wp_page_template' => 'page-schody-pro-seniora-doma.php',
      ),
    ),
    true
  );
}
add_action( 'init', 'zaprazi_2_ensure_stairs_page', 34 );

/** Create one new problem-guide URL without overwriting legacy WP content. */
function zaprazi_2_ensure_chair_rise_page() {
  $slug = 'vstavani-z-kresla-pro-seniora';
  if ( get_page_by_path( $slug, OBJECT, 'page' ) ) return;
  if ( ! file_exists( get_theme_file_path( '/page-vstavani-z-kresla-pro-seniora.php' ) ) ) return;
  wp_insert_post(
    array(
      'post_type' => 'page',
      'post_status' => 'publish',
      'post_name' => $slug,
      'post_title' => 'Senior nemůže vstát z křesla: co pomůže bezpečně',
      'post_excerpt' => 'Problém s vstáváním z hlubokého křesla: stabilní sed, područky, sedm kontrol a kdy dává smysl konzultovat elektrické zvedací křeslo.',
      'post_content' => '',
      'meta_input' => array('_wp_page_template'=>'page-vstavani-z-kresla-pro-seniora.php'),
    ),
    true
  );
}
add_action( 'init', 'zaprazi_2_ensure_chair_rise_page', 35 );



/** Non-destructive first publication of the bed-rising problem guide. */
function zaprazi_2_ensure_bed_rise_page() {
  $slug = 'senior-nemuze-vstat-z-postele';
  if ( get_page_by_path( $slug, OBJECT, 'page' ) ) return;
  if ( ! file_exists( get_theme_file_path( '/page-senior-nemuze-vstat-z-postele.php' ) ) ) return;
  wp_insert_post(
    array(
      'post_type' => 'page',
      'post_status' => 'publish',
      'post_name' => $slug,
      'post_title' => 'Senior nemůže vstát z postele: madlo, hrazda, nebo polohovací postel?',
      'post_excerpt' => 'Bezpečný postup při obtížném vstávání z postele, sedm kontrol, rozdíl mezi madlem, hrazdou a zábranou i návaznost na poradce pro polohovací postel.',
      'post_content' => '',
      'meta_input' => array('_wp_page_template'=>'page-senior-nemuze-vstat-z-postele.php'),
    ),
    true
  );
}
add_action( 'init', 'zaprazi_2_ensure_bed_rise_page', 36 );

/** One-time non-destructive WordPress publication. Never mutate existing posts. */
/**
 * Two source-backed, non-destructive long-tail editorial entries.
 * Published only if their exact slugs are unused; no legacy article is altered.
 */
/**
 * Second original and safety-first SEO article pair. Only unused WordPress slugs
 * are inserted, never overwritten. Releases may be deployed in sequence or skipped.
 */
function zaprazi_2_ensure_problem_articles_v160() {
  $articles = array(
    'madlo-na-sadrokarton-u-wc' => array(
      'title' => 'Madlo na sádrokarton u WC: kdy je montáž bezpečná?',
      'excerpt' => 'Sedm kontrol kotvení opory do stavebního podkladu, alternativy k madlu a pracovní list pro montážníka.',
      'template' => 'page-madlo-na-sadrokarton-u-wc.php',
    ),
    'toaletni-zidle-vedle-postele' => array(
      'title' => 'Toaletní židle vedle postele: kam ji postavit a co změřit?',
      'excerpt' => 'Sedm měření místa v ložnici, bezpečného přesunu, koleček, hygieny a příprava pro výběr toaletní židle.',
      'template' => 'page-toaletni-zidle-vedle-postele.php',
    ),
  );
  foreach ( $articles as $slug => $article ) {
    if ( get_page_by_path( $slug, OBJECT, 'page' ) ) continue;
    if ( ! file_exists( get_theme_file_path( '/' . $article['template'] ) ) ) continue;
    wp_insert_post( array(
      'post_type' => 'page',
      'post_status' => 'publish',
      'post_name' => $slug,
      'post_title' => $article['title'],
      'post_excerpt' => $article['excerpt'],
      'post_content' => '',
      'meta_input' => array( '_wp_page_template' => $article['template'] ),
    ), true );
  }
}
add_action( 'init', 'zaprazi_2_ensure_problem_articles_v160', 39 );

function zaprazi_2_problem_articles_160_meta_fallback() {
  if ( defined( 'WPSEO_VERSION' ) ) return;
  if ( ! is_page( array( 'madlo-na-sadrokarton-u-wc', 'toaletni-zidle-vedle-postele' ) ) ) return;
  echo '<meta name="description" content="' . esc_attr( zaprazi_2_resource_description( '' ) ) . '">' . PHP_EOL;
}
add_action( 'wp_head', 'zaprazi_2_problem_articles_160_meta_fallback', 5 );

function zaprazi_2_ensure_problem_articles_v159() {
  $articles = array(
    'prahy-pro-choditko-a-vozik' => array(
      'title' => 'Vysoký práh a chodítko: jak upravit průchod pro seniora nebo vozík?',
      'excerpt' => 'Sedm měření prahu a dveří, rozhodnutí mezi úpravou a rampou, bezpečnost a vazba na chodítko či vozík.',
      'template' => 'page-prahy-pro-choditko-a-vozik.php',
    ),
    'sprchova-zidle-maly-kout-80x80' => array(
      'title' => 'Sprchová židle do koutu 80 × 80 cm: co změřit před nákupem?',
      'excerpt' => 'Sedm kontrol skutečného prostoru, otevření dveří, vaničky, bezpečného sedu a volby sprchové židle.',
      'template' => 'page-sprchova-zidle-maly-kout-80x80.php',
    ),
  );
  foreach ( $articles as $slug => $info ) {
    if ( get_page_by_path( $slug, OBJECT, 'page' ) ) continue;
    if ( ! file_exists( get_theme_file_path( '/' . $info['template'] ) ) ) continue;
    wp_insert_post(
      array(
        'post_type' => 'page',
        'post_status' => 'publish',
        'post_name' => $slug,
        'post_title' => $info['title'],
        'post_excerpt' => $info['excerpt'],
        'post_content' => '',
        'meta_input' => array( '_wp_page_template' => $info['template'] ),
      ),
      true
    );
  }
}
add_action( 'init', 'zaprazi_2_ensure_problem_articles_v159', 38 );

function zaprazi_2_problem_articles_meta_fallback() {
  if ( defined( 'WPSEO_VERSION' ) ) return;
  if ( ! is_page( array( 'prahy-pro-choditko-a-vozik', 'sprchova-zidle-maly-kout-80x80' ) ) ) return;
  echo '<meta name="description" content="' . esc_attr( zaprazi_2_resource_description( '' ) ) . '">' . PHP_EOL;
}
add_action( 'wp_head', 'zaprazi_2_problem_articles_meta_fallback', 5 );

function zaprazi_2_ensure_post_fall_page() {
  $slug = 'senior-spadl-doma';
  if ( get_page_by_path( $slug, OBJECT, 'page' ) ) return;
  if ( ! file_exists( get_theme_file_path( '/page-senior-spadl-doma.php' ) ) ) return;
  wp_insert_post(
    array(
      'post_type' => 'page',
      'post_status' => 'publish',
      'post_name' => $slug,
      'post_title' => 'Senior spadl doma: co dělat a jak předejít dalšímu pádu?',
      'post_excerpt' => 'Co dělat hned po pádu seniora, kdy volat 155, jak přivolat pomoc a sedm bodů pro bezpečnější domácnost a další odborné posouzení.',
      'post_content' => '',
      'meta_input' => array('_wp_page_template' => 'page-senior-spadl-doma.php'),
    ),
    true
  );
}
add_action( 'init', 'zaprazi_2_ensure_post_fall_page', 37 );

function zaprazi_2_is_night_wc_page() {
  return is_page( 'nocni-cesta-z-postele-na-wc' );
}

function zaprazi_2_is_discharge_questions_page() {
  return is_page( 'otazky-pred-propustenim-z-nemocnice' );
}


function zaprazi_2_is_insurance_walker_page() {
  return is_page( 'choditko-na-pojistovnu' );
}

function zaprazi_2_is_rental_walker_page() {
  return is_page( 'pujceni-choditka' );
}

function zaprazi_2_is_privacy_page() {
  return is_page( 'ochrana-soukromi' );
}

function zaprazi_2_is_bathroom_insurance_page() {
  return is_page( 'pomucky-do-koupelny-na-pojistovnu' );
}

function zaprazi_2_is_bed_acquisition_page() {
  return is_page( 'polohovaci-postel-na-pojistovnu' );
}

function zaprazi_2_is_wheelchair_acquisition_page() {
  return is_page( 'invalidni-vozik-na-pojistovnu' );
}

function zaprazi_2_resource_title( $title ) {
  if ( zaprazi_2_is_bed_page() ) return 'Polohovací postel pro seniory: 3 modely a ceny | Zápraží';
  if ( zaprazi_2_is_wheelchair_page() ) return 'Invalidní vozík pro seniory: 3 modely a ceny | Zápraží';
  if ( zaprazi_2_is_shower_chair_page() ) return 'Sprchovací židle pro seniory: 3 modely a půjčovny | Zápraží';
  if ( zaprazi_2_is_toilet_riser_page() ) return 'Nástavec na WC pro seniory: 4 modely a výška | Zápraží';
  if ( zaprazi_2_is_toilet_chair_page() ) return 'Toaletní židle pro seniory: srovnání 4 modelů | Zápraží';
  if ( zaprazi_2_is_low_fluid_intake_page() ) return 'Senior málo pije: 7 kroků, rizika a pomůcky | Zápraží';
  if ( zaprazi_2_is_hygiene_reluctance_page() ) return 'Senior odmítá koupání: jak pomoci bez nátlaku | Zápraží';
  if ( zaprazi_2_is_walker_reluctance_page() ) return 'Senior odmítá chodítko: co dělat bez nátlaku | Zápraží';
  if ( zaprazi_2_is_senior_sos_page() ) return 'Senior žije sám: SOS tlačítko, hodinky či tísňová péče | Zápraží';
  if ( zaprazi_2_is_senior_car_access_page() ) return 'Nastupování seniora do auta: bezpečné pomůcky | Zápraží';
  if ( is_page( 'prevoz-seniora-k-lekari' ) ) return 'Převoz seniora k lékaři: kdy je sanitka hrazená? | Zápraží';
  if ( zaprazi_2_is_bedbound_hygiene_page() ) return 'Hygiena ležícího seniora doma: praktický postup | Zápraží';
  if ( zaprazi_2_is_dressing_without_bending_page() ) return 'Ponožky a kalhoty bez ohýbání: pomůcky | Zápraží';
  if ( zaprazi_2_is_bed_hair_washing_page() ) return 'Mytí vlasů na lůžku: bezpečný postup a pomůcky | Zápraží';
  if ( is_page( 'madlo-na-sadrokarton-u-wc' ) ) return 'Madlo na sádrokarton u WC: bezpečné kotvení | Zápraží';
  if ( is_page( 'toaletni-zidle-vedle-postele' ) ) return 'Toaletní židle vedle postele: 7 kontrol | Zápraží';
  if ( is_page( 'prahy-pro-choditko-a-vozik' ) ) return 'Vysoký práh a chodítko: 7 kontrol před úpravou | Zápraží';
  if ( is_page( 'sprchova-zidle-maly-kout-80x80' ) ) return 'Sprchová židle do koutu 80×80: co změřit | Zápraží';
  if ( is_page( 'senior-spadl-doma' ) ) return 'Senior spadl doma: co dělat, kdy volat 155 | Zápraží';
  if ( is_page( 'senior-nemuze-vstat-z-postele' ) ) return 'Senior nemůže vstát z postele: co dělat bezpečně | Zápraží';
  if ( is_page( 'vstavani-z-kresla-pro-seniora' ) ) return 'Senior nemůže vstát z křesla: co pomůže bezpečně | Zápraží';
  if ( is_page( 'schody-pro-seniora-doma' ) ) return 'Senior nezvládá schody doma: jak vyřešit přístup | Zápraží';
  if ( zaprazi_2_is_bathroom_measurements_page() ) return 'Co změřit v koupelně před výběrem pomůcky | Zápraží';
  if ( zaprazi_2_is_wheelchair_doorway_page() ) {
    return 'Projde invalidní vozík dveřmi? Měření průchodu | Zápraží';
  }
  if ( zaprazi_2_is_footwear_measurement_page() ) {
    return 'Jak změřit chodidlo pro výběr obuvi | Zápraží';
  }
  if ( zaprazi_2_is_walker_measurements_page() ) {
    return 'Co změřit před výběrem chodítka a rollátoru | Zápraží';
  }
  if ( zaprazi_2_is_night_wc_page() ) {
    return 'Noční cesta z postele na WC: 7 bodů kontroly | Zápraží';
  }
  if ( zaprazi_2_is_discharge_questions_page() ) {
    return 'Propuštění z nemocnice: 7 otázek pro rodinu | Zápraží';
  }
  if ( zaprazi_2_is_insurance_walker_page() ) {
    return 'Chodítko na pojišťovnu 2026: ePoukaz, úhrada a postup | Zápraží';
  }

  if ( zaprazi_2_is_rental_walker_page() ) {
    return 'Půjčení chodítka a rollátoru 2026: ceny a kdy se vyplatí | Zápraží';
  }

  if ( zaprazi_2_is_privacy_page() ) {
    return 'Ochrana soukromí a měření návštěvnosti | Zápraží';
  }

  if ( zaprazi_2_is_bathroom_insurance_page() ) {
    return 'Pomůcky do koupelny a na WC na pojišťovnu 2026 | Zápraží';
  }

  if ( zaprazi_2_is_bed_acquisition_page() ) {
    return 'Polohovací postel na pojišťovnu 2026: půjčit nebo koupit | Zápraží';
  }

  if ( zaprazi_2_is_wheelchair_acquisition_page() ) {
    return 'Invalidní vozík na pojišťovnu 2026: půjčit nebo koupit | Zápraží';
  }

  return $title;
}
add_filter( 'pre_get_document_title', 'zaprazi_2_resource_title', 30 );
add_filter( 'wpseo_title', 'zaprazi_2_resource_title', 30 );

function zaprazi_2_resource_description( $description ) {
  if ( zaprazi_2_is_bed_page() ) return 'Srovnejte 3 elektrické polohovací postele: rozměry, výšku, nosnost, matraci a náklady. Praktický poradce, kontrola montáže a možnosti pořízení.';
  if ( zaprazi_2_is_wheelchair_page() ) return 'Mechanický nebo elektrický invalidní vozík? Srovnejte 3 modely, šířku, nosnost, hmotnost, průchod dveřmi a náklady. Ověřte vhodný typ v poradci.';
  if ( zaprazi_2_is_shower_chair_page() ) return 'Sprchovací židle pro seniory: porovnejte rozměry, výšku sedu a nosnost 3 modelů, ceny 4 půjčoven a ověřte vhodný typ v praktickém poradci.';
  if ( zaprazi_2_is_toilet_riser_page() ) return 'Nástavec na WC 5, 10, 11,5 nebo 15 cm? Srovnejte 4 modely, nosnost, uchycení a madla. Ověřte kompatibilitu mísy a výslednou výšku sedu.';
  if ( zaprazi_2_is_toilet_chair_page() ) return 'Porovnejte 4 toaletní židle pro seniory: statickou, skládací a 4v1. Rozměry, nosnost, náhradní nádoby a bezpečný výběr židle vedle postele.';
  // Exact, already-live editorial routes: distinct search intent, no personal claims.
  if ( is_page( 'prevoz-seniora-k-lekari' ) ) return 'Převoz seniora k lékaři: kdy požádat lékaře o zdravotnickou dopravu, ceny Senior Taxi v 9 lokalitách a jak řešit vozík, schody a návrat.';
  if ( is_page( 'senior-nestihne-dojit-na-wc' ) ) return 'Senior nestíhá dojít na WC? Rozlište náhlé nucení, dlouhou cestu a obtížné vstávání. Sedm kontrol doma, varovné příznaky a bezpečné další kroky.';
  if ( is_page( 'prispevek-na-peci-pro-seniora' ) ) return 'Příspěvek na péči pro seniora: kde podat žádost, jak připravit přílohy a sociální šetření, kdy řešit změnu dávky a jak zajistit pomoc už dnes.';
  if ( is_page( 'jak-vybrat-pecovatelskou-sluzbu' ) ) return 'Jak vybrat pečovatelskou službu: ověřte registr MPSV, dostupnost v obci, skutečnou kapacitu, cenu a smlouvu. Sedm kroků a osm otázek pro rodinu.';
  if ( zaprazi_2_is_low_fluid_intake_page() ) return 'Senior málo pije? Čtyři možné důvody, varovné příznaky, 7 bezpečných kroků, 8 kontrol pro rodinu a rady k pomůckám na pití.';
  if ( zaprazi_2_is_hygiene_reluctance_page() ) return 'Senior nechce do sprchy? Stud, zima, bolest a strach z pádu: 7 kroků pro rodinu, bezpečné alternativy koupání a kdy požádat o pomoc.';
  if ( zaprazi_2_is_walker_reluctance_page() ) return 'Senior nechce chodítko? Sedm kroků bez nátlaku a praktický postup, když už chodítko máte: servis, rozměry, nastavení, výměna či půjčení.';
  if ( zaprazi_2_is_senior_sos_page() ) return 'Senior sám doma: jak bezpečně přivolat pomoc? Srovnejte SOS tlačítko, tísňovou péči, detekci pádu, dosah, dispečink a 9 kontrol před výběrem.';
  if ( zaprazi_2_is_senior_car_access_page() ) return 'Jak senior bezpečně nastoupí a vystoupí z auta: otočný sedák, madlo, pomůcka pro nohy, 7 kontrol a kdy je potřeba pomoc terapeuta.';
  if ( zaprazi_2_is_bedbound_hygiene_page() ) return 'Hygiena ležícího seniora doma: jak na bezpečné mytí na lůžku, péči o kůži, inkontinenci, pomůcky a kdy požádat o pomoc.';
  if ( zaprazi_2_is_dressing_without_bending_page() ) return 'Jak obléct ponožky a kalhoty bez předklonu: srovnání 7 modelů navlékačů a podavačů, rozměry, ceny, 7 kontrol a bezpečný nácvik po operaci kyčle.';
  if ( zaprazi_2_is_bed_hair_washing_page() ) return 'Mytí vlasů na lůžku doma: nafukovací vanička, bezoplachová čepice, bezpečný postup, sedm kontrol a kdy požádat o pomoc sestru.';
  if ( is_page( 'madlo-na-sadrokarton-u-wc' ) ) return 'Madlo do sádrokartonu u WC? Sedm kontrol nosné konstrukce, ukotvení, umístění a rozdíl proti samostatné toaletní opoře, než cokoli namontujete.';
  if ( is_page( 'toaletni-zidle-vedle-postele' ) ) return 'Toaletní židle k posteli: 7 kontrol volného prostoru, výšky sedu, osvětlení a bezpečného přesunu. Pomocník, kolečka, hygiena a bezpečný výběr.';
  if ( is_page( 'prahy-pro-choditko-a-vozik' ) ) return 'Chodítko či vozík naráží do prahu? Porovnejte 6 nájezdových klínů a můstků, rozměry a orientační ceny. Sedm kontrol před úpravou.';
  if ( is_page( 'sprchova-zidle-maly-kout-80x80' ) ) return 'Vejde se sprchová židle do koutu 80 × 80 cm? Sedm kontrol skutečné šířky, vstupu, vaničky, opory a bezpečného usedání před nákupem.';
  if ( is_page( 'senior-spadl-doma' ) ) return 'Senior spadl doma? Jak poznat, kdy volat 155, čemu se vyhnout při zvedání, sedm kroků pro rodinu a odkazy na praktické poradce pro bezpečnější byt.';
  if ( is_page( 'senior-nemuze-vstat-z-postele' ) ) return 'Senior nedokáže vstát z postele? Bezpečný první krok, 5 příkladů madel a hrazd, rozměry a omezení. Sedm kontrol lůžka před výběrem pomůcky.';
  if ( is_page( 'vstavani-z-kresla-pro-seniora' ) ) return 'Senior nemůže vstát z křesla? 4 zvedací modely, rozměry sedu, nosnost, katalogové ceny, prostor v bytě a 7 bezpečnostních kontrol před koupí.';
  if ( is_page( 'schody-pro-seniora-doma' ) ) return 'Senior nezvládá schody? Sedačka, plošina nebo schodolez, 4 příklady půjčoven a náklady na 1–3 měsíce. Co ověřit před nákupem a žádostí.';
  if ( zaprazi_2_is_bathroom_measurements_page() ) return 'Co změřit před nákupem pomůcky k WC, do sprchy nebo do vany? Praktický seznam rozměrů, kontrola uchycení a navazující poradce.';
  if ( zaprazi_2_is_wheelchair_doorway_page() ) {
    return 'Jak změřit skutečnou šířku dveří pro invalidní vozík: otevřené křídlo, celková šířka vozíku, práh a zatáčení. Orientační výpočet a poradce.';
  }
  // Editorial transparency page must provide its own useful search snippet.
  if ( is_page( 'jak-vznika-doporuceni' ) ) {
    return 'Jak Zápraží vybírá pomůcky: praktické otázky, bezpečnostní omezení, zdroje údajů i rozdíl mezi nákupem, půjčením a ověřením úhrady.';
  }
  if ( zaprazi_2_is_footwear_measurement_page() ) {
    return 'Jak správně změřit délku a šířku obou chodidel před výběrem bot pro seniora. Šest kroků doma, kontrola velikosti konkrétního modelu a praktický poradce.';
  }
  if ( zaprazi_2_is_walker_measurements_page() ) {
    return 'Co změřit doma před pořízením chodítka nebo rollátoru: výška madel, dveře, otočení, brzdy, nosnost, sed a složení. Praktický seznam a bezpečné poradce.';
  }
  if ( zaprazi_2_is_night_wc_page() ) {
    return 'Noční cesta z postele na WC: praktická kontrola světla, překážek, vstávání, chůze a bezpečného návratu. Sedm bodů a návazní poradci.';
  }
  if ( zaprazi_2_is_discharge_questions_page() ) {
    return 'Propuštění z nemocnice: 7 otázek pro lékaře, sestru a rodinu. Co dělat, když doma není zajištěná péče? Praktický tisknutelný seznam.';
  }
  if ( zaprazi_2_is_insurance_walker_page() ) {
    return 'Jak v roce 2026 funguje chodítko na pojišťovnu: ePoukaz, podmínky úhrady, platnost poukazu a měsíčně ověřovaný příklad MEYRA Ideal podle SÚKL.';
  }

  if ( zaprazi_2_is_rental_walker_page() ) {
    return 'Půjčení chodítka nebo rollátoru: aktuální příklady cen, kauce a dopravy a praktický návod, kdy se vyplatí pronájem oproti koupi.';
  }

  if ( zaprazi_2_is_privacy_page() ) {
    return 'Jak Zápraží chrání odpovědi z Domácího poradce a kdy se načítá volitelné Google Analytics. Souhlas s měřením lze kdykoli změnit.';
  }

  if ( zaprazi_2_is_bathroom_insurance_page() ) {
    return 'Pomůcky do koupelny a na WC na pojišťovnu v roce 2026: které skupiny VZP uvádí, kdy je potřeba schválení a jak ověřit aktuální seznam SÚKL.';
  }

  if ( zaprazi_2_is_bed_acquisition_page() ) {
    return 'Polohovací postel na pojišťovnu: předpis, schválení, cirkulace, půjčovny a kalkulačka nákladů. Porovnejte půjčení na 6, 12 nebo 24 měsíců s koupí.';
  }

  if ( zaprazi_2_is_wheelchair_acquisition_page() ) {
    return 'Invalidní vozík na pojišťovnu: předpis a schválení, čtyři půjčovny s kontakty, vratná kauce a příklad nákladů na 3, 6 či 12 měsíců.';
  }

  return $description;
}
add_filter( 'wpseo_metadesc', 'zaprazi_2_resource_description', 30 );

/**
 * These four published editorial pages had no description in the live DOM
 * audit (2026-10-29). Yoast owns the tag when active; emit exactly one
 * fallback tag only when Yoast is absent, without touching other routes.
 */
function zaprazi_2_four_editorial_meta_fallback() {
  if ( defined( 'WPSEO_VERSION' ) || ! is_page( array(
    'prevoz-seniora-k-lekari',
    'senior-nestihne-dojit-na-wc',
    'prispevek-na-peci-pro-seniora',
    'jak-vybrat-pecovatelskou-sluzbu',
  ) ) ) {
    return;
  }
  echo '<meta name="description" content="' . esc_attr( zaprazi_2_resource_description( '' ) ) . '">' . PHP_EOL;
}
add_action( 'wp_head', 'zaprazi_2_four_editorial_meta_fallback', 5 );

/** Fallback meta without Yoast for low fluid intake. */
function zaprazi_2_low_fluid_intake_meta_fallback() {
  if ( ! zaprazi_2_is_low_fluid_intake_page() || defined( 'WPSEO_VERSION' ) ) return;
  echo '<meta name="description" content="' . esc_attr( zaprazi_2_resource_description( '' ) ) . '">' . PHP_EOL;
}
add_action( 'wp_head', 'zaprazi_2_low_fluid_intake_meta_fallback', 5 );
/** One meta description for hygiene reluctance without Yoast. */
function zaprazi_2_hygiene_reluctance_meta_fallback() {
  if ( ! zaprazi_2_is_hygiene_reluctance_page() || defined( 'WPSEO_VERSION' ) ) return;
  echo '<meta name="description" content="' . esc_attr( zaprazi_2_resource_description( '' ) ) . '">' . PHP_EOL;
}
add_action( 'wp_head', 'zaprazi_2_hygiene_reluctance_meta_fallback', 5 );
/** Fallback meta for walker reluctance page if Yoast is inactive. */
function zaprazi_2_walker_reluctance_meta_fallback() {
  if ( ! zaprazi_2_is_walker_reluctance_page() || defined( 'WPSEO_VERSION' ) ) return;
  echo '<meta name="description" content="' . esc_attr( zaprazi_2_resource_description( '' ) ) . '">' . PHP_EOL;
}
add_action( 'wp_head', 'zaprazi_2_walker_reluctance_meta_fallback', 5 );
/** Post-fall guide without Yoast: one unique description, no duplicate tag. */
function zaprazi_2_post_fall_description_fallback() {
  if ( ! is_page( 'senior-spadl-doma' ) || defined( 'WPSEO_VERSION' ) ) return;
  echo '<meta name="description" content="' . esc_attr( zaprazi_2_resource_description( '' ) ) . '">' . PHP_EOL;
}
add_action( 'wp_head', 'zaprazi_2_post_fall_description_fallback', 5 );

/** One unique description if Yoast SEO is not available. */
function zaprazi_2_bed_rise_description_fallback() {
  if ( ! is_page( 'senior-nemuze-vstat-z-postele' ) || defined( 'WPSEO_VERSION' ) ) return;
  echo '<meta name="description" content="' . esc_attr( zaprazi_2_resource_description( '' ) ) . '">' . PHP_EOL;
}
add_action( 'wp_head', 'zaprazi_2_bed_rise_description_fallback', 5 );

/** Preserve exactly one description on the new guide without Yoast. */
function zaprazi_2_chair_rise_description_fallback() {
  if ( ! is_page( 'vstavani-z-kresla-pro-seniora' ) || defined( 'WPSEO_VERSION' ) ) return;
  echo '<meta name="description" content="' . esc_attr( zaprazi_2_resource_description( '' ) ) . '">' . PHP_EOL;
}
add_action( 'wp_head', 'zaprazi_2_chair_rise_description_fallback', 5 );


/** SEO description for the stairs guide only if Yoast is unavailable. */
function zaprazi_2_stairs_meta_fallback() {
  if ( ! is_page( 'schody-pro-seniora-doma' ) || defined( 'WPSEO_VERSION' ) ) return;
  echo '<meta name="description" content="' . esc_attr( zaprazi_2_resource_description( '' ) ) . '">' . PHP_EOL;
}
add_action( 'wp_head', 'zaprazi_2_stairs_meta_fallback', 5 );


/** One description without Yoast, but never duplicate the active Yoast tag. */
function zaprazi_2_methodology_meta_fallback() {
  if ( ! is_page( 'jak-vznika-doporuceni' ) || defined( 'WPSEO_VERSION' ) ) {
    return;
  }
  echo '<meta name="description" content="' . esc_attr( zaprazi_2_resource_description( '' ) ) . '">' . PHP_EOL;
}
add_action( 'wp_head', 'zaprazi_2_methodology_meta_fallback', 5 );

/**
 * Descriptive meta fallback when Yoast is absent. Do not emit duplicate tags.
 */
function zaprazi_2_discharge_questions_meta_fallback() {
  if ( ! zaprazi_2_is_discharge_questions_page() || defined( 'WPSEO_VERSION' ) ) {
    return;
  }
  $description = zaprazi_2_resource_description( '' );
  echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
}
add_action( 'wp_head', 'zaprazi_2_discharge_questions_meta_fallback', 5 );

/** No duplicate description tag when Yoast SEO is installed. */
function zaprazi_2_footwear_measurement_meta_fallback() {
  if ( ! zaprazi_2_is_footwear_measurement_page() || defined( 'WPSEO_VERSION' ) ) {
    return;
  }
  echo '<meta name="description" content="' . esc_attr( zaprazi_2_resource_description( '' ) ) . '">' . PHP_EOL;
}
add_action( 'wp_head', 'zaprazi_2_footwear_measurement_meta_fallback', 5 );

/** Only when Yoast is inactive, do not emit a duplicate description tag. */
function zaprazi_2_walker_measurements_meta_fallback() {
  if ( ! zaprazi_2_is_walker_measurements_page() || defined( 'WPSEO_VERSION' ) ) {
    return;
  }
  echo '<meta name="description" content="' . esc_attr( zaprazi_2_resource_description( '' ) ) . '">' . PHP_EOL;
}
add_action( 'wp_head', 'zaprazi_2_walker_measurements_meta_fallback', 5 );

/** Narrow meta description if Yoast SEO is not active. */
function zaprazi_2_wheelchair_doorway_meta_fallback() {
  if ( ! zaprazi_2_is_wheelchair_doorway_page() || defined( 'WPSEO_VERSION' ) ) {
    return;
  }
  echo '<meta name="description" content="' . esc_attr( zaprazi_2_resource_description( '' ) ) . '">' . PHP_EOL;
}
add_action( 'wp_head', 'zaprazi_2_wheelchair_doorway_meta_fallback', 5 );

/** No duplicate meta when Yoast is active. */
function zaprazi_2_bathroom_measurements_meta_fallback() {
  if ( ! zaprazi_2_is_bathroom_measurements_page() || defined( 'WPSEO_VERSION' ) ) return;
  echo '<meta name="description" content="' . esc_attr( zaprazi_2_resource_description( '' ) ) . '">' . PHP_EOL;
}
add_action( 'wp_head', 'zaprazi_2_bathroom_measurements_meta_fallback', 5 );

/** Only when Yoast is inactive: one non-duplicated descriptive tag. */
function zaprazi_2_night_wc_meta_fallback() {
  if ( ! zaprazi_2_is_night_wc_page() || defined( 'WPSEO_VERSION' ) ) {
    return;
  }
  echo '<meta name="description" content="' . esc_attr( zaprazi_2_resource_description( '' ) ) . '">' . PHP_EOL;
}
add_action( 'wp_head', 'zaprazi_2_night_wc_meta_fallback', 5 );



/** Bed hair-washing guide SEO description without Yoast; emit one tag only. */
function zaprazi_2_bed_hair_washing_meta_fallback() {
  if ( ! zaprazi_2_is_bed_hair_washing_page() || defined( 'WPSEO_VERSION' ) ) return;
  echo '<meta name="description" content="' . esc_attr( zaprazi_2_resource_description( '' ) ) . '">' . PHP_EOL;
}
add_action( 'wp_head', 'zaprazi_2_bed_hair_washing_meta_fallback', 5 );

/** One editorial description only when Yoast is inactive. */
function zaprazi_2_dressing_without_bending_meta_fallback() {
  if ( ! zaprazi_2_is_dressing_without_bending_page() || defined( 'WPSEO_VERSION' ) ) return;
  echo '<meta name="description" content="' . esc_attr( zaprazi_2_resource_description( '' ) ) . '">' . PHP_EOL;
}
add_action( 'wp_head', 'zaprazi_2_dressing_without_bending_meta_fallback', 5 );

/** One fallback metadata description when Yoast is not active. */
function zaprazi_2_bedbound_hygiene_meta_fallback() {
  if ( ! zaprazi_2_is_bedbound_hygiene_page() || defined( 'WPSEO_VERSION' ) ) return;
  echo '<meta name="description" content="' . esc_attr( zaprazi_2_resource_description( '' ) ) . '">' . PHP_EOL;
}
add_action( 'wp_head', 'zaprazi_2_bedbound_hygiene_meta_fallback', 5 );

/** Description for senior car access when Yoast is unavailable. */
function zaprazi_2_senior_car_access_meta_fallback() {
  if ( ! zaprazi_2_is_senior_car_access_page() || defined( 'WPSEO_VERSION' ) ) return;
  echo '<meta name="description" content="' . esc_attr( zaprazi_2_resource_description( '' ) ) . '">' . PHP_EOL;
}
add_action( 'wp_head', 'zaprazi_2_senior_car_access_meta_fallback', 5 );

/** Unique description if SEO plugins are not in control of wp_head. */
function zaprazi_2_senior_sos_meta_fallback() {
  if ( ! zaprazi_2_is_senior_sos_page() || defined( 'WPSEO_VERSION' ) ) return;
  echo '<meta name="description" content="' . esc_attr( zaprazi_2_resource_description( '' ) ) . '">' . PHP_EOL;
}
add_action( 'wp_head', 'zaprazi_2_senior_sos_meta_fallback', 5 );


/**
 * SEO housekeeping after archival cleanup.
 * The former off-topic category/tag listing pages have no meaningful editorial
 * use; they must not compete with the new curated senior-focused guides.
 * Existing modern "page" content is never affected.
 */
function zaprazi_2_legacy_archive_is_legacy_taxonomy() {
  return is_category() || is_tag();
}
function zaprazi_2_legacy_archive_robots( $robots ) {
  return zaprazi_2_legacy_archive_is_legacy_taxonomy() ? 'noindex, follow' : $robots;
}
add_filter( 'wpseo_robots', 'zaprazi_2_legacy_archive_robots', 99 );
function zaprazi_2_legacy_archive_robots_array( $robots ) {
  if ( ! zaprazi_2_legacy_archive_is_legacy_taxonomy() ) return $robots;
  if ( ! is_array( $robots ) ) $robots = array();
  unset( $robots['index'], $robots['nofollow'] );
  $robots['index'] = 'noindex';
  $robots['follow'] = 'follow';
  return $robots;
}
add_filter( 'wpseo_robots_array', 'zaprazi_2_legacy_archive_robots_array', 99 );
function zaprazi_2_legacy_archive_wp_robots( $robots ) {
  if ( ! zaprazi_2_legacy_archive_is_legacy_taxonomy() ) return $robots;
  if ( ! is_array( $robots ) ) $robots = array();
  unset( $robots['index'], $robots['nofollow'] );
  $robots['noindex'] = true;
  $robots['follow'] = true;
  return $robots;
}
add_filter( 'wp_robots', 'zaprazi_2_legacy_archive_wp_robots', 99 );
function zaprazi_2_legacy_archive_exclude_sitemap_taxonomy( $excluded, $taxonomy ) {
  return in_array( $taxonomy, array( 'category', 'post_tag' ), true ) ? true : $excluded;
}
add_filter( 'wpseo_sitemap_exclude_taxonomy', 'zaprazi_2_legacy_archive_exclude_sitemap_taxonomy', 10, 2 );
