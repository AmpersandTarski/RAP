# RAP op prototype-framework v3.4.0, dat Ampersand-compiler v6.10.1 meebrengt (D17, aanname A2).
# Generic v2 Angular frontend (D18), after the v2 example project Dockerfile
# (PrototypeFramework/test/projects/project-administration). Build context: RAP4/.
#
#   docker build -t ampersandtarski/ampersand-rap:local RAP4

# Het framework, gepind op de gepubliceerde versie. Het brengt zijn eigen compiler
# mee (v6.10.1) en aanvaardt geen oudere, dus een aparte compilertrap is overbodig;
# de dienst in docker-compose.yml draait ampersandtarski/ampersand:v6.10.1, dezelfde
# compiler. Het image is amd64-only; op arm64 draait het geëmuleerd.
FROM --platform=linux/amd64 ampersandtarski/prototype-framework:v3.4.0

# Tools RAP needs to deploy user prototypes (docker CLI + kubectl) and to
# render conceptual diagrams (graphviz).
RUN apt-get update \
  && apt-get install -y --no-install-recommends docker.io graphviz curl ca-certificates \
  && curl -fsSL -o /usr/local/bin/kubectl "https://dl.k8s.io/release/$(curl -fsSL https://dl.k8s.io/release/stable.txt)/bin/linux/amd64/kubectl" \
  && chmod +x /usr/local/bin/kubectl \
  && rm -rf /var/lib/apt/lists/*

# Project sources (model, templates, customizations).
COPY . /usr/local/project/

# Project box-templates must be present before compilation so that any
# `VIEW ... HTML TEMPLATE` references resolve during generation (v2 pattern).
RUN mkdir -p /var/www/templates \
  && cp -rv /usr/local/project/templates/. /var/www/templates/ 2>/dev/null || true

# --- Two-step generation (v2) ------------------------------------------------
# Backend JSON model + PHP  ->  /var/www/backend
# NOTE: no --build-recipe (the v1 "RAP" recipe omits the PrototypeContext
# metapopulation that v2 needs, e.g. interface labels). The v2 default recipe
# matches the framework's example projects.
RUN ampersand proto --no-frontend /usr/local/project/RAP4.adl \
  --proto-dir /var/www/backend \
  --crud-defaults cRud \
  --verbose

# Angular frontend source  ->  /var/www/frontend/src/app/generated
RUN ampersand proto --frontend-version Angular --no-backend /usr/local/project/RAP4.adl \
  --proto-dir /var/www/frontend/src/app/generated \
  --crud-defaults cRud \
  --verbose

# --- Backend customizations --------------------------------------------------
# The backend customization model is API-compatible between v1 and v2:
# project.yaml (already v2-style: global.productionEnv, frontend.homePage Angular
# route, rbac.*) and ExecEngine::registerFunction(string, Closure) are unchanged.
RUN cp -v /usr/local/project/customizations/config/project.yaml /var/www/backend/config/project.yaml \
  && cp -rv /usr/local/project/customizations/bootstrap/files/. /var/www/backend/bootstrap/files/ \
  && (cp -rv /usr/local/project/customizations/extensions/. /var/www/backend/extensions/ 2>/dev/null || true)

# --- Frontend patch: honor navTo after login/logout --------------------------
# The framework's HTTP interceptor reacts to `sessionRefreshAdvice` by reloading
# the CURRENT page, ignoring the `navTo` the backend returns. After a SIAM login
# that means it reloads /login -- which is FOR Anonymous, so the now-authenticated
# user gets a 403 and is stuck on the login page. We make the interceptor navigate
# to navTo when present (e.g. /myscripts after login, /login after logout) and
# only fall back to reload otherwise. Fail the build if the upstream code moved.
RUN INT=/var/www/frontend/src/app/backend/http-interceptors/logging-interceptor.ts \
  && grep -q 'setTimeout(f, 4000)' "$INT" \
  && sed -i 's#await new Promise((f) => setTimeout(f, 4000));#if ((patchResponse as any).navTo) { window.location.assign((patchResponse as any).navTo); return; }\n            await new Promise((f) => setTimeout(f, 4000));#' "$INT" \
  && grep -q 'window.location.assign' "$INT"

# Password fields only save on an explicit "floppy" click (no autosave), which
# makes the login form a four-step affair. Autosave the password on blur so the
# natural flow works: type userid, type password, click Login (the click blurs
# the password, saving it, before the login PROP is set).
RUN PWD=/var/www/frontend/src/app/shared/atomic-components/atomic-password/atomic-password.component.html \
  && grep -q 'Passwords are not stored securely' "$PWD" \
  && sed -i 's#pTooltip="Passwords are not stored securely"#pTooltip="Passwords are not stored securely"\n            (onBlur)="patchPassword()"#' "$PWD" \
  && grep -q 'onBlur' "$PWD"

# --- Build Angular frontend --------------------------------------------------
WORKDIR /var/www/frontend
# CAVEAT (D18): RAP's custom v1 AngularJS HTML-TEMPLATE views (View-ACE for the
# ACE script editor, ShowConceptualDiagram, Rechtsgrondlink) are NOT Angular v2
# components. If `ng build` fails on them, remove those VIEW...HTML TEMPLATE
# declarations from the model (generic rendering) and reintroduce them later as
# proper v2 components — that is the deferred custom-frontend work.
RUN npx ng build
RUN cp -r /var/www/frontend/dist/prototype-frontend/* /var/www/html
