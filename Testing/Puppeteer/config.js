'use strict';
const path = require('path');

// ---------------------------------------------------------------------------
// Central, environment-driven configuration.
//
// The SAME journey suite must run unchanged against every target: local
// docker-compose, a k8s port-forward, or a live host. So nothing here is
// hard-coded in journeys or page objects — they read from this single file,
// and this file reads from environment variables (with safe local defaults).
//
//   RAP_BASE_URL   base URL of the RAP app        (default http://localhost:8088)
//   RAP_USERID     demo login user                (default stefj)
//   RAP_PASSWORD   demo login password            (default welkom)
//   HEADLESS       'false' to watch the browser   (default headless)
//   SLOWMO         ms to slow each action down    (default 0)
//   NAV_TIMEOUT    navigation timeout in ms       (default 30000)
//   EL_TIMEOUT     element wait timeout in ms      (default 10000)
// ---------------------------------------------------------------------------

const baseUrl = (process.env.RAP_BASE_URL || 'http://localhost:8088').replace(/\/+$/, '');

module.exports = {
  baseUrl,

  // Angular (v2) routes (path-based, lowercase). Keep route strings here.
  routes: {
    home: '/',
    login: '/login',
    myScripts: '/myscripts', // the post-login landing page
    myAccount: '/myaccount',
  },

  // Backend API endpoints. The login endpoints are the SAME resource API the
  // Angular login form drives, so logging in through them exercises the real path.
  api: {
    navbar: '/api/v1/app/navbar',
    loginResource: '/api/v1/resource/SESSION/1/Login',
    openapi: '/api/v1/openapi.json',
  },

  // The framework session cookie (reused to keep one login across journeys).
  sessionCookie: 'PHPSESSID',

  // Demo credentials. NEVER put real secrets here — override via env in CI.
  credentials: {
    userid: process.env.RAP_USERID || 'stefj',
    password: process.env.RAP_PASSWORD || 'welkom',
  },

  timeouts: {
    navigation: Number(process.env.NAV_TIMEOUT || 30000),
    element: Number(process.env.EL_TIMEOUT || 10000),
  },

  // Failure artifacts (screenshots, html) land here. Git-ignored.
  artifactsDir: path.join(__dirname, 'artifacts'),
};
