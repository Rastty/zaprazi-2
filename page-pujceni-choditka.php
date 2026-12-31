<?php
/* ZP_RELEASE_0_8_270 */
/*
Template Name: Zápraží — Půjčení chodítka
*/
$zp_rental_checked_at = '2026-12-31';
$zp_rental_fresh_through = '2027-01-30';
$zp_rental_today = current_time( 'Y-m-d' );
$zp_rental_is_fresh = $zp_rental_today <= $zp_rental_fresh_through;

get_header();
?>
<main id="main-content" class="zp-editorial-long-hero" tabindex="-1">
  <section class="zp-hero">
    <div class="zp-wrap">
      <p class="zp-kicker">Zápraží · Půjčení pomůcky</p>
      <h1>Půjčení chodítka nebo rollátoru.</h1>
      <p class="zp-lead">Kdy dává pronájem smysl, <?php echo $zp_rental_is_fresh ? 'kolik stojí konkrétní příklady podle ceníků z 31. 12. 2026' : 'jak ověřit cenu místo zastaralých příkladů z roku 2026'; ?> a co si ověřit dřív, než objednáte dopravu nebo složíte kauci.</p>
      <p class="zp-muted-copy">Chcete si půjčit <strong>rollátor se sedátkem</strong>? Než porovnáte sazby, ověřte, jestli zvládá člověk obě brzdy, bezpečné usedání a vstávání. <a class="zp-text-link" href="<?php echo esc_url( home_url( '/rollator-pro-seniory/#rollator-se-sedatkem' ) ); ?>">Podle čeho vybrat bezpečné sedátko a rollátor</a>.</p>
      <div class="zp-hero-actions">
        <a class="zp-btn" data-zp-journey="advisor" href="<?php echo esc_url( home_url( '/#poradce' ) ); ?>">Ověřit vhodný typ v poradci</a>
        <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditka-pro-seniory/#vyber-typu' ) ); ?>">Porovnat typy chodítek</a>
        <a class="zp-text-link" href="#jak-pujcit-choditko">Jak postupovat při půjčení chodítka</a>
        <a class="zp-text-link" href="#ceny">Příklady cen a osm sazeb pro kalkulačku (31. 12. 2026)</a>
        <a class="zp-text-link" href="#pujcovny-choditek-podle-mesta">Půjčovny podle města</a>
        <a class="zp-text-link" href="#pujcovna-choditek-ustecky-kraj">Půjčovna chodítek: Teplice, Most a Ústecký kraj</a>
        <a class="zp-text-link" href="#pujcovna-noano">NOANO: další tři možnosti pronájmu</a>
        <a class="zp-text-link" href="#rozpocet-pujceni-choditka"><?php echo $zp_rental_is_fresh ? 'Spočítat orientační půjčovné' : 'Proč nyní nelze přepočítat starší ceny'; ?></a>
        <a class="zp-text-link" href="#porovnani-koupe-a-pujceni">Porovnat koupi a půjčení</a>
        <a class="zp-text-link" href="#modelovy-rozpocet-choditka">Příklad rozpočtu na 1, 3 a 6 měsíců</a>
        <a class="zp-text-link" href="#pujcovne-a-epoukaz">Kdy se vrací půjčovné</a>
        <a class="zp-text-link" href="#zp-otazky-pujcovna">Připravit telefonát do půjčovny</a>
        <button type="button" class="zp-link-btn zp-paper-print-button" data-zp-paper-print hidden>Vytisknout otázky pro půjčovnu</button>
      </div>
    </div>
  </section>

  <section id="jak-pujcit-choditko" class="zp-section zp-section-soft" aria-labelledby="jak-pujcit-choditko-nadpis">
    <div class="zp-wrap">
      <p class="zp-kicker">Rychlá odpověď · půjčení bez nákupu naslepo</p>
      <h2 id="jak-pujcit-choditko-nadpis" class="zp-section-title">Jak půjčit chodítko nebo rollátor? Čtyři kroky před objednáním.</h2>
      <ol class="zp-guide-steps">
        <li><strong>Nejdřív bezpečný typ.</strong> Pevné čtyřbodové, dvoukolové chodítko a brzděný rollátor nejsou zaměnitelné. Pokud člověk padá, potřebuje fyzickou pomoc nebo nezvládá brzdy, vyžádejte si odborné posouzení. <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditka-pro-seniory/#vyber-typu' ) ); ?>">Porovnat rozdíly mezi typy</a>.</li>
        <li><strong>Ověřte, co půjčovna skutečně nabízí.</strong> Zeptejte se na přesný model, dostupnost, nosnost, výšku madel, šířku průchodů a stav brzd nebo koncovek. <a class="zp-text-link" href="<?php echo esc_url( home_url( '/co-zmerit-pred-vyberem-choditka/#co-zmerit' ) ); ?>">Co předem změřit doma</a>.</li>
        <li><strong>Porovnejte celkovou cenu, ne jen sazbu za den.</strong> Zjistěte minimální dobu pronájmu, měsíční cenu, vratnou kauci, dopravu, vrácení a případné poplatky. Sazby níže jsou příklady z veřejných ceníků, nikoli závaznou nabídkou. <a class="zp-text-link" href="#rozpocet-pujceni-choditka">Jak pracovat s vlastní nabídkou půjčovny</a>.</li>
        <li><strong>Domluvte bezpečné předání.</strong> Před převzetím ověřte funkčnost, návod k přesnému modelu, nastavení a postup při závadě. Neberte automaticky jiný typ jen proto, že je skladem. <a class="zp-text-link" href="#zp-otazky-pujcovna">Pět otázek pro půjčovnu</a>.</li>
      </ol>
      <p class="zp-disclaimer"><strong>Půjčení nezaručuje vhodnost ani úhradu pojišťovnou.</strong> U nejisté stability chůze, brzd nebo přesunu řešte nejprve bezpečný způsob používání s odborníkem. Případný ePoukaz a přímý nákup mají jiné podmínky: <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditko-na-pojistovnu/#rychla-cesta-na-epoukaz' ) ); ?>">Jak postupovat u pojišťovny</a>.</p>
    </div>
  </section>

  <section class="zp-wrap">
    <div class="zp-grid zp-resource-summary">
      <article class="zp-card">
        <p class="zp-kicker">Krátkodobá potřeba</p>
        <h2>Půjčení může být praktičtější.</h2>
        <p>Po operaci, úrazu nebo při čekání na dlouhodobé řešení může pronájem omezit jednorázový výdaj, ale až po bezpečném výběru typu a ověření potřebných parametrů. Samotné zapůjčení neprokazuje, že je pomůcka pro konkrétního člověka vhodná.</p>
      </article>
      <article class="zp-card">
        <p class="zp-kicker">Dlouhodobá potřeba</p>
        <h2>Porovnejte koupi a úhradu.</h2>
        <p>Pokud se očekává dlouhé používání, porovnejte cenu pronájmu s koupí a u zdravotnického prostředku také s možností úhrady na ePoukaz.</p>
      </article>
      <article class="zp-card">
        <p class="zp-kicker">Nejen cena</p>
        <h2>Kauce, doprava a dostupnost.</h2>
        <p>Půjčovny se liší kaucí, minimální cenou, dopravou a místem osobního odběru. Tyto náklady mohou být důležitější než samotná denní sazba.</p>
      </article>
    </div>
  </section>

  <section id="ceny" class="zp-section zp-section-soft">
    <div class="zp-wrap">
      <p class="zp-kicker">Ověřené příklady · 31. 12. 2026</p>
      <h2 class="zp-section-title">Kolik může půjčení chodítka stát.</h2>

      <?php if ( ! $zp_rental_is_fresh ) : ?>
        <p class="zp-stale-evidence"><strong>Pozor:</strong> tyto ceny byly ověřené 31. 12. 2026 a už uplynulo naše 30denní ověřovací období. Berte je jako historický orientační údaj a před objednáním ověřte platnou cenu a dostupnost přímo u půjčovny.</p>
      <?php endif; ?>

      <div class="zp-rental-grid">
        <article class="zp-rental-card">
          <p class="zp-acquisition-label">RehaKomp</p>
          <h3>Čtyřkolové venkovní chodítko</h3>
          <dl>
            <div><dt>Pronájem</dt><dd><?php echo $zp_rental_is_fresh ? '12 Kč / den' : 'historicky 12 Kč / den'; ?></dd></div>
            <div><dt>Měsíc</dt><dd><?php echo $zp_rental_is_fresh ? '360 Kč' : 'historicky 360 Kč'; ?></dd></div>
            <div><dt>Vratná kauce</dt><dd>ověřit u půjčovny (starší příklad: 1 000 Kč)</dd></div>
          </dl>
          <p>RehaKomp uvádí krátkodobé i dlouhodobé pronájmy a dopravu po ČR; dostupnost konkrétního modelu je potřeba ověřit.</p>
          <a class="zp-link-btn" href="https://www.rehakomp.cz/content/18-cenik-pronajmu-pomucek" target="_blank" rel="noopener">Ověřit cenu u RehaKomp</a>
        </article>

        <article class="zp-rental-card">
          <p class="zp-acquisition-label">RehaKomp</p>
          <h3>Pevné čtyřbodové chodítko</h3>
          <dl>
            <div><dt>Pronájem</dt><dd><?php echo $zp_rental_is_fresh ? '10 Kč / den' : 'historicky 10 Kč / den'; ?></dd></div>
            <div><dt>Měsíc</dt><dd><?php echo $zp_rental_is_fresh ? '300 Kč' : 'historicky 300 Kč'; ?></dd></div>
            <div><dt>Vratná kauce</dt><dd>ověřit u půjčovny (starší příklad: 1 000 Kč)</dd></div>
          </dl>
          <p>Nižší cena neznamená, že je tento typ vhodný pro každého. U pevného chodítka je důležité, zda ho člověk zvládá při kroku bezpečně posouvat.</p>
          <a class="zp-link-btn" href="https://www.rehakomp.cz/content/18-cenik-pronajmu-pomucek" target="_blank" rel="noopener">Ověřit cenu u RehaKomp</a>
        </article>

        <article class="zp-rental-card">
          <p class="zp-acquisition-label">MEYRA ČR</p>
          <h3>Chodítko — kategorie půjčovny</h3>
          <dl>
            <div><dt>1 týden</dt><dd><?php echo $zp_rental_is_fresh ? '250 Kč' : 'historicky 250 Kč'; ?></dd></div>
            <div><dt>1 měsíc</dt><dd><?php echo $zp_rental_is_fresh ? '600 Kč' : 'historicky 600 Kč'; ?></dd></div>
            <div><dt>Vratná kauce</dt><dd><?php echo $zp_rental_is_fresh ? '1 000 Kč' : 'historicky 1 000 Kč'; ?></dd></div>
          </dl>
          <p>MEYRA uvádí, že chodítka nezaváží a půjčovné se při následném nákupu může za stanovených podmínek odečíst od prodejní ceny.</p>
          <a class="zp-link-btn" href="https://www.meyra.cz/cenik-meyra.html" target="_blank" rel="noopener">Ověřit cenu u MEYRA</a>
        </article>
      </div>
      <h3>Další konstrukce: když pevné chodítko nebo běžný rollátor nestačí</h3>
      <p>Nejprve si s odborníkem potvrďte, který typ opory člověk skutečně bezpečně zvládá. Následující příklady pomáhají porovnat náklady na již vybranou konstrukci, nikoli rozhodovat o její vhodnosti.</p>
      <div class="zp-rental-grid">
        <article class="zp-rental-card">
          <p class="zp-acquisition-label">RehaKomp · krokovací</p>
          <h3>Čtyřbodové krokovací chodítko</h3>
          <dl><div><dt>Den</dt><dd><?php echo $zp_rental_is_fresh ? '11 Kč' : 'historicky 11 Kč'; ?></dd></div><div><dt>Měsíc</dt><dd><?php echo $zp_rental_is_fresh ? '330 Kč' : 'historicky 330 Kč'; ?></dd></div><div><dt>Kauce a doprava</dt><dd>ověřit</dd></div></dl>
          <p>Zeptejte se na přesnou konstrukci a způsob posouvání; krokovací a pevné chodítko nejsou automaticky zaměnitelné.</p>
        </article>
        <article class="zp-rental-card">
          <p class="zp-acquisition-label">RehaKomp · pultové</p>
          <h3>Chodítko s pultem</h3>
          <dl><div><dt>Den</dt><dd><?php echo $zp_rental_is_fresh ? '16 Kč' : 'historicky 16 Kč'; ?></dd></div><div><dt>Měsíc</dt><dd><?php echo $zp_rental_is_fresh ? '480 Kč' : 'historicky 480 Kč'; ?></dd></div><div><dt>Kauce a doprava</dt><dd>ověřit</dd></div></dl>
          <p>Vyžádejte si výšku a rozměry opěrné plochy, celkovou šířku, nosnost a návod přesného modelu. Použití posuďte s odborníkem.</p>
        </article>
        <article class="zp-rental-card">
          <p class="zp-acquisition-label">RehaKomp · odlehčené</p>
          <h3>Venkovní odlehčené chodítko</h3>
          <dl><div><dt>Den</dt><dd><?php echo $zp_rental_is_fresh ? '16 Kč' : 'historicky 16 Kč'; ?></dd></div><div><dt>Měsíc</dt><dd><?php echo $zp_rental_is_fresh ? '480 Kč' : 'historicky 480 Kč'; ?></dd></div><div><dt>Kauce a doprava</dt><dd>ověřit</dd></div></dl>
          <p>Ověřte skutečnou hmotnost, rozměry ve složeném stavu a způsob brzdění. Samotné označení „odlehčené“ tyto údaje nenahrazuje.</p>
        </article>
        <article class="zp-rental-card">
          <p class="zp-acquisition-label">RehaKomp · trojfunkční</p>
          <h3>Čtyřbodové krokovací chodítko trojfunkční</h3>
          <dl><div><dt>Den</dt><dd><?php echo $zp_rental_is_fresh ? '12 Kč' : 'historicky 12 Kč'; ?></dd></div><div><dt>Měsíc</dt><dd><?php echo $zp_rental_is_fresh ? '360 Kč' : 'historicky 360 Kč'; ?></dd></div><div><dt>Kauce a doprava</dt><dd>ověřit</dd></div></dl>
          <p>Nechte si vysvětlit konkrétní funkce dodávaného modelu a způsob zajištění konstrukce. Název kategorie sám neurčuje bezpečné nastavení.</p>
        </article>
        <article class="zp-rental-card">
          <p class="zp-acquisition-label">RehaKomp · dvojúrovňové</p>
          <h3>Dvojúrovňové čtyřbodové chodítko</h3>
          <dl><div><dt>Den</dt><dd><?php echo $zp_rental_is_fresh ? '12 Kč' : 'historicky 12 Kč'; ?></dd></div><div><dt>Měsíc</dt><dd><?php echo $zp_rental_is_fresh ? '360 Kč' : 'historicky 360 Kč'; ?></dd></div><div><dt>Kauce a doprava</dt><dd>ověřit</dd></div></dl>
          <p>Ověřte výšku obou úrovní úchopů a s odborníkem bezpečný způsob použití. Neberte druhou úroveň jako automatickou náhradu pomoci při vstávání.</p>
        </article>
      </div>
      <p class="zp-muted-copy">Zdroj všech pěti kategorií: <a class="zp-text-link" href="https://www.rehakomp.cz/content/18-cenik-pronajmu-pomucek" target="_blank" rel="noopener noreferrer">veřejný ceník RehaKomp</a>, kontrola 31. 12. 2026. Ceník neuvádí závaznou dostupnost ani přesný model. <a class="zp-text-link" href="#rozpocet-pujceni-choditka"><?php echo $zp_rental_is_fresh ? 'Přejít k přepočtu půjčovného' : 'Spočítat z vlastní aktuální nabídky'; ?></a> · <a class="zp-text-link" href="<?php echo esc_url( home_url( '/co-zmerit-pred-vyberem-choditka/#co-zmerit' ) ); ?>">Připravit potřebná měření</a>.</p>
      <p class="zp-muted-copy">Před rozhodnutím si ověřte celkové náklady, přesný model a termín vrácení. <a class="zp-text-link" href="#zp-otazky-pujcovna">Připravit pět otázek pro půjčovnu</a>.</p>
    </div>
  </section>

  <section id="rozpocet-pujceni-choditka" class="zp-section" data-zp-rental-budget>
    <div class="zp-wrap">
      <p class="zp-kicker">Rozpočet bez zadávání osobních údajů</p>
      <h2 class="zp-section-title"><?php echo $zp_rental_is_fresh ? 'Kolik může stát půjčení na jeden, tři nebo šest měsíců?' : 'Proč nyní nepřepočítáváme starší ceny půjčoven?'; ?></h2>
      <p><?php if ( $zp_rental_is_fresh ) : ?>Porovnejte násobek ověřené měsíční sazby pro konkrétní kategorii pomůcky.<?php else : ?>Starší měsíční sazby již nepřepočítáváme. Nejdřív ověřte aktuální cenu a dostupnost bezpečně vybraného typu přímo u půjčovny.<?php endif; ?> Nejde o cenovou nabídku ani automatické doporučení typu chodítka: ten musí nejprve projít <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditka-pro-seniory/' ) ); ?>">bezpečným výběrem</a>. Výsledek neobsahuje vratnou kauci, dopravu ani případné individuální slevy.</p>
      <?php if ( $zp_rental_is_fresh ) : ?>
        <form id="zp-walker-rental-budget" class="zp-rental-budget" hidden>
          <div class="zp-rental-budget-fields">
            <label for="zp-rental-budget-model"><strong>Příklad sazby půjčovny</strong>
              <select id="zp-rental-budget-model" name="model">
                <option value="rehakomp-rollator" data-monthly-price="360" data-provider="RehaKomp" data-model="Čtyřkolové venkovní chodítko">RehaKomp · čtyřkolové venkovní · 360 Kč/měsíc</option>
                <option value="rehakomp-fixed" data-monthly-price="300" data-provider="RehaKomp" data-model="Pevné čtyřbodové chodítko">RehaKomp · pevné čtyřbodové · 300 Kč/měsíc</option>
                <option value="rehakomp-stepping" data-monthly-price="330" data-provider="RehaKomp" data-model="Čtyřbodové krokovací chodítko">RehaKomp · krokovací · 330 Kč/měsíc</option>
                <option value="rehakomp-platform" data-monthly-price="480" data-provider="RehaKomp" data-model="Chodítko s pultem">RehaKomp · pultové · 480 Kč/měsíc</option>
                <option value="rehakomp-light" data-monthly-price="480" data-provider="RehaKomp" data-model="Venkovní odlehčené chodítko">RehaKomp · odlehčené · 480 Kč/měsíc</option>
                <option value="rehakomp-stepping-3" data-monthly-price="360" data-provider="RehaKomp" data-model="Čtyřbodové krokovací chodítko trojfunkční">RehaKomp · trojfunkční · 360 Kč/měsíc</option>
                <option value="rehakomp-two-level" data-monthly-price="360" data-provider="RehaKomp" data-model="Dvojúrovňové čtyřbodové chodítko">RehaKomp · dvojúrovňové · 360 Kč/měsíc</option>
                <option value="meyra-walker" data-monthly-price="600" data-provider="MEYRA" data-model="Chodítko — kategorie půjčovny">MEYRA · chodítko v půjčovně · 600 Kč/měsíc</option>
              </select>
            </label>
            <label for="zp-rental-budget-months"><strong>Jak dlouho přibližně?</strong>
              <select id="zp-rental-budget-months" name="months">
                <option value="1">1 měsíc</option>
                <option value="3">3 měsíce</option>
                <option value="6">6 měsíců</option>
              </select>
            </label>
          </div>
          <button type="submit" class="zp-btn">Spočítat orientační půjčovné</button>
          <output id="zp-rental-budget-result" class="zp-rental-budget-result" role="status" aria-live="polite"></output>
        </form>
        <noscript><p class="zp-disclaimer">Pro orientační přepočet je potřeba JavaScript. Ověřené měsíční sazby jsou uvedené výše, takže ceníky a odkazy zůstávají dostupné i bez něj.</p></noscript>
      <?php else : ?>
        <p class="zp-stale-evidence"><strong>Přepočet není k dispozici:</strong> podkladové sazby jsme naposledy ověřili 31. 12. 2026. Po uplynutí ověřovacího období je nejprve potřeba znovu prověřit skutečné ceny přímo u půjčoven; zastaralé částky nechceme násobit.</p>
      <?php endif; ?>
      <div class="zp-system-empty" aria-labelledby="zp-vlastni-nabidka-nadpis">
        <h3 id="zp-vlastni-nabidka-nadpis">Máte vlastní aktuální nabídku od půjčovny?</h3>
        <p>Zadejte měsíční částku, kterou vám přímo sdělila půjčovna pro <strong>již bezpečně vybraný typ a model</strong>. Spočítáme pouze orientační násobek na jeden, tři nebo šest měsíců. Není to náš aktuální ceník a zadanou cenu nikam neodesíláme ani neukládáme.</p>
        <form id="zp-walker-own-quote-budget" class="zp-rental-budget" aria-labelledby="zp-vlastni-nabidka-nadpis" hidden>
          <div class="zp-rental-budget-fields">
            <label for="zp-walker-own-quote-monthly"><strong>Ověřená měsíční cena půjčovného (Kč)</strong>
              <input id="zp-walker-own-quote-monthly" type="number" min="1" max="100000" step="1" inputmode="numeric" required>
            </label>
            <label for="zp-walker-own-quote-months"><strong>Doba používání</strong>
              <select id="zp-walker-own-quote-months">
                <option value="1">1 měsíc</option>
                <option value="3">3 měsíce</option>
                <option value="6">6 měsíců</option>
              </select>
            </label>
          </div>
          <button type="submit" class="zp-btn">Spočítat z vlastní nabídky</button>
          <output id="zp-walker-own-quote-result" class="zp-rental-budget-result" role="status" aria-live="polite"></output>
        </form>
        <noscript><p class="zp-disclaimer">Pro místní výpočet vlastní nabídky je potřeba JavaScript. Nic se neposílá na server.</p></noscript>
        <p class="zp-muted-copy">Výpočet <strong>nezahrnuje kauci, dopravu, vratné poplatky ani minimální účtování</strong>. U více měsíců může mít půjčovna jiný dlouhodobý tarif; skutečnou konečnou cenu, dostupnost a podmínky vrácení si vždy potvrďte přímo u ní. Výpočet neposuzuje zdravotní vhodnost pomůcky.</p>
      </div>
      <p class="zp-muted-copy">Sazby ověřené 31. 12. 2026: <a href="https://www.rehakomp.cz/content/18-cenik-pronajmu-pomucek" target="_blank" rel="noopener">RehaKomp</a> a <a href="https://www.meyra.cz/cenik-meyra.html" target="_blank" rel="noopener">MEYRA</a>. Násobek měsíční sazby je pouze orientační; půjčovna může uplatnit minimální účtování, individuální dlouhodobé podmínky či dopravu. Kauce je samostatný dočasný výdaj, nikoliv automaticky cena pronájmu. Před objednáním ověřte aktuální termín, model a konečnou částku u poskytovatele.</p>
    </div>
  </section>

  <section id="pujcovne-a-epoukaz" class="zp-section" aria-labelledby="zp-rent-to-buy-title">
    <div class="zp-wrap">
      <p class="zp-kicker">Půjčení před nákupem · konkrétní podmínky</p>
      <h2 id="zp-rent-to-buy-title" class="zp-section-title">Vrátí půjčovna půjčovné, když chodítko později koupíte nebo získáte na ePoukaz?</h2>
      <p class="zp-guide-quick-answer"><strong>U některých půjčoven ano, ale není to obecný nárok.</strong> Rozlišujte obchodní podmínky konkrétního poskytovatele a úhradu zdravotní pojišťovny. Před podpisem smlouvy si případné započtení půjčovného nechte potvrdit písemně.</p>
      <div class="zp-decision-grid">
        <article class="zp-decision-card">
          <h3>1. Půjčení a následná koupě u MEYRA</h3>
          <p>V ceníku platném od 1. 1. 2026 MEYRA uvádí možnost odečíst cenu pronájmu při následném nákupu pomůcky od její prodejní ceny. Potvrďte, že se tato podmínka vztahuje právě na zvolený model, délku půjčení a plánovaný nákup.</p>
        </article>
        <article class="zp-decision-card">
          <h3>2. Půjčení a následný výdej na poukaz</h3>
          <p>Podle téhož ceníku může MEYRA při dodání poukazu schváleného pojišťovnou na vlastní novou či repasovanou pomůcku vrátit u chodítka půjčovné nejvýše za jeden měsíc. Podmínky konkrétního výdeje a výši vrácené částky potvrďte předem. Nejde o proplacení účtenky pojišťovnou.</p>
        </article>
        <article class="zp-decision-card">
          <h3>3. Přímý nákup bez poukazu</h3>
          <p>VZP vysvětluje, že soukromě zaplacené chodítko nelze dodatečně uhradit přímo pacientovi ani s následným doporučením lékaře. Chcete-li prověřit úhradu, nejprve řešte předpis a výdej. Nespoléhejte na budoucí vrácení peněz, pokud nemáte potvrzené podmínky.</p>
        </article>
      </div>
      <h3>Kolik peněz budete potřebovat při převzetí?</h3>
      <div class="zp-system-empty">
        <p><strong>Příklad podle ceníku MEYRA zobrazeného 31. 12. 2026:</strong> týdenní pronájem kategorie chodítek 250 Kč, měsíční 600 Kč a hotovostní vratná kauce 1 000 Kč. Při platbě za měsíc a složení kauce jde o počáteční výdaj 1 600 Kč. Při plném vrácení kauce zůstane náklad 600 Kč před případným započtením půjčovného, cestovními náklady či dalšími poplatky.</p>
        <p>Poskytovatel uvádí, že chodítka nedováží; počítejte tedy s vlastní cestou nebo sjednanou alternativou. Podle jeho ceníku se při znečištění či poškození mohou náklady odečíst z kauce. Skutečné podmínky a cenu si nechte potvrdit přímo před objednáním.</p>
      </div>
      <h3>Co si nechat potvrdit před podpisem smlouvy</h3>
      <ol class="zp-guide-steps">
        <li>Je možné započíst půjčovné právě u mého bezpečně vybraného typu a modelu?</li>
        <li>Jaký je časový limit, jaké doklady potřebuji a co platí při odlišném modelu?</li>
        <li>Jaká část půjčovného bude případně započtena nebo vrácena a jak se vypořádá kauce?</li>
        <li>Co se stane, když se schválení či výdej poukazu opozdí, nebo se vhodný typ změní?</li>
      </ol>
      <p><strong>Dokud není vrácení půjčovného písemně potvrzené, počítejte s celou cenou pronájmu.</strong> Neodkládejte odborné posouzení ani neměňte typ pomůcky kvůli slevě.</p>
      <p class="zp-muted-copy">Podklady zobrazené 28. 11. 2026: <a class="zp-text-link" href="https://www.meyra.cz/cenik-meyra.html" target="_blank" rel="noopener noreferrer">ceník a podmínky MEYRA (platnost od 1. 1. 2026, změna cen vyhrazena)</a> a <a class="zp-text-link" href="https://www.vzp.cz/o-nas/tiskove-centrum/otazky-tydne/proplaceni-choditka" target="_blank" rel="noopener noreferrer">VZP — pravidla úhrady předem zakoupeného chodítka</a>. Zápraží nepotvrzuje individuální nárok, dostupnost ani závaznou cenu.</p>
      <p><a class="zp-text-link" href="#porovnani-koupe-a-pujceni">Spočítat náklady bez předpokládané slevy</a> · <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditko-na-pojistovnu/#kdyz-cekate-na-epoukaz' ) ); ?>">Postup při čekání na ePoukaz</a></p>
    </div>
  </section>

  <section id="porovnani-koupe-a-pujceni" class="zp-section zp-section-soft" aria-labelledby="zp-walker-cost-heading">
    <div class="zp-wrap">
      <p class="zp-kicker">Vlastní nabídky · skutečné náklady</p>
      <h2 id="zp-walker-cost-heading" class="zp-section-title">Koupit, nebo půjčit? Porovnejte celkový rozpočet.</h2>
      <p>Máte dvě aktuální cenové nabídky na již bezpečně ověřenou, srovnatelnou pomůcku? Zjistěte, jak se liší náklady za stejnou dobu a kolik peněz budete potřebovat včetně vratné kauce. Částky nezískáváme z ceníku ani je nikam neodesíláme.</p>
      <form id="zp-walker-cost-comparison" class="zp-rental-budget" aria-labelledby="zp-walker-cost-heading" hidden>
        <div class="zp-rental-budget-fields">
          <label for="zp-walker-buy-total"><strong>Celková cena koupě (Kč)</strong><input id="zp-walker-buy-total" type="number" inputmode="numeric" min="1" max="1000000" step="1" required placeholder="Včetně dopravy"></label>
          <label for="zp-walker-rent-month"><strong>Půjčovné za měsíc (Kč)</strong><input id="zp-walker-rent-month" type="number" inputmode="numeric" min="1" max="100000" step="1" required></label>
          <label for="zp-walker-cost-months"><strong>Kolik celých měsíců?</strong><input id="zp-walker-cost-months" type="number" inputmode="numeric" min="1" max="36" step="1" required value="3"></label>
          <label for="zp-walker-rent-fees"><strong>Nevratné poplatky za pronájem celkem (Kč)</strong><input id="zp-walker-rent-fees" type="number" inputmode="numeric" min="0" max="1000000" step="1" required placeholder="0, jen pokud bez poplatků"><small>Doprava tam i zpět a ostatní nevratné poplatky za celé období.</small></label>
          <label for="zp-walker-rent-deposit"><strong>Vratná kauce (Kč)</strong><input id="zp-walker-rent-deposit" type="number" inputmode="numeric" min="0" max="1000000" step="1" required placeholder="0, jen pokud bez kauce"></label>
        </div>
        <button type="submit" class="zp-btn">Porovnat náklady</button>
        <div id="zp-walker-cost-result" class="zp-rental-budget-result" role="status" aria-live="polite" aria-atomic="true"></div>
      </form>
      <noscript><p class="zp-disclaimer">Bez JavaScriptu vynásobte měsíční sazbu počtem měsíců a přičtěte všechny nevratné poplatky. Vratnou kauci držte odděleně: zvyšuje potřebnou hotovost, ale při plném vrácení není nákladem.</p></noscript>
      <div class="zp-panel" id="modelovy-rozpocet-choditka" aria-labelledby="modelovy-rozpocet-choditka-nadpis">
        <h3 id="modelovy-rozpocet-choditka-nadpis">Modelový příklad: proč nejlevnější půjčovné nemusí znamenat nejlevnější řešení</h3>
        <p>Uvažujme rodinu, která má bezpečně vybraný konkrétní typ chodítka a dostala dvě srovnatelné nabídky. Pro snadné přepočítání použijeme ilustrační cenu koupě 2 400 Kč včetně dopravy, měsíční půjčovné 400 Kč, celkem 300 Kč nevratných poplatků a vratnou kauci 500 Kč. Částky jsou vymyšlené pro výuku výpočtu, nejsou nabídkou konkrétní půjčovny ani doporučením modelu.</p>
        <div class="zp-decision-grid">
          <article class="zp-decision-card">
            <h4>1 měsíc – krátkodobá potřeba</h4>
            <p><strong>Půjčení 700 Kč</strong> po vrácení celé kauce; celkem 1 200 Kč včetně kauce za celé období. Koupě 2 400 Kč. Rozdíl nákladů 1 700 Kč ve prospěch půjčení.</p>
            <p>Ověřte minimální dobu zápůjčky a zda do termínu potřeby stihnete převzetí i bezpečné nastavení. Kratší skutečné používání nemusí snížit smluvní cenu.</p>
          </article>
          <article class="zp-decision-card">
            <h4>3 měsíce – nejistá délka potřeby</h4>
            <p><strong>Půjčení 1 500 Kč</strong> po vrácení kauce; celkem 2 000 Kč včetně kauce za celé období. Koupě 2 400 Kč. Rozdíl nákladů 900 Kč.</p>
            <p>Zeptejte se na podmínky prodloužení, změnu sazby a poplatek za odvoz. Pokud se potřeby člověka změní, nepočítejte automaticky s tím, že stále vyhovuje původní pomůcka.</p>
          </article>
          <article class="zp-decision-card">
            <h4>6 měsíců – delší používání</h4>
            <p><strong>Půjčení 2 700 Kč</strong> po vrácení kauce; celkem 3 200 Kč včetně kauce za celé období. Koupě 2 400 Kč. V tomto příkladu je koupě o 300 Kč levnější.</p>
            <p>Ujasněte si odpovědnost za servis a případnou náhradu při závadě. Ani finanční výhoda koupě nezaručuje vhodnost konkrétního výrobku.</p>
          </article>
        </div>
        <p><strong>Jak příklad použít:</strong> zadejte do kalkulačky výše vlastní nabídky. Oddělte peníze vázané v kauci od konečného nákladu; u průběžných plateb neznamená součet za celé období částku splatnou při převzetí. Při proměnlivých denních sazbách si vyžádejte celkovou cenu za skutečné období, místo abyste ji odhadovali z reklamního „od“.</p>
        <p>Máte-li bezpečně vybranou konstrukci a dlouhodobá koupě dává smysl, porovnejte <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditko-do-bytu-pro-seniory/#poradce-choditko-byt' ) ); ?>">chodítka do bytu</a> nebo <a class="zp-text-link" href="<?php echo esc_url( home_url( '/rollator-pro-seniory/#poradce-rollator' ) ); ?>">rollátory pro venkovní chůzi</a> ve stávajícím poradci. Pokud připadá v úvahu úhrada, <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditko-na-pojistovnu/' ) ); ?>">ověřte ePoukaz před přímým nákupem</a>.</p>
      </div>
      <p class="zp-muted-copy"><strong>Co výpočet předpokládá:</strong> stejnou měsíční sazbu po celou dobu, celou vratnou kauci zpět a všechny nevratné poplatky zahrnuté v zadání. Nezapočítává budoucí servis, prodej použité pomůcky, slevy ani případnou úhradu pojišťovnou. Pokud se podmínky liší, vyžádejte si celkovou nabídku. Levnější možnost nemusí být vhodnější ani bezpečnější.</p>
      <div class="zp-hero-actions">
        <a class="zp-btn" data-zp-journey="advisor" href="<?php echo esc_url( home_url( '/#poradce' ) ); ?>">Prověřit typ pomůcky před koupí</a>
        <a class="zp-text-link" href="#zp-otazky-pujcovna">Ověřit podmínky půjčovny</a>
        <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditko-na-pojistovnu/' ) ); ?>">Nejdřív prověřit ePoukaz</a>
      </div>
    </div>
  </section>

  <section class="zp-section">
    <div class="zp-wrap">
      <p class="zp-kicker">Rozhodnutí</p>
      <h2 class="zp-section-title">Kdy půjčit a kdy spíš koupit.</h2>
      <div class="zp-decision-grid">
        <article class="zp-decision-card">
          <h3>Půjčit</h3>
          <p>Dává větší smysl, když je potřeba pravděpodobně krátkodobá nebo čekáte na dlouhodobé řešení a bezpečně vybraný typ i jeho parametry už máte ověřené. Půjčovna ani nižší cena nenahrazují posouzení vhodnosti.</p>
        </article>
        <article class="zp-decision-card">
          <h3>Koupit</h3>
          <p>Dává větší smysl, pokud očekáváte dlouhodobé používání a konkrétní typ i rozměry už jsou ověřené. Porovnejte pořizovací cenu s kumulovaným pronájmem.</p>
        </article>
        <article class="zp-decision-card">
          <h3>Nejdřív prověřit úhradu</h3>
          <p>U některých zdravotnických prostředků může být správná cesta přes ePoukaz. Nekupujte pomůcku předem s představou, že ji pojišťovna zpětně proplatí.</p>
          <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditko-na-pojistovnu/' ) ); ?>">Jak funguje chodítko na pojišťovnu</a></p>
        </article>
      </div>
    </div>
  </section>

  <section id="pujcovna-noano" class="zp-section zp-section-soft" aria-labelledby="zp-noano-rental-title">
    <div class="zp-wrap">
      <p class="zp-kicker">Další půjčovna · celá ČR</p>
      <h2 id="zp-noano-rental-title" class="zp-section-title">NOANO: tři konstrukce chodítek a podmínky pronájmu</h2>
      <p class="zp-guide-quick-answer"><strong>Pokud máte bezpečně vybraný typ chodítka,</strong> můžete porovnat také nabídku NOANO. Poskytovatel uvádí minimálně jeden měsíc pronájmu a dopravu sjednanou předem. Nejde o doporučení konkrétního modelu ani o potvrzenou dostupnost.</p>
      <p class="zp-muted-copy">Veřejný přehled půjčovny kontrolován 31. 12. 2026. Níže jsou orientační počáteční sazby z tohoto přehledu; potvrďte skutečnou cenu pro svou dobu pronájmu a přesný model.<?php if ( ! $zp_rental_is_fresh ) : ?> Jde již o historický údaj.<?php endif; ?></p>
      <div class="zp-rental-grid">
        <article class="zp-rental-card">
          <p class="zp-acquisition-label">NOANO · kloubové</p>
          <h3>Pohyblivé chodítko</h3>
          <dl><div><dt>Měsíční sazba</dt><dd><?php echo $zp_rental_is_fresh ? 'od 170 Kč' : 'historicky od 170 Kč'; ?></dd></div><div><dt>Minimální doba</dt><dd>1 měsíc</dd></div><div><dt>Kauce a doprava</dt><dd>ověřit</dd></div></dl>
          <p>Nezaměňujte s pevným čtyřbodovým chodítkem. Ověřte bezpečné posouvání obou stran, šířku, nosnost a výšku madel podle přesného modelu.</p>
          <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditko-do-bytu-pro-seniory/#poradce-choditko-byt' ) ); ?>">Nejdřív prověřit typ do bytu</a>
        </article>
        <article class="zp-rental-card">
          <p class="zp-acquisition-label">NOANO · dvě přední kola</p>
          <h3>Skládací chodítko 400-20660</h3>
          <dl><div><dt>Měsíční sazba</dt><dd><?php echo $zp_rental_is_fresh ? 'od 228 Kč' : 'historicky od 228 Kč'; ?></dd></div><div><dt>Nosnost podle půjčovny</dt><dd>130 kg</dd></div><div><dt>Výška podle půjčovny</dt><dd>81–91 cm</dd></div><div><dt>Rozměry podle půjčovny</dt><dd>66 × 51 cm</dd></div></dl>
          <p>Zdroj neoznačuje osy obou vodorovných rozměrů. Neodvozujte z nich bezpečnou průchodnost dveří; skutečnou šířku a stav zadních koncovek potvrďte před převzetím.</p>
          <a class="zp-text-link" href="<?php echo esc_url( home_url( '/co-zmerit-pred-vyberem-choditka/#co-zmerit' ) ); ?>">Připravit měření</a>
        </article>
        <article class="zp-rental-card">
          <p class="zp-acquisition-label">NOANO · čtyři kola</p>
          <h3>Taima M ECO</h3>
          <dl><div><dt>Měsíční sazba</dt><dd><?php echo $zp_rental_is_fresh ? 'od 324 Kč' : 'historicky od 324 Kč'; ?></dd></div><div><dt>Nosnost podle půjčovny</dt><dd>150 kg</dd></div><div><dt>Kauce a doprava</dt><dd>ověřit</dd></div></dl>
          <p>Nejdřív ověřte, zda člověk zvládá bezpečně používat obě ruční brzdy a parkovací brzdu; následně si potvrďte parametry konkrétního zapůjčeného kusu.</p>
          <a class="zp-text-link" href="<?php echo esc_url( home_url( '/rollator-pro-seniory/#poradce-rollator' ) ); ?>">Prověřit rollátor a brzdy</a>
        </article>
      </div>
      <h3>Jak porovnat nabídku s RehaKomp nebo MEYRA?</h3>
      <p>Porovnejte pouze stejnou konstrukci a dobu výpůjčky. NOANO uvádí možnost jednání o odkupu, standardně po deseti měsících; nepředpokládejte ale automatické započtení všech splátek. Vyžádejte si písemné podmínky, celkovou cenu dopravy a vrácení, kauci a potvrzený termín předání. U krátkého pronájmu může být minimální měsíční platba dražší než denní sazba jinde.</p>
      <div class="zp-hero-actions">
        <a class="zp-btn" href="#porovnani-koupe-a-pujceni">Porovnat vlastní úplnou nabídku</a>
        <a class="zp-text-link" href="#zp-otazky-pujcovna">Připravit otázky před telefonátem</a>
        <a class="zp-text-link" href="https://www.noano.eu/pujcovna/choditka/" target="_blank" rel="noopener noreferrer">Ověřit nabídku NOANO</a>
      </div>
      <p class="zp-muted-copy">Zdroje: <a href="https://www.noano.eu/pujcovna/choditka/" target="_blank" rel="noopener noreferrer">přehled chodítek</a>, <a href="https://www.noano.eu/pujcovna/choditka/choditko-pevne-skladaci-s-prednimi-koly/" target="_blank" rel="noopener noreferrer">model 400-20660</a> a <a href="https://www.noano.eu/pujcovna/" target="_blank" rel="noopener noreferrer">podmínky půjčovny</a>. Odkazy jsou nepartnerské; Zápraží za ně nyní nezískává provizi. Cena ani dostupnost nenahrazují individuální posouzení.</p>
    </div>
  </section>

  <section id="pujcovny-choditek-podle-mesta" class="zp-section" aria-labelledby="zp-regional-rentals-title">
    <div class="zp-wrap">
      <p class="zp-kicker">Kde půjčit · místní možnosti</p>
      <h2 id="zp-regional-rentals-title" class="zp-section-title">Kde si půjčit chodítko nebo rollátor v ČR?</h2>
      <p class="zp-guide-quick-answer"><strong>Začněte v místě bydliště:</strong> kromě komerčních půjčoven mají chodítka v nabídce také některé charity a sociální poradny. Místní výpůjčka může ušetřit cestu a usnadnit vrácení. Nejprve ověřte bezpečný typ pomůcky, pak kontaktujte konkrétní poskytovatele.</p>
      <p>Přehled níže je výběr veřejně doložených služeb, nikoli úplný seznam všech půjčoven nebo žebříček podle ceny. Informace z webů poskytovatelů zkontrolovány 28. 11. 2026, nová položka Zdravotníček 6. 12. 2026. Uvedené částky zachycují zveřejněné sazby k uvedeným datům, nikoli aktuální rezervaci; sklad, konečnou cenu, podmínky pro klienty a provoz ověřte před cestou.</p>
      <nav class="zp-hero-actions" aria-label="Půjčovny chodítek podle města nebo kraje">
        <p><strong>Přejít na nejbližší oblast:</strong></p>
        <a class="zp-text-link" href="#pujcovna-choditek-praha">Praha</a>
        <a class="zp-text-link" href="#pujcovna-choditek-brno">Brno</a>
        <a class="zp-text-link" href="#pujcovna-choditek-ostrava">Ostrava</a>
        <a class="zp-text-link" href="#pujcovna-choditek-plzensky-kraj">Plzeňský kraj</a>
        <a class="zp-text-link" href="#pujcovna-choditek-zlin">Zlín</a>
        <a class="zp-text-link" href="#pujcovna-choditek-olomouc">Olomouc</a>
        <a class="zp-text-link" href="#pujcovna-choditek-ustecky-kraj">Teplice, Most, Ústecký kraj</a>
      </nav>
      <div class="zp-rental-grid">
        <article class="zp-rental-card" id="pujcovna-choditek-praha">
          <p class="zp-acquisition-label">Praha</p>
          <h3>Půjčovna Javor</h3>
          <p><strong>Co uvádí v nabídce:</strong> Kloubové a podpažní chodítko, rollátor.</p>
          <p>Veřejný ceník uvádí rollátor za 10 Kč/den nebo 300 Kč/měsíc. Přesný kus, kauci a termín potvrďte přímo.</p>
          <a class="zp-link-btn" href="https://www.pujcovna-javor.cz/cenik/" target="_blank" rel="noopener noreferrer">Otevřít ceník a kontakt</a>
        </article>
        <article class="zp-rental-card" id="pujcovna-choditek-brno">
          <p class="zp-acquisition-label">Brno</p>
          <h3>Diecézní charita Brno</h3>
          <p><strong>Co uvádí v nabídce:</strong> Nízká, vysoká, pultová a venkovní chodítka.</p>
          <p>Žižkova 3. Převzetí i vrácení domluvte předem. Poskytovatel zveřejňuje katalog a ceník.</p>
          <a class="zp-link-btn" href="https://brno.charita.cz/nase-sluzby/pujcovna-kompenzacnich-pomucek/" target="_blank" rel="noopener noreferrer">Ověřit dostupnost v Brně</a>
        </article>
        <article class="zp-rental-card" id="pujcovna-choditek-ostrava">
          <p class="zp-acquisition-label">Ostrava</p>
          <h3>Charita Ostrava</h3>
          <p><strong>Co uvádí v nabídce:</strong> Pevná, pojízdná a vysoká chodítka.</p>
          <p>Charvátská 785/8, Výškovice. Web uvádí pevná za 3 Kč/den a pojízdná za 6 Kč/den; návštěvu si domluvte.</p>
          <a class="zp-link-btn" href="https://poradna.ostrava.charita.cz/pujcovna/" target="_blank" rel="noopener noreferrer">Otevřít podmínky a kontakt</a>
        </article>
        <article class="zp-rental-card" id="pujcovna-choditek-plzensky-kraj">
          <p class="zp-acquisition-label">Plzeňský kraj</p>
          <h3>Centrum pro zdravotně postižené</h3>
          <p><strong>Co uvádí v nabídce:</strong> Pevná, pojízdná chodítka a rollátory.</p>
          <p>Dočasné výpůjčky pro klienty služby. Zveřejněná sazba rollátoru je 7 Kč/den a vratná záloha 500 Kč; ověřte podmínky přijetí.</p>
          <a class="zp-link-btn" href="https://czppk.cz/nase-sluzby/poradenstvi/pujcovna/" target="_blank" rel="noopener noreferrer">Ověřit možnosti zapůjčení</a>
        </article>
        <article class="zp-rental-card" id="pujcovna-choditek-zlin">
          <p class="zp-acquisition-label">Zlín</p>
          <h3>Charita Zlín</h3>
          <p><strong>Co uvádí v nabídce:</strong> Krokovací, nízká, tříkolová a vysoká chodítka.</p>
          <p>Zálešná I/4057. Smlouva, vratná kauce, předání s proškolením; možnost dovozu a odvozu dle domluvy.</p>
          <a class="zp-link-btn" href="https://www.zlin.charita.cz/odkazy/kompenzacni-pomucky-vypujcka/" target="_blank" rel="noopener noreferrer">Otevřít nabídku Charity Zlín</a>
        </article>
        <article class="zp-rental-card" id="pujcovna-choditek-olomouc">
          <p class="zp-acquisition-label">Olomouc</p>
          <h3>Trend vozíčkářů</h3>
          <p><strong>Co uvádí v nabídce:</strong> Chodítka v půjčovně odborné poradny.</p>
          <p>Lužická 101/7. Smlouva o nájmu; zveřejněný ceník od 1. 1. 2026. Potvrďte konkrétní model a možnost prodloužení.</p>
          <a class="zp-link-btn" href="https://www.trendvozickaru.cz/socialni-sluzby/pujcovna-kompenzacnich-pomucek" target="_blank" rel="noopener noreferrer">Otevřít ceník a podmínky</a>
        </article>
        <article class="zp-rental-card" id="pujcovna-choditek-ustecky-kraj">
          <p class="zp-acquisition-label">Teplice, Most a Ústecký kraj</p>
          <h3>Zdravotníček – půjčovna chodítek</h3>
          <p><strong>Co uvádí v nabídce:</strong> Pevné a krokovací chodítko, rollátor a dvě konstrukce s vyšší oporou. Podle novějšího veřejného výpisu poskytovatele je možné převzetí i vrácení v Teplicích a Mostě nebo dovoz po Ústeckém kraji. Před návštěvou si potvrďte místo předání a otevírací dobu; <a class="zp-text-link" href="https://www.zdravotnicek.cz/kontakty/" target="_blank" rel="noopener noreferrer">kontaktní stránka</a> uvádí přestěhování teplické prodejny.</p>
          <p><strong>Veřejné ceníkové výpisy ověřené 6. 12. 2026 (nikoli živá nabídka):</strong> při 1–30 dnech pevné chodítko 13 Kč/den, krokovací a rollátor 15 Kč/den. Minimální zápůjčka 14 dní, vratná záloha u těchto tří typů 400 Kč.</p>
          <p>Za 14 dní tak pevné chodítko vychází na 182 Kč a rollátor na 210 Kč; za 30 dní rollátor na 450 Kč. S vratnou zálohou jde u rollátoru o 610 Kč, resp. 850 Kč před případnou dopravou, pokud je celé půjčovné hrazeno při převzetí. Ověřte způsob platby a podmínky vrácení zálohy.</p>
          <p>Novější výpis hlavní stránky půjčovny uvádí bezplatný dovoz i odvoz v Ústeckém kraji při zápůjčce delší než dva měsíce; kratší pronájem má dopravu podle vzdálenosti. Závaznou cenu a podmínky si vyžádejte před rezervací. Delší pronájem má jiné denní sazby. Předem si potvrďte celkový výpočet, zda se podmínka dopravy vztahuje na váš pronájem, skutečný termín a přesný model. Sazby nejsou živou nabídkou a neprokazují vhodnost pomůcky.</p>
          <a class="zp-link-btn" href="https://www.zdravotnicek.cz/pujcovna-choditka/" target="_blank" rel="noopener noreferrer">Ověřit aktuální ceník chodítek</a>
          <p><a class="zp-text-link" href="https://www.zdravotnicek.cz/pujcovna-zdravotnich-pomucek/" target="_blank" rel="noopener noreferrer">Podmínky dovozu a vrácení v kraji</a> · <a class="zp-text-link" href="#porovnani-koupe-a-pujceni">Porovnat s koupí</a></p>
        </article>
      </div>
      <p class="zp-muted-copy">Odkazy vedou přímo na poskytovatele, bez affiliate provize. V Olomouci Charita na svém webu k 28. 11. 2026 uváděla <a class="zp-text-link" href="https://www.olomouc.charita.cz/nase-sluzby/seniori-a-pecujici/pujcovna-kompenzacnich-pomucek/" target="_blank" rel="noopener noreferrer">dočasné uzavření půjčovny</a>; před návštěvou zkontrolujte aktuální oznámení.</p>
      <h3>Potřebujete chodítko rychle po propuštění z nemocnice?</h3>
      <p>Nečekejte až na den návratu domů. Zeptejte se ošetřujícího týmu, jaký typ opory je potřeba a zda je pomůcka součástí plánovaného výdeje. Půjčovně pak sdělte typ a požadovaný termín; neobjednávejte jinou konstrukci jen proto, že je dostupná dříve. Domluvte předání s návodem a možnost kontroly ovládání.</p>
      <h3>Jak porovnat dvě půjčovny ve vašem okolí?</h3>
      <ol class="zp-guide-steps">
        <li>Zjistěte, zda mají shodný typ a přesně identifikovaný model s potřebnými rozměry.</li>
        <li>Vyžádejte si celkovou cenu za stejný počet dní nebo měsíců, včetně dopravy, minimálního účtování a nevratných poplatků.</li>
        <li>Vratnou kauci držte samostatně; není automaticky konečným nákladem.</li>
        <li>Potvrďte termín vrácení, podmínky prodloužení a postup při technické závadě nebo změně potřeby.</li>
      </ol>
      <p><strong>Nenašli jste své město?</strong> Zkuste se obrátit na místní Charitu, sociální odbor obce nebo odbornou poradnu pro osoby se zdravotním postižením. Hledejte spojení „půjčovna kompenzačních pomůcek + město“ a ověřte nabídku přímo na stránce provozovatele.</p>
      <div class="zp-hero-actions">
        <a class="zp-btn" href="#porovnani-koupe-a-pujceni">Porovnat úplné náklady</a>
        <a class="zp-text-link" href="#zp-otazky-pujcovna">Připravit dotazy pro půjčovnu</a>
        <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditka-pro-seniory/#choditko-z-bazaru' ) ); ?>">Zvážit bezpečně prověřený použitý kus</a>
      </div>
    </div>
  </section>

  <section class="zp-section zp-section-soft" data-zp-context-links="walker-rental">
    <div class="zp-wrap">
      <p class="zp-kicker">Než oslovíte půjčovnu</p>
      <h2 class="zp-section-title">Nevíte, které chodítko vůbec hledat?</h2>
      <p>Nejdřív vyberte typ opory podle skutečného prostředí a schopnosti pomůcku bezpečně používat. Až potom porovnávejte nabídky půjčoven. Cena pronájmu neověřuje vhodnost konkrétního modelu.</p>
      <nav aria-label="Výběr typu chodítka před půjčením">
        <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/#poradce' ) ); ?>">Nevím, co vybrat — začít domácím poradcem</a></p>
        <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditko-do-bytu-pro-seniory/#poradce-choditko-byt' ) ); ?>">Potřebuji chodítko do bytu</a></p>
        <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/rollator-pro-seniory/#poradce-rollator' ) ); ?>">Potřebuji rollátor pro chůzi venku</a></p>
      </nav>
    </div>
  </section>

  <section class="zp-section zp-section-dark">
    <div class="zp-wrap">
      <p class="zp-kicker zp-kicker-light">Před objednáním</p>
      <h2 class="zp-section-title">Šest věcí, které ověřte u půjčovny.</h2>
      <div class="zp-acquire-grid">
        <article><h3>Konkrétní typ</h3><p>Nestačí „nějaké chodítko“. Ověřte pevné, dvoukolové nebo čtyřkolové řešení a jeho parametry.</p></article>
        <article><h3>Kauce</h3><p>Zjistěte výši, způsob platby a podmínky vrácení.</p></article>
        <article><h3>Minimální cena</h3><p>Krátký pronájem může mít minimální účtovanou částku vyšší než prostý počet dní.</p></article>
        <article><h3>Doprava</h3><p>Zeptejte se na cenu dovozu, zpětného odvozu a případný osobní odběr.</p></article>
        <article><h3>Dostupnost</h3><p>Ceník neznamená, že konkrétní model je právě volný. Potvrďte termín předem.</p></article>
        <article><h3>Stav a nastavení</h3><p>Při převzetí ověřte technický stav, brzdy, výšku madel a způsob bezpečného použití.</p></article>
      </div>
      <div id="zp-otazky-pujcovna" class="zp-system-empty zp-acquire-checklist" role="region" tabindex="-1" aria-labelledby="otazky-pujcovna-nadpis">
        <h3 id="otazky-pujcovna-nadpis">Co říct při telefonátu do půjčovny</h3>
        <p>Otázky si můžete při hovoru přečíst jednu po druhé. Nic nevyplňujete ani neodesíláte.</p>
        <ol class="zp-checklist">
          <li><strong>Typ a dostupnost:</strong> „Hledám dočasné zapůjčení konkrétního, bezpečně vybraného typu chodítka. Máte jej dostupné?“</li>
          <li><strong>Technická kontrola:</strong> „Lze před převzetím ověřit rozměry, nosnost, nastavení a stav brzd či koncovek?“</li>
          <li><strong>Celkové náklady:</strong> „Jaká je celková cena na požadovanou dobu včetně minimálního účtování, kauce, dopravy a vrácení?“</li>
          <li><strong>Předání a zaučení:</strong> „Kdo pomůcku při předání nastaví, předá návod ke konkrétnímu modelu a vysvětlí její bezpečné použití?“</li>
          <li><strong>Vrácení a závady:</strong> „Kdy a jak vrátím pomůcku, za jakých podmínek dostanu zpět kauci a co mám dělat při závadě nebo poškození?“</li>
        </ol>
        <p><strong>Než zavoláte:</strong> připravte <a class="zp-text-link" href="<?php echo esc_url( home_url( '/co-zmerit-pred-vyberem-choditka/#co-zmerit' ) ); ?>">měření a kontrolu průchodů</a>. Pokud není jasné, jaký typ opory člověk bezpečně zvládá, nejdřív využijte <a class="zp-text-link" href="<?php echo esc_url( home_url( '/#poradce' ) ); ?>">Domácího poradce</a> a při nejistotě odborné posouzení. Telefonát ani dostupnost modelu nepotvrzují jeho individuální vhodnost. <strong>Pokud při převzetí nefungují brzdy, koncovky nebo je pomůcka nestabilní, nepoužívejte ji a požádejte půjčovnu o nápravu.</strong></p>
        <p><strong>Pozor na sedátko rollátoru:</strong> sedátko samo o sobě neznamená, že na pomůcce smíte převážet sedící osobu. Převoz člověka připadá v úvahu jen tehdy, pokud jej výslovně dovoluje návod výrobce pro přesný model a jsou splněny jeho podmínky. Pokud návod chybí nebo si nejste jistí, pomůcku k převozu nepoužívejte.</p>
        <h4 id="pujcovna-nema-typ">Co když půjčovna nemá bezpečně vybraný typ?</h4>
        <p>Neberte automaticky jiný typ jen proto, že je právě skladem nebo levnější. Pevné, dvoukolové a čtyřkolové chodítko se liší způsobem použití; u náhradního modelu je potřeba znovu ověřit rozměry, nosnost, brzdy a praktické bezpečné ovládání.</p>
        <p>Požádejte půjčovnu o termín dostupnosti správného typu nebo se obraťte na jinou půjčovnu. Pokud má být typ jiný, vraťte se k <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditka-pro-seniory/' ) ); ?>">bezpečnému výběru chodítka</a> a při nejistotě řešte vhodnost s odborníkem. Při čekání na ePoukaz si můžete projít <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditko-na-pojistovnu/' ) ); ?>">možnosti dočasného řešení</a>; samotné zapůjčení nepotvrzuje nárok na úhradu.</p>
      </div>
    </div>
  </section>

  <section class="zp-section zp-section-soft">
    <div class="zp-wrap zp-faq">
      <p class="zp-kicker">Časté otázky</p>
      <h2 class="zp-section-title">Rychlá orientace před půjčením.</h2>

      <details>
        <summary>Kolik stojí půjčení rollátoru na měsíc?</summary>
        <p><?php if ( ! $zp_rental_is_fresh ) : ?><strong>Historické příklady, nikoli aktuální nabídka.</strong> <?php endif; ?>V ověřeném ceníku RehaKomp bylo 31. 12. 2026 čtyřkolové venkovní chodítko za 360 Kč měsíčně. MEYRA uváděla kategorii chodítek za 600 Kč měsíčně. Ceny a dostupnost ověřte před objednáním.</p>
      </details>
      <details>
        <summary>Platí se při půjčení chodítka kauce?</summary>
        <p><?php if ( ! $zp_rental_is_fresh ) : ?><strong>Historické příklady, nikoli aktuální nabídka.</strong> <?php endif; ?>MEYRA uvádí v ceníku ověřeném 31. 12. 2026 vratnou kauci 1 000 Kč. U RehaKomp výši kauce pro konkrétní model v současném veřejném ceníku nemáme potvrzenou, proto ji ověřte přímo u půjčovny.</p>
      </details>
      <details>
        <summary>Vyplatí se půjčení po operaci?</summary>
        <p>Při dočasné potřebě může být půjčení praktické, ale po operaci je nejdřív potřeba ověřit s ošetřujícím odborníkem, jakou oporu a způsob použití člověk bezpečně zvládá. Cena ani dostupnost půjčovny nejsou potvrzením vhodnosti.</p>
      </details>
      <details>
        <summary>Mohu si půjčit chodítko, než vyřídím ePoukaz?</summary>
        <p>Ano, půjčení může sloužit jako dočasná cesta. Podmínky konkrétní půjčovny a případný vztah půjčovného k následnému nákupu nebo výdeji se ale liší. <a href="#pujcovne-a-epoukaz">Příklad podmínek vrácení půjčovného u MEYRA</a>.</p>
      </details>
    </div>
  </section>

  <section class="zp-section">
    <div class="zp-wrap">
      <p class="zp-kicker">Zdroje cen</p>
      <h2 class="zp-section-title">Ceníky ověřené 31. 12. 2026.</h2>
      <div class="zp-resource-sources">
        <article>
          <h3>RehaKomp — ceník pronájmu pomůcek</h3>
          <p><?php if ( ! $zp_rental_is_fresh ) : ?><strong>Historické příklady, nikoli aktuální nabídka.</strong> <?php endif; ?>Čtyřkolové venkovní chodítko 12 Kč/den a 360 Kč/měsíc; pevné čtyřbodové 10 Kč/den a 300 Kč/měsíc.</p>
          <a href="https://www.rehakomp.cz/content/18-cenik-pronajmu-pomucek" target="_blank" rel="noopener">Otevřít ceník RehaKomp</a>
        </article>
        <article>
          <h3>MEYRA ČR — ceník půjčovny</h3>
          <p><?php if ( ! $zp_rental_is_fresh ) : ?><strong>Historické příklady, nikoli aktuální nabídka.</strong> <?php endif; ?>Chodítko 250 Kč/týden, 600 Kč/měsíc a vratná kauce 1 000 Kč. Ceník uvádí platnost od 1. 1. 2026.</p>
          <a href="https://www.meyra.cz/cenik-meyra.html" target="_blank" rel="noopener">Otevřít ceník MEYRA</a>
        </article>
      </div>
      <p class="zp-disclaimer"><strong>Hranice Zápraží:</strong> ceny jsou příklady z konkrétních půjčoven a nejsou celostátním ceníkem. Dostupnost, dopravu a aktuální cenu ověřte přímo u poskytovatele.</p>
    </div>
  </section>

  <!-- Blank paper worksheet: no form fields, stored answers, prices or outbound offers. -->
  <section class="zp-section zp-paper-checklist" data-zp-paper-checklist="walker-rental-call" aria-label="Tiskový seznam otázek pro půjčovnu">
    <div class="zp-wrap">
      <p class="zp-kicker">Zápraží · pracovní list pro rodinu</p>
      <h2 class="zp-section-title">Pět otázek před půjčením chodítka</h2>
      <p class="zp-muted-copy">Vezměte si tento prázdný list k telefonátu. Odpovědi zapisujte pouze na papír; web nic neukládá ani neodesílá.</p>
      <ol class="zp-paper-questions">
        <li><strong>1. Máte bezpečně vybraný typ chodítka a kdy bude dostupný?</strong><span class="zp-paper-note-line" aria-hidden="true"></span><span class="zp-paper-note-line" aria-hidden="true"></span></li>
        <li><strong>2. Mohu před převzetím ověřit rozměry, nosnost, nastavení, brzdy, koncovky a technický stav?</strong><span class="zp-paper-note-line" aria-hidden="true"></span><span class="zp-paper-note-line" aria-hidden="true"></span></li>
        <li><strong>3. Jaká je celková cena včetně kauce, dopravy, minimálního účtování a vrácení?</strong><span class="zp-paper-note-line" aria-hidden="true"></span><span class="zp-paper-note-line" aria-hidden="true"></span></li>
        <li><strong>4. Kdo pomůcku nastaví, předá návod ke konkrétnímu modelu a ukáže bezpečné použití?</strong><span class="zp-paper-note-line" aria-hidden="true"></span><span class="zp-paper-note-line" aria-hidden="true"></span></li>
        <li><strong>5. Kdy a jak vrátit pomůcku, za jakých podmínek dostanu zpět kauci a co dělat při závadě nebo poškození?</strong><span class="zp-paper-note-line" aria-hidden="true"></span><span class="zp-paper-note-line" aria-hidden="true"></span></li>
      </ol>
      <p class="zp-disclaimer">Dostupnost ani cena nepotvrzují vhodnost pomůcky. Při nejistotě o bezpečném typu či použití požádejte o odborné posouzení. Vadné brzdy, koncovky nebo nestabilní pomůcku nepoužívejte. Sedátko rollátoru neopravňuje k převozu sedící osoby bez výslovného povolení v návodu přesného modelu.</p>
    </div>
  </section>
</main>
<?php get_footer(); ?>
