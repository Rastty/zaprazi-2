import test from "node:test";
import assert from "node:assert/strict";
import {identify,CHECK_USER_AGENT} from "../scripts/lib/identify-public-checks.mjs";

const capture=()=>{const calls=[];return {calls,fetcher:(input,init)=>{calls.push({input,init});return "ok";}};};

test("names an anonymous check on zaprazi.cz and keeps its other options",()=>{
  const {calls,fetcher}=capture();
  assert.equal(identify(fetcher)("https://zaprazi.cz/",{redirect:"error",headers:{Accept:"text/html"}}),"ok");
  assert.equal(calls.length,1);
  assert.equal(calls[0].init.headers.get("user-agent"),CHECK_USER_AGENT);
  assert.equal(calls[0].init.headers.get("accept"),"text/html");
  assert.equal(calls[0].init.redirect,"error");
});

test("never replaces an existing name and never touches other hosts",()=>{
  const {calls,fetcher}=capture();
  identify(fetcher)("https://zaprazi.cz/",{headers:{"User-Agent":"Own/1.0"}});
  assert.equal(calls[0].init.headers.get("user-agent"),"Own/1.0");
  const init={headers:{Authorization:"Bearer x"}};
  for(const url of ["https://api.github.com/x","https://zaprazi.cz.example.com/","http://zaprazi.cz/"])
    identify(fetcher)(url,init);
  for(const call of calls.slice(1))assert.equal(call.init,init);
});
