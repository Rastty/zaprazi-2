<?php
/* ZP_RELEASE_0_8_270 */
/*
Template Name: Zápraží — Chodítko na pojišťovnu
*/
$zp_sukl_today = current_time( 'Y-m-d' );
$zp_sukl_october_current = $zp_sukl_today >= '2026-10-01' && $zp_sukl_today <= '2026-10-31';
$zp_sukl_november_active = $zp_sukl_today >= '2026-11-01' && $zp_sukl_today <= '2026-11-30';
$zp_sukl_december_active = $zp_sukl_today >= '2026-12-01' && $zp_sukl_today <= '2026-12-31';
$zp_sukl_december_published = $zp_sukl_today >= '2026-11-27';
$zp_sukl_january_active = $zp_sukl_today >= '2027-01-01' && $zp_sukl_today <= '2027-01-31';
$zp_sukl_is_current = $zp_sukl_october_current || $zp_sukl_november_active || $zp_sukl_december_active || $zp_sukl_january_active;

get_header();
?>
<main id="main-content" class="zp-insurance-page" tabindex="-1">
  <section class="zp-hero">
    <div class="zp-wrap zp-insurance-hero-layout">
      <div class="zp-insurance-hero-intro">
        <p class="zp-kicker">Zápraží · Úhrada zdravotnické pomůcky</p>
        <h1>Chodítko na pojišťovnu v roce 2027.</h1>
        <p class="zp-lead">Jak funguje ePoukaz, co se vyplatí ověřit u lékaře a výdejny a proč <strong>chodítko nekupovat předem v očekávání proplacení</strong>.</p>
      </div>
      <aside class="zp-insurance-hero-card" aria-labelledby="zp-insurance-hero-steps-title">
        <p class="zp-kicker">Odpověď pro rodinu · před nákupem</p>
        <h2 id="zp-insurance-hero-steps-title">Tři kroky k ověření úhrady.</h2>
        <div class="zp-hero-actions">
          <a class="zp-btn" data-zp-journey="advisor" href="<?php echo esc_url( home_url( '/#poradce' ) ); ?>">Ověřit vhodný typ v poradci</a>
          <a class="zp-text-link" href="#rychla-cesta-na-epoukaz">Projít postup před nákupem</a>
        </div>
        <ol class="zp-insurance-hero-steps">
          <li><strong>Typ:</strong> nejdřív ověřit, jakou oporu člověk bezpečně potřebuje.</li>
          <li><strong>Lékař:</strong> zeptat se na možnost předpisu konkrétní pomůcky na ePoukaz.</li>
          <li><strong>Výdejna:</strong> potvrdit přesný model, aktuální úhradu a doplatek před výdejem.</li>
        </ol>
        <p class="zp-muted-copy"><strong>Rychlá odpověď:</strong> Některá chodítka mohou být hrazena z veřejného zdravotního pojištění, ale pouze při splnění podmínek pro konkrétní zdravotnický prostředek, správném předpisu a výdeji. Nestačí koupit chodítko v e-shopu a poslat účtenku pojišťovně. <a class="zp-text-link" href="#rychla-cesta-na-epoukaz">Tři kroky před nákupem</a> · <a class="zp-text-link" href="#zp-overit-mesicni-seznam">Ověřit platnou úhradu u SÚKL</a>.</p>
        <div class="zp-insurance-hero-more">
          <a class="zp-text-link" href="#priprava-pro-lekare">Co říct lékaři a výdejně</a>
          <a class="zp-text-link" href="#doplatek-choditka">Kolik mohu doplácet?</a>
          <button type="button" class="zp-link-btn zp-paper-print-button" data-zp-paper-print hidden>Vytisknout otázky pro lékaře a výdejnu</button>
          <a class="zp-text-link" href="#postup">Jak postupovat s ePoukazem</a>
          <a class="zp-text-link" href="#vyzvednuti-epoukazu">Vyzvednutí bez telefonu, platnost a čekání</a>
          <?php if ( ! $zp_sukl_is_current ) : ?>
            <a class="zp-text-link" href="#zp-overit-mesicni-seznam">Kde ověřit platný seznam SÚKL</a>
          <?php endif; ?>
          <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditka-pro-seniory/#vyber-typu' ) ); ?>">Porovnat typy chodítek</a>
          <a class="zp-text-link" href="<?php echo esc_url( home_url( '/kompenzacni-pomucky-pro-seniory/#pojistovna' ) ); ?>">Všechny pomůcky na pojišťovnu</a>
        </div>
      </aside>
    </div>
  </section>

  <nav class="zp-guide-jump" aria-label="Chodítko na pojišťovnu: v tomto průvodci">
    <div class="zp-wrap">
      <div class="zp-guide-jump-inner">
        <p class="zp-guide-jump-label">V tomto průvodci</p>
        <ol class="zp-guide-jump-list">
          <li><a href="#rychla-cesta-na-epoukaz">Postup před nákupem</a></li>
          <li><a href="#priprava-pro-lekare-nadpis">Otázky pro lékaře</a></li>
          <li><a href="#postup">Předpis a výdej</a></li>
          <li><a href="#kdyz-cekate-na-epoukaz">Dočasné řešení</a></li>
          <li><a href="#vyzvednuti-epoukazu">Vyzvednutí a platnost</a></li>
          <li><a href="#doplatek-choditka">Výpočet doplatku</a></li>
          <li><a href="#zmena-modelu-epoukaz">Změna modelu</a></li>
          <li><a href="#zp-overit-mesicni-seznam">Platný seznam SÚKL</a></li>
        </ol>
      </div>
    </div>
  </nav>

  <section id="rychla-cesta-na-epoukaz" class="zp-section zp-section-soft" aria-labelledby="rychla-cesta-na-epoukaz-nadpis">
    <div class="zp-wrap">
      <p class="zp-kicker">Odpověď bez dlouhého hledání</p>
      <h2 id="rychla-cesta-na-epoukaz-nadpis" class="zp-section-title">Jak získat chodítko na pojišťovnu? Nejdřív ověřit, teprve potom objednávat.</h2>
      <ol class="zp-guide-steps">
        <li><strong>Ověřte bezpečný typ pomůcky.</strong> Pevné chodítko a rollátor nejsou zaměnitelné. Pokud člověk padá, potřebuje fyzickou pomoc nebo nedokáže bezpečně brzdit, požádejte nejdřív o odborné posouzení. <a class="zp-text-link" data-zp-journey="advisor" href="<?php echo esc_url( home_url( '/#poradce' ) ); ?>">Začít orientačním poradcem</a>.</li>
        <li><strong>Zeptejte se předepisujícího lékaře na možnost ePoukazu.</strong> Lékař musí posoudit podmínky pro konkrétní prostředek; samotný název „chodítko“ ani článek na internetu nezaručují úhradu. <a class="zp-text-link" href="#postup">Projít celý postup předpisu</a>.</li>
        <li><strong>U oprávněného výdejce ověřte přesný model, aktuální úhradu a případný doplatek.</strong> Nepředpokládejte, že běžný e-shop přijme ePoukaz nebo že dva podobně označené modely lze zaměnit. <a class="zp-text-link" href="#zp-overit-mesicni-seznam">Jak ověřit platný seznam SÚKL</a>.</li>
      </ol>
      <p class="zp-disclaimer"><strong>Neplaťte předem v očekávání zpětného proplacení.</strong> VZP výslovně upozorňuje, že soukromě zakoupené chodítko následně neproplatí ani po dodatečném doporučení lékaře. <a class="zp-text-link" href="https://www.vzp.cz/o-nas/tiskove-centrum/otazky-tydne/proplaceni-choditka" target="_blank" rel="noopener noreferrer">Oficiální odpověď VZP</a> (ověřeno 7. 11. 2026).</p>
    </div>
  </section>


  <section id="priprava-pro-lekare" class="zp-section" aria-labelledby="priprava-pro-lekare-nadpis">
    <div class="zp-wrap">
      <p class="zp-kicker">Praktická příprava pro rodinu · před objednávkou</p>
      <h2 id="priprava-pro-lekare-nadpis" class="zp-section-title">Na co se zeptat lékaře a výdejny, abyste nekupovali naslepo.</h2>
      <p>Nemusíte znát kód pomůcky ani odhadovat diagnózu. Připravte si praktické informace o používání chodítka a rozdělte si dvě různé otázky: <strong>je ePoukaz pro člověka a daný typ pomůcky možný?</strong> a <strong>jaký přesný model lze vydat a za jakých podmínek?</strong></p>
      <div class="zp-decision-grid">
        <article class="zp-decision-card">
          <h3>1. Nejdřív lékař: potřeba a případný předpis</h3>
          <ul>
            <li>Kde člověk chodítko potřebuje (doma, venku), jakou oporu při chůzi potřebuje a zda zvládá bezpečně brzdy.</li>
            <li>Zda je již určený bezpečný typ pomůcky, nebo je potřeba odborné posouzení.</li>
            <li><strong>Otázka:</strong> „Připadá pro tento konkrétní typ pomůcky v naší situaci v úvahu předpis na ePoukaz? Jaký je správný další krok?“</li>
          </ul>
          <p class="zp-muted-copy">Lékař posuzuje podmínky předpisu. Zápraží nárok ani vhodnost neurčuje. <a class="zp-text-link" href="https://sukl.gov.cz/faq/jaka-jsou-pravidla-pro-predepisovani-a-vydej-zdravotnickych-prostredku-od-1-1-2026/" target="_blank" rel="noopener noreferrer">Pravidla předpisu podle SÚKL</a>.</p>
        </article>
        <article class="zp-decision-card">
          <h3>2. Potom výdejna: přesný model, cena a poukaz</h3>
          <ul>
            <li>Je výdejce oprávněný vydat daný prostředek na ePoukaz a má příslušný přesný model?</li>
            <li>Jaká je platná úhrada, skutečný doplatek a dostupnost před výdejem?</li>
            <li><strong>Otázka:</strong> „Jaké je přesné označení a rozměry modelu, který mi vydáte, a kolik případně doplatím?“</li>
          </ul>
          <p class="zp-muted-copy">Běžný e-shop není automaticky výdejna na poukaz. Stejný kód nemusí prokázat shodu varianty. <a class="zp-text-link" href="#zp-identita-choditka-nadpis">Proč ověřit přesný model rollátoru</a>.</p>
        </article>
      </div>
      <p class="zp-disclaimer"><strong>Než utratíte peníze:</strong> chodítko koupené z vlastních prostředků pojišťovna následně automaticky neproplácí ani po dodatečném doporučení lékaře. <a class="zp-text-link" href="https://www.vzp.cz/o-nas/tiskove-centrum/otazky-tydne/proplaceni-choditka" target="_blank" rel="noopener noreferrer">Ověřit u VZP</a>.</p>
      <p>Neznáte šířku průchodů nebo nastavení madel? <a class="zp-text-link" href="<?php echo esc_url( home_url( '/co-zmerit-pred-vyberem-choditka/#co-zmerit' ) ); ?>">Připravit si sedm konkrétních měření před výběrem chodítka</a>. Pokud je chůze nejistá nebo člověk potřebuje fyzickou pomoc, nejdřív řešte bezpečný postup s odborníkem.</p>
      <p class="zp-muted-copy">Zdroje postupu: SÚKL a VZP, veřejné informace zkontrolovány 8. 11. 2026. Tento seznam je příprava na rozhovor, nikoli lékařský předpis nebo potvrzení úhrady.</p>
    </div>
  </section>

  <section class="zp-wrap">
    <div class="zp-grid zp-resource-summary">
      <article class="zp-card">
        <p class="zp-kicker">Od 1. 1. 2026</p>
        <h2>ePoukaz je standard.</h2>
        <p>Zdravotnické prostředky na poukaz se od roku 2026 standardně předepisují elektronicky. Papírová forma zůstává jen pro zákonné výjimky.</p>
      </article>
      <article class="zp-card">
        <p class="zp-kicker">Ověřený příklad</p>
        <?php if ( $zp_sukl_january_active ) : ?>
          <h2>Leden 2027: úhrada 3 408 Kč.</h2>
          <p>Finální lednový seznam SÚKL uvádí u <strong>IDEAL ROLLATOR 3061982, kód 5005963</strong>, úhradu <strong>3 408 Kč</strong> pro leden 2027. <a class="zp-text-link" href="#zp-overit-mesicni-seznam">Přesný řádek a oficiální PDF</a>. Nejde o záruku nároku, nulového doplatku ani možnosti zpětného proplacení.</p>
        <?php elseif ( $zp_sukl_december_active ) : ?>
          <h2>Prosinec 2026: úhrada 3 408 Kč.</h2>
          <p>Finální prosincový seznam SÚKL uvádí u <strong>IDEAL ROLLATOR 3061982, kód 5005963</strong>, úhradu <strong>3 408 Kč</strong> pro prosinec 2026. <a class="zp-text-link" href="#zp-overit-mesicni-seznam">Přesný řádek a oficiální PDF</a>. Nejde o záruku nároku, nulového doplatku ani možnosti zpětného proplacení.</p>
        <?php elseif ( $zp_sukl_november_active ) : ?>
          <h2>Listopad 2026: úhrada 3 408 Kč.</h2>
          <p>Oficiální listopadový seznam SÚKL uvádí u <strong>IDEAL ROLLATOR 3061982, kód 5005963</strong>, úhradu <strong>3 408 Kč</strong> pro listopad 2026. <a class="zp-text-link" href="#zp-overit-mesicni-seznam">Přesný řádek a oficiální PDF</a>. Nejde o záruku nároku, nulového doplatku ani možnosti zpětného proplacení.</p>
        <?php elseif ( $zp_sukl_october_current ) : ?>
          <h2>MEYRA Ideal: 3 408 Kč.</h2>
          <p>Oficiální říjnový seznam SÚKL uvádí pro IDEAL ROLLATOR 3061982 úhradu 3 408 Kč. Tento záznam platil pro říjen 2026.</p>
        <?php else : ?>
          <h2>Poslední ověřený záznam už není aktuální.</h2>
          <p>Zápraží má ověřenou úhradu 3 408 Kč u kódu 5005963 od listopadu 2026 do ledna 2027. <strong>Po 31. 1. 2027 ji nepovažujte za současný údaj</strong> — pro další měsíc je nutné ověřit nový seznam SÚKL a přesný model u výdejce.</p>
          <p><a class="zp-text-link" href="#zp-overit-mesicni-seznam">Otevřít aktuální seznam a postup ověření</a>.</p>
        <?php endif; ?>
      </article>
      <article class="zp-card">
        <p class="zp-kicker">Důležitá hranice</p>
        <h2>Úhrada není automatický nárok.</h2>
        <p>Zápis prostředku v seznamu neznamená, že ho konkrétní člověk automaticky dostane bez doplatku. Rozhodují podmínky, správný předpis a výdej.</p>
      </article>
    </div>
  </section>

  <section class="zp-section">
    <div class="zp-wrap zp-method-grid">
      <div>
        <p class="zp-kicker">Nejdražší chyba</p>
        <h2 class="zp-section-title">Nekupujte chodítko předem s tím, že ho pojišťovna proplatí zpětně.</h2>
        <p>VZP výslovně uvádí, že zdravotnický prostředek koupený z vlastních peněz nelze následně zpětně proplatit ani po dodatečném doporučení lékaře. Pokud má být pomůcka hrazena na poukaz, musí správný postup začít předpisem a výdejem přes oprávněného výdejce.</p>
        <a class="zp-link-btn" href="https://www.vzp.cz/o-nas/tiskove-centrum/otazky-tydne/proplaceni-choditka" target="_blank" rel="noopener">Ověřit u VZP</a>
      </div>

      <aside class="zp-resource-callout">
        <h3>Běžné chodítko: co VZP uvádí</h3>
        <ul>
          <li>kolové nebo bodové chodítko může mimo jiné předepsat praktický lékař,</li>
          <li>VZP uvádí úhradu maximálně 1 kus za 5 let,</li>
          <li>výjimkou jsou některé složitější typy, například kolová chodítka s podpůrnými prvky, kde se režim může lišit.</li>
        </ul>
        <p class="zp-muted-copy">Tato obecná pravidla nenahrazují posouzení konkrétního prostředku a aktuálního úhradového záznamu.</p>
        <a class="zp-link-btn" href="https://www.vzp.cz/o-nas/aktuality/jake-zdravotnicke-prostredky-pro-pacienty-s-poruchou-mobility-muze-od-1-1-2022-predepsat-prakticky-lekar" target="_blank" rel="noopener">Zdroj VZP</a>
      </aside>
    </div>
  </section>

  <section id="postup" class="zp-section zp-section-soft">
    <div class="zp-wrap">
      <p class="zp-kicker">Postup krok za krokem</p>
      <h2 class="zp-section-title">Nejdřív správný typ, potom poukaz.</h2>

      <div class="zp-resource-steps">
        <article>
          <span>1</span>
          <div>
            <h3>Ujasněte si, jakou oporu člověk skutečně potřebuje.</h3>
            <p>Pevné chodítko, dvoukolové chodítko a čtyřkolový rollátor nejsou zaměnitelné. Prostředí, schopnost chodítko posouvat a bezpečné ovládání brzd jsou důležitější než samotná značka.</p>
            <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditka-pro-seniory/' ) ); ?>">Nejdřív porovnat typy chodítek</a> · <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditko-do-bytu-pro-seniory/' ) ); ?>">Chodítko do bytu</a> · <a class="zp-text-link" href="<?php echo esc_url( home_url( '/rollator-pro-seniory/' ) ); ?>">Rollátor</a></p>
          </div>
        </article>
        <article>
          <span>2</span>
          <div>
            <h3>Lékař vystaví ePoukaz, pokud jsou splněné podmínky.</h3>
            <p>Od 1. ledna 2026 je elektronický poukaz standardní formou předpisu zdravotnického prostředku. Zápraží neposuzuje, zda konkrétní člověk podmínky splňuje.</p>
          </div>
        </article>
        <article>
          <span>3</span>
          <div>
            <h3>ePoukaz dostanete elektronicky nebo jinou dostupnou cestou.</h3>
            <p>SÚKL uvádí možnost aplikace eRecept, e-mailu, SMS nebo papírové průvodky. U výdeje lze za určitých podmínek využít také identifikační doklad.</p>
          </div>
        </article>
        <article>
          <span>4</span>
          <div>
            <h3>Vyberte oprávněného výdejce, ne libovolný e-shop.</h3>
            <p>Prostředek hrazený na poukaz vydává oprávněný výdejce. Běžná maloobchodní produktová stránka může prodávat stejný model pouze za přímou úhradu a poukaz nepřijímat.</p>
          </div>
        </article>
        <article>
          <span>5</span>
          <div>
            <h3>Před výdejem znovu ověřte aktuální záznam a podmínky.</h3>
            <p>Seznam SÚKL se mění. Zápraží proto zobrazuje datum ověření a měsíčně platný údaj po skončení jeho platnosti přestane prezentovat jako aktuální.</p>
            <p>Pokud chodítko potřebujete dřív, než se vyřídí poukaz, <a class="zp-text-link" href="#kdyz-cekate-na-epoukaz">projděte bezpečné dočasné možnosti</a>. Půjčení není automaticky hrazené pojišťovnou.</p>
          </div>
        </article>
      </div>
    </div>
  </section>

  <section id="kdyz-cekate-na-epoukaz" class="zp-section zp-section-soft" aria-labelledby="cekani-na-epoukaz-nadpis">
    <div class="zp-wrap">
      <p class="zp-kicker">Praktická situace</p>
      <h2 id="cekani-na-epoukaz-nadpis" class="zp-section-title">Chodítko potřebujete dřív, než se vyřídí ePoukaz?</h2>
      <p>Nečekejte s řešením bezpečnosti chůze jen kvůli administrativě. Pokud je chůze nejistá, dochází k pádům nebo člověk potřebuje fyzickou pomoc, nejdřív se poraďte s ošetřujícím lékařem či rehabilitačním odborníkem o bezpečném postupu. Samotné půjčení nevhodného chodítka problém neřeší.</p>
      <div class="zp-decision-grid">
        <article class="zp-decision-card">
          <h3>1. Ověřte stav předpisu a výdeje</h3>
          <p>U předepisujícího a oprávněného výdejce zjistěte, jaký je další krok, zda jsou splněné podmínky a kdy lze pomůcku skutečně vydat. Zápraží nemůže potvrdit nárok ani termín výdeje.</p>
        </article>
        <article class="zp-decision-card">
          <h3>2. Zvažte dočasné půjčení, pokud je typ bezpečně určený</h3>
          <p>Ptejte se na dostupnost konkrétního typu, vyzkoušení, brzdy, šířku, nosnost, kauci, dopravu a vrácení. Půjčení je samostatná cesta, nikoli příslib úhrady z ePoukazu.</p>
          <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/pujceni-choditka/' ) ); ?>">Půjčení chodítka: praktické podmínky a ověřené příklady</a></p>
        </article>
        <article class="zp-decision-card">
          <h3>3. Připravte rozměry před výběrem modelu</h3>
          <p>Změřte průchody a ověřte výšku madel i potřebnou oporu. Neznámé parametry neodhadujte; při nejistotě požádejte o odborné posouzení.</p>
          <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/co-zmerit-pred-vyberem-choditka/#co-zmerit' ) ); ?>">Seznam měření před výběrem chodítka</a></p>
        </article>
      </div>
      <p class="zp-muted-copy">Máte aktuální nabídky na již ověřený typ pomůcky? <a class="zp-text-link" href="<?php echo esc_url( home_url( '/pujceni-choditka/#porovnani-koupe-a-pujceni' ) ); ?>">Porovnejte náklady koupě a pronájmu včetně poplatků a kauce</a>. Výpočet nenahrazuje ověření možnosti úhrady.</p>
      <p>U některých poskytovatelů existují samostatné obchodní podmínky započtení či vrácení půjčovného při následném výdeji. <a class="zp-text-link" href="<?php echo esc_url( home_url( '/pujceni-choditka/#pujcovne-a-epoukaz' ) ); ?>">Podmínky MEYRA a otázky před uzavřením smlouvy</a>. Nejde o zpětnou úhradu pojišťovnou.</p>
      <p class="zp-disclaimer"><strong>Pozor na dvojí platbu:</strong> předem zakoupené chodítko nelze automaticky zpětně proplatit pojišťovnou. Půjčení a výdej na ePoukaz mají odlišné podmínky. <a href="https://www.vzp.cz/o-nas/tiskove-centrum/otazky-tydne/proplaceni-choditka" target="_blank" rel="noopener">Ověřit pravidlo zpětného proplacení u VZP</a>.</p>
    </div>
  </section>

  <section class="zp-section">
    <div class="zp-wrap zp-method-grid">
      <div>
        <p class="zp-kicker">Konkrétní příklad</p>
        <h2 class="zp-section-title">MEYRA Ideal Rollator 3061982.</h2>
        <?php if ( $zp_sukl_today >= '2027-01-01' ) : ?>
        <p>V oficiálním finálním seznamu SÚKL platném od <strong>1. 1. 2027</strong> jsme ověřili konkrétní řádek <strong>IDEAL ROLLATOR 3061982, kód 5005963</strong> s úhradou 3 408 Kč (strana 10 z 91). Není tím potvrzen individuální nárok ani doplatek.</p>
        <?php elseif ( $zp_sukl_december_published && $zp_sukl_today >= '2026-12-01' ) : ?>
        <p>V oficiálním finálním seznamu SÚKL platném od <strong>1. 12. 2026</strong> jsme ověřili konkrétní řádek <strong>IDEAL ROLLATOR 3061982, kód 5005963</strong> s úhradou 3 408 Kč (strana 11 z 92). Není tím potvrzen individuální nárok ani doplatek.</p>
        <?php else : ?>
        <p>V oficiálním finálním seznamu SÚKL platném od <strong>1. 11. 2026</strong> jsme ověřili konkrétní řádek <strong>IDEAL ROLLATOR 3061982, kód 5005963</strong> s úhradou 3 408 Kč (strana 10 z 92). Není tím potvrzen individuální nárok ani doplatek.</p>
        <?php endif; ?>
        <?php if ( ! $zp_sukl_is_current ) : ?>
          <p class="zp-stale-evidence"><strong>Pozor:</strong> ověřená lednová částka už není aktuální pro dnešní měsíc. <a href="#zp-overit-mesicni-seznam">Ověřit platný seznam SÚKL a kód 5005963</a> před předpisem či výdejem.</p>
        <?php endif; ?>

        <div class="zp-resource-facts">
          <div><span>Kód SÚKL</span><strong>5005963</strong></div>
          <div><span>Kód zobrazovaný výrobcem</span><strong>07-5005963</strong></div>
          <div><span><?php echo $zp_sukl_january_active ? 'Úhrada v aktuálním lednovém seznamu' : ( $zp_sukl_december_active ? 'Úhrada v aktuálním prosincovém seznamu' : ( $zp_sukl_november_active ? 'Úhrada v aktuálním listopadovém seznamu' : ( $zp_sukl_october_current ? 'Úhrada v aktuálním říjnovém seznamu' : 'Historická úhrada v lednovém seznamu' ) ) ); ?></span><strong>3 408 Kč</strong></div>
          <div><span>Úhradová skupina</span><strong>07.03.02.03</strong></div>
          <div><span>Interval v záznamu</span><strong>60 měsíců</strong></div>
          <div><span>Platnost uvedeného měsíčního záznamu</span><strong><?php echo $zp_sukl_october_current ? 'do 31. 10. 2026' : ( $zp_sukl_november_active ? 'do 30. 11. 2026' : ( $zp_sukl_december_active ? 'do 31. 12. 2026' : 'do 31. 1. 2027' ) ); ?></strong></div>
        </div>

        <div class="zp-card" role="note" aria-labelledby="zp-identita-choditka-nadpis">
          <h3 id="zp-identita-choditka-nadpis">Stejný kód ZP ještě neurčuje přesnou variantu chodítka.</h3>
          <p>Výrobce MEYRA veřejně uvádí kód ZP <strong>07-5005963</strong> u označení <strong>IDEAL ROLLATOR 3061982</strong> i <strong>ROLLATOR 2 3061982-R</strong>. Tyto záznamy mohou mít různé rozměry a údaje pro výběr. Samotný kód z pojišťovny tedy nestačí k tomu, abyste bez další kontroly zaměnili konkrétní výrobky.</p>
          <p><strong>Před předpisem nebo výdejem</strong> si u lékaře a oprávněného výdejce potvrďte přesné označení vydávaného modelu, potřebnou šířku průchodu, výšku madel, nosnost a bezpečné ovládání brzd. Neověřené rozměry nedoplňujte odhadem. Aktuální úhradu a podmínky je nutné ověřit v seznamu SÚKL platném pro daný měsíc, nikoli odvozovat pouze z dřívějšího měsíčního příkladu.</p>
          <p><strong>Máte doma jen 60 cm volného průchodu?</strong> Dvě podobně pojmenovaná chodítka nelze zaměnit ani kvůli rozměrům: IDEAL ROLLATOR 3061982 má aktuálně uvedenou šířku 61,5 cm a ROLLATOR 2 3061982-R šířku 59 cm. <a class="zp-text-link" href="<?php echo esc_url( home_url( '/rollator-pro-seniory/#rollator-uzke-dvere' ) ); ?>">Zkontrolovat 60cm dveře a rozdílné varianty MEYRA krok za krokem</a>. Samotných 59 cm u jiného modelu však ještě nepotvrzuje bezpečný průchod člověka s pomůckou; ověřte konkrétní vydávanou variantu a prostor pro manipulaci.</p>
          <p class="zp-muted-copy">Zdroje výrobce, kontrola 4. 11. 2026: <a class="zp-text-link" href="https://www.meyra.cz/ctyrkolove-choditko-rollator.html" target="_blank" rel="noopener noreferrer">IDEAL ROLLATOR (3061982)</a> a <a class="zp-text-link" href="https://www.meyra.cz/ctyrkolove-choditko-rollator2.html" target="_blank" rel="noopener noreferrer">ROLLATOR 2 (3061982-R)</a>. Nejde o potvrzení, že oba modely mají totožnou úhradu či že je lze zaměnit. <a class="zp-text-link" href="#zp-overit-mesicni-seznam">Ověřit aktuální seznam SÚKL</a>.</p>
        </div>
      </div>

      <aside class="zp-resource-callout">
        <h3>Co tento údaj neříká</h3>
        <ul>
          <li>nepotvrzuje individuální nárok konkrétního člověka,</li>
          <li>nepotvrzuje, že každý obchod umí ePoukaz přijmout,</li>
          <li>nepotvrzuje automaticky konečný doplatek při konkrétním výdeji,</li>
          <li>neznamená, že právě tento rollátor je pro daného člověka vhodný.</li>
        </ul>
        <a class="zp-link-btn" href="<?php echo esc_url( home_url( '/#poradce' ) ); ?>">Ověřit nejdřív vhodný typ</a>
      </aside>
    </div>
  </section>

  <section class="zp-section zp-section-dark">
    <div class="zp-wrap">
      <p class="zp-kicker zp-kicker-light">ePoukaz 2027</p>
      <h2 class="zp-section-title">Co je prakticky důležité pro rodinu.</h2>
      <div class="zp-acquire-grid">
        <article>
          <h3>Standardní platnost 30 dnů</h3>
          <p>SÚKL uvádí standardní platnost ePoukazu 30 dnů. Předepisující ji může prodloužit až na jeden rok.</p>
        </article>
        <article>
          <h3>Papír jen ve výjimkách</h3>
          <p>Listinný poukaz zůstává například pro vybrané technické nebo zákonem definované situace. Běžný proces je od roku 2026 elektronický.</p>
        </article>
        <article>
          <h3>Výdej a prodej nejsou totéž</h3>
          <p>To, že je výrobek na e-shopu, neznamená, že přes tento e-shop lze čerpat úhradu. Vždy ověřte konkrétního výdejce a jeho postup.</p>
        </article>
      </div>
    </div>
  </section>

  <section id="vyzvednuti-epoukazu" class="zp-section" aria-labelledby="zp-vydej-epoukaz-heading">
    <div class="zp-wrap">
      <p class="zp-kicker">Po vystavení poukazu · praktické překážky</p>
      <h2 id="zp-vydej-epoukaz-heading" class="zp-section-title">Jak vyzvednout chodítko na ePoukaz, když senior nemá chytrý telefon?</h2>
      <p>Chytrý telefon ani účet v aplikaci nejsou podmínkou. Po vystavení ePoukazu si zvolte způsob předání jeho identifikátoru, který vám vyhovuje. Před návštěvou výdejny ověřte dostupnost předepsaného prostředku a podmínky výdeje.</p>
      <div class="zp-decision-grid">
        <article class="zp-decision-card">
          <h3>1. Papírová průvodka nebo SMS</h3>
          <p>Pokud senior nepoužívá internet, požádejte předepisujícího o vytištěnou průvodku. Je to záznam identifikátoru elektronického poukazu, nikoli návrat ke starému listinnému předpisu. Další možností je SMS, e-mail či aplikace eRecept.</p>
          <p><a class="zp-text-link" href="https://epreskripce.gov.cz/faq/4-jakym-zpusobem-je-mozne-predat-identifikator-pacientovi/" target="_blank" rel="noopener noreferrer">Oficiální možnosti předání identifikátoru</a>.</p>
        </article>
        <article class="zp-decision-card">
          <h3>2. Vyzvednutí chodítka rodinným příslušníkem</h3>
          <p>SÚKL uvádí možnost pověřit blízkého člověka vyzvednutím pomůcky. S výdejnou si předem potvrďte požadované doklady, postup zastoupení, případný doplatek a to, zda je nutné osobní vyzkoušení nebo nastavení. Identifikátor sdílejte pouze s pověřenou osobou a oprávněným zdravotníkem či výdejcem, nikoli na veřejném webu.</p>
          <p><a class="zp-text-link" href="https://sukl.gov.cz/media/tiskove-zpravy/poukaz-na-zdravotnicke-prostredky-od-1-ledna-2026-uz-jen-elektronicky/" target="_blank" rel="noopener noreferrer">SÚKL: elektronický poukaz a pomoc blízkých</a>.</p>
        </article>
        <article class="zp-decision-card">
          <h3>3. Kde lze ePoukaz uplatnit?</h3>
          <p>Kontaktujte výdejnu nebo lékárnu se smlouvou s pojišťovnou pacienta a přístupem k systému ePoukaz. Ptejte se na konkrétní model, nikoli pouze na to, zda výdejna přijímá poukazy obecně. Ověřte možnost vyzkoušení a případného zaškolení.</p>
          <p><a class="zp-text-link" href="https://sukl.gov.cz/faq/ovlivni-povinny-epoukaz-svobodny-vyber-vydejny-pacientem/" target="_blank" rel="noopener noreferrer">SÚKL: výběr oprávněné výdejny</a>.</p>
        </article>
      </div>
      <h3>Co když výdejna nemá chodítko skladem a ePoukaz brzy vyprší?</h3>
      <p>Rozlišujte datum, do kdy musíte poukaz uplatnit, a den, kdy pomůcku skutečně dostanete. Podle ePreskripce může výdejna při včasném uplatnění přepnout poukaz do stavu přípravy. V takovém případě může výdej proběhnout i po původním datu platnosti. Pouhé telefonické zjištění dostupnosti však není potvrzením, že byl tento krok zaznamenán.</p>
      <ol class="zp-guide-steps">
        <li>Zkontrolujte skutečné datum platnosti svého ePoukazu; obvyklá lhůta je 30 dnů, předepisující může určit delší dobu nejvýše jeden rok.</li>
        <li>Zeptejte se výdejny, zda jej lze včas uplatnit a zda je příprava zaznamenána v systému.</li>
        <li>Pokud ještě probíhá požadované schválení pojišťovnou, stav přípravy nelze nastavit. Obraťte se na předepisujícího včas; prodloužení je možné jen u stále platného poukazu v přípustném stavu.</li>
        <li>Pokud se bezpečný pohyb doma nedá odložit, řešte s odborníkem dočasný postup a případně <a class="zp-text-link" href="<?php echo esc_url( home_url( '/pujceni-choditka/' ) ); ?>">půjčení vhodného chodítka</a>.</li>
      </ol>
      <p class="zp-muted-copy">Oficiální ePreskripce, ověřeno 28. 11. 2026: <a class="zp-text-link" href="https://epreskripce.gov.cz/faq/14-jaky-je-rozdil-a-souvislost-mezi-pojmy-datum-vystaveni-datum-platnosti-datum-uplatneni-datum-vydeje/" target="_blank" rel="noopener noreferrer">rozdíl mezi uplatněním a výdejem</a>, <a class="zp-text-link" href="https://epreskripce.gov.cz/faq/7-jak-zabranit-tomu-aby-nedoslo-z-duvodu-cekani-na-dodani-zdravotnickeho-prostredku-k-expiraci-epoukazu/" target="_blank" rel="noopener noreferrer">čekání na dodání</a> a <a class="zp-text-link" href="https://epreskripce.gov.cz/faq/30-jakou-je-mozne-nastavit-platnost-epoukazu-a-kdo-ji-muze-prodlouzit/" target="_blank" rel="noopener noreferrer">podmínky prodloužení</a>. Platí pro postup ePoukazu, nikoli jako individuální potvrzení úhrady.</p>
      <h3>Může výdejna chodítko doručit domů?</h3>
      <p>Zásilkový výdej může být za zákonných podmínek možný, ale není automaticky dostupný pro každý prostředek. U konkrétního výdejce se nejdřív informujte, zda smí danou pomůcku takto vydat, jak zajistí správné nastavení a předání návodu. Pokud potřebujete osobní nácvik, samotná zásilka jej nenahradí.</p>
      <div class="zp-hero-actions">
        <a class="zp-btn" href="<?php echo esc_url( home_url( '/co-zmerit-pred-vyberem-choditka/#poptavka-choditka' ) ); ?>">Připravit otázky k přesnému modelu</a>
        <a class="zp-text-link" href="#zp-overit-mesicni-seznam">Ověřit aktuální úhradu</a>
      </div>
    </div>
  </section>


  <section id="doplatek-choditka" class="zp-section zp-section-soft" aria-labelledby="doplatek-choditka-title">
    <div class="zp-wrap">
      <p class="zp-kicker">Rozpočet před výdejem · modelové částky</p>
      <h2 id="doplatek-choditka-title" class="zp-section-title">Kolik doplatím za chodítko a proč může být ve dvou výdejnách jiná cena?</h2>
      <p>VZP vysvětluje, že obchodní cena pomůcky se může u jednotlivých dodavatelů lišit. I při stejném úhradovém údaji proto nemusí být výsledný doplatek stejný. Nechte si před výdejem potvrdit konečnou cenu a skutečně použitelnou úhradu u svého poukazu. Porovnávejte pouze přesný model, který je pro člověka vhodný.</p>
      <figure class="zp-hero-art">
        <svg viewBox="0 0 640 290" role="img" aria-labelledby="zp-payment-diagram-title zp-payment-diagram-desc" style="display:block;width:100%;height:auto;max-width:640px;margin:auto">
          <title id="zp-payment-diagram-title">Dva modelové příklady doplatku</title>
          <desc id="zp-payment-diagram-desc">Při modelové úhradě 3000 korun je u ceny 3000 korun doplatek nula a u ceny 3800 korun doplatek 800 korun.</desc>
          <rect x="1" y="1" width="638" height="288" rx="18" fill="#fffdf8" stroke="#d9ddd6"/>
          <g font-family="system-ui,sans-serif" fill="#20251f" font-size="21">
            <text x="32" y="42" font-weight="700">Modelová cena A · 3 000 Kč</text>
            <rect x="32" y="60" width="420" height="46" rx="8" fill="#355d4b"/>
            <text x="48" y="90" fill="#ffffff" font-size="19">Modelová úhrada 3 000 Kč</text>
            <text x="32" y="133" font-size="19">Model A: pacient platí 0 Kč</text>
            <text x="32" y="178" font-weight="700">Modelová cena B · 3 800 Kč</text>
            <rect x="32" y="195" width="420" height="46" rx="8" fill="#355d4b"/>
            <rect x="452" y="195" width="112" height="46" rx="8" fill="#b96537"/>
            <text x="48" y="225" fill="#ffffff" font-size="19">Modelová úhrada 3 000 Kč</text>
            <text x="508" y="225" text-anchor="middle" fill="#ffffff" font-size="18">800 Kč</text>
            <text x="32" y="268" font-size="19">Model B: pacient platí 800 Kč</text>
          </g>
        </svg>
        <figcaption>Vymyšlené ceny a úhrada pouze pro vysvětlení výpočtu. Nejde o aktuální ceník, skutečný poukaz ani údaje k modelu MEYRA.</figcaption>
      </figure>
      <div class="zp-decision-grid">
        <article class="zp-decision-card"><h3>Výdejna A: stejný model za 3 000 Kč</h3><p>Pokud je v příkladu skutečně použitelná úhrada 3 000 Kč a cena stejná, nevzniká cenový rozdíl. To ještě neznamená, že každý člověk dostane chodítko bez doplatku nebo že jsou zahrnuté další objednané služby.</p></article>
        <article class="zp-decision-card"><h3>Výdejna B: stejný model za 3 800 Kč</h3><p>Za stejných modelových podmínek vychází doplatek 800 Kč. Před rozhodnutím zkontrolujte, zda porovnáváte totožnou variantu, možnost vyzkoušení, potřebné nastavení, příslušenství a případnou dopravu.</p></article>
      </div>
      <p>Praktická otázka pro výdejnu: „Jakou částku zaplatím při převzetí přesně tohoto modelu na svůj poukaz? Co je v ceně a co je samostatně placená služba?“ Požádejte o rozlišení položek ještě před tím, než se zavážete k objednávce. Cena při přímé koupi v e-shopu sama neurčuje doplatek na ePoukaz.</p>
      <p class="zp-muted-copy">Zdroj pravidla o doplatku: <a class="zp-text-link" href="https://www.vzp.cz/o-nas/tiskove-centrum/otazky-tydne/proplaceni-choditka" target="_blank" rel="noopener noreferrer">VZP – Proplacení chodítka</a>, ověřeno 7. 12. 2026. Aktuální úhrada konkrétního výrobku se ověřuje v platném seznamu a u výdejce; zde použitých 3 000 Kč je záměrně pouze ilustrativní hodnota.</p>
    </div>
  </section>
  <section id="zmena-modelu-epoukaz" class="zp-section" aria-labelledby="zmena-modelu-epoukaz-title">
    <div class="zp-wrap">
      <p class="zp-kicker">Když se při výdeji něco změní</p>
      <h2 id="zmena-modelu-epoukaz-title" class="zp-section-title">Výdejna nabízí jiné chodítko, než jsme čekali. Jak postupovat?</h2>
      <p>Rozlišujte chybu v předpisu od nabídky jiného zdravotnického prostředku při výdeji. Oficiální ePreskripce připouští výdej jiného kódu; změnu ostatních údajů předpisu kromě údajů o pojištění ovšem musí řešit předepisující. U pomůcky podléhající schválení doporučuje ePreskripce projednat záměnu s pojišťovnou. To není potvrzení, že libovolná záměna chodítka je bezpečná nebo hrazená.</p>
      <div class="zp-decision-grid">
        <article class="zp-decision-card"><h3>1. Předpis obsahuje nesprávný údaj</h3><p>Kontaktujte předepisujícího a popište, v čem se očekávaný výsledek liší. Podle stavu poukazu určí, zda jej lze opravit, nebo je třeba nový. Neobjednávejte druhou pomůcku v domnění, že se původní poukaz automaticky zruší.</p></article>
        <article class="zp-decision-card"><h3>2. Nabízený model je jiný</h3><p>Požádejte o přesná katalogová označení původního a nabízeného výrobku a vysvětlení rozdílů v rozměrech, způsobu opory, brzdách či výšce madel. Pokud změna ovlivňuje bezpečné používání, vyžádejte si odborné posouzení před převzetím. <a class="zp-text-link" href="<?php echo esc_url( home_url( '/co-zmerit-pred-vyberem-choditka/' ) ); ?>">Praktický seznam rozměrů</a>.</p></article>
        <article class="zp-decision-card"><h3>3. Nevíte, zda je poukaz už použitý</h3><p>Ve vlastní pacientské aplikaci eRecept lze zobrazit evidenci ePoukazů a údaj o jejich výdeji. Pokud aplikaci nepoužíváte nebo údaji nerozumíte, požádejte o vysvětlení výdejnu či předepisujícího. Přihlášení provádějte pouze přes oficiální službu, nikoli přes odkaz z nevyžádané zprávy.</p><p><a class="zp-text-link" href="https://epreskripce.gov.cz/aplikace-erecept/webove-a-mobilni-aplikace-pro-pacienta/" target="_blank" rel="noopener noreferrer">Oficiální pacientská aplikace</a>.</p></article>
        <article class="zp-decision-card"><h3>4. Potřebujete jiné řešení dřív, než se situace vyjasní</h3><p>Neodkládejte potřebnou pomoc při nebezpečné chůzi. Domluvte odborně vhodný dočasný postup; případná zápůjčka je samostatná smlouva. Pokud se obáváte dvojí platby, před uzavřením smlouvy si vyjasněte dobu nájmu, vrácení a podmínky výdeje na poukaz.</p><p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/pujceni-choditka/#porovnani-koupe-a-pujceni' ) ); ?>">Porovnat náklady půjčení a koupě</a>.</p></article>
      </div>
      <p class="zp-section-note">Při každé změně si ověřte tři samostatné věci: zda je nový model vhodný pro člověka, zda jej lze vydat na daný poukaz a kolik bude skutečný doplatek. Souhlas s jednou z těchto věcí nepotvrzuje zbývající dvě.</p>
      <p class="zp-muted-copy">Oficiální podklady ověřeny 7. 12. 2026: <a class="zp-text-link" href="https://epreskripce.gov.cz/faq/20-ma-vydejce-moznost-zmenit-cislo-pojistovny-a-cislo-pojistence/" target="_blank" rel="noopener noreferrer">ePreskripce – změna údajů a záměna</a> a <a class="zp-text-link" href="https://epreskripce.gov.cz/aplikace-erecept/webove-a-mobilni-aplikace-pro-pacienta/" target="_blank" rel="noopener noreferrer">informace o pacientské aplikaci</a>. Zápraží neověřuje individuální poukazy, neshromažďuje jejich identifikátory a nevydává potvrzení úhrady.</p>
    </div>
  </section>

  <section class="zp-section">
    <div class="zp-wrap zp-faq">
      <p class="zp-kicker">Časté otázky</p>
      <h2 class="zp-section-title">Rychlá orientace.</h2>

      <details>
        <summary>Je každé chodítko hrazené pojišťovnou?</summary>
        <p>Ne. Rozhoduje konkrétní zdravotnický prostředek, jeho zařazení a úhradové podmínky. Nestačí, že se výrobek obecně jmenuje chodítko nebo rollátor.</p>
      </details>
      <details>
        <summary>Stačí kód SÚKL 5005963 k výběru přesného rollátoru?</summary>
        <p>Ne. MEYRA uvádí stejný kód zdravotnického prostředku u označení IDEAL ROLLATOR 3061982 a ROLLATOR 2 3061982-R. Před výdejem ověřte přesný model, rozměry a ovládání a u oprávněného výdejce platné podmínky poukazu; tyto varianty nelze považovat za automaticky zaměnitelné. <a class="zp-text-link" href="#zp-identita-choditka-nadpis">Proč je nutné ověřit model</a>.</p>
      </details>
      <details>
        <summary>Musím mít od roku 2026 papírový poukaz?</summary>
        <p>Standardně ne. Od 1. ledna 2026 je běžnou formou ePoukaz. Papírový poukaz zůstává jen pro stanovené výjimky.</p>
      </details>
      <details>
        <summary>Mohu chodítko s ePoukazem koupit v libovolném e-shopu?</summary>
        <p>Ne automaticky. Maloobchodní prodej a výdej prostředku na poukaz jsou odlišné cesty. Před objednáním ověřte, zda konkrétní výdejce ePoukaz pro daný prostředek zpracuje.</p>
      </details>
      <details>
        <summary>Je úhrada 3 408 Kč v seznamu SÚKL automatickým nárokem bez doplatku?</summary>
        <p>Ne. SÚKL v oficiálních seznamech pro listopad 2026 až leden 2027 uvádí u IDEAL ROLLATOR 3061982, kód 5005963, úhradu 3 408 Kč. To ale nepotvrzuje individuální nárok ani konečný doplatek, možnost uplatnit ePoukaz u libovolného e-shopu nebo zaměnitelnost podobně pojmenovaných modelů. Každý seznam platí jen pro svůj měsíc; lednový záznam po 31. 1. 2027 už není aktuální. <a class="zp-text-link" href="#zp-overit-mesicni-seznam">Ověřit přesný řádek a aktuální podmínky</a>.</p>
      </details>
    </div>
  </section>

  <section class="zp-section zp-section-soft">
    <div class="zp-wrap">
      <p class="zp-kicker">Oficiální zdroje</p>
      <h2 class="zp-section-title">Ověřujte u zdroje, ne podle reklamního textu.</h2>

      <div class="zp-resource-sources">
        <article id="zp-overit-mesicni-seznam">
          <h3>Jak ověřit aktuální měsíční seznam úhrad ZP</h3>
          <p>Na úřední desce SÚKL otevřete <strong>Seznamy ZP</strong> a vyberte seznam hrazených prostředků na poukaz platný pro daný měsíc (nikoli seznam léků ani návrh seznamu). V dokumentu vyhledejte <strong>kód 5005963</strong> a znovu prověřte identitu výrobku, podmínky a výši úhrady s oprávněným výdejcem. Částka v seznamu neprokazuje individuální nárok, konečný doplatek ani vhodnost pro člověka.</p>
          <?php if ( $zp_sukl_january_active ) : ?>
            <p><strong>Leden 2027 — konkrétní řádek ověřen 31. 12.:</strong> finální seznam SÚKL platný k 1. 1. 2027 (č. j. sukl374803/2026), strana 10 z 91, uvádí <strong>5005963 · IDEAL ROLLATOR 3061982 · úhrada 3 408 Kč</strong>. Další podmínky, konečný doplatek, přesný vydávaný model a individuální předpis potvrzuje lékař a oprávněný výdejce.</p>
            <a class="zp-text-link" href="https://eud.sukl.gov.cz/pub/deska/40000001/athena/26V01CGV@SUKLAA/26D0WH9O@SUKLAA/ZPSCAU_20270101.pdf" target="_blank" rel="noopener noreferrer">Otevřít oficiální PDF SÚKL (strana 10)</a>
            <a class="zp-text-link" href="https://eud.sukl.gov.cz/pub/deska/40000001/athena/26V01CGV@SUKLAA" target="_blank" rel="noopener noreferrer">Oznámení na úřední desce</a>
          <?php elseif ( $zp_sukl_december_active ) : ?>
            <p><strong>Prosinec 2026 — konkrétní řádek ověřen 27. 11.:</strong> finální seznam SÚKL platný k 1. 12. 2026 (č. j. sukl343339/2026), strana 11 z 92, uvádí <strong>5005963 · IDEAL ROLLATOR 3061982 · úhrada 3 408 Kč</strong>. Další podmínky, konečný doplatek, přesný vydávaný model a individuální předpis potvrzuje lékař a oprávněný výdejce.</p>
            <a class="zp-text-link" href="https://eud.sukl.gov.cz/pub/deska/40000001/athena/26V01BJW@SUKLAA/26D0VOL8@SUKLAA/ZPSCAU_20261201.pdf" target="_blank" rel="noopener noreferrer">Otevřít oficiální PDF SÚKL (strana 11)</a>
            <a class="zp-text-link" href="https://eud.sukl.gov.cz/pub/deska/40000001/athena/26V01BJW@SUKLAA" target="_blank" rel="noopener noreferrer">Oznámení na úřední desce</a>
          <?php elseif ( $zp_sukl_november_active ) : ?>
            <p><strong>Listopad 2026 — konkrétní řádek ověřen 10. 11.:</strong> finální seznam SÚKL platný k 1. 11. 2026 (č. j. sukl313250/2026), strana 10 z 92, uvádí <strong>5005963 · IDEAL ROLLATOR 3061982 · úhrada 3 408 Kč</strong>. Další podmínky, konečný doplatek, přesný vydávaný model a individuální předpis potvrzuje lékař a oprávněný výdejce.</p>
            <a class="zp-text-link" href="https://eud.sukl.gov.cz/pub/deska/40000001/athena/26V01973@SUKLAA/26D0TU21@SUKLAA/ZPSCAU_20261101.pdf" target="_blank" rel="noopener noreferrer">Otevřít oficiální PDF SÚKL (strana 10)</a>
            <a class="zp-text-link" href="https://eud.sukl.gov.cz/pub/deska/40000001/athena/26V01973@SUKLAA" target="_blank" rel="noopener noreferrer">Oznámení na úřední desce</a>
          <?php else : ?>
            <p>Vybírejte seznam podle měsíce, ve kterém ověřujete úhradu. Záznam z listopadu 2026 až ledna 2027 se nesmí vydávat za aktuální úhradu jiného měsíce.</p>
          <?php endif; ?>
          <?php if ( $zp_sukl_december_published && $zp_sukl_november_active ) : ?>
            <p><strong>Pro výdej od 1. 12. 2026:</strong> SÚKL již zveřejnil finální prosincový seznam, jehož platnost nezačíná před 1. prosincem. <a class="zp-text-link" href="https://eud.sukl.gov.cz/pub/deska/40000001/athena/26V01BJW@SUKLAA/26D0VOL8@SUKLAA/ZPSCAU_20261201.pdf" target="_blank" rel="noopener noreferrer">Prosincový PDF (strana 11)</a>. Dnešní úhradu ověřujte podle listopadového seznamu.</p>
          <?php endif; ?>
          <p><a class="zp-text-link" href="https://eud.sukl.gov.cz/pub/deska/40000001/athena/?kategorie_id=11" target="_blank" rel="noopener noreferrer">Otevřít úřední desku SÚKL — Seznamy ZP</a></p>
          <p class="zp-muted-copy">Ověřeno 10. 11. 2026: zveřejnění i přesný položkový záznam 5005963 v oficiálním listopadovém PDF. <?php if ( $zp_sukl_december_published ) : ?>Prosincový řádek ověřen 27. 11. 2026. <?php endif; ?><?php if ( $zp_sukl_today >= '2027-01-01' ) : ?>Lednový řádek ověřen 31. 12. 2026. <?php endif; ?>Nenahrazuje rozhodnutí o individuálním nároku.</p>
        </article>
        <article>
          <h3>SÚKL: povinný ePoukaz od 1. 1. 2026</h3>
          <p>Ověřeno 6. 10. 2026.</p>
          <a href="https://sukl.gov.cz/media/tiskove-zpravy/poukaz-na-zdravotnicke-prostredky-od-1-ledna-2026-uz-jen-elektronicky/" target="_blank" rel="noopener">Otevřít zdroj SÚKL</a>
        </article>
        <article>
          <h3>SÚKL: pravidla předepisování a výdeje od roku 2026</h3>
          <p>Ověřeno 6. 10. 2026.</p>
          <a href="https://sukl.gov.cz/faq/jaka-jsou-pravidla-pro-predepisovani-a-vydej-zdravotnickych-prostredku-od-1-1-2026/" target="_blank" rel="noopener">Otevřít pravidla SÚKL</a>
        </article>
        <article>
          <h3>VZP: zpětné proplacení zakoupeného chodítka není možné</h3>
          <p>Ověřeno 6. 10. 2026.</p>
          <a href="https://www.vzp.cz/o-nas/tiskove-centrum/otazky-tydne/proplaceni-choditka" target="_blank" rel="noopener">Otevřít zdroj VZP</a>
        </article>
        <article>
          <h3>VZP: preskripce běžných chodítek a frekvenční limit</h3>
          <p>VZP uvádí mimo jiné praktického lékaře a maximálně 1 kus za 5 let u běžných kolových/bodových chodítek.</p>
          <a href="https://www.vzp.cz/o-nas/aktuality/jake-zdravotnicke-prostredky-pro-pacienty-s-poruchou-mobility-muze-od-1-1-2022-predepsat-prakticky-lekar" target="_blank" rel="noopener">Otevřít zdroj VZP</a>
        </article>
        <article>
          <h3>SÚKL: listopadový seznam cen a úhrad ZP k 1. 11. 2026</h3>
          <p>Oficiální řádek 5005963 · IDEAL ROLLATOR 3061982 · úhrada 3 408 Kč, ověřeno 10. 11. 2026. Platnost částky je omezená na listopad, individuální doplatek není potvrzen.</p>
          <a href="https://eud.sukl.gov.cz/pub/deska/40000001/athena/26V01973@SUKLAA/26D0TU21@SUKLAA/ZPSCAU_20261101.pdf" target="_blank" rel="noopener noreferrer">Otevřít oficiální PDF (strana 10)</a>
        </article>
        <?php if ( $zp_sukl_december_published ) : ?>
        <article>
          <h3>SÚKL: prosincový seznam cen a úhrad ZP k 1. 12. 2026</h3>
          <p>Oficiální řádek 5005963 · IDEAL ROLLATOR 3061982 · úhrada 3 408 Kč, ověřeno 27. 11. 2026. Platí pouze v prosinci 2026; individuální nárok ani doplatek nejsou potvrzeny.</p>
          <a href="https://eud.sukl.gov.cz/pub/deska/40000001/athena/26V01BJW@SUKLAA/26D0VOL8@SUKLAA/ZPSCAU_20261201.pdf" target="_blank" rel="noopener noreferrer">Otevřít oficiální PDF (strana 11)</a>
        </article>
        <?php endif; ?>
      </div>

      <p class="zp-disclaimer"><strong>Hranice Zápraží:</strong> tato stránka vysvětluje postup a ověřené veřejné údaje. Nejde o diagnózu, preskripci ani potvrzení individuálního nároku na úhradu.</p>
    </div>
  </section>
  <section class="zp-section zp-paper-checklist" data-zp-paper-checklist="walker-epoukaz-visit" aria-label="Prázdný pracovní list pro rozhovor s lékařem a výdejnou">
    <div class="zp-wrap">
      <p class="zp-kicker">Zápraží · pracovní list pro rodinu</p>
      <h2 class="zp-section-title">Chodítko na pojišťovnu: otázky před ePoukazem a výdejem</h2>
      <p>Vezměte si tento prázdný seznam k rozhovoru s lékařem a oprávněným výdejcem. Zápraží údaje nikam neposílá ani neukládá; zdravotní a osobní údaje do webu nevyplňujte.</p>
      <ol class="zp-paper-questions">
        <li><strong>Je nejdřív potřeba odborně ověřit bezpečný typ chodítka a ovládání?</strong><span class="zp-paper-note-line" aria-hidden="true"></span><span class="zp-paper-note-line" aria-hidden="true"></span></li>
        <li><strong>Připadá v naší situaci pro konkrétní prostředek v úvahu ePoukaz? Kdo ho může předepsat?</strong><span class="zp-paper-note-line" aria-hidden="true"></span><span class="zp-paper-note-line" aria-hidden="true"></span></li>
        <li><strong>Jaké je přesné označení modelu a kód zdravotnického prostředku? Nezaměňujeme varianty?</strong><span class="zp-paper-note-line" aria-hidden="true"></span><span class="zp-paper-note-line" aria-hidden="true"></span></li>
        <li><strong>Je výdejce oprávněný tento model vydat na ePoukaz a je skutečně dostupný?</strong><span class="zp-paper-note-line" aria-hidden="true"></span><span class="zp-paper-note-line" aria-hidden="true"></span></li>
        <li><strong>Jaká platí aktuální úhrada, případný doplatek a podmínky výdeje?</strong><span class="zp-paper-note-line" aria-hidden="true"></span><span class="zp-paper-note-line" aria-hidden="true"></span></li>
        <li><strong>Kdo před předáním ověří rozměry, nosnost, nastavení, brzdy a návod přesného modelu?</strong><span class="zp-paper-note-line" aria-hidden="true"></span><span class="zp-paper-note-line" aria-hidden="true"></span></li>
      </ol>
      <p class="zp-disclaimer"><strong>Předem nekupujte chodítko s očekáváním zpětného proplacení.</strong> Zápraží nepotvrzuje vhodnost pomůcky ani nárok na úhradu. Při nejisté chůzi nebo potřebě fyzické pomoci požádejte nejdřív o odborné posouzení.</p>
      <p class="zp-muted-copy">Zdroje a pravidla s datem ověření: zaprazi.cz/choditko-na-pojistovnu/ · SÚKL a VZP. Bez záznamu osobních údajů na webu.</p>
    </div>
  </section>
</main>
<?php get_footer(); ?>
