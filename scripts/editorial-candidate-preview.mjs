import {execFileSync} from "node:child_process";
import {mkdirSync,writeFileSync} from "node:fs";
import {resolve} from "node:path";
import {pathToFileURL} from "node:url";
import puppeteer from "puppeteer-core";
const pages={
 "choditka-pro-seniory":["ceny-choditek"],
 "pujceni-choditka":["modelovy-rozpocet-choditka","pujcovna-choditek-ustecky-kraj"],
 "prahy-pro-choditko-a-vozik":["schema-mereni-prahu","nabidka-upravy-prahu"],
 "najezdova-rampa-na-jeden-schod":["schema-delky-rampy","nakup-rampy-rozhodnuti"],
 "co-zmerit-pred-vyberem-choditka":["priklad-mereni-choditka"]
};
const dir=resolve(".editorial-preview");mkdirSync(dir,{recursive:true});
const browser=await puppeteer.launch({executablePath:process.env.CHROME_BIN||"/usr/bin/google-chrome",headless:true,args:["--no-sandbox","--disable-dev-shm-usage"]});
const results=[];
try{
 for(const [slug,sections] of Object.entries(pages)){
  const html=execFileSync("php",["-r",[
   'function current_time($format) { return "2026-12-06"; }',
   'function get_header() {}','function get_footer() {}',
   'function home_url($path="") { return "https://example.test".$path; }',
   'function get_template_directory_uri() { return ".."; }',
   'function esc_url($url) { return htmlspecialchars($url, ENT_QUOTES, "UTF-8"); }',
   'include "page-'+slug+'.php";'
  ].join("\n")],{encoding:"utf8"});
  const file=resolve(dir,slug+".html");
  writeFileSync(file,'<!doctype html><html lang="cs"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="../style.css"><title>'+slug+'</title></head><body>'+html+'</body></html>');
  const page=await browser.newPage();
  await page.setRequestInterception(true);
  page.on("request",r=>{if(r.url().startsWith("file:")||r.url().startsWith("data:"))r.continue();else r.abort();});
  for(const width of [390,1440]){
   await page.setViewport({width,height:900,deviceScaleFactor:1});
   await page.goto(pathToFileURL(file).href,{waitUntil:"load"});
   const data=await page.evaluate(ids=>{
    const problems=[];
    const viewport=document.documentElement.clientWidth;
    const visible=e=>!!e.getClientRects().length&&getComputedStyle(e).visibility!=="hidden";
    for(const id of ids){
     const root=document.getElementById(id);
     if(!root||!visible(root)){problems.push("missing or hidden #"+id);continue;}
     for(const el of [root,...root.querySelectorAll("p,h2,h3,h4,a,svg,.zp-decision-card,.zp-walker-compare-card")]){
      if(!visible(el))continue;
      const r=el.getBoundingClientRect();
      if(r.left< -2||r.right>viewport+2)problems.push("overflow #"+id+" "+el.tagName+" "+Math.round(r.left)+"/"+Math.round(r.right));
      if(el.tagName==="svg"&&(r.width<100||r.height<60))problems.push("tiny diagram #"+id);
     }
    }
    return {viewport,documentWidth:document.documentElement.scrollWidth,problems:[...new Set(problems)],cssLoaded:!!document.querySelector("link[rel=stylesheet]").sheet};
   },sections);
   results.push({slug,width,...data});console.log("ZP_EDITORIAL_LAYOUT "+JSON.stringify(results.at(-1)));
   await page.screenshot({path:resolve(dir,slug+"-"+width+"-hero.png")});
   for(const id of sections){
    const target=await page.$('[id="'+id+'"]');
    if(target)await target.screenshot({path:resolve(dir,slug+"-"+width+"-"+id+".png")});
   }
  }
  await page.close();
 }
}finally{await browser.close();}
writeFileSync(resolve(dir,"layout-report.json"),JSON.stringify(results,null,2));
if(results.some(r=>!r.cssLoaded||r.documentWidth>r.viewport+2||r.problems.length))process.exitCode=1;
