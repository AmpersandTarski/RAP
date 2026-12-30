# RAP-architectuur — naar een interactieve specificatie-editor

Handoff/overzichtsdocument voor de overkoepelende klus: RAP omvormen van een batch-tool naar een
**interactieve editor** met (a) de **Atlas als structurele editor** van functionele specificaties en
(b) **real-time typechecken van losse termen** via een aparte **Ampersand-daemon-container**.

Geschreven juni 2026. Bronnen: [docker-compose.yml](https://github.com/AmpersandTarski/RAP/blob/main/docker-compose.yml),
[docs/rap-deployment.md](rap-deployment.md), de Ampersand-compiler (`~/git/Ampersand`, v5.5.6), en het
Atlas-editor-handoff (`…/afstudeerders en promovendi/Roozendaal, Simon van/voortzetting.md`).

> **Single source of truth** voor de doel-architectuur van deze klus. De container-/deployment-as-is
> blijft beschreven in [rap-deployment.md](rap-deployment.md); dit document beschrijft het *verschil*
> (to-be) en hangt de twee werkstromen aan elkaar.

---

## 0. Beslissingen

| #   | Beslissing                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | Status             |
| --- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------ |
| D1  | De doel-architectuur leggen we vast in **dit aparte handoff-doc** (niet in rap-deployment.md, niet in Simon's ArchiMate).                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | ✅ vast             |
| D2  | Alle diagrammen in .md-bestanden in **Mermaid**.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     | ✅ vast             |
| D3  | **Eén daemon bedient straks zowel VS-code als RAP**: we hergebruiken de bestaande daemon-kern en bouwen er een tweede (netwerk-)front-end op.                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | ✅ vast             |
| D4  | Protocol RAP↔daemon: **eerst HTTP/JSON, daarna LSP**. `Load` is in beide gevallen de payload.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | ✅ vast             |
| D5  | Daemon is **stateful** (houdt de FSpec-twin in geheugen) maar **herleidbaar** uit de SoT — geen gezaghebbende staat in de daemon.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | ✅ vast             |
| D6  | Oplevervolgorde: **eerst B (daemon), daarna A (Atlas-editor)**.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | ✅ vast             |
| D7  | **Communicatie is peer-to-peer**: zowel RAP als de compiler is client én server (zie §3B).                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | ✅ vast             |
| D8  | **MariaDB is de single source of truth; de compiler muteert de DB nóóit rechtstreeks, alleen via RAP's API.**                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | ✅ vast             |
| D9  | Twin-synchronisatie: **pull-based met versionering** (daemon refetcht de dump als zijn twin verouderd is). Geen push/broker in v1.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | ✅ vast             |
| D10 | De daemon authenticeert bij RAP als **service-principal** (SIAM4-rol); interne calls naar servicenaam `rap4` op `rap_compute`, geen Traefik/TLS.                                                                                                                                                                                                                                                                                                                                                                                                                                                                     | ✅ vast             |
| D11 | **Schaal: één daemon met sessies** — één twin per scriptversie in geheugen. Horizontaal opschalen pas later.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         | ✅ vast             |
| D12 | **Real-time op expliciete actie** (knop), niet per toetsaanslag.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     | ✅ vast             |
| D13 | **Schrijfrechten voor cap 2 regelen we aan de RAP-kant met Ampersands bestaande CRUD-mechanisme op interfaces** (geen aparte autorisatielaag in de daemon).                                                                                                                                                                                                                                                                                                                                                                                                                                                          | ✅ vast             |
| D14 | **Kubernetes-pendant in scope**: docker-compose én k8s krijgen de daemon-service.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | ✅ vast             |
| D15 | **Geen harde cyclische `depends_on`**: de daemon laadt zijn twin *lazy* bij de eerste vraag, met retry — RAP en daemon starten onafhankelijk.                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | ✅ vast             |
| D16 | **Koppelvlak = RAP's REST-API.** Schrijven uitsluitend via de API (D8); de compiler praat niet met RAP's interne services/DB. Lezen mag later via een RAP-eigen export-endpoint, nooit direct op de DB.                                                                                                                                                                                                                                                                                                                                                                                                              | ✅ vast             |
| D17 | Bouwen met **compiler `ampersandtarski/ampersand:v5.6.0`** en **`prototype-framework:v2.1.0`**; RAP eerst hierheen upgraden. v2 levert **OpenAPI** (`openapi.json` + Swagger UI) — dat wordt het machine-leesbare API-contract voor de daemon (cap 1/2).                                                                                                                                                                                                                                                                                                                                                             | ✅ vast             |
| D18 | **Phase 2-descoping:** RAP eerst op v2 met de **generieke Angular-frontend** (interfaces renderen out-of-the-box) + de essentiële **backend-customizations** (ExecEngine-PHP voor compile/deploy/Atlas). De custom AngularJS-UI (ACE-script-editor, home-page, syntax-highlighting in `customizations/public/app/`) draagt niet over naar v2-Angular en komt **later** als aparte frontend-klus. Reden: de klus-doelen (daemon + Atlas-editor) hangen niet aan UI-pariteit; zo wordt v2 haalbaar.                                                                                                                    | ✅ vast (autonoom)  |
| D19 | **Editor: Monaco ín RAP** (VS-code's editor-engine als Angular-component) vervangt ACE — behoudt zero-install browser, sluit de daemon-round-trip (Monaco→RAP→daemon `/translate`→squiggles), en later Monaco↔LSP (D4). "RAP ín VS-code" is een complementair tweede spoor voor power-users via de bestaande extensie (die we naar de HTTP/LSP-daemon upgraden i.p.v. terminal-parsing). De daemon (D3) bedient beide. Dit vult het uitgestelde frontend-werk van D18 in voor de editor.                                                                                                                             | ✅ vast             |
| D20 | **SIAMv4 blijft RAP's auth en wordt as-is mee-gedeployd; de auth↔v2-frontend-integratie is uitgesteld.** SIAM werkt op modelniveau (sessie krijgt `sessionIsAnon`+Anonymous-rol), maar de generieke v2-navbar leest de framework-rol-tabellen (`prototypecontext.sessionActiveRoles`), niet die van SIAM. UI-login hoort bij het uitgestelde frontend-werk (D18/D19). Niet nu wijzigen.                                                                                                                                                                                                                              | ✅ vast (Stef)      |
| D21 | **Opgelost (juni 2026): SIAMv4-login werkt in de v2-frontend, functioneel gelijk aan RAP4.** Drie gekoppelde fixes: (1) `PrototypeContextBridge.adl` spiegelt SIAM's sessie-rollen naar `PrototypeContext.sessionActiveRoles` (`roleEquiv` + 2× `ENFORCE`); (2) `RAP4_Login.ifc` tekent het login-formulier met v2-widgets (`BOX <FORM>` op stabiele `"_SESSION"[SESSION]`-root i.p.v. SIAM's v1-`<RAW>/<TABLE>` die leeg rendert); (3) NavTo lowercase (`/myscripts`, `/login`). Bewezen: login → rollen actief → navbar → landing op MyScripts. Regressietest `Testing/Puppeteer/journeys/login.test.js` dekt het. | ✅ gebouwd (Claude) |
| D22 | **Opgelost (juni 2026): user-journey 1 werkt — nieuw script → compile → Atlas toont de relatie.** Twee minimale, RAP4-getrouwe backend-fixes in `customizations/bootstrap/files/ExecEngineFunctions.php`, geen modelwijziging: (1) **data-path** — v2 verplaatste de data-dir naar `/var/www/data` (sibling van `global.absolutePath`=`/var/www/backend`); RAP gebruikt nu de framework-API `getDataDirectory()` i.p.v. de v1-aanname `absolutePath.'/data'`. (2) **Atlas-load brug** — de meatgrinder (`build-recipe Grind`) schrijft sinds v5.1.2 genamespacede namen (`FormalAmpersand.X`); `makeAtlas` strijkt dat ene prefix en slaat concepten/relaties **buiten RAP's bewuste metamodel-subset** over (bv. `ctxds`, lege meta-concepten), zichtbaar gelogd. **Recipe ongewijzigd.** Bewezen: `Try.adl` (`RELATION r[A*A]`) → compile → Atlas → context `Try` met concept `A` en precies één relatie. Regressietest `Testing/Puppeteer/journeys/script-to-atlas.test.js` (gevalideerd: faalt op de oude baseline, slaagt met de fix). | ✅ gebouwd (Claude) |
| D23 | **Uitgesteld (bewust, foutrisico): de schone namespace-aanpak en losstaande frontend-vernieuwingen.** (a) De handmatige kale FormalAmpersand-kopie in `RAP4.adl` (PATTERN "Static relations from FormalAmpersand") is **geen pure kopie**: bewuste constraint-relaxaties (RAP `[UNI]` waar FA `[UNI,TOT]`), `PFInterface/PFLabel` (= PrototypeContext-interface, hernoemd om botsing in één kale namespace te vermijden), en RAP-eigen brugrelaties (`conceptualDiagram`, `basePath`). RAP is een **passieve container**; het echte FA (via `INCLUDE`/`RAP`-recipe) zou z'n **invarianten** meebrengen die op gegrinde data afvuren. Daarom blijft de brug van D22 staan tot het namespace-verhaal in Ampersand rijper is. (b) Framework-fixes **niet** doorgevoerd, want login werkt al via bestaande Dockerfile-patches: **#1** interceptor negeert backend-`navTo` (`logging-interceptor.ts`); **#2** v2 verloor v1's **form-niveau atomic commit** (patch-queue) — de submit-PROPBUTTON zou openstaande veld-edits moeten flushen (leunend op het bestaande `pendingPatches`), zodat het veilige password-default (expliciet opslaan, géén blur-autosave) behouden blijft. **Journey-stappen 6–7** (relatie via Atlas toevoegen + round-trip naar script) = reverse-meatgrinder / interactive-editor-feature (werkstroom A), geen oude-RAP4-gedrag → hoort hier. | ⏸️ uitgesteld (Stef) |
| D24 | **Doel-architectuur (Stef, juni 2026): digital triplet + event-twinning.** Eén Ampersand-model in drie synchroon-gehouden serialisaties — **T1** Atlas-populatie (RAP MariaDB, FormalAmpersand-metamodel), **T2** broncode (`.adl` in de editor, `content[ScriptVersion*ScriptContent]`), **T3** FSpec-twin (compiler-service). Bewerken gebeurt in de **Atlas**; de compiler houdt zijn twin synchroon en typecheckt onmiddellijk. **Op den duur** vervangt de Atlas de editor: T2 wordt een gegenereerde view (`showP`) en de **autoriteit kantelt** van `.adl` naar de populatie; tot dan blijft de triplet consistent. De zes transformaties bestaan al (`makeAtlas`, daemon `/check`, `/import`, cap 1 `AtlasImport`→`pCtx2Fspec`, `/translate`); het nieuwe werk is de **event-laag T1-edit → T3**. Herziet **D9** (pull → event/save-push) en **D12** (knop → save-getriggerd, géén per-toetsaanslag). Granulariteit = **save-knop = optimistische transactie** (zie D25). Eerste Simon-increment = **A+B-fusie** (Atlas-edit → daemon `/translate` → verdict), ná D25. | ✅ vast (Stef) |
| D25 | **Framework-feature (Stef, juni 2026): per-interface transactiemodus `Transactional` (default) vs `Direct`.** In het **PrototypeFramework** (reguliere functionaliteit, géén RAP-customization). **Transactional:** de interface opent een DB-transactie bij het **eerste schrijvende event**; de **SAVE**-knop wordt pas actief als afsluiten **géén invariant-overtredingen** geeft; **CANCEL** = rollback; **wegnavigeren** = rollback (transactiegrens is altijd tot één interface beperkt → wegnavigeren makkelijk te bewaken). **Direct:** huidig gedrag (elke edit commit meteen als consistent). Framework ondersteunt **beide**, **instelbaar**, **runtime-wijzigbaar**; init-default = **Transactional**. **Later** levert de compiler de modus in de interface-spec. Vroeger had v1 form-niveau atomic commit (patch-queue); v2 raakte dat kwijt (zie D23b#2) — dit herstelt en generaliseert het. **Doe dit eerst**, smoke-test = de huidige eerste user-story; **daarna** Simons werk (D24 A+B-fusie). | ✅ gebouwd (compiler v5.9.0 `TRANSACTIONAL INTERFACE`, framework v2.4.0, modelgestuurd sinds v2.4.3; zie [plan-atlas-als-editor.md](plan-atlas-als-editor.md) §2) |

---

## 1. Het geheel in één plaat

De klus heeft **twee functionele doelen** die **één technische kern** delen: de Ampersand-compiler-internals
(parser `pTerm` + type-checker/disambiguation) moeten een **losse term**, niet alleen een heel script,
kunnen verwerken.

```mermaid
flowchart TB
  subgraph rap["RAP (browser-UI)"]
    atlas["Atlas-editor\n(structureel)"]
    script["Script-editor\n(tekst, losse termen)"]
  end
  subgraph compiler["Ampersand-compiler"]
    batch["batch (embedded CLI in rap4)\n• atlas-import JSON → .adl\n• compile script → prototype"]
    daemon["daemon (NIEUW, aparte container)\n• parse + typecheck losse term\n• FSpec = digital twin in geheugen"]
  end
  db[("MariaDB\n= single source of truth")]
  atlas -->|"(A) populatie ⇄ script"| batch
  script -->|"(B) term → diagnostics / codefragment"| daemon
  rap === db
  daemon -. twin afgeleid van .-> db
```

- **(A) Atlas-editor round-trip** — zie het detail-handoff `voortzetting.md`. Gebruikt de compiler
  in **batch** (`atlas-import`/`export`). Status: alle drie de puzzelstukken bestaan, geen ervan op
  de hoofdlijn (zie §6).
- **(B) Real-time term-typecheck** — nieuw. Vereist een **service-variant** van de compiler.

Beide leunen op dezelfde compiler-internals. Het loont om ze als één programma te plannen, maar ze
kunnen onafhankelijk worden opgeleverd.

**Verbindend principe (digital twin).** In de to-be situatie is **MariaDB (via RAP) de single source
of truth**. De **FSpec in de compiler is een digital twin** daarvan: een in-geheugen afspiegeling die
altijd uit de SoT herleidbaar is en zelf nooit gezaghebbend. Daarvoor moet de compiler **RAP's API
kunnen zien én bedienen** — het wordt een volwaardige peer van RAP, geen passieve hulpfunctie.
De communicatie tussen de twee containers is daarmee **tweerichtings** (§3B).

---

## 2. As-is container-architectuur

Uit [docker-compose.yml](https://github.com/AmpersandTarski/RAP/blob/main/docker-compose.yml). **Ampersand heeft nu nog geen eigen container**: de
compiler is een CLI-binary die in de `rap4`- en `user-prototype`-images is *ingebakken*
(`COPY --from=ampersandtarski/ampersand /bin/ampersand`). RAP roept hem per actie als los proces aan.

```mermaid
flowchart TB
  user([Browser]) -->|https| traefik
  subgraph net_proxy["netwerk: proxy (extern)"]
    traefik["traefik\n(reverse proxy :80/:443)"]
    rap4["rap4\n(RAP-app + embedded ampersand CLI)"]
    enroll["enroll (demo)"]
    pma["phpmyadmin"]
  end
  subgraph net_db["netwerk: rap_db (extern)"]
    db[("db\nMariaDB 10.4")]
  end
  subgraph net_test["netwerk: testchannel"]
    gatling["test-elf (gatling)"]
  end
  traefik --> rap4 & enroll & pma
  rap4 --> db
  enroll --> db
  pma --> db
  gatling --> rap4
  rap4 -.->|docker.sock / k8s API| proto["user-prototype(s)\n(dynamisch, ~1u, embedded ampersand)"]
  rap4 -.- vol1[("vol: rap4-data")]
  db -.- vol2[("vol: db-data")]
  traefik -.- vol3[("vol: letsencrypt")]
```

| Container            | Image                         | Rol                                                                    | Netwerk                    |
| -------------------- | ----------------------------- | ---------------------------------------------------------------------- | -------------------------- |
| traefik              | traefik:v2.2                  | reverse proxy / TLS                                                    | proxy                      |
| **rap4**             | ampersandtarski/ampersand-rap | de RAP-app; **bevat ampersand-CLI**; spawnt prototypes via docker.sock | proxy, rap_db, testchannel |
| db                   | mariadb:10.4                  | persistente opslag                                                     | rap_db                     |
| phpmyadmin           | phpmyadmin                    | DB-inspectie                                                           | proxy, rap_db              |
| enroll               | ampersandtarski/enroll        | demo-applicatie                                                        | proxy, rap_db              |
| dummy-user-prototype | rap4-user-prototype           | image-preload (warm cache)                                             | —                          |
| test-elf             | ampersandtarski/gatling       | load-/API-tests                                                        | testchannel                |
| user-prototype(s)    | rap4-user-prototype           | per user, tijdelijk; **bevat ampersand-CLI**                           | dynamisch                  |

Volumes: `rap4-data` (scripts/documenten), `db-data` (MariaDB), `letsencrypt` (certs).

---

## 3. To-be: de Ampersand-daemon erbij

Eén nieuwe service `ampersand-daemon`. `rap4` praat ertegenaan via een **nieuw intern netwerk**
(`rap_compute`) — **niet** via Traefik (geen externe blootstelling; alleen service-naar-service).

```mermaid
flowchart TB
  user([Browser]) -->|https| traefik
  subgraph net_proxy["netwerk: proxy (extern)"]
    traefik
    rap4
  end
  subgraph net_compute["netwerk: rap_compute (NIEUW, intern)"]
    rap4 -->|"RAP vraagt: /typecheck, /translate"| daemon
    daemon -->|"daemon bevraagt/bedient RAP-API (cap 1,2)"| rap4
    daemon["ampersand-daemon (NIEUW)\nlong-running compiler-service\nFSpec = digital twin (in geheugen)"]
  end
  subgraph net_db["netwerk: rap_db"]
    db[("db MariaDB")]
  end
  rap4 --> db
```

**Eigenschappen van de daemon-container:**
- Image: een nieuwe variant van het Ampersand-image die in **server-mode** draait (zie §5 — die mode
  bestaat nog niet).
- **Stateful**: houdt de FSpec-twin in geheugen, maar herleidbaar uit de SoT (D5). Geen eigen volume
  nodig; geen eigen DB-verbinding (raakt MariaDB alleen via RAP's API). Zie §3B.
- Alleen op `rap_compute`; geen Traefik-label; geen poort naar buiten.
- Health-check + `restart: always` zoals de andere services.

**Wijziging in `rap4`:** de term-typecheck-knop/het script-editor-veld roept niet langer een lokaal
`ampersand`-proces aan, maar doet een HTTP-call naar `http://ampersand-daemon:<port>/typecheck`.

---

## 3B. Communicatiemodel: RAP ↔ compiler (digital twin)

Dit is dé architectuurvraag van twee containers: hoe praten ze met elkaar? Uitgangspunt: **MariaDB is
de single source of truth (SoT)**; de **FSpec in de compiler is een digital twin** — herleidbaar,
nooit zelf gezaghebbend.

### Keuze 1 — peer-to-peer: beide zijn client én server (D7)

Het is géén eenrichtings "RAP belt de daemon". De compiler moet RAP's API ook **bevragen en bedienen**.
Dus over het interne netwerk `rap_compute`:

- **daemon als server**: RAP stelt vragen (`/typecheck`, `/translate`, `/fspec`).
- **daemon als client**: de compiler leest/schrijft de context via **RAP's REST-API**.

```mermaid
flowchart LR
  subgraph rap4["rap4 (RAP)"]
    ui["browser-UI"]
    api["REST-API\n(Ampersand-gegenereerd\nuit Contexts.ifc / Atlas population)"]
  end
  subgraph daemon["ampersand-daemon (compiler)"]
    srv["HTTP-server\n/typecheck /translate /fspec"]
    twin["FSpec\n(digital twin, in geheugen)"]
  end
  db[("MariaDB\n= single source of truth")]
  api --> db
  ui -->|"vraag: vertaal term"| srv
  srv -->|"diagnostics OF codefragmenten"| ui
  srv -.->|"cap 1: GET volledige dump"| api
  srv -.->|"cap 2: GET/PATCH context"| api
  twin -. afgeleid van .-> db
```

### Keuze 2 — één poortwachter voor de SoT (D8, door Stef gesteld)

De compiler muteert MariaDB **nooit** rechtstreeks. Alle lezen/schrijven loopt via RAP's API. Zo
blijven RAP's regelmotor en transacties gezaghebbend: precies één component (RAP) bewaakt de SoT.
De daemon is een *geprivilegieerde API-client*, geen tweede schrijver op de database.

### De drie capaciteiten, concreet

| Cap | Wat                                                      | Richting                       | Hergebruik                                                                                     |
| --- | -------------------------------------------------------- | ------------------------------ | ---------------------------------------------------------------------------------------------- |
| 1   | Volledige context-dump (JSON) → FSpec (de twin opbouwen) | daemon **GET** ← RAP-API       | = Simons `Atlas population`-interface + `AtlasImport` → `pCtx2Fspec`                           |
| 2   | Context bevragen/wijzigen                                | daemon **GET/PATCH** → RAP-API | RAP's gegenereerde Context-interfaces; schrijfrechten via Ampersands **CRUD-mechanisme** (D13) |
| 3   | Term vertalen → diagnostics óf codefragmenten            | RAP → daemon **`/translate`**  | daemon-kern `parseProject`/`pTerm` (§5), tegen de geladen twin                                 |

**Cap 1 voedt cap 3:** een losse term (`r;s`) is alleen in context te checken als de twin (FSpec)
geladen is. De term-vraag levert óf compilerfouten (`Load`-diagnostics) óf gegenereerde codefragmenten.

### Keuze 3 — twin-synchronisatie: pull + versionering (D9)

De twin moet bij de SoT blijven. Opties: *push* (RAP duwt wijzigingen) of *pull* (daemon haalt op).
**Voorstel: pull met versionering.** RAP geeft elke context-/scriptversie een id + hash; de daemon
ververst zijn twin (cap 1) zodra die verouderd is. Geen message-broker of push-kanaal in v1.
Latere optie: websockets/SSE voor real-time push van diagnostics naar de UI.

### Keuze 4 — authenticatie & adressering (D10)

De daemon authenticeert bij RAP als **service-principal** (een SIAM4-rol). De **rechten zelf regelen we
aan de RAP-kant** met Ampersands bestaande **CRUD-mechanisme op interfaces** (D13) — geen aparte
autorisatielaag in de daemon; de service-rol krijgt simpelweg de juiste `cRud`-rechten op de
context-interfaces. Interne calls gaan naar de **servicenaam** `http://rap4/api/...` op `rap_compute` —
dus **niet** via de publieke URL: geen Traefik, geen TLS, geen ingress-verbruik.

**Opstart (D15):** RAP en daemon hebben geen harde `depends_on`-cyclus. De daemon laadt zijn twin
*lazy* bij de eerste vraag (met retry als RAP nog opkomt); beide containers starten onafhankelijk.

> **Elegante eigenschap:** RAP's REST-API is door de compiler zélf gegenereerd (uit `interfaces.json`).
> Het contract dat de daemon consumeert is dus afleidbaar uit hetzelfde model — in principe kan de
> compiler een getypte client voor RAP's API genereren. Model is contract.

### Gevolg voor het containerplaatje

`rap4` en `ampersand-daemon` zitten beide op `rap_compute` en bellen elkaar over de servicenamen. De
daemon heeft **geen** Traefik-label en **geen** eigen DB-verbinding (hij raakt MariaDB alleen indirect,
via RAP's API). Zie de containers in §3.

---

## 4. Raakvlak met de Atlas-editor (werkstroom A)

De daemon en de Atlas-editor delen de compiler-internals:

- **`pTerm`** (parser voor één term) — al in gebruik in `AtlasImport.hs` (r.59) om regel-expressies te
  parsen. Dezelfde parser voedt de daemon.
- **Type-checker/disambiguation** — om een losse term `r;s` te checken is de **context van het script**
  nodig (de relatie-declaraties). Exact dezelfde context die `atlas-import` reconstrueert. De huidige
  Ampersand-checkout staat op branch **`issue-#1417-disambiguation`** — die hervormt juist de
  naam-disambiguatie, het hart van term-typechecking. Relevant: stem de daemon af op die hervorming.

**Gevolg voor de planning:** bouw de term-API bovenop dezelfde laag die `atlas-import` gebruikt
(`Input/ADL1/Parser` + de type-checker). Dan profiteren A en B van één set verbeteringen.

---

## 5. De bestaande `ampersand daemon` — wat is herbruikbaar voor RAP?

De compiler heeft al een daemon (`ampersand daemon`), gebouwd voor **VS-code**. Het is een
**ghcid-afgeleide** (`src/Ampersand/Daemon/*`, ~600 regels, "mainly copied from Neil Mitchell's ghcid").
Doel D3: **één daemon die straks zowel VS-code als RAP bedient.** Daarvoor moeten we de daemon ontleden
in een **herbruikbare kern** en een **vervangbare transport-/presentatielaag**.

### Wat de daemon nu doet

Een `.ampersand`-configbestand somt de top-bestanden op. De daemon laadt die, en bij elke
bestandswijziging draait hij `parseProject`: **parse → typecheck (`pCtx2Fspec`) → gestructureerde
diagnostics**. Het resultaat rendert hij naar de **terminal** (ANSI, vensternaam, error/warning-telling).

### De seam: het `Load`-type

De diagnostics zijn al editor-grade en transport-onafhankelijk:

```haskell
-- Ampersand/Daemon/Types.hs
data Load = Message { loadSeverity :: Severity   -- Warning | Error
                    , loadFile     :: FilePath
                    , loadFilePos  :: (Int,Int)  -- (regel, kolom), 1-based
                    , loadFilePosEnd :: (Int,Int)
                    , loadMessage  :: [String] }
          | Loading {...} | LoadConfig {...}
```

`error2Load`/`warning2Load` (Parser.hs) zetten de compiler-`CtxError`/`Warning` — die al
`filenm/linenr/colnr` dragen — om naar dit type. **Dit `Load`-type is precies de gedeelde API-payload**
voor zowel VS-code als RAP (serialiseer naar JSON).

### Herbruikbaar ✅ vs. transport-specifiek 🔁

| Element                                           | Module                     | Oordeel                                                                    |
| ------------------------------------------------- | -------------------------- | -------------------------------------------------------------------------- |
| `parseProject` (parse→typecheck→diagnostics)      | `Daemon/Parser.hs`         | ✅ **kern** — hergebruiken as-is voor "check heel script"                   |
| `Load` / `Message` / `Severity`                   | `Daemon/Types.hs`          | ✅ **kern** — wordt de gedeelde JSON-payload (`ToJSON` toevoegen)           |
| `error2Load` / `warning2Load`                     | `Daemon/Parser.hs`         | ✅ **kern** — compilerfout → diagnostic                                     |
| `.ampersand`-config (top-bestanden)               | `Daemon/Daemon.hs`         | ✅ concept herbruikbaar (per RAP-script)                                    |
| Terminal-rendering, ANSI, word-wrap, venstericoon | `Terminal.hs`, `Escape.hs` | 🔁 VS-code/CLI-front-end — **niet** voor RAP                                |
| File-watching / reload-lus                        | `Wait.hs`, `runDaemon`     | 🔁 VS-code-trigger — RAP **pusht** content via HTTP i.p.v. files te watchen |

### Doel-refactor: kern + twee front-ends

```mermaid
flowchart TB
  subgraph core["Daemon-KERN (herbruikbaar, transport-agnostisch)"]
    pp["parseProject / term-check\n→ [Load] diagnostics"]
    types["Load / Severity (+ ToJSON)"]
  end
  subgraph fe1["Front-end 1: file-watch + terminal (BESTAAT)"]
    watch["Wait.hs"] --> pp
    pp --> term["Terminal.hs (ANSI)"]
  end
  subgraph fe2["Front-end 2: HTTP/LSP-server (NIEUW)"]
    http["POST /check, /typecheck"] --> pp
    pp --> json["[Load] → JSON"]
  end
  vscode([VS-code]) -.->|huidig: terminal scrapen| term
  vscode -.->|ideaal: LSP| http
  rap([RAP rap4-container]) -->|HTTP| http
```

### Te bouwen voor werkstroom B (nieuw)

1. **`ToJSON` op `Load`/`Severity`** — maakt de kern serialiseerbaar.
2. **Een HTTP/JSON-front-end** (nieuw subcommando, bv. `ampersand serve`; warp/servant — nu **niet** in
   `package.yaml`). Endpoints: `POST /translate` (losse term, cap 3), `POST /fspec` (twin opbouwen uit
   dump, cap 1). LSP volgt later (D4); `Load` blijft dan dezelfde payload.
3. **Term-endpoint**: input `{ context-bron, term-tekst }` → output `{ ok + codefragment | diagnostic[] }`.
   Hergebruikt `pTerm` + de type-checker/disambiguation; geeft `Guarded`-fouten terug als `Load`-JSON
   i.p.v. te `fatal`-en. (Ditzelfde `pTerm`-pad voedt ook de Atlas-editor — zie §4.)
4. **Twin in geheugen** (D5): één FSpec per scriptversie (sessies, D11), opgebouwd via cap 1 en
   ververst op versiesleutel (D9).
5. **API-client naar RAP** (cap 1/2): de daemon haalt de dump op en doet wijzigingen via RAP's API.
6. **Dockerfile** voor server-mode + image-publicatie.

> **Winst van D3:** de kern (`parseProject` + `Load`) bestaat al en is *bewezen* in VS-code-gebruik.
> Het nieuwe werk is puur de **tweede front-end**. Bovendien is een gestructureerd protocol (JSON/LSP)
> óók een upgrade voor VS-code, dat nu terminal-output moet scrapen.

---

## 6. Statusoverzicht van de hele klus

| Werkstroom     | Component                                            | Bestaat? | Waar                                         | Resteert                                                                                                                                                                                                                                                               |
| -------------- | ---------------------------------------------------- | -------- | -------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| A Atlas-editor | RAP-export (`Atlas population` → JSON)               | ✅        | RAP-branch `simon/atlas-population-export`   | naar main brengen, metamodel bijwerken                                                                                                                                                                                                                                 |
| A              | Compiler-import (JSON → `.adl`) via daemon `/import` | ✅        | Ampersand `feature/ampersand-serve` Serve.hs | **bewezen**: populatie-dump → `.adl` → `/check` ok=true (round-trip valide)                                                                                                                                                                                            |
| A              | RAP-glue (`DaemonAtlasImport` → daemon `/import`)    | ✅        | RAP `ExecEngineFunctions.php`                | gecommit; daemon-image herbouwen voor `/import`                                                                                                                                                                                                                        |
| A              | Atlas bewerkbaar maken (UI + regels)                 | deels    | RAP-branch `simon/...`                       | op huidige `Contexts.ifc` landen                                                                                                                                                                                                                                       |
| **B daemon**   | Diagnose-kern (`parseProject` + `Load`)              | ✅        | Ampersand-**main** `Daemon/*` (VS-code)      | herbruiken; `ToJSON` toevoegen                                                                                                                                                                                                                                         |
| **B daemon**   | Netwerk-front-end (`ampersand serve`, HTTP/JSON)     | ✅        | Ampersand `feature/ampersand-serve`          | **werkt** — `/health`,`/check`,`/translate`,`/fspec` keten-getest                                                                                                                                                                                                      |
| **B**          | `ampersand-daemon`-container                         | ✅        | `ampersandtarski/ampersand-daemon:local`     | **werkt** — Linux-image (263MB), endpoints container-getest                                                                                                                                                                                                            |
| **B**          | RAP belt de daemon (backend round-trip)              | ✅        | RAP `DaemonCheckTerm` + `RAP_DAEMON_URL`     | **bewezen** door de containers heen (r;s→ok, r;r→type-fout); UI-trigger wacht op editor/auth                                                                                                                                                                           |
| —              | RAP op compiler v5.6.0 + framework v2.1.0            | ✅        | RAP `feature/interactive-editor`             | bouwt, serveert, **installeert schoon** (geen bypass), **3 accounts geladen**, API 200. **SIAMv4-login werkt nu in v2** (bridge + `RAP4_Login.ifc` + lowercase NavTo, zie D21): login → rollen → navbar → landing op MyScripts; gedekt door de Puppeteer-regressietest |

Detail van werkstroom A staat in het Atlas-editor-handoff `voortzetting.md` (afstudeermap van Simon).

---

## 7. Resterende implementatiebeslissingen

De ontwerpkeuzes zijn vastgelegd (§0). Wat nog op detailniveau bepaald moet worden tijdens het bouwen:

1. **Concrete schrijf-interfaces voor cap 2:** welke RAP-interfaces (in `Contexts.ifc` e.a.) krijgen
   welke CRUD-rechten voor de service-rol (D13), en welke SIAM4-rol is dat? Lezen bestaat al (Simons
   `Atlas population`); de schrijf-paden zijn per concept te bepalen.
2. **Twin-versiesleutel:** waarop versioneren we (D9) — scriptversie-id, of id + inhoud-hash? Bepaalt
   wanneer de daemon een refetch doet.
3. **`/translate`-output:** welke codefragmenten geeft cap 3 terug bij succes (SQL, interface-code,
   beide)? Afhankelijk van wat de UI toont.
4. **Kubernetes-pendant (D14):** Deployment + ClusterIP-Service voor de daemon, een intern
   service-naam-adres i.p.v. een ingress. Meenemen zodra de compose-versie staat.

---

## 8. Eerste stappen — werkstroom B eerst (D6)

De ontwerpkeuzes staan vast (§0). Volgorde: eerst de daemon (B), daarna de Atlas-editor (A).

1. **Spike cap 3 (de daemon-kern als service)**: minimale `ampersand serve` met `POST /translate` die
   `pTerm` + type-checker aanroept tegen een geladen twin; geeft `Load`-JSON óf codefragment terug.
   Verifieer latency op een realistisch script. Trigger = expliciete actie (D12).
2. **Spike cap 1 (twin opbouwen)**: laat de daemon een volledige context-dump bij RAP's API ophalen en
   via `AtlasImport` → `pCtx2Fspec` tot een FSpec-twin opbouwen, met versiesleutel (D9). Dit hergebruikt
   meteen de Atlas-import-laag — de brug naar werkstroom A.
3. **Voeg de service toe** aan `docker-compose.yml` (`ampersand-daemon` op nieuw netwerk `rap_compute`,
   één daemon met sessies D11, lazy start D15) en laat `rap4` één term tegen de daemon checken (proof
   of wiring).
4. **Cap 2 + rechten**: geef de service-rol de juiste `cRud`-rechten op de context-interfaces (D13);
   laat de daemon een wijziging via RAP's API doen.
5. **Kubernetes-pendant** (D14): Deployment + ClusterIP-Service voor de daemon.
6. **Werk [rap-deployment.md](rap-deployment.md) bij** met de nieuwe container zodra de wiring staat.
7. **Daarna werkstroom A** (Atlas-editor) volgens `voortzetting.md` — bouwt voort op cap 1/2.
