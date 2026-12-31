<?php
/* ZP_RELEASE_0_8_269 */
/*
Template Name: Zápraží — Madlo k WC pro seniory
*/
$zp_support_price_date = current_time( 'Y-m-d' );
$zp_support_prices_fresh = $zp_support_price_date >= '2026-12-31' && $zp_support_price_date <= '2027-01-30';
get_header();
?>
<main id="main-content" class="zp-editorial-long-hero zp-bathroom-editorial" tabindex="-1">
  <section class="zp-hero">
    <div class="zp-wrap">
      <p class="zp-kicker">Zápraží · WC · Opora</p>
      <h1>Madlo k WC pro seniory: pevné do zdi, nebo toaletní opora?</h1>
      <p class="zp-lead">Nejdřív rozhodněte, jestli máte bezpečně ověřené kotvení do stěny. Pokud ano, může dávat smysl pevné madlo. Pokud ne, porovnejte toaletní oporu, která není závislá na nosnosti konkrétní stěny.</p>
      <div class="zp-hero-actions">
        <a class="zp-btn" href="#poradce-opora-wc">Spustit poradce</a>
        <a class="zp-text-link" href="<?php echo esc_url( home_url( '/nastavec-na-wc-pro-seniory/' ) ); ?>">Řeším spíš nízké WC</a>
        <a class="zp-text-link" href="#rozhodnuti-opora-wc">Co udělat podle situace</a>
        <a class="zp-text-link" href="#kontrola-opory-u-wc">Co ověřit před výběrem</a>
        <a class="zp-text-link" href="<?php echo esc_url( home_url( '/madlo-na-sadrokarton-u-wc/#kontroly-madla-sadrokarton' ) ); ?>">Madlo do sádrokartonu: co před montáží ověřit</a>
        <a class="zp-text-link" href="<?php echo esc_url( home_url( '/co-zmerit-v-koupelne-pred-vyberem-pomucky/#mereni-wc' ) ); ?>">Změřit místo a podklad pro oporu</a>
        <a class="zp-text-link" href="#srovnani-madel-a-opor">Srovnat 2 modely a ceny</a>
        <a class="zp-text-link" href="#mereni-a-nabidka-opory">Schéma měření a úplná cena</a>
      </div>
      <p class="zp-muted-copy">Pokud se potíže objevují hlavně při noční cestě z postele na WC, samotná pomůcka nemusí stačit. <a class="zp-text-link" href="<?php echo esc_url( home_url( '/nocni-cesta-z-postele-na-wc/' ) ); ?>">Projít celou noční trasu a kontrolní seznam</a>.</p>
    </div>
  </section>

  <section id="poradce-opora-wc" class="zp-wrap zp-advisor-section">
    <div class="zp-panel">
      <p class="zp-kicker">Domácí poradce · Opora u WC</p>
      <h2>Je bezpečné kotvení madla do stěny opravdu ověřené?</h2>
      <p>Neptáme se na diagnózu. Rozhodujeme podle přesunu, místa úchopu, prostoru, nosnosti a ověřeného kotvení.</p>

      <div id="zp-toilet-support-advisor" class="zp-advisor-form" role="form">
        <details id="zp-toilet-support-needs-stage" class="zp-bath-needs-stage" open>
          <summary>1. Vaše potřeby a způsob přesunu</summary>
          <div class="zp-bath-needs-fields">
            <p class="zp-advisor-stage-intro">Vyberte skutečnou situaci. Pokud si nejste jistí, odpovězte „Nevím“.</p>
        <fieldset class="zp-fieldset" data-zp-support-required="transferAbility">
          <legend>Jak člověk sedá na WC a vstává?</legend>
          <label class="zp-choice"><input type="radio" name="transferAbility" value="independent" required><span><strong>Samostatně</strong></span></label>
          <label class="zp-choice"><input type="radio" name="transferAbility" value="steadying"><span><strong>Potřebuje stabilní oporu rukama</strong></span></label>
          <label class="zp-choice"><input type="radio" name="transferAbility" value="person_assist"><span><strong>Je potřeba fyzická pomoc druhé osoby</strong></span></label>
          <label class="zp-choice"><input type="radio" name="transferAbility" value="unknown"><span><strong>Nevím</strong></span></label>
        </fieldset>

        <fieldset class="zp-fieldset" data-zp-support-required="wallFixing">
          <legend>Je ověřeno bezpečné kotvení do skutečně nosného podkladu?</legend>
          <label class="zp-choice"><input type="radio" name="wallFixing" value="verified" required><span><strong>Ano</strong><small>Materiál zdi a způsob kotvení jsou ověřené.</small></span></label>
          <label class="zp-choice"><input type="radio" name="wallFixing" value="unverified"><span><strong>Ne, zatím neověřeno</strong></span></label>
          <label class="zp-choice"><input type="radio" name="wallFixing" value="not_possible"><span><strong>Kotvení do stěny není možné</strong></span></label>
          <label class="zp-choice"><input type="radio" name="wallFixing" value="unknown"><span><strong>Nevím</strong></span></label>
        </fieldset>

        <fieldset class="zp-fieldset">
          <legend>Pouze u samostatné toaletní opory P2015: pasuje kolem WC rozměry i způsobem upevnění?</legend>
          <label class="zp-choice"><input type="radio" name="supportFrameFit" value="yes"><span><strong>Ano, ověřeno</strong><small>Šířka 53–63 cm, hloubka 47 cm a upevnění včetně rozteče otvorů 14,4 cm vyhovují.</small></span></label>
          <label class="zp-choice"><input type="radio" name="supportFrameFit" value="no"><span><strong>Ne</strong></span></label>
          <label class="zp-choice"><input type="radio" name="supportFrameFit" value="unknown"><span><strong>Nevím</strong></span></label>
        </fieldset>

        <fieldset class="zp-fieldset" data-zp-support-required="loadFit">
          <legend>Je ověřeno, že nosnost konkrétní pomůcky bezpečně vyhovuje?</legend>
          <label class="zp-choice"><input type="radio" name="loadFit" value="yes" required><span><strong>Ano</strong></span></label>
          <label class="zp-choice"><input type="radio" name="loadFit" value="no"><span><strong>Ne</strong></span></label>
          <label class="zp-choice"><input type="radio" name="loadFit" value="unknown"><span><strong>Nevím</strong></span></label>
        </fieldset>

        <fieldset class="zp-fieldset">
          <legend>Jak dlouho bude řešení pravděpodobně potřeba?</legend>
          <label class="zp-choice"><input type="radio" name="duration" value="short_term"><span><strong>Spíš dočasně</strong></span></label>
          <label class="zp-choice"><input type="radio" name="duration" value="long_term"><span><strong>Spíš dlouhodobě</strong></span></label>
          <label class="zp-choice"><input type="radio" name="duration" value="unknown" checked><span><strong>Nevím</strong></span></label>
        </fieldset>

          </div>
        </details>
        <section id="zp-toilet-support-preview" class="zp-result" tabindex="-1" aria-live="polite" hidden></section>
        <section id="zp-toilet-support-fit-stage" class="zp-bathroom-fit-stage" aria-labelledby="zp-toilet-support-fit-title" hidden>
          <h3 id="zp-toilet-support-fit-title">2. Ověřte nosnost a rozměry konkrétní pomůcky</h3>
          <p class="zp-muted-copy zp-fit-measurement-help">Nevíte, co změřit pro oporu u WC a jak prověřit podklad? <a class="zp-text-link" href="<?php echo esc_url( home_url( '/co-zmerit-v-koupelne-pred-vyberem-pomucky/#mereni-wc' ) ); ?>" target="_blank" rel="noopener noreferrer">Praktický kontrolní návod (nová karta)</a>. Rozměry samy o sobě nezaručují bezpečné použití.</p>
          <p>V předchozím kroku jste viděli model i technické údaje. Teď ověřte, zda vyhovují člověku a prostředí doma. Při nejistotě vyberte <strong>Nevím</strong>.</p>
        </section>
        <div id="zp-toilet-support-errors" class="zp-advisor-errors" role="alert" aria-live="assertive" hidden></div>
        <div class="zp-advisor-action">
          <button class="zp-btn zp-submit" type="button" id="zp-toilet-support-submit">1. Ukázat možný výrobek</button>
        </div>
        <p class="zp-privacy-note">Odpovědi zůstávají v prohlížeči. Do affiliate ani analytiky neposíláme kombinaci odpovědí.</p>
      </div>

      <section id="zp-toilet-support-result" class="zp-result" aria-live="polite" tabindex="-1" hidden></section>
    </div>
  </section>

  <section class="zp-section zp-section-soft">
    <div class="zp-wrap">
      <p class="zp-kicker">Dvě různé cesty</p>
      <h2 class="zp-section-title">Nástěnné madlo a toaletní opora řeší jiný instalační problém.</h2>
      <div class="zp-decision-grid">
        <article class="zp-decision-card"><h3>Pevné madlo do zdi</h3><p>UNIZDRAV P2131 je pevné protiskluzové madlo v délkách 30, 40 a 45 cm. Samotná deklarovaná nosnost výrobku ale neříká nic o nosnosti konkrétní montáže.</p></article>
        <article class="zp-decision-card"><h3>Toaletní opora</h3><p>UNIZDRAV P2015 je výškově i šířkově nastavitelný rám. Hodí se tam, kde potřebujete oporu na obou stranách a nechcete být závislí na neověřeném kotvení do stěny.</p></article>
      </div>
    </div>
  </section>

  <section id="srovnani-madel-a-opor" class="zp-section" aria-labelledby="srovnani-opor-nadpis">
    <div class="zp-wrap">
      <p class="zp-kicker">Konkrétní modely · dvě různé konstrukce</p>
      <h2 id="srovnani-opor-nadpis" class="zp-section-title">Madlo k WC vs. toaletní opora: rozměry, nosnost a náklady pořízení</h2>
      <p>Pevné madlo vyžaduje bezpečné ukotvení, zatímco rámová opora vyžaduje kompatibilní mísu a dostatek volného prostoru. Následující příklady nejsou pořadím nejlepších výrobků. Oba modely patří do již ověřeného shortlistu poradce; vhodnost konkrétní sestavy se musí prověřit zvlášť.</p>
      <div class="zp-walker-compare-grid zp-walker-compare-grid-two">
        <article class="zp-walker-compare-card">
          <h3>UNIZDRAV P2131</h3><p class="zp-walker-compare-model">Pevné plastové protiskluzové madlo</p>
          <?php if ( $zp_support_prices_fresh ) : ?><p><strong>343–449 Kč</strong> · rozmezí tří zobrazených variant v katalogu 31. 12. 2026; bez instalace.</p><?php else : ?><p>Aktuální cenu a variantu ověřte v katalogu.</p><?php endif; ?>
          <dl><div><dt>Délky</dt><dd>30 / 40 / 45 cm</dd></div><div><dt>Odstup od stěny</dt><dd>5,5 cm</dd></div><div><dt>Nosnost výrobku</dt><dd>100 kg</dd></div><div><dt>Hmotnost podle délky</dt><dd>0,4 / 0,5 / 0,55 kg</dd></div><div><dt>Dodané šrouby</dt><dd>6 ks</dd></div><div><dt>Konstrukce</dt><dd>Pevná nástěnná</dd></div></dl>
          <p>Dodané šrouby nejsou důkaz kompatibility s vaší stěnou. Podklad, upevnění, polohu a očekávaný způsob zatěžování musí posoudit kompetentní montážník. Nevybírejte délku pouze podle ceny.</p>
          <p class="zp-muted-copy">Zdroj parametrů: produktový list UNIZDRAV P2131, kontrola 28. 11. 2026.</p><p><a class="zp-link-btn" href="#poradce-opora-wc">Ověřit vhodnost a možnosti pořízení</a></p>
        </article>
        <article class="zp-walker-compare-card">
          <h3>UNIZDRAV P2015</h3><p class="zp-walker-compare-model">Nastavitelná rámová toaletní opora</p>
          <?php if ( $zp_support_prices_fresh ) : ?><p><strong>1 210 Kč</strong> · katalogová cena 31. 12. 2026; bez případné montáže a dopravy.</p><?php else : ?><p>Aktuální cenu ověřte v katalogu.</p><?php endif; ?>
          <dl><div><dt>Celková šířka</dt><dd>53–63 cm</dd></div><div><dt>Hloubka</dt><dd>47 cm</dd></div><div><dt>Výška</dt><dd>64–74 cm</dd></div><div><dt>Nosnost</dt><dd>100 kg</dd></div><div><dt>Rozteč upevnění</dt><dd>14,4 cm</dd></div><div><dt>Materiál</dt><dd>Hliník</dd></div></dl>
          <p>Rozsah šířky rámu není rozsahem šířky WC mísy. Ověřte způsob uchycení v návodu, polohu přívodů, přístup k nádržce i dostatek místa pro chodidla. Rám nesmí být nestabilní.</p>
          <p class="zp-muted-copy">Zdroj parametrů: produktový list UNIZDRAV P2015, kontrola 28. 11. 2026.</p><p><a class="zp-link-btn" href="#poradce-opora-wc">Ověřit vhodnost a možnosti pořízení</a></p>
        </article>
      </div>
      <p class="zp-muted-copy">Technické podklady načtené 28. 11. 2026, ceny znovu ověřené 31. 12. 2026. Ceny představují časově omezený snímek, nikoli nabídku Zápraží, potvrzenou dostupnost ani hrazenou cenu. Po uplynutí kontrolního intervalu se skryjí. Zdrojové odkazy nejsou partnerské nákupní výzvy.</p>
      <h3>Modelová koupelna: mezi stěnou a skříňkou je 58 cm</h3>
      <p>Pokud je nejmenší skutečná volná šířka 58 cm, rám nastavený na 53 cm by měl čistě geometricky celkový rozdíl 5 cm; při nastavení 63 cm by naopak chybělo 5 cm. Tato čísla nejsou bezpečnostní rezervou ani potvrzením, že se člověk může mezi rámem a stěnou pohybovat. Zkontrolujte skutečné umístění mísy, vhodné upevnění, přístup, pohyb paží a nohou a možnost bezpečného přesunu. U pevného madla je rozhodující jiné měření: poloha dosažitelného úchopu a skutečný nosný podklad.</p>
      <h3>Kolik stojí celé řešení, nikoli jen samotné madlo?</h3>
      <p>Vyžádejte cenu konkrétní délky madla, vhodného montážního materiálu a práce. Například pokud máte hypotetickou nabídku na pomůcku za 400 Kč a instalaci včetně spojovacího materiálu za 1 200 Kč, celkem jde o 1 600 Kč. Je to výhradně příklad součtu, ne zjištěná cena montáže. U rámové opory porovnejte cenu dodávky, případné sestavení a kontrolu uchycení. Levnější výrobek nemusí znamenat levnější bezpečnou sestavu.</p>
      <h3>Co přesně říci prodejci nebo montážníkovi</h3>
      <ul class="zp-checklist"><li>Uveďte kód a délku madla nebo kód rámu, ne pouze obecný název výrobku.</li><li>U rámu si vyžádejte potvrzení způsobu připevnění k vaší míse a potřebného prostoru.</li><li>U madla nechte určit vhodný podklad a upevnění; fotografie obkladu sama nestačí.</li><li>Ověřte celkovou cenu, dodání, návod a podmínky výměny či vrácení.</li><li>Pokud je způsob přesunu nejistý, nejprve domluvte odborné posouzení.</li></ul>
      <p><a class="zp-btn" href="#poradce-opora-wc">Ověřit konkrétní řešení v poradci</a> · <a class="zp-text-link" href="<?php echo esc_url( home_url( '/pomucky-do-koupelny-na-pojistovnu/' ) ); ?>">Prověřit možnosti úhrady</a></p>
    </div>
  </section>

  <section id="mereni-a-nabidka-opory" class="zp-section" aria-labelledby="zp-support-measure-title">
    <div class="zp-wrap">
      <p class="zp-kicker">Od měření ke konkrétní nabídce</p>
      <h2 id="zp-support-measure-title" class="zp-section-title">Jak změřit místo kolem WC a porovnat úplné náklady?</h2>
      <p>Než objednáte rámovou oporu nebo domluvíte montáž nástěnného madla, oddělte tři věci: prostor pro konstrukci, místo potřebné pro pohyb člověka a technickou možnost instalace. Každá může být překážkou, i když ostatní dvě vycházejí. U rámu zkontrolujte skutečné rozměry v pracovní poloze, u nástěnné varianty musí kompetentní montážník ověřit podklad i dosažitelnost zvoleného úchopu.</p>
      <figure class="zp-panel" style="margin:1.5rem 0" aria-labelledby="zp-support-plan-caption">
        <svg viewBox="0 0 640 340" width="640" height="340" style="display:block;width:100%;height:auto;max-width:640px;margin:auto" xmlns="http://www.w3.org/2000/svg" role="img" aria-labelledby="zp-support-plan-title zp-support-plan-desc">
          <title id="zp-support-plan-title">Měření prostoru kolem toalety před výběrem rámové opory</title>
          <desc id="zp-support-plan-desc">Pohled shora na toaletu mezi stěnou a skříňkou. A značí volnou šířku, B dostupnou hloubku, C rozteč montážních otvorů na míse a D plochu, kterou je nutné individuálně posoudit pro přístup a přesun. Nejde o montážní výkres konkrétního výrobku.</desc>
          <rect x="8" y="8" width="624" height="324" rx="16" fill="#f3f5ef"/>
          <defs><pattern id="zp-support-hatch" width="10" height="10" patternUnits="userSpaceOnUse" patternTransform="rotate(45)"><line x1="0" y1="0" x2="0" y2="10" stroke="#90a69a" stroke-width="2"/></pattern></defs>
          <path d="M37 40 H352 M37 40 V282" stroke="#344b42" stroke-width="12" fill="none"/>
          <rect x="318" y="61" width="45" height="197" rx="3" fill="#afc0b5" stroke="#344b42" stroke-width="2"/>
          <rect x="128" y="54" width="102" height="45" rx="5" fill="#dbe5df" stroke="#344b42" stroke-width="2"/>
          <path d="M128 99 H230 V149 Q230 212 179 212 Q128 212 128 149 Z" fill="#fff" stroke="#344b42" stroke-width="3"/>
          <ellipse cx="179" cy="155" rx="33" ry="43" fill="#e2e8e4" stroke="#738e7f" stroke-width="2"/>
          <rect x="90" y="216" width="178" height="67" fill="url(#zp-support-hatch)" stroke="#738e7f" stroke-dasharray="5 4"/>
          <g fill="#31594c"><circle cx="153" cy="106" r="4"/><circle cx="205" cy="106" r="4"/></g>
          <g fill="none" stroke="#31594c" stroke-width="2.5">
            <path d="M48 298 H316 M56 292 L48 298 L56 304 M308 292 L316 298 L308 304"/>
            <path d="M66 51 V282 M60 59 L66 51 L72 59 M60 274 L66 282 L72 274"/>
            <path d="M153 115 H205 M159 110 L153 115 L159 120 M199 110 L205 115 L199 120"/>
          </g>
          <g fill="#20362c" font-family="system-ui,sans-serif" font-size="21" font-weight="700" text-anchor="middle"><text x="182" y="322">A</text><text x="80" y="170">B</text><text x="179" y="137">C</text><text x="179" y="255">D</text></g>
          <g fill="#20362c" font-family="system-ui,sans-serif" font-size="20"><text x="386" y="77">A – volná šířka</text><text x="386" y="112">B – hloubka</text><text x="386" y="147">C – rozteč otvorů</text><text x="386" y="192">D – posoudit</text><text x="386" y="218">prostor pro přesun</text></g>
        </svg>
        <figcaption id="zp-support-plan-caption">Vlastní schematický půdorys, není v měřítku. Šrafovaná plocha neurčuje bezpečnou rezervu. Rozteč a skutečné montážní body musí odpovídat návodu přesného modelu; ilustrace neznázorňuje provedení upevnění P2015.</figcaption>
      </figure>
      <h3>Co měřit u rámové opory a co u nástěnného madla?</h3>
      <div class="zp-decision-grid">
        <article class="zp-decision-card"><h4>Úzký prostor mezi WC a nábytkem</h4><p>Změřte nejmenší volnou šířku v několika výškách, protože skříňka, trubka či topení nemusí zasahovat až k podlaze. U P2015 je katalogový rozsah celkové šířky 53 až 63 cm. Jestliže je volný prostor pouze 51 cm, ani nejmenší uvedená šířka geometricky nevychází. Rozdíl dvou centimetrů se nesnažte napravit neodsouhlasenou úpravou rámu nebo montáží mimo návod.</p></article>
        <article class="zp-decision-card"><h4>Mísa a upevnění rámu</h4><p>U P2015 je v existujících podkladech uvedena rozteč 14,4 cm. Změřte vzdálenost mezi středy skutečných otvorů, nikoli jejich vnější hrany. Rozdíl oproti údaji výrobce znamená, že je nutné vyžádat potvrzení kompatibility. Ani shodná rozteč není dostačující, pokud například tvar mísy brání správnému upevnění nebo rám překáží při použití WC.</p></article>
        <article class="zp-decision-card"><h4>Nejasná stěna a místo úchopu</h4><p>U P2131 se rozhoduje mezi délkami 30, 40 a 45 cm, nikoli mezi třemi univerzálními instalačními polohami. Zaznamenejte místo, kde má být úchop, překážky a dostupný prostor. Nevybírejte šrouby podle vzhledu obkladu a nepředpokládejte, že dodaný montážní materiál vyhovuje každému podkladu. Pokud se montážníkovi nepodaří ověřit bezpečné kotvení, změňte plán řešení, nikoli jen délku madla.</p></article>
      </div>
      <h3>Dvě modelové nabídky: porovnání celkové částky</h3>
      <p>Představme si hypotetickou nabídku na nástěnnou pomůcku za 400 Kč, dopravu 120 Kč a odbornou instalaci včetně vhodného materiálu za 1 200 Kč. Celková částka je 1 720 Kč. Druhá hypotetická nabídka obsahuje rám za 1 150 Kč, dopravu 150 Kč a sjednané sestavení a kontrolu uchycení za 500 Kč, tedy 1 800 Kč. Rozdíl 80 Kč sám o sobě nerozhoduje o vhodnosti. Částky jsou vymyšlené pro ukázku součtu, nikoli ceny prodejce nebo montážní firmy; nejde o zaměnitelné konstrukce. Skutečné nabídky si vyžádejte pro přesnou sestavu a stejný rozsah služeb.</p>
      <p>Rozpočet může změnit nutnost stavební úpravy nebo odborného posouzení. Pokud některý náklad chybí, nepočítejte jej automaticky jako nulu. U již používané pomůcky si ověřte, zda lze bezpečně udržovat a kontrolovat její upevnění a kdo řeší závadu. Nevyměňujte typ opory jen proto, že nákup jiné pomůcky vychází levněji.</p>
      <h3>Co se může změnit, když koupelnu používá více lidí?</h3>
      <p>Neplánujte pouze místo vedle toalety v okamžiku montáže. Pokud koupelnu sdílí další členové rodiny, musí být i po instalaci dosažitelné splachování, hygienické potřeby a dveře. U rámové opory prověřte, zda její konstrukce nezasahuje do běžné cesty místností nebo do prostoru potřebného při úklidu. Když je toaleta blízko sprchy, zakreslete také dveře sprchového koutu v otevřené poloze. Přesunutí nábytku nebo volně položených předmětů může změnit dostupný prostor; neřešte nedostatek místa zásahem do nosných částí pomůcky.</p>
      <p>V pronajatém bytě si před plánováním vrtání ujasněte se správcem nebo majitelem rozsah povolené úpravy. Uvažujete-li o dočasném řešení, ptejte se na možnost pozdější demontáže a na to, co bude po odstranění potřeba opravit. Tyto podmínky mohou ovlivnit celkové náklady, ale nejsou důvodem použít neověřené upevnění. Jestliže žádná z konstrukcí nesplňuje potřebné podmínky, vraťte se k posouzení celé koupelny. Je lepší změnit plán než koupit oporu, kterou nebude možné bezpečně používat.</p>
      <h3>Co dělat, když je v domácnosti už jiné madlo?</h3>
      <p>Neobjednávejte novou konstrukci automaticky vedle stávající opory. Nejprve si ujasněte, proč původní řešení nevyhovuje: může být problém v umístění úchopu, v nízkém sedu nebo v nejistém upevnění. Jestliže je madlo poškozené, viklá se nebo není doložený způsob jeho kotvení, nepovažujte ho za ověřenou oporu. Požádejte kompetentního montážníka o kontrolu skutečné sestavy a případných omezení.</p>
      <p>Při kombinaci nástavce, rámu a madla si nechte potvrdit kompatibilitu všech dílů dohromady. Rozměry vyhovující samostatnému výrobku nemusí vyhovět při současné instalaci více pomůcek. Zvlášť zkontrolujte přístup k upevnění, volný pohyb konstrukce a návod výrobce. Až po ověření technických i funkčních podmínek má smysl rozhodovat, zda ponechat původní pomůcku nebo ji nahradit.</p>
      <h3>Dva vzory dotazu před objednáním</h3>
      <details class="zp-panel"><summary><strong>Dotaz prodejci rámové opory P2015</strong></summary><p>Dobrý den, zvažuji toaletní oporu P2015. Volný prostor kolem mísy je ______ × ______ cm, rozteč otvorů měřená mezi středy je ______ cm, tvar mísy a případné překážky jsou ______. Prosím o aktuální návod, potvrzení kompatibility upevnění a rozsahu nastavení, potřebného prostoru pro montáž, nosnosti konkrétní varianty, ceny s dopravou a možnosti sjednaného sestavení. Jaké jsou podmínky vrácení při zjištění nekompatibility bez použití? Děkuji.</p></details>
      <details class="zp-panel"><summary><strong>Dotaz montážníkovi nástěnného madla P2131</strong></summary><p>Dobrý den, potřebuji posoudit možnost bezpečné instalace madla u WC. Zvažuji P2131, délku zatím nemám potvrzenou. Místo a překážky jsou ______, skutečný nosný podklad je známý / neznámý. Můžete ověřit vhodnost podkladu, přesné provedení upevnění, polohu úchopu a cenu kompletní instalace včetně materiálu? Pokud není kotvení vhodné, prosím o vysvětlení dalšího postupu místo instalace naslepo. Děkuji.</p></details>
      <p class="zp-muted-copy">Vzory jsou pouze text k opsání do vlastní komunikace. Zápraží je neodesílá, neukládá rozměry ani zdravotní údaje. Technické podklady obou modelů jsou uvedené v předchozím srovnání; tato sekce nepřidává nový katalogový údaj ani novou provizní nabídku.</p>
      <p class="zp-disclaimer">Zápraží může získat provizi ze způsobilé nabídky, pokud se zobrazí po ověření vhodnosti v poradci. Cena a provize nemění bezpečnostní podmínky. Technické potvrzení instalace není individuální posouzení přesunu.</p>
      <div class="zp-hero-actions"><a class="zp-btn" href="#poradce-opora-wc">Ověřit vhodnost opory v poradci</a><a class="zp-text-link" href="<?php echo esc_url( home_url( '/madlo-na-sadrokarton-u-wc/#kontroly-madla-sadrokarton' ) ); ?>">Prověřit nejasný podklad</a><a class="zp-text-link" href="<?php echo esc_url( home_url( '/nastavec-na-wc-pro-seniory/#poradce-nastavec-wc' ) ); ?>">Pokud řešíte nízké WC, porovnat nástavec</a></div>
    </div>
  </section>

  <section class="zp-section zp-section-soft" data-zp-context-links="toilet-support">
    <div class="zp-wrap">
      <p class="zp-kicker">Když toto řešení nestačí</p>
      <h2 class="zp-section-title">Potřebujete vyřešit i jiný problém u WC?</h2>
      <p>Opora rukama a výška sedu jsou odlišné věci. Pokud ještě není jasné, co přesně ztěžuje používání toalety, začněte přehledem situací a nevybírejte madlo jen podle ceny.</p>
      <nav aria-label="Související bezpečné kroky">
        <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/koupelna-a-wc/#poradce-koupelna' ) ); ?>">Začít výběrem problému v koupelně a u WC</a></p>
      </nav>
    </div>
  </section>

  <section id="rozhodnuti-opora-wc" class="zp-section zp-section-soft" aria-labelledby="rozhodnuti-opora-wc-nadpis">
    <div class="zp-wrap">
      <p class="zp-kicker">Rozhodnutí před výběrem výrobku</p>
      <h2 id="rozhodnuti-opora-wc-nadpis" class="zp-section-title">Jaký je další krok, když člověk potřebuje oporu při vstávání z WC?</h2>
      <p>Nejdřív rozlište problém s nízkým sedem, nedostatkem opory rukama a nezvládnutým přesunem. Madlo není řešení pro každou z těchto situací.</p>
      <div class="zp-decision-grid">
        <article class="zp-decision-card">
          <h3>Při přesunu je nutné člověka fyzicky zvedat</h3>
          <p><strong>Výběr madla pozastavte.</strong> Nechte odborně ověřit bezpečný způsob přesunu a možnost asistence. Samotné madlo ani rám nenahradí potřebnou pomoc.</p>
        </article>
        <article class="zp-decision-card">
          <h3>Člověk vstane, ale WC je příliš nízké</h3>
          <p><strong>Prověřte výšku sedu a dosah chodidel.</strong> Vyšší sed může v některých situacích pomoci, jindy zhoršit opření noh. Nepřidávejte nástavec bez kontroly rozměrů a stability.</p>
          <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/nastavec-na-wc-pro-seniory/#poradce-nastavec-wc' ) ); ?>">Prověřit nástavec na WC</a></p>
        </article>
        <article class="zp-decision-card">
          <h3>Je potřeba úchop, ale podklad zdi není ověřený</h3>
          <p><strong>Neinstalujte nástěnné madlo naslepo.</strong> Ověřte konstrukci stěny a kotvení; případně s odborníkem porovnejte samostatnou oporu podle skutečných rozměrů WC a prostoru pro nohy.</p>
          <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/madlo-na-sadrokarton-u-wc/#kontroly-madla-sadrokarton' ) ); ?>">Co ověřit při nejasném kotvení</a></p>
        </article>
        <article class="zp-decision-card">
          <h3>Přesun je bezpečně ověřený a rozměry jsou známé</h3>
          <p><strong>Pokračujte bezpečnostním poradcem.</strong> Zohlední způsob přesunu, ověřené kotvení nebo rozměry rámu i nosnost konkrétní pomůcky. Samotné srovnání cen nenahradí technické ověření.</p>
          <p><a class="zp-text-link" href="#poradce-opora-wc">Vybrat vhodný další krok</a></p>
        </article>
      </div>
      <h3>Pracovní list před návštěvou prodejny nebo odborníka</h3>
      <ul class="zp-checklist">
        <li>Problém: nízký sed / chybějící úchop / fyzická pomoc při přesunu: ______.</li>
        <li>Výška WC a místo pro bezpečnou oporu chodidel: ______.</li>
        <li>Volná šířka a hloubka kolem mísy včetně prostoru pro nohy: ______.</li>
        <li>Podklad stěny a možnost odborně ověřeného kotvení: ______.</li>
        <li>Nosnost, montáž a návod přesného kandidátního modelu: ______.</li>
      </ul>
      <p class="zp-disclaimer">Rozměry ani tento seznam nepotvrzují individuální bezpečnost pomůcky. Neznámá nosnost, kotvení či způsob přesunu znamenají odložit výběr konkrétního výrobku.</p>
    </div>
  </section>

  <section id="kontrola-opory-u-wc" class="zp-section" data-zp-editorial-guide="wc-support">
    <div class="zp-wrap">
      <p class="zp-kicker">Praktická kontrola před pořízením</p>
      <h2 class="zp-section-title">Pět kontrol, které rozhodnou, zda je madlo nebo toaletní rám doma použitelné.</h2>
      <p>Samotné slovo „bezpečnostní madlo“ neříká, zda se o něj lze opřít při vstávání z vašeho WC. Nejdřív ověřte způsob přesunu, místo úchopu a instalaci. Pokud člověk potřebuje fyzické zvedání druhou osobou, výběr jednoduchého madla nenahrazuje odborné posouzení přesunu.</p>
      <div class="zp-decision-grid">
        <article class="zp-decision-card">
          <h3>1. Kde člověk potřebuje úchop?</h3>
          <p>Sledujte místo, kam člověk při sedání a vstávání přirozeně dosáhne. Úchop musí být dostupný bez nebezpečného naklánění. Poloha madla u sousedního WC nemusí vyhovovat jinému člověku ani jiné dispozici místnosti.</p>
        </article>
        <article class="zp-decision-card">
          <h3>2. Ověřit skutečný nosný podklad</h3>
          <p>U nástěnného madla rozhoduje nejen výrobek, ale také konstrukce zdi a způsob upevnění. Dlaždice samy o sobě nejsou důkaz bezpečného kotvení. Pokud podklad a vhodné kotvy nejsou odborně ověřené, nepředpokládejte, že se madlo při zatížení udrží.</p>
        </article>
        <article class="zp-decision-card">
          <h3>3. Samostatný rám musí pasovat k WC</h3>
          <p>U rámové toaletní opory zkontrolujte skutečný prostor vedle mísy, upevňovací body, přívody a místo pro nohy. Volně stojící konstrukce není automaticky bezpečná: nerovná podlaha, překážející nohy rámu nebo silné naklánění na jednu stranu mohou vytvořit nové riziko.</p>
        </article>
        <article class="zp-decision-card">
          <h3>4. Ověřit nosnost konkrétní sestavy</h3>
          <p>Deklarovaná nosnost madla nenahrazuje kontrolu montáže. U rámu ověřte nosnost právě dané varianty a stabilitu v prostoru. Neodhadujte vhodnost jen z fotografie ani nepřebírejte parametry jiného modelu.</p>
        </article>
        <article class="zp-decision-card">
          <h3>5. Zkouška pouze bezpečným způsobem</h3>
          <p>Po odborně správné instalaci se řiďte návodem výrobce. Pokud není jasné, zda člověk přesun zvládne, nezkoušejte ho bez bezpečné asistence. U opakovaných potíží má smysl posouzení fyzioterapeutem nebo ergoterapeutem.</p>
        </article>
      </div>
      <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/nastavec-na-wc-pro-seniory/#poradce-nastavec-wc' ) ); ?>">Když je hlavní problém výška WC, řešte raději nástavec</a></p>
      <p class="zp-disclaimer">Tento seznam nezaručuje bezpečný přesun a neurčuje univerzální výšku ani nosnost montáže. Když nejsou instalační a funkční podmínky ověřené, nekupujte konkrétní oporu jen podle výsledku internetového výběru.</p>
      <p class="zp-muted-copy">Podklady ověřeny 11. 10. 2026: <a href="https://www.kentcht.nhs.uk/service/technician-service-occupational-therapy/" target="_blank" rel="noopener">Kent Community Health NHS — odborná instalace madel a ověření podkladu</a>; <a href="https://www.kingstonandrichmond.nhs.uk/patients-and-families/patient-leaflets/toilet-frame" target="_blank" rel="noopener">Kingston and Richmond NHS — rizika samostatných toaletních rámů</a>; <a href="https://www.nzip.cz/clanek/1285-demence-pecujici-osobni-hygiena" target="_blank" rel="noopener">NZIP — orientace a úpravy koupelny</a>. Zahraniční zdroje slouží pro bezpečnostní principy, nikoli pro české úhrady; individuální odborná revize Zápraží není doložená.</p>
    </div>
  </section>

  <section class="zp-section">
    <div class="zp-wrap zp-faq">
      <p class="zp-kicker">Časté otázky</p>
      <h2 class="zp-section-title">Opora u WC: rychlá orientace.</h2>
      <details><summary>Je lepší madlo do zdi, nebo toaletní opora?</summary><p>Záleží hlavně na prostoru a bezpečném kotvení. Pokud je nosný podklad spolehlivě ověřený, může být pevné madlo jednoduché řešení. Pokud kotvení jisté není, dává větší smysl porovnat samostatnou toaletní oporu.</p></details>
      <details><summary>Jak vysoko umístit madlo k WC?</summary><p>Výška a poloha musí odpovídat konkrétnímu úchopu při sedání a vstávání. Univerzální výška neexistuje; důležitější je bezpečný dosah a správné kotvení.</p></details>
      <details><summary>Stačí znát nosnost madla?</summary><p>Ne. Deklarovaná nosnost výrobku neznamená automaticky stejnou nosnost montáže ve zdi. Je potřeba ověřit materiál podkladu, spojovací materiál a způsob instalace.</p></details>
      <details><summary>Kdy online poradce konkrétní oporu nedoporučí?</summary><p>Pokud je při přesunu běžně potřeba fyzické zvedání druhou osobou nebo není ověřená potřebná nosnost. V takové situaci je nejdřív potřeba bezpečný postup přesunu a vhodný typ pomůcky.</p></details>
    </div>
  </section>
</main>
<?php get_footer(); ?>
