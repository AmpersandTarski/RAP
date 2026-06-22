'use strict';

const fs = require('fs');
const path = require('path');
const config = require('../config');

// jest-environment-puppeteer's default export is the environment class. Support
// both CJS shapes so a version bump does not silently break the override.
const mod = require('jest-environment-puppeteer');
const PuppeteerEnvironment = mod.default || mod;

// Extends jest-puppeteer's environment so that *every* failing test step drops a
// full-page screenshot and the page HTML into artifacts/. A red regression run
// is then debuggable straight from CI artifacts, without reproducing locally —
// the single biggest time-saver when maintaining browser tests.
class ScreenshotEnvironment extends PuppeteerEnvironment {
  async handleTestEvent(event, state) {
    if (super.handleTestEvent) {
      await super.handleTestEvent(event, state);
    }
    if (event.name === 'test_fn_failure' || event.name === 'hook_failure') {
      await this._capture(event);
    }
  }

  async _capture(event) {
    try {
      const page = this.global.page;
      if (!page) return;
      fs.mkdirSync(config.artifactsDir, { recursive: true });
      const label = ((event.test && event.test.name) || 'failure')
        .replace(/[^\w.-]+/g, '_')
        .slice(0, 80);
      const stamp = new Date().toISOString().replace(/[:.]/g, '-');
      const base = path.join(config.artifactsDir, `${label}-${stamp}`);
      await page.screenshot({ path: `${base}.png`, fullPage: true });
      fs.writeFileSync(`${base}.html`, await page.content());
    } catch (_e) {
      // Best effort: never let artifact capture itself fail the run.
    }
  }
}

module.exports = ScreenshotEnvironment;
