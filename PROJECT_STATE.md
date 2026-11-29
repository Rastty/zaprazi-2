# Zápraží 2.0 — PROJECT_STATE

**29. 11. 2026: 0.8.256 LIVE, ACCEPTED; 0.8.257 MERGED, main=dev `21a26fc`, WordPress Pull + Deploy čeká.**

## CÍL
Bezpečně a samostatně doma: problém → poradce → řešení → koupit / půjčit / prověřit úhradu → bezpečný další krok. Obchodní milník = připsaná **schválená affiliate provize** (UNKNOWN).

## HOTOVO / PŘIPRAVENO
- Historie: [0.8.254 #960](https://github.com/Rastty/zaprazi-2/pull/960), [Chrome 9/9](https://github.com/Rastty/zaprazi-2/actions/runs/46140726221); [0.8.253 #958](https://github.com/Rastty/zaprazi-2/pull/958), [0.8.252 #956](https://github.com/Rastty/zaprazi-2/pull/956).
- Poslední přijaté produkční vydání **0.8.256** — LIVE, ACCEPTED [#965](https://github.com/Rastty/zaprazi-2/pull/965), 9 modelů, 59 parametrů, 4 přepracovaní poradci, půjčovny vozíků a matrací, 7 stránek. [Nezávislá akceptace](https://github.com/Rastty/zaprazi-2/actions/runs/46242390779), [Chrome 9/9](https://github.com/Rastty/zaprazi-2/actions/runs/46245103278), [SEO](https://github.com/Rastty/zaprazi-2/actions/runs/46245103289) PASS na `1947a17`, přesná verze 0.8.256, integrity ok. 25/25 affiliate pozic není důkaz nákupu ani provize.
- **0.8.257 MERGED [#971](https://github.com/Rastty/zaprazi-2/pull/971)**: přesné změny z [#967](https://github.com/Rastty/zaprazi-2/pull/967) a [#969](https://github.com/Rastty/zaprazi-2/pull/969), šest koupelnových poradců, tříkrokové UX, čtyři srovnávané modely, 24 technických parametrů a 8 půjčovních sazeb, 5 nových půjčovních karet, 1/3/6měsíční kalkulačka. Všech 100 runtime markerů a 6 kritických blob pinů přepočteno. Bez nových slotů, URL, rozhodovacích pravidel nebo změn analytiky; čtyři srovnávací karty vedou do poradce místo předčasného přímého odkazu k prodejci. Všech 5 workflow PASS na `8e85a16`: [CI](https://github.com/Rastty/zaprazi-2/actions/runs/46245158281), [Chrome](https://github.com/Rastty/zaprazi-2/actions/runs/46245158271), [SEO](https://github.com/Rastty/zaprazi-2/actions/runs/46245158239), legacy, safety. Merge `21a26fc`, dev synchronizován; ne produkce. Materiální lastmod a Yoast schema pro tři skutečně rozšířené URL (půjčení chodítka, madlo k WC, sedátko do vany) 29. 11., tři nové popisy; předchozí live baseline zachována.
- **0.8.250** [#941](https://github.com/Rastty/zaprazi-2/pull/941): prosincový seznam SÚKL, kód 5005963 / IDEAL ROLLATOR 3061982 / 3 408 Kč pouze 1.–31. 12. 2026, listopad platný do pražské půlnoci; leden UNKNOWN. [#944](https://github.com/Rastty/zaprazi-2/pull/944) kontroluje měsíční důkaz a pražské datum. [Chrome PASS](https://github.com/Rastty/zaprazi-2/actions/runs/46051479218).

- **Draft [#973](https://github.com/Rastty/zaprazi-2/pull/973)**: převoz k lékaři, 9 místo 6 regionálních tarifů, výběr města, Pardubice/Kroměříž/Opava, podklady 29. 11.; [CI PASS](https://github.com/Rastty/zaprazi-2/actions/runs/46245634840). HOLD do akceptace 0.8.257, přebázovat a doplnit materiální SEO.
- **Draft [#975](https://github.com/Rastty/zaprazi-2/pull/975)**: homepage mobility, tříkrokové UX, skutečný stav odemknutí konkrétního modelu, další katalogové parametry; průvodce oblékáním rozšířen o 7 modelů od DMA a UNIZDRAV, 5 datovaných cen, 2 skupiny, rozpočtový příklad, nový popis a interní odkaz ze soběstačnosti. Bez nových slotů, změny fit gate a URL. HOLD do akceptace 0.8.257, sjednotit s #973.

## OVĚŘENO
- **GSC final 28d 28. 10.–24. 11.: 22 kliků / 1 896 impresí** ([Core snapshot](https://github.com/Rastty/prometheus-growth-os/actions/runs/45954642166), 29/53 URL, 0 nových bezpečných query skupin). Starší překrývající se okno 16/1 529, ne kauzální uplift. Index Inspection 12/15; homepage crawled-not-indexed (crawl 20. 11.), bytové chodítko a sprchovací židle discovered-not-indexed, 3/3 sitemap reported; obě URL již mají 9 dalších interních zdrojů a self-canonical. Dopravní návod 149/4, ePoukaz 58/1, schody 55/1.
- **GA4 27d 25. 10.–20. 11.:** 18 Organic sessions / 7 engaged; **GA4 28d 24. 10.–20. 11.:** 19 Organic sessions / 8 engaged; 5 startů, 5 dokončení a 1 merchant click bez Organic atribuce. [Měřicí baseline](docs/MEASUREMENT_BASELINE_2026-11-20.md). Uplift i příjem neověřeny.

## BLOKACE
- CJ: nepotvrzená ACTIVE property `zaprazi.cz` a PID/21 deeplinků; provize UNKNOWN. [#857](https://github.com/Rastty/zaprazi-2/issues/857). Dr.Max WA17 shodné EAN, Mediskont 100 WHD variantní rozpor; [kandidáti HOLD](https://github.com/Rastty/zaprazi-2/issues/857#issuecomment-7225291402).
- eHUB: [27. 11. runner](https://github.com/Rastty/zaprazi-2/actions/runs/46027220415) 4/4 seller karty se skladovým štítkem; 4/4 shodné MVS kódy (Open-It dvě REF; seller 15-050105 Ice Blue), [#943](https://github.com/Rastty/zaprazi-2/pull/943). Skutečná dodávka/sklad, registrovaná doména, publisher deeplinky a provize UNKNOWN. [#914](https://github.com/Rastty/zaprazi-2/issues/914), [export + Core Commercial Data Spine](https://github.com/Rastty/zaprazi-2/issues/914#issuecomment-7224926028). Bez odemykání CTA.
- Windsor 27. 11. GA4/CJ čtení odmítnuto (Free 1 účet, 5 připojeno). Neodpojovat jiné weby naslepo; tarif nebo autorizovaný read-only export. GA4 property 364504169, stream G-WM86QVXVST; GSC token pouze webmasters.readonly, BQ dataset Zápraží není v allowlistu.
- **Git merge / synchronizace není WordPress deploy**; pouze ověřený majitelův Deployer for Git. WPVibe nepoužívat.
- Nedoložené hromadné 301/noindex/mazání 4 359 historických URL HOLD [#461](https://github.com/Rastty/zaprazi-2/issues/461).

## DALŠÍ PRIORITA
1. Owner WordPress Pull + Deploy 0.8.257 z dev, přesná akceptace všech 14 poradců, poté #973. Prosincová platnost nesmí začít před 1. 12. [#948](https://github.com/Rastty/zaprazi-2/issues/948): nový deploy transport neautorizován, bez volání endpointu.
2. Aktivovat/ověřit CJ property/PID a eHUB doménu, získat autorizovanou provizní evidenci; readiness není provize.
3. Paralelní kandidát [NOANO #946](https://github.com/Rastty/zaprazi-2/issues/946): veřejná odměňovaná spolupráce pro poskytovatele sociálních služeb; způsobilost Zápraží a podmínky UNKNOWN. Poptávka připravena, neodeslána. Pilot jen stávající `/pujceni-choditka/` po schválení a release acceptance, bez zdravotních dat a bez nových slotů. Přednost CJ/eHUB.
4. Po obnovení analytiky měřit kvalifikované organické vstupy → consented guide_advisor_click → builder_start → merchant klik → skutečné schválené provize.
