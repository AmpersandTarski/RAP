'use strict';

// Browser launch options for jest-puppeteer. Headless by default; set
// HEADLESS=false (npm run test:headed) to watch a journey, SLOWMO to slow it.
const headless = process.env.HEADLESS !== 'false';

module.exports = {
  launch: {
    headless: headless,
    defaultViewport: { width: 1280, height: 900 },
    slowMo: Number(process.env.SLOWMO || 0),
    // --no-sandbox is required to run Chromium inside CI containers.
    args: ['--no-sandbox', '--disable-setuid-sandbox'],
  },
  // A fresh, isolated browser context per test file keeps journeys independent.
  browserContext: 'incognito',
};
