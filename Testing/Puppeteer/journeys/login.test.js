'use strict';
const config = require('../config');
const { uiLogin } = require('../support/auth');

// Login smoke test. The regression suite's check that authentication works end to
// end through the REAL UI -- the two Ampersand interfaces a user touches: the
// Login interface (RAP4_Login.ifc) and, after success, the MyScripts landing
// (Scripts.ifc), equivalent to what RAP4 did after login. It does NOT reuse the
// shared session; it logs in from scratch through the form.
describe('login — a user logs in via the form and reaches the MyScripts landing', () => {
  it('the login form renders (Userid + Password fields and a Login button)', async () => {
    await page.goto(config.baseUrl + config.routes.login, {
      waitUntil: 'networkidle2',
      timeout: config.timeouts.navigation,
    });
    await page.waitForSelector('input[type="text"]', { timeout: config.timeouts.element });
    expect(await page.$('input[type="text"]')).not.toBeNull(); // Userid
    expect(await page.$('input[type="password"]')).not.toBeNull(); // Password
    expect(await page.$('app-box-prop-button button')).not.toBeNull(); // Login button
  });

  it('logging in through the form authenticates and navigates to MyScripts', async () => {
    const state = await uiLogin(page); // fills the real form and waits for navigation
    expect(state.loggedIn).toBe(true);
    expect(state.roles).toEqual(expect.arrayContaining(['User']));
    expect(page.url()).toMatch(/\/myscripts$/); // landed on the v2 landing route
    expect(state.navs).toEqual(expect.arrayContaining(['MyScripts', 'Logout']));
    expect(state.navs).not.toContain('Login'); // Anonymous role dropped after login
  });

  it('the MyScripts landing renders the user\'s scripts table', async () => {
    // Angular sets the title once the route has resolved, which can trail the
    // navigation by a moment; wait for it instead of reading it once.
    await page.waitForFunction(() => /MyScripts/i.test(document.title), {
      timeout: config.timeouts.element,
    });
    expect(await page.title()).toMatch(/MyScripts/i);
    // The MyScripts interface (Scripts.ifc) renders its "Mijn scripts" table
    // (content / opdracht / tijdstip) once the route's data has loaded.
    await page.waitForFunction(() => /Mijn scripts/i.test(document.body.innerText), {
      timeout: config.timeouts.element,
    });
    const text = await page.evaluate(() => document.body.innerText);
    expect(text).not.toMatch(/do not have access|Please login|40[13]/i); // not an error page
  });
});
