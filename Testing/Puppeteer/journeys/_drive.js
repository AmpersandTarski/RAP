'use strict';
// Throwaway manual driver to find where the script→relations→script journey
// breaks. Run: node journeys/_drive.js
const puppeteer = require('puppeteer');
const config = require('../config');
const { uiLogin } = require('../support/auth');

const sleep = (ms) => new Promise((r) => setTimeout(r, ms));
const log = (...a) => console.log('[drive]', ...a);

async function dom(page, label) {
  const s = await page.evaluate(() => ({
    url: location.href,
    textareas: [...document.querySelectorAll('textarea')].length,
    inputs: [...document.querySelectorAll('input')].map((i) => i.type),
    buttons: [...document.querySelectorAll('button')].map((b) => b.innerText.trim()).filter(Boolean),
    links: [...document.querySelectorAll('a')].map((a) => ({ t: a.innerText.trim(), href: a.getAttribute('href') })).filter((x) => x.t),
    body: document.body.innerText.replace(/\s+\n/g, '\n').slice(0, 1200),
  }));
  log('DOM @' + label, JSON.stringify(s, null, 2));
  return s;
}

(async () => {
  const browser = await puppeteer.launch({ headless: 'new', args: ['--no-sandbox', '--disable-setuid-sandbox'] });
  const page = await browser.newPage();
  page.on('pageerror', (e) => log('PAGEERROR', e.message));
  try {
    const state = await uiLogin(page);
    log('loggedIn', state.loggedIn, 'url', page.url());

    // Step 3: open a fresh New Script page (the navbar "new" creates the atom).
    await page.goto(config.baseUrl + config.routes.myScripts, { waitUntil: 'networkidle2' });
    await sleep(1000);
    const newHref = await page.evaluate(() =>
      [...document.querySelectorAll('a')].find((a) => /New Script/i.test(a.innerText))?.getAttribute('href')
    );
    log('newHref', newHref);
    await page.goto(config.baseUrl + newHref, { waitUntil: 'networkidle2' });
    await sleep(1500);
    await dom(page, 'newscript');

    // Step 4: fill the content textarea with the Try script.
    const SCRIPT = 'CONTEXT Try\nRELATION r[A*A]\nENDCONTEXT';
    const ta = await page.$('textarea');
    if (!ta) { log('NO TEXTAREA — cannot fill content'); }
    else {
      await ta.click({ clickCount: 3 });
      await page.keyboard.type(SCRIPT, { delay: 5 });
      await page.keyboard.press('Tab'); // blur to autosave
      await sleep(1500);
      log('typed content');
    }

    // Step 5a: Compile.
    const clickByText = async (re) => page.evaluate((src) => {
      const rx = new RegExp(src, 'i');
      const el = [...document.querySelectorAll('button')].find((b) => rx.test(b.innerText));
      if (el) { el.click(); return true; } return false;
    }, re.source);
    log('compile clicked?', await clickByText(/compile/));
    await sleep(4000);
    await dom(page, 'after-compile');

    // Step 5b: Generate Atlas.
    log('atlas clicked?', await clickByText(/atlas/));
    await sleep(9000);
    // Reload so the "Atlas" result link (context LINKTO INTERFACE "Context")
    // renders now that context[ScriptVersion*Context] is populated.
    await page.reload({ waitUntil: 'networkidle2' });
    await sleep(2000);
    await dom(page, 'after-atlas');

    // Step 5c: navigate to the Atlas (Context interface) via the result link.
    const atlasHref = await page.evaluate(() =>
      [...document.querySelectorAll('a')].map((a) => a.getAttribute('href'))
        .find((h) => h && /\/context\//i.test(h))
    );
    log('atlasHref', atlasHref);
    if (atlasHref) {
      await page.goto(config.baseUrl + atlasHref, { waitUntil: 'networkidle2' });
      await sleep(2500);
      // Open the "Relaties" tab so the relations table renders.
      await page.evaluate(() => {
        const tab = [...document.querySelectorAll('a,span,li,div')].find((e) => /^Relaties$/i.test(e.innerText.trim()));
        if (tab) tab.click();
      });
      await sleep(1500);
      await dom(page, 'context');
      const relText = await page.evaluate(() => document.body.innerText);
      log('CONTEXT has r?', /\br\b/.test(relText) && /Relat/i.test(relText));
      await page.screenshot({ path: '/tmp/drive_context.png', fullPage: true });
    }
    await page.screenshot({ path: '/tmp/drive_after_atlas.png', fullPage: true });
    log('shots saved');
  } catch (e) {
    log('ERROR', e.message, e.stack);
    try { await page.screenshot({ path: '/tmp/drive_error.png', fullPage: true }); } catch {}
  } finally {
    await browser.close();
  }
})();
