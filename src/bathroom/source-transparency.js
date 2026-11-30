// ZP_RELEASE_0_8_261
import { EVIDENCE_FRESHNESS_DAYS, evidenceFreshness } from "../evidence/freshness.js";
/**
 * Public source provenance for a product already accepted by the decision
 * engine. Evidence is not an additional shop or affiliate navigation path.
 * Merchant/product-store sources are shown as plain text, while independent
 * instructions and manufacturer documentation can be opened safely.
 *
 * "Checked" means evidence was reviewed on that date; it never proves a
 * current price, stock availability, patient fit or reimbursement.
 */
const sourceLabels=Object.freeze({
  merchant_product_page:"Produktový list prodejce",
  approved_merchant_product_page:"Produktový list prodejce",
  manufacturer_product_page:"Technické informace výrobce",
  manufacturer_manual:"Návod výrobce",
  independent_setup_guidance:"Nezávislý návod k používání",
  independent_use_case_guidance:"Nezávislé vysvětlení použití",
  independent_installation_guidance:"Nezávislé pokyny k upevnění",
  independent_bathing_guidance:"Nezávislé rady ke koupání",
  independent_transfer_guidance:"Nezávislé pokyny k přesunu"
});

const safeSourceUrl=(value)=>{
  try{
    const url=new URL(value);
    return url.protocol==="https:" && !url.username && !url.password ? url.href : null;
  }catch{return null;}
};

const dateLabel=(value)=>{
  const date=String(value||"");
  const m=/^(\d{4})-(\d{2})-(\d{2})$/.exec(date);
  if(!m)return "datum nezjištěno";
  const d=new Date(date+"T12:00:00.000Z");
  if(Number.isNaN(d.getTime())||d.toISOString().slice(0,10)!==date)return "datum nezjištěno";
  return "podklad zkontrolován "+Number(m[3])+". "+Number(m[2])+". "+m[1];
};

export function renderBathroomProductEvidence(product,escapeHtml){
  if(typeof escapeHtml!=="function")throw new Error("HTML escaping is required");
  if(!Array.isArray(product?.evidence)||!product.evidence.length)return "";
  const entries=product.evidence.map(item=>{
    const label=sourceLabels[item?.type]||"Doplňující zdroj";
    const checked=dateLabel(item?.checkedAt);
    const src=safeSourceUrl(item?.url);
    const isCommerce=/merchant_product_page/.test(item?.type||"");
    const isTrustedDocument=/^(independent_|manufacturer_)/.test(item?.type||"");
    const text=escapeHtml(label);
    // Never create a second merchant link under "technical sources".
    const main=src&&isTrustedDocument&&!isCommerce
      ? '<a href="'+escapeHtml(src)+'" target="_blank" rel="noopener noreferrer">'+text+'</a>'
      : text;
    return "<li>"+main+" <small>("+escapeHtml(checked)+")</small></li>";
  }).join("");
  return '<details class="zp-sources"><summary>Odkud máme parametry výrobku?</summary>'+
    '<p class="zp-muted-copy">Zdroje byly zkontrolovány v uvedených dnech. Nejde o dnešní potvrzení ceny, skladové dostupnosti ani vhodnosti pro konkrétního člověka.</p>'+
    '<ul>'+entries+'</ul></details>';
}

/**
 * Merchant offer evidence expires much sooner than stable technical dimensions.
 * Keep the safe product suggestion and its outbound link available, but never
 * imply that a dated merchant observation confirms today's price or stock.
 */
export function renderBathroomOfferFreshness(offer, escapeHtml, now = new Date()) {
  if (typeof escapeHtml !== "function") throw new Error("HTML escaping is required");
  const { status } = evidenceFreshness(offer?.checkedAt, EVIDENCE_FRESHNESS_DAYS.merchantOffer, now);
  if (status === "fresh") {
    if (!Number.isSafeInteger(offer?.priceSnapshotKc) || offer.priceSnapshotKc <= 0 ||
        !["in_stock", "on_the_way"].includes(offer.availabilitySnapshot)) return "";
    const price = new Intl.NumberFormat("cs-CZ").format(offer.priceSnapshotKc);
    const date = offer.checkedAt.split("-").reverse().map(Number).join(". ");
    const availability = offer.availabilitySnapshot === "on_the_way"
      ? "Prodejce tehdy uváděl zboží na cestě; termín není potvrzen."
      : "Prodejce tehdy uváděl skladem.";
    return `<p class="zp-muted-copy" data-zp-merchant-snapshot="1"><strong>${escapeHtml(price)} Kč</strong> · katalogový snímek ${escapeHtml(date)}. ${escapeHtml(availability)} Aktuální cenu, dostupnost a úplné náklady ověřte u prodejce.</p>`;
  }
  const message = status === "stale"
    ? `Obchodní nabídka nebyla v posledních ${EVIDENCE_FRESHNESS_DAYS.merchantOffer} dnech znovu ověřena (${dateLabel(offer.checkedAt)}).`
    : "Datum poslední kontroly obchodní nabídky není spolehlivě doloženo.";
  return `<p class="zp-stale-evidence" data-zp-bath-offer-freshness="${status}">${escapeHtml(message)} Před nákupem ověřte přesnou variantu, cenu a dostupnost přímo u prodejce.</p>`;
}
