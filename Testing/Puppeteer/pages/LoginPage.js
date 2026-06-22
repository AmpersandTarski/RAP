'use strict';
const BasePage = require('./BasePage');
const config = require('../config');

// Page Object TEMPLATE for the RAP login screen (SIAMv4 user/password login).
//
// Login through the v2 Angular UI is not wired yet (the SIAMv4 ↔ v2 session
// integration is deferred — see docs/architecture-interactive-editor.md, D20).
// This template shows the intended shape so the first "log in" journey is a
// small edit once login works: fill in the real selectors below (prefer
// data-testid) and drop the throw.
class LoginPage extends BasePage {
  async open() {
    return this.goto(config.routes.login);
  }

  // TODO: replace with the real selectors once the v2 login UI is in place.
  selectors() {
    return {
      userid: this.byTestId('login-userid'),
      password: this.byTestId('login-password'),
      submit: this.byTestId('login-submit'),
    };
  }

  async login(userid = config.credentials.userid, password = config.credentials.password) {
    throw new Error(
      'LoginPage.login is a template: wire the selectors in selectors() and remove this throw ' +
        'once the v2 Angular login UI is available (D20).'
    );
    // const s = this.selectors();
    // await this.type(s.userid, userid);
    // await this.type(s.password, password);
    // await this.click(s.submit);
  }
}

module.exports = LoginPage;
