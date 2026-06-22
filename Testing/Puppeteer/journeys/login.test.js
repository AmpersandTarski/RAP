'use strict';
const config = require('../config');
const { apiLogin, authState } = require('../support/auth');

// Login smoke test. This is the regression suite's check that authentication
// works -- so the OTHER journeys can safely reuse one login (globalSetup).
// It deliberately does NOT reuse the shared session: it logs in from scratch.
describe('login — a user can authenticate and reach their landing page', () => {
  it('the login form renders (Userid + Password fields and a Login button)', async () => {
    await page.goto(config.baseUrl + config.routes.login, {
      waitUntil: 'networkidle2',
      timeout: config.timeouts.navigation,
    });
    await page.waitForSelector('input[type="text"]', { timeout: config.timeouts.element });
    expect(await page.$('input[type="text"]')).not.toBeNull(); // Userid
    expect(await page.$('input[type="password"]')).not.toBeNull(); // Password
    const hasLoginButton = await page.evaluate(() =>
      [...document.querySelectorAll('button')].some((b) => /^login$/i.test(b.textContent.trim()))
    );
    expect(hasLoginButton).toBe(true);
  });

  it('logging in authenticates the session and activates the account roles', async () => {
    const before = await authState(page);
    expect(before.loggedIn).toBe(false); // anonymous to start
    expect(before.navs).toContain('Login'); // the bridge exposes the Login interface

    const after = await apiLogin(page); // drives the same resource API the form uses
    expect(after.loggedIn).toBe(true);
    expect(after.roles).toEqual(expect.arrayContaining(['User']));
    expect(after.navs).toContain('MyScripts'); // role-gated navbar via the bridge
    expect(after.navs).not.toContain('Login'); // Anonymous role dropped after login
  });

  it('the landing page (MyScripts) renders for the logged-in user', async () => {
    await page.goto(config.baseUrl + config.routes.myScripts, {
      waitUntil: 'networkidle2',
      timeout: config.timeouts.navigation,
    });
    expect(await page.title()).toMatch(/MyScripts/i);
    const text = await page.evaluate(() => document.body.innerText);
    expect(text).toMatch(/Mijn scripts/i); // the scripts table (content / opdracht / tijdstip)
  });
});
