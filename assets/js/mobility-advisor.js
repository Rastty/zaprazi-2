// ZP_RELEASE_0_8_259
import { recommendMobility } from "../../src/mobility/engine.js";
import { getMobilityNextSteps, getMobilitySafeRecovery, getMobilityQuickGuide } from "../../src/mobility/next-steps.js";
import { getMobilityProducts } from "../../src/mobility/catalog.js";
import { renderMobilityProductFitGate, installMobilityProductFitGate } from "../../src/mobility/offer-fit-gate.js";
import { canLinkEvidence } from "../../src/decision/evidence-links.js";
import { getRentalGuidance, getReimbursementGuidance } from "../../src/mobility/acquisition.js";
import { EVIDENCE_FRESHNESS_DAYS, evidenceFreshness } from "../../src/evidence/freshness.js";

const form = document.querySelector("#zp-mobility-advisor");
const result = document.querySelector("#zp-mobility-result");
const submitButton = document.querySelector("#zp-mobility-submit");
const errorBox = document.querySelector("#zp-advisor-errors");
const runtime = window.ZaPraziRuntime || { affiliateMap: {} };
const affiliateMap = runtime.affiliateMap || {};
let builderStarted = false;

const track = (eventName) => {
  window.dispatchEvent(new CustomEvent("zaprazi:analytics", {
    detail: { event: eventName }
  }));
};

if (form && result && submitButton && errorBox) {

  // A result belongs to the exact answers used to produce it.
  // Hide and remove any previous outbound offer as soon as an answer changes.
  form.addEventListener("change", () => {
    result.hidden = true;
    result.innerHTML = "";
  });

  installMobilityProductFitGate(result);
  const steps = document.querySelector("#zp-mobility-steps");
  const needsStage = document.querySelector("#zp-mobility-needs-stage");
  const progress = document.querySelector("#zp-mobility-progress");
  const setNeedsOpen = open => { if (needsStage) needsStage.open = open; };
  // Presentational only: inspect the actual offer visibility AFTER the existing
  // per-model gate listener. Never count checkboxes as an independent approval.
  const syncJourney = (step = 1, message = "") => {
    if (steps) {
      steps.hidden = false;
      steps.querySelectorAll("[data-zp-journey-step]").forEach(item => {
        if (Number(item.dataset.zpJourneyStep) === step) item.setAttribute("aria-current", "step");
        else item.removeAttribute("aria-current");
      });
    }
    if (!progress) return;
    if (step === 1 && !message) {
      const groups = [...form.querySelectorAll("[data-zp-required-group]")].filter(group => !group.hidden);
      const answered = groups.filter(group => checkedValue(group.dataset.zpRequiredGroup)).length;
      message = "Povinné otázky: " + answered + " z " + groups.length + " zodpovězeno. Odpověď není potvrzením vhodnosti.";
    }
    if (progress.textContent !== message) progress.textContent = message;
    progress.hidden = false;
  };
  if (steps) result.addEventListener("change", event => {
    if (!event.target?.matches?.("[data-zp-mobility-fit-confirm]")) return;
    const sections = [...result.querySelectorAll(".zp-fit-locked-offers")];
    const opened = sections.filter(section => !section.hidden).length;
    syncJourney(opened ? 3 : 2, opened
      ? "Nabídky zpřístupněny u " + opened + " z " + sections.length + " modelů. Každý model má vlastní kontroly."
      : "Nabídky zůstávají uzamčené. Dokončete kontroly konkrétního modelu níže.");
  });

  // A blocked result must provide a practical way back to the question
  // which decides whether we can safely continue. Keep all old offers
  // hidden until the person deliberately makes a new choice.
  result.addEventListener("click", (event) => {
    const editButton = event.target?.closest?.("[data-zp-edit-answers]") || event.target?.closest?.("[data-zp-mobility-edit-top]");
    if (!editButton) return;
    setNeedsOpen(true);
    const fromStart = editButton.dataset?.zpEditFocus === "start";
    const environment = form.querySelector('input[name="environment"]:checked')?.value;
    const support = form.querySelector('input[name="supportNeed"]:checked')?.value;
    const seat = Boolean(form.querySelector('input[name="seatNeeded"]:checked'));
    const question = fromStart ? "environment"
      : !environment ? "environment"
        : support !== "steady" ? "supportNeed"
          : seat || environment === "outdoor" || environment === "both"
            ? "handBrakes" : "canLiftWalker";
    form.scrollIntoView({ block: "start" });
    const target = form.querySelector(`input[name="${question}"]:checked`) ||
      form.querySelector(`input[name="${question}"]`);
    if (target && !target.closest("[hidden]")) target.focus();
  });

  const checkedValue = (name, fallback = null) =>
    form.querySelector(`input[name="${name}"]:checked`)?.value ?? fallback;

  const isChecked = (name) =>
    Boolean(form.querySelector(`input[name="${name}"]:checked`));
  const escapeHtml = (value) => String(value)
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;")
    .replaceAll("'", "&#039;");

  const familyLabel = (family) => ({
    fixed_walker: "Čtyřbodové chodítko",
    front_wheel_walker: "Dvoukolové chodítko",
    rollator: "Čtyřkolový rollátor"
  }[family] || family);

  const statusLabel = (status, missing = []) => {
    if (status === "needs_more_info" && missing.length === 0) {
      return "Bezpečnostní omezení: je potřeba jiné řešení";
    }
    return ({
    candidate: "Vhodný směr k porovnání",
    needs_more_info: "Ještě potřebujeme jednu informaci",
    professional_check: "Nejdřív ověřit s odborníkem",
    outside_current_slice: "Tady zatím nechceme hádat",
    invalid_input: "Zkontrolujte odpovědi"
  }[status] || "");
  };

  const formatCheckedAt = (value) => {
    const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(value || "");
    return match ? `${Number(match[3])}. ${Number(match[2])}. ${match[1]}` : value;
  };

  const productFacts = (product) => {
    const facts = [
      product.facts.heightCm ? `výška madel / chodítka: ${product.facts.heightCm} cm` : null,
      product.facts.widthCm ? `šířka: ${product.facts.widthCm} cm` : null,
      product.facts.depthCm ? `hloubka: ${product.facts.depthCm} cm` : null,
      product.facts.innerWidthCm ? `vnitřní šířka: ${product.facts.innerWidthCm} cm` : null,
      product.facts.foldedCm ? `rozměry ve složeném stavu: ${product.facts.foldedCm} cm` : null,
      product.facts.frontWheelDiameterCm ? `průměr předních koleček: ${product.facts.frontWheelDiameterCm} cm` : null,
      product.facts.wheelCm ? `rozměry kol: ${product.facts.wheelCm} cm` : null,
      product.facts.weightKg ? `hmotnost: ${product.facts.weightKg} kg` : null,
      product.facts.maxUserWeightKg ? `max. nosnost: ${product.facts.maxUserWeightKg} kg` : null,
      product.facts.seatHeightCm ? `výška sedátka: ${product.facts.seatHeightCm} cm` : null
    ].filter(Boolean);

    return facts.map((fact) => `<li>${escapeHtml(fact.replace(/(\d)\.(\d)/g, "$1,$2"))}</li>`).join("");
  };

  const resolveOffer = (offer) => {
    const configuredAffiliateUrl = offer.affiliateKey ? affiliateMap[offer.affiliateKey] : null;
    const affiliateUrl = typeof configuredAffiliateUrl === "string" && configuredAffiliateUrl.startsWith("https://")
      ? configuredAffiliateUrl
      : null;

    const freshness = evidenceFreshness(
      offer.checkedAt,
      EVIDENCE_FRESHNESS_DAYS.merchantOffer
    );

    return {
      ...offer,
      resolvedUrl: affiliateUrl || offer.url,
      isAffiliate: Boolean(affiliateUrl),
      freshnessStatus: freshness.status
    };
  };

  const renderOffers = (offers = []) => {
    if (!offers.length) return "";

    return `
      <div class="zp-fit-offer-heading"><p class="zp-fit-stage">Krok 2 ze 2 · možnosti pořízení</p><h5>Nabídky pro tento model</h5><p>Ověřte cenu, dostupnost a přesné provedení u poskytovatele. Pokud zvažujete úhradu pojišťovnou, nejprve prověřte ePoukaz.</p></div>
      <div class="zp-offers">
        ${offers.map((rawOffer) => {
          const offer = resolveOffer(rawOffer);
          const rel = offer.isAffiliate ? "noopener nofollow sponsored" : "noopener nofollow";
          return `
            <div class="zp-offer"><small class="zp-affiliate-policy">Výběr produktu se neřídí výší provize.</small>
              <strong>${escapeHtml(offer.merchantName)}</strong>${offer.freshnessStatus === "fresh" && Number.isSafeInteger(offer.priceSnapshotKc) && offer.priceSnapshotKc > 0 && ["in_stock", "on_the_way"].includes(offer.availabilitySnapshot) ? `<p class="zp-muted-copy" data-zp-merchant-snapshot="1"><strong>${escapeHtml(new Intl.NumberFormat("cs-CZ").format(offer.priceSnapshotKc))} Kč</strong> · katalogový snímek ${escapeHtml(offer.checkedAt.split("-").reverse().map(Number).join(". "))}. ${offer.availabilitySnapshot === "on_the_way" ? "Prodejce tehdy uváděl zboží na cestě; termín není potvrzen." : "Prodejce tehdy uváděl skladem."} Aktuální cenu, dostupnost a úplné náklady ověřte u prodejce.</p>` : ""}
              <p>${escapeHtml(offer.note)}</p>
              ${offer.freshnessStatus === "fresh" ? "" : '<p class="zp-stale-evidence">Nabídka nebyla v posledních 30 dnech znovu ověřena. Před nákupem zkontrolujte aktuální cenu a dostupnost.</p>'}
              <a class="zp-link-btn" data-zp-merchant-link="1" href="${escapeHtml(offer.resolvedUrl)}" target="_blank" rel="${rel}">
                ${offer.isAffiliate ? "Zobrazit cenu a dostupnost" : "Zobrazit produkt a dostupnost"}
              </a>
              ${offer.isAffiliate ? '<small class="zp-affiliate-label">Partnerský odkaz</small>' : ""}
            </div>
          `;
        }).join("")}
      </div>
    `;
  };

  // Renting a named rollator is still selecting that exact physical model.
  // The specific rental-provider link belongs behind the SAME model checks
  // as a retail offer, not inside the ungated acquisition-information card.
  const renderRentalOffers = (productId, duration) => {
    if (duration === "long_term") return "";
    const rentals = getRentalGuidance([productId]);
    return rentals.map((item) => `
      <div class="zp-offer zp-rental-offer">
        <small class="zp-affiliate-policy">Půjčení konkrétního modelu</small>
        <strong>${escapeHtml(item.providerName)}</strong>
        <p>${item.displayPricing
          ? `Uváděná cena: ${escapeHtml(item.displayPricing.perDayKc)} Kč/den nebo ${escapeHtml(item.displayPricing.perMonthKc)} Kč/měsíc.`
          : "Aktuální cena a dostupnost vyžadují nové ověření."}</p>
        <p class="zp-muted-copy">${escapeHtml(item.note)}</p>
        <a class="zp-link-btn" data-zp-mobility-rental-link="1" href="${escapeHtml(item.url)}" target="_blank" rel="noopener nofollow">Ověřit dostupnost půjčení</a>
      </div>
    `).join("");
  };

  const evidenceLabel = (type) => ({
    instruction_manual: "Návod k použití",
    manufacturer_manual: "Návod výrobce",
    manufacturer_older_manual: "Starší návod výrobce (rozdílné rozměry)",
    manufacturer_product_page: "Stránka výrobce",
    merchant_identity: "Stránka obchodníka",
    linked_instruction_manual_identity_conflict: "Připojený návod – konflikt identity"
  }[type] || "Zdroj");

  const sourceFreshnessLabel = (source) => {
    const freshness = evidenceFreshness(
      source.checkedAt,
      EVIDENCE_FRESHNESS_DAYS.productTechnical
    );
    return freshness.status === "fresh" ? "" : " · zdroj potřebuje nové ověření";
  };

  const renderSources = (evidence = [], commerceUrls = []) => {
    if (!evidence.length) return "";

    return `
      <details class="zp-sources">
        <summary>Zdroje a datum ověření</summary>
        <ul>
          ${evidence.map((source) => {
            const canLink = canLinkEvidence(source.url, commerceUrls, false);
            return `
              <li>
                ${canLink
                  ? `<a href="${escapeHtml(source.url)}" target="_blank" rel="noopener">${escapeHtml(evidenceLabel(source.type))}</a>`
                  : `<span>${escapeHtml(evidenceLabel(source.type))} – obchodní odkaz je uzamčen do dokončení kontroly modelu</span>`}
                <small>ověřeno ${escapeHtml(formatCheckedAt(source.checkedAt))}${escapeHtml(sourceFreshnessLabel(source))}</small>
              </li>
            `;
          }).join("")}
        </ul>
      </details>
    `;
  };

  const renderProducts = (products, fitOptions = {}, duration = "unknown") => {
    if (!products.length) return "";

    return `
      <section id="zp-mobility-models" class="zp-product-section">
        <h3>2. Ověřené výrobky k porovnání</h3>
        <p class="zp-muted-copy">Nejde o potvrzení individuální zdravotní vhodnosti. Shortlist vychází z praktických odpovědí a ověřených technických údajů.</p>
        <div class="zp-product-grid">
          ${products.map((product) => `
            <article class="zp-product-card zp-mobility-product-card">
              <p class="zp-product-family">${escapeHtml(familyLabel(product.solutionFamily))}</p>
              <h4>${escapeHtml(product.name)}</h4>
              <ul class="zp-facts">${productFacts(product)}</ul>
              ${product.specDiscrepancyNotice ? `<p class="zp-stale-evidence" data-zp-spec-discrepancy="1"><strong>Ověřte rozdílné parametry:</strong> ${escapeHtml(product.specDiscrepancyNotice)}</p>` : ""}
              <details>
                <summary>Co ještě ověřit</summary>
                <ul>${product.selectionNotes.map((note) => `<li>${escapeHtml(note)}</li>`).join("")}</ul>
              </details>
              ${renderSources(product.evidence, product.offers?.map(offer => offer.url) || [])}
              ${product.facts.suklCode ? `<p class="zp-sukl">Kód ZP: <strong>${escapeHtml(product.facts.suklCode)}</strong>. Aktuální oficiální úhradu a podmínky zobrazujeme níže, pokud máme platný měsíční záznam SÚKL.</p>` : ""}
              <p class="zp-fit-stage">Krok 1 ze 2 · ověření modelu</p>
              ${renderMobilityProductFitGate(renderOffers(product.offers) + renderRentalOffers(product.id, duration), { ...fitOptions, requireBrakeFit: product.solutionFamily === "rollator" })}
            </article>
          `).join("")}
        </div>
      </section>
    `;
  };

  const renderAcquisitionEvidence = (productIds, duration) => {
    const reimbursement = getReimbursementGuidance(productIds);
    const rentals = getRentalGuidance(productIds);

    if (!reimbursement.length && !rentals.length) return "";

    const rentCards = duration === "long_term"
      ? ""
      : rentals.map((item) => `
          <article class="zp-acquisition-card">
            <p class="zp-acquisition-label">Půjčit</p>
            <h4>${escapeHtml(item.providerName)}</h4>
            ${item.displayPricing ? `<p>Aktuálně uvádí pronájem tohoto typu chodítka za <strong>${escapeHtml(item.displayPricing.perDayKc)} Kč/den</strong> nebo <strong>${escapeHtml(item.displayPricing.perMonthKc)} Kč/měsíc</strong>.</p>` : '<p class="zp-stale-evidence">Cena a dostupnost nebyly v posledních 30 dnech znovu ověřeny. Aktuální podmínky zkontrolujte přímo u půjčovny.</p>'}
            <p class="zp-muted-copy">${escapeHtml(item.note)} Ověřeno ${escapeHtml(formatCheckedAt(item.checkedAt))}.</p>
            <p class="zp-muted-copy">Odkaz na půjčení konkrétního modelu se zobrazí u výrobku až po potvrzení rozměrů, nosnosti a dalších potřebných kontrol.</p>
          </article>
        `).join("");

    const reimbursementCards = reimbursement.map((item) => {
      const official = item.officialVerification;
      const amount = item.displayAmountKc === null
        ? null
        : new Intl.NumberFormat("cs-CZ").format(item.displayAmountKc);

      return `
        <article class="zp-acquisition-card">
          <p class="zp-acquisition-label">Úhrada podle SÚKL</p>
          <h4>Kód ZP ${escapeHtml(item.zpCode)}</h4>
          <p class="${item.freshnessStatus === "fresh" ? "" : "zp-stale-evidence"}">${escapeHtml(item.displayMessage)}</p>
          ${amount ? `<p><strong>Úhrada v aktuálním oficiálním seznamu: ${escapeHtml(amount)} Kč.</strong></p>` : ""}
          <p class="zp-source-state">
            Oficiální Seznam ZP SÚKL · ${official.validFor ? `platný pro ${escapeHtml(official.validFor)}` : "ověřte aktuální měsíc"} ·
            ověřeno ${escapeHtml(formatCheckedAt(item.checkedAt))}.
            Individuální nárok ani konečný doplatek tím nejsou potvrzeny.
          </p>
          <a class="zp-link-btn" href="${escapeHtml(official.sourceUrl)}" target="_blank" rel="noopener">Otevřít oficiální záznam SÚKL</a>
        </article>
      `;
    }).join("");

    return `
      <section class="zp-acquisition-evidence">
        <h3>Koupit, půjčit, nebo prověřit úhradu?</h3>
        <div class="zp-acquisition-grid">
          ${rentCards}
          ${reimbursementCards}
        </div>
      </section>
    `;
  };

  const validateRequiredGroups = () => {
    const visibleRequiredGroups = [...form.querySelectorAll("[data-zp-required-group]")]
      .filter((fieldset) => !fieldset.hidden);

    const missing = visibleRequiredGroups.filter((fieldset) => {
      const name = fieldset.dataset.zpRequiredGroup;
      return !checkedValue(name);
    });

    visibleRequiredGroups.forEach((fieldset) => {
      const name = fieldset.dataset.zpRequiredGroup;
      const invalid = !checkedValue(name);
      fieldset.classList.toggle("is-error", invalid);
      if (invalid) {
        fieldset.setAttribute("aria-invalid", "true");
      } else {
        fieldset.removeAttribute("aria-invalid");
      }
    });

    if (!missing.length) {
      errorBox.hidden = true;
      errorBox.textContent = "";
      return true;
    }

    errorBox.textContent = missing.length === 1
      ? "Doplňte prosím zvýrazněnou otázku."
      : `Doplňte prosím ${missing.length} zvýrazněné otázky.`;
    errorBox.hidden = false;

    setNeedsOpen(true);
    const firstMissing = missing[0];
    firstMissing.setAttribute("tabindex", "-1");
    firstMissing.focus();
    return false;
  };

  const updateConditionalQuestions = () => {
    const environment = checkedValue("environment", "");
    const specificWalkerSelection = checkedValue("supportNeed", "") === "steady";
    const seatNeeded = specificWalkerSelection && isChecked("seatNeeded");
    form.querySelectorAll("[data-zp-conditional]").forEach((section) => {
      const condition = section.dataset.zpConditional;
      // Never ask about lifting a frame, braking or product preferences unless
      // the visitor actually needs stable support and a specific walker type.
      const show = specificWalkerSelection && (
        condition === "indoor"
          ? environment === "indoor" && !seatNeeded
          : condition === "outdoor"
            ? environment === "outdoor" || environment === "both" || seatNeeded
            : condition === "equipment"
      );
      section.hidden = !show;
      if (!show) {
        section.querySelectorAll('input[type="radio"], input[type="checkbox"]').forEach((input) => {
          input.checked = false;
        });
        section.classList.remove("is-error");
        section.removeAttribute("aria-invalid");
      }
    });
  };

  updateConditionalQuestions();
  syncJourney(1);

  form.addEventListener("change", (event) => {
    setNeedsOpen(true);
    if (["environment", "supportNeed", "seatNeeded"].includes(event.target?.name)) {
      updateConditionalQuestions();
    }

    const changedGroup = event.target?.closest?.("[data-zp-required-group]");
    if (changedGroup) {
      const name = changedGroup.dataset.zpRequiredGroup;
      if (checkedValue(name)) {
        changedGroup.classList.remove("is-error");
        changedGroup.removeAttribute("aria-invalid");
      }
      if (!form.querySelector(".zp-fieldset.is-error")) {
        errorBox.hidden = true;
        errorBox.textContent = "";
      }
    }

    syncJourney(1);
    if (!builderStarted) {
      builderStarted = true;
      track("builder_start");
    }
  });

  submitButton.addEventListener("click", () => {
    if (!validateRequiredGroups()) {
      return;
    }

    const duration = checkedValue("duration", "unknown");
    const fitOptions = {
      requireSeatFit: isChecked("seatNeeded"),
      requireTransportFit: isChecked("transportNeed")
    };
    const output = recommendMobility({
      environment: checkedValue("environment"),
      supportNeed: checkedValue("supportNeed"),
      canLiftWalker: checkedValue("canLiftWalker", "unknown"),
      handBrakes: checkedValue("handBrakes", "unknown"),
      seatNeeded: isChecked("seatNeeded"),
      transportNeed: isChecked("transportNeed"),
      homeSpace: isChecked("tightSpace") ? "tight" : "standard",
      duration
    });

    const recommendations = output.recommendations.map((item) => `
      <article>
        <h3>${escapeHtml(item.label)}</h3>
        <p>${escapeHtml(item.reason)}</p>
        <h4>Co ověřit před výběrem</h4>
        <ul>${item.parameters.map((parameter) => `<li>${escapeHtml(parameter)}</li>`).join("")}</ul>
      </article>
    `).join("");

    const ids = output.recommendations.flatMap((item) => item.productCandidateIds ?? []);
    const products = getMobilityProducts(ids);

    if (!["needs_more_info", "invalid_input"].includes(output.status)) {
      track("builder_complete");
    }
    if (output.recommendations.length > 0) {
      track("recommendation_view");
    }

    // One short, plain-Czech orientation comes exclusively from the existing
    // engine result. The full safety explanation and all fit gates follow below.
    const quickGuide = getMobilityQuickGuide(output);
    const quickGuideMarkup = quickGuide
      ? `<section class="zp-result-orientation" aria-labelledby="zp-mobility-orientation-title">
          <h3 id="zp-mobility-orientation-title">Co teď udělat</h3>
          <ol class="zp-orientation-list">
            <li><strong>Co víme</strong><p>${escapeHtml(quickGuide.situation)}</p></li>
            <li><strong>Co ověřit</strong><p>${escapeHtml(quickGuide.verify)}</p></li>
            <li><strong>Jak bezpečně pokračovat</strong><p>${escapeHtml(quickGuide.next)}</p></li>
          </ol>
          <p class="zp-muted-copy">Stručná orientace nenahrazuje úplné podmínky, odborné posouzení ani kontrolu konkrétního výrobku níže.</p>
        </section>`
      : "";

    // Non-commercial next step for visitors outside the model-selection slice.
    // It cannot unlock an offer or infer a medical/product recommendation.
    const environmentGuide = output.status === "outside_current_slice" ||
      (output.status === "needs_more_info" && output.missing?.includes("supportNeed"))
      ? `<p class="zp-disclaimer">Začněte bez nákupu: <a class="zp-text-link" href="/bezpecny-byt-pro-seniora/">Projít kontrolu bezpečných tras a domácího prostředí</a>.</p>`
      : "";

    // When the engine safely stops, show one useful information route.
    // This never opens an acquisition path or product-specific offer.
    const safeRecovery = getMobilitySafeRecovery(output, {
      handBrakes: checkedValue("handBrakes", "unknown")
    });
    const safeRecoveryMarkup = safeRecovery
      ? '<section class="zp-safe-recovery" aria-label="Další bezpečný krok"><h3>Když nyní nelze vybrat pomůcku</h3><p>' +
        escapeHtml(safeRecovery.reason) + '</p><a class="zp-link-btn" href="' +
        escapeHtml(safeRecovery.href) + '">' + escapeHtml(safeRecovery.action) + '</a></section>'
      : "";

    // The shared engine has already checked the practical safety prerequisites.
    // Only its candidate acquisition paths can reach these non-commercial pages.
    // These links never unlock an individual product, rental or merchant offer.
    const next = getMobilityNextSteps(output);
    const acquisition = next.items.length
      ? `<section class="zp-acquisition-summary" aria-label="Možnosti pořízení chodítka">
          <h3>Jak pokračovat: půjčit, nebo prověřit úhradu?</h3>
          <p>Nejdřív ověřte typ a parametry konkrétní pomůcky. Výpočet půjčovného ani informace o pojišťovně nejsou potvrzením vhodnosti či nároku.</p>
          <div>${next.items.map((item) => `
            <article>
              <h4>${escapeHtml(item.label)}</h4>
              <p>${escapeHtml(item.reason)}</p>
              <a class="zp-link-btn" href="${escapeHtml(item.href)}">${escapeHtml(item.action)}</a>
            </article>
          `).join("")}</div>
        </section>`
      : "";

    result.innerHTML = `
      ${statusLabel(output.status, output.missing) ? `<p class="zp-result-status">${escapeHtml(statusLabel(output.status, output.missing))}</p>` : ""}
      <h2>${escapeHtml(output.headline)}</h2>
      <div class="zp-advisor-next"><strong>Co udělat dál</strong><p>${escapeHtml(output.nextStep)}</p></div>
      ${quickGuideMarkup}
      ${output.status === "candidate" && products.length ? '<p class="zp-mobility-result-jump"><a class="zp-link-btn" href="#zp-mobility-models">Přejít na model a jeho kontroly</a> <button type="button" class="zp-advisor-back" data-zp-mobility-edit-top="1" data-zp-edit-focus="start">Upravit úvodní odpovědi</button></p>' : ""}
      ${recommendations}
      ${renderProducts(products, fitOptions, duration)}
      ${acquisition}
      ${renderAcquisitionEvidence(ids, duration)}
      ${environmentGuide}
      ${safeRecoveryMarkup}
      ${output.status === "candidate"
        ? '<p class="zp-result-edit"><button type="button" class="zp-link-btn" data-zp-edit-answers="1" data-zp-edit-focus="start">Upravit odpovědi a přepočítat výsledek</button></p>'
        : '<p class="zp-result-edit"><button type="button" class="zp-link-btn" data-zp-edit-answers="1">Upravit odpovědi</button></p>'}
      ${output.disclaimer ? `<p class="zp-disclaimer">${escapeHtml(output.disclaimer)}</p>` : ""}
    `;

    result.querySelectorAll("[data-zp-merchant-link], [data-zp-mobility-rental-link]").forEach((link) => {
      link.addEventListener("click", () => {
        track("product_click");
        track("merchant_click");
      }, { once: true });
    });

    result.hidden = false;
    const hasModel = output.status === "candidate" && products.length > 0;
    setNeedsOpen(!hasModel);
    syncJourney(hasModel ? 2 : 1, hasModel
      ? "Nyní ověřte konkrétní model. Nabídky jsou dosud uzamčené."
      : "Výsledek je níže. Pokud nelze bezpečně vybrat model, postupujte podle dalšího doporučeného kroku.");
    result.focus();
  });
}
