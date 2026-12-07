# Mobility Slice v1 — merchant evidence

Checked: **2026-10-06**

This register separates public merchant/product evidence from affiliate-account status. The master brief states that RehabilitačníPomůcky.cz, Lékárna.cz and MůjZdrav.cz are approved program candidates, but live partnership status, deeplinks and feed permissions still require account-level verification before production activation.

## RehabilitačníPomůcky.cz

Public evidence:
- relevant Mobility inventory exists now, including four-point, two-wheel and four-wheel walkers,
- product pages expose dimensions, weight, load limit and product/manual references,
- the shop explicitly states that it does **not** cooperate with health insurers and products are paid fully by the customer.

Product examples found:
- Besco four-point folding walker WA17,
- Besco two-wheel folding walker WA21,
- Besco lightweight four-wheel walker WA78.

Routing consequence:
- candidate merchant for the **buy/direct-pay** branch,
- do not present it as a place to redeem insurer reimbursement/prescription unless the merchant changes its stated policy and that is re-verified.

Sources:
- https://www.rehabilitacnipomucky.cz/kompenzacni-pomucky/
- https://www.rehabilitacnipomucky.cz/besco-ctyrbodove-choditko-skladaci/

## Lékárna.cz

Public evidence:
- active category with multiple walking aids/rollators,
- MEYRA Ideal rollator is listed as a health device with price, stock state and technical data,
- the tested MEYRA Ideal product page explicitly says that health-aid vouchers cannot be used for that purchase on Lékárna.cz and the product is sold for full payment.

Routing consequence:
- candidate direct-retail merchant,
- reimbursement/prescription must remain a separate acquisition path and cannot be inferred from normal retail availability.

Sources:
- https://www.lekarna.cz/berle-hole-choditka/
- https://www.lekarna.cz/meyra-ideal-rollator-ctyrkolove-choditko/

## MůjZdrav.cz

Status: `RESEARCH_REQUIRED`.

A fresh public-web check on 2026-10-06 did not surface indexed Mobility inventory for MůjZdrav.cz and the site itself was not reachable through the current public verification layer.

Consequence:
- do not use MůjZdrav.cz in production recommendations yet,
- do not infer inventory, feed, deeplink or checkout behavior from affiliate-program approval,
- next acceptable evidence is a live account/feed record or a directly verifiable product page.

## Public affiliate-program verification

Checked again: **2026-10-06**.

### RehabilitačníPomůcky.cz — VIVnetworks
- commission: **10 %**,
- cookie: **30 days**,
- XML feed: **yes**,
- S2S tracking: **yes**,
- brand SEM: prohibited.

Public source:
https://www.vivnetworks.com/affiliate-katalog/rehabilitacnipomucky-cz/

### Lékárna.cz — VIVnetworks
- commission: **up to 6 %**,
- new customer: public program description states 6 %,
- repeat/customer within the advertiser's defined window: public description states 2 %,
- cookie: **30 days**,
- XML feed: **no**,
- S2S tracking: **no**,
- brand SEM: prohibited.

Public source:
https://www.vivnetworks.com/en/affiliate-katalog/lekarnacz/

These public terms verify the program shape only. They do **not** supply ZaPrazi's publisher-specific deeplink or prove that the user's account is currently joined.

## Watchlist — MojeLékárna.cz

Public VIV evidence:
- advertised commission range: **3–15 %**,
- cookie: **30 days**,
- XML feed: **yes**,
- S2S tracking: **yes**.

Public source:
https://www.vivnetworks.com/affiliate-katalog/mojelekarna-cz/

Current inventory finding:
- the public site clearly exposes healthcare, medical-device and ePoukaz surfaces,
- a fresh public search did **not** provide a directly verifiable walker/rollator product page suitable for the current shortlist.

Decision:
- keep as `WATCHLIST_RESEARCH_REQUIRED`,
- do not route production recommendations there merely because commission is higher,
- promote only after exact relevant inventory/product identity is verified.

## Product identity conflict — MEYRA Ideal

The Lékárna.cz page describes a MEYRA Ideal rollator but some dimensions differ from current official MEYRA model 3061982 pages/documentation.

Current official MEYRA evidence identifies **Ideal Rollator 3061982** and provides manufacturer documentation and technical data.

Consequence:
- do not merge merchant listing facts into the canonical product record until exact product identity/variant is reconciled,
- manufacturer facts win for stable product truth after identity is established,
- merchant page remains authoritative only for that merchant's price/availability/retail conditions.

Official manufacturer sources:
- https://www.meyra.cz/ctyrkolove-choditko-rollator.html
- https://www.meyra.com/products/rehab-aid/rehab-aid/reha-wheelchair-details/ideal-rollator
- https://kisss-by-meyra.de/ALLdokuarchiv.php?suche=Ideal

## Car access — MAXIMEX/WENKO and Etac AutoTurn (2026-12-07)

**HOLD / production_eligible=false** — for existing /nastupovani-seniora-do-auta/ candidate [#1015](https://github.com/Rastty/zaprazi-2/pull/1015). No new merchant slot, offer, ranking change, or tracking URL.

| Evidence | Exact identifier | Finding |
| --- | --- | --- |
| WENKO catalogue | 7733500 / EAN 4008838773307 | 39 cm nominal product |
| Promedijek.cz | full EAN 4008838773307 | seller 39 × 2 cm, seller-stated 100 kg |
| Lékárna.cz | product 495143 | truncated EAN 400883877330; delivered identity not confirmed |
| Velkykosik.cz | retailer SKU 654733 / EAN 4008838773307 | matching full EAN, 39 × 39 × 2 cm; older page snapshot cannot prove current stock or price |
| Etac AutoTurn | IM99999 | manufacturer product page 450 mm/150 kg; IFU IMM1049 version 9, 2023-02-14, printed pages 4–8: exact article, secure attachment, checks for wear, individual risk assessment. Text extraction reviewed; PDF page rendering unavailable. No claim of crash testing or universal in-motion suitability. |

Public commercial discovery: Velkykosik.cz is listed in Dognet's catalogue with up to 10% and 30-day attribution; merchant advertises 10% for ordinary publisher traffic (other rates for cashback/coupon). These are public program terms, not confirmed publisher membership or SKU-specific payout. The product page's 499 CZK and 1-unit stock come from a stale opened snapshot; no current commercial promise. Full EAN provides a stronger candidate identity than the truncated Lékárna listing, but never activates an offer by itself.

Sources:
- https://shop.wenko.nl/Wonen/Accessoires/Auto-draaikussen
- https://www.promedijek.cz/otocny-sedak-do-auta-maximex
- https://www.lekarna.cz/maximex-otocny-sedak-do-auta/
- https://www.velkykosik.cz/otocny-sedak-do-auta/
- https://www.velkykosik.cz/clanky/affiliate-program/
- https://www.dognet.cz/kampane/velkykosik-cz/
- https://www.dognet.cz/kampane/
- https://www.etac.com/products/patient-handling/immedia-autoturn/
- https://www.etac.com/globalassets/inriver/resources/document/usermanual/imm1049_ifu-autoturn-w_belt.pdf

Next: obtain exact delivered variant and applicable Czech instructions including whether/how it may be used during a journey; verify compatibility and appropriate fit path. Owner stated on 7 Dec that he will request Velkykosik.cz membership and report the outcome; application submission/approval not confirmed. Continue other work independently. After approval, verify exact registered property and obtain an authorized product deeplink. Product eligibility, current price/stock, publisher attribution and approved net commission remain UNKNOWN. No inferred EAN completion for Lékárna.cz, no direct merchant link for an affiliate advertiser in article, no purchase or tracking probe. Keep existing CJ/eHUB priorities and use the existing merchant/fit-gate process; no parallel engine.

## Production activation gate

Before any affiliate CTA goes live, verify per merchant:
1. active partnership in the affiliate account,
2. exact deeplink behavior,
3. whether a feed/API exists and permitted fields/refresh rules,
4. real product identity mapping,
5. outbound-link smoke,
6. disclosure and tracking behavior,
7. no recommendation-ranking dependence on commission.
