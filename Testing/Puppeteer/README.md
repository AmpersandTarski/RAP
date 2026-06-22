# RAP user-journey tests (Puppeteer)

Automated, on-demand **regression tests** that drive the RAP web app the way a
user would (Puppeteer + Jest). This directory is the **infrastructure only** — a
green smoke baseline plus the structure to add real user-journeys on top.

> Why a separate, deliberately-structured suite? Browser tests rot faster than
> any other test: selectors drift, flows change, flakiness creeps in. The whole
> layout below exists to keep that maintenance cost low. Read "Maintainability"
> before adding a journey.

## Run it (on demand)

```bash
cd Testing/Puppeteer
npm install                 # one-time; downloads a pinned Chromium
npm test                    # headless, against http://localhost:8088
npm run test:headed         # watch the browser
npm run test:slow           # watch, slowed down (SLOWMO=80ms)
```

Point it at any target without changing a line of test code:

```bash
RAP_BASE_URL=https://rap.cs.ou.nl npm test        # a live host
RAP_BASE_URL=http://localhost:8080 npm test        # a k8s port-forward
```

Everything configurable is an env var (see `config.js`): `RAP_BASE_URL`,
`RAP_USERID`, `RAP_PASSWORD`, `HEADLESS`, `SLOWMO`, `NAV_TIMEOUT`, `EL_TIMEOUT`.

## Layout

```
Testing/Puppeteer/
├── config.js                  # single source of truth: URLs, routes, creds, timeouts (env-driven)
├── jest.config.js             # Jest + the screenshot-on-failure environment
├── jest-puppeteer.config.js   # browser launch options (headless, sandbox, slowMo)
├── pages/                     # Page Object Model — ALL selectors live here
│   ├── BasePage.js            #   shared navigation/wait/click helpers + selector strategy
│   ├── HomePage.js            #   the app shell / landing page
│   └── LoginPage.js           #   TEMPLATE for the (deferred) SIAMv4 login
├── journeys/                  # the tests — one file per user-journey
│   └── smoke.test.js          #   baseline: app boots + backend answers
├── support/
│   ├── setup.js               #   per-journey timeout
│   └── ScreenshotEnvironment.js  # drops a screenshot + html into artifacts/ on any failure
└── artifacts/                 # (git-ignored) failure screenshots & page dumps
```

## Add a user-journey

1. **Model the pages, not the steps.** For each screen the journey touches, add
   (or extend) a Page Object under `pages/`. Put every selector and every
   interaction there — never in the journey file.
2. **Write the journey as prose.** Create `journeys/<name>.test.js`. It should
   read as a sequence of high-level intentions that call page-object methods:

   ```js
   const ScriptsPage = require('../pages/ScriptsPage');
   it('a student compiles a script and sees the result', async () => {
     const scripts = new ScriptsPage(page);
     await scripts.open();
     await scripts.createScript('CONTEXT Demo ... ENDCONTEXT');
     await scripts.compile();
     expect(await scripts.lastResultOk()).toBe(true);
   });
   ```
3. **Run it** with `npm run test:headed` while developing, `npm test` in CI.

## Maintainability principles (the point of this directory)

- **Page Object Model.** Selectors live in `pages/`, nowhere else. A UI change
  touches one page object; journeys are unaffected.
- **Config-driven, never hard-coded.** No URLs or credentials in journeys — they
  come from `config.js`, which reads env vars. The same suite runs against local,
  k8s and live unchanged.
- **Stable selectors.** Prefer `data-testid` attributes (`BasePage.byTestId`).
  Ask the frontend devs to add them on the elements journeys touch; they decouple
  tests from styling and copy. Use visible text only as a last resort.
- **Independent journeys.** Each test file gets a fresh, isolated browser context
  (`jest-puppeteer.config.js`), so order never matters and one failure does not
  cascade.
- **Debuggable failures.** Every failing step auto-saves a full-page screenshot
  and the page HTML to `artifacts/`. Triage a red CI run from the artifacts, not
  by re-running locally.
- **Small surface.** Keep the page objects thin and the journeys few but
  meaningful (the high-value flows), so the suite stays fast and cheap to keep
  green.

## Current status

- ✅ Infrastructure + smoke baseline (app boots, backend answers). Run it against
  the local docker-compose RAP (`http://localhost:8088`).
- ⏸️ **Login-gated journeys** (create/compile a script, browse the Atlas, the
  Atlas editor, real-time term-checking) wait on the SIAMv4 ↔ v2 login wiring
  (see `docs/architecture-interactive-editor.md`, D20). `pages/LoginPage.js` is a
  ready template: fill in the selectors and remove the `throw` once login works.

## Related test suites

`../Gatling` (load), `../RobotFramework` (keyword-driven browser, also Page-Object
based), `../SpecFlow` (C# BDD). This Puppeteer suite covers UI user-journeys for
fast, on-demand regression.
