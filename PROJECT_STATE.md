# Zápraží 2.0 — PROJECT_STATE

**7. 12. 2026: 0.8.267 LIVE (HTTP/SEO ověřeno), úplná Chrome akceptace čeká.**

## CÍL
Bezpečně a samostatně doma: problém → poradce → řešení → koupit / půjčit / prověřit úhradu → bezpečný další krok. Obchodní milník = připsaná **schválená affiliate provize** (UNKNOWN).

## HOTOVO / PŘIPRAVENO
- **0.8.267 [#1015](https://github.com/Rastty/zaprazi-2/pull/1015)** sloučeno 7. 12. v 16:40 CET, `main=dev=0179dd0`; [CI po merge](https://github.com/Rastty/zaprazi-2/actions/runs/47856934050), [ref preflight](https://github.com/Rastty/zaprazi-2/actions/runs/47856942029) PASS. Predeploy PASS dle #1015; nejde o postdeploy. [Plánovaný SEO audit](https://github.com/Rastty/zaprazi-2/actions/runs/47876809344) na přesném merge SHA 17:17 UTC potvrdil source/live 0.8.267, integrity ok, 25 slotů, 27 lastmods a pět HTTP 200 self-canonical URL. Bez dalšího Pull + Deploy. Úplná ne-PR Chrome akceptace čeká; do ní nevydávat další runtime.
- 25/25 affiliate pozic není důkaz nákupu ani provize.
- **0.8.250** [#941](https://github.com/Rastty/zaprazi-2/pull/941): prosincový seznam SÚKL, kód 5005963 / IDEAL ROLLATOR 3061982 / 3 408 Kč pouze 1.–31. 12. 2026, listopad platný do pražské půlnoci; leden UNKNOWN. [#944](https://github.com/Rastty/zaprazi-2/pull/944) kontroluje měsíční důkaz a pražské datum. [Chrome PASS](https://github.com/Rastty/zaprazi-2/actions/runs/46051479218).


## OVĚŘENO
- Poslední přijaté produkční vydání **0.8.266**: [Chrome 9/9](https://github.com/Rastty/zaprazi-2/actions/runs/47851372637), 14 poradců, 26 schema dateModified, integrity ok, 25/25 affiliate pozic; [SEO](https://github.com/Rastty/zaprazi-2/actions/runs/47851372762) 26 lastmods, 5 technických URL. Parita destinací 0.8.262 [47629835869](https://github.com/Rastty/zaprazi-2/actions/runs/47629835869); ownership/atribuce/provize UNKNOWN.
- **GSC final 28d 6. 11.–3. 12.: 23 kliků / 2 432 impresí**, [Core 6. 12.](https://github.com/Rastty/prometheus-growth-os/actions/runs/47670167018), 31/53 URL, CTR 0,95 %, pozice 11,26. Starší překrývající se okno 22/1 896 (28. 10.–24. 11.), nikoli kauzální uplift. Index Inspection 13/15: homepage indexed (crawl 5. 12.), bytové chodítko discovered-not-indexed, sprchovací židle other coverage. 41 historických slugů 1 209/4; top 12 HTTP 404, žádné hromadné 301. Převoz 283/4, ePoukaz 74/1, schody 70/1; jediná bezpečná query skupina ePoukaz reimbursement 13 impresí, 0 kliků. Přednost měřit záměr u ePoukazu, již aktualizované stránky nepřepisovat bez nového důkazu.
- **GA4 27d 25. 10.–20. 11.:** 18 Organic sessions / 7 engaged; **GA4 28d 24. 10.–20. 11.:** 19 Organic sessions / 8 engaged; 5 startů, 5 dokončení a 1 merchant click bez Organic atribuce. [Měřicí baseline](docs/MEASUREMENT_BASELINE_2026-11-20.md). Uplift i příjem neověřeny.

## BLOKACE
- CJ: nepotvrzená ACTIVE property `zaprazi.cz` a PID/21 deeplinků; provize UNKNOWN. [#857](https://github.com/Rastty/zaprazi-2/issues/857). Dr.Max WA17 shodné EAN, Mediskont 100 WHD variantní rozpor; WA78 nový BESCO návod, ale nosnost 110/136 kg konflikt a publisher neověřen [evidence](https://github.com/Rastty/zaprazi-2/issues/857#issuecomment-7287941376); [kandidáti HOLD](https://github.com/Rastty/zaprazi-2/issues/857#issuecomment-7225291402).
- eHUB: [7. 12. runner](https://github.com/Rastty/zaprazi-2/actions/runs/47856933862) detailní stránky 4/4 needs_review, avšak kategorie 4/4 exact SKU s available štítkem a výrobce 4/4 REF shoda. Skutečně dodaná varianta, publisher a approved provize UNKNOWN; žádná změna nabídek či checkedAt. Open-It dvě REF; seller 15-050105 Ice Blue. [#914](https://github.com/Rastty/zaprazi-2/issues/914), Core Commercial Data Spine. Bez odemykání CTA.
- [Mobility 7. 12.](https://github.com/Rastty/zaprazi-2/actions/runs/47856933842): obě BESCO stránky blokovány merchantem; MEYRA výrobce 61,5 cm / 79–97 cm potvrzen, retail neověřen; UNIZDRAV 2/3 match, 1 needs_review a seller unavailable. Proces PASS není potvrzení dostupnosti ani důvod odemknout CTA.
- Windsor 27. 11. a 6. 12. CJ čtení odmítnuto (Free 1 účet, 5 připojeno). Neodpojovat jiné weby naslepo; tarif nebo autorizovaný read-only export. GA4 property 364504169, stream G-WM86QVXVST; GSC token pouze webmasters.readonly, BQ dataset Zápraží není v allowlistu.
- **Git merge / synchronizace není WordPress deploy**; pouze ověřený majitelův Deployer for Git. WPVibe nepoužívat.
- Nedoložené hromadné 301/noindex/mazání 4 359 historických URL HOLD [#461](https://github.com/Rastty/zaprazi-2/issues/461).


## DALŠÍ PRIORITA
- Redakční gate 6. 12.: všechny nové články a obsahové revize min. 1 800 unikátních viditelných slov, SEO, důvěryhodnost, přidaná hodnota, UX/grafika, relevantní monetizace a evidence podle AGENTS.md.
1. **0.8.267 sloučené vydání [#1015](https://github.com/Rastty/zaprazi-2/pull/1015)**: auto a ePoukaz, >1 800 viditelných slov na článek v náhledech, nové grafiky a produktová fakta. CI a predeploy dokončeny; live release potvrzen, zbývá úplná ne-PR Chrome akceptace. MAXIMEX 7733500 / EAN 4008838773307: Velký košík v Dognetu, majitel 7. 12. plánuje požádat o partnerství, výsledek UNKNOWN. Variantní identita/IFU, cena/sklad a atribuce HOLD. Žádné nové nabídky. #948 automatický deploy neautorizován.
2. Aktivovat/ověřit CJ property/PID a eHUB doménu, získat autorizovanou provizní evidenci; readiness není provize. Přímý affiliate [Zdravotníček #1002](https://github.com/Rastty/zaprazi-2/issues/1002): majitel 6. 12. potvrdil odeslání registrace; program v přípravě, čeká na kontakt/aktivaci. Finální podmínky, deeplinky, přesný REF a provize UNKNOWN. Žádné nové CTA do ověření.
3. Kandidáti HOLD: [NOANO #946](https://github.com/Rastty/zaprazi-2/issues/946) půjčovna, způsobilost a podmínky UNKNOWN, poptávka neodeslána; Empolas DMA 100 viz #1013 (statické 120 kg / doporučené dynamické 100 kg, rodinný IFU, nikoli dodaný kus); [Jistý krok #990](https://github.com/Rastty/zaprazi-2/issues/990) registrace neschválena. Přednost CJ/eHUB.
4. Po obnovení analytiky měřit kvalifikované organické vstupy → consented guide_advisor_click → builder_start → merchant klik → skutečné schválené provize.
