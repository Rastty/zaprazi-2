# Zápraží 2.0 — PROJECT_STATE

**6. 12. 2026: 0.8.264 LIVE, plně akceptováno.** [Chrome 9/9](https://github.com/Rastty/zaprazi-2/actions/runs/47683438526), [SEO 25 dat](https://github.com/Rastty/zaprazi-2/actions/runs/47684941389). Zdrojová základna main=dev `d9faeb95`; 0.8.265 je kandidát, nikoli nasazení.

## CÍL
Bezpečně a samostatně doma: problém → poradce → řešení → koupit / půjčit / prověřit úhradu → bezpečný další krok. Obchodní milník = připsaná **schválená affiliate provize** (UNKNOWN).

## HOTOVO / PŘIPRAVENO
- Historie: [0.8.254 #960](https://github.com/Rastty/zaprazi-2/pull/960), [0.8.256 #965](https://github.com/Rastty/zaprazi-2/pull/965), [0.8.257 #971](https://github.com/Rastty/zaprazi-2/pull/971). 25/25 affiliate pozic není důkaz nákupu ani provize.
- **0.8.250** [#941](https://github.com/Rastty/zaprazi-2/pull/941): prosincový seznam SÚKL, kód 5005963 / IDEAL ROLLATOR 3061982 / 3 408 Kč pouze 1.–31. 12. 2026, listopad platný do pražské půlnoci; leden UNKNOWN. [#944](https://github.com/Rastty/zaprazi-2/pull/944) kontroluje měsíční důkaz a pražské datum. [Chrome PASS](https://github.com/Rastty/zaprazi-2/actions/runs/46051479218).

- **Integrovaný obsah [#973](https://github.com/Rastty/zaprazi-2/pull/973)**: převoz k lékaři, 9 místo 6 regionálních tarifů, výběr města, Pardubice/Kroměříž/Opava, podklady 29. 11.; [CI PASS](https://github.com/Rastty/zaprazi-2/actions/runs/46245634840). Převzato beze změny do #975.
- 0.8.258 [#975](https://github.com/Rastty/zaprazi-2/pull/975): [Chrome 9/9](https://github.com/Rastty/zaprazi-2/actions/runs/46263700638), 11 produktových příkladů a 9 lokalit převozu k lékaři.
- 0.8.259 [#981](https://github.com/Rastty/zaprazi-2/pull/981): 9 průvodců, 92 parametrů, 14 nabídek; [Chrome 9/9](https://github.com/Rastty/zaprazi-2/actions/runs/46286851772).

## OVĚŘENO
- Poslední přijaté produkční vydání **0.8.264** [#1005](https://github.com/Rastty/zaprazi-2/pull/1005): [Chrome 9/9](https://github.com/Rastty/zaprazi-2/actions/runs/47683438526), [SEO 25 dat](https://github.com/Rastty/zaprazi-2/actions/runs/47684941389), release/integrity ok, 25/25 affiliate pozic není důkaz nákupu ani provize. Poslední detailní parita destinací 0.8.262 [47629835869](https://github.com/Rastty/zaprazi-2/actions/runs/47629835869), ownership/atribuce/provize UNKNOWN. První okamžik deploy nezjištěn.
- **GSC final 28d 28. 10.–24. 11.: 22 kliků / 1 896 impresí** ([Core snapshot](https://github.com/Rastty/prometheus-growth-os/actions/runs/45954642166), 29/53 URL, 0 nových bezpečných query skupin). Starší překrývající se okno 16/1 529, ne kauzální uplift. Index Inspection 12/15; homepage crawled-not-indexed (crawl 20. 11.), bytové chodítko a sprchovací židle discovered-not-indexed, 3/3 sitemap reported; obě URL již mají 9 dalších interních zdrojů a self-canonical. Dopravní návod 149/4, ePoukaz 58/1, schody 55/1.
- **GA4 27d 25. 10.–20. 11.:** 18 Organic sessions / 7 engaged; **GA4 28d 24. 10.–20. 11.:** 19 Organic sessions / 8 engaged; 5 startů, 5 dokončení a 1 merchant click bez Organic atribuce. [Měřicí baseline](docs/MEASUREMENT_BASELINE_2026-11-20.md). Uplift i příjem neověřeny.

## BLOKACE
- CJ: nepotvrzená ACTIVE property `zaprazi.cz` a PID/21 deeplinků; provize UNKNOWN. [#857](https://github.com/Rastty/zaprazi-2/issues/857). Dr.Max WA17 shodné EAN, Mediskont 100 WHD variantní rozpor; WA78 nový BESCO návod, ale nosnost 110/136 kg konflikt a publisher neověřen [evidence](https://github.com/Rastty/zaprazi-2/issues/857#issuecomment-7287941376); [kandidáti HOLD](https://github.com/Rastty/zaprazi-2/issues/857#issuecomment-7225291402).
- eHUB: [27. 11. runner](https://github.com/Rastty/zaprazi-2/actions/runs/46027220415) 4/4 seller karty se skladovým štítkem; 4/4 shodné MVS kódy (Open-It dvě REF; seller 15-050105 Ice Blue), [#943](https://github.com/Rastty/zaprazi-2/pull/943). Skutečná dodávka/sklad, registrovaná doména, publisher deeplinky a provize UNKNOWN. [#914](https://github.com/Rastty/zaprazi-2/issues/914), [export + Core Commercial Data Spine](https://github.com/Rastty/zaprazi-2/issues/914#issuecomment-7224926028). Bez odemykání CTA.
- Windsor 27. 11. a 6. 12. CJ čtení odmítnuto (Free 1 účet, 5 připojeno). Neodpojovat jiné weby naslepo; tarif nebo autorizovaný read-only export. GA4 property 364504169, stream G-WM86QVXVST; GSC token pouze webmasters.readonly, BQ dataset Zápraží není v allowlistu.
- **Git merge / synchronizace není WordPress deploy**; pouze ověřený majitelův Deployer for Git. WPVibe nepoužívat.
- Nedoložené hromadné 301/noindex/mazání 4 359 historických URL HOLD [#461](https://github.com/Rastty/zaprazi-2/issues/461).

- Starší přijatá vydání: [0.8.260 #988](https://github.com/Rastty/zaprazi-2/pull/988), [0.8.261 #993](https://github.com/Rastty/zaprazi-2/pull/993), [Chrome 0.8.261](https://github.com/Rastty/zaprazi-2/actions/runs/46486702731). Historie v příslušných PR; GSC mergedDate není datum nasazení ani indexace.

## DALŠÍ PRIORITA
- Redakční gate 6. 12.: všechny nové články a obsahové revize min. 1 800 unikátních viditelných slov, SEO, důvěryhodnost, přidaná hodnota, UX/grafika, relevantní monetizace a evidence podle AGENTS.md.
1. Dokončit 0.8.265: pět koupelnových průvodců z [#1006](https://github.com/Rastty/zaprazi-2/pull/1006), 9 304 přímo viditelných a 10 120 dostupných redakčních slov, [náhledy 20/20](https://github.com/Rastty/zaprazi-2/actions/runs/47680608478) na původním obsahovém kandidátu. Nové material dates pouze pěti URL, exact 0.8.264 predecessor, latest-head CI a všechny predeploy gates. Poté merge/sync, samostatný Pull + Deploy a exact postdeploy akceptace. #948 automatický deploy neautorizován; nezvětšovat zásobu nepublikovaných článků.
2. Aktivovat/ověřit CJ property/PID a eHUB doménu, získat autorizovanou provizní evidenci; readiness není provize. Přímý affiliate [Zdravotníček #1002](https://github.com/Rastty/zaprazi-2/issues/1002): majitel 6. 12. potvrdil odeslání registrace; program v přípravě, čeká na kontakt/aktivaci. Finální podmínky, deeplinky, přesný REF a provize UNKNOWN. Žádné nové CTA do ověření.
3. Paralelní kandidát [NOANO #946](https://github.com/Rastty/zaprazi-2/issues/946): veřejná odměňovaná spolupráce pro poskytovatele sociálních služeb; způsobilost Zápraží a podmínky UNKNOWN. Poptávka připravena, neodeslána. Pilot jen stávající `/pujceni-choditka/` po schválení a release acceptance, bez zdravotních dat a bez nových slotů. Přednost CJ/eHUB; [Empolas DMA 100, 4 % / 30 dní](https://github.com/Rastty/zaprazi-2/issues/857#issuecomment-7288250633), přesný REF/IFU, publisher a provizní způsobilost HOLD. [Jistý krok #990](https://github.com/Rastty/zaprazi-2/issues/990): 1 000 Kč za zaplacenou montáž, registrace neschválena, mimo P0.
4. Po obnovení analytiky měřit kvalifikované organické vstupy → consented guide_advisor_click → builder_start → merchant klik → skutečné schválené provize.
