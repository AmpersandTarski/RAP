'use strict';
const HomePage = require('../pages/HomePage');
const config = require('../config');

// Smoke journey: proves the *test infrastructure* itself works end-to-end —
// Puppeteer launches a browser, reaches the configured RAP, the Angular shell
// boots, and the backend answers. It deliberately needs no login, so it is a
// green baseline the real user-journeys can be added on top of.
describe('smoke — RAP is reachable and the app boots', () => {
  it('serves the Angular app shell with the expected page title', async () => {
    const home = new HomePage(page);
    await home.open();
    await expect(home.appHasLoaded()).resolves.toBe(true);
    expect(await home.title()).toMatch(/Ampersand|Prototype/i);
  });

  it('the backend API answers (navbar endpoint returns 200)', async () => {
    const res = await page.goto(config.baseUrl + config.api.navbar, {
      waitUntil: 'domcontentloaded',
      timeout: config.timeouts.navigation,
    });
    expect(res.status()).toBe(200);
  });
});
