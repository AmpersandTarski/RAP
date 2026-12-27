# Documentwachter — 7 september 2026

*Deze run gaat over project RAP op branch `feature/interactive-editor` (HEAD `84e5144`), na het betreden van een nieuwe context en de oplevering van twee prozadocumenten in de commits `43b43f4` en `84e5144`. De scope omvat `docs/plan-atlas-als-editor.md`, `literature_search/Investigative Report: Atlas als editor.md`, de leeswijzer `docs/README.md` en de gewijzigde D25-regel in `docs/architecture-interactive-editor.md`. Regelnummers verwijzen naar de werkboom van 7 september; voor het plan wijkt die op twee alinea's af van HEAD (zie §2).*

## 1. Opdrachtbegrip

Gevraagd is een toets van twee nieuwe prozadocumenten en hun verwijzingen: klopt elke verwijzing, draagt elk begrip één woord, komt de tekst door de stijlcheck, en staan de genoemde getallen in de bron. De coördinator wil daarmee bereiken dat het plan en het literatuurrapport door een nieuwe collega en door Stef te lezen zijn zonder iemands geheugen, vóór denklijn 0 erop gaat bouwen. Het werk is gedaan onder de aanname dat de lezers Stef, een toekomstige collega en de architect-zonder-ADL uit §1 van het plan zijn, en dat het klantmateriaal bestaat uit `docs/Gmail - Vraag thesis.pdf` (het enige klantstuk in de repo).

Gedraaid: `stijlcheck.sh` op vier documenten, `grep`, `ls`, `find`, `git log`/`git diff`/`git rev-list` (alleen lezen) in RAP, Ampersand en PrototypeFramework, en `gh issue view` (alleen lezen) voor de issue-nummers. Niets aan de documenten gewijzigd.

## 2. Wat in de weg ligt, eerst

### `main` kent het concept `ScriptVersion` niet meer

Commit `db27bd6` op `main` (25 juni 2026, "drop script-version history, keep only the latest script") haalt `ScriptVersion` uit `Scripts.adl` en `RAP4.adl`, hertypeert alle compileer-artefacten naar `Script` en hernoemt `CompileToNewVersion` naar `CompileScript`. Die commit zit niet in `feature/interactive-editor` (merge-base `8750554`; `main` is 2 commits verder: `db27bd6`, `3a56597`). Het plan bouwt op `ScriptVersion` en op versiegeschiedenis: A4 (regel 60), OK-26 (225), OK-27 (229–231, "een wijziging in de ene vorm ontstaat als nieuwe versie"), OK-28 (235), OK-29 (239), `CompileToNewVersion` (277), de L1-uitkomst (320, "de vorige `ScriptVersion` al het complement") en de kwetsbaarheid op regel 331. Het rapport doet dat op regels 26, 33, 60 en 81. Wat er nog moet komen: één besluit, vastgelegd als ontwerpkeuze, of de versiegeschiedenis terugkeert (en `db27bd6` bij de merge wordt teruggedraaid) of het plan naar `Script` zonder versies verhuist; en een regel in §2 van het plan die deze afwijking tussen `main` en de branch noemt.

### De D25-regel noemt compiler v5.9.2; het keyword kwam in v5.9.0

`docs/architecture-interactive-editor.md` regel 45 en het plan regel 33 zeggen "sinds v5.9.2 het keyword `TRANSACTIONAL INTERFACE`". In de Ampersand-repo staat het keyword in `ReleaseNotes.md` onder `## v5.9.0`; de eerste commit met `TRANSACTIONAL` in de parser is `1be4d9fde` (8 juli 2026, "#1658"), en de eerste tag die hem bevat is `v5.9.0`. `v5.9.2` (12 juli) bevat een rolfix in de normalizer. Voor het framework geldt hetzelfde patroon. `CHANGELOG.md` van PrototypeFramework voert de transactiemodus met SAVE/CANCEL-buffering in onder `## v2.4.0` (7 juli 2026), maakt haar in v2.4.3 (8 juli) modelgestuurd via `isTransactional`, en verfijnt de balk in v2.4.5–v2.4.8 (12–13 juli); v2.4.7 vermeldt "compiler stays v5.9.2", wat verklaart waar dat getal vandaan komt. Wat er nog moet komen: op de D25-regel en op plan regel 33 "compiler v5.9.0, framework v2.4.0 (modelgestuurd sinds v2.4.3)", eventueel met "getest tegen v5.9.2 en v2.4.5–v2.4.8".

### De werkboom draagt wijzigingen aan de gecontroleerde documenten die HEAD niet heeft

`git status` toont `M docs/plan-atlas-als-editor.md` (twee alinea's: het bereikbare maximum 31 op regels 88 en 287), `M literature_search/literature_search.csv` (50 regels) en `M literature_search/worklist.md` (tijdstempel). Ook `docs/Gmail - Vraag thesis.pdf`, `docs/solution-architecture/` en `Testing/Puppeteer/journeys/_drive.js` zijn ongetrackt, terwijl `docs/README.md` regel 7 naar `solution-architecture/` linkt en het plan regel 25 de journeys noemt. Wat er nog moet komen: een commit voor deze bestanden op de branch, zodat de leeswijzer naar iets wijst dat in git staat (waarde 10).

## 3. Stijlcheck per document

| Document | Koppen | Vraagtekens | Vet aan regelbegin | Aan de arm trekken | Checklist in proza | Code-naam als onderwerp | Neg. kwalificaties | Oordeel namens lezer | Gedachtestreepjes | Exit |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| `docs/plan-atlas-als-editor.md` | 42 | 10 (drempel 42): r. 17, 65–68, 88, 309, 310 | 0 | 0 | 0 | 0 | 0 | 0 | 19 (3 per 1000 woorden) | 0 |
| `literature_search/Investigative Report: Atlas als editor.md` | 22 | 1 (drempel 22): r. 95 | 0 | 1 (drempel 1): r. 56 | 0 | 0 | 0 | 0 | 7 (2 per 1000) | 0 |
| `docs/README.md` | 3 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 5 (36 per 1000) | 0 |
| `docs/architecture-interactive-editor.md` | 22 | 6: r. 173, 267, 352, 373, 375, 378 | 9 (drempel 3): r. 4, 80, 158, 166, 218, 224, 236, 262 | 0 | 5 (drempel 0): r. 38, 41, 73, 260, 386 | 0 | 0 | 0 | 47 (12 per 1000) | 1 |

Beoordeling van de treffers. In het plan zijn de regels 65–68 de vragen V1–V4 aan Stef en 309–310 de literatuurvragen in de tabel van §11; dat zijn echte vragen die de tekst stelt om beantwoord te worden, geen salvo. Regel 17 stelt één vraag en beantwoordt haar in dezelfde zin; regel 88 formuleert de metriek als vraag en geeft direct de maat. In het rapport telt regel 56 als "aan de arm trekken" door de nadrukconstructie na "afkrijgt," (de bijzin die zegt dat langzamer werken geen tegenbewijs voor de hypothese is). Die bijzin draagt een inhoudelijke claim en mag blijven; "dat weerlegt de hypothese niet" zegt hetzelfde zonder de constructie. De 36 gedachtestreepjes per 1000 woorden in `docs/README.md` zijn de scheidingstekens in de vier lijstregels 5–8. In het architectuurdocument wijkt alleen regel 45 (D25) af van de vorige commit; geen van de genoemde regels is regel 45, dus de exit 1 komt uit tekst van juni 2026.

## 4. Verwijzingen die niet uitkomen vanaf de plek waar zij staan

| Bestand, regel | Verwijzing | Waarneming | Wat er nog moet komen |
| --- | --- | --- | --- |
| plan r. 3, 212 | `commit-plan.md` | Verwijderd in dezelfde commit `43b43f4`; een lezer vindt het alleen via git. | De commit-hash erbij (`git show 43b43f4^:docs/commit-plan.md`). |
| plan r. 84, 263 | `Atlas.ifc` (export) | Bestaat niet in de werkboom van deze branch; alleen op `origin/simon/atlas-population-export` (naast `Atlas.adl` en `Atlas-old.ifc`). | Bij eerste vermelding de branch noemen, of het bestand op deze branch aanmaken in denklijn 1. |
| plan r. 293 | `Atlas.adl` | Idem; alleen op Simons branch. | Idem. |
| plan r. 46, 67, 106, 114, 139, 143, 200 en §-verwijzingen "§7/§9/§10/§13 van het globale CLAUDE.md" | `~/.claude/CLAUDE.md`, `~/.claude/team/Artefacten.md`, `~/.claude/team/Wachterlog.yml` | Deze bestanden staan buiten de repo, op Stefs machine. Een collega die de repo kloont, kan de definitie van denklijn, wachter en artefact niet openen. | De definities die het plan nodig heeft (denklijn, wachter, merge-gate, grendel) in één alinea of woordenlijst in de repo zelf; de verwijzing naar het globale document als bron erbij. |
| plan r. 41, 84, 98–100 | `~/git/Ampersand/...`, `~/git/PrototypeFramework` | Absolute paden op één machine. | Repo-naam plus pad binnen die repo. |
| plan r. 48 | "De docs-leeswijzer noemt alleen de deployment-documenten" | Dezelfde commit `43b43f4` voegt de plan- en architectuurregels aan `docs/README.md` toe. | De regel schrappen of in de verleden tijd zetten. |
| plan r. 121, 257 | `docs/README.md` als leeswijzer die het plan noemt, als werk van denklijn 0 | Al gedaan in `43b43f4`. | Als gedaan markeren. |
| plan r. 305, 338 | "Het onderzoek loopt", "levert zijn rapport vóór denklijn 1 begint" | Commit `84e5144` levert het rapport; §11 "Uitkomst" (r. 316–324) zegt dat ook. | §13 punt 3 als afgerond markeren. |
| plan r. 29, 47, 66 | "het handoff-document" | Niet in de RAP-repo te vinden (`grep -ril handoff docs` geeft alleen het plan en het architectuurdocument). | Pad of commit van het handoff-document noemen, of het document in `docs/` opnemen (A-17). |
| rapport r. 3 | `copies/` | De 17 kopieën staan in `copies/` in de root van de repo (17 mappen, elk pdf plus metadata), niet in `literature_search/copies/`; alle 17 `local_copy`-paden in de csv lossen op vanaf de root. `copies/` staat in `.gitignore` (regel 32), dus wie de repo kloont, heeft de map niet. | `../copies/` schrijven, of de map onder `literature_search/` zetten. |
| rapport r. 3, plan r. 318 | `worklist.md`, `literature_search.csv` | Bestaan; 37 titels op de worklist, 54 rijen in de csv, laagste betrouwbaarheid 6. Alle 54 cite-keys in het rapport staan in de csv, alle 54 csv-keys komen in het rapport voor, en elke score achter een sleutel is gelijk aan `reliability` in de csv. | — |
| README r. 8 | `` `../literature_search/` `` | Als code, niet als link; noemt "rapport" zonder bestandsnaam. | Een link naar het rapport en de csv. |

Issue-nummers, gecontroleerd met `gh issue view`: RAP #389, #390, #391 (open); Ampersand #1417 (gesloten), #1658 (gesloten), #1682 (open), #1687 (gesloten), #1690 (gesloten), #1692 (open); prototype #445 (open). Alle elf bestaan; het plan noemt #1687 als gesloten, wat overeenkomt. D-nummers D1–D25 staan alle in de tabel van het architectuurdocument; §6 en §7 punt 2 van dat document zeggen wat het plan en het rapport ervan zeggen; D4 noemt LSP als latere protocolvorm, zoals rapport regel 68 stelt. `P2A_Converters.hs`, `ShowPStruct.hs` (`showP`), `Parser.hs` (`pTerm`), `docs/proofs/incremental-evaluation.md` en `proofs/incremental/*.thy` bestaan in de Ampersand-repo. De skills `literature-search`, `ontwerpkeuzes` en `schemadoc` bestaan in `~/.claude/skills/`.

## 5. Getallen in het plan, gemeten aan de bron

| Plan, regel | De tekst noemt | Gemeten op 7 september | Wat er nog moet komen |
| --- | --- | --- | --- |
| 84 | 118 shouldSucceed-bestanden | 111 in `prototype/shouldSucceed` + 7 in `Parsing/shouldSucceed` = 118. | — |
| 84 | "van in totaal 358" in `Travis/testcases/` | 358 is het aantal `.adl` onder heel `testing/`; onder `Travis/testcases/` zijn het 315. | Eén van beide noemers kiezen en zo benoemen. |
| 84 | corpus = "die de compiler accepteert" | Naast de 118 in mappen met de naam shouldSucceed dragen Archimate (2), FuncSpec (5), Misc (26), Simple (4), meatgrinder (2) en tutorial (1) een `testinfo.yaml` met `exitcode: 0`; Bugs (15) heeft er geen op mapniveau. | Het corpus definiëren op `testinfo.yaml` (welke exitcode), niet op de mapnaam. |
| 88 | 37 scripts die moeten falen: 21 / 10 / 6 | 21 in `TypeChecker/shouldFail`, 10 in `Check/ShouldFail`, 6 in `Parsing/shouldFail`. Daarnaast: 62 in `prototype/shouldFail`, 3 in `Kleene/typecheck/shouldFail` (exit 10 op `ampersand check`, dus een typefout) en 3 in `Sentinel/Tests/ShouldFail`. | Zeggen welke shouldFail-mappen meetellen en waarom de andere 68 buiten metriek 2 vallen. |
| 29 | Simons branch "88 commits vóór, 29 achter" | `origin/simon/atlas-population-export` heeft 29 commits die `origin/main` niet heeft en `origin/main` 88 die Simons branch niet heeft. De richting in de zin staat andersom. | "29 vóór, 88 achter", of "29 eigen commits, 88 achter op main". |
| 29 | merge-base februari 2024 | 15 februari 2024. | — |
| 37 | `feature/ampersand-serve` "50 commits achter main" | 155 achter `origin/main`, 166 achter lokale `main`; 2 eigen commits. | Het gemeten getal met datum, of de meetregel. |
| 37 | "Ampersand-main staat op v5.9.7" | `git describe` geeft `v5.9.7-45`: 45 commits na de tag. | "v5.9.7 plus 45 commits" of alleen de tag als toolchain-pin. |
| 37 | commit `8b252d4`, 15 augustus | Klopt: 15 augustus 2026, "RAP on published compiler v5.9.7 + framework v2.6.0". | — |
| 45, 65, 249, 336 | 58 ongecommitte bestanden van 22 juni | Vandaag 53 gewijzigde of verwijderde getrackte bestanden plus 8 ongetrackte paden; de datum 22 juni staat niet in `git status`. | Het getal met meetmoment, of verwijzen naar de branch die V1 voorstelt. |
| 120 | 352 regels `RAP4.adl` | 352. | — |
| 263 | `AtlasImport.hs` "~20 TODO's" | 16 regels met "todo" (hoofdletterongevoelig) en 3 met `fatal` op Ampersand-main. | "16 TODO's en 3 `fatal`-aanroepen". |
| 318 | 54 publicaties, 17 lokale kopieën, 37 op de worklist | 54, 17, 37. | — |
| 33 en D25 | compiler v5.9.2 | v5.9.0 (zie §2). | v5.9.0. |

## 6. De leeswijzer

`docs/README.md` noemt van de inhoud van `docs/` niet: `deployment-guide.md`, `docker-deployment-guide.md`, `kubernetes-terminology.md`, `pipeline.md`, `Deployment of RAP.xlsx`, `Gmail - Vraag thesis.pdf`, `figures/` en `sidebar.js`. Van die acht noemt `sidebar.js` zelf `deployment-guide` (Docusaurus-navigatie). Het plan wijst `docs/wachters/` aan als plek voor bevindingen (regel 143); de leeswijzer heeft daar nog geen regel voor. De regels 3–8 zijn Nederlands, de regels 10–28 Engels; twee lezers in één document. Een `README.md` in de root van de repo, de landingsbaan uit A-2, is er niet (`ls /Users/stef/git/RAP/*.md` geeft geen resultaat).

Wat er nog moet komen: één regel per document in `docs/`, met per document de lezer; een keuze voor één taal per leeswijzer; een regel voor `docs/wachters/`; en een root-`README.md` van enkele regels die naar `docs/README.md` verwijst.

## 7. Begrippen met meer dan één woord, en het woord van de klant

Het klantmateriaal in de repo is `docs/Gmail - Vraag thesis.pdf` (drie mails, 29–30 mei 2024). Het bestand is ongetrackt en dus niet te toetsen op wijziging; de inhoud is een PDF-afdruk en is in geen van beide documenten letterlijk geciteerd, dus er is niets herschreven.

| Begrip | Woorden in plan en rapport | Woord van de klant | Wat er nog moet komen |
| --- | --- | --- | --- |
| De doelgroep | "architect", "enterprise-architect", "architect zonder ADL-kennis" (plan r. 15, 17, 291, 297; rapport r. 37, 47) | Simon: "non-technical stakeholders" (pdf, r. 20); Stef: "gebruikers ... te moeilijk, te theoretisch" (pdf, mail 29 mei) | Eén woord kiezen en de keuze noemen; als "architect" een aanscherping van Simons doelgroep is, dat in §1 zeggen. |
| De hypothese | "Zijn hypothese: ... de *leerdrempel* te hoog" (plan r. 15) | De pdf bevat "leerdrempel" niet; Stef schrijft "ze melden dat ze het te moeilijk vinden". | De bron van de hypothese noemen (Simons `Research Proposal.docx`, bijlage bij de mail van 30 mei 2024, niet in de repo). |
| Herkomst van Simon | "Universiteit Twente, 2024" (plan r. 15); "publicatievoorstel ... juni 2024" (r. 17) | De mails komen van `ordina.nl`; universiteit en juni-voorstel staan niet in de repo. | Bron toevoegen of het voorstel in `docs/` opnemen. |
| De terugkoppeling van de compiler | "terugkoppeling" (plan r. 9, 285), "verdict" (r. 267, 271, 293; rapport r. 74), "Diagnostic" (concept, r. 235), "Meldingen" (tabblad, r. 269) | Stef in de opdracht: "terugkoppeling" (plan r. 9 parafraseert). | "verdict" vervangen door "terugkoppeling" of "uitslag"; `Diagnostic` en "Meldingen" blijven als modelnaam en schermlabel, mits de woordenlijst dat zegt. |
| De compiler-service | "compiler-daemon" (r. 25), "daemon" (36×), "de compiler" | — | Eén keer "de daemon (de compiler als service)" en daarna "daemon". |
| Het gecompileerde model in de daemon | "FSpec-twin", "twin", "FSpec" (r. 25, 60, 225) | — | Eén zin bij eerste gebruik (r. 25 of 60). |
| Script en versie | "script", "`ScriptVersion`", "scriptversie" komt niet voor | Model op deze branch: `Script`, `ScriptVersion`, `ScriptContent`; interfaces "Nieuw script", "MyScripts", `Atlas`, `Context` | Consequent; zie wel §2 over `main`. |
| Atlas, prototype, context | "Atlas" (46×), "prototype" (20×), "context" (18×) in het plan; consequent gebruikt | Interface-namen `Atlas`, `Context`; knop "Prototype" (plan r. 78) | — |

Define-before-use, met regel van eerste gebruik en van definitie:

- "denklijn": gebruikt op plan r. 33, 45, 46, 53; gedefinieerd op r. 106. Het rapport gebruikt het op r. 33 zonder definitie.
- "twin"/"FSpec-twin": plan r. 60, rapport r. 60; nergens in beide documenten uitgelegd (het architectuurdocument doet dat bij D24).
- "FSpec": plan r. 25; compilerjargon zonder uitleg.
- "meatgrinder": plan r. 59, rapport r. 17; zonder uitleg.
- "merge-gate": plan r. 125; gedefinieerd via het diagram op r. 182, buiten de repo in §7 van het globale document.
- "guard": plan r. 90 met definitie; rapport r. 109 en 122 zonder (leunt op het plan).
- "binnenlus"/"buitenlus": plan r. 178 en 185 in het diagram, daarna r. 200–202; rapport r. 109 zonder.
- "shouldFail"/"shouldSucceed": plan r. 84 en 88 met uitleg in dezelfde zin.
- "PutGet": plan r. 320 zonder uitleg; het rapport definieert het op r. 13. "metriek" en "wachter" staan in het plan met uitleg bij eerste gebruik (r. 72, 135–139).
- Het rapport heeft een Engelse titel ("Investigative Report") boven een Nederlandse tekst; de sjabloonnaam van de skill.

Wat er nog moet komen: een woordenlijst (A-5) van tien tot vijftien woorden in `docs/`, waar plan, rapport en model uit putten; en in het plan één zin bij r. 25/33 die denklijn, daemon en twin invoert.

## 8. Klantmateriaal en herkomst (A-7)

Het plan noemt als herkomst voor `Requirements.xlsx` "Simons opdrachtsomschrijving, Stefs opdracht van 7 september, de journeys" (r. 118) en citeert Stef tweemaal (r. 88, 170). Van deze drie bronnen staat alleen de mailwissel van mei 2024 in `docs/`, ongetrackt. Wat er nog moet komen: Simons `Research Proposal.docx` en de tekst van Stefs opdracht van 7 september 2026 verbatim in `docs/` (bijvoorbeeld `docs/klant/`), en de pdf onder git.

## 9. Declaraties zonder MEANING

Geen modelbestand viel in de scope van deze run; de D-tabel is proza, geen model. Niet getoetst.

## 10. Denklijnen op `main` zonder changelog-regel

RAP heeft nog geen changelog (bekend, denklijn 0). Zodra `CHANGELOG.md` bestaat, vragen de twee commits op `main` sinds de merge-base elk een regel op lezersniveau: `db27bd6` (scripts hebben geen versiegeschiedenis meer; compileren overschrijft) en `3a56597` (interfaces tonen namen in plaats van id's).

## 11. Nieuw ten opzichte van wat de coördinator meegaf

Bekend en niet herhaald: de dubbele punt in de rapportnaam, de nog niet aan de volledige tekst getoetste cijfers, en de registers die RAP nog niet heeft. Nieuw zijn §2 tot en met §9 en, in §10, de twee commit-hashes die een changelog-regel vragen; het ontbreken van de changelog zelf was al bekend. De zwaarste drie: `main` zonder `ScriptVersion` (§2), v5.9.0 in plaats van v5.9.2 op de D25-regel (§2), en de niet-gecommitte wijzigingen aan plan, csv en klant-pdf (§2).

## 12. `git status --porcelain` bij afronding

```
 M .github/workflows/RAPUsers.yml
 M .vscode/settings.json
 M RAP4/Dockerfile
 M RAP4/SIAMv4/SIAM_AccountSessionRoles.adl
 M RAP4/customizations/bootstrap/files/student-manifest-template.yaml
 M RAP4/customizations/public/app/ext/AceEditor/lib/ace/src-min-noconflict/mode-matlab.js
 M RAP4/customizations/public/app/ext/AceEditor/lib/ace/src-min-noconflict/mode-praat.js
 M RAP4/src/Contexts.ifc
 M RAP4/src/RAP4.ifc
 M RAP4/src/Scripts.adl
 M RAP4/src/Scripts.docadl
 M RAP4/src/Scripts.ifc
 M RAP4USER/Dockerfile
 M RAP4USER/README.md
 M RAP4USER/templates/README.md
 M RAP_Environment
 M Testing/Gatling/src/test/resources/io/gatling/tests/requests/correct_script_content.json
 M Testing/Gatling/src/test/resources/io/gatling/tests/requests/new_script_content.json
 M Testing/Puppeteer/README.md
 M Testing/SpecFlow/SpecFlowRAP/SpecFlowCalculator.Specs/Features/Prototype.feature
 M Testing/SpecFlow/SpecFlowRAP/SpecFlowCalculator.Specs/Features/RAPAtlas.feature
 M Testing/SpecFlow/SpecFlowRAP/SpecFlowCalculator.Specs/StepDefinitions/PrototypeStepDefinitions.cs
 M Testing/SpecFlow/SpecFlowRAP/SpecFlowCalculator.Specs/StepDefinitions/RAPAtlasStepDefinitions.cs
 M Testing/SpecFlow/SpecFlowRAP/SpecFlowCalculator.Specs/StepDefinitions/RAPStepDefinitions.cs
 D deployment-analysis/scenario.tex
 D deployment/kubernetes/base/rap/administration-configmap.yaml
 M deployment/kubernetes/base/rap/daemon-deployment.yaml
 M deployment/kubernetes/base/rap/kustomization.yaml
 M deployment/kubernetes/base/rap/rap-deployment.yaml
 M deployment/kubernetes/base/rap/student-prototype-cleanup.yaml
 M deployment/kubernetes/base/rap/student-prototype-deployment.yaml
 M deployment/kubernetes/overlays/general/dev/rap/kustomization.yaml
 M deployment/kubernetes/overlays/general/dev/rap/rap-deployment.yaml
 M deployment/kubernetes/overlays/general/dev/rap/student-prototype-cleanup.yaml
 M deployment/kubernetes/overlays/general/dev/rap/student-prototype-deployment.yaml
 M deployment/kubernetes/overlays/general/production/rap/kustomization.yaml
 M deployment/kubernetes/overlays/general/production/rap/rap-deployment.yaml
 M deployment/kubernetes/overlays/general/production/rap/student-prototype-cleanup.yaml
 M deployment/kubernetes/overlays/general/production/rap/student-prototype-deployment.yaml
 M deployment/kubernetes/overlays/general/staging/rap/kustomization.yaml
 M deployment/kubernetes/overlays/general/staging/rap/rap-deployment.yaml
 M deployment/kubernetes/overlays/general/staging/rap/student-prototype-cleanup.yaml
 M deployment/kubernetes/overlays/general/staging/rap/student-prototype-deployment.yaml
 M deployment/kubernetes/overlays/local/dev/rap/rap-deployment.yaml
 M deployment/kubernetes/overlays/ordina/production/rap/rap-deployment.yaml
 M deployment/kubernetes/overlays/ordina/staging/rap/rap-deployment.yaml
 M deployment/testpod.ps1
 M docs/deployment-guide.md
 M docs/docker-deployment-guide.md
 M docs/plan-atlas-als-editor.md
 M docs/rap-deployment.md
 M literature_search/literature_search.csv
 M literature_search/worklist.md
?? .metals/
?? .scala-build/
?? "Event analysis RAP.xlsx"
?? Testing/Puppeteer/journeys/_drive.js
?? deployment/kubernetes/base/rap/rap.env
?? docker-compose.png
?? "docs/Gmail - Vraag thesis.pdf"
?? docs/solution-architecture/
?? docs/wachters/
```
