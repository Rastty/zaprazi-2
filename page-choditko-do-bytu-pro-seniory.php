<?php
/* ZP_RELEASE_0_8_263 */
/*
Template Name: Zápraží — Chodítko do bytu pro seniory
*/
get_header();
?>
<main id="main-content" tabindex="-1">
  <section class="zp-hero">
    <div class="zp-wrap">
      <p class="zp-kicker">Zápraží · Chůze doma</p>
      <h1>Chodítko do bytu pro seniory: čtyřbodové, nebo dvoukolové?</h1>
      <p class="zp-lead">Nejdůležitější rozdíl není značka, ale způsob používání. Čtyřbodové chodítko se při kroku lehce nadzvedává. Dvoukolové se posouvá po předních kolečkách a zadní nohy zůstávají opěrné.</p>
      <a class="zp-btn" data-zp-journey="advisor" href="#poradce-choditko-byt">Ověřit vhodný typ v poradci</a>
      <nav aria-label="Další kroky při výběru chodítka">
        <p class="zp-muted-copy"><strong>Vybírám nové chodítko:</strong> <a class="zp-text-link" href="<?php echo esc_url( home_url( '/co-zmerit-pred-vyberem-choditka/' ) ); ?>">Nejdřív změřit dveře, madla a prostor doma</a> · <a class="zp-text-link" href="#srovnani-wa17-wa21">WA17 vs. WA21: rozměry a ceny</a> · <a class="zp-text-link" href="#rozhodnuti-choditko-byt">Co udělat před nákupem</a> · <a class="zp-text-link" href="#bezpecne-pouziti-choditka">Co ověřit před výběrem</a></p>
        <p class="zp-muted-copy"><strong>Chodítko už mám:</strong> <a class="zp-text-link" href="#vraceni-choditka">Co když chodítko nevyhovuje?</a> · <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditka-pro-seniory/#servis-choditek' ) ); ?>">Kde řešit závadu nebo opravu</a>.</p>
        <p class="zp-muted-copy"><a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditka-pro-seniory/#vyber-typu' ) ); ?>">Zpět na srovnání typů chodítek</a></p>
      </nav>
    </div>
  </section>

  <section id="poradce-choditko-byt" class="zp-wrap zp-advisor-section">
    <div class="zp-panel">
      <p class="zp-kicker">Domácí poradce · Chodítko do bytu</p>
      <h2>Zvládne člověk při každém kroku chodítko lehce nadzvednout?</h2>
      <p>Neptáme se na diagnózu. Rozhodujeme podle potřebné opory, manipulace, průchodů a délky používání.</p>

      <div id="zp-indoor-walker-advisor" class="zp-advisor-form zp-guided-advisor" role="form">
        <nav class="zp-advisor-steps zp-mobility-journey" aria-label="Jak poradce funguje">
          <ol>
            <li data-zp-mobility-journey="1" aria-current="step"><span>1</span><strong>Vaše potřeby</strong></li>
            <li data-zp-mobility-journey="2"><span>2</span><strong>Kontrola modelu</strong></li>
            <li data-zp-mobility-journey="3"><span>3</span><strong>Možnosti pořízení</strong></li>
          </ol>
          <p>Nejdřív odpovědi, potom konkrétní parametry. Nabídka se zpřístupní až po ověření všech potřebných kontrol.</p>
        </nav>
        <fieldset class="zp-fieldset" data-zp-indoor-required="supportNeed">
          <legend>Jak velkou oporu při chůzi potřebuje?</legend>
          <label class="zp-choice"><input type="radio" name="supportNeed" value="steady" required><span><strong>Stabilní oporu při většině kroků</strong></span></label>
          <label class="zp-choice"><input type="radio" name="supportNeed" value="light"><span><strong>Spíš lehkou oporu</strong></span></label>
          <label class="zp-choice"><input type="radio" name="supportNeed" value="person_assist"><span><strong>Často fyzicky pomáhá další osoba</strong></span></label>
          <label class="zp-choice"><input type="radio" name="supportNeed" value="unknown"><span><strong>Nevím</strong></span></label>
        </fieldset>

        <fieldset class="zp-fieldset" data-zp-indoor-required="canLiftWalker" data-zp-indoor-condition="steady" hidden>
          <legend>Zvládne při každém kroku lehce nadzvednout a posunout celé chodítko?</legend>
          <label class="zp-choice"><input type="radio" name="canLiftWalker" value="yes" required><span><strong>Ano</strong><small>Čtyřbodové chodítko může být kandidát.</small></span></label>
          <label class="zp-choice"><input type="radio" name="canLiftWalker" value="no"><span><strong>Ne</strong><small>Dává větší smysl dvoukolové provedení.</small></span></label>
          <label class="zp-choice"><input type="radio" name="canLiftWalker" value="unknown"><span><strong>Nevím</strong></span></label>
        </fieldset>

        <fieldset class="zp-fieldset" data-zp-indoor-condition="steady" hidden>
          <legend>Jsou doma úzké průchody nebo málo místa?</legend>
          <label class="zp-choice"><input type="radio" name="homeSpace" value="tight"><span><strong>Ano</strong></span></label>
          <label class="zp-choice"><input type="radio" name="homeSpace" value="standard"><span><strong>Ne</strong></span></label>
          <label class="zp-choice"><input type="radio" name="homeSpace" value="unknown" checked><span><strong>Nevím</strong></span></label>
        </fieldset>

        <fieldset class="zp-fieldset" data-zp-indoor-condition="steady" hidden>
          <legend>Je důležité časté převážení autem?</legend>
          <label class="zp-choice"><input type="checkbox" name="transportNeed"><span><strong>Ano, skládání a hmotnost jsou důležité.</strong></span></label>
        </fieldset>

        <fieldset class="zp-fieldset" data-zp-indoor-condition="steady" hidden>
          <legend>Jak dlouho bude řešení pravděpodobně potřeba?</legend>
          <label class="zp-choice"><input type="radio" name="duration" value="short_term"><span><strong>Spíš dočasně</strong></span></label>
          <label class="zp-choice"><input type="radio" name="duration" value="long_term"><span><strong>Spíš dlouhodobě</strong></span></label>
          <label class="zp-choice"><input type="radio" name="duration" value="unknown" checked><span><strong>Nevím</strong></span></label>
        </fieldset>

        <div id="zp-indoor-walker-errors" class="zp-advisor-errors" role="alert" aria-live="assertive" hidden></div>
        <div class="zp-advisor-action">
          <p id="zp-indoor-walker-progress" class="zp-advisor-progress" role="status" aria-live="polite" aria-atomic="true" hidden></p>
          <button class="zp-btn zp-submit" type="button" id="zp-indoor-walker-submit">Zjistit vhodný další krok</button>
        </div>
        <p class="zp-privacy-note">Odpovědi zůstávají v prohlížeči a nejsou součástí adresy stránky.</p>
      </div>

      <section id="zp-indoor-walker-result" class="zp-result" aria-live="polite" tabindex="-1" hidden></section>
    </div>
  </section>

  <section id="srovnani-wa17-wa21" class="zp-section zp-section-soft" aria-labelledby="zp-besco-comparison-title">
    <div class="zp-wrap">
      <p class="zp-kicker">Dva konkrétní modely · před nákupem</p>
      <h2 id="zp-besco-comparison-title" class="zp-section-title">WA17 vs. WA21: hlavní rozdíl.</h2>
      <p>Začněte tím, jak člověk bezpečně pohybuje rámem, ne rozdílem v ceně. Oba modely jsou skládací, ale čtyři pevné nohy a dvě přední kolečka vyžadují jiný způsob chůze. Následující údaje pomohou s přípravou rozměrů a rozpočtu; žádná karta sama nepotvrzuje vhodnost konkrétní pomůcky.</p>
      <div class="zp-decision-grid">
        <article class="zp-decision-card">
          <h3>BESCO WA17</h3>
          <p>Čtyři pevné opěrné body. Hmotnost 2,3 kg, šířka 59 cm, výška 80–98 cm, nosnost 110 kg. Při kroku se celé chodítko mírně nadzvedává.</p>
          <p><strong>1 890 Kč</strong> · historický příklad ceny u RehabilitačníPomůcky.cz</p>
          <dl class="zp-catalog-facts"><div><dt>Celková šířka × hloubka</dt><dd>59 × 47 cm</dd></div><div><dt>Vnitřní šířka</dt><dd>43 cm</dd></div><div><dt>Rozměry po složení (V × Š × H)</dt><dd>80 × 59 × 10 cm</dd></div><div><dt>Počet výškových poloh</dt><dd>8</dd></div><div><dt>EAN přesné varianty</dt><dd>6975196416086</dd></div></dl>
          <p><strong>Co ověřit:</strong> bezpečné opakované nadzvednutí rámu, nastavení výšky, skutečný průchod a prostor pro ruce. Menší hmotnost není důvod ke změně vhodného typu opory.</p>
          <p><a class="zp-btn" data-zp-journey="advisor" href="#poradce-choditko-byt">Ověřit, zda dává smysl pevné chodítko</a></p>
        </article>
        <article class="zp-decision-card">
          <h3>BESCO WA21</h3>
          <p>Dvě přední kolečka a dvě zadní opěrné nohy. Hmotnost 2,8 kg, šířka 60 cm, výška 81–99 cm, nosnost 110 kg. Není potřeba zvedat celou konstrukci při každém kroku.</p>
          <p><strong>1 990 Kč</strong> · historický příklad ceny u RehabilitačníPomůcky.cz</p>
          <dl class="zp-catalog-facts"><div><dt>Celková šířka × hloubka</dt><dd>60 × 50 cm</dd></div><div><dt>Vnitřní šířka</dt><dd>43 cm</dd></div><div><dt>Průměr předních koleček</dt><dd>12,5 cm</dd></div><div><dt>Počet výškových poloh</dt><dd>8</dd></div><div><dt>EAN přesné varianty</dt><dd>6975196416116</dd></div></dl>
          <p><strong>Co ověřit:</strong> bezpečné posouvání po předních kolečkách a oporu zadních nohou. Rozměry po složení si nechte potvrdit; neodvozujte je z druhého modelu.</p>
          <p><a class="zp-btn" data-zp-journey="advisor" href="#poradce-choditko-byt">Ověřit, zda dává smysl dvoukolové chodítko</a></p>
        </article>
      </div>
      <p class="zp-muted-copy"><strong>Zdroj cen a doplňkových rozměrů:</strong> katalog RehabilitačníPomůcky.cz, položky WA17 a WA21, výpisy čtené 29. 11. 2026 (WA17 z předchozího dne, WA21 ze staršího týdne). Jde o historické ceny včetně DPH, nikoli nabídku v reálném čase. Sklad, dopravu a cenu potvrďte u prodejce. Uvedený obchod nabízí přímý nákup za úhradu zákazníkem; pokud chcete prověřit nárok na úhradu, začněte před objednávkou u <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditko-na-pojistovnu/' ) ); ?>">průvodce úhradou chodítka</a>.</p>
      <div class="zp-panel">
        <h3>Rozdíl 100 Kč, ale jiný způsob používání</h3>
        <p>WA21 je v uvedeném cenovém příkladu o 100 Kč dražší, o 1 cm širší, o 3 cm hlubší a podle návodů o 0,5 kg těžší. Oba mají vnitřní šířku 43 cm. Tato čísla umožňují porovnat prostor a manipulaci, ne určit bezpečnější variantu bez posouzení člověka. Při nejisté chůzi nebo potřebě fyzické pomoci model neobjednávejte na základě srovnání.</p>
        <p>Jestli má být chodítko potřeba jen několik týdnů, porovnejte úplné náklady na vhodnou zápůjčku s koupí včetně dopravy a vratné kauce. <a class="zp-text-link" href="<?php echo esc_url( home_url( '/pujceni-choditka/' ) ); ?>">Přejít na příklady půjčoven a kalkulačku nákladů</a>. <a class="zp-text-link" href="<?php echo esc_url( home_url( '/pujceni-choditka/#pujcovna-noano' ) ); ?>">Další tři příklady pronájmu u NOANO</a>.</p>
        <div id="pred-objednanim-wa17-wa21" class="zp-system-empty" aria-labelledby="pred-objednanim-wa17-wa21-nadpis">
          <h3 id="pred-objednanim-wa17-wa21-nadpis">Před objednáním: tři věci, které mohou ušetřit další nákup</h3>
          <ol class="zp-checklist">
            <li><strong>Ověřit typ opory:</strong> pokud není bezpečný způsob chůze jasný, pokračujte nejdřív v poradci a odborném posouzení. Rozdíl ceny nerozhoduje o vhodnosti.</li>
            <li><strong>Potvrdit přesný kus:</strong> podle modelu a EAN vyžádejte od prodejce celkovou šířku, rozsah nastavení a dostupnost návodu. <a class="zp-text-link" href="<?php echo esc_url( home_url( '/co-zmerit-pred-vyberem-choditka/#poptavka-choditka' ) ); ?>">Použít připravený dotaz na prodejce</a>.</li>
            <li><strong>Znát úplné náklady:</strong> potvrďte cenu včetně dopravy, možnost seřízení a postup při nevhodných rozměrech. <a class="zp-text-link" href="#vraceni-choditka">Podmínky vrácení, reklamace a modelový výpočet</a>.</li>
          </ol>
          <p>Neznáte-li vhodný typ nebo skutečný průchod, není potřeba objednávat hned. <a class="zp-text-link" href="#poradce-choditko-byt">Pokračovat bezpečnostním poradcem</a> nebo <a class="zp-text-link" href="#zp-pruchod-choditko-byt">ověřit úzké dveře</a>.</p>
        </div>
        <p><strong>Po srovnání:</strong> pokračujte v poradci. Konkrétní možnost pořízení se zpřístupní až po splnění potřebných kontrol. Pokud některý údaj neznáte, nechte jej ověřit; nabídku není nutné odemykat za každou cenu.</p>
      </div>
      <p class="zp-muted-copy" data-zp-besco-weight-sources="WA17,WA21"><strong>Odkud pochází hmotnost chodítek:</strong> U WA17 uvádí návod BESCO 2,3 kg, u WA21 2,8 kg. Obchod má současně v obecném poli „Hmotnost“ hodnoty 2,2 a 2,7 kg, ale v podrobnějším poli „Hmotnost chodítka“ uvádí stejně jako návody 2,3 a 2,8 kg. Pro naše srovnání používáme hodnoty z návodů; pokud je hmotnost rozhodující pro zvedání nebo převoz, ověřte si konkrétní provedení před pořízením. <a class="zp-text-link" href="https://www.rehabilitacnipomucky.cz/user/related_files/besco_skladaci_choditko_ctyrbodove.pdf" target="_blank" rel="noopener noreferrer">Návod BESCO WA17 (PDF)</a> · <a class="zp-text-link" href="https://www.rehabilitacnipomucky.cz/user/related_files/besco_skladaci_choditko_dvoukolove.pdf" target="_blank" rel="noopener noreferrer">Návod BESCO WA21 (PDF)</a>. <small>Podklady porovnány 3. 11. 2026.</small></p>
      <p class="zp-disclaimer"><strong>Pozor na úzké dveře:</strong> šířka chodítka v katalogu není totéž jako prostor potřebný k bezpečnému průchodu. <a class="zp-text-link" href="#zp-pruchod-choditko-byt">Zkontrolovat průchod ještě před objednáním</a>.</p>
    </div>
  </section>

  <section id="zp-pruchod-choditko-byt" class="zp-section" aria-labelledby="zp-pruchod-choditko-byt-nadpis">
    <div class="zp-wrap">
      <div class="zp-panel">
        <p class="zp-kicker">Úzké dveře a malý byt</p>
        <h2 id="zp-pruchod-choditko-byt-nadpis" class="zp-section-title">Projde chodítko dveřmi širokými 60 cm?</h2>
        <p><strong>Ze samotného čísla to bezpečně určit nelze.</strong> WA17 má uvedenou celkovou šířku 59 cm a WA21 60 cm. Pokud má skutečný volný průchod také 60 cm, neznamená to, že je model bezpečně průchozí: člověk potřebuje prostor pro ruce, vedení rámu i manévrování.</p>
        <ol class="zp-checklist">
          <li><strong>Změřte skutečný volný průchod.</strong> Dveře otevřete do polohy, ve které se budou běžně používat, a měřte mezi místy, která průchod opravdu omezují — včetně vyčnívajícího kování. Neřiďte se jen nominální šířkou dveřního křídla.</li>
          <li><strong>Porovnejte přesný model s prostředím.</strong> Ověřte celkovou šířku rozložené pomůcky podle výrobce a zda při jejím vedení zůstává bezpečný prostor pro člověka a ruce. Univerzální „rezervu v centimetrech“ nepředstíráme.</li>
          <li><strong>Zkontrolujte celou trasu, nejen jedny dveře.</strong> Otočení u WC nebo postele, prahy, volné koberečky a kluzká podlaha mohou výběr změnit. Pokud rozměry nebo způsob chůze nejsou jisté, neobjednávejte konkrétní model podle šířky z katalogu; ověřte ho v prostředí s odbornou pomocí.</li>
        </ol>
        <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/co-zmerit-pred-vyberem-choditka/#co-zmerit' ) ); ?>">Otevřít podrobný měřicí seznam pro domácnost</a> · <a class="zp-text-link" href="<?php echo esc_url( home_url( '/prahy-pro-choditko-a-vozik/#mereni-prahu' ) ); ?>">Změřit a bezpečně řešit vysoký práh</a> · <a class="zp-text-link" href="#poradce-choditko-byt">Ověřit další bezpečný krok v poradci</a></p>
        <p class="zp-disclaimer">Naměřená průchozí šířka ani rozměr chodítka samy o sobě nepotvrzují vhodnost pomůcky nebo bezpečnost chůze.</p>
      </div>
    </div>
  </section>

  <section id="bezpecne-pouziti-choditka" class="zp-section" data-zp-editorial-guide="indoor-walker">
    <div class="zp-wrap">
      <p class="zp-kicker">Praktické použití doma</p>
      <h2 class="zp-section-title">Tři situace, které si u chodítka do bytu ověřit ještě před nákupem.</h2>
      <p>Nejde jen o to, zda rám projde dveřmi. Rozhoduje také způsob vstávání, bezpečná chůze mezi místnostmi a stav opěrných částí. Pokud si člověk není jistý postupem nebo potřebuje fyzickou pomoc, nezkoušejte náročný přesun o samotě; požádejte o posouzení fyzioterapeuta.</p>
      <div class="zp-decision-grid">
        <article class="zp-decision-card">
          <h3>1. Vstávání a usedání u křesla</h3>
          <p>Chodítko nemá sloužit jako madlo, za které se člověk vytahuje z křesla. Nejdřív je nutné mít bezpečný způsob vstávání a stabilní sedací plochu. Pokud je třeba fyzická pomoc při přesunu, nepovažujte samotný nákup chodítka za řešení.</p>
        </article>
        <article class="zp-decision-card">
          <h3>2. Roh chodby, práh a cesta na WC</h3>
          <p>Změřte průchozí šířku s otevřenými dveřmi, místo pro otočení a překážky v hlavní trase. Čtyřbodový rám se při posunu nadzvedává; dvoukolový se posouvá předními koly. Ani jeden není určený k improvizovanému překonávání schodů. Volné koberečky a mokré podlahy zvyšují riziko.</p>
          <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/co-zmerit-pred-vyberem-choditka/#co-zmerit' ) ); ?>">Sedm rozměrů a kontrol před výběrem</a></p>
        </article>
        <article class="zp-decision-card">
          <h3>3. Gumové koncovky a upevnění</h3>
          <p>Před používáním ověřte podle návodu, že jsou všechny části řádně zajištěné, gumové koncovky nejsou opotřebené a dvoukolové provedení má pevně upevněná kola. Při poškození nebo viklání se pomůcka nemá používat, dokud závadu nevyřeší kvalifikovaný dodavatel.</p>
        </article>
      </div>
      <p class="zp-disclaimer">Praktický seznam nenahrazuje posouzení bezpečné chůze. Konkrétní pomůcka musí vyhovovat rozměry, správnému použití a návodu výrobce; při nejistotě musí doporučení zůstat otevřené.</p>
      <p class="zp-muted-copy">Zdroje ověřeny 11. 10. 2026: <a href="https://www.southtees.nhs.uk/resources/how-to-use-a-walking-frame-or-wheeled-walking-frame/" target="_blank" rel="noopener">South Tees Hospitals NHS — použití chodítka a bezpečnostní kontroly</a>; <a href="https://www.mayoclinic.org/healthy-lifestyle/healthy-aging/in-depth/walker/art-20546805" target="_blank" rel="noopener">Mayo Clinic — rozdíly mezi typy chodítek</a>. Jde o redakční návod, bez doložené individuální odborné revize.</p>
    </div>
  </section>

  <section id="rozhodnuti-choditko-byt" class="zp-section zp-section-soft" aria-labelledby="rozhodnuti-choditko-byt-nadpis">
    <div class="zp-wrap">
      <p class="zp-kicker">Praktický akční plán pro rodinu</p>
      <h2 id="rozhodnuti-choditko-byt-nadpis" class="zp-section-title">Co udělat před koupí chodítka do bytu?</h2>
      <p>Výběr není jen mezi čtyřmi nohami a dvěma kolečky. Potřebujete vědět, zda je chůze s pomůckou bezpečná, zda člověk zvládá konkrétní způsob manipulace a zda se chodítko vejde do skutečné trasy.</p>
      <div class="zp-decision-grid">
        <article class="zp-decision-card">
          <h3>Člověk potřebuje fyzickou pomoc nebo není chůze bezpečná</h3>
          <p><strong>Další krok:</strong> nekupovat podle internetového srovnání. Bezpečný způsob chůze a případnou pomoc při přesunu nechte posoudit fyzioterapeutem nebo ergoterapeutem. Chodítko není náhrada doprovodu při nebezpečném přesunu.</p>
        </article>
        <article class="zp-decision-card">
          <h3>Manipulace je nejistá: dokáže chodítko při kroku zvednout?</h3>
          <p><strong>Další krok:</strong> neodhadujte schopnost z fotografie pomůcky. Čtyřbodový rám vyžaduje jiné zacházení než dvoukolový. Výběr a zaučení si nechte ověřit odborníkem; bez jistoty o manipulaci konkrétní výrobek neobjednávejte.</p>
        </article>
        <article class="zp-decision-card">
          <h3>Typ chůze je ověřený, ale neznáte rozměry bytu</h3>
          <p><strong>Další krok:</strong> změřte nejužší skutečný průchod při otevřených dveřích, místo pro otočení a překážky na cestě k WC. Porovnejte s celkovou šířkou přesného modelu včetně potřebného prostoru pro ruce a pohyb.</p>
          <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/co-zmerit-pred-vyberem-choditka/#co-zmerit' ) ); ?>">Otevřít kontrolní seznam měření</a></p>
        </article>
        <article class="zp-decision-card">
          <h3>Chůze, typ i trasa jsou ověřené</h3>
          <p><strong>Další krok:</strong> pokračujte v hlavním poradci pro chodítko. Teprve tam ověřte přesný model, nastavení výšky, stav koncovek a způsob pořízení. Krátkodobé používání může být důvodem prověřit půjčení.</p>
          <p><a class="zp-text-link" href="#poradce-choditko-byt">Přejít k bezpečnostnímu poradci</a></p>
        </article>
      </div>
      <h3>Pracovní list: šest údajů, které se hodí připravit</h3>
      <ul class="zp-checklist">
        <li>Je bezpečná chůze a způsob používání pomůcky odborně ověřen? ______.</li>
        <li>Potřebuje člověk při chůzi přímou fyzickou pomoc? ______.</li>
        <li>Umí podle bezpečně ověřeného postupu manipulovat s vybraným typem rámu? ______.</li>
        <li>Nejužší průchod a prostor pro otočení na běžné trase: ______ cm.</li>
        <li>Prahy, koberce, mokrá podlaha a další překážky: ______.</li>
        <li>Očekávaná délka potřeby a možnost půjčení / prověření úhrady: ______.</li>
      </ul>
      <p class="zp-disclaimer">Tento pracovní list nepotvrzuje vhodnost žádné pomůcky. Pokud odpovědi o bezpečné chůzi nebo potřebné asistenci chybí, nevybírejte konkrétní produkt bez odborného posouzení.</p>
    </div>
  </section>

  <section id="vraceni-choditka" class="zp-section" aria-labelledby="vraceni-choditka-nadpis">
    <div class="zp-wrap">
      <p class="zp-kicker">Bezpečný nákup · před objednáním</p>
      <h2 id="vraceni-choditka-nadpis" class="zp-section-title">Co když objednané chodítko do bytu nevyhovuje?</h2>
      <nav class="zp-hero-actions" aria-label="Rychlá navigace k vrácení chodítka">
        <a class="zp-text-link" href="#pred-objednanim-wa17-wa21">Ještě jsem nenakoupil</a>
        <a class="zp-text-link" href="#modelovy-priklad-vraceni">Kolik může stát vrácení</a>
        <a class="zp-text-link" href="#vraceni-choditka-obchodnici">Kam se obrátit po nákupu</a>
      </nav>
      <p><strong>Nejlepší je ověřit vhodný typ a skutečné rozměry ještě před zaplacením.</strong> Pokud si nejste jistí bezpečným ovládáním, neobjednávejte chodítko jen s tím, že ho později vrátíte. Domluvte odborné posouzení a možnost vyzkoušení vhodného typu v prodejně nebo zápůjčku.</p>
      <div class="zp-decision-grid">
        <article class="zp-decision-card">
          <h3>1. Před nákupem: potvrdit podmínky</h3>
          <p>U prodejce si písemně ověřte přesné označení modelu, rozměry rozloženého rámu, možnost odborného nastavení, adresu pro vrácení a odhad nákladů na zpětnou dopravu. Zeptejte se, zda má konkrétní zboží zvláštní podmínky kvůli úpravě na míru nebo hygienicky zapečetěnému obalu.</p>
          <p><a class="zp-text-link" href="#zp-pruchod-choditko-byt">Nejdřív změřit skutečný průchod</a> · <a class="zp-text-link" href="<?php echo esc_url( home_url( '/pujceni-choditka/' ) ); ?>">Porovnat s půjčením</a></p>
        </article>
        <article class="zp-decision-card">
          <h3>2. Po doručení: neodpovídají rozměry nebo typ</h3>
          <p>Zkontrolujte štítek, úplnost, stav a rozměry bez zatěžování člověkem. Neprovádějte riskantní zkoušky chůze ani úpravy konstrukce. Pokud pomůcka nevyhovuje, přestaňte ji používat a kontaktujte prodejce; při vadě nebo dodání jiného modelu zvažte reklamaci, nikoli automaticky výměnu na vlastní náklady.</p>
          <p>Uchovejte doklad o nákupu, příslušenství, návod a vhodný obal pro bezpečnou přepravu. Zaznamenejte případnou závadu nebo nesoulad modelu bez fotografování uživatele.</p>
        </article>
        <article class="zp-decision-card">
          <h3>3. Chcete vrátit bezvadné zboží z e-shopu</h3>
          <p>Při spotřebitelském nákupu od podnikatele přes internet lze zpravidla odstoupit do 14 dnů od převzetí. Oznámení prokazatelně odešlete včas; samotné nepřevzetí balíku nestačí. Zboží poté odešlete nejpozději do 14 dnů od odstoupení.</p>
          <p>Zpětnou dopravu zpravidla hradíte vy, ledaže se prodávající zavázal tyto náklady nést nebo vás předem neinformoval, že je ponesete vy. Při odstoupení se vrací také původní náklady na dodání do výše nejlevnější nabízené standardní dopravy. Používání nad rámec běžného seznámení s výrobkem může snížit vracenou částku. Zákonné výjimky existují mimo jiné u zboží skutečně upraveného na míru nebo u vhodně zapečetěného zboží, které po rozbalení nelze z hygienických či zdravotních důvodů vrátit. Neplatí automaticky pro všechna chodítka.</p>
        </article>
      </div>
      <div class="zp-panel">
        <h3>Krátká kontrola nákladů a způsobu nákupu</h3>
        <div id="modelovy-priklad-vraceni" class="zp-system-empty">
          <h4>Modelový příklad: kolik stojí nevhodně zvolený nákup?</h4>
          <p>Chodítko stojí hypoteticky 2 000 Kč, zvolená doprava 150 Kč, nejlevnější nabízené standardní doručení 100 Kč a zpětná přeprava 180 Kč. Při řádném odstoupení, pokud zboží neztratilo hodnotu a náklady zpětné dopravy nesete vy:</p>
          <dl class="zp-catalog-facts">
            <div><dt>Původní platba</dt><dd>2 150 Kč</dd></div>
            <div><dt>Vrácená částka</dt><dd>2 100 Kč</dd></div>
            <div><dt>Zpětná přeprava</dt><dd>180 Kč</dd></div>
            <div><dt>Celkový nevrácený výdaj</dt><dd><strong>230 Kč</strong></dd></div>
          </dl>
          <p class="zp-muted-copy">Jde pouze o ilustrační výpočet, ne o ceník prodejce nebo dopravce. U reklamace vady se postup a náklady mohou lišit. Skutečné podmínky a případné zákonné výjimky si ověřte před objednáním.</p>
        </div>

        <p>Pokud je nejistá pouze velikost, porovnejte náklady na případnou zpětnou přepravu s dostupným odborným vyzkoušením. Pokud je nejistý bezpečný způsob chůze, není řešením ani výhodná možnost vrácení — nejprve je potřeba odborné posouzení.</p>
        <p>Při nákupu v kamenné prodejně není obecný zákonný nárok na vrácení bezvadného zboží bez důvodu jako u běžného nákupu přes internet. Dobrovolné podmínky výměny mohou být jiné. Při nákupu od soukromé osoby, půjčení nebo výdeji na poukaz postupujte podle příslušných podmínek; běžné spotřebitelské odstoupení nelze automaticky použít.</p>
        <p><a class="zp-btn" data-zp-journey="advisor" href="#poradce-choditko-byt">Prověřit typ a potřebné kontroly</a></p>
      </div>
      <div class="zp-panel" id="vraceni-choditka-obchodnici" aria-labelledby="vraceni-choditka-obchodnici-nadpis">
        <h3 id="vraceni-choditka-obchodnici-nadpis">Kde vyřídit vrácení nebo reklamaci u konkrétního prodejce?</h3>
        <p>Vždy kontaktujte obchod, u kterého jste pomůcku skutečně koupili. Podle dokladu rozlište prodávajícího a výrobce; nemusí jít o stejnou firmu.</p>
        <div class="zp-decision-grid">
          <article class="zp-decision-card">
            <h4>RehabilitačníPomůcky.cz</h4>
            <p>Prodejce modelů BESCO WA17 a WA21 uvádí na samostatné stránce postup pro vrácení, výměnu i reklamaci přes službu Retino. Nabízí rovněž formuláře ke stažení.</p>
            <p><a class="zp-text-link" href="https://www.rehabilitacnipomucky.cz/vraceni-zbozi-a-reklamace/" target="_blank" rel="noopener noreferrer">Postup vrácení a reklamace u RehabilitačníPomůcky.cz (nová karta)</a></p>
          </article>
          <article class="zp-decision-card">
            <h4>Lékárna.cz</h4>
            <p>U nákupu například rollátoru MEYRA zde najdete oddělené možnosti vrácení a reklamace. Online formulář vyžaduje číslo objednávky a e-mail použitý při nákupu.</p>
            <p><a class="zp-text-link" href="https://www.lekarna.cz/reklamace-a-vraceni/" target="_blank" rel="noopener noreferrer">Postup vrácení a reklamace u Lékárna.cz (nová karta)</a></p>
          </article>
        </div>
        <p class="zp-muted-copy">Veřejné informační stránky prodejců zkontrolovány 30. 11. 2026. Nejde o affiliate odkazy, potvrzení dostupnosti konkrétní varianty ani posouzení vašeho nároku. Zápraží nevyřizuje reklamace a nepřebírá údaje o objednávce.</p>
        <h3>Jak si připravit vrácení bez zbytečného zdržení?</h3>
        <ol class="zp-checklist">
          <li>Na dokladu vyhledejte prodávajícího, číslo objednávky a datum převzetí. U běžného odstoupení je prvním dnem lhůty den následující po převzetí; připadne-li konec lhůty na nepracovní den, posouvá se na nejbližší pracovní den.</li>
          <li>Pokud jde o odstoupení, použijte formulář prodejce nebo mu včas zašlete jednoznačné oznámení. Uschovejte důkaz o odeslání.</li>
          <li>Domluvte vhodnou zpětnou přepravu složené a chráněné pomůcky podle návodu. Neposílejte ji na adresu výrobce, pokud to prodávající neurčil.</li>
          <li>Uchovejte podací doklad a sledujte vyřízení. Prodávající může při odstoupení s vrácením peněz počkat na zboží nebo doklad o jeho odeslání.</li>
        </ol>
        <details class="zp-faq">
          <summary>Vzor krátkého oznámení o odstoupení od smlouvy</summary>
          <div class="zp-system-empty">
            <p>Dobrý den, odstupuji od kupní smlouvy uzavřené přes internet. Objednávka č. ______, výrobek ______, převzetí dne ______. Prosím o potvrzení přijetí oznámení a instrukce pro vrácení zboží. Datum ______, jméno a podpis ______.</p>
            <p class="zp-muted-copy">Doplňte identifikaci smlouvy a prodávajícího. Pokud pouze reklamujete vadu, použijte reklamační postup. Tento vzor není formulář Zápraží a nic neodesílá. Nepřikládejte zdravotní dokumentaci, pokud ji pro daný postup nepotřebujete.</p>
          </div>
        </details>
      </div>
      <p class="zp-muted-copy">Obecná pravidla spotřebitelského nákupu v ČR, zdroj ověřen 30. 11. 2026: <a class="zp-text-link" href="https://coi.gov.cz/faq/7-odstoupeni-od-smlouvy-do-14-dnu-u-zbozi/" target="_blank" rel="noopener noreferrer">ČOI – lhůty, výjimky, způsob odstoupení a vrácení zboží (nová karta)</a>. Právní rámec: § 1820 a § 1831–1833 občanského zákoníku. Nejde o potvrzení konkrétního nároku, pravidel určitého obchodu nebo bezpečnosti konkrétního modelu.</p>
    </div>
  </section>

  <section class="zp-section zp-section-soft" data-zp-context-links="indoor-walker-acquisition">
    <div class="zp-wrap">
      <p class="zp-kicker">Jak pomůcku získat</p>
      <h2 class="zp-section-title">Chodítko do bytu: půjčit, koupit, nebo ověřit úhradu?</h2>
      <p>Při dočasné potřebě ověřte, zda půjčovna nabízí správnou konstrukci a potřebné rozměry. Pro dlouhodobé používání porovnejte cenu nákupu s podmínkami a možnostmi úhrady. Nejdřív ale dokončete kontrolu typu a bezpečného používání v poradci; půjčení nevhodného modelu problém nevyřeší.</p>
      <nav aria-label="Možnosti získání chodítko do bytu" class="zp-hero-actions">
        <a class="zp-text-link" href="<?php echo esc_url( home_url( '/pujceni-choditka/' ) ); ?>">Kdy dává smysl půjčení a co stojí</a>
        <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditko-na-pojistovnu/' ) ); ?>">Jak ověřit možnost úhrady od pojišťovny</a>
      </nav>
      <p class="zp-disclaimer">Informace o půjčení a úhradě nenahrazují ověření bezpečného typu, rozměrů a způsobu používání. Samotný odkaz není doporučením konkrétního výrobku ani potvrzením nároku na úhradu.</p>
    </div>
  </section>

  <section class="zp-section">
    <div class="zp-wrap zp-faq">
      <h2 class="zp-section-title">Časté otázky</h2>
      <p>Máte už pomůcku doma, ale nevyhovuje? <a class="zp-text-link" href="<?php echo esc_url( home_url( '/senior-odmita-choditko/#choditko-uz-mame' ) ); ?>">Jak řešit servis, nastavení nebo výměnu chodítka</a>.</p>
      <details><summary>Jaké chodítko je vhodnější do bytu?</summary><p>Záleží hlavně na tom, zda člověk potřebuje stabilní oporu a zvládne chodítko při kroku lehce nadzvednout. Pokud ne, může být praktičtější dvoukolové provedení.</p></details>
      <details><summary>Kolik místa chodítko potřebuje?</summary><p>WA17 má celkovou šířku 59 cm a WA21 60 cm, ale samotná stejná šířka dveří nestačí k potvrzení průchodu. Měřte volnou šířku při otevřených dveřích, prostor pro ruce, otočení i překážky. <a class="zp-text-link" href="#zp-pruchod-choditko-byt">Jak bezpečně zkontrolovat úzký průchod</a>.</p></details>
      <details><summary>Je lehčí chodítko automaticky lepší?</summary><p>Ne. Nižší hmotnost usnadňuje manipulaci, ale typ chodítka musí odpovídat způsobu chůze a potřebné opoře.</p></details>
      <details><summary>Mohu vrátit chodítko zakoupené přes internet, když se nevejde do dveří?</summary><p>U běžného spotřebitelského nákupu od podnikatele zpravidla ano, pokud včas odstoupíte a nejde o zákonnou výjimku. Ověřte náklady na zpětnou přepravu a zboží nadbytečně nepoužívejte. <a class="zp-text-link" href="#vraceni-choditka">Postup vrácení a odkazy na prodejce</a>. Pokud je dodán jiný model nebo je zboží vadné, zvažte reklamaci.</p></details>
      <details><summary>Kdy online poradce konkrétní chodítko nedoporučí?</summary><p>Pokud člověk při chůzi běžně potřebuje fyzickou pomoc druhé osoby nebo není jasné, jak velkou oporu skutečně potřebuje.</p></details>
    </div>
  </section>
</main>
<?php get_footer(); ?>
