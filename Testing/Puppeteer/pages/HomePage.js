'use strict';
const BasePage = require('./BasePage');
const config = require('../config');

// Page Object for the RAP landing screen (the Angular app shell).
// All home-screen selectors live here.
class HomePage extends BasePage {
  async open() {
    return this.goto(config.routes.home);
  }

  // The Angular shell element is present once the SPA has booted.
  async appHasLoaded() {
    return this.isVisible('app-root');
  }
}

module.exports = HomePage;
