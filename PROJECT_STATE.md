# Zápraží 2.0 — PROJECT_STATE

**29. 11. 2026: 0.8.259 LIVE, plně akceptováno (Chrome 9/9). Runtime commit `f5d9fae`.**

## CÍL
Bezpečně a samostatně doma: problém → poradce → řešení → koupit / půjčit / prověřit úhradu → bezpečný další krok. Obchodní milník = připsaná **schválená affiliate provize** (UNKNOWN).

## HOTOVO / PŘIPRAVENO
- Historie: [0.8.254 #960](https://github.com/Rastty/zaprazi-2/pull/960), [Chrome 9/9](https://github.com/Rastty/zaprazi-2/actions/runs/46140726221); [0.8.253 #958](https://github.com/Rastty/zaprazi-2/pull/958), [0.8.252 #956](https://github.com/Rastty/zaprazi-2/pull/956).
- Historie 0.8.256: [#965](https://github.com/Rastty/zaprazi-2/pull/965), 9 modelů, 59 parametrů, 4 poradci, 7 stránek; [Chrome 9/9](https://github.com/Rastty/zaprazi-2/actions/runs/46245103278). 25/25 affiliate pozic není důkaz nákupu ani provize.
- Historie 0.8.257: [#971](https://github.com/Rastty/zaprazi-2/pull/971), [postdeploy Chrome 9/9](https://github.com/Rastty/zaprazi-2/actions/runs/46248333854).
- **0.8.250** [#941](https://github.com/Rastty/zaprazi-2/pull/941): prosincový seznam SÚKL, kód 5005963 / IDEAL ROLLATOR 3061982 / 3 408 Kč pouze 1.–31. 12. 2026, listopad platný do pražské půlnoci; leden UNKNOWN. [#944](https://github.com/Rastty/zaprazi-2/pull/944) kontroluje měsíční důkaz a pražské datum. [Chrome PASS](https://github.com/Rastty/zaprazi-2/actions/runs/46051479218).

- **Integrovaný obsah [#973](https://github.com/Rastty/zaprazi-2/pull/973)**: převoz k lékaři, 9 místo 6 regionálních tarifů, výběr města, Pardubice/Kroměříž/Opava, podklady 29. 11.; [CI PASS](https://github.com/Rastty/zaprazi-2/actions/runs/46245634840). Převzato beze změny do #975.
- Předchozí přijaté produkční vydání **0.8.258** — [#975](https://github.com/Rastty/zaprazi-2/pull/975), [main Chrome 9/9](https://github.com/Rastty/zaprazi-2/actions/runs/46263700638), [main SEO PASS](https://github.com/Rastty/zaprazi-2/actions/runs/46263700626), oba na `c1a72e2`. Exact live/integrity ok, 14/14 poradci, 25/25 pozic, 53 SEO URL bez chyb/varování, 17 skutečných materiálních lastmods/schema. Tříkrokové UX Mobility, 11 produktových příkladů (oblékání/křesla), převoz k lékaři v 9 lokalitách.
- Poslední přijaté produkční vydání **0.8.259** — [#981](https://github.com/Rastty/zaprazi-2/pull/981): 9 průvodců, 21 seznamů/92 parametrů v mobilních kartách, 14 datovaných nabídek v 10 poradenských rozhraních, 100 markerů, 2 nové blob piny, 24 materiálních SEO dat. Bez nových slotů či změn fit gate. [CI 1393/1393](https://github.com/Rastty/zaprazi-2/actions/runs/46276381816), [predeploy Chrome PASS](https://github.com/Rastty/zaprazi-2/actions/runs/46276381830), [SEO PASS](https://github.com/Rastty/zaprazi-2/actions/runs/46276381845), všech 7 workflows PASS na `b34b492`. Merge `f5d9fae` 29. 11., dev fast-forward ověřen. [Live monitor](https://github.com/Rastty/zaprazi-2/actions/runs/46285028083) potvrdil 0.8.259, 25 affiliate pozic a readiness 2/2. [Chrome](https://github.com/Rastty/zaprazi-2/actions/runs/46285064137) 8/9 jobs, průchod tří přesných Mobility fit gates; stop při lookupu merchant note specialisty (nový datovaný odstavec před skutečnou poznámkou). [#984](https://github.com/Rastty/zaprazi-2/pull/984) opravuje pouze read-only QA, nikoli runtime; [Nová plná akceptace Chrome 9/9](https://github.com/Rastty/zaprazi-2/actions/runs/46286851772) na `b45d9e0` PASS, včetně obou specialistů a nulových merchant/non-GET requestů; #984 a #985 MERGED.

## OVĚŘENO
- **GSC final 28d 28. 10.–24. 11.: 22 kliků / 1 896 impresí** ([Core snapshot](https://github.com/Rastty/prometheus-growth-os/actions/runs/45954642166), 29/53 URL, 0 nových bezpečných query skupin). Starší překrývající se okno 16/1 529, ne kauzální uplift. Index Inspection 12/15; homepage crawled-not-indexed (crawl 20. 11.), bytové chodítko a sprchovací židle discovered-not-indexed, 3/3 sitemap reported; obě URL již mají 9 dalších interních zdrojů a self-canonical. Dopravní návod 149/4, ePoukaz 58/1, schody 55/1.
- **GA4 27d 25. 10.–20. 11.:** 18 Organic sessions / 7 engaged; **GA4 28d 24. 10.–20. 11.:** 19 Organic sessions / 8 engaged; 5 startů, 5 dokončení a 1 merchant click bez Organic atribuce. [Měřicí baseline](docs/MEASUREMENT_BASELINE_2026-11-20.md). Uplift i příjem neověřeny.

## BLOKACE
- CJ: nepotvrzená ACTIVE property `zaprazi.cz` a PID/21 deeplinků; provize UNKNOWN. [#857](https://github.com/Rastty/zaprazi-2/issues/857). Dr.Max WA17 shodné EAN, Mediskont 100 WHD variantní rozpor; [kandidáti HOLD](https://github.com/Rastty/zaprazi-2/issues/857#issuecomment-7225291402).
- eHUB: [27. 11. runner](https://github.com/Rastty/zaprazi-2/actions/runs/46027220415) 4/4 seller karty se skladovým štítkem; 4/4 shodné MVS kódy (Open-It dvě REF; seller 15-050105 Ice Blue), [#943](https://github.com/Rastty/zaprazi-2/pull/943). Skutečná dodávka/sklad, registrovaná doména, publisher deeplinky a provize UNKNOWN. [#914](https://github.com/Rastty/zaprazi-2/issues/914), [export + Core Commercial Data Spine](https://github.com/Rastty/zaprazi-2/issues/914#issuecomment-7224926028). Bez odemykání CTA.
- Windsor 27. 11. GA4/CJ čtení odmítnuto (Free 1 účet, 5 připojeno). Neodpojovat jiné weby naslepo; tarif nebo autorizovaný read-only export. GA4 property 364504169, stream G-WM86QVXVST; GSC token pouze webmasters.readonly, BQ dataset Zápraží není v allowlistu.
- **Git merge / synchronizace není WordPress deploy**; pouze ověřený majitelův Deployer for Git. WPVibe nepoužívat.
- Nedoložené hromadné 301/noindex/mazání 4 359 historických URL HOLD [#461](https://github.com/Rastty/zaprazi-2/issues/461).

- Kandidát 0.8.260: tři datované příklady pronájmu NOANO a kontextové odkazy ze tří stávajících průvodců; bez nových affiliate pozic. Není zatím nasazeno.

## DALŠÍ PRIORITA
1. Rozšířit existující nákupní/pronájemní cestu Mobility o ověřené alternativy; 0.8.259 akceptováno, další release může být připraven. GSC mergedDate 29. 11. pro 9 skutečně změněných průvodců; není to datum nasazení ani důkaz indexace. Nový deploy transport [#948](https://github.com/Rastty/zaprazi-2/issues/948) neautorizován; prosincová úhrada nesmí začít před 1. 12.
2. Aktivovat/ověřit CJ property/PID a eHUB doménu, získat autorizovanou provizní evidenci; readiness není provize.
3. Paralelní kandidát [NOANO #946](https://github.com/Rastty/zaprazi-2/issues/946): veřejná odměňovaná spolupráce pro poskytovatele sociálních služeb; způsobilost Zápraží a podmínky UNKNOWN. Poptávka připravena, neodeslána. Pilot jen stávající `/pujceni-choditka/` po schválení a release acceptance, bez zdravotních dat a bez nových slotů. Přednost CJ/eHUB.
4. Po obnovení analytiky měřit kvalifikované organické vstupy → consented guide_advisor_click → builder_start → merchant klik → skutečné schválené provize.
