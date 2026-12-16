'use strict';
const fs = require('fs');
const path = require('path');
const config = require('../config');

const SESSION_FILE = path.join(__dirname, '.session.json');

// ---------------------------------------------------------------------------
// Authentication helpers for the journey suite.
//
// RAP authenticates with SIAMv4: a session sets loginUserid + loginPassword and
// then the sessionLoginReq property, after which SIAM's "U/PW Login" rule links
// the account and activates its roles (mirrored to the framework navbar by
// PrototypeContextBridge.adl). The Angular login form drives exactly these three
// fields through the resource API; apiLogin() drives the same endpoints, which
// makes it both robust (no form-timing flakiness) and a true test of the login
// path. uiLogin() fills the actual form instead, for the login smoke test.
// ---------------------------------------------------------------------------

// Read the session's authentication state from the navbar API.
async function authState(page) {
  return page.evaluate(async (navbarUrl) => {
    const d = await (await fetch(navbarUrl, { credentials: 'include' })).json();
    return {
      loggedIn: d.session.loggedIn,
      roles: (d.sessionRoles || []).map((r) => r.label),
      navs: (d.navs || []).map((n) => n.label),
    };
  }, config.baseUrl + config.api.navbar);
}

// Log in by driving the SIAM Login interface through the resource API, on the
// page's current session. Returns the resulting auth state.
async function apiLogin(page, creds = config.credentials) {
  await page.evaluate(
    async (resourceUrl, userid, password) => {
      const id = (await (await fetch(resourceUrl, { credentials: 'include' })).json())._id_;
      const patch = (body) =>
        fetch(resourceUrl + '/' + id, {
          method: 'PATCH',
          credentials: 'include',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(body),
        });
      await patch([{ op: 'replace', path: 'Userid', value: userid }]);
      await patch([{ op: 'replace', path: 'Password', value: password }]);
      await patch([{ op: 'replace', path: 'Login/property', value: true }]);
    },
    config.baseUrl + config.api.loginResource,
    creds.userid,
    creds.password
  );
  return authState(page);
}

const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

// Log in by filling the actual Angular login form (the login smoke test). This
// drives the two Ampersand interfaces a real user touches: the Login interface
// (RAP4_Login.ifc) and, after success, the MyScripts landing (Scripts.ifc).
async function uiLogin(page, creds = config.credentials) {
  // Establish ONE session first. Going straight to /login lets the SPA's
  // parallel boot requests race two sessions, after which the form autosaves
  // against the wrong (404-ing) resource id. A prior root load avoids that.
  await page.goto(config.baseUrl + config.routes.home, {
    waitUntil: 'networkidle2',
    timeout: config.timeouts.navigation,
  });
  await page.goto(config.baseUrl + config.routes.login, {
    waitUntil: 'networkidle2',
    timeout: config.timeouts.navigation,
  });
  await page.waitForSelector('input[type="text"]', { timeout: config.timeouts.element });
  await sleep(1500); // let the LoginComponent settle its resource id

  // Userid: type, then blur to autosave.
  await page.type('input[type="text"]', creds.userid, { delay: 50 });
  await page.keyboard.press('Tab');
  await sleep(1000);

  // Password: type, then blur to autosave (the framework's password field has no
  // implicit autosave; RAP patches it to save on blur — see RAP4/Dockerfile).
  await page.waitForSelector('input[type="password"]', { timeout: config.timeouts.element });
  await page.type('input[type="password"]', creds.password, { delay: 50 });
  await page.keyboard.press('Tab');
  await sleep(1000);

  // Submit: a REAL mouse click on the Login PROPBUTTON (a programmatic click
  // would not blur the password). This sets sessionLoginReq; SIAM authenticates
  // and the framework navigates to navTo (/myscripts).
  await page.click('app-box-prop-button button');
  await page.waitForFunction(() => !location.pathname.endsWith('/login'), {
    timeout: config.timeouts.navigation,
  });
  return authState(page);
}

// Reuse the single login performed in globalSetup: drop the saved session cookie
// onto this page so the journey starts authenticated, WITHOUT logging in again.
// Call this in a journey's beforeAll. (login.test.js does NOT use it -- it tests
// the actual login.)
async function useSharedSession(page) {
  if (!fs.existsSync(SESSION_FILE)) {
    throw new Error('No shared session found. Did globalSetup run? (jest globalSetup)');
  }
  const cookies = JSON.parse(fs.readFileSync(SESSION_FILE, 'utf8'));
  await page.setCookie(...cookies);
  return page;
}

module.exports = { authState, apiLogin, uiLogin, useSharedSession, SESSION_FILE };
