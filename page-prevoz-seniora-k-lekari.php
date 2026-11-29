<?php
/* ZP_RELEASE_0_8_259 */
/*
Template Name: Zápraží — Převoz seniora k lékaři
*/
// The published insurer rate is explicitly limited to trips in 2026.
// Expire the amount automatically; never infer future-year reimbursement.
$zp_prevoz_date = current_time( 'Y-m-d' );
$zp_prevoz_2026_rate_current = $zp_prevoz_date >= '2026-01-01' && $zp_prevoz_date <= '2026-12-31';
get_header();
?>
<main id="main-content" tabindex="-1">
  <section class="zp-hero">
    <div class="zp-wrap">
      <p class="zp-kicker">Zápraží · Doprava k lékaři · Plán pro rodinu</p>
      <h1>Jak zajistit převoz seniora k lékaři? Kdy je sanita hrazená a co když nezvládá auto?</h1>
      <p class="zp-lead">Máte termín vyšetření, ale maminka nebo tatínek neujde cestu na zastávku, nezvládne schody, potřebuje invalidní vozík nebo se nedokáže bezpečně přesunout na sedadlo auta? <strong>Nejdřív rozlište zdravotní transport, běžnou dopravu s pomocí a akutní situaci.</strong> Nemusíte hned kupovat pomůcku ani objednávat drahý převoz naslepo.</p>
      <p class="zp-guide-quick-answer" id="rychla-odpoved-prevoz"><strong>Rychlá odpověď:</strong> Zdravotní pojišťovna může hradit plánovanou sanitní dopravu k lékaři, jen když zdravotní stav neumožňuje běžnou cestu a lékař vystaví <strong>Příkaz ke zdravotnímu transportu</strong>. Samotný věk, chybějící auto nebo špatné spojení nárok nezakládají. Cestu tam a případnou cestu zpět posuzují lékaři samostatně; <a class="zp-text-link" href="#kdo-vystavuje-prikaz">podívejte se, kdo příkaz vystavuje</a>. <a class="zp-text-link" href="https://www.vzp.cz/o-nas/nejcasteji-resite/otazka/mam-narok-na-proplaceni-dopravy-k-lekari" target="_blank" rel="noopener noreferrer">Oficiální podmínky VZP</a>.</p>
      <div class="zp-hero-actions">
        <a class="zp-btn" href="#vyber-dopravy">Najít správný postup podle situace</a>
        <a class="zp-text-link" href="#otazky-pro-lekare">7 otázek před objednáním</a>
        <a class="zp-text-link" href="#senior-taxi-k-lekari">Senior Taxi: cena a úhrada</a>
        <a class="zp-text-link" href="#kontrolni-seznam-prevoz">Kontrolní seznam pro cestu</a>
      </div>
      <p class="zp-muted-copy zp-transport-mobility-route"><strong>Potíž je hlavně dojít bezpečně k autu nebo do ordinace?</strong> Pokud člověk zvládá samostatnou chůzi bez fyzického přidržování, můžete před cestou <a class="zp-text-link" href="<?php echo esc_url( home_url( '/choditka-pro-seniory/#vyber-typu' ) ); ?>">prověřit vhodný typ opory pro chůzi</a>. <strong>Chodítko ale neřeší nemožnost bezpečně nastoupit do auta ani nejistou stabilitu.</strong> Při opakovaných pádech, potřebě fyzické pomoci či nejasné bezpečnosti chůze nejprve řešte s ošetřujícím týmem vhodný transport a odborné posouzení.</p>
      <p class="zp-muted-copy">Česká pravidla · zdravotnická doprava ověřena podle VZP a NZIP 10. 11. 2026 · bez ukládání zdravotních údajů · článek nenahrazuje posouzení lékařem.</p>
    </div>
  </section>

  <nav class="zp-guide-jump" aria-label="Převoz k lékaři: v tomto průvodci">
    <div class="zp-wrap">
      <div class="zp-guide-jump-inner">
        <p class="zp-guide-jump-label">V tomto průvodci</p>
        <ol class="zp-guide-jump-list">
          <li><a href="#urgentni-situace-prevoz">Kdy volat 155</a></li>
          <li><a href="#vyber-dopravy">Výběr dopravy</a></li>
          <li><a href="#senior-taxi-k-lekari">Senior Taxi a úhrada</a></li>
          <li><a href="#senior-taxi-mesta">Ceny a rezervace v devíti lokalitách</a></li>
          <li><a href="#kdo-vystavuje-prikaz">Příkaz tam i zpět</a></li>
          <li><a href="#vozik-a-schody">Vozík a schody</a></li>
          <li><a href="#otazky-pro-lekare">7 otázek pro lékaře</a></li>
          <li><a href="#kontrolni-seznam-prevoz">Seznam před cestou</a></li>
          <li><a href="#faq-prevoz">Časté otázky</a></li>
        </ol>
      </div>
    </div>
  </nav>

  <section id="urgentni-situace-prevoz" class="zp-section">
    <div class="zp-wrap">
      <p class="zp-kicker">Nejdřív bezpečnost</p>
      <h2 class="zp-section-title">Je potřeba pomoc teď, nebo jde o plánované vyšetření?</h2>
      <div class="zp-decision-grid">
        <article class="zp-decision-card">
          <h3>Náhlé vážné potíže: volejte 155</h3>
          <p>Pokud se náhle objeví závažné zhoršení stavu, porucha vědomí, silná dušnost, příznaky mrtvice, těžký úraz nebo jiné podezření na akutní ohrožení zdraví, <strong>neobjednávejte běžnou přepravní službu — volejte 155</strong>. Pokud si závažností nejste jisti, operátor pomůže situaci posoudit.</p>
          <p>Linka 155 není náhrada za plánovaný odvoz na kontrolu.</p>
        </article>
        <article class="zp-decision-card">
          <h3>Kontrola, rehabilitace, vyšetření: řešte předem</h3>
          <p>U domluvené návštěvy lékaře nejprve zjistěte, zda současný zdravotní stav umožňuje běžnou dopravu, bezpečný přesun a sezení. Pokud ne, <strong>kontaktujte ošetřujícího lékaře</strong> a žádejte posouzení zdravotnické dopravní služby.</p>
          <p>Není-li bezpečný způsob cesty jasný, nezkoušejte člověka do auta zvedat silou.</p>
        </article>
      </div>
      <p class="zp-section-note">Český NZIP výslovně odlišuje zdravotnickou záchrannou službu od plánované zdravotnické dopravní služby. <a class="zp-text-link" href="https://www.nzip.cz/clanek/1072-zakladni-informace-k-cerpani-zdravotni-pece" target="_blank" rel="noopener noreferrer">Oficiální vysvětlení NZIP</a>.</p>
    </div>
  </section>

  <section id="vyber-dopravy" class="zp-section zp-section-soft">
    <div class="zp-wrap">
      <p class="zp-kicker">Rozhodnutí podle skutečné překážky</p>
      <h2 class="zp-section-title">Čtyři cesty: zdravotnická doprava, rodinné auto, upravené vozidlo, nebo hrazená alternativa?</h2>
      <div class="zp-decision-grid">
        <article class="zp-decision-card">
          <p class="zp-kicker">01 · Zdravotní důvod</p>
          <h3>Zdravotnická dopravní služba na příkaz lékaře</h3>
          <p><strong>Když:</strong> zdravotní stav neumožňuje běžnou cestu bez zdravotnické dopravy. O případné úhradě rozhoduje lékař podle aktuálního zdravotního stavu, nikoli věk ani vzdálenost zastávky.</p>
          <p><strong>Postup:</strong> lékař vyhodnotí důvody a případně vyplní <strong>Příkaz ke zdravotnímu transportu</strong>. Pak se domlouvá vhodný dopravce, čas a způsob naložení.</p>
          <p><a class="zp-text-link" href="#kdo-vystavuje-prikaz">Kdo příkaz vystaví tam a zpět?</a></p>
        </article>
        <article class="zp-decision-card">
          <p class="zp-kicker">02 · Bezpečný přesun je možný</p>
          <h3>Odvoz rodinou nebo běžná asistovaná doprava</h3>
          <p><strong>Když:</strong> člověk dokáže bezpečně usednout, zvládne polohu během jízdy a je ověřené nastupování i vystupování. Samotná potřeba doprovodu neznamená automatický nárok na zdravotnický transport.</p>
          <p><strong>Postup:</strong> naplánujte cestu od bytu až ke dveřím ordinace, parkování, čas na přesun a případnou pomoc druhého člověka.</p>
          <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/nastupovani-seniora-do-auta/#bezpecnost-nastupovani-auto' ) ); ?>">Bezpečnost nastupování do auta</a></p>
        </article>
        <article class="zp-decision-card">
          <p class="zp-kicker">03 · Vozík / nemožnost přesednutí</p>
          <h3>Bezbariérové vozidlo nebo odborně zajištěný transport</h3>
          <p><strong>Když:</strong> člověk zůstává na vozíku, běžný sed v autě není možný nebo rodina nezvládne bezpečný přesun. Přeprava na vozíku vyžaduje k tomu určené vozidlo, správné upevnění a odpovídající pomoc.</p>
          <p><strong>Postup:</strong> dopředu řekněte dispečerovi, zda člověk umí přesednout, zda potřebuje schody překonat s pomocí a zda se má přepravovat i vozík. <strong>Běžná sanitka nemusí vozík převážet.</strong></p>
          <p><a class="zp-text-link" href="#vozik-a-schody">Na co se ptát při objednání</a></p>
        </article>
        <article class="zp-decision-card">
          <p class="zp-kicker">04 · Zdravotní transport je indikován, ale pojedete autem</p>
          <h3>Schválená cesta soukromým vozidlem</h3>
          <p><strong>Když:</strong> lékař potvrdil zdravotní důvody pro transport a předem schválil alternativu soukromým vozidlem řízeným jinou osobou. Pak může být za splnění pravidel možná náhrada cestovních nákladů.</p>
          <p><strong>Postup:</strong> podmínky, doklady a aktuální sazbu ověřte <strong>před cestou</strong> u lékaře a vlastní pojišťovny. Samotný odvoz autem bez předchozí indikace nárok nezakládá.</p>
          <?php if ( $zp_prevoz_2026_rate_current ) : ?>
            <p class="zp-section-note"><strong>Ověřená sazba pro rok 2026: 7,98 Kč/km.</strong> VZP ji uvádí pro cesty uskutečněné od 1. 1. do 31. 12. 2026, nikoli jako univerzální příspěvek za každou jízdu. Předem musí být zdravotní indikace a souhlas lékaře se soukromým vozidlem řízeným jinou osobou. Podle podmínek pojišťovny se počítá jen uznatelná cesta s pacientem a vzdálenost k odpovídajícímu poskytovateli, ne libovolné kilometry rodiny. <a class="zp-text-link" href="https://www.vzp.cz/o-nas/tiskove-centrum/otazky-tydne/prispevek-na-dopravu-taxi-sluzbou" target="_blank" rel="noopener noreferrer">Oficiální sazba a podmínky VZP (ověřeno 10. 11. 2026)</a>.</p>
          <?php else : ?>
            <p class="zp-section-note"><strong>Historická sazba 2026 již není aktuální.</strong> Zde ji proto neuvádíme. Pro rok a datum své cesty si vždy ověřte sazbu, dokumenty a podmínky předem u <a class="zp-text-link" href="https://www.vzp.cz/o-nas/nejcasteji-resite/otazka/mam-narok-na-proplaceni-dopravy-k-lekari" target="_blank" rel="noopener noreferrer">zdravotní pojišťovny</a>.</p>
          <?php endif; ?>
          <p><a class="zp-text-link" href="https://www.vzp.cz/o-nas/nejcasteji-resite/otazka/mam-narok-na-proplaceni-dopravy-k-lekari" target="_blank" rel="noopener noreferrer">Podmínky a aktuální sazba u VZP</a></p>
        </article>
      </div>
      <p class="zp-section-note"><strong>Co když lékař zdravotní transport neindikuje?</strong> Můžete se po domluvě s dopravcem informovat o placené zdravotnické přepravě nebo místní dopravní a asistenční službě. Před objednáním ověřte, zda opravdu zvládá konkrétní přesun, schody, vozík a případnou asistenci. Neprezentujeme placenou službu jako automaticky hrazenou.</p>
    </div>
  </section>

  <section id="senior-taxi-k-lekari" class="zp-section" aria-labelledby="zp-senior-taxi-heading">
    <div class="zp-wrap">
      <p class="zp-kicker">Když rodina nemůže odvézt · ceny a podmínky</p>
      <h2 id="zp-senior-taxi-heading" class="zp-section-title">Senior taxi, běžné taxi nebo sanita: kdy kterou dopravu objednat?</h2>
      <p>Nejdřív si ujasněte, zda člověk zvládne bezpečně cestovat na sedadle běžného auta. Pokud ano, může pomoci obecní Senior Taxi nebo běžná taxislužba. Jestliže je nutná zdravotnická pomoc při cestě či přesunu, řešte s lékařem zdravotnický transport. Samotné označení služby „pro seniory“ bezpečnou manipulaci nezaručuje.</p>
      <div class="zp-decision-grid">
        <article class="zp-decision-card">
          <h3>Obecní Senior Taxi</h3>
          <p>Obec může přispívat na místní jízdy oprávněných obyvatel. Zjistěte, zda je nutná registrace, jaká je územní působnost, kolik jízd je povoleno a zda služba přijímá skládací vozík nebo chodítko. Nejde automaticky o úhradu ze zdravotního pojištění.</p>
        </article>
        <article class="zp-decision-card">
          <h3>Běžné taxi</h3>
          <p>Vhodnou možností může být pouze tehdy, když člověk bezpečně zvládá cestu běžným autem. Předem ověřte typ vozu, prostor pro pomůcky, možnosti doprovodu a celkovou cenu. Nepředpokládejte, že řidič poskytuje odbornou asistenci.</p>
        </article>
        <article class="zp-decision-card">
          <h3>Plánovaná zdravotnická doprava</h3>
          <p>Při zdravotně odůvodněné potřebě je nutné posouzení lékařem. U placené zdravotnické přepravy bez hrazené indikace si nejprve potvrďte dostupnost, rozsah pomoci a cenu. Při akutním ohrožení volejte 155, nikoli taxi.</p>
        </article>
      </div>
      <h3>Proplatí pojišťovna taxi k lékaři?</h3>
      <p>VZP vysvětluje, že taxislužba může splnit podmínku přepravy vozidlem řízeným jinou osobou než pacientem. Neznamená to však proplacení účtenky za libovolné taxi. Musí existovat zdravotní důvod pro hrazený transport, lékař musí zvolenou dopravu schválit před jízdou a vystavit příslušné vyúčtování. Pojišťovna vychází z uznatelné vzdálenosti s pacientem a platné sazby, nikoli automaticky z ceny taxíku. Před objednáním ověřte postup u vlastní pojišťovny.</p>
      <ol class="zp-guide-steps">
        <li>Nechte lékaře předem posoudit zdravotní důvod a bezpečnost přepravy.</li>
        <li>Pokud schválí tento způsob dopravy, vyžádejte si tiskopis vyúčtování cestovních náhrad (VZP 39/2020).</li>
        <li>Na vyšetření si nechte potvrdit návštěvu; ověřte zvlášť, zda je odůvodněná i cesta zpět.</li>
        <li>Podle pokynů vlastní pojišťovny předložte vyplněný doklad. Samotná účtenka za taxi nestačí k doložení zdravotní indikace.</li>
      </ol>
      <p class="zp-muted-copy">Podklady ověřeny 28. 11. 2026: <a class="zp-text-link" href="https://www.vzp.cz/o-nas/tiskove-centrum/otazky-tydne/prispevek-na-dopravu-taxi-sluzbou" target="_blank" rel="noopener noreferrer">VZP – doprava taxi</a> a <a class="zp-text-link" href="https://www.vzp.cz/poskytovatele/informace-pro-praxi/poradna/vyuctovani-nahrady-cestovnich-nakladu-soukromym-vozidlem" target="_blank" rel="noopener noreferrer">VZP – vyúčtování cestovních nákladů</a>. Podmínky se vztahují na zdravotně indikovanou dopravu, nikoli automaticky na všechny seniory či všechny jízdy.</p>
      <h3>Kolik stojí Senior Taxi? Podmínky se liší podle obce.</h3>
      <p>Neexistuje jednotná cena Senior Taxi ani celostátní věková hranice. Následujících devět příkladů vychází z veřejných informací samospráv a městského dopravního podniku, prověřených 28.–29. 11. 2026. Uvedené částky jsou zveřejněné tarify, nikoli nabídka Zápraží ani potvrzení dostupnosti vozu.</p>
      <nav id="senior-taxi-mesta" class="zp-guide-jump-inner" aria-label="Najít místní tarif Senior Taxi">
        <p class="zp-guide-jump-label">Vyberte své město</p>
        <ul class="zp-guide-jump-list">
          <li><a href="#senior-taxi-zlin">Zlín</a></li>
          <li><a href="#senior-taxi-praha-6">Praha 6</a></li>
          <li><a href="#senior-taxi-brno-sever">Brno-sever</a></li>
          <li><a href="#senior-taxi-plzen">Plzeň</a></li>
          <li><a href="#senior-taxi-ostrava-jih">Ostrava-Jih</a></li>
          <li><a href="#senior-taxi-ceske-budejovice">České Budějovice</a></li>
          <li><a href="#senior-taxi-pardubice">Pardubice</a></li>
          <li><a href="#senior-taxi-kromeriz">Kroměříž</a></li>
          <li><a href="#senior-taxi-opava">Opava</a></li>
        </ul>
      </nav>
      <div id="ceny-senior-taxi" class="zp-decision-grid">
        <article id="senior-taxi-zlin" class="zp-decision-card">
          <h4>Zlín — 40 Kč za jeden směr</h4>
          <p><strong>Tam a zpět: 80 Kč</strong> při dvou jízdách za tento tarif. Základní limit je čtyři jednosměrné jízdy měsíčně; od 1. 6. 2026 město nabízí možnost získat bonusové jízdy při objednání nejméně dvou cest přes aplikaci GoStar.</p>
          <p>Pro osoby s trvalým bydlištěm ve Zlíně ve věku 75+ nebo držitele ZTP či ZTP/P. Je nutný průkaz Senior Taxi. Telefonická objednávka nejméně 24 hodin předem na <a href="tel:+420770130333">770 130 333</a>; jeden doprovod zdarma. Služba jezdí i o víkendech, v omezených hodinách. Řidič může pomoci se složením vozíku, nezajišťuje však přenášení člověka do auta.</p>
          <p><a class="zp-text-link" href="https://www.zlin.eu/seniortaxi" target="_blank" rel="noopener noreferrer">Zlín: registrace, objednání a pravidla</a></p>
        </article>
        <article id="senior-taxi-praha-6" class="zp-decision-card">
          <h4>Praha 6 — 50 Kč za jeden směr</h4>
          <p><strong>Tam a zpět: 100 Kč.</strong> Roční limit je 50 jízd, při registraci během roku může být poměrný. Služba je pro oprávněné obyvatele Prahy 6 starší 75 let nebo s průkazem ZTP či ZTP/P; platí územní výjimky.</p>
          <p>Po registraci lze objednat jízdu na vymezená místa v pracovní dny. Doprovod je zdarma, vozidlo může přepravit chodítko nebo skládací vozík. Městská část doporučuje objednávat až 14 dní předem. Informace k registraci: <a href="tel:+420220189645">220 189 645</a>; kontakt na dispečink dostanete s průkazem.</p>
          <p><a class="zp-text-link" href="https://www.praha6.cz/potrebuji-vyresit/senior-taxi_67106.html" target="_blank" rel="noopener noreferrer">Praha 6: průkaz, cílová místa a dispečink</a></p>
        </article>
        <article id="senior-taxi-brno-sever" class="zp-decision-card">
          <h4>Brno-sever — 50 Kč za jeden směr</h4>
          <p><strong>Tam a zpět: 100 Kč.</strong> Podle podmínek účinných od 1. 9. 2026 je limit 24 jednosměrných jízd za kalendářní rok. Platí pro obyvatele Brna-severu od 70 let, případně od 65 let s průkazem ZTP nebo ZTP/P.</p>
          <p>Jízdy směřují z trvalého bydliště do ordinací či zdravotnických středisek na území Brna a zpět. Je nutná registrace; dispečink <a href="tel:+420732622833">732 622 833</a> přijímá objednávky v pracovní dny. Návrat domlouvejte po vyšetření. Starší podmínky na stejné stránce nepovažujte za aktuální limit.</p>
          <p><a class="zp-text-link" href="https://www.sever.brno.cz/w/senior-taxi-brno-sever" target="_blank" rel="noopener noreferrer">Brno-sever: cena a podmínky od září 2026</a></p>
        </article>
        <article id="senior-taxi-plzen" class="zp-decision-card">
          <h4>Plzeň — Senior Expres od 50 Kč</h4>
          <p><strong>Tam a zpět: 100 Kč při dvou jízdách s možností spolujízdy, 200 Kč při dvou samostatných jízdách.</strong> Město uvádí 50 Kč za základní jízdu a 100 Kč za jízdu bez spolujízdy po Plzni.</p>
          <p>Pro obyvatele Plzně starší 70 let nebo držitele ZTP či ZTP/P. Vyžaduje se registrace u provozovatele; pomoc s registrací poskytuje provozovatel na <a href="tel:+420731815972">731 815 972</a> ve všední dny 7–15 hodin. Pokud potřebujete pevný čas nebo zvláštní asistenci, potvrďte ji předem.</p>
          <p><a class="zp-text-link" href="https://plzen.eu/socialni-sluzby/senior-expres/" target="_blank" rel="noopener noreferrer">Plzeň: ceník a registrace Senior Expres</a></p>
        </article>
        <article id="senior-taxi-ostrava-jih" class="zp-decision-card">
          <h4>Ostrava-Jih — 25 Kč za jeden směr</h4>
          <p><strong>Tam a zpět: 50 Kč</strong> včetně nejvýše jednoho doprovázejícího. Měsíční limit jsou čtyři jednosměrné jízdy. Určeno obyvatelům obvodu od 77 let; cestovat lze na území celé Ostravy.</p>
          <p>Nejprve si vyřiďte průkaz na úřadě Ostrava-Jih. Objednání v pracovní dny na <a href="tel:+420770130770">770 130 770</a>. Dopravce podle radnice nabízí pomoc při nástupu a výstupu; její rozsah a možnost přepravy konkrétního vozíku potvrďte předem.</p>
          <p><a class="zp-text-link" href="https://ovajih.ostrava.cz/cs/obcan/senior-expres-jih" target="_blank" rel="noopener noreferrer">Ostrava-Jih: průkaz a podmínky Senior Expres</a></p>
        </article>
        <article id="senior-taxi-ceske-budejovice" class="zp-decision-card">
          <h4>České Budějovice — 60 Kč za jeden směr</h4>
          <p><strong>Tam a zpět: 120 Kč za seniora, 180 Kč s běžným doprovodem.</strong> Doprovod platí 30 Kč za směr, u cestujícího s průkazem ZTP/P je zdarma.</p>
          <p>Pro obyvatele města s trvalým pobytem starší 65 let nebo držitele ZTP či ZTP/P. Jízdu rezervujte na <a href="tel:+420731604499">731 604 499</a> nejméně 24 hodin předem, maximálně 30 dní dopředu. Návrat se objednává zvlášť. Vozík je nutné nahlásit předem a musí být skládací pro uložení do zavazadlového prostoru.</p>
          <p><a class="zp-text-link" href="https://www.dpmcb.cz/dalsi-sluzby/senior-taxi.html" target="_blank" rel="noopener noreferrer">Dopravní podnik: tarif, objednávka a přepravní podmínky</a></p>
        </article>
        <article id="senior-taxi-pardubice" class="zp-decision-card">
          <h4>Pardubice — 30 Kč za jeden směr</h4>
          <p><strong>Tam a zpět: 60 Kč</strong> při dvou jízdách v režimu SENIOR. Pro obyvatele města nad 70 let a držitele průkazů ZTP nebo ZTP/P bez ohledu na věk platí čtyři jízdy měsíčně. Od 16. 6. 2026 platí tarif 30 Kč, nikoli dřívějších 25 Kč.</p>
          <p>Nejprve vyřiďte průkaz na magistrátu, potom rezervujte na <a href="tel:+420603200500">603 200 500</a>. V nabídce je i speciálně upravené vozidlo pro elektrický vozík; jeho dostupnost a kompatibilitu potvrďte s dispečinkem. Režim HANDICAP má jiné podmínky, není automatickým rozšířením limitu seniora. Při vyčerpání městského rozpočtu se mohou rezervace pozastavit.</p>
          <p><a class="zp-text-link" href="https://pardubice.eu/seniortaxi" target="_blank" rel="noopener noreferrer">Pardubice: režimy, průkaz, cílová místa a objednání</a> · kontrola 29. 11. 2026.</p>
        </article>
        <article id="senior-taxi-kromeriz" class="zp-decision-card">
          <h4>Kroměříž — 30 Kč za jeden směr</h4>
          <p><strong>Tam a zpět: 60 Kč.</strong> Od září 2026 platí osm zvýhodněných jednosměrných jízd za měsíc pro oprávněné obyvatele města a místních částí. Podmínkou je průkaz; mezi oprávněné patří lidé od 65 let nebo osoby s doloženým zdravotním postižením podle pravidel města.</p>
          <p>V pracovní dny od 6:30 do 15 hodin. Objednejte na <a href="tel:+420601086101">601 086 101</a>; jednoho bezplatného doprovázejícího nahlaste při rezervaci. Skládací mechanický vozík lze převézt, ale řidič nepřenáší člověka na sedadlo. Nezrušená rezervace méně než hodinu před odjezdem může čerpat limit. Po jeho vyčerpání platíte běžný tarif dopravce.</p>
          <p><a class="zp-text-link" href="https://www.mesto-kromeriz.cz/urad/lide-a-organizace-mesta/mestsky-urad/odbor-socialnich-veci-a-zdravotnictvi/senior-taxi-kromeriz" target="_blank" rel="noopener noreferrer">Kroměříž: provozní řád od 1. 9. 2026</a> · <a class="zp-text-link" href="https://www.mesto-kromeriz.cz/aktuality/detail/prukaz-senior-taxi-na-rok-2027-lze-vyridit-jiz-nyni" target="_blank" rel="noopener noreferrer">Průkaz na rok 2027</a> · kontrola 29. 11. 2026.</p>
        </article>
        <article id="senior-taxi-opava" class="zp-decision-card">
          <h4>Opava — 30 Kč ve městě, 50 Kč v přilehlých oblastech</h4>
          <p><strong>Tam a zpět: 60 Kč po městě nebo 100 Kč při dvou jízdách za vyšší tarif</strong> za samotného seniora. Rozšíření od 1. 3. 2026 umožňuje službu využívat i občanům od 65 let. Město uvádí nejvýše čtyři jízdy měsíčně.</p>
          <p>Nejprve ověřte registraci a územní podmínky, poté objednejte s předstihem na <a href="tel:+420602533915">602 533 915</a>. Při rezervaci potvrďte konkrétní trasu, cenu doprovodu a způsob přepravy vozíku. Město popisuje vozidla s prostorem pro invalidní vozíky; to samo neznamená přepravu osoby sedící ve vozíku ani odborný transfer.</p>
          <p><a class="zp-text-link" href="https://www.opava-city.cz/cz/nabidka-temat/doprava/aktuality/senior-taxi-opave-je-nove-plne-ekologicke.html" target="_blank" rel="noopener noreferrer">Opava: tarify a dispečink</a> · <a class="zp-text-link" href="https://www.opava-city.cz/cz/nabidka-temat/media/co-se-deje/senior-taxi-take-pro-petasedesatniky.html" target="_blank" rel="noopener noreferrer">Věk od 65 let</a> · kontrola 29. 11. 2026.</p>
        </article>
      </div>
      <p class="zp-section-note">Příklady nejsou celostátní ceník. Dvě samostatné jízdy obvykle znamenají čerpání dvou jízd z limitu. Uvedené součty jsou jednoduché výpočty z publikovaných jednosměrných tarifů, bez dalších případných služeb; skutečnou cenu a podmínky ověřte před rezervací. Při změně tarifu má přednost aktuální informace samosprávy.</p>
      <h3>Co když senior potřebuje dopravu každý týden?</h3>
      <p>Počítejte nejdřív s počtem návštěv, nikoli jen s cenou jedné jízdy. Například při čtyřech návštěvách za měsíc potřebujete osm jednosměrných jízd. Základní zlínský limit čtyř jízd pokryje dvě návštěvy tam i zpět. Zbylé cesty plánujte zvlášť. Pro srovnání: v Pardubicích a Opavě čtyři jízdy pokryjí také dvě návštěvy tam i zpět. Kroměřížský limit osmi jízd může pokrýt všechny čtyři návštěvy za 240 Kč, pokud každá cesta splní podmínky služby a zbývá kapacita. Nepředpokládejte, že se nevyužité jízdy převádějí nebo že dostanete výjimku. Pokud dopravní služba není ve vaší obci dostupná, ptejte se sociálního odboru na místní možnosti nebo na <a class="zp-text-link" href="<?php echo esc_url( home_url( '/jak-vybrat-pecovatelskou-sluzbu/' ) ); ?>">pečovatelskou službu a rozsah doprovodu</a>. Ne každá sociální služba zajišťuje odvoz.</p>
      <div class="zp-decision-card">
        <h3>Jak najít službu a porovnat skutečnou cenu tam i zpět</h3>
        <p>Začněte na webu své obce nebo u jejího sociálního odboru. Při telefonátu si nechte potvrdit cenu odvozu, návratu, případného čekání či nového přistavení, doprovodu a přepravy pomůcky. Zeptejte se i na storno a co se stane, pokud vyšetření skončí později.</p>
        <p><strong>Příklad poptávky:</strong> Potřebujeme plánovaný odvoz k lékaři a zpět. Je možné převézt složené chodítko, jaký typ pomoci poskytujete při nástupu a kolik stojí obě jízdy, pokud se čas návratu změní? Odbornou pomoc při přesunu a vhodnost vozidla je třeba potvrdit samostatně.</p>
        <p>Pokud člověk nedokáže bezpečně přesednout nebo potřebuje odbornou manipulaci, nepovažujte levnější nabídku za vhodnou náhradu zdravotnického transportu. Ujasněte si nejprve <a class="zp-text-link" href="#vozik-a-schody">potřeby při přesunu, schody a přepravu vozíku</a>.</p>
      </div>
    </div>
  </section>

  <section id="kdo-vystavuje-prikaz" class="zp-section">
    <div class="zp-wrap">
      <p class="zp-kicker">Častý zdroj nedorozumění</p>
      <h2 class="zp-section-title">Kdo vystaví příkaz na cestu tam a kdo zpět?</h2>
      <div class="zp-decision-grid">
        <article class="zp-decision-card">
          <h3>Cesta na vyšetření</h3>
          <p>Příkaz obvykle vystavuje <strong>odesílající ošetřující lékař</strong>, který požaduje zdravotní péči. U plánované kontroly jej zpravidla vystaví lékař pracoviště, které kontrolu určilo. Při kontrole po delší době může být potřeba nové posouzení aktuálního stavu praktikem.</p>
        </article>
        <article class="zp-decision-card">
          <h3>Cesta z vyšetření domů</h3>
          <p>Příkaz na cestu zpět vystavuje <strong>lékař, který péči poskytl</strong>, pokud je transport nadále zdravotně odůvodněný. Není jisté, že se automaticky schválí obě cesty. Ptejte se na návrat už při domlouvání termínu.</p>
        </article>
        <article class="zp-decision-card">
          <h3>Doprovod blízkého člověka</h3>
          <p>Rodinný doprovod hrazený pojišťovnou vyžaduje <strong>konkrétní zdravotní zdůvodnění</strong> lékařem. Pokud pacient potřebuje hlavně pomoc při samotném transportu, organizaci dopomoci řeší posádka a podle potřeby její složení; nejde automaticky o hrazené místo pro příbuzného.</p>
        </article>
        <article class="zp-decision-card">
          <h3>Výběr vzdálenějšího zařízení</h3>
          <p>U hrazené dopravy se zpravidla posuzuje vzdálenost k <strong>nejbližšímu smluvnímu poskytovateli schopnému potřebnou péči poskytnout</strong>. Pokud rodina požaduje vzdálenější zařízení, může vzniknout doplatek. Podmínky vyjasněte s indikujícím lékařem i dopravcem.</p>
        </article>
      </div>
      <p class="zp-muted-copy">Vychází z metodických informací VZP a Ministerstva zdravotnictví. Jde o obecný přehled, nikoli o potvrzení individuálního nároku.</p>
    </div>
  </section>

  <section id="vozik-a-schody" class="zp-section zp-section-soft">
    <div class="zp-wrap">
      <p class="zp-kicker">Když nestačí říct „potřebujeme sanitku“</p>
      <h2 class="zp-section-title">Vozík, schody a obtížný přesun: řekněte dopravci těchto pět věcí</h2>
      <ol class="zp-guide-steps">
        <li><strong>Jak se člověk přesouvá?</strong> Samostatně, s dohledem, s fyzickou pomocí nebo bez možnosti bezpečného přesednutí? Nepopisujte to jen slovem „špatně chodí“.</li>
        <li><strong>Má vozík a musí s ním cestovat?</strong> Ověřte, zda se přepravuje člověk na vozíku nebo vozík zvlášť. Posádka běžné zdravotnické dopravy nemusí vozík převážet, pokud na to není vozidlo uzpůsobeno.</li>
        <li><strong>Kde jsou schody a překážky?</strong> Uveďte patro, dostupnost výtahu, počet schodů, prahy, šířku dveří a cestu od vstupu do domu.</li>
        <li><strong>Je potřebná další odborně zajištěná pomoc?</strong> Domluvte vybavení a počet členů posádky. Rodina nemá nahrazovat nácvik přesunu improvizovaným zvedáním člověka.</li>
        <li><strong>Jak bude vypadat cesta zpět?</strong> V jakou hodinu vyšetření pravděpodobně skončí, kdo vystaví zpáteční příkaz, kdo pomůže na místě a kdo otevře doma?</li>
      </ol>
      <div class="zp-hero-actions">
        <a class="zp-btn" href="<?php echo esc_url( home_url( '/nastupovani-seniora-do-auta/#situace-nastupovani-auto' ) ); ?>">Prověřit, zda je běžné auto bezpečná volba</a>
        <a class="zp-text-link" href="<?php echo esc_url( home_url( '/invalidni-vozik-do-auta/#rozhodnuti-vozik-auto' ) ); ?>">Když potřebujete převézt složený vozík</a>
        <a class="zp-text-link" href="<?php echo esc_url( home_url( '/schody-pro-seniora-doma/#plan-schody' ) ); ?>">Problém tvoří domácí schody</a>
      </div>
    </div>
  </section>

  <section id="otazky-pro-lekare" class="zp-section">
    <div class="zp-wrap">
      <p class="zp-kicker">Praktický scénář před telefonátem</p>
      <h2 class="zp-section-title">Sedm otázek, které rodině ušetří zbytečné volání</h2>
      <p>U plánovaného vyšetření se ptejte včas. Následující otázky si můžete vytisknout nebo opsat; <strong>nevyplňují se do webu a neodesílají se</strong>.</p>
      <ol class="zp-guide-steps zp-guide-checklist">
        <li>Je s ohledem na aktuální zdravotní stav bezpečné cestovat běžným autem, nebo má lékař posoudit zdravotní transport?</li>
        <li>Pokud je potřebný zdravotní transport: kdo vystaví Příkaz ke zdravotnímu transportu a na jakou konkrétní cestu?</li>
        <li>Jak zajistit cestu zpět a kdo po vyšetření znovu posoudí nutnost dopravy?</li>
        <li>Potřebuje člověk přepravu na vozíku, dopomoc dvou členů posádky nebo jinou odbornou manipulaci?</li>
        <li>Má být přítomný rodinný doprovod pro vyšetření a je jeho potřeba lékařsky odůvodněná?</li>
        <li>Pokud chceme jet vlastním autem: může lékař takový způsob <strong>předem</strong> schválit a jaké doklady budou potřeba?</li>
        <li>Jak domluvit předání v ordinaci a návrat domů, včetně pomoci na schodech nebo u dveří?</li>
      </ol>
      <p class="zp-section-note">Pro telefonát pomáhá popsat konkrétní funkční situaci: „Maminka se nedokáže bezpečně přesunout z vozíku na sedadlo auta“ je pro plánování užitečnější než „Je stará a nemá auto“.</p>
    </div>
  </section>

  <section id="kontrolni-seznam-prevoz" class="zp-section zp-section-soft">
    <div class="zp-wrap">
      <p class="zp-kicker">Večer před cestou · pracovní list</p>
      <h2 class="zp-section-title">Osm kontrol před odjezdem k lékaři</h2>
      <ol class="zp-guide-steps zp-guide-checklist">
        <li><strong>Termín a místo:</strong> čas přijetí, přesný vchod, budova, patro, bezbariérový přístup.</li>
        <li><strong>Způsob dopravy:</strong> potvrzený dopravce, odjezd, způsob naložení a domluvený kontakt.</li>
        <li><strong>Indikace:</strong> zda je nutný a vystavený příkaz lékaře; u vlastního auta zda je cesta schválená předem.</li>
        <li><strong>Doprovod:</strong> kdo pojede, kdo předá důležité informace a kdo člověka převezme při návratu.</li>
        <li><strong>Vozík a pomůcky:</strong> co je opravdu možné bezpečně převážet, kdo je naloží a zda na místě bude potřebný vozík.</li>
        <li><strong>Schody a dveře:</strong> volný průchod, výtah, bezpečný výstup z bytu a možnost návratu.</li>
        <li><strong>Dokumenty:</strong> kartička pojištěnce, doporučení, potřebné zdravotní zprávy a soupis léků pro zdravotníky.</li>
        <li><strong>Návrat:</strong> kdo vystaví případný zpáteční příkaz, jak bude řešeno čekání a kdo doma otevře.</li>
      </ol>
      <p class="zp-muted-copy">Tento seznam lze vytisknout přímo z prohlížeče. Zápraží zde neshromažďuje ani nezapisuje odpovědi, diagnózy nebo kontakty rodiny.</p>
      <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/navrat-z-nemocnice/#plan-navratu' ) ); ?>">Pro návrat po hospitalizaci pokračujte plánem první noci doma</a>.</p>
    </div>
  </section>

  <section id="faq-prevoz" class="zp-section">
    <div class="zp-wrap zp-faq">
      <p class="zp-kicker">Časté otázky</p>
      <h2 class="zp-section-title">Na co se rodiny nejčastěji ptají?</h2>
      <details><summary>Kolik stojí Senior Taxi k lékaři a zpět?</summary><p>Cenu stanovuje konkrétní obec nebo provozovatel. V příkladech ověřených 28. 11. 2026 vychází dvě standardní jízdy ve Zlíně na 80 Kč a v Praze 6 na 100 Kč. Nejde o celostátní sazbu. <a class="zp-text-link" href="#senior-taxi-mesta">Srovnání devíti místních tarifů a podmínek</a> pomůže zjistit, co je třeba ověřit před rezervací.</p></details>
      <details><summary>Stačí vysoký věk, aby byl převoz sanitkou zdarma?</summary><p>Ne. Rozhodují prokazatelné zdravotní důvody a aktuální posouzení lékaře; samotný věk, osamělost nebo špatné dopravní spojení nárok nezakládají.</p></details>
      <details><summary>Můžeme objednat běžnou sanitku a předpokládat, že odveze i invalidní vozík?</summary><p>Ne. O přepravě vozíku se musí dopravce výslovně informovat. NZIP upozorňuje, že sanitní přepravce nemusí převážet kompenzační pomůcku, pokud na ni není vozidlo vybavené. U zdravotně indikované přepravy osob převážně na vozíku existují zvláštní podmínky pro upraveného dopravce.</p></details>
      <details><summary>Kdo vystaví příkaz na cestu zpět?</summary><p>Posuzuje to lékař, který poskytl zdravotní péči. Příkaz na cestu tam automaticky nezaručuje zpáteční jízdu; nezapomeňte ji předem domluvit.</p></details>
      <details><summary>Proplatí pojišťovna cestu vlastním autem?</summary><p>Jde to pouze při splnění pravidel pro zdravotně indikovanou dopravu a po předchozím schválení lékařem. Výše náhrady se mění; ověřte aktuální sazbu, doklady a dopravní podmínky u své pojišťovny.</p></details>
      <details><summary>Co když člověk potřebuje jen pomoc po schodech?</summary><p>Samotné schody automaticky nezakládají nárok na zdravotnický transport. Nejdřív ověřte individuální bezpečnost, možnost přesunu, vhodnou pomoc a podmínky konkrétní dopravní služby. Nezkoušejte člověka snášet silou bez zaškolení.</p></details>
      <details><summary>Může pojišťovna přispět na taxi k lékaři?</summary><p>Za určitých podmínek ano: lékař musí předem schválit zdravotně indikovanou cestu vozidlem řízeným jinou osobou. Náhrada se řídí pravidly pojišťovny a uznatelnou vzdáleností, nikoli automaticky cenou taxi. <a class="zp-text-link" href="#senior-taxi-k-lekari">Podrobný postup a rozdíl oproti Senior Taxi.</a></p></details>
      <details><summary>Je zdravotnická dopravní služba totéž co záchranka?</summary><p>Ne. Plánovaná přeprava k vyšetření má jiné účely a indikaci než linka 155. Záchranku volejte při akutním ohrožení, nikoli jako bezplatnou dopravu k běžné kontrole.</p></details>
    </div>
  </section>

  <section id="zdroje-prevoz" class="zp-section zp-section-soft">
    <div class="zp-wrap">
      <p class="zp-kicker">Ověřené české podklady</p>
      <h2 class="zp-section-title">Z čeho tento návod vychází</h2>
      <ul>
        <li><a class="zp-text-link" href="https://www.nzip.cz/clanek/295-zdravotnicka-dopravni-sluzba" target="_blank" rel="noopener noreferrer">NZIP / Ministerstvo zdravotnictví — Zdravotnická dopravní služba</a> — indikace, cesta tam i zpět, doprovod, vozík, podmínky úhrady (materiál aktualizovaný 2020).</li>
        <li><a class="zp-text-link" href="https://www.vzp.cz/o-nas/nejcasteji-resite/otazka/mam-narok-na-proplaceni-dopravy-k-lekari" target="_blank" rel="noopener noreferrer">VZP — Mám nárok na proplacení dopravy k lékaři?</a> — současné podmínky a sazby pro soukromé vozidlo (ověřeno 28. 10. 2026).</li>
        <li><a class="zp-text-link" href="https://www.vzp.cz/poskytovatele/informace-pro-praxi/poradna/preprava-pacienta-vozidlem-zdravotnicke-dopravni-sluzby" target="_blank" rel="noopener noreferrer">VZP — Přeprava pacienta vozidlem zdravotnické dopravní služby</a> — vystavení příkazu, zdravotní důvody, předání a posádka.</li>
        <li><a class="zp-text-link" href="https://www.nzip.cz/clanek/1072-zakladni-informace-k-cerpani-zdravotni-pece" target="_blank" rel="noopener noreferrer">NZIP — Základní informace k čerpání zdravotní péče</a> — kdy volat 155 a rozdíl mezi akutní a plánovanou dopravou.</li>
      </ul>
      <p class="zp-muted-copy">Redakční kontrola dopravních tarifů 28.–29. 11. 2026; podklady ke zdravotnické dopravě mají vlastní data ověření. Jde o obecnou orientaci v českém zdravotním systému, nikoliv o individuální lékařské nebo právní posouzení nároku. Externí odborná revize Zápraží není doložená. Před rozhodnutím o přepravě ověřte aktuální podmínky u svého lékaře, pojišťovny a dopravce.</p>
      <p><a class="zp-text-link" href="<?php echo esc_url( home_url( '/jak-vznika-doporuceni/' ) ); ?>">Jak Zápraží vytváří a omezuje doporučení</a></p>
    </div>
  </section>
</main>
<?php get_footer(); ?>
