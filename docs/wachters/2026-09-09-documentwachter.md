# Documentwachter — 9 september 2026

*Deze run gaat over project RAP. Het plandocument en het werklogboek staan in `~/git/RAP` op branch `feature/interactive-editor`, HEAD `678e3c8`; de projectinstructies, de changelog en het ontwerpkeuzenregister staan in de worktree `~/git/RAP-guardrails` op branch `guardrails-v2`, HEAD `da14089`. Beide branches groeiden tijdens deze run, dus alle regelnummers en tellingen horen bij die twee commits. `~/git/RAP` liep tijdens de run door naar `32263e7`; `git diff 678e3c8..32263e7 -- docs/plan-atlas-als-editor.md` is leeg, dus elk regelnummer in het plan geldt voor beide commits. Het werklogboek groeide wél door, en waar dat meetelt staat het erbij.*

## 1. Opdrachtbegrip

Gevraagd is een toets van het proza van gisteren en vannacht: kloppen de verwijzingen, wordt elk begrip ingevoerd voordat het gebruikt wordt, is de terminologie consequent, komt elk document door de stijlcheck, en spreken de documenten elkaar ergens tegen. De coördinator wil daarmee bereiken dat Stef vanochtend één samenhangend verhaal aantreft, en dat een collega die er niet bij was verder kan zonder iemands geheugen. Het werk is gedaan onder de aanname dat de lezers Stef zijn, een toekomstige collega, en de architect zonder ADL-kennis uit §1 van het plan, en dat het klantmateriaal in de repo bestaat uit `docs/Gmail - Vraag thesis.pdf`.

Gedraaid: `stijlcheck.sh` op zes documenten, en verder alleen lezende commando's — `git log`, `git diff`, `git rev-list`, `git check-attr`, `grep`, `find` en `wc` — in `~/git/RAP`, `~/git/RAP-guardrails`, `~/git/Ampersand`, `~/git/Ampersand-daemon` en `~/git/PrototypeFramework`. Aan de bewaakte documenten is niets gewijzigd.

Eén waarneming vooraf, omdat zij alle tellingen raakt. Tijdens deze run verplaatste `~/git/RAP` van `e65ea84` naar `678e3c8` en `guardrails-v2` van `7844f77` naar `da14089`, en het werklogboek groeide van 87 naar 169 regels. Wat hieronder staat, is gemeten op de commits die in de kop genoemd worden.

## 2. Stijlcheck per document

| Document | Koppen | Vraagtekens | Vet aan regelbegin | Aan de arm trekken | Checklist in proza | Code-naam als onderwerp | Neg. kwalificaties | Oordeel namens lezer | Gedachtestreepjes | Exit |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| `docs/plan-atlas-als-editor.md` | 55 | 8 (drempel 55): r. 17, 189, 500–503, 548, 570 | 3 (drempel 3): r. 533, 546, 566 | 0 | 0 | 0 | 0 | 0 | 20 (1 per 1000 woorden) | 0 |
| `docs/nacht/werklog.md` (192 regels, `a3b0e82`) | 13 | 0 | 2 (drempel 3): r. 160, 190 | 2 (drempel 1): r. 157, 168 | 0 | 0 | 0 | 0 | 9 (5 per 1000) | 1 |
| `~/git/RAP-guardrails/CLAUDE.md` | 10 | 0 | 1 (drempel 3): r. 50 | 0 | 0 | 1 (drempel 3): r. 31 | 0 | 0 | 1 (1 per 1000) | 0 |
| `~/git/RAP-guardrails/CHANGELOG.md` | 4 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 | 0 |
| `~/git/RAP-guardrails/docs/ontwerp/Ontwerpkeuzes.md` | 5 | 1 (drempel 5): r. 229 | 10 (drempel 3): r. 18, 42, 66, 92, 110, 129, 158, 185, 207, 229 | 0 | 0 | 0 | 0 | 0 | 0 | 1 |

Beoordeling van de treffers, regel voor regel.

In het plan zijn de acht vraagtekens allemaal vragen die de tekst zelf stelt om ze te beantwoorden: regel 17 stelt de maat voor elk increment en geeft haar in dezelfde zin, regel 189 formuleert metriek 2, de regels 500–503 zijn de vier vragen aan de literatuur in de tabel van §11, en de regels 548 en 570 openen de twee open vraagstukken van §12. De drie vetgedrukte regelbeginnen markeren de drie momenten waarop een vraagstuk beslist wordt of een maat wordt aangewezen; ze staan ver uiteen en lezen niet als afvinklijst. De teller haalt de drempel precies, dus een vierde vetgedrukte aanhef zou hem overschrijden.

In het werklogboek dragen twee regels de nadrukconstructie die de stijlcheck "aan de arm trekken" noemt. Regel 157 luidt "Dat is een dekking van 98,5 procent, en dat is het ijkpunt waartegen elke volgende meting afgezet kan worden", en regel 168 eindigt met "en dat is hetzelfde verschijnsel een laag eerder". In beide gevallen draagt het feit het gewicht al. De twee vetgedrukte aanhoudingen op regel 160 en regel 190 markeren de kern van de meting en het besluit de merge af te breken; ze blijven onder de drempel. Eén detail dat de teller niet ziet: het woord "achtentwintig" op regel 178 draagt een zacht koppelteken (U+00AD) middenin, waardoor `grep achtentwintig` het niet vindt. Wat er nog moet komen: dat teken weghalen.

In de projectinstructies is regel 31 het `docker run`-commando in een codeblok; de teller ziet een code-naam aan het begin van een regel en telt hem mee. De regel is precies wat een lezer nodig heeft om het model te bouwen. Regel 50 is de vetgedrukte waarschuwing dat het model van `main` niet met v5.9.7 bouwt.

Het ontwerpkeuzenregister komt op exit 1 door tien vetgedrukte regelbeginnen. Negen ervan zijn de titelregel van de vaste mal uit §10 van het globale CLAUDE.md, die per ontwerpkeuze een vetgedrukte titel voorschrijft; de tiende, op regel 229, is de titel van het openstaande vraagstuk. De teller ziet een opsomming; de mal schrijft die vorm voor. Het ene vraagteken staat op diezelfde regel 229 en hoort bij een vraagstuk dat als vraag geformuleerd is.

## 3. Verwijzingen die niet uitkomen

Regelnummers verwijzen naar `docs/plan-atlas-als-editor.md` op `678e3c8`, tenzij anders vermeld.

| Bestand, regel | Verwijzing | Waarneming | Wat er nog moet komen |
| --- | --- | --- | --- |
| plan r. 235 | `docs/metingen.yml` is "append-only, `merge=union`" | `git check-attr merge -- docs/metingen.yml` in de worktree antwoordt `unspecified`. Regel 2 van `.gitattributes` luidt `*.xls diff=exceldocs/metingen.yml merge=union`: de nieuwe regel is zonder regelovergang achter de vorige geplakt. `git check-attr diff -- test.xls` antwoordt daardoor `exceldocs/metingen.yml`. | Een regelovergang tussen beide regels, zodat `*.xls` zijn `diff=excel` terugkrijgt en `docs/metingen.yml` de aangekondigde `merge=union`. |
| plan r. 318, 328 | `run-all.sh [--tot T4] [--metric …]`, `--metric roundtrip`, `--metric shouldfail`, "T1–T5 in volgorde" | `Testing/run-all.sh` op `guardrails-v2` kent alleen `--tot` (r. 15–16) en draait T0, T1, T3 en T4. Er is geen T2, geen T5 en geen `--metric`. | Het plan op de trappen die het script draait, of het script op de trappen die het plan noemt; en dezelfde keuze in §6 ("T1–T5") en in het diagram van §7 (r. 298). |
| plan r. 329, 330, 403 | `meet-roundtrip.sh`, `meet-shouldfail.sh` | Wat er staat is `Testing/meet-heenweg.py`, dat de eerste helft van metriek 1 meet. | De naam in het plan gelijktrekken met de naam in de repo, en vermelden dat de weg terug pas sluit als beide richtingen hetzelfde formaat spreken. |
| plan r. 245 | "Een hook in `.githooks/` draait T0 en T1 op wat de commit raakt" | `.githooks/` bestaat op `guardrails-v2` (sinds `76ea58d`) en niet op `feature/interactive-editor`, waar het plan zelf staat. | Bij de zin vermelden op welke branch de hook leeft, tot `guardrails-v2` samengaat met de lijn waarop het plan staat. |
| plan r. 249 | "Daarna volgt een goedkeuringsstap en pas dan staging en productie" | `.github/workflows/RAP.yml` start `Staging` direct na de push; `Production` heeft `needs: Staging`. De `Approval`-job in `Deploy_workflow.yml` (r. 29–38) draait alleen als `environmentName == 'production'`. Staging rolt dus zonder goedkeuring. | De volgorde beschrijven zoals de workflow haar draait: build, staging, goedkeuring, productie. |
| plan r. 334 | `docs/ontwerp/genereer.sh` "leest `schemaDoc.xlsx` → `Ontwerpkeuzes.md`" | Het register dat er nu staat, is een met de hand geschreven `.md`. `schemaDoc.xlsx` is het schemaregister (A-10) en niet het keuzeregister (A-11). | Eén leidende bron aanwijzen voor `Ontwerpkeuzes.md` en de rij in §8 daarop zetten, of de rij laten vervallen. |
| plan r. 356 | "de gecompileerde FSpec (via `ampersand export`-JSON of de daemon `/fspec`)" | Het subcommando `export` staat in `src/Ampersand/Commands/ExportAsADL.hs` en is geregistreerd in `src/Ampersand/Misc/Commands.hs` (r. 119, 168); het schrijft een `.adl`. De JSON-populatie komt van `populationToJSON`, dat het werklogboek (r. 47–51) via `ampersand population --build-recipe Grind` beschrijft. | Het commando noemen dat de JSON werkelijk levert. |
| plan r. 356 | "Opmaakbehoud is een aparte eis (V4, L1)" | V4 (r. 169) somt de vier dingen op die de eerste editor-versie laat bewerken; opmaakbehoud staat daar niet tussen. L1 gaat er wel over. | De verwijzing naar het opmaakvraagstuk van §12 en naar OK-33, in plaats van naar V4. |
| plan r. 374 | "de round-trip-maat van §12" | §12 noemt die maat "de onveranderde rondgang" (r. 531). "Round-trip-maat" is in §4 (r. 183) en OK-29 (r. 356) metriek 1, die FSpecs vergelijkt. Eén woord draagt zo twee maten. | In OK-33 de naam gebruiken die §12 zelf geeft. |
| plan r. 376 | "de vijf richtingen die §12 opsomt" | De tabel in §12 (r. 535–542) somt er zes op, en r. 544 zegt "Geen van deze zes is het geworden". Richting 6, één schrijver tegelijk, komt in de afweging niet terug. | Het getal gelijktrekken en richting 6 in de afweging opnemen. |
| plan r. 161 (A4) | "zie OK in §9" | De verwijzing draagt geen nummer; §9 bevat OK-26, die hierover gaat. | Het nummer erbij. |
| plan r. 402 | "D1–D25 als OK-1–OK-25; OK-26–OK-29 erbij" | §9 draagt inmiddels OK-26 tot en met OK-34, en het register draagt die negen. | De reeks bijwerken tot OK-34. |
| plan r. 218 | "`docs/ontwerp/Ontwerpkeuzes.md`: D1–D25 overgezet in de vijfdelige mal (OK-1 t/m OK-25)" | Het register zegt in zijn eigen inleiding (r. 6–11) dat D1–D25 in het architectuurdocument blijven, omdat overzetten vorm toevoegt en geen kennis. De nummers OK-1 tot en met OK-25 zijn daarmee onbezet. | Eén van beide teksten aanpassen, en vastleggen of OK-1–OK-25 gereserveerd blijven voor D1–D25. |
| plan r. 200 | "`feature/ampersand-serve` rebasen op main" | Regel 134 noemt inmiddels `daemon-split`. Gemeten: `feature/ampersand-serve` heeft 2 eigen commits en staat 155 achter `origin/main`; `daemon-split` heeft 3 eigen commits op de lokale hoofdlijn en staat 0 achter. | De branchnaam in de tabel van §5 gelijktrekken met die in §2. |
| plan r. 221 | "352 regels `RAP4.adl`" | `RAP4/src/RAP4.adl` telt 352 regels. `RAP4/RAP4.adl`, dat de projectinstructies als ingangsbestand aanwijzen, telt er 4. Twee bestanden dragen dezelfde naam. | Het pad erbij, zodat duidelijk is welk bestand geteld is. |
| plan r. 3, 328 | `commit-plan.md` | Verwijderd in `43b43f4`; alleen via git terug te vinden. | De commit-hash erbij (`git show 43b43f4^:docs/commit-plan.md`). *(bekend, 7 september)* |
| plan r. 147 | "Het handoff-document adviseert hetzelfde" | Het architectuurdocument noemt dit stuk `voortzetting.md` en plaatst het in Simons afstudeermap buiten de repo (arch. r. 9, 72, 364). | De naam en de vindplaats erbij, of het document onder `docs/` opnemen (A-17). *(bekend, 7 september)* |
| plan r. 185, 412 | export-interface `Atlas population`, `Atlas.ifc` | Bestaat alleen op `origin/simon/atlas-population-export`. | De branch erbij bij de eerste vermelding. *(bekend, 7 september)* |
| `RAP-guardrails/RAP4/Dockerfile.v2` r. 1 | "(D17, aanname A2)" | D17 legt `ampersand:v5.6.0` en `prototype-framework:v2.1.0` vast; het bestand pint v5.9.7 en v2.8.0. | Alleen A2 noemen, of D17 als vervangen markeren zodra de keuzes worden overgezet. |
| `RAP-guardrails/CLAUDE.md`, pin-tabel | "Framework voor het v2-werk · `ampersandtarski/prototype-framework`" | De cel draagt geen versie, terwijl de andere twee rijen er een dragen en `RAP4/Dockerfile.v2` r. 18 `v2.8.0` pint. | De versie in de cel. |

## 4. Wat de leeswijzer nog niet noemt

`docs/README.md` noemt het plan, het architectuurdocument en het literatuuronderzoek, en daarna de deployment-documenten. Van de inhoud van `docs/` komen deze paden er nog niet in voor: `deployment-guide.md`, `docker-deployment-guide.md`, `kubernetes-terminology.md`, `pipeline.md`, `Deployment of RAP.xlsx`, `Gmail - Vraag thesis.pdf`, `figures/`, `sidebar.js`, `solution-architecture/`, `wachters/` en `nacht/`. De laatste twee zijn deze week ontstaan: `wachters/` draagt de bevindingen van de wachters, `nacht/` het werklogboek.

De regels 3 tot en met 8 zijn Nederlands en de regels 10 tot en met 28 Engels, dus het document bedient twee lezers. Een `README.md` in de root van de repo, de landingsbaan uit A-2, is er nog niet.

Wat er nog moet komen: één regel per document in `docs/`, met per document de lezer erbij; een regel voor `docs/wachters/` en `docs/nacht/`; één taal per leeswijzer; en een korte root-`README.md` die naar `docs/README.md` wijst. *(de eerste drie punten waren op 7 september ook al aan de orde; `nacht/` is nieuw)*

## 5. Begrippen en hun invoering

Het plan opent §2 nu met een alinea die drie woorden invoert — denklijn, taaldienst met voortbrengingsdienst, en twin (r. 23) — en legt de meatgrinder uit op r. 79. Dat lost de meeste vragen van 7 september op. Wat nog openstaat, staat hieronder.

| Begrip | Waar het staat | Waarneming | Wat er nog moet komen |
| --- | --- | --- | --- |
| taaldienst / daemon | plan: taaldienst 26×, daemon 25× | Het plan gebruikt beide woorden door elkaar voor dezelfde dienst: taaldienst in §2 en in OK-31, daemon in A4, A5, §4 (r. 185), de tabel van §5 (r. 200), OK-26, OK-28, OK-29, denklijn 1, 2 en 4, en §12 (r. 519). Het werklogboek, de projectinstructies en het register gebruiken alleen taaldienst. | Eén woord kiezen. Blijft "daemon" nodig voor de containernaam of het endpoint, dan die uitzondering één keer noemen. |
| FSpec | plan r. 134, 161, 185, 329, 342, 354 | Wordt nergens ingevoerd, terwijl het naast twin (r. 23), getypeerd model (r. 28) en A-structuur (r. 78) staat. Een lezer heeft daarmee vier woorden voor de omgeving van hetzelfde ding. | Eén zin bij het eerste gebruik die zegt hoe FSpec zich verhoudt tot de twin en tot de A-structuur, of het woord vervangen door een van die twee. |
| guard / guardrail | guard met definitie op r. 191; guardrail op r. 241, 400, 464 en in de tabel van denklijn 5 (r. 470–476) | Het tweede woord is niet ingevoerd en draagt in denklijn 5 een eigen kolomkop. | Eén woord, of één zin die het verschil benoemt. |
| concept | taalelement op r. 15, 169, 442; modeldeclaratie op r. 352 (`Diagnostic`), 368 (`Epsilon`) en 388 (de gebeurtenis) | Hetzelfde woord draagt twee niveaus: het element dat een architect in zijn specificatie schrijft, en de CONCEPT-declaratie in RAP's eigen model of in FormalAmpersand. Het onderscheid staat nergens in de tekst. Dit is de val waar Stef op wees. | Eén zin in §2 die de twee niveaus scheidt, en daarna consequent één woord per niveau. |
| concept / begrip | concept op r. 15, 169, 442; begrip op r. 454, 458, 470, 488 | Denklijn 5 noemt "begrip" wat §1 en V4 "concept" noemen. | Eén woord voor het taalelement, in het plan, het register en de schermen. |
| heenweg | kop op r. 25; de betekenis blijkt uit r. 85 | De terugweg krijgt op r. 87 een zin die haar invoert; de heenweg krijgt die niet. | Eén zin bij de kop, parallel aan die van de terugweg. |
| journey | plan r. 85 met definitie; `CHANGELOG.md` en `CLAUDE.md` zonder | De changelog richt zich op wie het systeem gebruikt of beheert, en gebruikt daar een woord dat alleen in het plan is ingevoerd. | Het woord in de changelog vervangen door wat er gebeurt, of één keer uitleggen. |
| increment | plan r. 17 | Wordt op r. 17 als maat gebruikt; denklijn 5 (r. 450–478) geeft er pas inhoud aan. | Eén zin op r. 17, of het woord daar vervangen door "stap". |
| Grind | werklog r. 49 | Het recept heet zo in de compiler; het werklogboek voert het niet in. | "het recept Grind, dat van een script een populatie maakt", bij het eerste gebruik. |

Twee artefacten die de begrippen zouden dragen, staan nog niet in de registerlijst van §5 (r. 217–222). Wat er nog moet komen: een woordenlijst (A-5) van tien tot vijftien woorden in `docs/`, waaruit plan, werklogboek, register en model putten; en een leesbare tegenhanger (A-12) van `RAP4.adl` in de taal van de lezer. Met vier nieuwe woorden in één nacht — taaldienst, voortbrengingsdienst, twin, A-structuur — is de woordenlijst de eerste van die twee.

## 6. Waar de documenten elkaar tegenspreken

### De taaldienst en de gepinde compiler

Regel 101 van het plan zegt sinds vannacht dat de twee commits op de actuele hoofdlijn staan en dat de dienst daar bouwt en draait. Regel 519, de eerste kwetsbaarheid van §12, zegt nog "De daemon-branch bouwt niet op v5.9.7. Dan kost denklijn 0 een rebase-dag ... Zolang de daemon niet bouwt, is er geen terugweg". Het werklogboek (r. 24–43) beschrijft de proef die het tegendeel laat zien. Wat er nog moet komen: §12 bijwerken met de uitkomst van die proef.

### Het moment waarop de branch naar `main` gaat

Regel 97 en de buitenlus van §7 (r. 296–300) leggen vast dat elke denklijn naar `main` merget met een changelog-regel. De tabel in §5 (r. 199) zegt dat `feature/interactive-editor` naar `main` merget "als de acceptatie-journey groen is", en die journey is pas groen na denklijn 3. De projectinstructies en het werklogboek voegen een derde antwoord toe: de weg naar de gepinde compiler loopt via de v2-merge, en een commit-grendel met T1 kan niet op `main` staan vóór die merge. Het werklogboek geeft er sinds `12d9b08` een vierde antwoord bij (r. 170–192): de merge met `main` is geprobeerd en bewust afgebroken. Zeven bestanden botsen, waarvan vijf op de versiegeschiedenis die `main` weghaalde en waar de v2-lijn nog op leunt. Twee tellingen daaruit zijn na te meten en kloppen: de tabel noemt zeven bestanden en somt er zeven op, en `ExecEngineFunctions.php` noemt `ScriptVersion` 28 keer. Wat er nog moet komen: één zin in het plan die zegt welke denklijnen op de v2-lijn blijven, welke los naar `main` kunnen, en dat het afscheid van `ScriptVersion` op de v2-lijn zelf denklijn-werk is waar OK-34 aan hangt.

### D25 en D19 tegenover de code

De projectinstructies zeggen onder "Wat verouderd bleek" dat D25 de transactionele interface als lopend werk neerzet, en het plan zegt op r. 115 dat het architectuurdocument haar nog als lopend werk noemt. De D25-regel zelf (`docs/architecture-interactive-editor.md` r. 45) draagt inmiddels de status "✅ gebouwd (compiler v5.9.0 `TRANSACTIONAL INTERFACE`, framework v2.4.0, modelgestuurd sinds v2.4.3)". D19 loopt wel achter. Wat er nog moet komen: in beide teksten alleen D19 noemen.

### De omvang van het corpus

Het plan (r. 185) definieert het corpus als de 118 shouldSucceed-bestanden in `~/git/Ampersand/testing/Travis/testcases/`, "van in totaal 358". Het werklogboek (r. 148–150) meldt 203 scripts die moeten slagen, waarvan 200 binnen bereik. `Testing/meet-heenweg.py` (r. 26–32) kiest elk `.adl` in een map waarvan `testinfo.yaml` exitcode 0 verwacht, en dat levert die 203. Daarbij komt dat `docs/metingen.yml` als corpus `/Users/stef/git/Ampersand-daemon/testing/Travis/testcases` noemt, een vierde werkmap die in geen van de documenten voorkomt; §5 van het plan noemt drie repositories. Omdat §7 verbiedt een corpus te verschuiven om de metriek te laten stijgen, telt de definitie zwaar. Wat er nog moet komen: één corpusdefinitie, in het plan, met het pad erbij dat het harnas werkelijk gebruikt.

### De titel van OK-33

Het plan noemt haar op r. 370 "De tekst wordt bijgewerkt met een driewegsamenvoeging, met de vorige generatie als grondslag"; het register noemt haar sinds `da14089` "Het script draagt naast de tekst van de gebruiker de laatst voortgebrachte tekst, en die dient als grondslag bij een samenvoeging". De tweede vorm volgt de declaratieve stijl die §10 van het globale CLAUDE.md vraagt. Wat er nog moet komen: dezelfde titel in het plan.

### Eén RAP, niet twee

Hier vond ik geen tegenspraak. Het plan (r. 91) en de projectinstructies zeggen allebei dat er één RAP is, dat wat op `main` staat RAP ís, en dat er geen oudere versie onderhouden wordt. Ook het architectuurdocument spreekt dat niet tegen: de enige plaatsen waar het "twee" of "tweede" naast RAP zet, zijn D3 (een tweede front-end op dezelfde daemon), D19 (VS-code als tweede spoor voor de editor) en D22 (twee backend-fixes). Geen daarvan gaat over een tweede RAP.

### Monaco en de scripteditor

De gedeelde bewering van de drie documenten houdt stand, met één nuance. In `RAP4/src/Scripts.adl` staat `RELATION content[Script*ScriptContent] [UNI]` (r. 10) met `REPRESENT ScriptContent TYPE HUGEALPHANUMERIC` (r. 31), en `RAP4/src/Scripts.ifc` r. 36 geeft het veld "Content" in `INTERFACE "Nieuw script"` de rechten `cRUd`, dus bewerkbaar. De changelog van PrototypeFramework legt onder v2.4.0 vast dat een bewerkbare `HUGEALPHANUMERIC` als Monaco-editor met regelnummers rendert, en dat een `EditorService` de cursor kan verzetten. De gepinde v2.8.0 draagt dat dus. De nuance zit in het aanknopingspunt: het framework maakt van elke `file:line[:column]` in een alleen-lezen `BIGALPHANUMERIC` een aanklikbare verwijzing, dus dat pad loopt via tekst. OK-28 laat meldingen juist als populatie binnenkomen. Wat er nog moet komen: één zin in OK-28 die zegt hoe een melding uit de populatie bij de cursor komt, nu het framework daarvoor een tekstveld leest.

## 7. Getallen, gemeten aan de bron

| Waar | De tekst noemt | Gemeten | Wat er nog moet komen |
| --- | --- | --- | --- |
| werklog r. 73 | "T0 groen op alle 34 overlays" | 33 `kustomization.yaml`-bestanden onder `deployment/kubernetes`; dat is wat T0 afloopt (`run-all.sh` r. 50). | 33. |
| werklog r. 27 | "166 commits achter" | 166 ten opzichte van de lokale hoofdlijn, 155 ten opzichte van `origin/main`; de lokale hoofdlijn staat 11 commits vóór. | De meetlat erbij. |
| plan r. 185 | "van in totaal 358" in `~/git/Ampersand/testing/Travis/testcases/` | 315 `.adl` onder `Travis/testcases`, 358 onder heel `testing/`. | Eén noemer, met het pad dat erbij hoort. *(bekend, 7 september)* |
| plan r. 144 | "`main` staat daarmee twee commits vóór op deze branch" | Vier: `db27bd6`, `3a56597`, `3837a04`, `7e0b5af`. De laatste twee kwamen er met de uitvoering van V1 bij. | Vier, of "de commits sinds de merge-base `8750554`". |
| plan r. 185 | 118 shouldSucceed-bestanden | 111 in `prototype/shouldSucceed` plus 7 in `Parsing/shouldSucceed`. | — |
| plan r. 189 | 37 scripts die moeten falen: 21, 10, 6; nog 68 andere | 21, 10 en 6 kloppen; de 68 zijn 62 in `prototype/shouldFail`, 3 onder `Kleene` en 3 onder `Sentinel`. | — |
| plan r. 135 | Simons branch: merge-base februari 2024, 29 vóór, 88 achter | Merge-base 15 februari 2024; 29 eigen commits; 88 achter. | — |
| plan r. 412 | "De 16 TODO's in `AtlasImport.hs`" | 16. | — |
| werklog r. 148–157 | 203, 200, 197, 3, 3, 9 minuten, 98,5 procent | `docs/metingen.yml` draagt dezelfde getallen; 197 van 200 is 98,5 procent en 558,8 seconden is negen minuten. | — |

## 8. Declaraties zonder MEANING

De modelbestanden in deze scope zijn `RAP4/src/Contexts.ifc` en `RAP4/src/RAP4.ifc`. De wijziging sinds `92d40ff` voegt driemaal `hideSubOnNoRecords` toe aan een `BOX <TABS>` en haalt één lege regel weg. Er zitten geen RELATION-, RULE- of CONCEPT-declaraties in, dus er is in deze scope geen declaratie zonder MEANING. De annotatie zelf is te verantwoorden: `hideSubOnNoRecords` bestaat in PrototypeFramework sinds v2.2.0 en werkt daar op TABS via `BoxTabsComponent.visibleTabs`.

Het ontwerpkeuzenregister draagt de vijf delen van de mal bij alle negen keuzes: titel, meta-regel met nummer, status, datum en herkomst, de keuze zelf, genummerde overwegingen die bij het doel beginnen, en de twee impact-regels. Het openstaande vraagstuk onder "Nog te besluiten" (r. 227–236) draagt de eerste drie en mist de twee impact-regels; het draagt ook geen nummer, dus een commit of changelog-regel kan er nog niet naar verwijzen (waarde 7). Wat er nog moet komen: de twee impact-regels bij dat vraagstuk, en een besluit of een openstaand vraagstuk al een nummer krijgt.

## 9. Denklijnen op `main` zonder changelog-regel

`main` staat vier commits vóór op de merge-base `8750554`. Twee daarvan hebben hun regel in `CHANGELOG.md`: `3837a04` (student wordt user) en `7e0b5af` (één bron voor de vaste instellingen). Twee hebben die nog niet.

- `db27bd6` — "drop script-version history, keep only the latest script". Voor een gebruiker verandert hier zichtbaar gedrag: een script houdt geen eerdere versies meer, en compileren werkt op de laatste inhoud.
- `3a56597` — "add VIEWs so interfaces show names instead of ugly ids". De schermen tonen namen in plaats van interne sleutels.

Eén regel in de changelog staat er voor werk dat nog niet op `main` is: "Tabbladen in de Atlas zonder inhoud blijven verborgen" hoort bij `8a083a8` op `feature/interactive-editor`. Onder de kop "Nog niet uitgebracht" is dat te lezen, mits duidelijk is dat de kop ook branchwerk omvat.

Twee dingen die A-16 nog vraagt. De regels dragen geen R- of OK-nummers, dus het spoor van een effect naar zijn eis en zijn keuze loopt nog niet. En de twee regels onder "Toegevoegd" beschrijven het regressieharnas en de commit-grendel; §8 van het globale CLAUDE.md plaatst toetsen in het commit-bericht. De tweede regel, dat de uitrol naar staging op de journeys wacht, is voor een beheerder wel merkbaar. Wat er nog moet komen: twee regels voor `db27bd6` en `3a56597`, de nummers achter elke regel, en een keuze of het harnas in de changelog thuishoort.

## 10. Klantmateriaal

Het enige klantstuk in de repo is `docs/Gmail - Vraag thesis.pdf`, drie mails van 29 en 30 mei 2024. Het bestand staat nog ongetrackt, dus een wijziging eraan is niet met git vast te stellen. Geen van de vijf gecontroleerde documenten citeert het, dus er is niets van de klant herschreven. Wat er nog moet komen: de pdf onder git, zodat de volgende run wél kan vaststellen dat zij verbatim is gebleven.

De hypothese in §1 van het plan (r. 15) blijft toegeschreven aan Simons onderzoek zonder dat de bron in de repo staat. Dat punt stond ook in de vorige run.

## 11. Buiten de vraag en toch in de weg

`docs/nacht/OCHTENDVERSLAG.md` is tijdens deze run ontstaan en in `32263e7` vastgelegd. De stijlcheck geeft er exit 1 op, met tien vetgedrukte regelbeginnen tegen een drempel van drie (r. 27, 34, 40, 48, 54, 57, 61, 64). Dit document is het eerste dat Stef vanochtend leest en het viel buiten deze scope; verder is het niet beoordeeld. Wat er nog moet komen: de stijlcheck erop, en de tien aanhoudingen terugbrengen tot hoogstens drie.

Het werklogboek groeide tijdens deze run van 87 naar 192 regels en is inmiddels vastgelegd in `a3b0e82`. De stijlcheck-uitslag hierboven is bij 169 regels gemeten; bij 192 regels staan dezelfde twee treffers nog op r. 157 en r. 168, en komt er een vetgedrukt regelbegin bij op r. 190. A-17 zegt dat een rapportage het moment vastlegt en daarna niet meer verandert. Wat er nog moet komen: een slotregel in het logboek die zegt dat de nacht af is, zodat de zin "Elke regel is na te lopen in git" (r. 5) ook omgekeerd geldt.

## 12. Wat nieuw is ten opzichte van wat ik meekreeg

De coördinator gaf mee dat het architectuurdocument op D19 en D25 achterloopt en dat `docs/README.md` het plandocument inmiddels noemt; die twee komen hierboven niet als bevinding terug, behalve dat de D25-regel inmiddels bijgewerkt is en de twee documenten dat nog niet weten (§6).

Nieuw in deze run zijn: de `.gitattributes`-regel waardoor `merge=union` en `diff=excel` allebei niet werken; het verschil tussen de trappen in het plan en de trappen in `run-all.sh`; de scriptnamen `meet-roundtrip.sh` en `meet-shouldfail.sh` tegenover `meet-heenweg.py`; de plaats van de goedkeuringsstap in de uitrol; `.githooks/` dat op een andere branch staat dan het plan; de drie corpusdefinities en de vierde werkmap in `metingen.yml`; de tegenspraak tussen r. 101 en r. 519 over de taaldienst; de twee titels van OK-33; de rij `genereer.sh` met `schemaDoc.xlsx`; `ampersand export` dat een `.adl` schrijft en geen JSON; de verwijzing naar V4 voor opmaakbehoud; "vijf richtingen" tegenover zes; "round-trip-maat" voor twee maten; de ontbrekende nummers bij A4 en bij denklijn 0 stap 5; de tegenspraak tussen plan r. 218 en de inleiding van het register; het verschil tussen 34 en 33 overlays; de vier commits op `main` tegenover "twee"; de twee `RAP4.adl`-bestanden; de branchnaam in §5 tegenover die in §2; het ontbreken van D25 in de lijst "Wat verouderd bleek"; de ontbrekende versie in de pin-tabel; de verwijzing naar D17 in `Dockerfile.v2`; de twee changelog-regels die nog te schrijven zijn; en de begrippen daemon, FSpec, guardrail, concept, begrip, heenweg, journey, increment en Grind.

Bekend uit de run van 7 september en nog open: `commit-plan.md`, het handoff-document, `Atlas.ifc` op Simons branch, de noemer 358, de woordenlijst, de root-`README.md`, de twee talen in de leeswijzer, en de ongetrackte klant-pdf.

## 13. `git status --porcelain`

Gemeten bij het afsluiten van deze run. De vier bevindingenbestanden van vandaag staan als
ongetrackt in de lijst; de rest is het werk van 22 juni dat §12 van het plan beschrijft.

`~/git/RAP`, branch `feature/interactive-editor`, HEAD `32263e7`:

```
 M .github/workflows/RAPUsers.yml
 M .vscode/settings.json
 M RAP4/Dockerfile
 M RAP4/SIAMv4/SIAM_AccountSessionRoles.adl
 M RAP4/customizations/bootstrap/files/student-manifest-template.yaml
 M RAP4/customizations/public/app/ext/AceEditor/lib/ace/src-min-noconflict/mode-matlab.js
 M RAP4/customizations/public/app/ext/AceEditor/lib/ace/src-min-noconflict/mode-praat.js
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
 M docs/rap-deployment.md
?? .metals/
?? .scala-build/
?? "Event analysis RAP.xlsx"
?? Testing/Puppeteer/journeys/_drive.js
?? deployment/kubernetes/base/rap/rap.env
?? docker-compose.png
?? "docs/Gmail - Vraag thesis.pdf"
?? docs/solution-architecture/
?? docs/wachters/2026-09-09-correctheidswachter.md
?? docs/wachters/2026-09-09-deploywachter.md
?? docs/wachters/2026-09-09-documentwachter.md
?? docs/wachters/2026-09-09-registerwachter.md
```

`~/git/RAP-guardrails`, branch `guardrails-v2`, HEAD `da14089`:

```
(schoon)
```
