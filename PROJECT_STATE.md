# Zápraží 2.0 — PROJECT_STATE

**19. 12. 2026:** přesné produkční vydání **0.8.268** je veřejně ověřené ([release #1022](https://github.com/Rastty/zaprazi-2/pull/1022), [nezávislá akceptace](https://github.com/Rastty/zaprazi-2/actions/runs/50462467245)). Toto vydání znovu nenasazovat.

## CÍL
Bezpečně a samostatně doma: problém → poradce → vhodné řešení → koupit / půjčit / ověřit úhradu → bezpečný další krok. Obchodní milník = **skutečně schválená affiliate provize** (UNKNOWN). Pořadí pomůcek nikdy neurčuje provize.

## HOTOVO / PŘIPRAVENO
- **0.8.268 sloučeno, [PR #1022](https://github.com/Rastty/zaprazi-2/pull/1022):** aktualizace existujícího `/invalidni-vozik-na-pojistovnu/`, VZP 7. 12. 2026 (ePoukaz, zaměření, příslušenství, cirkulace), 4kroková grafika, bezpečný handoff k poradci. [Náhled](https://github.com/Rastty/zaprazi-2/actions/runs/48498159967): 1 993 viditelných redakčních slov, 390/1440 bez overflow, 1 H1, 0 chybějících kotvicích ID. Změněn SEO popis a material date pouze této stránky, release integrita 100 souborů + PHP SHA pins. Žádné nové nabídky ani affiliate CTA. [PR QA](https://github.com/Rastty/zaprazi-2/actions/runs/48500353306), [postmerge CI](https://github.com/Rastty/zaprazi-2/actions/runs/48501131751) a [ref preflight](https://github.com/Rastty/zaprazi-2/actions/runs/48501157974) PASS; obsah [ověřen v produkci](https://zaprazi.cz/invalidni-vozik-na-pojistovnu/) a prošel [postdeploy bránou](https://github.com/Rastty/zaprazi-2/actions/runs/50471452002).
- **0.8.267:** [#1015](https://github.com/Rastty/zaprazi-2/pull/1015) vydání, [#1020](https://github.com/Rastty/zaprazi-2/pull/1020) úplná produkční akceptace předchozího vydání; verzi nahradila 0.8.268.
- **0.8.250:** časově omezený prosincový SÚKL údaj IDEAL ROLLATOR pouze 1.–31. 12. 2026, leden UNKNOWN; [#941](https://github.com/Rastty/zaprazi-2/pull/941), [#944](https://github.com/Rastty/zaprazi-2/pull/944).
- **25/25 affiliate pozic není důkaz nákupu ani provize.**

## OVĚŘENO
- Poslední přijaté produkční vydání **0.8.268**: [Chrome QA 9/9](https://github.com/Rastty/zaprazi-2/actions/runs/50471736048), shodné měřené vydání, `integrity=ok`, 25/25 slotů, 28 kontrolovaných materiálních dat ve schématu. [Nezávislá akceptace](https://github.com/Rastty/zaprazi-2/actions/runs/50462467245) také potvrdila přesnou produkční verzi. Technická akceptace neprokazuje indexaci, affiliate přiřazení ani schválenou provizi.
- [Link-health 10. 12.](https://github.com/Rastty/zaprazi-2/actions/runs/48496919656): 53 zdrojových stránek, 1 541 odkazů, 54/54 cílových URL, 248/248 interních fragmentů, 0 rozbitých, 0 kontextově nepřístupných stránek. [#1021](https://github.com/Rastty/zaprazi-2/pull/1021) opravil monitorovací limit; neověřuje historické posty ani indexaci.
- **GSC final 28d 9. 11.–6. 12.: 26 kliků / 2 571 impresí** (31/53 sledovaných hlavních URL), [Core evidence](https://github.com/Rastty/prometheus-growth-os/actions/runs/48413009413). 15 URL Inspection: **13 indexed / 2 discovered-not-indexed** (`/choditko-do-bytu-pro-seniory/`, `/sprchovaci-zidle-pro-seniory/`; bez posledního crawlu) — sledovat první crawl, nepřepisovat bez důkazu. Historická kohorta vyřazených slugů: 38 pozorovaných page rows / 1 227 impresí / 4 kliky; veřejný GET vzorek TOP12 všech 12× HTTP 404. To **neopravňuje** plošné 301/noindex, 404 je očekávaný výsledek odloženého off-topic archivu. Překryv oken vylučuje tvrzení o SEO upliftu.
- **GA4 27d 25. 10.–20. 11.:** 18 Organic sessions / 7 engaged; **GA4 28d do 20. 11.:** 19 Organic sessions / 8 engaged, pouze 6 decision-page organic sessions, [baseline](docs/MEASUREMENT_BASELINE_2026-11-20.md). 5 startů, 5 dokončení, 1 merchant click bez doložené Organic atribuce. Příjem UNKNOWN.

## BLOKACE
- **CJ [#857](https://github.com/Rastty/zaprazi-2/issues/857):** nepotvrzená ACTIVE property, publisher ID/deeplinky, dodané varianty, schválené provize UNKNOWN. U BESCO WA78 konflikt nosnosti 110/136 kg; žádné odemykání CTA.
- **eHUB [#914](https://github.com/Rastty/zaprazi-2/issues/914):** [read-only QA](https://github.com/Rastty/zaprazi-2/actions/runs/48501131859) potvrdilo 4/4 exact category SKU a veřejnou vazbu na referenci výrobce; Open-It má více REF. 4/4 detailových parsování `needs_review` a **všechny publisher deeplinky/varianta/approved provize UNKNOWN**. Neodemykat nabídky z kategorií.
- Windsor Free odmítá CJ/GA4 čtení kvůli limitu účtů; neodpojovat jiné weby naslepo. Použít autorizovaný export nebo změnu tarifu. Schválené provize UNKNOWN.
- **Git merge / synchronizace není WordPress deploy.** Jediný ověřený nasazovací proces: majitelův **Deployer for Git Pull + Deploy** z `dev`; WPVibe nepoužívat. Žádné hromadné 301/noindex/mazání historických URL bez evidence [#461](https://github.com/Rastty/zaprazi-2/issues/461).

## DALŠÍ PRIORITA
1. [Obsahový draft #1017](https://github.com/Rastty/zaprazi-2/pull/1017): podmínka akceptace 0.8.268 je splněná; před dalším vydáním ověřit aktuální základ větve, zdroje, rozsah, SEO, redakční a produkční brány. Dřívější preview (1 912 / 1 925 viditelných slov) není nový produkční test. Na komerční HOLD to nemá vliv; #1019 už je zahrnut v #1022. Nový runtime release nadále vyžaduje samostatný nativní proces.
2. Získat ověřenou publisher identitu a schválené provize CJ/eHUB; navazující přímý program [Zdravotníček #1002](https://github.com/Rastty/zaprazi-2/issues/1002) čeká na aktivaci. Bez syntetických kliků a osobních zdravotních odpovědí.
3. Pokračovat GSC page+query a consented GA4 měřením: kvalifikovaný vstup → poradce → merchant click → **approved commission**; nepřepisovat čerstvě změněné články bez nových dat. Redakční gate pro velké revize: ≥1 800 unikátních viditelných slov, zdroje, SEO, UX a bezpečná monetizace.
