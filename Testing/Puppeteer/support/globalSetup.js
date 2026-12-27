'use strict';
const fs = require('fs');
const path = require('path');
const puppeteer = require('puppeteer');
const jestPuppeteer = require('jest-puppeteer'); // exposes the preset's setup/teardown paths
const _setup = require(jestPuppeteer.globalSetup);
const setupPuppeteer = _setup.default || _setup;
const config = require('./../config');
const { apiLogin } = require('./auth');

// Where the authenticated session cookie is parked for the journeys to reuse.
const SESSION_FILE = path.join(__dirname, '.session.json');

// jest globalSetup: log in ONCE for the whole regression run. The journeys then
// reuse this authenticated session (auth.useSharedSession), so login is not
// repeated per journey -- exactly the "log in once, then work in the session"
// model. Login itself is still smoke-tested separately in journeys/login.test.js.
//
// We must first run jest-puppeteer's own global setup (it launches the shared
// browser and exposes PUPPETEER_WS_ENDPOINTS for the workers), then add our login.
module.exports = async (globalConfig) => {
  await setupPuppeteer(globalConfig);

  const browser = await puppeteer.launch({
    headless: true,
    args: ['--no-sandbox', '--disable-setuid-sandbox'],
  });
  try {
    const page = await browser.newPage();
    await page.goto(config.baseUrl + config.routes.login, {
      waitUntil: 'networkidle2',
      timeout: config.timeouts.navigation,
    });
    const state = await apiLogin(page);
    if (!state.loggedIn) {
      throw new Error('globalSetup: could not log in. State: ' + JSON.stringify(state));
    }
    const cookies = await page.cookies();
    fs.writeFileSync(SESSION_FILE, JSON.stringify(cookies));
    // eslint-disable-next-line no-console
    console.log(`\n[globalSetup] logged in once as ${config.credentials.userid}; roles: ${state.roles.join(', ')}`);
  } finally {
    await browser.close();
  }
};

module.exports.SESSION_FILE = SESSION_FILE;
