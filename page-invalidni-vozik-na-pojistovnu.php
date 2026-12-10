<?php
/* ZP_RELEASE_0_8_268 */
/*
Template Name: Zápraží — Invalidní vozík na pojišťovnu
*/
$zp_wc_rental_today = current_time( 'Y-m-d' );
$zp_wc_rental_prices_fresh = $zp_wc_rental_today >= '2026-11-28' && $zp_wc_rental_today <= '2026-12-28';
get_header();
?>
<main id="main-content" tabindex="-1">
  <section class="zp-hero">
    <div class="zp-wrap">
      <p class="zp-kicker">Zápraží · Invalidní vozík · Jak ho získat</p>
      <h1>Invalidní vozík na pojišťovnu 2026: půjčit, koupit, nebo řešit úhradu?</h1>
      <p class="zp-lead">U invalidního vozíku jsou tři různé cesty: zdravotní pojišťovna, místní půjčovna a přímý nákup. Nejdřív ale musí sedět typ vozíku, šířka sedu, průchody a způsob pohonu.</p>
      <p class="zp-guide-quick-answer"><strong>Rychlá odpověď:</strong> možnost úhrady závisí na konkrétním prostředku, splnění podmínek a postupu předepsání či schválení. Před nákupem si ji potvrďte s oprávněným lékařem a pojišťovnou. U dočasné potřeby má smysl prověřit vhodnou půjčovnu; samotné zapůjčení či koupě ale bezpečnost nezaručuje.</p>
      <div class="zp-hero-actions">
        <a class="zp-btn" href="<?php echo esc_url( home_url( '/invalidni-vozik/#poradce-vozik' ) ); ?>">Nejdřív vybrat vhodný typ vozíku</a>
        <a class="zp-text-link" href="#rychle-rozhodnuti">Pojišťovna vs. půjčení vs. koupě</a>
        <a class="zp-text-link" href="#priprava-zadosti-vozik">Příprava žádosti</a>
        <a class="zp-text-link" href="#pred-prevzetim-vozik">Kontrolní seznam</a>
        <a class="zp-text-link" href="#pujcovny-invalidnich-voziku">Půjčovny a ceny</a>
        <a class="zp-text-link" href="#naklady-vozik">Porovnat náklady</a>
        <a class="zp-text-link" href="<?php echo esc_url( home_url( '/kompenzacni-pomucky-pro-seniory/#pojistovna' ) ); ?>">Všechny pomůcky na pojišťovnu</a>
      </div>
    </div>
  </section>

  <section id="rychle-rozhodnuti" class="zp-wrap">
    <div class="zp-grid zp-resource-summary">
      <article class="zp-card">
        <p class="zp-kicker">Dočasná potřeba</p>
        <h2>Nejdřív prověřit půjčovnu.</h2>
        <p>Mechanický vozík lze zapůjčit na přechodnou dobu. Porovnejte místní sazbu, dopravu, vratnou kauci a přesné provedení dostupného vozíku.</p>
      </article>
      <article class="zp-card">
        <p class="zp-kicker">Dlouhodobá potřeba</p>
        <h2>Prověřit pojišťovnu před nákupem.</h2>
        <p>VZP popisuje mechanické vozíky jako hrazenou kategorii při splnění indikačních podmínek a schvalovacího postupu. U většiny vozíků může jít o zapůjčení prostředku ve vlastnictví pojišťovny.</p>
      </article>
      <article class="zp-card">
        <p class="zp-kicker">Přímý nákup</p>
        <h2>Koupit až po ověření rozměrů a používání.</h2>
        <p>Retail vozík dává smysl až tehdy, když víte, kdo ho pohání, jak široký má být sed, zda projde doma a zda vyhovuje technická nosnost.</p>
      </article>
    </div>
  </section>

  <section class="zp-section">
    <div class="zp-wrap zp-method-grid">
      <div>
        <p class="zp-kicker">Mechanický vozík a pojišťovna</p>
        <h2 class="zp-section-title">Jak VZP popisuje cestu k mechanickému invalidnímu vozíku.</h2>
        <p>VZP uvádí, že mechanický invalidní vozík může být hrazen z veřejného zdravotního pojištění, pokud jsou splněny zákonné indikační podmínky a jednodušší pomůcky pro chůzi nestačí.</p>

        <div class="zp-resource-facts">
          <div><span>Kdo žádá</span><strong>často praktický lékař nebo příslušný specialista</strong></div>
          <div><span>Schvalování</span><strong>žádanka o schválení / povolení</strong></div>
          <div><span>Důležitý parametr</span><strong>šířka sedu a další rozměry</strong></div>
          <div><span>Vlastnictví</span><strong>většina vozíků může zůstat majetkem pojišťovny</strong></div>
          <div><span>Předání pacientovi</span><strong>často zapůjčení / cirkulace</strong></div>
        </div>

        <p class="zp-muted-copy">Zápraží nevyhodnocuje zdravotní indikaci a nepotvrzuje individuální nárok. Smyslem stránky je ukázat správnou cestu a zabránit tomu, aby rodina nejdřív koupila náhodný retail vozík a až potom řešila pojišťovnu.</p>
        <a class="zp-link-btn" href="https://www.vzp.cz/poskytovatele/informace-pro-praxi/poradna/ziskani-invalidniho-voziku-a-mozne-chyby-pri-zpracovani-zadosti-o-nej" target="_blank" rel="noopener">Ověřit postup u VZP</a>
      </div>

      <aside class="zp-resource-callout">
        <h3>Proč je šířka sedu důležitá už v žádosti</h3>
        <p>VZP mezi častými problémy žádostí zmiňuje chybějící tělesné rozměry a přesné parametry vozíku. To je důvod, proč náš poradce nevybírá vozík jen podle ceny nebo obrázku.</p>
        <p><strong>Praktický důsledek:</strong> změřte potřebnou šířku sedu a nejužší průchody doma ještě před objednávkou nebo schvalováním.</p>
      </aside>
    </div>
  </section>

  <section class="zp-section zp-section-soft">
    <div class="zp-wrap">
      <p class="zp-kicker">Elektrický vozík</p>
      <h2 class="zp-section-title">Elektrický vozík má vyšší nároky na výběr i schvalování.</h2>
      <p>VZP u elektrického vozíku zmiňuje další povinné podklady. Mezi nimi je zaměřovací protokol s datem a podpisem pacienta a technika, který zaměření provedl.</p>

      <div class="zp-decision-grid">
        <article class="zp-decision-card">
          <h3>Ovládání</h3>
          <p>Je potřeba prakticky ověřit, zda člověk dokáže joystickem bezpečně rozjet, zatočit, zpomalit a zastavit.</p>
        </article>
        <article class="zp-decision-card">
          <h3>Prostor a trasa</h3>
          <p>Rozhoduje celková šířka, poloměr otáčení, povrchy, prahy, sklony a možnost vozík doma bezpečně parkovat.</p>
        </article>
        <article class="zp-decision-card">
          <h3>Nabíjení a převoz</h3>
          <p>Elektrický vozík může být těžký. Je potřeba řešit pravidelné nabíjení a případný převoz autem dřív než samotný nákup.</p>
        </article>
      </div>

      <p class="zp-disclaimer">Pokud člověk elektrický vozík bezpečně neovládá nebo potřebuje složitější nastavení, Zápraží nedává automatické produktové doporučení a směřuje k odbornému výběru.</p>
      <a class="zp-text-link" href="https://www.vzp.cz/poskytovatele/informace-pro-praxi/poradna/nejcastejsi-nedostatky-zadosti-o-uhradu-zdravotnickych-prostredku-pro-zajisteni-pohybu-pacienta" target="_blank" rel="noopener">VZP: časté chyby žádostí včetně elektrických vozíků</a>
    </div>
  </section>

  <section id="priprava-zadosti-vozik" class="zp-section zp-section-soft" aria-labelledby="zp-wheelchair-application-title">
    <div class="zp-wrap">
      <p class="zp-kicker">Praktická příprava · bez slibu úhrady</p>
      <h2 id="zp-wheelchair-application-title" class="zp-section-title">Co si připravit před žádostí o invalidní vozík na pojišťovnu?</h2>
      <p>Nezačínejte hledáním nejlevnějšího vozíku. Cílem první konzultace je ujasnit si, pro jaké každodenní situace bude vozík sloužit a jaký postup získání připadá v úvahu. Rodina může předem připravit popis domácího prostředí, seznam otázek a údaje o dosavadní pomůcce. Lékař a odborník na zaměření pak řeší zdravotní indikaci a konkrétní sestavu. Rozdělení práce šetří čas a brání tomu, aby se rodina snažila odhadnout odborné parametry podle fotografie v obchodě.</p>
      <div class="zp-decision-grid">
        <article class="zp-decision-card">
          <h3>1. Popište běžný den, ne jen nejužší dveře</h3>
          <p>Rozlišujte cestu z ložnice na toaletu, přesun ke stolu, výjezd před dům a případnou návštěvu ordinace. Je třeba vozík při každé cestě skládat? Kdo jej bude přenášet, tlačit nebo nakládat? Může člověk zůstat sedět během běžné činnosti, nebo musí často přesedat? Nejde o domácí posouzení zdravotní vhodnosti, nýbrž o podklady pro rozhovor. Je užitečné označit nejasné situace, místo aby je rodina zkoušela překonat silou.</p>
        </article>
        <article class="zp-decision-card">
          <h3>2. Připravte rozměry prostředí</h3>
          <p>U dveří si poznamenejte skutečný volný otvor, ne šířku z katalogu dveří. Zaznamenejte také délku místa před dveřmi, směr jejich otevírání, výtah, prahy a nejužší místo trasy. Šířka sedu není celková šířka vozíku; kola, obruče či další příslušenství zabírají prostor navíc. Přesnou šířku sedu, jeho hloubku, nastavení opěr a způsob používání nechte potvrdit odborníkem. <a class="zp-text-link" href="<?php echo esc_url( home_url( '/invalidni-vozik/#poradce-vozik' ) ); ?>">Poradce pro orientaci v technických parametrech</a> není náhradou individuálního zaměření.</p>
        </article>
        <article class="zp-decision-card">
          <h3>3. Přineste informace o dosavadní pomůcce</h3>
          <p>Pokud již vozík používáte, poznamenejte si jeho přesné označení, kdo jej poskytl, jaké má příslušenství a co v běžném provozu přestalo vyhovovat. U zapůjčeného prostředku se před jakoukoli změnou poraďte s poskytovatelem. Neprodávejte ani nevyhazujte pomůcku, dokud není jasné, komu patří a jak se má vrátit. Pokud se řeší výměna, může být potřebná evidence kontroly či vrácení předchozího prostředku.</p>
        </article>
        <article class="zp-decision-card">
          <h3>4. Ujasněte si další odpovědnost</h3>
          <p>Zeptejte se, který oprávněný lékař bude žádost řešit, kdo doplní podklady, jak proběhne zaměření a kdy dostanete informaci o výsledku. VZP ve své poradně upozorňuje na neúplné zdůvodnění, chybějící tělesné rozměry, kontaktní údaje a neúplné formuláře. Tyto podklady patří do komunikace s lékařem, pojišťovnou a oprávněným dodavatelem, nikoli do online komentářů nebo Zápraží.</p>
        </article>
      </div>
      <figure class="zp-decision-card">
        <svg viewBox="0 0 320 208" width="100%" role="img" aria-labelledby="zp-vozik-schema-title zp-vozik-schema-desc" xmlns="http://www.w3.org/2000/svg">
          <title id="zp-vozik-schema-title">Schéma čtyř navazujících kroků</title>
          <desc id="zp-vozik-schema-desc">Potřeba a prostředí, odborné posouzení a zaměření, ověření úhrady nebo půjčovny, předání a servis.</desc>
          <rect x="8" y="6" width="304" height="39" rx="8" fill="#eaf3ef" stroke="#275b48"/>
          <rect x="8" y="58" width="304" height="39" rx="8" fill="#eaf3ef" stroke="#275b48"/>
          <rect x="8" y="110" width="304" height="39" rx="8" fill="#eaf3ef" stroke="#275b48"/>
          <rect x="8" y="162" width="304" height="39" rx="8" fill="#eaf3ef" stroke="#275b48"/>
          <g fill="#17392c" font-size="12" font-weight="600" text-anchor="middle" font-family="system-ui,sans-serif">
            <text x="160" y="30">1 · Potřeba a domácí prostředí</text>
            <text x="160" y="82">2 · Odborné posouzení a zaměření</text>
            <text x="160" y="134">3 · Úhrada / půjčení / nákup</text>
            <text x="160" y="186">4 · Předání, servis, vrácení</text>
          </g>
          <g stroke="#275b48" stroke-width="2" fill="none"><path d="M160 45v10m-4-4 4 4 4-4M160 97v10m-4-4 4 4 4-4M160 149v10m-4-4 4 4 4-4"/></g>
        </svg>
        <figcaption>Čtyři kroky rozhodování: u každého musí být jasné, kdo ho potvrdí. Schéma nevyjadřuje automatický nárok na úhradu.</figcaption>
      </figure>
      <div class="zp-decision-card">
        <h3>Nový postup VZP z prosince 2026: na co se předem zeptat?</h3>
        <p>VZP ve vysvětlení z 7. 12. 2026 upřesňuje, že žádost o úhradu mechanického vozíku se podává elektronicky přes ePoukaz. Rodina ale nezačíná vyplňováním žádosti sama. Předepisující lékař posuzuje zdravotní důvody a odborný dodavatel pomáhá s konkrétním provedením. U řady žádostí je potřeba zaměřovací protokol z praktického vyzkoušení vozíku, podepsaný pojištěncem a technikem dodavatele. Nepřeskočte tedy z úvodní konzultace rovnou do objednávky.</p>
        <p>Do žádosti podle VZP patří také správné rozměry a zdůvodnění zvolené sestavy. Příslušenství nad základní výbavu může vyžadovat samostatný ePoukaz a vlastní medicínské odůvodnění. Pokud již člověk používá starší vozík z úhradového systému, zeptejte se, zda je k výměně potřeba posouzení jeho technického stavu dodavatelem. Zápraží tyto osobní podklady nesbírá ani nepředává; řeší je výhradně oprávněná zdravotnická pracoviště a pojišťovna.</p>
        <p><strong>Pozor na rozdíl mezi půjčovnou a cirkulací:</strong> VZP uvádí, že některé hrazené mechanické vozíky zůstávají ve vlastnictví pojišťovny a mohou být předány v repasovaném, odborně posouzeném provedení. To není běžný komerční pronájem. Před převzetím ověřte, kdo zajišťuje servis, komu pomůcka patří a jak se postupuje při její výměně nebo vrácení. Samotný ePoukaz nezaručuje schválení úhrady; konkrétní podmínky potvrzuje příslušná pojišťovna.</p>
      </div>
      <p class="zp-section-note">Aktuální podklad: <a class="zp-text-link" href="https://www.vzp.cz/o-nas/tiskove-centrum/otazky-tydne/uhrada-invalidniho-voziku" target="_blank" rel="noopener noreferrer">VZP – Úhrada invalidního vozíku (7. 12. 2026)</a> a <a class="zp-text-link" href="https://sukl.gov.cz/media/tiskove-zpravy/poukaz-na-zdravotnicke-prostredky-od-1-ledna-2026-uz-jen-elektronicky/" target="_blank" rel="noopener noreferrer">SÚKL – ePoukaz od ledna 2026</a>. Historický kontext: <a class="zp-text-link" href="https://www.vzp.cz/poskytovatele/informace-pro-praxi/poradna/nejcastejsi-nedostatky-zadosti-o-uhradu-zdravotnickych-prostredku-pro-zajisteni-pohybu-pacienta" target="_blank" rel="noopener noreferrer">VZP – časté nedostatky žádostí (2020)</a>. Konkrétní aktuální požadavky vždy potvrďte u oprávněného lékaře a vlastní pojišťovny.</p>
    </div>
  </section>

  <section id="tri-situace-vozik" class="zp-section" aria-labelledby="zp-wheelchair-situations-title">
    <div class="zp-wrap">
      <p class="zp-kicker">Modelové příběhy · rozhodnutí rodiny</p>
      <h2 id="zp-wheelchair-situations-title" class="zp-section-title">Tři různé situace, tři odlišné otázky před pořízením</h2>
      <p>Příklady jsou ilustrativní, ne popis konkrétních pacientů ani doporučení typu pro jednotlivce. Ukazují, proč stejný rozpočet nebo stejný termín ještě neznamená stejné řešení.</p>
      <div class="zp-decision-grid">
        <article class="zp-decision-card">
          <h3>Návrat domů za několik dní</h3>
          <p>Rodina potřebuje plán ještě před propuštěním. Nejdříve se domluví s ošetřujícím týmem, jak bude člověk bezpečně přesedat a zda vozík vůbec umožní zamýšlený způsob přesunu. Pokud je potřeba dočasné vybavení, zjistí u půjčovny termín dostupnosti, vhodnou sestavu, dovoz a předvedení. Současně si ověří, kdo případně zahájí úhradovou cestu. Nevhodný vozík pořízený ve spěchu může znamenat dva zbytečné nákupy a nový problém u dveří koupelny. Termín propouštění sám o sobě neospravedlňuje improvizaci při přesunu.</p>
        </article>
        <article class="zp-decision-card">
          <h3>Dlouhodobá potřeba a nejistý doplatek</h3>
          <p>Rodina zná prostředí, ale neví, jaká sestava bude odborně doporučena ani zda bude hrazená. Namísto objednávky v e-shopu si nechá vysvětlit, kdo určuje potřebné provedení, které příslušenství je zahrnuto a jak bude konkrétní úhrada potvrzena. Po odborném výběru si vyžádá písemný přehled předpokládaných nákladů od výdejce. Neporovnává cenu jiného modelu s doplatkem za schválenou sestavu, protože nemusí řešit stejnou potřebu. Jestliže zatím žádost není vyřízena, řeší s poskytovatelem bezpečnou přechodnou variantu.</p>
        </article>
        <article class="zp-decision-card">
          <h3>Vozík je hlavně potřeba při návštěvě lékaře</h3>
          <p>Nejdřív se řeší celá trasa od bytu přes chodbu a výtah až do ordinace. Rodina si ujasní, zda člověk potřebuje přepravu na vozíku, nebo zda je po odborném posouzení možný bezpečný přesun na sedadlo. Ne každý dopravce umí zajistit asistenci a ne každý vozík je určen k přepravě obsazený. Cena skládacího vozíku tedy není první rozhodovací údaj. Vhodný způsob plánovaného transportu je potřeba domluvit předem. <a class="zp-text-link" href="<?php echo esc_url( home_url( '/prevoz-seniora-k-lekari/' ) ); ?>">Průvodce převozem k lékaři</a> pomůže oddělit běžnou dopravu od zdravotnické přepravy.</p>
        </article>
      </div>
    </div>
  </section>

  <section id="pred-prevzetim-vozik" class="zp-section zp-section-soft" aria-labelledby="zp-wheelchair-handoff-title">
    <div class="zp-wrap">
      <p class="zp-kicker">Kontrolní seznam · náklady a předání</p>
      <h2 id="zp-wheelchair-handoff-title" class="zp-section-title">Osm otázek, které se vyplatí vyjasnit před převzetím vozíku</h2>
      <p>Stejný seznam použijete při rozhovoru s půjčovnou nebo výdejcem. Není třeba nám posílat odpovědi. Můžete si je zapsat pro vlastní konzultaci a nechat nejasné body otevřené, dokud je poskytovatel nepotvrdí.</p>
      <ol class="zp-guide-steps">
        <li><strong>Co přesně dostanu?</strong> Zjistěte označení výrobce, konkrétní model, velikost a obsah sestavy. Podobný obchodní název nestačí k potvrzení stejného provedení.</li>
        <li><strong>Kdo potvrdí rozměry a nastavení?</strong> Domluvte odborné zaměření sedu i opěr a ověření kompatibility s běžnými činnostmi. Fotografie a nosnost v katalogu nejsou dostatečnou zkouškou.</li>
        <li><strong>Jak se pomůcka dostane domů?</strong> Domluvte termín, dopravu, případné sestavení a předvedení. Zeptejte se, zda je cena dopravy za jednu cestu nebo zahrnuje i odvoz.</li>
        <li><strong>Kdo je vlastníkem a jak dlouho ji mohu používat?</strong> U půjčení nebo cirkulovaného prostředku si nechte vysvětlit podmínky používání, prodloužení a vrácení. U nákupu se ptejte na záruku a servis.</li>
        <li><strong>Jaká částka se platí při předání?</strong> Rozlišujte doplatek, nájem, nevratné poplatky a vratnou kauci. U hrazené sestavy chtějte vysvětlení případného doplatku ještě před převzetím.</li>
        <li><strong>Kdo řeší poruchu nebo nevhodné nastavení?</strong> Mějte kontakt na poskytovatele a postup, pokud pomůcka přestane fungovat či se změní potřeby člověka. Nepouštějte se do neověřených konstrukčních úprav.</li>
        <li><strong>Jaké příslušenství je v ceně?</strong> Ptejte se na konkrétní součásti sestavy, jejich kompatibilitu a případné další náklady. Dokoupená součást nesmí narušit bezpečné používání.</li>
        <li><strong>Co se stane, když se situace změní?</strong> Ověřte možnost výměny, předčasného vrácení či odborné nové konzultace. Předem rozlišujte povinnosti z nájemní smlouvy a podmínky hrazeného prostředku.</li>
      </ol>
      <p>Vedle ceny je důležitá i dostupnost pomoci, když pomůcka nevyhovuje. Při srovnání nabídek proto zahrňte podmínky předání, servisní kontakt a možnost nápravy. Neberte jako jistotu dostupnost nebo sazbu jen proto, že ji vidíte ve veřejném ceníku.</p>
      <p><a class="zp-text-link" href="#pujcovny-invalidnich-voziku">Přejít na příklady půjčoven</a> nebo <a class="zp-text-link" href="#naklady-vozik">porovnat modelové náklady</a>.</p>
    </div>
  </section>

  <section id="pujcovny-invalidnich-voziku" class="zp-section">
    <div class="zp-wrap">
      <p class="zp-kicker">Regionální půjčovny · datované příklady</p>
      <h2 class="zp-section-title">Kolik stojí půjčení mechanického invalidního vozíku?</h2>
      <p>Podklady načteny 28. 11. 2026; veřejné ceníky mohou být starší. Telefonicky ověřte, zda stále platí, dostupnost konkrétního vozíku i kompletní podmínky. Částky skryjeme po 30 dnech bez nového ověření.</p>

      <div class="zp-decision-grid">
        <article class="zp-decision-card">
          <h3>Charita sv. Martina · Malá Morávka</h3>
          <?php if ( $zp_wc_rental_prices_fresh ) : ?><p><strong>300 Kč / měsíc</strong> za mechanický vozík; polohovatelný 400 Kč / měsíc. Ostatní pomůcky: doprava 10 Kč/km.</p><?php else : ?><p>Cenu, typ a dopravu ověřte v ceníku.</p><?php endif; ?>
          <p>Krátkodobé i dlouhodobé půjčení. Rezervace a dotazy: <a href="tel:+420734264332">734 264 332</a>.</p>
          <a class="zp-text-link" href="https://www.svmartin.charita.cz/jak-pomahame/pujcovna-kompenzacnich-a-zdravotnickych-pomucek/" target="_blank" rel="noopener noreferrer">Ceník a kontakt</a>
        </article>
        <article class="zp-decision-card">
          <h3>Charita Odry</h3>
          <p>Krátké i dlouhé zápůjčky, podle veřejné stránky bez zálohy. Neúplný měsíc účtuje poměrně podle dnů; konkrétní tarif potvrďte předem.</p>
          <p>Hranická 162/36, objednávky v pracovní dny: <a href="tel:+420736152805">736 152 805</a>.</p>
          <a class="zp-text-link" href="https://odry.charita.cz/pujcovna-pomucek-2/" target="_blank" rel="noopener noreferrer">Kontakt a rezervace</a>
        </article>
        <article class="zp-decision-card">
          <h3>Charita Jablunkov</h3>
          <?php if ( $zp_wc_rental_prices_fresh ) : ?><p><strong>180 Kč / měsíc</strong> pro ostatní zájemce; 150 Kč pro klienty pečovatelské služby. Vratná kauce 500 Kč; dovoz a odvoz 20 Kč/km (tam i zpět).</p><?php else : ?><p>Sazbu, kauci a dopravu ověřte před rezervací.</p><?php endif; ?>
          <p>Půjčovna rozlišuje sazby podle části měsíce. Domluvte termín na <a href="tel:+420728422437">728 422 437</a>.</p>
          <a class="zp-text-link" href="https://jablunkov.charita.cz/nase-sluzby/pujcovna-kompenzacnich-pomucek/" target="_blank" rel="noopener noreferrer">Ceník a podmínky</a>
        </article>
        <article class="zp-decision-card">
          <h3>Charita Bohumín</h3>
          <?php if ( $zp_wc_rental_prices_fresh ) : ?><p><strong>20 Kč / den</strong> (600 Kč za 30 dnů) a vratná záloha 500 Kč podle ceníku účinného od 1. 10. 2025.</p><?php else : ?><p>Ověřte aktuální denní tarif, kauci a dopravu.</p><?php endif; ?>
          <p>Půjčovna ve Starém Bohumíně, Slezská 295. Kontakt <a href="tel:+420734746591">734 746 591</a>. Zeptejte se na konkrétní dostupný typ a velikost.</p>
          <a class="zp-text-link" href="https://bohumin.charita.cz/jak-pomahame/pujcovna-kompenzacnich-pomucek/dalsi-informace-o-sluzbe/" target="_blank" rel="noopener noreferrer">Ceník a podmínky</a>
        </article>
      </div>

      <p class="zp-disclaimer"><strong>Nejdůležitější:</strong> půjčený vozík musí sedět stejně jako koupený. Před převzetím ověřte šířku sedu, celkovou šířku, nosnost, stupačky, brzdy a způsob přesunu na vozík.</p>
    </div>
  </section>

  <section id="naklady-vozik" class="zp-section zp-section-soft" aria-labelledby="zp-wheelchair-cost-title">
    <div class="zp-wrap">
      <p class="zp-kicker">Modelový rozpočet · srovnatelná vhodnost</p>
      <h2 id="zp-wheelchair-cost-title" class="zp-section-title">Kdy se vyplatí vozík půjčit a kdy koupit?</h2>
      <p>Porovnejte nájem a nákup pouze pro srovnatelně vhodný vozík. Příklad je výpočet, nikoli nabídka půjčovny: 350 Kč měsíčně, celkové nevratné poplatky 500 Kč, vratná kauce 500 Kč, nákup vhodné kompletní sestavy 5 000 Kč.</p>
      <div class="zp-decision-grid">
        <article class="zp-decision-card"><h3>3 měsíce</h3><p><strong>Půjčení 1 550 Kč</strong> oproti nákupu 5 000 Kč.</p></article>
        <article class="zp-decision-card"><h3>6 měsíců</h3><p><strong>Půjčení 2 600 Kč</strong> oproti nákupu 5 000 Kč.</p></article>
        <article class="zp-decision-card"><h3>12 měsíců</h3><p><strong>Půjčení 4 700 Kč</strong> oproti nákupu 5 000 Kč.</p></article>
      </div>
      <p>Ve 13. měsíci by v tomto příkladu nájem s poplatky činil 5 050 Kč. Kauce není zahrnuta do konečných nákladů, pokud bude plně vrácena. Výpočet nepočítá servis, zbytkovou hodnotu ani případnou úhradu pojišťovnou. U elektrického vozíku se navíc ptejte na baterii, nabíječku, servis a dopravu.</p>
      <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/invalidni-vozik/#srovnani-invalidnich-voziku' ) ); ?>">Porovnat tři konkrétní vozíky a jejich technické parametry</a>. Bez ověření sedu, nosnosti, bezpečného přesunu a způsobu ovládání není levnější řešení automaticky vhodné.</p>
    </div>
  </section>

  <section class="zp-section zp-section-dark">
    <div class="zp-wrap">
      <p class="zp-kicker zp-kicker-light">SÚKL</p>
      <h2 class="zp-section-title">Konkrétní úhrada se musí ověřovat podle aktuálního měsíčního seznamu.</h2>
      <p>SÚKL zveřejňuje Seznam zdravotnických prostředků hrazených na základě předepsání na poukaz. Obsahuje konkrétní prostředky, maximální ceny výrobce, výši a podmínky úhrady a platí vždy pro konkrétní kalendářní měsíc.</p>
      <p>Zápraží proto nebude žádný retail vozík označovat jako „hrazený“, dokud není jeho přesná identita ověřena v účinném seznamu SÚKL.</p>
      <a class="zp-link-btn" href="https://sukl.gov.cz/prumysl/zdravotnicke-prostredky/kategorizace-a-uhradova-regulace/seznamy-zdravotnickych-prostredku/" target="_blank" rel="noopener">Otevřít aktuální seznamy SÚKL</a>
    </div>
  </section>

  <section class="zp-section">
    <div class="zp-wrap">
      <p class="zp-kicker">Jak rozhodnout</p>
      <h2 class="zp-section-title">Jednoduchý postup.</h2>
      <div class="zp-resource-steps">
        <article><span>1</span><div><h3>Nejdřív určete typ vozíku.</h3><p>Doprovod, samostatný ruční pohon a elektrický vozík jsou odlišné scénáře. Použijte poradce a ověřte sed, průchody a nosnost.</p></div></article>
        <article><span>2</span><div><h3>U krátkodobé potřeby zavolejte do místní půjčovny.</h3><p>Ptejte se na přesnou šířku sedu, nosnost, brzdy, stupačky, cenu, kauci a dostupnost.</p></div></article>
        <article><span>3</span><div><h3>U dlouhodobé potřeby prověřte pojišťovnu.</h3><p>Mechanický vozík může mít úhradovou cestu; elektrický vozík vyžaduje složitější schvalování a zaměření.</p></div></article>
        <article><span>4</span><div><h3>Přímý nákup porovnávejte až potom.</h3><p>Nákup je samostatná cesta a nesmí se zaměňovat za výdej hrazeného zdravotnického prostředku.</p></div></article>
      </div>

      <div class="zp-hero-actions">
        <a class="zp-btn" href="<?php echo esc_url( home_url( '/invalidni-vozik/#poradce-vozik' ) ); ?>">Spustit poradce pro invalidní vozík</a>
      </div>
    </div>
  </section>

  <section class="zp-section zp-section-soft">
    <div class="zp-wrap zp-faq">
      <p class="zp-kicker">Časté otázky</p>
      <h2 class="zp-section-title">Rychlá orientace.</h2>

      <details>
        <summary>Hradí pojišťovna mechanický invalidní vozík?</summary>
        <p>Může, pokud jsou splněny zákonné indikační podmínky a schvalovací postup. VZP uvádí, že žádost často řeší praktický lékař nebo příslušný specialista. Zápraží individuální nárok nepotvrzuje.</p>
      </details>
      <details>
        <summary>Dostanu hrazený vozík do vlastnictví?</summary>
        <p>Ne nutně. VZP uvádí, že většina invalidních vozíků zůstává majetkem zdravotní pojišťovny a pacientovi je zapůjčena.</p>
      </details>
      <details>
        <summary>Kolik stojí půjčení mechanického invalidního vozíku?</summary>
        <p>Cena půjčení se liší podle lokality, typu vozíku a délky nájmu. Předem ověřte aktuální sazbu, kauci, dopravu a dostupnost.</p>
        <?php if ( $zp_wc_rental_prices_fresh ) : ?><p>V datovaných příkladech je sazba 180 Kč nebo 300 Kč za měsíc a 20 Kč za den. Nejde o celostátní rozpětí. Předem ověřte kauci, dopravu, typ a dostupnost.</p><?php else : ?><p>Ověřte aktuální ceníky, vratnou kauci a dopravu; starší ceny již nezobrazujeme.</p><?php endif; ?>
        <p><a class="zp-text-link" href="#pujcovny-invalidnich-voziku">Přejít na kontakty půjčoven</a>.</p>
      </details>
      <details>
        <summary>Je elektrický vozík na pojišťovnu složitější?</summary>
        <p>Ano. VZP u žádosti o elektrický vozík uvádí další podklady včetně zaměřovacího protokolu s datem a podpisem pacienta a technika.</p>
      </details>
      <details>
        <summary>Mohu si nejdřív koupit vozík a potom chtít proplacení?</summary>
        <p>Na takový postup se nespoléhejte. Retail nákup a hrazená cesta přes předpis, schválení a výdej zdravotnického prostředku jsou odlišné procesy.</p>
      </details>
    </div>
  </section>

  <section class="zp-section">
    <div class="zp-wrap">
      <p class="zp-kicker">Ověřené zdroje</p>
      <h2 class="zp-section-title">Pravidla a ceny kontrolujte před konkrétním rozhodnutím.</h2>
      <div class="zp-resource-sources">
        <article><h3>VZP — získání invalidního vozíku</h3><p>Postup, indikační rámec a časté chyby v žádostech.</p><a href="https://www.vzp.cz/poskytovatele/informace-pro-praxi/poradna/ziskani-invalidniho-voziku-a-mozne-chyby-pri-zpracovani-zadosti-o-nej" target="_blank" rel="noopener">Otevřít zdroj VZP</a></article>
        <article><h3>VZP — časté nedostatky žádostí</h3><p>Včetně požadavků u elektrických vozíků a zaměřovacího protokolu.</p><a href="https://www.vzp.cz/poskytovatele/informace-pro-praxi/poradna/nejcastejsi-nedostatky-zadosti-o-uhradu-zdravotnickych-prostredku-pro-zajisteni-pohybu-pacienta" target="_blank" rel="noopener">Otevřít zdroj VZP</a></article>
        <article><h3>SÚKL — měsíční Seznam ZP</h3><p>Autoritativní seznam konkrétních prostředků, cen, výší a podmínek úhrady.</p><a href="https://sukl.gov.cz/prumysl/zdravotnicke-prostredky/kategorizace-a-uhradova-regulace/seznamy-zdravotnickych-prostredku/" target="_blank" rel="noopener">Otevřít zdroj SÚKL</a></article>
        <article><h3>Regionální půjčovny</h3><p>Čtyři kontakty a zdroje poskytovatelů jsou uvedeny přímo u datovaných příkladů.</p><a href="#pujcovny-invalidnich-voziku">Ceníky a kontakty</a></article>
      </div>
      <p class="zp-disclaimer"><strong>Hranice Zápraží:</strong> tato stránka nevydává lékařské doporučení a nepotvrzuje individuální nárok na úhradu. Pomáhá oddělit správný typ vozíku a správnou cestu pořízení.</p>
    </div>
  </section>
</main>
<?php get_footer(); ?>
