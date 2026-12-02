'use strict';
const config = require('../config');
const { uiLogin } = require('../support/auth');

// ---------------------------------------------------------------------------
// User journey 1 (regression): a clean user logs in, creates a new script
// Try.adl, compiles it, generates the Atlas, and finds RELATION r[A*A] as the
// only relation of the loaded context.
//
// This exercises the full backend pipeline that the v2 migration had to fix:
//   - CompileToNewVersion writes script.adl under the framework data dir
//     (getDataDirectory(); v2 moved it to /var/www/data, a sibling of the
//      backend) and runs `ampersand check`.
//   - makeAtlas grinds the script (build-recipe Grind) and loads the
//     FormalAmpersand meta-population into RAP. The grind namespaces names as
//     "FormalAmpersand.X"; makeAtlas bridges that to RAP's bare metamodel and
//     skips concepts/relations outside RAP's deliberate subset.
//
// The UI drives the real user actions; the outcome is asserted through the
// resource API (robust against cosmetic UI changes) and then confirmed in the
// Atlas Context interface itself.
// ---------------------------------------------------------------------------

const SCRIPT = 'CONTEXT Try\nRELATION r[A*A]\nENDCONTEXT';
const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

// Click the first <button> whose text matches re. Returns whether one was hit.
const clickButton = (p, re) =>
  p.evaluate((src) => {
    const rx = new RegExp(src, 'i');
    const el = [...document.querySelectorAll('button')].find((b) => rx.test(b.innerText));
    if (el) { el.click(); return true; }
    return false;
  }, re.source);

describe('journey — new script compiles and its relation appears in the Atlas', () => {
  jest.setTimeout(180000);

  let scriptId;
  let contextId;

  beforeAll(async () => {
    const state = await uiLogin(page);
    expect(state.loggedIn).toBe(true);
  });

  it('creates Try.adl, fills it, compiles, and generates the Atlas', async () => {
    // A fresh "New Script" link carries a new script id.
    await page.goto(config.baseUrl + config.routes.myScripts, { waitUntil: 'networkidle2' });
    await sleep(800);
    const newHref = await page.evaluate(
      () => [...document.querySelectorAll('a')].find((a) => /New Script/i.test(a.innerText))?.getAttribute('href')
    );
    expect(newHref).toMatch(/nieuwscript/i);
    scriptId = newHref.split('/').pop();

    await page.goto(config.baseUrl + newHref, { waitUntil: 'networkidle2' });
    await sleep(1500);

    // Fill the content editor (a Monaco code editor) with the Try script.
    // Monaco commits the content shortly after typing stops (debounced), so the
    // value is persisted before Compile flushes the transaction.
    await page.waitForSelector('.monaco-editor .view-lines', { timeout: config.timeouts.element });
    await page.click('.monaco-editor .view-lines');
    await page.keyboard.type(SCRIPT, { delay: 5 });
    await sleep(1500);

    // Compile (creates a ScriptVersion, runs `ampersand check`).
    expect(await clickButton(page, /^\s*compile\s*$/)).toBe(true);
    await sleep(5000);

    // Generate Atlas (grinds + loads the meta-population).
    expect(await clickButton(page, /generate atlas/)).toBe(true);
    await sleep(10000);
  });

  it('loaded the population: Context "Try" with concept A and exactly one relation', async () => {
    // Walk the script interface to its loaded context id (a Context_… atom).
    contextId = await page.evaluate(async (base, sid) => {
      const data = await (await fetch(`${base}/api/v1/resource/Script/${sid}/Nieuwscript`, { credentials: 'include' })).json();
      let found = null;
      (function walk(o) {
        if (found || !o || typeof o !== 'object') return;
        for (const k of Object.keys(o)) {
          const v = o[k];
          if (typeof v === 'string' && /^Context_/.test(v)) { found = v; return; }
          walk(v);
        }
      })(data);
      return found;
    }, config.baseUrl, scriptId);
    expect(contextId).toMatch(/^Context_/);

    const ctx = await page.evaluate(async (base, cid) => {
      const r = await fetch(`${base}/api/v1/resource/Context/${encodeURIComponent(cid)}/Context`, { credentials: 'include' });
      return r.status === 200 ? r.json() : { status: r.status };
    }, config.baseUrl, contextId);

    expect(ctx._label_).toBe('Try');
    // The unnamed " " sub-box (JSON key _32_) carries the Concepten/Relaties tables.
    const inner = ctx['_32_'];
    expect(inner).toBeTruthy();
    expect(inner.Concepten.map((c) => c._label_)).toContain('A');
    // RELATION r[A*A] must be the ONLY relation of the loaded context.
    expect(inner.Relaties).toHaveLength(1);
  });

  it('shows that relation in the Atlas Context interface (Relaties tab)', async () => {
    await page.goto(config.baseUrl + '/context/' + encodeURIComponent(contextId), { waitUntil: 'networkidle2' });
    await sleep(2500);
    // Open the "Relaties" tab.
    await page.evaluate(() => {
      const tab = [...document.querySelectorAll('*')].find(
        (e) => e.children.length === 0 && /^Relaties$/i.test((e.innerText || '').trim())
      );
      if (tab) tab.click();
    });
    await sleep(1500);
    const body = await page.evaluate(() => document.body.innerText);
    // VIEW Relation : Relation(name) shows the relation by its name, so the row
    // under the Relaties tab reads "r" and no internal Relation_… id is visible.
    expect(body).toMatch(/^r\b/m);
    expect(body).not.toMatch(/Relation_/);
  });
});
