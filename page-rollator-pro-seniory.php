<?php
/* ZP_RELEASE_0_8_263 */
/*
Template Name: Zápraží — Rollátor pro seniory
*/
get_header();
?>
<main id="main-content" tabindex="-1">
  <section class="zp-hero">
    <div class="zp-wrap">
      <p class="zp-kicker">Zápraží · Chůze venku</p>
      <h1>Rollátor pro seniory: kdy dává smysl čtyřkolové chodítko s brzdami?</h1>
      <p class="zp-lead">Rollátor dává smysl jen tehdy, když člověk bezpečně zvládá ruční brzdy. Vedle šířky a výšky řešte také sedátko, skládání, nosnost a prostor pro bezpečné otáčení.</p>
      <a class="zp-btn" data-zp-journey="advisor" href="#poradce-rollator">Spustit poradce</a>
      <p class="zp-muted-copy"><a class="zp-text-link" href="<?php echo esc_url( home_url( '/co-zmerit-pred-vyberem-choditka/' ) ); ?>">Co změřit a ověřit před výběrem rollátoru</a> · <a class="zp-text-link" href="#rollator-uzke-dvere">Projde rollátor dveřmi 60 cm?</a> · <a class="zp-text-link" href="#cena-rollatoru-meyra">MEYRA: ceny a varianty</a> · <a class="zp-text-link" href="#rollator-v-zime">Rollátor v zimě</a> · <a class="zp-text-link" href="#bezpecne-pouziti-rollatoru">Co ověřit před výběrem</a> · <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditka-pro-seniory/#vyber-typu' ) ); ?>">Zpět na srovnání typů chodítek</a></p>
    </div>
  </section>

  <section id="poradce-rollator" class="zp-wrap zp-advisor-section">
    <div class="zp-panel">
      <p class="zp-kicker">Domácí poradce · Rollátor</p>
      <h2>Zvládne člověk bezpečně používat ruční brzdy?</h2>
      <p>Neptáme se na diagnózu. Pokud brzdy bezpečně nezvládá, brzděný rollátor automaticky nedoporučíme.</p>

      <div id="zp-rollator-advisor" class="zp-advisor-form zp-guided-advisor" role="form">
        <nav class="zp-advisor-steps zp-mobility-journey" aria-label="Jak poradce funguje">
          <ol>
            <li data-zp-mobility-journey="1" aria-current="step"><span>1</span><strong>Vaše potřeby</strong></li>
            <li data-zp-mobility-journey="2"><span>2</span><strong>Kontrola modelu</strong></li>
            <li data-zp-mobility-journey="3"><span>3</span><strong>Možnosti pořízení</strong></li>
          </ol>
          <p>Nejdřív odpovědi, potom konkrétní parametry. Nabídka se zpřístupní až po ověření všech potřebných kontrol.</p>
        </nav>
        <fieldset class="zp-fieldset" data-zp-roll-required="supportNeed">
          <legend>Jak velkou oporu při chůzi potřebuje?</legend>
          <label class="zp-choice"><input type="radio" name="supportNeed" value="steady" required><span><strong>Stabilní oporu při většině kroků</strong></span></label>
          <label class="zp-choice"><input type="radio" name="supportNeed" value="light"><span><strong>Spíš lehkou oporu</strong></span></label>
          <label class="zp-choice"><input type="radio" name="supportNeed" value="person_assist"><span><strong>Často fyzicky pomáhá další osoba</strong></span></label>
          <label class="zp-choice"><input type="radio" name="supportNeed" value="unknown"><span><strong>Nevím</strong></span></label>
        </fieldset>

        <fieldset class="zp-fieldset" data-zp-roll-required="handBrakes" data-zp-roll-condition="steady" hidden>
          <legend>Zvládne bezpečně stisknout a používat ruční brzdy?</legend>
          <label class="zp-choice"><input type="radio" name="handBrakes" value="yes" required><span><strong>Ano</strong></span></label>
          <label class="zp-choice"><input type="radio" name="handBrakes" value="no"><span><strong>Ne</strong></span></label>
          <label class="zp-choice"><input type="radio" name="handBrakes" value="unknown"><span><strong>Nevím</strong></span></label>
        </fieldset>

        <fieldset class="zp-fieldset" data-zp-roll-condition="steady" hidden>
          <legend>Co je prakticky důležité?</legend>
          <label class="zp-choice"><input type="checkbox" name="seatNeeded"><span><strong>Sedátko pro odpočinek</strong></span></label>
          <label class="zp-choice"><input type="checkbox" name="transportNeed"><span><strong>Časté převážení autem</strong></span></label>
        </fieldset>

        <fieldset class="zp-fieldset" data-zp-roll-condition="steady" hidden>
          <legend>Jak dlouho bude řešení pravděpodobně potřeba?</legend>
          <label class="zp-choice"><input type="radio" name="duration" value="short_term"><span><strong>Spíš dočasně</strong></span></label>
          <label class="zp-choice"><input type="radio" name="duration" value="long_term"><span><strong>Spíš dlouhodobě</strong></span></label>
          <label class="zp-choice"><input type="radio" name="duration" value="unknown" checked><span><strong>Nevím</strong></span></label>
        </fieldset>

        <div id="zp-rollator-errors" class="zp-advisor-errors" role="alert" aria-live="assertive" hidden></div>
        <div class="zp-advisor-action">
          <p id="zp-rollator-progress" class="zp-advisor-progress" role="status" aria-live="polite" aria-atomic="true" hidden></p>
          <button class="zp-btn zp-submit" type="button" id="zp-rollator-submit">Zjistit vhodný další krok</button>
        </div>
        <p class="zp-privacy-note">Odpovědi zůstávají v prohlížeči.</p>
      </div>

      <section id="zp-rollator-result" class="zp-result" aria-live="polite" tabindex="-1" hidden></section>
    </div>
  </section>

  <section id="rollator-v-zime" class="zp-section zp-section-soft" aria-labelledby="rollator-v-zime-nadpis" data-zp-winter-guide="winter-mobility">
    <div class="zp-wrap">
      <p class="zp-kicker">Zimní cesta · Rozhodnutí před odchodem</p>
      <h2 id="rollator-v-zime-nadpis" class="zp-section-title">Rollátor v zimě: je bezpečné vyrazit na chodník?</h2>
      <p><strong>Na náledí nebo zasněžené neudržované cestě raději cestu odložte nebo zajistěte jiný způsob dopravy.</strong> Čtyři kola, ruční brzdy ani obuv s dobrou přilnavostí nezaručují bezpečnost na ledu. Předem zkontrolujte skutečný povrch celé trasy, včetně vstupu do domu, obrubníků a návratu domů. Nezkoušejte kompenzovat kluzký povrch silnějším brzděním.</p>
      <div class="zp-decision-grid">
        <article class="zp-decision-card">
          <h3>1. Led, neodklizený sníh nebo nejistý povrch</h3>
          <p>Neplánujte zkoušku rollátoru na kluzké cestě. Pokud lze, odložte cestu a požádejte o nákup, vyzvednutí léků nebo odstranění sněhu a ledu. Je-li cesta k lékaři nutná, domluvte vhodný způsob dopravy předem.</p>
          <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/prevoz-seniora-k-lekari/' ) ); ?>">Možnosti dopravy k lékaři</a></p>
        </article>
        <article class="zp-decision-card">
          <h3>2. Odklizená rovná cesta bez náledí</h3>
          <p>Naplánujte trasu za denního světla s možností návratu. Použijte pouze pomůcku, kterou již umíte bezpečně ovládat a jejíž návod daný povrch dovoluje. Zkontrolujte kola, brzdy a zajištění konstrukce. Pokud si nejste jistí, využijte pomoc a posouzení odborníka.</p>
          <p><a class="zp-text-link" href="#bezpecne-pouziti-rollatoru">Čtyři kontroly rollátoru podle návodu</a></p>
        </article>
        <article class="zp-decision-card">
          <h3>3. Dobré obutí nenahradí bezpečnou trasu</h3>
          <p>Volte dobře padnoucí uzavřenou obuv, která drží na noze, má pevné zapínání a dobrou přilnavost. Nepředpokládejte, že každý široký model na suchý zip je vhodný do sněhu nebo na led. Ověřte použití a podrážku u konkrétního výrobce.</p>
          <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/obuv-pro-seniory/' ) ); ?>">Jak ověřit správné obutí</a></p>
        </article>
      </div>
      <p>Řešíte nový typ opory pro běžnou chůzi na vhodném povrchu? <a class="zp-text-link" href="#poradce-rollator">Prověřte ovládání brzd v poradci</a>. Výsledek není potvrzením bezpečné chůze na náledí ani individuálního zdravotního stavu.</p>
      <p class="zp-muted-copy">Obecná prevence pádů, zdroje zkontrolovány 27. 11. 2026: <a class="zp-text-link" href="https://www.uhd.nhs.uk/services/elderly-care/falls-prevention" target="_blank" rel="noopener">University Hospitals Dorset — prevence pádů</a>; <a class="zp-text-link" href="https://oxfordhealth.nhs.uk/falls/guidance/weather-safety/" target="_blank" rel="noopener">Oxford Health NHS — bezpečnost v zimním počasí</a>; <a class="zp-text-link" href="https://www.uhmb.nhs.uk/news-and-events/latest-news/stay-steady-winter-simple-steps-prevent-falls" target="_blank" rel="noopener">University Hospitals of Morecambe Bay — zimní prevence pádů</a>. Pro konkrétní pomůcku platí aktuální návod výrobce a individuální posouzení.</p>
    </div>
  </section>

  <section id="rollator-uzke-dvere" class="zp-section zp-section-soft" aria-labelledby="rollator-uzke-dvere-nadpis">
    <div class="zp-wrap">
      <p class="zp-kicker">Úzké dveře · Kontrola před nákupem</p>
      <h2 id="rollator-uzke-dvere-nadpis" class="zp-section-title">Projde rollátor dveřmi širokými 60 cm?</h2>
      <p><strong>Nerozhoduje název modelu, ale skutečná volná šířka průchodu a přesně dodaná varianta.</strong> Aktuální produktový detail výrobce MEYRA a novější návod pro Ideal Rollator 3061982 uvádějí celkovou šířku <strong>61,5 cm</strong>. Pokud naměříte mezi otevřenými dveřmi a zárubní opravdu jen <strong>60 cm</strong>, podle tohoto údaje se takto široký model nevejde. Nezkoušejte průchod vynutit ani automaticky nevybírejte jinou pomůcku pouze podle centimetru.</p>
      <p><strong>Pozor, veřejné podklady se liší:</strong> starší návod MEYRA označený jako verze 02/2018 pro model 3061982 uvádí <strong>59 cm</strong>, zatímco novější návod uvádí <strong>615 mm</strong>. Rozdíl není doklad, že konkrétní objednávaný kus projde; může jít o odlišnou revizi nebo dokumentaci. Pokud není přesná varianta jistá, používejte do potvrzení širší publikovaný rozměr. Před závazným výběrem požádejte výrobce či výdejce o rozměr <strong>přesné dodávané varianty</strong>, ideálně potvrzený pro nejširší místo rozloženého rollátoru včetně vystupujících částí.</p>
      <p><strong>Pozor na podobné názvy:</strong> výrobce samostatně nabízí <strong>ROLLATOR 2, kód 3061982-R, se šířkou 59 cm</strong>. Není to totožná produktová položka jako IDEAL ROLLATOR 3061982 (61,5 cm). Ani katalogových 59 cm u jiné varianty nepotvrzuje, že člověk s pomůckou bezpečně projde 60cm dveřmi; stále je nutné ověřit skutečný kus, volný prostor pro ruce a bezpečnou manipulaci. Nezaměňujte kódy variant při porovnávání obchodních nabídek.</p>
      <h3 id="zp-meyra-varianty-nadpis">MEYRA Ideal 3061982 vs. Rollator 2 3061982-R: srovnání rozměrů</h3>
      <p>Oba názvy se snadno spletou. Následující hodnoty patří dvěma různým katalogovým položkám na webu výrobce, ne konkrétnímu kusu v bazaru ani nepotvrzené dodávce obchodníka.</p>
      <div class="zp-walker-compare-grid zp-walker-compare-grid-two" aria-labelledby="zp-meyra-varianty-nadpis">
        <article class="zp-walker-compare-card">
          <h3>IDEAL ROLLATOR</h3>
          <p class="zp-walker-compare-model">Katalogové číslo 3061982</p>
          <dl><div><dt>Celková šířka</dt><dd>61,5 cm</dd></div><div><dt>Hloubka</dt><dd>68 cm</dd></div><div><dt>Výška madel</dt><dd>79–97 cm</dd></div><div><dt>Výška sedátka</dt><dd>61 cm</dd></div><div><dt>Šířka sedátka</dt><dd>42 cm</dd></div><div><dt>Hmotnost</dt><dd>10,2 kg</dd></div><div><dt>Nosnost</dt><dd>130 kg</dd></div></dl>
          <p>Podle katalogové šířky se nevejde do skutečně volného průchodu 60 cm. Pro přesun a uložení zohledněte také hmotnost a hloubku.</p>
        </article>
        <article class="zp-walker-compare-card">
          <h3>ROLLATOR 2</h3>
          <p class="zp-walker-compare-model">Katalogové číslo 3061982-R</p>
          <dl><div><dt>Celková šířka</dt><dd>59 cm</dd></div><div><dt>Hloubka</dt><dd>65 cm</dd></div><div><dt>Výška madel</dt><dd>79–95 cm</dd></div><div><dt>Výška sedátka</dt><dd>60 cm</dd></div><div><dt>Šířka sedátka</dt><dd>42 cm</dd></div><div><dt>Hmotnost</dt><dd>9,5 kg</dd></div><div><dt>Nosnost</dt><dd>130 kg</dd></div></dl>
          <p>Je katalogově o 2,5 cm užší. Při skutečně volných 60 cm zbývá jen 1 cm celkové geometrické vůle; to nepotvrzuje bezpečný průchod. Jde pouze o technické srovnání, ne ověřenou nákupní nabídku.</p>
        </article>
      </div>
      <p class="zp-muted-copy">Zdroj parametrů: veřejné produktové listy MEYRA <a class="zp-text-link" href="https://eshop.meyra.cz/product/choditka_-berle_-hole/ctyrkolove-choditko-ideal-rollator-/191" target="_blank" rel="noopener noreferrer">3061982</a> a <a class="zp-text-link" href="https://eshop.meyra.cz/product/choditka_-berle_-hole/ctyrkolove-choditko-rollator-2/428" target="_blank" rel="noopener noreferrer">3061982-R</a>, zkontrolováno 28. 11. 2026. Údaje z návodu a skutečného štítku mohou vyžadovat další ověření. Varianty nezaměňujte ani při ověřování úhrady.</p>
      <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/co-zmerit-pred-vyberem-choditka/#poptavka-choditka' ) ); ?>">Připravit dotaz na přesnou variantu</a> · <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditka-pro-seniory/#choditko-z-bazaru' ) ); ?>">Co prověřit u použitého rollátoru</a></p>
      <p><strong>Rozpor také u konkrétní nabídky:</strong> Lékárna.cz prodává pomůcku pod názvem MEYRA Ideal rollator a uvádí <strong>šířku 59 cm, výšku madel 79–99 cm</strong> a vlastní kód zboží 473021, ale v popisu neuvádí výrobní kód <strong>3061982</strong>. <strong>Přiložený návod na téže stránce přitom výslovně uvádí model 3061982, šířku 615 mm a madla 790–970 mm</strong> — tedy jiné rozměry než tabulka obchodu. Ani odkazovaný návod sám neprokazuje, který kus bude skutečně dodán; nabídku také nelze zaměnit za samostatný ROLLATOR 2 3061982-R. <strong>Neberte obchodní rozměr 59 cm jako potvrzení průchodu 60cm dveřmi.</strong> Před koupí si u prodejce vyžádejte výrobní kód na štítku, aktuální návod a skutečnou šířku přesně dodaného kusu; do té doby zůstává kontrola vhodnosti i nákupní nabídka v poradci podmíněná ověřením.</p>
      <div class="zp-decision-grid">
        <article class="zp-decision-card">
          <h3>1. Změřte skutečný průchod</h3>
          <p>Otevřete dveře do běžné polohy a změřte nejužší volný prostor mezi křídlem, klikou a zárubní. Nezapomeňte na místo k otočení u WC, postele nebo v předsíni.</p>
        </article>
        <article class="zp-decision-card">
          <h3>2. Ověřte přesný kus, ne podobný katalog</h3>
          <p>Požádejte o kód přesné varianty, aktuální návod a celkovou provozní šířku. Rozporných 59 a 61,5 cm neberte jako toleranci ani příslib průjezdu.</p>
        </article>
        <article class="zp-decision-card">
          <h3>3. Před koupí řešte i bezpečnost chůze</h3>
          <p>Volný průchod sám nestačí. Ověřte ovládání ruční i parkovací brzdy, stabilitu a skutečnou trasu. Je-li použití nejisté, vhodný typ opory nejprve posuďte s odborníkem.</p>
        </article>
      </div>
      <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/co-zmerit-pred-vyberem-choditka/#co-zmerit' ) ); ?>">Otevřít sedm měření pro chodítko a rollátor</a> · <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditko-do-bytu-pro-seniory/#poradce-choditko-byt' ) ); ?>">Prověřit jiné typy opory pro byt</a> · <a class="zp-text-link" href="#poradce-rollator">Vrátit se k poradci pro rollátor</a></p>
      <p class="zp-muted-copy">Kontrola veřejných podkladů 10. 11. 2026: <a class="zp-text-link" href="https://eshop.meyra.cz/product/choditka_-berle_-hole/ctyrkolove-choditko-ideal-rollator-/191" target="_blank" rel="noopener">MEYRA, produktový detail 3061982 (61,5 cm)</a>, <a class="zp-text-link" href="https://www.meyra.cz/upload/files/produkty/Hole-berle-choditka/navod-k-pouziti-ideal-rollator.pdf" target="_blank" rel="noopener">MEYRA, novější návod pro 3061982 (615 mm)</a> a <a class="zp-text-link" href="https://www.meyra.cz/upload/files/produkty/Hole-berle-choditka/Navod-k-pouziti-rollator-3061982.pdf" target="_blank" rel="noopener">MEYRA, starší návod 02/2018 (590 mm)</a> a <a class="zp-text-link" href="https://eshop.meyra.cz/product/choditka_-berle_-hole/ctyrkolove-choditko-rollator-2/428" target="_blank" rel="noopener">MEYRA, samostatná varianta ROLLATOR 2 3061982-R (59 cm)</a>. Bez potvrzení konkrétní dodávky neprohlašujeme individuální průchodnost ani vhodnost.</p>
      <p class="zp-muted-copy">Kontrola odlišné nabídky 20. 11. 2026: veřejná tabulka Lékárna.cz pro MEYRA Ideal uvádí 59 cm, madla 79–99 cm a obchodní kód 473021; <a class="zp-text-link" href="https://lekarnacz.vshcdn.net/upload/na/vo/navod-k-pouziti-rollator-ideal-3061982-2387338.pdf" target="_blank" rel="noopener">návod přiložený u této nabídky uvádí model 3061982, šířku 615 mm a madla 790–970 mm</a>. Odkaz vede pouze na technický dokument, nikoli přímo do obchodu. Jde o rozporné veřejné podklady, nikoli ověření skutečně dodávaného kusu, průchodnosti nebo doporučení k nákupu.</p>
    </div>
  </section>

  <section id="rollator-se-sedatkem" class="zp-section" data-zp-search-intent="rollator-seat">
    <div class="zp-wrap">
      <p class="zp-kicker">Chodítko se sedátkem · Rychlé rozhodnutí</p>
      <h2 class="zp-section-title">Rollátor se sedátkem pro seniory: kdy pomůže při odpočinku a kdy není vhodný?</h2>
      <p>Pokud hledáte <strong>čtyřkolové chodítko se sedátkem</strong>, nezačínejte cenou. Sedátko usnadňuje plánování přestávek při chůzi, ale z rollátoru nedělá přepravní vozík. Rozhodují bezpečné ruční a parkovací brzdy, konkrétní trasa a schopnost bezpečně usednout a zase vstát.</p>
      <div class="zp-decision-grid">
        <article class="zp-decision-card">
          <h3>Potřebujete si během procházky odpočinout</h3>
          <p>Sedátko může být užitečné, pokud je člověk schopný rollátor bezpečně zastavit, zajistit parkovací brzdy, usednout a znovu vstát. Před použitím zkontrolujte stabilní rovný podklad, pokyny výrobce a zda lze sed používat bez pomoci další osoby.</p>
          <p><a class="zp-text-link" href="#poradce-rollator">Prověřit bezpečné ovládání brzd</a></p>
        </article>
        <article class="zp-decision-card">
          <h3>Chcete na sedátku někoho vozit</h3>
          <p>Rollátor se sedátkem <strong>není automaticky transportní invalidní vozík</strong>. Nepoužívejte jej k převozu sedící osoby, pokud to výslovně neumožňuje návod přesného modelu. Potřebu přepravy řešte samostatně, ne výběrem většího sedátka.</p>
          <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/invalidni-vozik/#poradce-vozik' ) ); ?>">Kdy místo rollátoru řešit vozík</a></p>
        </article>
        <article class="zp-decision-card">
          <h3>Brzdy nebo vstávání nejsou jisté</h3>
          <p>Při nespolehlivém ovládání brzd, riziku pádu při usedání nebo běžné fyzické asistenci při chůzi nepovažujte sedátko za bezpečnou náhradu odpočinkového místa. Nejprve s odborníkem ověřte vhodný typ opory a bezpečný způsob přesunu.</p>
          <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditka-pro-seniory/#vyber-typu' ) ); ?>">Porovnat jiné typy opory</a></p>
        </article>
      </div>
      <p><strong>Než se rozhodnete:</strong> změřte nejmenší průchod, ověřte rozsah výšky madel, povolené zatížení a prostor, kde lze rollátor bezpečně zaparkovat. U ověřeného modelu MEYRA Ideal 3061982 výrobce uvádí celkovou šířku 61,5 cm, šířku sedu 42 cm a výšku sedátka 61 cm. To jsou technické rozměry, nikoli potvrzení, že člověk bezpečně dosáhne chodidly na zem, usedne a vstane.</p>
      <div class="zp-hero-actions" aria-label="Další kroky po kontrole bezpečnosti rollátoru">
        <a class="zp-btn" href="#poradce-rollator">Zjistit vhodný další krok</a>
        <a class="zp-text-link" href="<?php echo esc_url( home_url( '/co-zmerit-pred-vyberem-choditka/#co-zmerit' ) ); ?>">Sedm měření před výběrem</a>
        <a class="zp-text-link" href="<?php echo esc_url( home_url( '/pujceni-choditka/#rozpocet-pujceni-choditka' ) ); ?>">Spočítat půjčovné</a>
        <a class="zp-text-link" href="<?php echo esc_url( home_url( '/pujceni-choditka/#pujcovna-noano' ) ); ?>">Další tři příklady pronájmu u NOANO</a>
      </div>
      <p class="zp-disclaimer">Tento přehled je obecný; není potvrzením vhodnosti konkrétní pomůcky ani povolením použít sedátko bez posouzení rizika. Produkt a obchodní nabídka se zobrazují pouze ve stávajícím poradci po splnění jeho bezpečnostních podmínek.</p>
    </div>
  </section>

  <section class="zp-section zp-section-soft">
    <div class="zp-wrap">
      <h2 class="zp-section-title">Ověřený kandidát: MEYRA Ideal Rollator 3061982.</h2>
      <div class="zp-grid">
        <article class="zp-card"><h3>Rozměry</h3><p>Výška madel 79–97 cm, celková šířka 61,5 cm, nosnost 130 kg. Sedátko má podle výrobce šířku 42 cm a výšku 61 cm; jeho vhodnost a bezpečné používání nejsou dané samotným rozměrem.</p></article>
        <article class="zp-card"><h3>Brzdy a sedátko</h3><p>Výrobce uvádí přítlačné brzdy s možností aretace, sedátko, podnos a košík.</p></article>
        <article class="zp-card"><h3>Úhrada</h3><p>Pro konkrétní model MEYRA Ideal Rollator 3061982 výrobce uvádí kód ZP 07-5005963. Úhradu a případný doplatek je nutné posoudit podle účinného měsíčního seznamu SÚKL a správné cesty výdeje. Údaj o doplatku na stránce výrobce není automatickým potvrzením nároku konkrétní osoby.</p><p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditko-na-pojistovnu/' ) ); ?>">Jak ověřit úhradu chodítka</a></p></article>
      </div>
    </div>
  </section>


  <section id="cena-rollatoru-meyra" class="zp-section" aria-labelledby="cena-rollatoru-meyra-nadpis">
    <div class="zp-wrap">
      <p class="zp-kicker">Cena, přesná varianta a způsob pořízení</p>
      <h2 id="cena-rollatoru-meyra-nadpis" class="zp-section-title">Kolik stojí rollátor MEYRA Ideal a Rollator 2? Tři katalogové příklady.</h2>
      <p>Než porovnáte částky, ověřte, že se jedná o stejný výrobek. Dvě položky výrobce mají podobný název a stejnou zveřejněnou cenu, ale odlišné rozměry. Třetí položka v lékárně má navíc rozporné technické údaje. Proto zde nejde o žebříček obchodů ani potvrzení, že levnější nabídka je zaměnitelná.</p>
      <p class="zp-disclaimer">Ceny včetně DPH pocházejí z veřejných katalogových výpisů čtených 29. 11. 2026; produktové výpisy byly zachyceny v předchozích měsících. Jsou pouze historickou orientací, nikoli aktuální nabídkou. Potvrďte cenu, dostupnost, dopravu a přesný dodávaný kus. Uvedené částky nejsou výpočtem úhrady pojišťovny.</p>
      <div class="zp-walker-compare-grid">
        <article class="zp-walker-compare-card">
          <h3>MEYRA IDEAL ROLLATOR</h3>
          <p class="zp-walker-compare-model">Výrobce · 3061982</p>
          <p><strong>3 408 Kč</strong> · historická katalogová cena</p>
          <dl><div><dt>Šířka</dt><dd>61,5 cm</dd></div><div><dt>Výška madel</dt><dd>79–97 cm</dd></div><div><dt>Hmotnost</dt><dd>10,2 kg</dd></div></dl>
          <p>Jde o konkrétní katalogový model, který je kandidátem ve stávajícím poradci. Neznamená to automatické doporučení pro člověka. Při zájmu o úhradu před nákupem ověřte přesné provedení, preskripci a výdej.</p>
          <p><a class="zp-btn" href="#poradce-rollator">Ověřit vhodnost v poradci</a></p>
        </article>
        <article class="zp-walker-compare-card">
          <h3>MEYRA ROLLATOR 2</h3>
          <p class="zp-walker-compare-model">Výrobce · 3061982-R</p>
          <p><strong>3 408 Kč</strong> · historická katalogová cena</p>
          <dl><div><dt>Šířka</dt><dd>59 cm</dd></div><div><dt>Výška madel</dt><dd>79–95 cm</dd></div><div><dt>Hmotnost</dt><dd>9,5 kg</dd></div></dl>
          <p>Jiná katalogová položka. Nezaměňujte s 3061982 a nepovažujte shodnou cenu ani stejný zveřejněný kód SÚKL za důkaz zaměnitelnosti. Tato varianta není samostatně ověřeným doporučením poradce.</p>
          <p><a class="zp-text-link" href="#zp-meyra-varianty-nadpis">Porovnat úplné rozměry variant</a></p>
        </article>
        <article class="zp-walker-compare-card">
          <h3>MEYRA Ideal · Lékárna.cz</h3>
          <p class="zp-walker-compare-model">Obchodní kód 473021</p>
          <p><strong>3 899 Kč</strong> · historická katalogová cena</p>
          <dl><div><dt>Šířka dle obchodu</dt><dd>59 cm</dd></div><div><dt>Výška madel dle obchodu</dt><dd>79–99 cm</dd></div><div><dt>Hmotnost dle obchodu</dt><dd>11 kg</dd></div><div><dt>EAN dle obchodu</dt><dd>04032766034827</dd></div></dl>
          <p><strong>Rozpor s přiloženým návodem:</strong> odlišná šířka a výška madel. Skutečná dodávaná varianta vyžaduje potvrzení. Obchod výslovně neumožňuje uplatnit poukaz při tomto online nákupu.</p>
          <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/co-zmerit-pred-vyberem-choditka/#poptavka-choditka' ) ); ?>">Připravit dotaz na přesný model</a></p>
        </article>
      </div>
      <p class="zp-muted-copy">Technické zdroje obou výrobních variant jsou uvedeny <a class="zp-text-link" href="#zp-meyra-varianty-nadpis">v jejich rozměrovém srovnání</a>. Katalog Lékárna.cz byl čten 29. 11. 2026 pod obchodním kódem 473021; jde o starší výpis a nikoli potvrzení skutečného nákupu nebo dodání.</p>
      <div class="zp-panel">
        <h3>Rozdíl 491 Kč: jak srovnat úplné náklady?</h3>
        <p>Mezi historickou cenou výrobce 3 408 Kč a uvedenou cenou lékárny 3 899 Kč je rozdíl 491 Kč. Ten ještě není dosažitelnou úsporou: nejprve potvrďte stejnou dodanou variantu, úplnou cenu včetně dopravy, možnost seřízení a podmínky vrácení. Nárok na úhradu a případný doplatek prověřte samostatně před platbou.</p>
        <p>Při krátkodobé potřebě může dávat smysl půjčení: modelový pronájem za 600 Kč měsíčně znamená za tři měsíce 1 800 Kč bez dopravy a dalších poplatků. Vratná kauce zvyšuje počáteční výdaj, ale při plném vrácení není nákladem. Nejde o potvrzení, že půjčovna nabízí stejný model.</p>
        <div id="pred-objednanim-rollatoru" class="zp-system-empty">
          <h3>Před zaplacením rollátoru si potvrďte tři údaje</h3>
          <ol class="zp-checklist">
            <li><strong>Přesná varianta a návod:</strong> vyžádejte katalogové číslo a potvrzení rozměrů skutečně dodávaného kusu. <a class="zp-text-link" href="#zp-meyra-varianty-nadpis">Porovnat varianty MEYRA</a>.</li>
            <li><strong>Bezpečné ovládání:</strong> ověřte, že člověk zvládá provozní i parkovací brzdu; při nejistotě nejprve odborné posouzení. <a class="zp-text-link" href="#poradce-rollator">Pokračovat v poradci</a>.</li>
            <li><strong>Úplná cena a podmínky vrácení:</strong> předem zjistěte cenu doručení, případného seřízení a zpětné přepravy. <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditko-do-bytu-pro-seniory/#vraceni-choditka' ) ); ?>">Postup při nevhodném nákupu</a> · <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditko-do-bytu-pro-seniory/#vraceni-choditka-obchodnici' ) ); ?>">Vrácení nebo reklamace u prodejce</a>.</li>
          </ol>
          <p>Neobjednávejte na základě ceny, pokud bezpečné používání či dodávaná varianta nejsou potvrzené.</p>
        </div>
        <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/pujceni-choditka/' ) ); ?>">Porovnat půjčení a koupi v kalkulačce</a> · <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditko-na-pojistovnu/' ) ); ?>">Prověřit úhradu před objednáním</a></p>
      </div>
      <p class="zp-disclaimer">Při nejistém ovládání brzd, potřebě fyzické pomoci nebo nepotvrzených rozměrech neobjednávejte na základě ceny. Konkrétní nabídky zůstávají podmíněné bezpečnostními kontrolami stávajícího poradce.</p>
    </div>
  </section>

  <section id="bezpecne-pouziti-rollatoru" class="zp-section" data-zp-editorial-guide="rollator">
    <div class="zp-wrap">
      <p class="zp-kicker">Brzdy, sedátko a cesta ven</p>
      <h2 class="zp-section-title">Před prvním použitím rollátoru ověřte tyto čtyři situace.</h2>
      <p>Brzděný rollátor není totéž co běžné dvoukolové chodítko. U konkrétního modelu musí člověk zvládnout nejen zpomalování za chůze, ale také zajistit parkovací brzdu před odpočinkem. Samotné označení „má brzdy“ nestačí.</p>
      <div class="zp-decision-grid">
        <article class="zp-decision-card">
          <h3>1. Rozdíl mezi zpomalením a parkovací brzdou</h3>
          <p>U modelu MEYRA Ideal Rollator 3061982 výrobce popisuje brzdové páčky před madly: přitažením se brzdí při pohybu a stlačením dolů se brzda zajistí pro stání. Ovládání jiného modelu se může lišit. Pokud člověk oba úkony nezvládá spolehlivě, nejde o ověřeného kandidáta.</p>
        </article>
        <article class="zp-decision-card">
          <h3>2. Usedání na sedátko</h3>
          <p>Před odpočinkem musí být rollátor plně rozložený, stabilní a podle návodu zabrzděný v parkovací poloze. Nepoužívejte sedátko jako invalidní vozík pro převážení druhou osobou. Když je bezpečný přesun nejistý, přizvěte odborníka; nejde to vyřešit pouhou volbou sedátka.</p>
        </article>
        <article class="zp-decision-card">
          <h3>3. Skutečná venkovní trasa</h3>
          <p>Zvažte nerovný povrch, prudký sklon, vysoké obrubníky, mokré dlaždice a překážky. Návod k modelu MEYRA 3061982 omezuje používání na rovný povrch a upozorňuje na nebezpečí prudkých svahů a schodů. To, že má pomůcka čtyři kola, neznamená, že zvládne jakýkoli chodník.</p>
        </article>
        <article class="zp-decision-card">
          <h3>4. Kontrola před použitím</h3>
          <p>Ověřte účinek obou brzd, zajištění konstrukce proti složení, stabilitu madel a stav kol podle návodu výrobce. Pokud některá brzda nefunguje správně, rollátor se nemá používat před odborným seřízením nebo opravou.</p>
        </article>
      </div>
      <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/co-zmerit-pred-vyberem-choditka/#co-zmerit' ) ); ?>">Změřit šířku trasy, výšku madel a prostor pro bezpečné otočení</a></p>
      <p class="zp-disclaimer">Nejde o individuální posouzení bezpečnosti. Doporučení modelu se smí zobrazit teprve po ověření zvládání brzd, použití a dalších parametrů; pokud odpovědi nejsou jisté, konkrétní nákup nemá být výchozím řešením.</p>
      <p class="zp-muted-copy">Zdroje ověřeny 11. 10. 2026: <a href="https://www.meyra.cz/ctyrkolove-choditko-rollator.html" target="_blank" rel="noopener">MEYRA — Ideal Rollator 3061982, parametry</a> a <a href="https://www.meyra.cz/upload/files/produkty/Hole-berle-choditka/Navod-k-pouziti-rollator-3061982.pdf" target="_blank" rel="noopener">návod výrobce k modelu 3061982 (verze 02/2018)</a>; <a href="https://www.mayoclinic.org/healthy-lifestyle/healthy-aging/in-depth/walker/art-20546805" target="_blank" rel="noopener">Mayo Clinic — typy chodítek a ovládání</a>. Před použitím platí aktuální návod k dodané variantě; nejde o odbornou individuální revizi.</p>
    </div>
  </section>

  <section class="zp-section zp-section-soft" data-zp-context-links="rollator-acquisition">
    <div class="zp-wrap">
      <p class="zp-kicker">Jak pomůcku získat</p>
      <h2 class="zp-section-title">Rollátor: půjčit, koupit, nebo ověřit úhradu?</h2>
      <p>Při krátkodobém používání lze nejdřív prověřit půjčení brzděného rollátoru v odpovídající velikosti. Pro dlouhodobé použití má smysl porovnat vlastní nákup a postup u zdravotní pojišťovny. Všechny tři cesty předpokládají, že člověk bezpečně zvládne brzdy, přesuny a skutečnou trasu.</p>
      <nav aria-label="Možnosti získání rollátor" class="zp-hero-actions">
        <a class="zp-text-link" href="<?php echo esc_url( home_url( '/pujceni-choditka/' ) ); ?>">Kdy dává smysl půjčení a co stojí</a>
        <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditko-na-pojistovnu/' ) ); ?>">Jak ověřit možnost úhrady od pojišťovny</a>
      </nav>
      <p class="zp-disclaimer">Informace o půjčení a úhradě nenahrazují ověření bezpečného typu, rozměrů a způsobu používání. Samotný odkaz není doporučením konkrétního výrobku ani potvrzením nároku na úhradu.</p>
    </div>
  </section>

  <section class="zp-section">
    <div class="zp-wrap zp-faq">
      <h2 class="zp-section-title">Časté otázky</h2>
      <p>Objednaný rollátor rozměrově nebo funkčně nevyhovuje? <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditko-do-bytu-pro-seniory/#vraceni-choditka' ) ); ?>">Jak řešit nevhodný nákup, vrácení a reklamaci chodítka</a>. Stejná obecná spotřebitelská pravidla platí i pro běžný nákup rollátoru přes internet; výjimky a podmínky ověřte u skutečného prodávajícího.</p>
      <p>Máte už pomůcku doma, ale nevyhovuje? <a class="zp-text-link" href="<?php echo esc_url( home_url( '/senior-odmita-choditko/#choditko-uz-mame' ) ); ?>">Jak řešit servis, nastavení nebo výměnu chodítka</a>.</p>
      <details><summary>Jak poznat, že je rollátor vhodnější než chodítko bez brzd?</summary><p>Rollátor je určený pro plynulejší pohyb po kolečkách a typicky pro použití venku nebo doma i venku. Podmínkou je bezpečné ovládání ručních brzd.</p></details>
      <details><summary>Musí mít rollátor sedátko?</summary><p>Nemusí, ale sedátko je praktické pro člověka, který při delší chůzi potřebuje odpočívat. Při usedání musí být brzdy podle návodu bezpečně zajištěné.</p></details>
      <details><summary>Hradí rollátor zdravotní pojišťovna?</summary><p>U některých konkrétních modelů může existovat úhrada podle podmínek pojištění a platného seznamu SÚKL. U modelu MEYRA Ideal Rollator výrobce uvádí kód ZP 07-5005963, ale údaj výrobce sám o sobě nedokládá aktuální úhradu ani výsledný doplatek. <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditko-na-pojistovnu/' ) ); ?>">Projděte správný postup před nákupem.</a></p></details>
      <details><summary>Kdy online poradce rollátor nedoporučí?</summary><p>Pokud člověk nezvládá ruční brzdy nebo při chůzi běžně potřebuje fyzickou pomoc druhé osoby.</p></details>
    </div>
  </section>
</main>
<?php get_footer(); ?>
