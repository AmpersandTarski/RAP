# Plan — de Atlas als editor: werkplaats, team en loop

*Geschreven 7 september 2026. Dit document vervangt `commit-plan.md` (juni 2026) als uitvoeringsplan. De doel-architectuur blijft staan in [architecture-interactive-editor.md](architecture-interactive-editor.md); dit plan zegt hoe we er komen.*

## 1. Opdrachtbegrip

Gevraagd is een plan voor de manier van werken: hoe de werkplaats eruitziet, hoe de AI-agents worden aangestuurd, wat we automatiseren, hoe een iteratielus het werk in stapjes vooruit brengt, en welk onderzoek — ook literatuuronderzoek — de keuzes daarin onderbouwt.

Stef wil daarmee bereiken dat RAP een omgeving wordt waarin hij in de Atlas een Ampersand-specificatie bewerkt en met één druk op de knop het prototype live brengt. De tekst in de editor wijzigt mee, de compiler geeft direct terugkoppeling, en zoveel mogelijk van die terugkoppeling komt uit invarianten van RAP zelf.

Het werk hieronder is gepland onder de aannames van §3. Waar een aanname het plan zou omgooien, staat dat erbij.

### De vraag achter de vraag

Aan de Atlas-als-editor heeft Simon van Roozendaal eerder werk verricht (Universiteit Twente, 2024), zij dat hij hierover niet heeft gerapporteerd. De aanname achter dat onderzoek was: Formele specificatietalen worden in de architectuurpraktijk nauwelijks gebruikt omdat de *leerdrempel* te hoog is. Om die leerdrempel te verlagen, proberen we om een architect concepten, relaties en regels direct te laten bewerken via een gebruikersinterface, in plaats van ADL-tekst te typen. Je kunt dan een functionele specificatie maken zonder de taal te beheersen. Dat verbreedt de doelgroep van Ampersand van "wie ADL schrijft" naar "elke enterprise-architect".

Dat is de maat voor elk increment in dit plan: brengt het een architect dichter bij een specificatie zonder kennis van de ADL syntax?

## 2. Wat er ligt

De stand is feitelijk vastgesteld op 7 september 2026 in de drie repositories. Wat hieronder "bewezen" heet, is bewezen in een eerdere sessie en hier niet opnieuw gedraaid.

Drie woorden komen hieronder steeds terug. Een *denklijn* is één samenhangende gedachte op één git-branch (globaal CLAUDE.md §7). De *taaldienst* is de Ampersand-compiler als langlopende dienst, die RAP over HTTP bevraagt en die tekst en populatie in elkaar omzet; naast haar staat de *voortbrengingsdienst*, die van een populatie een prototype en andere artefacten maakt (OK-31). De *twin* is het gecompileerde model dat de taaldienst per script in geheugen houdt als afspiegeling van de populatie in RAP.

### De heenweg werkt

De plaat hieronder toont waar dit plan naartoe werkt, niet wat er vandaag draait. Eén specificatie leeft in twee vormen naast elkaar, allebei binnen RAP: het script als tekst en de populatie van FormalAmpersand. Het vertalen tussen die vormen doet de compiler, en die komt als twee afzonderlijke diensten buiten RAP te staan.
De taaldienst parseert, typecheckt en hertaalt, en houdt het getypeerde model in geheugen als twin van de populatie. De voortbrengingsdienst bakt het prototype-image en genereert de overige artefacten. Doorgetrokken pijlen vormen de hoofdstroom van tekst naar Atlas; gestippelde pijlen zijn de terugkoppeling en de voortbrenging.

```mermaid
flowchart TB
  editor(["Script-editor"])
  atlas(["Atlas"])
  subgraph taal["Taaldienst — parseren, typechecken, hertalen"]
    twin[("Twin<br/>getypeerd model in geheugen")]
  end
  subgraph rap["RAP"]
    T2[("Ampersand script")]
    T1[("Populatie van<br/>FormalAmpersand")]
    regels["RAP-invarianten<br/>RULE's in RAP4.adl"]
    diag[("Meldingen<br/>fout · ernst · element")]
  end
  maker["Voortbrengingsdienst<br/>stateloos: krijgt een getypeerde populatie"]
  proto(["Prototype, live"])
  arte(["Documentatie · diagrammen · …"])

  editor -->|"typen"| T2
  atlas -->|"bewerken en opslaan"| T1
  regels -.->|"schending, zonder dienst"| atlas
  diag -.->|"naast het element"| atlas
  T1 -->|"tonen"| atlas

  T2 -->|"compileRequest:<br/>script aanbieden"| twin
  twin -->|"populatie terug,<br/>RAP laadt in"| T1
  T1 -.->|"na opslaan aanbieden"| twin
  twin -.->|"script herschreven"| T2
  twin -.->|"oordeel van de compiler"| diag

  T1 -.->|"protoRequest:<br/>getypeerde populatie"| maker
  maker -.-> proto
  maker -.-> arte

  classDef ctxRap fill:#eef4ff,stroke:#3b6bd6
  classDef ctxTaal fill:#eefaf0,stroke:#3a9a55
  classDef gen fill:#f6eeff,stroke:#7b4fc9
  classDef artefact fill:#ffffff,stroke:#333,stroke-width:1.5px
  classDef ui fill:#fff7e6,stroke:#c98a1a
  class rap ctxRap
  class taal ctxTaal
  class maker gen
  class T1,T2,twin,diag artefact
  class atlas,editor,proto,arte ui
```

De gebruiker triggert diensten met knoppen in de user-interfaces van RAP.
RAP bevraagt de taaldienst elke keer dat hij het script opslaat. De taaldienst antwoordt in real-time en heeft niets buiten haar eigen geheugen nodig. De voortbrengingsdienst draait op verzoek en kan toegang nodig hebben tot externe resources (Docker, Kubernetes, Pandoc, etc.).

Rap en de twee diensten wisselen de getypeerde populatie uit; de zgn. A-structuur.
De meatgrinder is een component in de taaldienst, die een A-structuur afbeeldt op de database, precies conform het FormalAmpersand schema.
Zo herstelt de meatgrinder de twin-relatie tussen script en de database na een edit-actie in het script.
De meatgrinder "vermaalt" niet verder dan tot termen.
In RAP is een term dus een atoom, die ondeelbaar als string in de database terechtkomt.
Alleen de taaldienst manipuleert met termen.

Op branch `feature/interactive-editor` werkt de weg van tekst naar Atlas. Een gebruiker logt in, typt een script, drukt op compileren en ziet de relatie die hij schreef terug in de Atlas. Zo'n gang van begin tot eind heet hieronder een *journey*. Deze eerste ligt vast als geautomatiseerde test, zodat latere wijzigingen haar niet ongemerkt breken.

De taaldienst bestaat al in ruwe vorm, op een eigen Ampersand-branch. Zij beantwoordt vijf vragen: leef je nog, klopt dit script, wat betekent deze term, geef me de gecompileerde vorm, en maak van deze populatie weer tekst. Die laatste is de terugweg. Dat zij door de containers heen werkt, is eerder aangetoond.

### RAP gaat naar framework v2, en oude versies blijven niet bestaan

RAP is één toepassing. Wat op `main` staat en draait, ís RAP. Er wordt geen oudere versie onderhouden, ook niet correctief. Dit document beschrijft dus geen tweede RAP naast de bestaande, maar de RAP waar we naartoe werken; elke merge naar `main` levert opnieuw de enige versie op.

Vandaag bouwt die toepassing op prototype-framework v1.18.1, met een eigen scripteditor in AngularJS. Het werk in dit plan bouwt op framework v2 met de generieke Angular-frontend, uit een tweede bouwbestand dat voorlopig alleen op de eigen machine draait. Dat tweede bestand is een tussenstation: zodra v2 naar `main` gaat, neemt het de plaats in van het huidige.

De overgang laat geen gat achter waar de gebruiker last van heeft. De eigen AngularJS-schermen dragen niet over naar v2, maar de scripteditor komt daarvoor in de plaats zonder dat RAP er iets voor hoeft te bouwen: `ScriptContent` is een univalente HUGEALPHANUMERIC, en het framework rendert die met Monaco, met regelnummers en een aanknopingspunt voor aanklikbare meldingen. Wat het architectuurdocument onder D19 nog als werk opvoert, levert het framework dus al. Tot de merge wacht alleen een wijziging die pas op v2 betekenis krijgt. Het verbergen van lege tabbladen is er zo een: de eigenschap die dat regelt, leeft in de templates van v2.

Dat past bij de regel waaronder dit hele plan werkt. Elke merge naar `main` levert een RAP op die het doet, dus geen enkele stap laat de gebruiker met minder achter dan hij had. De denklijnen zijn de kleine stappen daarheen, en het werk is af zodra `main` het plan volledig draagt.

### De versies van de gereedschappen lopen uiteen

Het bouwbestand voor v2 wijst naar images die in juni lokaal zijn gebouwd, met compiler v5.6.0 en framework v2.1.0. Een tweede werkbank wijst naar de gepubliceerde v5.9.7 en v2.6.0. De hoofdlijn van de compiler staat op v5.9.7 en die van het framework op v2.8.0. De branch met de taaldienst liep ver achter, maar had zelf maar twee commits. Die staan sinds 9 september op de actuele hoofdlijn, en de dienst bouwt en draait daar; §2 van het werklogboek beschrijft de proef.

Dat betekent werk vooraf. Zolang die versies uiteenlopen, zegt een meting weinig, want zij meet dan mede het verschil tussen de gereedschappen. Denklijn 0 pint ze daarom op één paar en stelt vast of de taaldienst op die versie bouwt.

### De terugweg ligt in stukken klaar

Alle onderdelen van de weg terug bestaan, maar geen twee ervan liggen naast elkaar.

Simons exportinterface, die de populatie van een script als JSON aanbiedt, staat alleen op een oude branch die sinds februari 2024 uit de pas loopt. De importkant staat wel op de hoofdlijn van de compiler en leest precies het formaat dat die interface levert: een geneste context met de termen als tekst, die een parse-structuur oplevert. Aanname A3 kiest een andere vorm, dus van die import blijft de afbeelding tussen FormalAmpersand en de A-structuur bruikbaar en de JSON-vorm niet. De taaldienst kan van een populatie weer een script maken, en dat het resultaat compileert is aangetoond. De aanroep vanuit RAP is geschreven en vastgelegd.

Wat ontbreekt, is de exportkant op de RAP-code van vandaag en de knop die de keten sluit. Daarmee is denklijn 1 belegd.

### De transactionele interface is af

Het architectuurdocument noemt deze nog als lopend werk. Dat klopt niet meer.

Een interface kan sinds compilerversie v5.9.0 als transactioneel worden aangemerkt. Het framework voerde die modus in met v2.4.0 en verfijnde haar tot v2.4.8: wijzigingen worden verzameld en pas bij opslaan doorgevoerd, en de knop wordt pas actief als er geen regel meer geschonden wordt. Het vervolgwerk, dat alleen nog herrekent wat de laatste wijziging raakt, ligt op een eigen werkbank en is niet in de hoofdlijn opgenomen.

Voor dit plan is de gevolgtrekking eenvoudig. Het framework hoeft niet eerst iets te leren; de eerste denklijn is de terugweg.

### Wat het onderzoek naar incrementeel evalueren hier betekent

Een eerder onderzoek gebruikte RAP als proefvoertuig voor de vraag of de kosten van het bewaken van regels kunnen meeschalen met de wijziging in plaats van met de omvang van de database. De notities en de bijbehorende bewijzen liggen in de Ampersand-repository. Zij wijzen de transactionele interface aan als de plek waar die kosten terugkeren, en geven een ladder van ingrepen om de wachttijd te drukken.

Dat raakt dit plan rechtstreeks. Een Atlas die bij elke opgeslagen wijziging haar invarianten nagaat, komt op diezelfde plek uit. De ladder ligt er dus al voor het moment dat de metingen laten zien dat hij nodig is.

### Waar het ligt

De alinea's hierboven noemen de dingen bij hun rol. Wie ze wil openen, vindt ze hier.

| Wat | Waar |
| --- | --- |
| De eerste journey als geautomatiseerde test | `Testing/Puppeteer/journeys/` in deze repository |
| De taaldienst | Ampersand-branch `daemon-split`, met `/health`, `/check`, `/translate`, `/fspec`, `/import` en `/population` |
| Simons exportinterface | RAP-branch `origin/simon/atlas-population-export`, merge-base februari 2024, 29 commits vóór en 88 achter |
| De importkant van de compiler | `src/Ampersand/Input/AtlasImport.hs` op de hoofdlijn |
| De aanroep vanuit RAP | `DaemonAtlasImport` in `RAP4/customizations/bootstrap/files/ExecEngineFunctions.php` |
| De twee bouwbestanden | `RAP4/Dockerfile` voor v1, `RAP4/Dockerfile.v2` voor v2 |
| Het onderzoek naar incrementeel evalueren | Ampersand-issues #1687, #1690 en #1692, met notities en bewijzen onder `docs/proofs/` |
| De beslissingen D1 tot en met D25 | [architecture-interactive-editor.md](architecture-interactive-editor.md) |

### Wat in de weg ligt

- **De versiegeschiedenis van scripts is verwijderd.** Commit `db27bd6` op `main` (25 juni 2026) haalt `ScriptVersion` uit `Scripts.adl` en `RAP4.adl` en hernoemt `CompileToNewVersion` naar `CompileScript`; `main` staat daarmee twee commits vóór op deze branch. Dat was opruimwerk: ongebruikte code eruit en minder beslag op de database. De wens die eronder ligt, een log waarop ongedaan maken kan steunen, staat als vraagstuk in §12.
- In de RAP-working-tree staan ruim vijftig gewijzigde en enkele ongetrackte bestanden, gedateerd 22 juni 2026: een hernoeming student → user (RAP4USER, k8s-manifests, SpecFlow, Gatling-fixtures) en een opschoning van de Kubernetes-overlays. Ze horen niet bij deze klus en staan al elf weken los; vóór de eerste commit van denklijn 0 gaan ze op een eigen branch of worden ze verworpen (vraag V1). Ook `docs/solution-architecture/` (het generatorrapport van 15 juni) en `docs/Gmail - Vraag thesis.pdf` staan ongetrackt.
- RAP heeft nog geen `CLAUDE.md`, `Ontwerpkeuzes.md`, `Requirements.xlsx` of changelog; die komen er in denklijn 0. De beslissingen D1–D25 staan als tabel in het architectuurdocument, buiten de vijfdelige mal van §10 van het globale CLAUDE.md.
- Simons branch laat zich niet mergen. Stef koos op 8 september 2026 voor opnieuw opbouwen, met overname van wat nuttig en onderhoudbaar is, in lijn met de eigen werkwijze. Het handoff-document adviseert hetzelfde.
- De docs-leeswijzer (`docs/README.md`) noemt alleen de deployment-documenten; de architectuur- en plandocumenten staan er niet in.
- De open RAP-issues #389–#391 (juni 2026) gaan over de daemon-configuratie in Kubernetes en blijven relevant voor de uitrol.
- **De Atlas-interfaces zijn kijkvensters, en de standaard staat goed.** RAP bouwt met `--crud-defaults cRud`, dus een boxitem zonder annotatie mag alleen gelezen worden. In de gegenereerde interfaces staan precies twee schrijfbare items, allebei in `ContextDetailed` en allebei expliciet geannoteerd. Die interface hoort bij de rol `Advanced`, die nergens in het model wordt toegekend, dus vandaag komt niemand er. Voor denklijn 5 betekent het dat openstellen een bewuste handeling blijft.

## 3. Aannames en vragen aan Stef

Het werk kan onder de eerste vijf aannames beginnen; de vragen erna blokkeren de denklijn waar ze bij staan. Stef bevestigde A1, A2, A4 en A5 op 8 september 2026 en scherpte A3 aan.

| #   | Aanname                                                                                                                                                                                                                                                                                                   | Als het anders is                                                                                                                                       |
| --- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------- |
| A1  | RAP is voor dit werk een **soloproject** in de zin van §7: één menselijke ontwikkelaar, meerdere Claude-sessies. Werk gaat op branches per denklijn; `main` wordt pas na akkoord gepusht, omdat `main` een uitrol kan raken (geen verklaring in een project-CLAUDE.md, dus de veilige aanname).           | Werkt er een tweede persoon mee, dan wijzigt alleen de push-discipline (§7 "teamproject").                                                              |
| A2  | De **toolchain** voor dit werk is de gepubliceerde `ampersand:v5.9.7` + `prototype-framework:v2.8.0`; de lokale juni-images gaan eruit. De daemon krijgt een eigen image op dezelfde compilerversie.                                                                                                      | Kiest Stef voor een gepinde oudere versie, dan blijft de aanpak gelijk en veranderen alleen de pins.                                                    |
| A3  | Het **canonieke JSON-formaat** tussen RAP en de diensten is de A-structuur, in beide richtingen dezelfde. Het volgt de A-structuur zoals Haskell haar kent en daarmee het deel van FormalAmpersand dat haar weerspiegelt; de verschillen tussen die twee liggen aan de kant van de diensten glad (OK-32). | Laat een deel van FormalAmpersand zich niet op de A-structuur afbeelden, dan gaat dat deel niet over de lijn en staat het als work-item bij denklijn 1. |
| A4  | De **context** van een specificatie is één `Script` in RAP, met één FSpec-twin in de daemon. FormalAmpersand kent meerdere contexten per populatie; dit plan gebruikt die vrijheid niet vóór de compiler haar ondersteunt (zie OK in §9).                                                                 | Wil Stef nu al over contexten heen bewerken (patterns delen tussen scripts), dan wordt dat een eigen denklijn met compilerwerk.                         |
| A5  | **Typechecken blijft bij de compiler.** De procesregels in RAP nemen de checks over die in relatiealgebra over FormalAmpersand uit te drukken zijn; wat een typechecker met unificatie vraagt, blijft een daemon-vraag. Denklijn 4 meet hoe groot elk deel is.                                             | —                                                                                                                                                       |

Alle vier de vragen zijn op 8 september 2026 beantwoord.

- **V1 is uitgevoerd.** De wijzigingen van 22 juni staan als twee commits op `main`: de hernoeming van student naar user in de uitrol en de tests, en één bron voor de vaste, niet-geheime instellingen. Het verbergen van lege tabbladen staat op deze branch, omdat `hideSubOnNoRecords` een eigenschap is van prototype-framework v2 en `main` RAP nog op v1.18.1 bouwt. Wat niet meeging, staat hieronder bij de kwetsbaarheden.
- **V2 valt uiteen in een beslissing en een vraag.** De vertaling loopt via de diensten (A3, OK-30), dus een eigen `atlas-import`-commando komt er niet. Wat de commando's van de compiler worden zodra hij losse termen en losse interfaces vertaalt, staat als vraagstuk in §12.
- **V3: de autoresearch-plugin draait niet.** De hoofdsessie speelt de lus met de hand na, met dezelfde discipline: één mechanische metriek, een guard die groen blijft, en commit vóór verify. De hooks van de plugin ontbreken daarbij, dus de bewaking van gevaarlijke commando's ligt bij de hoofdsessie zelf.
- **V4: de eerste editor-versie laat vier dingen bewerken.** Concepten met hun definitie, relaties met signatuur en MEANING, regels met formele term en MEANING, en purposes. Patterns, interfaces, ENFORCE en idents volgen later, en `AtlasImport.hs` dekt de laatste twee vandaag nog niet.

## 4. Het doel meetbaar

Een plan dat in een lus draait, heeft een maat nodig die een machine kan uitrekenen. Drie maten dragen dit plan. De eerste is de acceptatie-journey; de andere twee zijn metrieken voor een lus.

### De acceptatie-journey

De huidige eerste journey (script → compile → Atlas) bewijst de heenweg. De nieuwe journey bewijst het doel:

> Een gebruiker logt in, opent een script in de Atlas, voegt een relatie toe via de Atlas, slaat op, ziet direct dat de compiler de wijziging accepteert, ziet de `.adl`-tekst meegewijzigd, drukt op *Prototype* en opent het draaiende prototype waarin de nieuwe relatie een veld is.

Die journey komt als Puppeteer-test `atlas-edit-to-prototype.test.js`, en is klaar zodra hij op een verse installatie groen draait.

### Metriek 1: round-trip-getrouwheid

Voor een `.adl`-script *s*: compileer *s* tot populatie, exporteer de populatie als `Atlas population`-JSON, laat de daemon er een `.adl` van maken, compileer die opnieuw, en vergelijk de twee FSpecs op de elementen die de editor bewerkt (concepten, relaties met signatuur en eigenschappen, regels met genormaliseerde term, MEANING- en PURPOSE-teksten met taal). De metriek is het percentage scripts uit een corpus waarvoor de vergelijking sluit. Het corpus zijn de `.adl`-bestanden in `~/git/Ampersand/testing/Travis/testcases/` die de compiler accepteert (118 "shouldSucceed"-bestanden, van in totaal 358), plus RAP's eigen modellen. Het bewerkbare oppervlak van de lus zijn `Atlas.ifc` (export), `AtlasImport.hs` en de daemon; het corpus staat vast.

### Metriek 2: dekking van compilerfouten door procesregels

De compiler heeft 37 scripts die *moeten* falen: 21 in `TypeChecker/shouldFail`, 10 in `Check/ShouldFail`, 6 in `Parsing/shouldFail`. De zes parseerfouten leveren geen populatie op, dus daar kan geen regel op vuren; het bereikbare maximum van deze metriek is 31. De compiler heeft nog 68 andere shouldFail-scripts (62 in `prototype/shouldFail`, de rest onder `Kleene` en `Sentinel`); die falen pas bij het genereren van een prototype of horen bij een taaluitbreiding en blijven buiten deze metriek tot denklijn 4 ze beoordeelt. Voor elk van de overige scripts: welke compilerfout geeft de compiler, en meldt RAP diezelfde fout als schending van een procesregel op de FormalAmpersand-populatie? De metriek is het aantal shouldFail-scripts waarvan de fout door een procesregel van RAP wordt gemeld, met als harde randvoorwaarde dat geen enkel shouldSucceed-script een schending krijgt (precisie 100 %). Het bewerkbare oppervlak zijn de regels in `RAP4.adl`; de corpora staan vast. Deze metriek beantwoordt Stefs vraag "hoeveel compile-time checks kunnen invarianten worden?" (sinds OK-35: procesregels) met een getal in plaats van een mening.

Beide metrieken hebben een **guard**: een toets die altijd groen moet blijven, zodat de lus geen gedrag breekt terwijl de metriek stijgt. De guard is het regressieharnas van §5.

## 5. De werkplaats

### Drie repositories, één toolchain

| Repository                 | Rol in dit werk                                                                   | Branch-afspraak                                                                                                                 |
| -------------------------- | --------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------- |
| `~/git/RAP`                | RAP-model (`RAP4/src`), ExecEngine-PHP, Puppeteer-harnas, compose-stack, dit plan | branch per denklijn vanaf `feature/interactive-editor`; die branch merget naar `main` als de acceptatie-journey groen is        |
| `~/git/Ampersand`          | daemon (`serve`), `AtlasImport.hs`, testcorpora                                   | `feature/ampersand-serve` rebasen op main; daarna één branch per compilerwijziging, PR naar main volgens de regels van die repo |
| `~/git/PrototypeFramework` | leverancier van v2.8.0; alleen als een Atlas-eis een framework-feature vraagt     | eigen CLAUDE.md van die repo geldt                                                                                              |

De toolchain wordt op één plek gepind: `RAP4/Dockerfile.v2` en `docker-compose.yml` noemen `ampersand:v5.9.7`, `prototype-framework:v2.8.0` en het daemon-image met zijn tag. Een verhoging van een pin is een eigen commit met de keten-test erbij.

### Worktrees per denklijn

Een denklijn (§7 globaal CLAUDE.md) is één samenhangende gedachte op één branch. Twee sessies delen nooit een working tree; elke parallelle denklijn krijgt een worktree `../RAP-<naam>`. Bestaande worktrees: `RAP-incremental-evaluation` (Ampersand#1687, afgerond; opruimen na overname van de pins). Wat gitignored is — `.env`, `Testing/Puppeteer/node_modules`, lokale images — komt niet mee en wordt bij het openen gekopieerd of opnieuw gebouwd.

### De lokale stack en de grendel

`docker-compose.yml` draait RAP lokaal op `:8088`; `docker-compose.deploy.yml` beschrijft de serverstack met de daemon op het interne netwerk `rap_compute`. Voor dit werk krijgt de lokale stack de daemon-service ook, zodat de acceptatie-journey lokaal draait. Eén compose-stack per machine tegelijk: het bouwscript claimt `mkdir /tmp/rap-stack.lock` en geeft die met een `trap` vrij (§7 "grendel"), zodat twee sessies elkaar niet de poort afnemen.

### De registers die RAP nog niet heeft

Denklijn 0 maakt aan wat de artefactenblauwdruk (`~/.claude/team/Artefacten.md`) van elk project vraagt en wat RAP mist:

- `CLAUDE.md` in de root van RAP: toolchain-pins, de keten-testen, de grendel, de deploy-koppeling van `main`, waar de registers staan. Kort; het verwijst naar het globale document.
- `docs/ontwerp/Ontwerpkeuzes.md`: D1–D25 overgezet in de vijfdelige mal (OK-1 t/m OK-25, met status `geldig` of `vervangen door`), zodat er één register is en de tabel in het architectuurdocument daarnaar verwijst. Schrijf dit met de skill `ontwerpkeuzes`.
- `docs/Requirements.xlsx`: de eisen aan de editor, met herkomst (Simons opdrachtsomschrijving, Stefs opdracht van 7 september, de journeys).
- `CHANGELOG.md` (Keep-a-Changelog): één regel per merkbaar effect op `main`.
- `docs/schemaDoc.xlsx` voor het RAP-model, met de skill `schemadoc`. RAP is een metamodel-toepassing met 352 regels `RAP4.adl`; de matrices maken zichtbaar welke FormalAmpersand-relaties RAP wel en niet meeneemt (de "bewuste metamodel-subset" uit D22).
- `docs/README.md` als leeswijzer die ook de architectuur- en plandocumenten noemt.

### Het regressieharnas

Het harnas is de guard van elke lus en de merge-gate van elke denklijn. Eén runner, `Testing/run-all.sh`, draait in oplopende zwaarte:

| Trap | Wat                                                                                                          | Duur     | Wanneer                                 |
| ---- | ------------------------------------------------------------------------------------------------------------ | -------- | --------------------------------------- |
| T0   | `kustomize build` op elke overlay                                                                            | seconden | elke wijziging onder `deployment/`      |
| T1   | `ampersand proto --no-frontend RAP4.adl --crud-defaults cRud` in de gepinde compiler                          | seconden | elke wijziging in `.adl`/`.ifc`         |
| T2   | compiler-testsuite van de aangeraakte corpora (`testing/Travis`)                                             | minuten  | elke compilerwijziging                  |
| T3   | `docker compose build` van rap4 en daemon                                                                    | minuten  | Dockerfile/customizations               |
| T4   | Puppeteer-journeys tegen de lokale stack (login, script→Atlas, en straks atlas-edit→prototype)               | minuten  | vóór elke commit op een denklijn-branch |
| T5   | metriek 1 en 2 over de corpora, met de uitslag als regel in `docs/metingen.yml` (append-only, `merge=union`) | minuten  | elke lus-iteratie; vóór elke merge      |

T1 gebruikt niet `ampersand check`. Dat commando laadt PrototypeContext niet, en RAP's brug naar de framework-rollen verwijst daarnaar, dus `check` meldt een ontbrekende relatie op een model dat prima bouwt. Het bouwcommando is de toets, met dezelfde vlaggen als de Dockerfile.

Elke nieuwe toets faalt eerst één keer expres, met een foute verwachting, als bewijs dat hij falen kan. De Correctheidswachter controleert dat (§6).

#### Waar de guardrails staan, en waar het gat zit

Het harnas werkt alleen als iets het afdwingt. Vandaag gebeurt dat op drie plekken, en er zit één opening tussen.

De eerste plek is de commit. Een hook in `.githooks/` draait T0 en T1 op wat de commit raakt, dus in seconden en zonder containers. Dat is de goedkoopste grendel die er is, en hij bewaakt de twee dingen die het vaakst breken: een model dat niet meer bouwt en een uitrol die naar een bestand wijst dat niet bestaat.

De tweede plek is de pull request. Daar draaien de bestaande toetsen van SpecFlow, Gatling en RobotFramework.

De derde plek is de uitrol. Een push naar `main` bouwt de image, en omdat de bouw het model compileert komt een kapot model niet door. Daarna volgt een goedkeuringsstap en pas dan staging en productie.

De opening zit tussen de tweede en de derde. De toetsen hangen aan een pull request, de uitrol aan een push naar `main`. Wie rechtstreeks naar `main` pusht, rolt dus uit zonder dat één van die toetsen heeft gedraaid. Daar komt bij dat de journeys van Puppeteer in geen enkele workflow voorkomen: zij draaien alleen op de eigen machine. Onder de regel dat elke merge naar `main` een werkende RAP oplevert, is dat de plek waar die regel niet wordt afgedwongen. Denklijn 0 dicht haar door de journeys op push naar `main` te laten draaien vóór de uitroltaak, en door de compose-stack in die workflow te starten.

## 6. Het team: wie doet wat

De samenstelling volgt §13 van het globale CLAUDE.md. Hier staat alleen wat voor RAP anders of concreet is.

De hoofdsessie bouwt en coördineert. Zij is eigenaar van `main` en van elke denklijn-branch, voert het werk uit met de skills als gereedschap, beslist over elk signaal van een wachter en schrijft de wachterlog-regels.

Vier wachters draaien vóór elke merge naar `main` en bij elke nieuwe context, parallel, in de voorgrond, hoogstens vier tegelijk. Per run krijgt elke wachter mee: het project (RAP), de scope (alleen wat sinds de merge-base veranderde), het pad voor zijn bevindingenbestand (`docs/wachters/<datum>-<wachter>.md`), wat hij mag draaien (T1–T5), en de bevindingen die al bekend zijn. Hun uitkomst komt letterlijk in het merge-bericht. Elke run krijgt één regel in `~/.claude/team/Wachterlog.yml`.

| Wachter             | Wat hij voor deze klus bewaakt                                                                                                                                                  |
| ------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Correctheidswachter | draait T1–T5 zelf; meet elke claim uit een commit-bericht na ("round-trip 92 %" moet in `metingen.yml` staan); laat elke nieuwe journey en elke nieuwe regel één keer falen |
| Registerwachter     | legt `Ontwerpkeuzes.md`, `Requirements.xlsx` en `schemaDoc.xlsx` naast `RAP4.adl` en de journeys; elk gat wordt een work-item                                                   |
| Documentwachter     | leeswijzer, changelog, dit plan en het architectuurdocument; klantwoorden (Atlas, script, prototype, context) consequent; `stijlcheck.sh`                                       |
| Deploywachter       | pins in Dockerfile, compose en k8s gelijk; de grendel; geen `:local`-images op een branch die naar `main` gaat; issues #389–#391                                                |

RAP heeft geen Bewijzer nodig zolang RAP geen bewijsbestanden draagt. De Isabelle-bewijzen van het incremental-evaluation-onderzoek staan in de Ampersand-repo; daar geldt die rol.

Onbemande runs mogen lezen en melden, nooit mergen, pushen, issues sluiten of verwijderen.

### Waar het team Stef ontzorgt, en hoe hij dat merkt

Vooraf gezegd, zodat het achteraf te toetsen is:

1. **Stef hoeft niet zelf na te meten** of een commit-bericht waar is. De Correctheidswachter doet dat; Stef ziet het aan het blok "Wachters" in elk merge-bericht en aan de regel in `metingen.yml`.
2. **Stef hoeft niet te vragen of iets in het register staat.** De Registerwachter meldt elk gat als work-item; Stef ziet het aan de open GitHub-issues met label `register`.
3. **Stef hoeft niet te bewaken dat de lus geen gedrag breekt.** De guard (T4) doet dat per iteratie; Stef ziet het aan `metingen.yml`, waar elke regel de guard-uitslag draagt.
4. **Stef hoeft niet te onthouden waarom iets zo besloten is.** Elke keuze staat in `Ontwerpkeuzes.md` met alternatieven en reden; Stef ziet het aan het OK-nummer in commit en changelog.
5. **Stef hoeft niet te weten welke wachter zijn geld waard is.** Het wachterlog telt per run wat de wachter vond en wat daarvan is gevolgd; na tien runs op RAP volgt per wachter een voorstel.

Een belofte zonder zichtbaar spoor telt niet. De afronding van elke denklijn noemt of deze vijf sporen er zijn.

## 7. De loop

Stef vraagt of het een idee is om het werk in een lus te doen "zodat je in de juiste richting kunt doormarcheren". Het antwoord is ja, met een onderscheid.

Een **lus in de zin van Karpathy's autoresearch** is een cyclus *wijzig → verifieer → houd of verwerp*, tegen één mechanische metriek, met een guard die altijd groen blijft. Zo'n lus werkt waar een machine het oordeel kan uitrekenen. Hij werkt niet waar het oordeel een ontwerpbeslissing is: welk JSON-formaat canon wordt, waarin de log van wijzigingen leeft, of welke velden een architect mag bewerken. Die beslissingen neemt de hoofdsessie met Stef, één keer, en legt ze vast.

Daarom twee lussen in elkaar:

```mermaid
flowchart TB
  subgraph buiten["Buitenlus — één rondgang per denklijn (dagen)"]
    direction LR
    issue["GitHub-issue<br/>doel, metriek, guard,<br/>klaar-criterium"] --> branch["branch + worktree<br/>eerste commit draagt<br/>de merge-gate"]
    branch --> binnen
    binnen --> gate["merge-gate:<br/>RAP doet het,<br/>T1–T5 groen,<br/>vier wachters"]
    gate --> merge["merge --no-ff<br/>changelog-regel<br/>registers mee"]
  end
  subgraph binnen["Binnenlus — één rondgang per wijziging (minuten)"]
    direction LR
    wijzig["wijzig één ding<br/>(regel, interface,<br/>importfunctie)"] --> commit["commit"]
    commit --> meet["meet metriek<br/>+ draai guard"]
    meet -->|"metriek hoger,<br/>guard groen"| houd["houd"]
    meet -->|"anders"| verwerp["verwerp<br/>(git revert)"]
    houd --> wijzig
    verwerp --> wijzig
  end
  classDef b fill:#eef4ff,stroke:#3b6bd6
  classDef i fill:#eefaf0,stroke:#3a9a55
  class issue,branch,gate,merge b
  class wijzig,commit,meet,houd,verwerp i
```

De buitenlus is de denklijn uit §7 van het globale CLAUDE.md, met het work-item als begin en de merge met wachters als eind. Elke denklijn is een GitHub-issue op `AmpersandTarski/RAP`; een onderzoeksvraag krijgt het stramien van vijf comments (probleem, analyse, oplossingen met matrix, plan, beantwoording). De eerste commit van de branch draagt het `Merge-gate:`-blok.

De binnenlus draait binnen een denklijn zodra die een metriek heeft (denklijnen 1 en 4; deels 2). Discipline: één wijziging per iteratie, commit vóór verify zodat git het herstelpunt is, de metriek en de guard in één runner (`Testing/run-all.sh --metric roundtrip` of `--metric shouldfail`), en elke iteratie één regel in `docs/metingen.yml`. Een plateau van tien iteraties zonder stijging stopt de lus en levert een analyse in het issue op. De plugin `/autoresearch` doet dit met `Metric:`, `Verify:` en `Guard:`; wie vanuit de VSCode-extensie werkt, draait dezelfde discipline met de hand (V3).

De lus heeft drie verboden. Nooit pushen of uitrollen; nooit een corpus of een verwachting aanpassen om de metriek te laten stijgen (de corpora zijn gepind, de Correctheidswachter toetst dat ze niet verschoven); nooit een guard uitzetten. Een lus die een guard rood ziet, verwerpt de wijziging, ook als de metriek stijgt.

## 8. Wat we automatiseren

Scripts die vóór of in denklijn 0 ontstaan, in `Testing/` tenzij anders vermeld:

| Script                                  | Doet                                                                                                                                                       | Vervangt handwerk van                                |
| --------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------- |
| `run-all.sh [--tot T4] [--metric …]`    | T1–T5 in volgorde, stopt bij de eerste rode trap, schrijft `metingen.yml`-regel; grendel op de compose-stack                                               | de losse commando's uit `commit-plan.md`             |
| `meet-roundtrip.sh <corpus>`            | metriek 1: compile → export → daemon `/import` → compile → vergelijk FSpec-JSON per element; rapporteert per script het eerste verschil                    | een mens die twee `.adl`-bestanden naast elkaar legt |
| `meet-shouldfail.sh`                    | metriek 2: laadt elk shouldFail-script in een verse RAP, leest de schendingen via de API, vergelijkt met de compilerfout; toetst precisie op shouldSucceed | idem                                                 |
| `wachters.sh <scope>`                   | start de vier wachters met rolbrief, scope en bekende bevindingen; wacht; voegt de wachterlog-regel toe                                                    | de coördinator die vier prompts typt                 |
| `pre-commit` (git-hook in `.githooks/`) | T0 bij een wijziging onder `deployment/`, T1 bij `.adl`/`.ifc`; weigert een commit met `:local`-image op een branch die niet `spike/*` heet                | de Deploywachter achteraf                            |
| `.github/workflows/journeys.yml`        | start de compose-stack en draait de Puppeteer-journeys op push naar `main`, vóór de uitroltaak; de uitrol wacht daarop                                     | de belofte dat `main` blijft werken                  |
| `docs/ontwerp/genereer.sh`              | leest `schemaDoc.xlsx` → `Ontwerpkeuzes.md`, en controleert de terugleesroute                                                                              | dubbele boekhouding                                  |

Wat we niet automatiseren: het besluit een denklijn te mergen, de keuze van de volgende denklijn, en het antwoord op een blokkerende vraag. Dat blijft bij Stef en de hoofdsessie.

## 9. Ontwerpkeuzes die dit plan neemt

Deze keuzes gaan in denklijn 0 het register in, in de vijfdelige mal. Hier staan ze kaal, met de kern van de overweging.

### OK-26 · Één FSpec-twin per script; de RAP-context ís de compilercontext

FormalAmpersand staat meerdere contexten per populatie toe; de compiler compileert er één. Zolang dat zo is, bewerkt een architect in de Atlas één context, die van het geopende script, en houdt de daemon daar één twin voor bij (D11). Alternatief was contexten in RAP vrij te laten en de compiler per fragment aan te roepen; dat vraagt compilerwerk dat nu geen doel dient. Zodra Ampersand modulair compileert (losse patterns), vervalt deze beperking en gaat zij via een nieuwe OK.

### OK-27 · Autoriteit ligt bij de populatie zodra een Atlas-edit is opgeslagen; de tekst is dan een gegenereerde view

D24 zegt dat de autoriteit "op den duur kantelt". Dit plan maakt dat concreet per bewerkingsmoment: wie in de editor typt, maakt de tekst gezaghebbend tot de volgende compile; wie in de Atlas opslaat, maakt de populatie gezaghebbend en laat de daemon de tekst herschrijven. Beide schrijven naar hetzelfde `Script`, en elke wijziging komt als gebeurtenis in de log van §12, zodat de terugweg nooit overschrijft wat een gebruiker typte. Deze keuze zegt wie er wint, niet hoe de herschreven tekst eruitziet. Dat tweede staat open als het opmaakvraagstuk van §12, en de uitkomst daarvan kan OK-27 vervangen.

*Aangevuld door OK-35 (6 december 2026).* Een opgeslagen Atlas-bewerking mag een fout bevatten. Elke fout die de compiler signaleert en die in relatiealgebra over FormalAmpersand uit te drukken is, staat in RAP als procesregel; haar schending verschijnt bij het element, en de architect lost haar op wanneer hij wil.

### OK-28 · Compilerfouten komen als populatie de Atlas binnen, niet als tekst in een logvenster

De daemon geeft diagnostics als gestructureerde `Load`-berichten (bestand, regel, kolom, ernst, tekst). RAP slaat ze op als atomen van een concept `Diagnostic`, gekoppeld aan het `Script` en waar mogelijk aan het FormalAmpersand-element waar de fout over gaat. Zo verschijnt een typefout náást de relatie waar hij bij hoort, precies zoals een invariant-schending dat doet. Dit maakt denklijn 4 (checks als invarianten) een geleidelijke vervanging: elke check die een invariant wordt, verdwijnt uit het `Diagnostic`-pad zonder dat de gebruiker het ziet.

### OK-29 · Metriek 1 vergelijkt FSpecs, geen tekst

Twee `.adl`-bestanden kunnen verschillen in witruimte, volgorde en commentaar en toch dezelfde specificatie zijn. De round-trip-maat vergelijkt daarom de gecompileerde FSpec (via `ampersand export`-JSON of de daemon `/fspec`) op de bewerkbare elementen, met genormaliseerde termen. Opmaakbehoud is een aparte eis (V4, L1), geen deel van deze maat.

### OK-30 · De vertaling tussen tekst en populatie ligt bij de diensten; de RAP-image draagt geen compiler

RAP biedt zijn script aan en krijgt de populatie terug, die het in zijn eigen database laadt. Het bakken van een prototype loopt langs dezelfde weg: RAP stuurt de getypeerde populatie en de voortbrengingsdienst levert het image en de overige artefacten. Alternatief was de compiler als programma in de RAP-image houden, zoals vandaag via `COPY --from=compiler` in `Dockerfile.v2`; dan staan er twee compilerversies naast elkaar en ligt de vertaling op een plek waar zij niet thuishoort. Met deze keuze is er nog één pin voor de compiler.

### OK-31 · De compiler staat als twee diensten naast RAP

De taaldienst parseert, typecheckt en hertaalt, en houdt de twin per script in geheugen. De voortbrengingsdienst bakt het image en genereert de overige artefacten, en houdt niets vast. De scheiding volgt uit wat de twee van hun omgeving vragen: alleen de tweede heeft toegang tot Docker of Kubernetes nodig, en de eerste is de dienst waar de editor op staat te wachten. Alternatief was één dienst met beide taken; dan draagt de dienst in de interactieve weg bevoegdheden die zij nooit gebruikt, en houdt een trage bouw de terugkoppeling op. De volgorde is de taaldienst eerst, want denklijn 1 en 2 hebben alleen die nodig; de tweede dienst komt met de knop in denklijn 3. Omdat de A-structuur tussen beide over de lijn gaat, draagt elke boodschap de compilerversie en weigert een dienst bij een verschil.

### OK-32 · Beide diensten zijn in Haskell geschreven, en daar liggen de verschillen tussen FormalAmpersand en de A-structuur glad

Wat over de lijn gaat is altijd de A-structuur. FormalAmpersand weerspiegelt die, met kleine verschillen: het model kent bijvoorbeeld nog een concept `Epsilon` dat de compiler sinds januari 2026 niet meer heeft. Die verschillen worden aan de kant van de diensten opgelost, zodat de PHP-laag van RAP een lader blijft en niets van de A-structuur hoeft te weten. Alternatief was het gladstrijken aan de RAP-kant; dan verhuist kennis van de compilerstructuur naar PHP en loopt zij bij elke compilerwijziging achter.

### OK-33 · De tekst wordt bijgewerkt met een driewegsamenvoeging, met de vorige generatie als grondslag

Bij elk script bewaart RAP naast de tekst van de gebruiker ook de tekst zoals de taaldienst haar de vorige keer voortbracht. Wijzigt de populatie, dan brengt de taaldienst een nieuwe tekst voort en voegt RAP drie versies samen: de bewaarde generatie als grondslag, de nieuwe generatie als de ene tak, en de tekst van de gebruiker als de andere. Wat in beide takken gelijk bleef, houdt de vorm die de gebruiker eraan gaf, met zijn witruimte en zijn commentaar. Alleen de elementen die in de Atlas wijzigden, komen uit de nieuwe generatie. Botsen beide takken op hetzelfde element, dan blijft de tekst van de gebruiker staan en verschijnt de botsing als melding.

Deze keuze haalt de round-trip-maat van §12 binnen zonder een regel compilercode: wijzigt er niets aan de populatie, dan is de nieuwe generatie gelijk aan de grondslag, en levert de samenvoeging de tekst van de gebruiker teken voor teken onveranderd terug.

Afgewogen tegen de vijf richtingen die §12 opsomt. De hele tekst opnieuw voortbrengen laat het vraagstuk staan. Opmaak in de populatie opnemen maakt haar deel van de specificatie, waarmee twee scripts met dezelfde betekenis gaan verschillen. Voorstellen in plaats van terugschrijven breekt de belofte dat de tekst meewijzigt. Bereiken per element bijhouden vraagt begin- en eindposities en dus parserwerk, terwijl de compiler vandaag alleen een punt per element kent. Bidirectioneel hertalen is het antwoord van de literatuur en blijft de opvolger; deze keuze bereikt de zichtbare eigenschap ervan met een samenvoeging die elk besturingssysteem al kan. Blijkt uit de gebruikersproef dat de botsingen hinderen, dan is *reflective printing* (Zhu 2016, L1) de volgende stap, en de bewaarde generatie is dan al het complement dat een symmetrische lens vraagt.

*Gevolg voor de specificatie:* het script draagt naast zijn inhoud een tweede tekst, de laatst voortgebrachte. *Gevolg in productie:* de samenvoeging draait in RAP en niet in de compiler, en een botsing levert een melding op in plaats van verlies.

### OK-34 · De wijzigingen worden als gebeurtenissen in RAP's eigen database bewaard

Elke opgeslagen bewerking laat een gebeurtenis achter in de populatie van RAP: welke paren erbij kwamen, welke verdwenen, in welk script, door wie en wanneer. De tekst zelf staat niet in de log; wie een oudere toestand wil zien, speelt de gebeurtenissen terug. Ongedaan maken is daarmee het omkeren van de laatste gebeurtenis.

De log leeft in RAP's eigen database en niet in een aparte voorziening. Daardoor komt er geen onderdeel bij dat gestart, bewaakt en geveiligd moet worden, en kunnen de invarianten van RAP over de log spreken, wat bij een broker of bij git niet kan. De korrel is de bewerking op de populatie en niet het bestand, omdat een gebruiker in bewerkingen denkt en niet in versies, en omdat dezelfde delta al gebruikt wordt door het onderzoek naar incrementeel evalueren. Eén mechanisme dient zo twee doelen.

Afgewogen tegen de alternatieven. Een lichtgewicht broker lost bewaren en opschonen op, maar zet de log buiten het model. Git levert ordening en terugdraaien gratis, maar maakt de tekst weer leidend en haalt daarmee het opmaakvraagstuk binnen. Momentopnamen met verschillen ertussen zijn wat we juist achter ons laten. Blijkt de database te klein te schieten, dan verhuist de opslag zonder dat de vorm van een gebeurtenis verandert.

*Gevolg voor de specificatie:* een concept voor de gebeurtenis met relaties naar het script, de gebruiker en het tijdstip, plus de toegevoegde en verwijderde paren. *Gevolg in productie:* de opslag groeit met het aantal bewerkingen en niet met de omvang van het model, en het opschonen is een eigen besluit zodra de eerste metingen er zijn.

## 10. De denklijnen, in volgorde

Elke denklijn is dun en verticaal: zij levert iets dat een gebruiker kan zien, met metriek, guard en klaar-criterium. De volgorde is gekozen zodat elke denklijn de vorige gebruikt en het doel uit §1 na denklijn 3 al zichtbaar is.

### Denklijn 0 — Nulmeting en werkplaats

*Doel:* een werkplaats waarin elke volgende denklijn zonder handwerk kan starten, en een gemeten uitgangspunt.

1. V1 afhandelen: de bestanden van 22 juni staan onder de tag `archief/rest-22-juni-2026`.
2. Pins op prototype-framework v3.0.1, dat compiler v6.1.1 meebrengt, in `Dockerfile.v2`, compose en het harnas. T3 en T4 groen op de gepubliceerde images.
3. De branch met de taaldienst rebasen op de gepinde compilerversie, en de compiler splitsen in de twee diensten van OK-31. Dit is een verbouwing zonder nieuw gedrag, dus de guardrail is gelijkheid: dezelfde scripts uit het corpus leveren vóór en na de splitsing hetzelfde resultaat op. Daarbovenop draaien de eigen testsuite van de compiler en de journeys van RAP, en gaat het resultaat één keer door de uitrol heen. Loopt de rebase vast, dan is dat het eerste work-item met een eigen issue.
4. Daemon in de lokale compose-stack; grendel in `run-all.sh`.
5. De registers uit §5 aanmaken; D1–D25 als OK-1–OK-25; OK-26–OK-29 erbij.
6. `run-all.sh` T1–T4; `meet-roundtrip.sh` en `meet-shouldfail.sh` met hun eerste meting op het huidige systeem. De verwachting is dat metriek 1 laag is (de export-interface bestaat nog niet op deze branch) en metriek 2 nul; dat is het ijkpunt.
7. Vier wachters draaien als nulmeting van de nieuwe context; hun bevindingen worden issues.

*Klaar als:* T1–T4 groen op de gepubliceerde images, beide metrieken hebben een regel in `metingen.yml`, de registers bestaan, en `docs/README.md` wijst ernaar.

*Stand op 12 december:* stap 1 tot en met 5 en stap 7 zijn gehaald; het harnas is groen van T0 tot en met T4 (2 december, commit `9a44a1b`). Wat nog open staat, is de heenweg in RAP zelf laten lopen via de dienst, en de metingen voor beide metrieken.

### Denklijn 1 — De terugweg: Atlas-populatie → `.adl`

*Doel:* de tekst wijzigt mee met de populatie. RAP exporteert de populatie van FormalAmpersand van één script in de platte vorm die `POST /population` van `ampersand serve` geeft: per relatie haar paren (RAP#392). De ExecEngine-functie `DaemonAtlasImport` biedt die export aan `POST /import` aan, schrijft het antwoord als nieuwe scriptinhoud en legt de wijziging als gebeurtenis vast. De compiler levert die weg terug sinds v6.2.0, met een toets van de rondgang in zijn eigen testsuite.

*Metriek:* metriek 1 over het corpus. *Guard:* T4. *Binnenlus:* ja — het bewerkbare oppervlak is de export uit RAP, de lezer in de taaldienst die van populatie naar A-structuur gaat, en de hertaler terug naar tekst. De 16 TODO's in `AtlasImport.hs` blijven de lijst van wat de afbeelding nog niet dekt (ENFORCE, interfaces, taal en opmaak van MEANING en PURPOSE).

*Snellere binnenlus:* met één formaat ligt de kern van metriek 1 binnen de taaldienst, als eigenschap: van populatie naar A-structuur en terug levert dezelfde populatie. Die toets draait in Haskell in seconden, en de keten door de containers blijft de guard.

*Klaar als:* metriek 1 ≥ 95 % op het corpus zonder dat de gebruiker iets hoeft te doen behalve op "Herschrijf script" te drukken, en de resterende gevallen elk een issue hebben met het eerste verschil.

*Te beslissen in deze denklijn:* het opmaakvraagstuk van §12, want hier wordt de tekst herschreven. De onveranderde rondgang hoort dan bij de klaar-voorwaarde.

### Denklijn 2 — Directe uitslag: Atlas-edit → compiler → terugkoppeling

*Doel:* wie in de Atlas bewerkt, slaat elke bewerking op, ook een die een fout bevat, en ziet de fout als rode melding bij het element (OK-35, RAP#393). De melding is de schending van een procesregel in RAP's eigen model, of, voor een fout die FormalAmpersand niet kan signaleren, een melding van de digital twin in de taaldienst (Ampersand#1781, OK-28). Geen van beide houdt een bewerking tegen; de architect bewerkt door en lost de fout op wanneer hij wil. Zoveel mogelijk fouten komen uit procesregels, om de twin te ontlasten. Het eerste scherm is de relatiedeclaratie van RAP#393; de procesregels die het nodig heeft, komen uit denklijn 4.

*Metriek:* aantal shouldFail-scripts waarvan de fout als schending bij het juiste element verschijnt, na het inladen in de Atlas. *Guard:* T4 en metriek 1 niet lager. *Binnenlus:* deels — de koppeling fout → element is meetbaar; de UI-vorm niet.

*Klaar als:* de journey van RAP#393 groen is: een relatie toevoegen, haar hernoemen en de regels zien die meeveranderen, een signatuur kiezen die een regel breekt, de rode melding bij het element zien, een ander element bewerken terwijl de melding blijft staan, en de melding zien verdwijnen zodra de signatuur weer klopt.

### Denklijn 3 — Eén knop: Atlas → prototype live

*Doel:* het doel uit §1 zichtbaar. De bestaande `CompileToNewVersion` en de prototype-uitrol (docker.sock lokaal, k8s op de server) hangen aan een knop in de Atlas; de knop is pas actief als er geen `Diagnostic` met ernst *Error* is.

*Metriek:* geen lus; de acceptatie-journey is het criterium. *Guard:* T4.

*Klaar als:* `atlas-edit-to-prototype.test.js` groen op een verse installatie, lokaal én op staging. Dit is het eerste moment voor een gebruikersproef met een architect die geen ADL kent (Simons fase 3).

### Denklijn 4 — Compilerchecks als procesregels

*Doel:* real-time terugkoppeling zonder daemon-rondgang, voor alles wat relatiealgebra over FormalAmpersand kan zeggen. Elke check wordt een procesregel en geen invariant, zodat een architect een fout kan laten staan terwijl hij verder bewerkt (OK-35). Elke shouldFail-fout krijgt een analyse: uitdrukbaar als RULE op de FA-populatie (bijvoorbeeld "elke relatie in een term is gedeclareerd", "elk concept heeft een REPRESENT of is object", "geen dubbele relatiedeclaratie met dezelfde signatuur") of niet (unificatie van typen in samengestelde termen, ambiguïteit die de disambiguator van #1417 oplost).

*Metriek:* metriek 2, met 82 van de 136 als bereikbaar maximum volgens de stand hieronder. *Guard:* precisie 100 % op shouldSucceed, en T4. *Binnenlus:* ja — het bewerkbare oppervlak zijn de regels in `RAP4.adl` (en zo nodig relaties uit FormalAmpersand die RAP nog niet meeneemt).

*Stand (6 december 2026):* van de 136 scripts die bij `check` falen, gaat de eerste fout bij 82 over iets wat als procesregel over FormalAmpersand uit te drukken is; 14 zijn parseerfouten, die een invariant van de parser worden (een term als tekst parseert in de transactie, OK-35); 37 horen bij de twin en 3 zijn open. Eén proefregel voor de compositie is van begin tot eind getoetst. Het verslag en de tabel per script staan in `docs/onderzoek/Typefouten-en-FormalAmpersand.md`, de meetscripts in `Testing/fa-dekking/`.

*Randvoorwaarde:* elke procesregel geldt binnen één context. De Atlas houdt de scripts van alle gebruikers in dezelfde database, en de scheiding die de interfaces aanbrengen loopt via de navigatie vanaf de sessie. Een regel navigeert niet: zij spreekt over de hele database. Zonder relativering meldt de halve specificatie van de een een schending in de Atlas van de ander. RAP kent het idioom al, in regels als "link cd of concept", die elementen via hun gedeelde context aan elkaar binden.

*Klaar als:* de lus een plateau bereikt en het issue per shouldFail-script zegt: *procesregel* (met OK-nummer), *daemon* (met reden), of *open*. Dat antwoord is óók het antwoord op Stefs vraag hoe ver "alles vanuit Ampersand" reikt — gemeten, niet vermoed.

### Denklijn 5 — De Atlas als editor voor architecten

*Doel:* de Context-interfaces bewerkbaar (V4), zodat een architect elke wijziging opslaat, ook een die een fout bevat, en de schendingen van de procesregels uit denklijn 4 bij het element ziet tot hij ze oplost (OK-35). Simons validatie- en aanvulregels uit `Atlas.adl` opnieuw beoordeeld en waar nodig overgenomen.

#### Waarom niet één increment per element, en ook niet alles ineens

De voor de hand liggende indeling is: maak de elementen van FormalAmpersand één voor één bewerkbaar, eerst het begrip, dan de relatie, dan de regel. Die indeling gaat uit van een aanname die niet klopt, namelijk dat die elementen ongeveer even zwaar zijn. Ze vallen in drie klassen die een orde van grootte schelen.

De eerste klasse is proza. Een definitie, een MEANING, een purpose: de architect typt tekst in een veld, en er verandert niets aan de typering van iets anders. Zodra er één werkt, werken ze allemaal, want het is hetzelfde interfacepatroon en dezelfde weg terug naar de tekst.

De tweede klasse zijn de declaraties met een signatuur. Een begrip met zijn representatie, een relatie met haar bron, doel en eigenschappen. Wie hier iets wijzigt, verandert waar andere elementen naar mogen verwijzen. Verzet het doel van een relatie, en elke term die haar bindt heeft een nieuwe signatuur nodig. Deze klasse vraagt de taaldienst in de lus, want RAP kan die afleiding niet zelf maken.

De derde klasse zijn de termen, en daarmee de regels die ze dragen. Een term is een getypeerde boom, en die structureel bewerken is een ander probleem dan een veld invullen. Hier wordt het idee achter dit plan bewezen of onderuitgehaald, want een architect die geen regel kan uitdrukken, maakt geen specificatie.

Daaruit volgt de maat voor de omvang van een increment. **Een increment is proportioneel zolang het werk erin groter is dan de ceremonie eromheen.** Die ceremonie is een branch, een worktree, een merge-gate met de wachters, een changelog-regel en de registers bijwerken. Kost een prozaveld bewerkbaar maken een uur, dan kosten tien van die increments meer aan omhaal dan aan werk.

Alles ineens doen kost geen omhaal maar diagnose. Gaat een journey rood na een grote sprong, dan weet je niet welk deel het deed, terwijl aanwijzen waar het misging nu juist is wat een guardrail hoort te leveren.

De uitweg is de meting los te knippen van de bouw. **Meet per element, bouw per klasse.** De round-trip-maat van denklijn 1 werkt al per elementsoort, dus je ziet per element wat sluit, ook als het werk per klasse is ingedeeld.

#### De volgorde, en wat elk increment bewaakt

De eerste stap is niet het makkelijkste element maar het element dat het meeste bewijst. Een relatie raakt in één keer alles: schrijfrechten op een boxitem, een wijziging met gevolgen voor de signatuur, en tekst die meeverandert. Een begrip met zijn definitie is eenvoudiger, maar het verlaat de prozaklasse nooit en bewijst dus minder.

| # | Increment | Wat het bewijst | Guardrail |
| --- | --- | --- | --- |
| 5a | Eén relatie bewerkbaar, van begin tot eind | De hele keten sluit onder een bewerking: rechten, signatuur, tekst | Nieuwe journey die een relatie toevoegt, opslaat en teruglezen in de tekst; metriek 1 niet lager; geen schending op het geaccepteerde corpus |
| 5b | De prozaklasse in één keer, op elk element dat haar draagt | Bewerken zonder gevolgen voor de typering werkt overal gelijk | Round-trip per elementsoort, inclusief taal en opmaak van MEANING en PURPOSE; de ratel op het aantal scripts dat sluit |
| 5c | De declaratieklasse afmaken: representatie, eigenschappen, generalisaties | De taaldienst leidt na elke opgeslagen wijziging opnieuw af wat eruit volgt | Na elke opslag levert de taaldienst een geldige A-structuur, met een verse signatuur voor elke geraakte term |
| 5d | Termen, en daarmee de regels | Een architect kan een regel uitdrukken zonder ADL te typen | Elke opgeslagen tussenstand is een geldige populatie met benoemde gaten; de term komt genormaliseerd gelijk terug |
| 5e | Wat overblijft: interfaces, ENFORCE, idents | Het bewerkbare oppervlak dekt de taal | Pas nadat de import deze elementen kent; daarna dezelfde maten als hierboven |

Vier increments dus voor het bewerkbare oppervlak, plus een vijfde die wacht op de import. Niet tien, en niet één.

*Schrijfrechten:* de standaard staat al goed, want RAP bouwt met `--crud-defaults cRud`. Wie iets openstelt, doet dat dus met een annotatie en niet per ongeluk. Houd die vlag in het bouwcommando, want zonder haar geeft de compiler elk niet-geannoteerd item alle rechten. De compiler noemt de schakelaar zelf tijdelijk, dus wanneer zij verdwijnt moet elk item dat dicht hoort te blijven zijn eigen annotatie dragen.

*De onvoltooide toestand:* RAP's kopie van FormalAmpersand laat multipliciteiten los die het origineel wel stelt, `[UNI]` waar FormalAmpersand `[UNI,TOT]` heeft (D23), omdat de echte invarianten op gegronde data afvuren. Wie ze aanzet om terugkoppeling te krijgen, laat een architect die halverwege een relatie is struikelen over totaliteit. De literatuur wijst de uitweg: bij Hazelnut (Omar 2017, L2) is elke tussenstand een geldige populatie en zijn ontbrekende delen benoemde gaten. De vraag voor deze denklijn is dus hoe de onvoltooide specificatie in het model staat, niet of de invarianten aangaan. Increment 5d loopt daar als eerste tegenaan.

*Metriek:* geen lus; gebruikersproef met twee architecten zonder ADL-kennis, testmal per taak (A-22). *Guard:* T4, metriek 1 en 2 niet lager.

*Klaar als:* een architect zonder ADL-kennis in de proef een specificatie met vijf begrippen, vier relaties en twee regels maakt en het prototype opent, en zijn opmerkingen als issues staan.

### Denklijn 6 — Fragmenten vertalen en uitrollen

*Doel:* losse patterns, regels en interfaces vertalen en uitrollen zonder het hele script te compileren. Dit vraagt de compiler modulair te ontsluiten (per pattern een FSpec-fragment) en raakt OK-26. Deze denklijn begint pas na een gebruikersproef die laat zien dat de volledige compile in denklijn 3 te traag of te grof is; tot dan is zij een onderzoeksvraag-issue met de vijf comments.

## 11. Literatuuronderzoek

Stef vraagt literatuuronderzoek alleen waar wetenschappers de keuze aantoonbaar al hebben doordacht. Vier keuzes in dit plan voldoen daaraan. Het onderzoek loopt via de skill `literature-search` in `RAP/literature_search/`; de bevindingen komen als *Investigative Report* naast dit plan en als OK-overweging in het register.

| #   | Keuze in dit plan                                                   | Vraag aan de literatuur                                                                                                                                                                                                           | Wat het beslist                                                        |
| --- | ------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------- |
| L1  | OK-27: autoriteit per bewerkingsmoment, tekst als gegenereerde view | Hoe houden bidirectionele transformaties (lenzen, triple graph grammars, modelsynchronisatie in MDE) een tekstvorm en een gestructureerde vorm consistent, en welke eigenschappen (well-behavedness, opmaakbehoud) zijn haalbaar? | of OK-27 volstaat, of dat opmaakbehoud vanaf het begin een lens vraagt |
| L2  | Denklijn 5: de Atlas als structurele editor                         | Wat is empirisch bekend over projectionele/structurele editors tegenover teksteditors (MPS-studies, hybride ontwerpen), en welke drempels ervaren gebruikers?                                                                     | de eerste editor-vorm en de testmal van de gebruikersproef             |
| L3  | Denklijn 2 en 6: typecheck per fragment als service                 | Hoe doen incrementele en co-contextuele typecheckers en language servers fragmentcontrole met een bewaarde context?                                                                                                               | de vorm van de daemon-twin (D5/D9) en de haalbaarheid van denklijn 6   |
| L4  | Denklijn 4: compilerchecks als invarianten op het metamodel         | Welke welgevormdheidseisen zijn als metamodelconstraint (OCL op metamodellen, graafconstraints) uitdrukbaar, en waar houdt dat op ten opzichte van een typesysteem?                                                               | de verwachte bovengrens van metriek 2 vóór de lus draait               |

Agent-gestuurde iteratielussen zijn jonger; die vraag (L5) is meegenomen omdat de zoektocht peer-reviewed empirisch werk opleverde.

### Uitkomst

Het onderzoek is gedaan op 7 september 2026: 54 publicaties met betrouwbaarheid boven 5, in `literature_search/literature_search.csv`, met het rapport `literature_search/Investigative Report: Atlas als editor.md`. Van 17 staat een open-access-kopie lokaal; 37 wachten op de OU-bibliotheek (`worklist.md`). Wat het voor het plan verandert:

- **L1 bevestigt OK-27 als eerste stap en benoemt de prijs.** De round-trip-maat is de *PutGet*-wet van lenzen (Foster 2007). De gekozen vorm is een toestand-benadering: zij verliest commentaar en opmaak in de tekst en kan hernoemen niet van verwijderen-en-aanmaken onderscheiden (Diskin 2011, Hofmann 2011). Als de gebruikersproef dat als hinder meldt, is *reflective printing* (Zhu 2016, De Jonge 2012) de kleinste ingreep, omdat de vorige tekst het complement is dat een symmetrische lens vraagt, en waar die vandaan komt beslist het vraagstuk over de wijzigingslog. OK-27 krijgt deze overweging en opvolger in het register.
- **L2 stelt de verwachting van de gebruikersproef bij.** Berger e.a. (2016) maten dat projectioneel bewerken na korte training langzamer is dan tekst en dat het verschil met ervaring krimpt. Een architect die langzamer is dan een ADL-schrijver maar de taak afkrijgt, bevestigt de hypothese. De proef krijgt de zes leerdrempels van Ko (2004) als codeerschema en de workbench-benchmarks van Erdweg (2015) als taakbron. De Atlas-interfaces volgen het Hazelnut-principe (Omar 2017): elke opgeslagen tussenstand is een geldige populatie, ontbrekende delen zijn expliciete gaten.
- **L3 beantwoordt de open verversvraag (architectuurdocument §7, punt 2).** De twin is een *verifying trace* in de zin van Mokhov (2018): ververs op inhoudshash van het script, niet op een versienummer; dat antwoord heeft geen versiebegrip nodig. Voor denklijn 6 is co-contextueel typechecken (Erdweg 2015) de aangewezen richting; de Datalog-route (Pacak 2020) is het alternatief dat een tweede formulering van het typesysteem vraagt.
- **L4 geeft denklijn 4 zijn plafond vooraf.** Bestaan, uniciteit, sluiting en scope zijn als invariant uitdrukbaar (Paige 2007, Gogolla 2007); relatiealgebra heeft daarbij de transitieve sluiting die OCL mist (Mandel 1999). Het type van een samengestelde term en de vervulbaarheid van een regelset zijn dat niet (Cabot 2008). Het issue van denklijn 4 codeert elk shouldFail-script vooraf in deze klassen. Egyed (2006, 2011) laat zien dat live-controle per geraakte regel schaalt, onafhankelijk van modelgrootte.
- **L5 ondersteunt §7 en scherpt haar aan.** Zonder extern signaal levert zelfcorrectie geen winst (Huang 2024, Olausson 2024); met testfeedback wel (Reflexion, Self-Debug). SWE-bench (2024) is het referentieontwerp: de *fail-to-pass*-tests zijn de metriek, de tests die al slaagden en groen moeten blijven zijn de guard. De lus is dichter bij een vaste pijplijn met validatiestap (Agentless 2024) dan bij een open agent, en de scripts van §8 zijn de begrensde interface die SWE-agent belangrijker vond dan de prompt.

## 12. Kwetsbaarheden en open vraagstukken

- **De uitrol naar productie heeft geen back-up en geen migratie.** Zonder `ScriptVersion` verandert het databaseschema, en productie mag de database bij de start opnieuw installeren (`DISABLE_DB_INSTALL: "false"`, rapport van de deploywachter van 9 september). De accounts en scripts van gebruikers gaan dan verloren. §13 zet de stap die dat voorkomt vóór de merge.
- **Vier groepen ExecEngine-regels kunnen elkaars reparaties ongedaan maken**, zegt de compiler sinds v6.1 (oscillatie, vooral in SIAM), en drie regels berekenen hun schendingen met een cartesisch product. Op een grote populatie kan de ExecEngine dan afbreken met "Maximum reruns exceeded" of traag worden.
- **Simons formaat en het huidige RAP-metamodel lopen uiteen** (relatienamen sinds 2024 hernoemd). Metriek 1 maakt dat per element zichtbaar; de lus repareert het per element.
- **De Atlas evalueert per opgeslagen wijziging alle procesregels**, en RAP's metamodel-populatie is groot. Het incremental-evaluation-onderzoek geeft de interventieladder; de metingen in `metingen.yml` laten zien wanneer die nodig is, met `transactions.editScopedDryRun` van prototype#445 als eerste trede.
- **Van 22 juni bleef werk liggen dat een eigen besluit vraagt.** De omgevingsvariabelen `RAP_STUDENT_PROTO_IMAGE` en `RAP_STUDENT_PROTO_LOG_CONFIG` dragen de oude naam nog, samen met de PHP die ze leest, de placeholders in het manifest-sjabloon en de interface `StudentScripts`. Hernoemen raakt die plekken in één keer, dus het is een eigen klus. Verder horen er een verwijderde SIAM-regel, een ingekorte README van RAP4USER en een verwijderd analysedocument bij; dat werk staat onder de tag `archief/rest-22-juni-2026`.
- **De lus optimaliseert de metriek, niet het doel.** Daarom staat de gebruikersproef in denklijn 3 en 5 en toetst §1 elk increment aan de leerdrempel-hypothese.

### Open vraagstuk: twee schrijvers op één tekst, en de opmaak zit niet in de populatie

Aan het Ampersand-script werken straks twee partijen tegelijk. De gebruiker typt in de editor, met muis en toetsenbord. De taaldienst herschrijft datzelfde script zodra er in de Atlas iets wordt opgeslagen. Dat zou geen bezwaar zijn als de herschreven tekst eruitzag zoals de gebruiker haar had achtergelaten. Dat kan zij niet: spaties, regelovergangen, de volgorde van de onderdelen en het commentaar zitten niet in de populatie. Wie in de Atlas één relatie toevoegt, krijgt een script terug waarin de opmaak overal verschoven is en het commentaar weg.

Dit raakt meer gebruikers dan de samenloop van twee schrijvers. Twee mensen hinderen elkaar alleen wanneer zij werkelijk op hetzelfde moment schrijven. Verspringende opmaak treft iedereen, elke keer, ook wie de tekst alleen leest. De taaldienst hoort de opmaak van de gebruiker dus te respecteren.

De oorzaak is aan te wijzen. De populatie draagt de betekenis van de specificatie en niets daarbuiten. Het parseren laat opmaak en commentaar vallen, en het hertalen verzint ze opnieuw. Positie-informatie bestaat voor een deel wel: de compiler houdt per element een `Origin` bij, en FormalAmpersand kent een relatie `origin` voor regels, purposes, interfaces en boxitems. Dat is een punt in een bestand en geen bereik, en voor concepten en relaties ontbreekt het.

**De metrieken van §4 zien dit vraagstuk niet.** OK-29 vergelijkt gecompileerde specificaties en geen tekst, omdat witruimte en volgorde de betekenis niet raken. Een lus die op metriek 1 stuurt, kan de tekst dus onleesbaar maken zonder dat de meting daalt. Een maat die het wel ziet, is de onveranderde rondgang: een script dat de Atlas in en uit gaat zonder dat iemand iets wijzigt, komt er teken voor teken identiek uit. Die maat is mechanisch, en zij hoort bij dit vraagstuk te worden vastgesteld.

Zes richtingen, met hun prijs:

| #   | Richting                                                                                                     | Prijs                                                                                               |
| --- | ------------------------------------------------------------------------------------------------------------ | --------------------------------------------------------------------------------------------------- |
| 1   | De hele tekst opnieuw genereren, zoals OK-27 nu zegt                                                         | Geen werk, en het vraagstuk in volle omvang                                                         |
| 2   | Bidirectioneel hertalen: de vorige tekst gaat mee als complement, alleen het gewijzigde wordt opnieuw gezet  | Werk aan de hertaler in de compiler; de literatuur noemt dit reflective printing (L1)               |
| 3   | Per element een bereik in de bron bijhouden en de tekst plaatselijk vervangen                                | Begin- en eindpositie per element, dus parserwerk, en een tabel naast elke opgeslagen scriptinhoud  |
| 4   | De opmaak in de populatie opnemen                                                                            | Opmaak wordt deel van de specificatie, waarmee twee scripts met dezelfde betekenis gaan verschillen |
| 5   | Niet terugschrijven maar voorstellen: de Atlas toont de nieuwe tekst naast de oude en de gebruiker aanvaardt | Geen compilerwerk, maar het breekt de belofte dat de tekst meewijzigt                               |
| 6   | Eén schrijver tegelijk: zolang de Atlas onopgeslagen wijzigingen heeft, is de editor alleen-lezen            | Neemt de samenloop weg en de verspringende opmaak niet                                              |

**Beslist op 8 september 2026, zie OK-33.** Geen van deze zes is het geworden. De gekozen weg bereikt de zichtbare eigenschap van richting 2 met een driewegsamenvoeging: de vorige generatie dient als grondslag, zodat onaangeroerde tekst haar vorm houdt zonder dat de compiler bidirectioneel hoeft te hertalen. Richting 2 blijft de opvolger als de gebruikersproef laat zien dat de botsingen hinderen.

### Open vraagstuk: waarin bewaren we de stroom van wijzigingen?

RAP verwerkt een stroom van wijzigingen op alle scripts die het opslaat, gevoed door twee bewerkroutes: wie tekst typt en wie in de Atlas opslaat. Op termijn hoort daar ongedaan maken bij. Dat kan alleen als de wijzigingen zelf bewaard blijven, en dus is de vorm waarin dat gebeurt een ontwerpvraag.

De oude aanpak wijst de weg niet. Elke compile maakte een `ScriptVersion` met een volledige kopie van de scriptinhoud, dus een momentopname per wijziging. Het beslag op de database groeide daarmee mee met het aantal bewerkingen, en de code eromheen werd niet gebruikt. Commit `db27bd6` haalde die versiegeschiedenis daarom weg. Wat ervoor in de plaats komt is een gebeurtenislog in de trant van Kafka: een geordende, aangroeiende reeks wijzigingen in plaats van een reeks volledige kopieën.

De vraag is waarin die log leeft.

| #   | Richting                                                                                                  | Prijs                                                                                                                                                        |
| --- | --------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| 1   | In de database van RAP zelf, als populatie                                                                | Invarianten kunnen de log lezen en er komt geen onderdeel bij; RAP regelt zelf ordening, opschonen en bewaartermijn                                          |
| 2   | Een lichtgewicht broker naast RAP, Kafka of een lichtere variant                                          | Aangroeiend loggen, opschonen en bewaren zijn opgelost; het kost een container, en de log staat buiten het model, dus geen invariant ziet hem                |
| 3   | Git als gebeurtenisopslag: elke opgeslagen wijziging is een commit                                        | Ordening, inhoudsadressering, verschillen en terugdraaien komen gratis mee; een Atlas-wijziging moet eerst tekst worden, wat het opmaakvraagstuk binnenhaalt |
| 4   | De bewerkingen op de populatie loggen in plaats van de tekst: welke paren erbij kwamen en welke verdwenen | Dit is de korrel waarop een gebruiker ongedaan maakt, en dezelfde delta die het incremental-evaluation-onderzoek gebruikt; één mechanisme voor twee doelen   |
| 5   | Momentopnamen met de verschillen ertussen                                                                 | Het beslag blijft begrensd en elk punt blijft herleidbaar, tegen de prijs van twee vormen naast elkaar                                                       |

Wat de keuze bepaalt: of een invariant de log kan lezen, op welke korrel ongedaan maken werkt voor de gebruiker, waarmee de opslag groeit, hoeveel bewegende delen erbij komen, en of één log beide bewerkroutes voedt.

**Beslist op 8 september 2026, zie OK-34.** Het is richting 1 met de korrel van richting 4 geworden: de gebeurtenissen leven in RAP's eigen database en beschrijven bewerkingen op de populatie.

Dit vraagstuk hangt aan het vorige. Een lens die opmaak bewaart, heeft de vorige tekst nodig als complement, en die vorige tekst komt straks uit deze log. Beide horen daarom beslist te zijn vóór denklijn 1 de terugweg bouwt. Het onderzoek krijgt een eigen issue met het stramien van vijf comments (globaal CLAUDE.md §5).

### Open vraagstuk: welke commando's krijgt een compiler die delen vertaalt?

De compiler kent tot nu toe één maat. Geef hem een script en hij levert een prototype, een document of een populatie. Zodra hij losse termen, losse interfaces en losse patterns vertaalt, past die maat niet meer. Een losse term betekent alleen iets binnen een context, een los pattern levert geen prototype op, en wie één interface hertaalt hoeft het hele script niet opnieuw te laten keuren.

Vier assen bepalen het antwoord. De eerste is de eenheid van vertaling: script, context, pattern, interface of term. De tweede is de herkomst van de context bij een deel: uit de twin die de taaldienst vasthoudt, of meegestuurd in de vraag. De derde is wat een deelvertaling oplevert: alleen een oordeel, een stuk van de A-structuur, of een artefact. De vierde is de vorm zelf. Met OK-30 en OK-31 zijn de diensten de plek waar vertaald wordt, dus de vraag is of de commandoregel de eerste vorm blijft met de dienst eromheen, of dat de dienst de vorm is en de commandoregel een dunne schil eroverheen.

Dit vraagstuk hoort bij denklijn 6 en raakt denklijn 2, want de terugkoppeling per opgeslagen wijziging is de eerste deelvertaling die echt gebruikt wordt. Het krijgt een eigen issue met het stramien van vijf comments.

## 13. Wat nu

Stef koos op 12 december 2026 om eerst `atlas-basis` naar `main` te brengen en uit te rollen, en pas daarna door te gaan met de editor.
Zo draait de RAP van de gebruikers op framework v3 en de nieuwe compiler voordat het verschil met `main` verder groeit, en levert elke volgende merge een kleine stap.

1. De syntaxis van Ampersand 6 is af: geen naam meer tussen dubbele aanhalingstekens, geen interface binnen een CONTEXT-blok, en geen modelbestand dat RAP niet inleest (commit `89ae022`). T1 is groen op v6.1.1 en v6.7.0.
2. De gegevens van productie blijven behouden via een export uit de oude RAP en een import in de nieuwe, met `deployment/migratie/populatie-zonder-versies.py` ertussen; het draaiboek staat in `deployment/migratie/LEESMIJ.md`. Op 12 december is die route lokaal getoetst met de image van productie, en T4 slaagde op de gemigreerde database. Wat nog open staat, is de uitvoering op productie door iemand met toegang tot het cluster, en een `mysqldump` ernaast als terugweg.
3. De vier wachters keuren de merge. Daarna gaat `atlas-basis` naar `main`, rolt de straat uit naar staging, en na een rondgang op staging naar productie.
4. Daarna gaat het werk verder met denklijn 2: het scherm van de relatiedeclaratie uit RAP#393, met de procesregels uit denklijn 4.
