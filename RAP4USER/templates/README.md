# Legacy prototype templates (AngularJS)

This directory holds a snapshot of the **old AngularJS prototype templates**
(`Box-*.html`, `Atomic-*.html`, `View-*.html`, `interface.controller.js`,
`routeProvider.config.js`) from RAP4 / prototype-framework v1.x. They are kept for
historical reference and are **not** the templates used by the current prototype.

The current prototype framework renders interfaces with **Angular** templates that
are generated into the Docker image (`ampersand proto --frontend-version Angular`),
not from the files in this folder.

## Where the documentation lives now

The reference that used to be in this README has moved to the places that own it:

- **Built-in BOX templates and their annotations** (`FORM`, `TABLE`, `TABS`, `RAW`,
  `PROPBUTTON`, `FILTEREDDROPDOWN`, `SELECT`, …) — in the prototype framework docs:
  `docs/reference-material/built-in-box-templates.md`
  ([AmpersandTarski/prototype](https://github.com/AmpersandTarski/prototype)).
- **Built-in VIEW templates** (`LINKTO`, `PROPERTY`, `FILEOBJECT`) — prototype
  framework docs: `docs/reference-material/built-in-view-templates.md`.
- **The interface language** — `INTERFACE`/`BOX` layout, CRUD annotations,
  `VIEW … HTML TEMPLATE`, `LINKTO` syntax — in the Ampersand docs:
  `docs/reference-material/interfaces.md`
  ([AmpersandTarski/Ampersand](https://github.com/AmpersandTarski/Ampersand)).

> Note: the template names in the old reference are out of date — e.g.
> `OBJECTDROPDOWN`/`VALUEDROPDOWN` are now a single `FILTEREDDROPDOWN`, and
> `STRONG`/`URL` no longer exist as VIEW templates. Use the documentation linked
> above.
