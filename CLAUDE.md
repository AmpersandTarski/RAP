# RAP — projectinstructies

Dit document vult het globale `~/.claude/CLAUDE.md` aan met wat alleen voor RAP geldt.
Wat daar staat, staat hier niet nog een keer.

## Wat RAP is

RAP is de ontwikkelomgeving voor Ampersand. Een gebruiker schrijft een script, RAP
compileert het, en toont de uitkomst in de Atlas als populatie van FormalAmpersand.
Waar het naartoe gaat, staat in [docs/plan-atlas-als-editor.md](docs/plan-atlas-als-editor.md).

Er is één RAP. Wat op `main` staat, ís RAP; er wordt geen oudere versie
onderhouden, ook niet correctief. Elke merge naar `main` levert opnieuw de enige versie
op, en die moet werken.

## Geen site, wel releases

RAP heeft sinds december 2026 geen eigen site; de sites bij de OU en bij Ordina zijn er niet meer.
Een push naar `main` rolt niets uit. Een release (`gh release create vX.Y.Z --target main`)
start `.github/workflows/release.yml`: die draait de journeys en zet bij groen de image
`ampersandtarski/ampersand-rap` onder het versienummer en onder `latest` op Docker Hub.
Het versienummer volgt semver; `deployment/kubernetes/base/rap/rap-deployment.yaml` wijst naar de laatste release.
Hoe je RAP zelf draait, staat in [docs/deployment-guide.md](docs/deployment-guide.md).

## De toolchain, en waar zij gepind staat

| Wat | Versie | Waar |
| --- | --- | --- |
| Framework, met zijn compiler v6.10.1 | `ampersandtarski/prototype-framework:v3.4.0` | `RAP4/Dockerfile` |
| Compiler voor het harnas en de dienst | `ampersandtarski/ampersand:v6.10.1` | `Testing/run-all.sh`, `.githooks/pre-commit`, `docker-compose.yml`, `deployment/kubernetes/base/rap/daemon-deployment.yaml` |
| Framework van de gebruikersprototypen | `prototype-framework:v1.18.1` | `RAP4USER/Dockerfile` |

De compiler in het harnas en in de dienst is dezelfde als die het framework meebrengt.
Een verhoging van de ene pin gaat samen met de andere, in één commit met T1 tot en met T4 erbij.

De eis aan FormalAmpersand, het metamodel waarvan de Atlas de populatie toont,
is dat het vrij is van waarschuwingen van de compiler.
Stef op 26 december 2026, bij een screenshot:
"FormalAmpersand moet vrij zijn van warnings, om te voorkomen wat er in het screenshot gebeurt.
Dat gaat een beginnende gebruiker niet snappen."
Een gebruiker leest het antwoord van de compiler in het veld "Compiler message" (`RAP4/src/Scripts.ifc`),
dat `compileresponse[Script*CompileResponse]` toont.
De import in de Atlas schrijft daarin het antwoord van `population --build-recipe Grind --verbosity warn`
(`makeAtlas` in `RAP4/customizations/bootstrap/files/ExecEngineFunctions.php`).
De meting na een verhoging van een pin is daarom een script in RAP compileren en in dat veld lezen
of er een waarschuwing over FormalAmpersand staat.
T1 draait `proto` op `RAP4.adl` en telt de waarschuwingen in die uitvoer; het recept Grind draait in T1 niet.

## Het model bouwen

`ampersand check` werkt alleen mét het recept. Zonder recept laadt het commando
PrototypeContext niet, terwijl `src/PrototypeContextBridge.adl` daarnaar verwijst, en dan
meldt het vijf ontbrekende relaties op een model dat prima bouwt. Met
`check --build-recipe Prototype RAP4.adl` slaagt het wel. De toets die het harnas draait, is
het bouwcommando met dezelfde vlaggen als de Dockerfile:

```
docker run --rm --platform linux/amd64 -v "$PWD/RAP4:/w" -v /tmp/uit:/out -w /w \
  ampersandtarski/ampersand:v6.10.1 proto --no-frontend RAP4.adl \
  --proto-dir /out --crud-defaults cRud
```

Het ingangsbestand is `RAP4/RAP4.adl`, een doorverwijzing die de rest met `INCLUDE`
binnenhaalt.

Ampersand 6 eist dat een interface buiten elk CONTEXT-blok staat, met `ON <context>`.
Een VIEW blijft binnen het blok. Een naam staat nooit tussen dubbele aanhalingstekens;
wie een leesbare naam wil, schrijft `Identifier LABEL "tekst"` bij de declaratie.

Een verse lokale stack heeft een lege database. `GET /api/v1/admin/installer?defaultPop=true`
installeert haar; dat mag alleen omdat de compose in ontwikkelmodus draait.

## Schrijfrechten in interfaces

RAP compileert met `--crud-defaults cRud`, dus een boxitem zonder annotatie mag alleen
gelezen worden. Wie iets openstelt, doet dat met een annotatie. Houd die vlag in het
bouwcommando: zonder haar geeft de compiler elk niet-geannoteerd item alle rechten.

## Het harnas

`Testing/run-all.sh` draait de trappen in oplopende zwaarte en stopt bij de eerste rode.

| Trap | Wat | Wanneer |
| --- | --- | --- |
| T0 | `kustomize build` op elke overlay | wijziging onder `deployment/` |
| T1 | het model bouwen met de gepinde compiler | wijziging in `.adl`, `.ifc` of `.docadl` |
| T3 | `docker compose build` | wijziging in een Dockerfile of in de customizations |
| T4 | de Puppeteer-journeys tegen de lokale stack | vóór elke commit op een denklijn-branch |

De commit-grendel staat in `.githooks/`. Aanzetten met `git config core.hooksPath .githooks`.

## De grendel op de stack

Er draait één compose-stack per machine. `run-all.sh` claimt daarvoor `/tmp/rap-stack.lock`
met `mkdir` en geeft die met een `trap` weer vrij. Draai `docker compose up` niet buiten
het harnas om terwijl een andere sessie bezig is.

## De registers

- Ontwerpkeuzes: [docs/ontwerp/Ontwerpkeuzes.md](docs/ontwerp/Ontwerpkeuzes.md). De oudere
  beslissingen D1 tot en met D25 staan nog als tabel in
  [docs/architecture-interactive-editor.md](docs/architecture-interactive-editor.md).
- Changelog: [CHANGELOG.md](CHANGELOG.md), één regel per merkbaar effect op `main`.
- Het plan en de open vraagstukken: [docs/plan-atlas-als-editor.md](docs/plan-atlas-als-editor.md).

## Wat verouderd bleek

Het beslissingenlog in het architectuurdocument loopt achter op de code. D25 noemt de
transactionele interface als lopend werk terwijl zij af is, en D19 zet Monaco als werk
neer terwijl het framework hem levert voor elk univalent HUGEALPHANUMERIC-veld. **Lees bij
twijfel de code en niet de tabel.**
