# ZaPrazi 2.0 repository instructions

## Canonical direction

Before product or architecture work, read `docs/ZAPRAZI_SOURCE_OF_TRUTH.md`.
It is authoritative. If implementation, old content or a later proposal conflicts with it, surface the conflict instead of silently changing direction.

ZaPrazi is a **decision engine for safer and more independent living at home**, not a generic senior magazine, medical diagnosis service or affiliate catalog.

Core flow:

`PROBLEM → PRACTICAL SITUATION → SOLUTION OPTIONS → AID / HOME MODIFICATION TYPE → BUY / RENT / CHECK REIMBURSEMENT → PRODUCT / SERVICE → ACTION`

Current P0 vertical slice: **Mobility**.

Launch-ready for Slice 1 means a real user can complete:

`entry → Home Advisor → walking/mobility problem → useful candidate solution → acquisition path → verified product/merchant option → measurable outbound click`

## Priority discipline

Until Slice 1 works end-to-end:

1. P0 — complete the Mobility user journey safely.
2. P1 — migration/SEO for only the URLs that support this slice.
3. P2 — minimum privacy-safe measurement.
4. Everything else waits unless it directly unblocks P0.

Do not start Bathroom/WC, beds, wheelchairs, hospital-return flows, broad content production or reusable platform abstractions while an actionable Slice 1 blocker exists.

## Safety and trust boundaries

- Do not diagnose disease, injury or functional status.
- Do not state that a specific aid is medically suitable for an individual.
- Prefer wording such as "stojí za zvážení" and explain what must be checked.
- If a critical input is missing or professional assessment is needed, fail closed and tell the user the next step.
- Do not fabricate reimbursement eligibility, product specifications, prices, availability, stock or official rules.
- Every reimbursement/reference claim must carry source + validity scope + checked date.
- Recommendation rules must be explainable and versioned.
- Affiliate payout, EPC or merchant preference must never alter solution suitability or product fit/ranking.

## Privacy by design

MVP Home Advisor:
- no name, address, birth number or login,
- answers stay in temporary browser state,
- no answers in URL,
- no persistent server storage of answer combinations,
- no answer payloads or derived health profile in analytics, ad systems or affiliate parameters,
- no session replay/remarketing based on Home Advisor answers.

Allowed analytics are general funnel events only, with parameters audited for leakage.

## Architecture boundaries

Keep separate:
1. practical questionnaire / answer state,
2. deterministic recommendation rules,
3. product facts,
4. merchant offers,
5. acquisition options (buy/rent/reimbursement),
6. rendering/UI,
7. analytics.

Product truth is not merchant truth. Stable product facts must not contain current affiliate economics. Current price/availability belongs to merchant offers.

## Product data rules

- No invented specs.
- Curated facts require traceable evidence.
- Keep source URL, source type and checked date.
- Missing critical facts remain missing.
- Pilot may use a small manually verified product set; feed automation is not a launch prerequisite.
- "Lowest known price" is allowed only across actually monitored offers and must say so.

## Accessibility

Target WCAG 2.2 AA:
- keyboard operable,
- visible focus,
- labels and errors,
- sufficient contrast,
- large touch targets,
- simple Czech,
- no meaning conveyed only by color.

## Deployment channel — owner override 2026-11-23

**Never call WPVibe for Zápraží**, including readback, diagnostics, publishing or quota resets. Use GitHub PR/CI, synchronized `main`/`dev`, the existing WordPress Deployer for Git Pull + Deploy process and direct read-only public HTTPS/GitHub Actions production checks. The owner's separate administrator Pull + Deploy remains necessary for theme runtime changes unless an independently verified, authorized deployment path is established; never present Git merge as live deployment.

## Development workflow

1. Inspect current `main` and open PRs.
2. Work on a dedicated branch; do not push implementation directly to `main`.
3. Keep the current vertical slice bounded.
4. Add/update tests for behavioral rules.
5. Run required checks before calling work ready.
6. Open a PR explaining behavior, safety boundaries, tests and known gaps.
7. Do not merge failing work.

**Owner standing authorization (2026-11-10):** For subsequent routine, non-destructive release PRs, the owner authorized the project runner to decide and merge without repeating a per-PR approval request, provided all latest immutable-head CI, required legacy and predeploy QA, clean mergeability, current main/dev state, release-manifest and product-fit/privacy gates pass. Recheck the PR head under an expected-SHA merge guard; synchronize dev only by safe fast-forward. The owner still performs the separate WordPress Deployer Pull + Deploy unless a distinct, approved deployment method exists. Demand exact-release postdeploy evidence before recording verification or revenue. Stop and seek explicit owner decision for destructive/irreversible, materially unsafe or outside-scope changes, or revoked permission. Complete current deployment acceptance before another overlapping runtime release. Full operating procedure: `docs/DEPLOYMENT.md`.

## Editorial quality gate — owner directive 2026-12-06

Mandatory for **every newly published article and every substantive revision of an existing article**, including editorial decision guides and product comparisons. This is a minimum release condition, not a goal to maximize raw word count. Keep the existing safety, privacy, evidence, fit, scope and deployment gates; the length rule is for articles, not standalone tools, legal pages, navigation or purely technical fixes.

- **Length:** at least **1,800 words of unique, useful, reader-visible editorial content** in the final rendered article. Exclude navigation, footer, repeated CTA boilerplate, form options/labels, hidden/duplicate print worksheets, metadata, source URLs and code. Do not inflate word count with repetition or generic filler. A short quick answer and clear action remain above the fold.
- **Intent and SEO:** one canonical search intent per URL; review actual GSC/competitor evidence where available, avoid cannibalization and fabricated search volumes. Unique descriptive title, meta description, one H1, meaningful H2/H3, natural Czech phrasing, internal inbound/outbound links, relevant image alt, canonical/indexability and truthful material lastmod. Structured data only when eligible and matches visible content; no guaranteed ranking or rich results.
- **Depth and added value:** answer the real problem, compare alternatives, clarify limitations and trade-offs, explain how to choose, include concrete examples/calculations or decision tables, a practical checklist and actionable next steps. Add FAQs only for genuinely unanswered questions. Avoid generic AI filler and invented hands-on testing.
- **Trust:** prioritize primary/manufacturer/official sources; label verified facts vs examples/opinions, product identity, dated prices, availability and scope. No invented experts, reviews, credentials or reimbursement. Disclose affiliate interests and relevant uncertainty; maintain neutral buy/rent/check reimbursement choices. Where safety is uncertain, refer to appropriate qualified assessment rather than recommending an individual product.
- **UX and graphics:** mobile-first accessible structure, concise paragraphs, meaningful jump links, readable comparison cards/tables, consistent visual hierarchy, useful original or appropriately authorized diagrams/product imagery when they add information; optimize dimensions/weight/alt, no misleading generated product depictions. Keep keyboard navigation, focus, contrast and large controls. Verify real rendered mobile and desktop view before calling visual quality complete.
- **Monetization:** every article must have a relevant, useful next step toward the existing advisor/acquisition path and, where a verified eligible offer exists, transparent affiliate CTA using existing offer router, exact SKU and fit gate. Never insert an irrelevant or unverified affiliate link to satisfy this rule; document missing commercial opportunity and prioritize approval. Separate price/commission/attribution, never rank by payout. Do not send sensitive answers or personal data.
- **Acceptance evidence:** PR records target URL/intent, measured unique visible word count (method and exclusions), sources/checked dates, material changes, internal links, monetization route or blocker, and mobile/desktop UX/SEO evidence. No claim of perfect quality, traffic uplift or revenue without evidence. If a criterion cannot be verified, label it pending and do not call the article fully accepted. Reuse this checklist for existing article audits and prioritized revisions, not mass word-count expansion.

## Migration rules

Old ZaPrazi URLs receive one verdict: KEEP / MERGE / REPURPOSE / REMOVE.
Do not mass-redirect unrelated URLs to homepage.
Do not remove or redirect until replacement content exists and traffic/link evidence has been reviewed where available.

## Definition of progress

Documentation alone is not launch progress.

The default delivery unit is a safe vertical slice:
`evidence/data → implementation → tests → review → deploy → production smoke`.

First product milestone: user completes the full Mobility path without a dead end.
First business milestone: first approved affiliate order attributable to that path.

## Concise project handoff (owner directive 2026-11-20)

At the start of a new run, read root `PROJECT_STATE.md` together with the
current `main` and actual production. Keep it short and update it after verified
material changes: goal, completed/deployed state, evidence with dates, blockers,
and the next highest-impact priority. Never copy an unverified proposal or a
merged-but-undeployed change into the deployed column. The machine-readable
Growth Graph and primary evidence remain authoritative if the human summary
lags; do not rewrite stale claims without a new readback.

## Growth Graph execution (owner directive 2026-10-29)

When selecting follow-up work, inspect docs/GROWTH_GRAPH_OS.md, config/growth-graph.json, and the current graph plan (node scripts/growth-graph.mjs). The operating model is evidence → prioritize → implement → test → PR → deploy/smoke → measure → learn, not repeated prompting. Safety/privacy rules above remain non-negotiable. Continue safe technical SEO, intent research, quality upgrades and affiliate QA in parallel while traffic is still sparse. Do not claim traffic gains or paid conversions without GSC/network evidence. Do not create a second Advisor engine. The Growth Graph chooses work; it does not override the production and approval gates.

## Cross-project Prometheus capability reuse (owner direction, 2026-11-10)

When choosing a NEW implementation, first inspect relevant existing capabilities in `Rastty/prometheus-growth-os` (especially PROJECT_VISION.md and PROMETHEUS-CORE-FIRST-30-DAY-PILOT.md); prefer a proven compatible Core module/adapter over a duplicate site-local engine. Do not block urgent authorized site improvements on inaccessible Core or invent an integration. After implementing a meaningful transferable feature or observing a validated experiment, create a concise evidence-backed handoff for Prometheus Core review (existing issue/queue where possible): repository and code/PR URL, problem solved, real verification/metrics and unknowns, potential second site, site-specific constraints, security/rollback implications. This is a nomination, NOT authorization to copy code, change other repositories, merge, publish or modify shared Core. Core Owner decides whether to generalize; keep site-native gates, owner priorities, one writer and existing production restrictions. Avoid handoff spam and extra planning-only PRs; reuse an existing handoff if available.
