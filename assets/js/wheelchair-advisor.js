// ZP_RELEASE_0_8_263
import { recommendWheelchair } from "../../src/wheelchair/engine.js";
import { getWheelchairProducts } from "../../src/wheelchair/catalog.js";
import { previewWheelchair } from "../../src/decision/product-preview.js";
import { merchantOfferPresentation } from "../../src/evidence/freshness.js";

const form = document.querySelector("#zp-wheelchair-advisor");
const result = document.querySelector("#zp-wheelchair-result");
const submitButton = document.querySelector("#zp-wheelchair-submit");
const errorBox = document.querySelector("#zp-wheelchair-errors");
const candidateNote = document.querySelector("#zp-wheelchair-candidate-note");
const runtime = window.ZaPraziRuntime || { affiliateMap: {} };
const affiliateMap = runtime.affiliateMap || {};
let builderStarted = false;

const track = (eventName) => {
  window.dispatchEvent(new CustomEvent("zaprazi:analytics", { detail: { event: eventName } }));
};

const escapeHtml = (value) => String(value ?? "")
  .replaceAll("&", "&amp;")
  .replaceAll("<", "&lt;")
  .replaceAll(">", "&gt;")
  .replaceAll('"', "&quot;")
  .replaceAll("'", "&#039;");

if (form && result && submitButton && errorBox && candidateNote) {

  // A result belongs to the exact answers used to produce it.
  // Hide and remove any previous outbound offer as soon as an answer changes.
  form.addEventListener("change", () => {
    result.hidden = true;
    result.innerHTML = "";
  });

  const preview = document.querySelector("#zp-wheelchair-preview");
  const fitStage = document.querySelector("#zp-wheelchair-fit-stage");
  let previewReady = false;
  const needsStage = document.querySelector("#zp-wheelchair-needs-stage");
  const steps = document.querySelector("#zp-wheelchair-steps");
  const backButton = document.querySelector("#zp-wheelchair-back");
  const progress = document.querySelector("#zp-wheelchair-progress");
  const fitFields = ["seatWidthVariant","seatFit","widthFit","wheelType","loadFit","brakeFit","routeFit"];
  if (preview && fitStage) {
    for (const name of fitFields) {
      const fieldset = form.querySelector(`[data-zp-product-fit][data-zp-wheelchair-required="${name}"]`);
      if (fieldset) fitStage.appendChild(fieldset);
    }
  }

  const checkedValue = (name, fallback = null) =>
    form.querySelector(`input[name="${name}"]:checked`)?.value ?? fallback;

  // This is relevant only for P3641, not the Basic companion or powered chair.
  const updateVariantQuestions = () => {
    const propulsion = checkedValue("propulsion", "unknown");
    const manual = ["self_manual", "mixed_manual"].includes(propulsion);
    const mechanical = manual || propulsion === "companion";
    for (const name of ["seatWidthVariant", "wheelType", "brakeFit", "routeFit"]) {
      const group = form.querySelector(`[data-zp-product-fit][data-zp-wheelchair-required="${name}"]`);
      if (!group) continue;
      const show = name === "brakeFit" ? mechanical : name === "routeFit" ? propulsion === "powered" : manual;
      group.hidden = !show;
      if (!show) group.querySelectorAll("input").forEach(input => { input.checked = false; });
    }
  };

  const candidateSummary = (propulsion) => ({
    companion: "Basic: sed 48 cm, celková šířka 65 cm, nosnost 100 kg, hmotnost 18,4 kg.",
    self_manual: "Odlehčený vozík: sed 48 cm → celková šířka 68 cm; sed 51 cm → šířka 70 cm. Nosnost 125/136 kg podle kol.",
    mixed_manual: "Odlehčený vozík: sed 48 cm → šířka 68 cm, sed 51 cm → šířka 70 cm. Hnací obruče a brzdy pro doprovod.",
    powered: "Elektrický vozík: sed 46 cm, celková šířka 63 cm, nosnost 135 kg, hmotnost s baterií 62 kg, poloměr otáčení 86,5 cm, bezpečný sklon dle výrobce 6°, překážka do 5 cm.",
    unknown: "Nejdřív vyberte, kdo má vozík běžně pohánět."
  }[propulsion] || "Nejdřív vyberte, kdo má vozík běžně pohánět.");

  const updateConditional = () => {
    const propulsion = checkedValue("propulsion", "unknown");
    const powered = propulsion === "powered";
    const manual = ["self_manual", "mixed_manual"].includes(propulsion);

    for (const [condition, visible] of [["powered", powered], ["manual", manual]]) {
      form.querySelectorAll(`[data-zp-wheelchair-conditional='${condition}']`).forEach((fieldset) => {
        fieldset.hidden = !visible;
        if (!visible) {
          fieldset.querySelectorAll("input").forEach((input) => {
            input.checked = false;
            input.required = false;
          });
          fieldset.classList.remove("is-error");
          fieldset.removeAttribute("aria-invalid");
        }
      });
    }
  };

  const updateCandidateNote = () => {
    candidateNote.innerHTML = `<strong>${escapeHtml(candidateSummary(checkedValue("propulsion", "unknown")))}</strong><p>Nosnost a šířku sedu ověřte mimo poradce; přesnou hmotnost člověka sem nezadávejte.</p>`;
  };

  const resolveOffer = (offer) => {
    const configured = offer.affiliateKey ? affiliateMap[offer.affiliateKey] : null;
    const affiliateUrl = typeof configured === "string" && configured.startsWith("https://") ? configured : null;
    return { ...offer, resolvedUrl: affiliateUrl || offer.url, isAffiliate: Boolean(affiliateUrl) };
  };

  const factsFor = (product) => {
    const f = product.facts || {};
    return [
      f.seatWidthCm ? `šířka sedu: ${f.seatWidthCm} cm` : null,
      f.totalWidthCm ? `celková šířka: ${f.totalWidthCm} cm` : null,
      f.outerSizeCm ? `celkové rozměry: ${f.outerSizeCm} cm` : null,
      f.maxUserWeightKg ? `nosnost: ${f.maxUserWeightKg}${typeof f.maxUserWeightKg === "number" ? " kg" : ""}` : null,
      f.chairWeightKg ? `hmotnost vozíku: ${f.chairWeightKg} kg` : null,
      f.chairWeightWithBatteryKg ? `hmotnost s baterií: ${f.chairWeightWithBatteryKg} kg` : null,
      f.maxSpeedKmh ? `max. rychlost: ${f.maxSpeedKmh} km/h` : null,
      f.turningRadiusCm ? `poloměr otáčení: ${f.turningRadiusCm} cm` : null,
      f.safeSlopeDeg ? `bezpečný sklon podle výrobce: ${f.safeSlopeDeg}°` : null,
      f.obstacleHeightCm ? `uváděná překonatelná překážka: ${f.obstacleHeightCm} cm` : null
    ].filter(Boolean).map((item) => `<li>${escapeHtml(item)}</li>`).join("");
  };

  const renderProducts = (products, recommendations = []) => {
    if (!products.length) return "";
    return `
      <section class="zp-product-section">
        <h3>Konkrétní model k porovnání</h3>
        <div class="zp-product-grid">
          ${products.map((product) => {
            const offer = resolveOffer(product.offers[0]);
            const offerFreshness = merchantOfferPresentation(offer.checkedAt);
            // The decision engine already identifies the selected P3641
            // configuration. Reuse its verified parameters instead of showing
            // BOTH available capacities/sizes in the final merchant card.
            const selected = product.id === "unizdrav-p3641"
              ? recommendations.find((item) => item.productCandidateIds?.includes(product.id))
              : null;
            const facts = selected
              ? selected.parameters.slice(0, 5).map((item) => `<li>${escapeHtml(item)}</li>`).join("")
              : factsFor(product);
            const notes = selected ? [
              "Při objednávce ověřte u prodejce právě uvedenou šířku sedu, celkovou šířku, druh kol a nosnost. Nezaměňujte varianty.",
              "Zkontrolujte stupačky, možnost složení a bezpečné zajištění parkovacích brzd před přesedáním."
            ] : product.selectionNotes;
            return `
              <article class="zp-product-card">
                <h4>${escapeHtml(product.name)}</h4>
                ${selected ? '<p class="zp-muted-copy">Zvolená varianta sedu a kol — u prodejce ověřte přesně stejné provedení. Jiné provedení může mít odlišnou šířku a nosnost.</p>' : ""}
                <ul class="zp-facts">${facts}</ul>
                <details><summary>Co ještě ověřit</summary><ul>${notes.map((note) => `<li>${escapeHtml(note)}</li>`).join("")}</ul></details>
                <details class="zp-sources"><summary>Zdroje a datum ověření</summary><ul>${product.evidence.map((source) => `<li><a href="${escapeHtml(source.url)}" target="_blank" rel="noopener">Ověřit zdroj</a> <small>ověřeno ${escapeHtml(source.checkedAt)}</small></li>`).join("")}</ul></details>
                <div class="zp-offer"><small class="zp-affiliate-policy">Výběr produktu se neřídí výší provize.</small>
                  <strong>${escapeHtml(offer.merchantName)}</strong>
                  ${offerFreshness.showDatedPrice && Number.isSafeInteger(offer.priceSnapshotKc) && offer.priceSnapshotKc > 0 && ["in_stock", "on_the_way"].includes(offer.availabilitySnapshot) ? `<p class="zp-muted-copy" data-zp-merchant-snapshot="1"><strong>${escapeHtml(new Intl.NumberFormat("cs-CZ").format(offer.priceSnapshotKc))} Kč</strong> · katalogový snímek ${escapeHtml(offer.checkedAt.split("-").reverse().map(Number).join(". "))}. ${offer.availabilitySnapshot === "on_the_way" ? "Prodejce tehdy uváděl zboží na cestě; termín není potvrzen." : "Prodejce tehdy uváděl skladem."} Aktuální cenu, dostupnost a úplné náklady ověřte u prodejce.</p>` : ""}
                  ${offerFreshness.message ? `<p class="zp-stale-evidence" data-zp-offer-freshness="${offerFreshness.status}">${escapeHtml(offerFreshness.message)}</p>` : ""}
                  <a class="zp-link-btn" data-zp-wheelchair-merchant-link="1" href="${escapeHtml(offer.resolvedUrl)}" target="_blank" rel="${offer.isAffiliate ? "noopener nofollow sponsored" : "noopener nofollow"}">${offer.isAffiliate ? "Zobrazit cenu a dostupnost" : "Zobrazit produkt a dostupnost"}</a>
                  ${offer.isAffiliate ? '<small class="zp-affiliate-label">Partnerský odkaz</small>' : ""}
                </div>
              </article>
            `;
          }).join("")}
        </div>
      </section>
    `;
  };

  const renderAcquisition = (items = []) => `
    <section class="zp-acquisition-summary">
      <h3>Jak vozík získat</h3>
      <div>
        ${items.map((item) => `
          <article>
            <h4>${escapeHtml(item.label)}</h4>
            <p>${escapeHtml(item.reason)}</p>
            ${item.id === "check_insurer" || item.id === "check_insurer_or_specialist" ? '<p><a class="zp-text-link" href="https://www.vzp.cz/poskytovatele/informace-pro-praxi/poradna/ziskani-invalidniho-voziku-a-mozne-chyby-pri-zpracovani-zadosti-o-nej" target="_blank" rel="noopener">Jak VZP popisuje získání vozíku</a></p>' : ""}
          </article>
        `).join("")}
      </div>
    </section>
  `;

  const readAnswers = () => ({
    propulsion: checkedValue("propulsion", "unknown"),
    transferAbility: checkedValue("transferAbility", "unknown"),
    seatFit: checkedValue("seatFit", "unknown"),
    widthFit: checkedValue("widthFit", "unknown"),
    loadFit: checkedValue("loadFit", "unknown"),
    brakeFit: checkedValue("brakeFit", "unknown"),
    routeFit: checkedValue("routeFit", "unknown"),
    wheelType: checkedValue("wheelType", "unknown"),
    seatWidthVariant: checkedValue("seatWidthVariant", "unknown"),
    manualControlSafe: checkedValue("manualControlSafe", "unknown"),
    joystickSafe: checkedValue("joystickSafe", "unknown"),
    chargingReady: checkedValue("chargingReady", "unknown"),
    duration: checkedValue("duration", "unknown")
  });

  const renderUnverifiedProduct = (product) => `
    <article class="zp-product-card">
      <p class="zp-result-status">Pouze předběžný kandidát – vhodnost není potvrzena</p>
      <h4>${escapeHtml(product.name)}</h4>
      <ul class="zp-facts">${factsFor(product)}</ul>
      <details><summary>Co ještě ověřit</summary><ul>${product.selectionNotes.map(note=>`<li>${escapeHtml(note)}</li>`).join("")}</ul></details>
      <p class="zp-muted-copy">Zdroje technických údajů: ${product.evidence.map(e=>escapeHtml(e.checkedAt)).join(", ")}. Nejde o ověření individuální vhodnosti.</p>
    </article>
  `;

  // Presentation only: the existing decision engine still checks all real answers.
  const syncJourney = (step = previewReady ? 2 : 1) => {
    if (needsStage) needsStage.hidden = previewReady;
    if (steps) {
      steps.hidden = false;
      steps.querySelectorAll("[data-zp-journey-step]").forEach((item) => {
        if (Number(item.dataset.zpJourneyStep) === step) item.setAttribute("aria-current", "step");
        else item.removeAttribute("aria-current");
      });
    }
    if (backButton) backButton.hidden = !previewReady;
    if (progress) {
      const groups = visibleRequiredGroups();
      const answered = groups.filter(group => checkedValue(group.dataset.zpWheelchairRequired)).length;
      const message = step === 3 ? "Výsledek je zobrazen níže. Změna odpovědí jej zruší."
        : (step === 2 ? "Technické kontroly: " : "Úvodní otázky: ") + answered + " z " + groups.length + " zodpovězeno. Odpověď není potvrzením vhodnosti.";
      if (progress.textContent !== message) progress.textContent = message;
      progress.hidden = false;
    }
  };

  const resetPreview = () => {
    previewReady = false;
    preview.hidden = true;
    preview.innerHTML = "";
    fitStage.hidden = true;
    result.hidden = true;
    result.innerHTML = "";
    submitButton.textContent = "1. Ukázat možný výrobek";
    fitStage.querySelectorAll('input[type="radio"]').forEach(input => { input.checked = false; });
    for (const name of fitFields) {
      const group = form.querySelector(`[data-zp-product-fit][data-zp-wheelchair-required="${name}"]`);
      group?.classList.remove("is-error");
      group?.removeAttribute("aria-invalid");
    }
    errorBox.hidden = true;
    errorBox.textContent = "";
    syncJourney(1);
  };

    const renderResultActions = (canEditFit) => `
    <div class="zp-advisor-result-actions" aria-label="Upravit výsledek">
      ${canEditFit ? '<button type="button" class="zp-advisor-back" data-zp-result-edit="fit" aria-controls="zp-wheelchair-fit-stage">Upravit technické kontroly</button>' : ""}
      <button type="button" class="zp-advisor-back" data-zp-result-edit="needs" aria-controls="zp-wheelchair-needs-stage">Změnit úvodní odpovědi</button>
    </div>`;

  const wireResultActions = () => {
    result.querySelectorAll("[data-zp-result-edit]").forEach(button => {
      button.addEventListener("click", () => {
        if (button.dataset.zpResultEdit === "fit" && previewReady) {
          result.hidden = true;
          result.innerHTML = "";
          syncJourney(2);
          fitStage.focus();
        } else {
          resetPreview();
          needsStage?.focus();
        }
      });
    });
  };

  const displayBlocked = (outcome) => {
    previewReady = false;
    preview.hidden = true;
    fitStage.hidden = true;
    result.innerHTML = `<h2>${escapeHtml(outcome.headline)}</h2><p>${escapeHtml(outcome.nextStep)}</p><p class="zp-disclaimer">V této situaci nedoporučujeme konkrétní výrobek bez dalšího ověření.</p>${renderResultActions(false)}`;
    wireResultActions();
    result.hidden = false;
    syncJourney(3);
    result.focus();
  };

  const visibleRequiredGroups = () =>
    [...form.querySelectorAll("[data-zp-wheelchair-required]")].filter((fieldset) => !fieldset.hidden && !fieldset.closest('[hidden]'));

  const validate = () => {
    const missing = visibleRequiredGroups().filter((fieldset) => !checkedValue(fieldset.dataset.zpWheelchairRequired));

    visibleRequiredGroups().forEach((fieldset) => {
      const invalid = !checkedValue(fieldset.dataset.zpWheelchairRequired);
      fieldset.classList.toggle("is-error", invalid);
      if (invalid) fieldset.setAttribute("aria-invalid", "true");
      else fieldset.removeAttribute("aria-invalid");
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
    missing[0].setAttribute("tabindex", "-1");
    missing[0].focus();
    return false;
  };

  updateConditional();
  updateCandidateNote();
  syncJourney(1);
  backButton?.addEventListener("click", () => {
    resetPreview();
    needsStage?.focus();
  });

  form.addEventListener("change", (event) => {
    if (previewReady && !event.target?.closest?.("#zp-wheelchair-fit-stage")) resetPreview();
    // A different seat size also changes total width (48/68 vs 51/70 cm).
    // Both real-world confirmations belong to the *selected* seat construction.
    if (event.target?.name === "seatWidthVariant") {
      for (const name of ["seatFit", "widthFit", "brakeFit"]) {
        const group = form.querySelector(`[data-zp-product-fit][data-zp-wheelchair-required="${name}"]`);
        group?.querySelectorAll("input").forEach(input => { input.checked = false; });
        group?.classList?.remove("is-error");
        group?.removeAttribute?.("aria-invalid");
      }
    }
    // Selecting a new 125kg/136kg construction invalidates any older approval.
    if (event.target?.name === "wheelType") {
      // Different wheel construction requires a new capacity and brake check.
      for (const name of ["loadFit", "brakeFit"]) {
        const group = form.querySelector(`[data-zp-product-fit][data-zp-wheelchair-required="${name}"]`);
        group?.querySelectorAll("input").forEach(input => { input.checked = false; });
        group?.classList?.remove("is-error");
        group?.removeAttribute?.("aria-invalid");
      }
    }
    if (event.target?.name === "propulsion") {
      updateConditional();
      updateCandidateNote();
    }

    const group = event.target?.closest?.("[data-zp-wheelchair-required]");
    if (group && checkedValue(group.dataset.zpWheelchairRequired)) {
      group.classList.remove("is-error");
      group.removeAttribute("aria-invalid");
    }

    syncJourney();
    if (!builderStarted) {
      builderStarted = true;
      track("builder_start");
    }
  });

  submitButton.addEventListener("click", () => {
    if (!preview || !fitStage || !validate()) return;

    if (!previewReady) {
      const upcoming = previewWheelchair(readAnswers());
      if (upcoming.status !== "unverified_preview") {
        displayBlocked(upcoming);
        return;
      }
      const products = getWheelchairProducts(upcoming.productCandidateIds);
      if (!products.length) {
        displayBlocked({
          headline: "Nemáme ověřený výrobek pro tuto situaci.",
          nextStep: "Vyberte jiný způsob použití nebo vyhledejte odborné posouzení."
        });
        return;
      }
      // Preview contains no shop URLs: no actual fit confirmed yet.
      preview.innerHTML = `
        <h2>1. Možné vozíky k ověření</h2>
        <p>Zkontrolujte následující skutečné parametry výrobku. Jeho vhodnost ještě nebyla potvrzena.</p>
        <div class="zp-product-grid">${products.map(renderUnverifiedProduct).join("")}</div>
        <p class="zp-disclaimer">Nákupní odkazy se objeví až po skutečném ověření parametrů v druhém kroku.</p>
      `;
      previewReady = true;
      updateVariantQuestions();
      preview.hidden = false;
      fitStage.hidden = false;
      result.hidden = true;
      submitButton.textContent = "2. Vyhodnotit parametry";
      syncJourney(2);
      preview.focus();
      return;
    }

    const output = recommendWheelchair(readAnswers());

    const recommendations = output.recommendations.map((item) => `
      <article>
        <h3>${escapeHtml(item.label)}</h3>
        <p>${escapeHtml(item.reason)}</p>
        <h4>Co ověřit před rozhodnutím</h4>
        <ul>${item.parameters.map((parameter) => `<li>${escapeHtml(parameter)}</li>`).join("")}</ul>
      </article>
    `).join("");

    const ids = output.recommendations.flatMap((item) => item.productCandidateIds ?? []);
    const products = getWheelchairProducts(ids);

    if (!["needs_more_info", "invalid_input"].includes(output.status)) track("builder_complete");
    if (output.recommendations.length) track("recommendation_view");

    result.innerHTML = `
      <p class="zp-result-status">3. Výsledek podle vašich odpovědí</p>
      <h2>${escapeHtml(output.headline)}</h2>
      <div class="zp-advisor-next"><strong>Co udělat dál</strong><p>${escapeHtml(output.nextStep)}</p></div>
      ${recommendations}
      ${renderProducts(products, output.recommendations)}
      ${output.acquisition?.length ? renderAcquisition(output.acquisition) : ""}
      ${output.status === "candidate" && products.length ? `
        <section class="zp-acquisition-summary" aria-label="Porovnání před pořízením vozíku">
          <h3>Srovnejte kompletní řešení před rozhodnutím</h3>
          <p>Rozměry, přesná varianta a způsob přepravy jsou stejně důležité jako cena. Jiný model vyžaduje nové ověření vhodnosti.</p>
          <p><a class="zp-text-link" href="/invalidni-vozik/#srovnani-invalidnich-voziku" target="_blank" rel="noopener noreferrer">Srovnání tří konkrétních vozíků</a> · <a class="zp-text-link" href="/invalidni-vozik-na-pojistovnu/#pujcovny-invalidnich-voziku" target="_blank" rel="noopener noreferrer">Půjčovny, kontakty a náklady</a></p>
        </section>` : ""}
      ${output.disclaimer ? `<p class="zp-disclaimer">${escapeHtml(output.disclaimer)}</p>` : ""}
      ${renderResultActions(true)}
    `;

    result.querySelectorAll("[data-zp-wheelchair-merchant-link]").forEach((link) => {
      link.addEventListener("click", () => {
        track("product_click");
        track("merchant_click");
      }, { once: true });
    });

    wireResultActions();
    result.hidden = false;
    syncJourney(3);
    result.focus();
  });
}
