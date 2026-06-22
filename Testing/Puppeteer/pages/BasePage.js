'use strict';
const config = require('../config');

// ---------------------------------------------------------------------------
// Page Object base class.
//
// The Page Object Model is the heart of a maintainable browser suite: every
// selector and every page interaction lives in a page object, never in a
// journey. When the UI changes, you fix one page object — the journeys, which
// read like prose, stay untouched.
//
// Selector strategy (most stable first):
//   1. data-testid    -> this.byTestId('login-button')   [[ask devs to add these]]
//   2. ARIA role/name -> page.getByRole-style waits
//   3. visible text    -> this.byText('Login')
// Avoid brittle CSS/nth-child chains.
// ---------------------------------------------------------------------------
class BasePage {
  constructor(page) {
    this.page = page;
  }

  // Navigate to a route from config (never a raw URL in a journey).
  async goto(route) {
    await this.page.goto(config.baseUrl + route, {
      waitUntil: 'networkidle2',
      timeout: config.timeouts.navigation,
    });
    return this;
  }

  byTestId(id) {
    return `[data-testid="${id}"]`;
  }

  // XPath for an element containing visible text (use sparingly; text changes).
  byText(text) {
    return `::-p-xpath(//*[contains(normalize-space(.), ${JSON.stringify(text)})])`;
  }

  async waitFor(selector) {
    return this.page.waitForSelector(selector, { timeout: config.timeouts.element });
  }

  async click(selector) {
    await this.waitFor(selector);
    await this.page.click(selector);
  }

  async type(selector, value) {
    await this.waitFor(selector);
    await this.page.type(selector, value);
  }

  async textOf(selector) {
    const el = await this.waitFor(selector);
    return this.page.evaluate((e) => e.textContent.trim(), el);
  }

  async isVisible(selector) {
    try {
      await this.page.waitForSelector(selector, { timeout: config.timeouts.element, visible: true });
      return true;
    } catch (_e) {
      return false;
    }
  }

  title() {
    return this.page.title();
  }

  // Manual checkpoint screenshot (failures are captured automatically).
  async screenshot(name) {
    const fs = require('fs');
    const path = require('path');
    fs.mkdirSync(config.artifactsDir, { recursive: true });
    await this.page.screenshot({
      path: path.join(config.artifactsDir, `${name}.png`),
      fullPage: true,
    });
  }
}

module.exports = BasePage;
