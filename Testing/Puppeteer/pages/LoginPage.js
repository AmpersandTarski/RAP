'use strict';
const BasePage = require('./BasePage');
const config = require('../config');
const { apiLogin, uiLogin, authState } = require('../support/auth');

// Page Object for the RAP login screen (SIAMv4 user/password login).
// Selectors and the login mechanics live here; journeys just call login().
class LoginPage extends BasePage {
  async open() {
    return this.goto(config.routes.login);
  }

  // Log in by filling the actual Angular form (used by the login smoke test).
  async loginViaForm(userid, password) {
    const creds = userid ? { userid, password } : config.credentials;
    return uiLogin(this.page, creds);
  }

  // Log in by driving the same resource API the form uses (robust; used to set
  // up an authenticated session without form-timing flakiness).
  async login(userid, password) {
    await this.open();
    const creds = userid ? { userid, password } : config.credentials;
    return apiLogin(this.page, creds);
  }

  async state() {
    return authState(this.page);
  }
}

module.exports = LoginPage;
