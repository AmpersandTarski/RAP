'use strict';
const fs = require('fs');
const jestPuppeteer = require('jest-puppeteer');
const _teardown = require(jestPuppeteer.globalTeardown);
const teardownPuppeteer = _teardown.default || _teardown;
const { SESSION_FILE } = require('./globalSetup');

// Remove the parked session cookie, then run jest-puppeteer's own teardown.
module.exports = async (globalConfig) => {
  try {
    fs.unlinkSync(SESSION_FILE);
  } catch (_e) {
    // already gone -- fine
  }
  await teardownPuppeteer(globalConfig);
};
