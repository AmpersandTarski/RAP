'use strict';

// jest-puppeteer wires up the browser + the `page`/`browser` globals.
// We override only the test environment to add screenshot-on-failure.
module.exports = {
  preset: 'jest-puppeteer',
  testEnvironment: '<rootDir>/support/ScreenshotEnvironment.js',
  // Journeys are the only test files; page objects & support are plain modules.
  testMatch: ['**/journeys/**/*.test.js'],
  setupFilesAfterEnv: ['<rootDir>/support/setup.js'],
  // A single journey may chain several pages; give it room.
  testTimeout: 90000,
  // Stable, readable CI output.
  verbose: true,
};
