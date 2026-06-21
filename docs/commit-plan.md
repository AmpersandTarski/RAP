# Commit-plan — interactieve RAP (compiler 5.6.0 + prototype-framework v2.1.0)

Het uitvoeringsplan voor de klus uit [architecture-interactive-editor.md](architecture-interactive-editor.md).
De agent voert dit zelfstandig uit en houdt zich eraan. **Regel: vóór elke commit een keten-test** om
ketenfouten vroeg te vangen. Werkbranch: `feature/interactive-editor`.

## Vastgestelde uitgangssituatie (recon, juni 2026)

- **Docker** beschikbaar (v29.3.0, compose v5.1.2); compiler draaibaar via image (amd64-emulatie op arm64).
- **Nieuwe compiler:** image `ampersandtarski/ampersand:v5.6.0` (geverifieerd v5.6.0). RAP bakt die straks zelf in.
- **Nieuw framework:** `ampersandtarski/prototype-framework:v2.1.0` — **major upgrade** van het huidige
  `v1.18.1`. v2 heeft een **Angular-frontend** (geen AngularJS-templates meer), herstructureerde backend
  (`backend/src/Ampersand/Controller`, `backend/bootstrap/api/*.php`), en **OpenAPI-publicatie**
  (`GET /api/v1/openapi.json` + Swagger UI op `/api/v1/docs`). Dat laatste = "model is contract" (D16).
- **RAP compileert nog niet** onder v5.6.0: **3 begrensde type-fouten** (issue #1417-disambiguation, strenger):
  1. `src/RAP4_AccountMgt.ifc:72` — nullary `_SESSION` zonder concreet type.
  2. `src/Scripts.ifc:10` — INTERFACE `MyScripts`: concept `A` komt nergens voor.
  3. `src/RAP4.ifc:22` — ambiguïteit `name` (`Interface*InterfaceName` vs `ObjectDef*ObjectName`).
  (Meer kunnen opduiken na het fixen; oppervlak lijkt klein.)
- De werktree bevat al een gedeeltelijke modernisering (SIAMv4 + src) uit een eerdere sessie; die nemen we mee.

## Keten-test-niveaus

| Niveau | Test | Wanneer |
| --- | --- | --- |
| T1 compile | `docker run … ampersandtarski/ampersand:v5.6.0 check RAP4.adl` slaagt | elke .adl/.ifc-wijziging |
| T2 generate | `ampersand proto RAP4.adl --build-recipe RAP` slaagt | na T1, vóór framework-werk |
| T3 image | `docker compose build rap4` slaagt | na Dockerfile/customizations |
| T4 run | `docker compose up`; RAP bereikbaar, login, script uploaden+compileren, Atlas tonen | vóór elke fase-afsluiting |
| T5 daemon | compiler `stack build`; `curl` op `/translate` en `/fspec` | daemon-werk |
| T6 round-trip | RAP → daemon term-check geeft diagnostics/codefragment terug in de UI | wiring |

## Fasen en commits

Elke regel = (beoogde) commit, met de keten-test die eraan voorafgaat.

### Fase 0 — Plan & ontwerp *(deze commit)*
- `docs: commit-plan + architectuur (D16, v2/OpenAPI-bevindingen)` — T-nvt (docs).

### Fase 1 — RAP compileert onder compiler 5.6.0
- `fix(rap): carry over modernization WIP` — baseline. T1 (laat de 3 resterende fouten zien).
- `fix(rap): disambiguate _SESSION in RAP4_AccountMgt.ifc` — T1.
- `fix(rap): repair INTERFACE MyScripts (Scripts.ifc)` — T1.
- `fix(rap): disambiguate name signatures in RAP4.ifc` — T1.
- `fix(rap): resolve remaining type errors` (iteratief) — T1 groen.
- `chore(rap): RAP compiles & generates under v5.6.0` — **T2 groen**.

### Fase 2 — RAP op prototype-framework v2.1.0
- `build(rap): base image → prototype-framework:v2.1.0 + bake compiler v5.6.0` — T3.
- `refactor(rap): port custom backend (ExecEngine PHP) to v2 backend layout` — T3.
- `refactor(rap): port build (composer/gulp→v2 toolchain)` — T3.
- `refactor(rap): migrate Atlas/RAP UI customizations to v2 Angular frontend` *(grootste post)* — T3.
- `chore(rap): RAP runs on v2.1.0` — **T4 groen** (login, upload, compile, Atlas).

### Fase 3 — Daemon `ampersand serve` (in `~/git/Ampersand`)
- `feat(daemon): ToJSON for Load/Severity` — unit.
- `feat(daemon): add warp/servant HTTP server skeleton (ampersand serve)` — T5 (health).
- `feat(daemon): POST /translate (term → diagnostics|codefragment)` — T5.
- `feat(daemon): POST /fspec (full dump → FSpec twin, via AtlasImport)` — T5.
- `feat(daemon): register `serve` command + Dockerfile` — image build.

### Fase 4 — Containeriseren + bedraden
- `build: ampersand-daemon service + rap_compute network (lazy start, D15)` — T3 (daemon-image).
- `feat(rap): ExecEngine call to daemon /translate; UI shows result` — T6.
- `chore: term-typecheck round-trip works end-to-end` — **T6 groen**.

### Fase 5 — Kubernetes
- `build(k8s): daemon Deployment + ClusterIP-Service; rap→daemon via service-naam` — manifest-lint.

### Fase 6 — Atlas-editor (werkstroom A)
- `feat(compiler): wire atlas-import command (runner+opts+register)` — T5.
- `feat(rap): Atlas population export interface (port Simon)` — T2.
- `feat(rap): ExecEngine glue Generate/Convert via daemon cap 1/2` — T6.
- `chore: Atlas round-trip works` — T4/T6.

### Fase 7 — Rapport
- `docs: RAP architecture as a scientific article` — final.

## Werkwijze-afspraken
- Branch `feature/interactive-editor`; nooit direct op `main`.
- Compiler-werk in `~/git/Ampersand` (eigen branch daar).
- Commit pas na de bijbehorende keten-test; faalt die, eerst tracen (CLAUDE.md §4), dan fixen.
- Autonome keuzes worden in het beslissingenlog van het architectuurdoc bijgeschreven.
- "Klaar" = T4 + T6 groen gezien, en het rapport (Fase 7) af.
