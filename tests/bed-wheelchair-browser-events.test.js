import test from "node:test";
import assert from "node:assert/strict";
import fs from "node:fs";
import vm from "node:vm";
import { recommendAdjustableBed } from "../src/bed/engine.js";
import { getAdjustableBedProducts } from "../src/bed/catalog.js";
import { recommendWheelchair } from "../src/wheelchair/engine.js";
import { getWheelchairProducts } from "../src/wheelchair/catalog.js";
import { previewAdjustableBed, previewWheelchair } from "../src/decision/product-preview.js";
import { merchantOfferPresentation } from "../src/evidence/freshness.js";

function create(kind, now = "2026-11-29T12:00:00Z") {
  const prefix=kind==="bed"?"bed":"wheelchair";
  const isWheelchair=kind==="wheelchair";
  const requiredAttr=isWheelchair?"zpWheelchairRequired":"zpBedRequired";
  const attr=isWheelchair?"data-zp-wheelchair-required":"data-zp-bed-required";
  const fitFields=isWheelchair?["seatWidthVariant","seatFit","widthFit","wheelType","loadFit","brakeFit","routeFit"]:["loadFit","spaceFit","userCapacityVerified"];
  const names=isWheelchair?["propulsion","transferAbility","manualControlSafe",...fitFields,"joystickSafe","chargingReady","duration"]:
    ["primaryNeed","transferAbility",...fitFields,"duration"];
  const inputs=new Map(),fields=new Map(),listeners={};
  const stage={
    hidden:true,
    appendChild(group){group.parent=this;},
    querySelectorAll(selector){return selector==='input[type="radio"]'?[...inputs.values()].filter(x=>x.group.parent===this):[];}
  };
  const preview={hidden:true,innerHTML:"",focus(){}};
  const result={hidden:true,innerHTML:"",focus(){},querySelectorAll(){return [];}};
  const candidateNote={innerHTML:""};
  const errorBox={hidden:true,textContent:""};
  const submitButton={
    textContent:"1. Ukázat možný výrobek",
    handlers:[],
    addEventListener(name,fn){assert.equal(name,"click");this.handlers.push(fn);},
    click(){for(const fn of this.handlers) fn();}
  };
  for(const name of names){
    const group={
      parent:null,hidden:isWheelchair ? ["manualControlSafe","joystickSafe","chargingReady","wheelType","seatWidthVariant","brakeFit","routeFit"].includes(name) : name==="userCapacityVerified",
      dataset:{[requiredAttr]:name},attributes:{},
      classList:{toggle(){},remove(){},add(){}},
      closest(selector){return selector==='[hidden]' && (this.hidden || this.parent?.hidden)?(this.hidden?this:stage):null;},
      setAttribute(k,v){this.attributes[k]=v;},
      removeAttribute(k){delete this.attributes[k];},
      querySelectorAll(selector){return selector==="input"?[inputs.get(name)]:[];},
      focus(){}
    };
    const input={
      name,value:"unknown",required:false,checked:false,group,
      closest(selector){
        if(selector==="["+attr+"]")return group;
        if(selector==="#zp-"+prefix+"-fit-stage"&&group.parent===stage)return stage;
        return null;
      }
    };
    fields.set(name,group);
    inputs.set(name,input);
  }
  const defaults=isWheelchair?{propulsion:"companion",transferAbility:"independent",duration:"unknown"}:
    {primaryNeed:"home_positioning",transferAbility:"independent",duration:"unknown"};
  for(const [name,v] of Object.entries(defaults)) {inputs.get(name).value=v;inputs.get(name).checked=true;}
  const form={
    addEventListener(kind,fn){(listeners[kind] ||= []).push(fn);},
    querySelector(selector){
      const match=selector.match(/^input\[name="([^"]+)"\](?::checked)?$/);
      if(match){const input=inputs.get(match[1]);return input && (!selector.endsWith(":checked")||input.checked)?input:null;}
      const field=selector.match(/^\[data-zp-product-fit\]\[data-zp-(?:bed|wheelchair)-required="([^"]+)"\]$/);
      return field?fields.get(field[1]):null;
    },
    querySelectorAll(selector){
      if(selector==="["+attr+"]")return [...fields.values()].filter(g=>g.dataset[requiredAttr]);
      if(selector==="[data-zp-wheelchair-conditional='powered']")return [fields.get("joystickSafe"),fields.get("chargingReady")].filter(Boolean);
      if(selector==="[data-zp-wheelchair-conditional='manual']")return [fields.get("manualControlSafe")].filter(Boolean);
      throw Error("Unexpected form selector "+selector);
    },
    change(name,value){
      const input=inputs.get(name);assert.ok(input,"Unknown field "+name);
      input.value=value;input.checked=true;
      for(const fn of listeners.change||[]) fn({target:input});
    }
  };
  let emitted=[];
  const globals={
    document:{querySelector(selector){
      return {
        ["#zp-"+prefix+"-advisor"]:form,
        ["#zp-"+prefix+"-result"]:result,
        ["#zp-"+prefix+"-submit"]:submitButton,
        ["#zp-"+prefix+"-errors"]:errorBox,
        ["#zp-"+prefix+"-candidate-note"]:candidateNote,
        ["#zp-"+prefix+"-preview"]:preview,
        ["#zp-"+prefix+"-fit-stage"]:stage
      }[selector]||null;
    }},
    window:{ZaPraziRuntime:{affiliateMap:{}},dispatchEvent(evt){emitted.push(evt.detail?.event);}},
    CustomEvent:class{constructor(type,opts){this.detail=opts.detail;}},
    recommendAdjustableBed,getAdjustableBedProducts,previewAdjustableBed,
    recommendWheelchair,getWheelchairProducts,previewWheelchair,
    merchantOfferPresentation:(checkedAt)=>merchantOfferPresentation(checkedAt,new Date(now))
  };
  const filename="assets/js/"+kind+"-advisor.js";
  const script=fs.readFileSync(new URL("../"+filename,import.meta.url),"utf8")
    .replace(/^import .*;\s*$/gm,"");
  vm.runInNewContext(script,globals,{filename,timeout:1500});
  return {form,preview,stage,result,submitButton,inputs,fields,errorBox,candidateNote,emitted,fitFields};
}

for(const kind of ["bed","wheelchair"]){
  test(kind+" displays stale merchant evidence only after actual fit completion",()=>{
    const h=create(kind,"2026-12-30T12:00:00Z");
    h.submitButton.click();
    assert.doesNotMatch(h.preview.innerHTML,/data-zp-offer-freshness|merchant-link|data-zp-merchant-snapshot/);
    for(const name of h.fitFields)
      h.form.change(name,name==="wheelType"?"pneumatic":name==="seatWidthVariant"?"48":"yes");
    h.submitButton.click();
    assert.match(h.result.innerHTML,/data-zp-offer-freshness="stale"/);
    assert.match(h.result.innerHTML,/30 dnech znovu ověřena/);
    assert.match(h.result.innerHTML,/data-zp-.*merchant-link/);
    assert.doesNotMatch(h.result.innerHTML,/data-zp-merchant-snapshot/);
    const early=create(kind,"2026-11-29T12:00:00Z");
    early.submitButton.click();
    for(const name of early.fitFields)
      early.form.change(name,name==="wheelType"?"pneumatic":name==="seatWidthVariant"?"48":"yes");
    early.submitButton.click();
    assert.doesNotMatch(early.result.innerHTML,/data-zp-offer-freshness/);
    assert.match(early.result.innerHTML,/data-zp-merchant-snapshot="1"/);
    assert.match(early.result.innerHTML,kind==="bed"?/20\s441 Kč/:/3\s610 Kč/);
    assert.match(early.result.innerHTML,/29\. 11\. 2026/);
    assert.match(early.result.innerHTML,/Prodejce tehdy uváděl skladem/);
  });
  test(kind+" first click reveals actual model, not merchant link",()=>{
    const h=create(kind);
    assert.equal(h.stage.hidden,true);
    for(const name of h.fitFields)assert.equal(h.fields.get(name).parent,h.stage);
    h.submitButton.click();
    assert.equal(h.stage.hidden,false);
    assert.equal(h.preview.hidden,false);
    assert.match(h.preview.innerHTML,kind==="bed"?/P2777/:/P4384/);
    assert.match(h.preview.innerHTML,/kg/);
    assert.doesNotMatch(h.preview.innerHTML,/href=|merchant-link|sponsored/);
    assert.equal(h.result.hidden,true);
    assert.deepEqual(h.emitted,[]);
  });

  test(kind+" cannot offer without real model-specific confirmations",()=>{
    const h=create(kind);
    h.submitButton.click();
    h.submitButton.click();
    assert.equal(h.errorBox.hidden,false,"missing fit input must be visible as error");
    assert.equal(h.result.hidden,true);
    for(const name of h.fitFields)h.form.change(name,"unknown");
    h.submitButton.click();
    assert.equal(h.result.hidden,false);
    assert.doesNotMatch(h.result.innerHTML,/href=.*(?:dpbolvw|anrdoezrs|tkqlhce|unizdrav)/);
    assert.doesNotMatch(h.result.innerHTML,/data-zp-.*merchant-link/);
    for(const name of h.fitFields)h.form.change(name,name==="wheelType"?"pneumatic":name==="seatWidthVariant"?"48":"yes");
    h.submitButton.click();
    assert.equal(h.result.hidden,false);
    assert.match(h.result.innerHTML,/data-zp-.*merchant-link/);
  });

  test(kind+" changing scenario clears prior approvals and requires new preview",()=>{
    const h=create(kind);
    h.submitButton.click();
    for(const name of h.fitFields)h.form.change(name,name==="wheelType"?"pneumatic":name==="seatWidthVariant"?"48":"yes");
    h.form.change(kind==="bed"?"primaryNeed":"propulsion",kind==="bed"?"robust_high_load":"self_manual");
    if(kind==="wheelchair") h.form.change("manualControlSafe","yes");
    assert.equal(h.stage.hidden,true);
    assert.equal(h.preview.hidden,true);
    assert.ok(h.fitFields.every(n=>!h.inputs.get(n).checked));
    assert.equal(h.submitButton.textContent,"1. Ukázat možný výrobek");
    h.submitButton.click();
    assert.match(h.preview.innerHTML,kind==="bed"?/P4707/:/P3641/);
    assert.equal(h.result.hidden,true);
  });
}

test("manual wheelchair control must be confirmed before any model preview",()=>{
  for (const value of ["unknown","no"]) {
    const h=create("wheelchair");
    h.form.change("propulsion","self_manual");
    h.form.change("manualControlSafe",value);
    h.submitButton.click();
    assert.equal(h.stage.hidden,true);
    assert.equal(h.preview.hidden,true);
    assert.equal(h.result.hidden,false);
    assert.doesNotMatch(h.result.innerHTML,/P3641|merchant-link|href=/);
  }
});

test("assisted wheelchair transfer must not expose even a model preview",()=>{
  const h=create("wheelchair");
  h.form.change("transferAbility","person_assist");
  h.submitButton.click();
  assert.equal(h.stage.hidden,true);
  assert.equal(h.preview.hidden,true);
  assert.equal(h.result.hidden,false);
  assert.doesNotMatch(h.result.innerHTML,/merchant-link|href=/);
});


test("Hospital capacity confirmation is relevant, optional for CLASSIC but mandatory for a robust-bed offer",()=>{
  const h=create("bed");
  h.submitButton.click();
  assert.equal(h.fields.get("userCapacityVerified").hidden,true,"CLASSIC has explicit patient weight in evidence");
  h.form.change("primaryNeed","robust_high_load");
  h.submitButton.click();
  assert.equal(h.fields.get("userCapacityVerified").hidden,false,"Hospital must ask independent patient-weight confirmation");
  h.form.change("loadFit","yes");
  h.form.change("spaceFit","yes");
  h.submitButton.click();
  assert.equal(h.errorBox.hidden,false,"missing supplier capacity answer must be highlighted");
  assert.equal(h.result.hidden,true);
  h.form.change("userCapacityVerified","unknown");
  h.submitButton.click();
  assert.doesNotMatch(h.result.innerHTML,/data-zp-bed-merchant-link/,"generic 250 kg bed load must not unlock purchase");
  assert.match(h.result.innerHTML,/maximální|hmotnosti|potvrzení/i);
  h.form.change("userCapacityVerified","yes");
  h.submitButton.click();
  assert.match(h.result.innerHTML,/data-zp-bed-merchant-link/,"separate supplier confirmation may unlock verified fit");
  assert.match(h.result.innerHTML,/35\s039 Kč/);
  assert.match(h.result.innerHTML,/zboží na cestě; termín není potvrzen/);
});


test("P3641 changing rear-wheel variant revokes load approval and removes merchant link",()=>{
  const h=create("wheelchair");
  h.form.change("propulsion","self_manual");
  h.form.change("manualControlSafe","yes");
  h.submitButton.click();
  assert.equal(h.preview.hidden,false);
  assert.equal(h.fields.get("wheelType").hidden,false);
  h.form.change("seatWidthVariant","48");
  h.form.change("seatFit","yes");
  h.form.change("widthFit","yes");
  h.form.change("wheelType","unknown");
  h.form.change("loadFit","yes");
  h.submitButton.click();
  assert.doesNotMatch(h.result.innerHTML,/merchant-link/,"unknown wheels cannot approve 125kg/136kg");
  h.form.change("wheelType","pneumatic");
  assert.equal(h.inputs.get("loadFit").checked,false);
  assert.equal(h.inputs.get("brakeFit").checked,false);
  h.form.change("loadFit","yes");
  h.form.change("brakeFit","yes");
  h.submitButton.click();
  assert.match(h.result.innerHTML,/data-zp-wheelchair-merchant-link/);
  h.form.change("wheelType","tubeless");
  assert.equal(h.inputs.get("loadFit").checked,false,"old variant load approval must clear");
  assert.equal(h.inputs.get("brakeFit").checked,false,"old variant brake confirmation must clear");
  assert.equal(h.result.hidden,true);
  assert.doesNotMatch(h.result.innerHTML,/merchant-link/);
  h.submitButton.click();
  assert.equal(h.errorBox.hidden,false,"fresh capacity confirmation required");
});

test("P3641 switching between 48 and 51cm seats revokes seat and door-width approval", () => {
  const h=create("wheelchair");
  h.form.change("propulsion","self_manual");
  h.form.change("manualControlSafe","yes");
  h.submitButton.click();
  assert.equal(h.fields.get("seatWidthVariant").hidden,false);
  h.form.change("seatWidthVariant","48");
  h.form.change("seatFit","yes");
  h.form.change("widthFit","yes");
  h.form.change("wheelType","pneumatic");
  h.form.change("loadFit","yes");
  h.form.change("brakeFit","yes");
  h.submitButton.click();
  assert.match(h.result.innerHTML,/data-zp-wheelchair-merchant-link/);
  assert.match(h.result.innerHTML,/sed 48 cm/);
  assert.match(h.result.innerHTML,/68 cm/);
  h.form.change("seatWidthVariant","51");
  assert.equal(h.inputs.get("brakeFit").checked,false,"changing chair variant revokes brake check");
  assert.equal(h.inputs.get("seatFit").checked,false);
  assert.equal(h.inputs.get("widthFit").checked,false);
  assert.equal(h.result.hidden,true);
  assert.equal(h.result.innerHTML,"");
  h.submitButton.click();
  assert.equal(h.errorBox.hidden,false,"new 51cm construction requires fresh seat and door checks");
  assert.equal(h.result.hidden,true);
  h.form.change("seatFit","yes");
  h.form.change("widthFit","yes");
  h.submitButton.click();
  assert.doesNotMatch(h.result.innerHTML,/merchant-link/,"old brake approval must not unlock new variant");
  h.form.change("brakeFit","yes");
  h.submitButton.click();
  assert.match(h.result.innerHTML,/sed 51 cm/);
  assert.match(h.result.innerHTML,/70 cm/);
  assert.match(h.result.innerHTML,/data-zp-wheelchair-merchant-link/);
});

test("P3641 unknown seat variant never unlocks merchant URL", () => {
  const h=create("wheelchair");
  h.form.change("propulsion","self_manual");
  h.form.change("manualControlSafe","yes");
  h.submitButton.click();
  h.form.change("seatWidthVariant","unknown");
  h.form.change("seatFit","yes");
  h.form.change("widthFit","yes");
  h.form.change("wheelType","pneumatic");
  h.form.change("loadFit","yes");
  h.form.change("brakeFit","yes");
  h.submitButton.click();
  assert.equal(h.result.hidden,false);
  assert.doesNotMatch(h.result.innerHTML,/data-zp-wheelchair-merchant-link/);
});

test("powered P2961 route check appears only after preview and gates the merchant link", () => {
  const h = create("wheelchair");
  h.form.change("propulsion", "powered");
  h.form.change("joystickSafe", "yes");
  h.form.change("chargingReady", "yes");
  h.submitButton.click();
  assert.equal(h.preview.hidden, false);
  assert.equal(h.fields.get("routeFit").hidden, false);
  assert.equal(h.fields.get("brakeFit").hidden, true);
  for (const name of ["seatFit", "widthFit", "loadFit"]) h.form.change(name, "yes");
  h.submitButton.click();
  assert.equal(h.result.hidden, true, "route answer is required");
  assert.equal(h.errorBox.hidden, false);
  h.form.change("routeFit", "unknown");
  h.submitButton.click();
  assert.equal(h.result.hidden, false);
  assert.doesNotMatch(h.result.innerHTML, /merchant-link|Zobrazit produkt/);
  h.form.change("routeFit", "yes");
  h.submitButton.click();
  assert.match(h.result.innerHTML, /data-zp-wheelchair-merchant-link/);
  h.form.change("routeFit", "no");
  assert.equal(h.result.hidden, true, "stale merchant link disappears after route change");
  assert.equal(h.result.innerHTML, "");
  h.submitButton.click();
  assert.doesNotMatch(h.result.innerHTML, /merchant-link/);
});

test("P3641 final merchant card shows only the selected model variant, not both catalog alternatives", () => {
  for (const {seat, wheels, width, capacity, excludedWidth, excludedCapacity} of [
    {seat:"48", wheels:"pneumatic", width:"68", capacity:"125", excludedWidth:"70", excludedCapacity:"136"},
    {seat:"51", wheels:"tubeless", width:"70", capacity:"136", excludedWidth:"68", excludedCapacity:"125"}
  ]) {
    const h=create("wheelchair");
    h.form.change("propulsion","self_manual");
    h.form.change("manualControlSafe","yes");
    h.submitButton.click();
    assert.match(h.preview.innerHTML,/48 nebo 51 cm/,"Unverified preview must still show available choices");
    assert.doesNotMatch(h.preview.innerHTML,/merchant-link|sponsored|href=/);
    for (const [name,value] of [
      ["seatWidthVariant",seat],["seatFit","yes"],["widthFit","yes"],
      ["wheelType",wheels],["loadFit","yes"],["brakeFit","yes"]
    ]) h.form.change(name,value);
    h.submitButton.click();
    assert.match(h.result.innerHTML,/data-zp-wheelchair-merchant-link/);
    assert.match(h.result.innerHTML,/Zvolená varianta sedu a kol/);
    const card=h.result.innerHTML.split('<article class="zp-product-card">')[1]?.split("</article>")[0] || "";
    assert.ok(card.length>0,"Expected final product card");
    assert.match(card,new RegExp("sed "+seat+" cm"));
    assert.match(card,new RegExp("celková šířka "+width+" cm"));
    assert.match(card,new RegExp(capacity+" kg"));
    assert.doesNotMatch(card,new RegExp("celková šířka "+excludedWidth+" cm"));
    assert.doesNotMatch(card,new RegExp(excludedCapacity+" kg"));
    assert.doesNotMatch(card,/48 nebo 51|68 nebo 70|125 kg s pneumatickými \/ 136 kg/);
  }
});

test("P3641 catalog preview prints capacity units for both variants without appending invalid trailing kg", () => {
  const h=create("wheelchair");
  h.form.change("propulsion","mixed_manual");
  h.form.change("manualControlSafe","yes");
  h.submitButton.click();
  assert.match(h.preview.innerHTML,/125 kg s pneumatickými \/ 136 kg s bezdušovými koly/);
  assert.doesNotMatch(h.preview.innerHTML,/bezdušovými koly kg/);
});
