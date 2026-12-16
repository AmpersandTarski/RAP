# Registerwachter — 9 september 2026

## Opdrachtbegrip

Gevraagd is de registers na te lopen zoals zij in de nacht van 8 op 9 september zijn komen te
staan: het ontwerpkeuzenregister en de changelog op `guardrails-v2`, paragraaf 9 en 12 van het
plandocument, en de beslissingentabel D1 tot en met D25 in het architectuurdocument. Wat de
opdrachtgever daarmee wil bereiken, is een merge waarbij de registers de stand van zaken tonen
en niemand achteraf hoeft te reconstrueren waarom iets zo is. Het werk is gedaan onder drie
aannames: dat `docs/ontwerp/Ontwerpkeuzes.md` de leidende vorm is omdat de project-CLAUDE.md
die aanwijst, dat `guardrails-v2` en `feature/interactive-editor` samen naar `main` gaan, en
dat het nachtwerk nog niet klaar is, want beide branches bewogen tijdens dit onderzoek.

Gelezen zijn `~/.claude/team/Gedeelde-waarden.md` (waarden 3 en 7), de artefacten A-6, A-10,
A-11 en A-13, §10 van het globale CLAUDE.md en de skill `ontwerpkeuzes`. Niets is gewijzigd.

## Waar de registers stonden toen ik keek

De stand bewoog tijdens het onderzoek. `feature/interactive-editor` ging van `e65ea84` via `678e3c8` naar
`a3b0e82`, `guardrails-v2` van `7844f77` via `3a276ce` en `6d03a79` naar `da14089`. Alle tellingen hieronder
gelden voor `da14089` en `a3b0e82`.

| Register | Waar | Stand |
| --- | --- | --- |
| Ontwerpkeuzen | `RAP-guardrails/docs/ontwerp/Ontwerpkeuzes.md`, 236 regels | `da14089` |
| Changelog | `RAP-guardrails/CHANGELOG.md`, 22 regels | `da14089` |
| Plan, §9 en §12 | `RAP/docs/plan-atlas-als-editor.md`, 583 regels | `a3b0e82`, ongewijzigd sinds `678e3c8` |
| Beslissingentabel | `RAP/docs/architecture-interactive-editor.md`, §0 | `a3b0e82`, ongewijzigd sinds `678e3c8` |

## De getallen per register

### Het ontwerpkeuzenregister

Het register draagt negen keuzes. Alle negen hebben de vijf delen van de mal: negen vetgedrukte
titels, negen meta-regels, negen blokken *Overwegingen:*, negen regels *Impact op de
specificatie:* en negen regels *Impact in productie:*. Alle negen dragen status `geldig`, een
datum en een herkomst. Er is dus geen keuze zonder status en geen keuze met een onvolledige mal.

De nummers lopen van OK-26 tot en met OK-34, aaneengesloten. OK-1 tot en met OK-25 zijn in dit
register nog niet toegekend; het plan houdt ze vrij voor D1 tot en met D25 (`plan`, regel 218 en
regel 402). De volgorde in het bestand is 30, 31, 32, 26, 27, 33, 34, 28, 29, gegroepeerd onder
drie thema-koppen. De skill staat die volgorde toe.

Over de hele geschiedenis van de repository — 1133 commits, alle refs, de bestandstypen `.md`,
`.adl` en `.ifc` — komen deze OK-nummers voor: 1, 10, 11, 25, en 26 tot en met 34. De eerste vier
staan uitsluitend in twee zinnen van het plan die de reservering beschrijven ("OK-1 t/m OK-25",
"D1–D25 als OK-1–OK-25") en in één inmiddels verwijderde zin over PrototypeFramework. **Binnen
RAP is dus nooit een nummer aan twee verschillende keuzes gehangen.**

De schrijfstijl is bij alle negen keuzes declaratief. Tot commit `3a276ce` droegen OK-33 en OK-34
een titel die een handeling uitsprak; commit `da14089` heeft ze herschreven naar de toestand, en
de titels luiden nu "Het script draagt naast de tekst van de gebruiker de laatst voortgebrachte
tekst" (regel 129) en "In RAP's eigen database staat van elke opgeslagen bewerking een
gebeurtenis" (regel 158). Dezelfde commit voegde onderaan de kop "Nog te besluiten" toe (regel
227), met het derde open vraagstuk uit het plan erin. Beide punten stonden in een eerdere versie
van deze notitie en zijn daarmee afgehandeld.

### De changelog

De changelog draagt vijf effect-regels onder "Nog niet uitgebracht": drie onder *Gewijzigd*,
twee onder *Toegevoegd*. Waarde 7 vraagt bij elke regel de eis en de keuze waar zij uit
voortkomt; het voorbeeld daar is de VoedselVeurElkaar-regel die "R66, OK-97, OK-104" noemt.

`guardrails-v2` telt 60 commits sinds de merge-base met `main` (`8750554`). Zes daarvan noemen in
hun body een OK-nummer, en bij vijf is dat een echte herkomstverwijzing: `72cd0b6` legt vast dat
de besluiten van die dag OK-30, OK-31 en OK-32 werden, `8683764` somt de tien plekken op die op
`ScriptVersion` leunden, waaronder OK-26, OK-27 en OK-28, `8a58e08` legt uit waarom OK-29 het
opmaakvraagstuk niet ziet, `553f5fa` brengt de begrippenalinea in lijn met OK-31, en `da14089`
herschrijft OK-33 en OK-34. `84e5144` noemt OK-27 en OK-29 in het Engels als uitkomst van het
literatuuronderzoek. De koppeling commit-naar-keuze bestaat dus, in vijf van de zestig commits.

Wat nog moet komen, is diezelfde koppeling in de changelog: geen van de vijf effect-regels noemt
een OK-nummer of een R-nummer.

### Het plan, paragraaf 9 en 12

Paragraaf 9 draagt op `feature/interactive-editor` negen keuzes, OK-26 tot en met OK-34, elk in
een korte vorm van twee tot vijf alinea's. Op `guardrails-v2` draagt dezelfde paragraaf er zeven:
OK-33 en OK-34 ontbreken daar. Paragraaf 12 draagt vijf kwetsbaarheden en drie open vraagstukken.
Twee vraagstukken dragen op `feature/interactive-editor` een regel "Beslist op 8 september 2026,
zie OK-33" respectievelijk "zie OK-34"; op `guardrails-v2` staan die regels er niet.

### De beslissingentabel D1 tot en met D25

De tabel draagt 25 rijen, D1 tot en met D25, aaneengesloten, zonder gat. Wat er nog bij moet
komen, is per rij een status en een herkomst; de tabel heeft twee kolommen, het nummer en de
beslissing. Ook moet er nog een verwijzing komen van de tabel naar het ontwerpkeuzenregister:
het architectuurdocument noemt `Ontwerpkeuzes.md` nergens, terwijl het register en de
project-CLAUDE.md beide wel naar de tabel wijzen. De verwijzing loopt dus één kant op.

## Bevindingen

Elke bevinding draagt de aanduiding *nieuw* of *meegegeven*. Meegegeven zijn de twee punten die
de coördinator al kende: dat D1 tot en met D25 nog in het architectuurdocument staan, en dat RAP
nog geen `Requirements.xlsx` heeft.

### B1 — Het register en het plan staan op verschillende branches (nieuw)

`guardrails-v2` (`3a276ce`) draagt `docs/ontwerp/Ontwerpkeuzes.md` met OK-26 tot en met OK-34,
`CLAUDE.md` en `CHANGELOG.md`. Zijn eigen kopie van het plan draagt in §9 zeven keuzes en mist de
twee "Beslist op 8 september"-regels in §12.

`feature/interactive-editor` (`678e3c8`) draagt het plan met negen keuzes in §9, de twee
"Beslist"-regels in §12, de regel *Stand op 9 september* (regel 408) en `docs/nacht/werklog.md`.
Een ontwerpkeuzenregister staat er niet.

Twee lezingen van dezelfde nummers, dus. Op de ene branch bestaan OK-33 en OK-34 en verwijst §12
naar de zes richtingen zonder uitkomst; op de andere bestaan zij alleen in het plan en niet in
een register. Wat de merge af maakt: één stand waarin het register en §9 dezelfde negen keuzes
noemen.

Beide branches missen daarnaast de vier commits die op `main` staan: `db27bd6`, `3a56597`,
`3837a04` en `7e0b5af`. `main` staat niet op een remote, dus die vier zijn nog niet uitgerold.

### B2 — Het register beschrijft `ScriptVersion` als verleden, het model op deze branch draagt het nog (nieuw)

De meta-regel van OK-34 noemt als herkomst "besluit van Stef over ScriptVersion" (regel 159), en
het plan schrijft dat besluit toe aan commit `db27bd6` van 25 juni (regel 144). Die commit zit op
`main` en niet op `guardrails-v2`. Op `guardrails-v2` staat `ScriptVersion` nog in
`RAP4/src/Scripts.adl`, `RAP4/src/RAP4.adl`, `RAP4/src/Contexts.ifc`, `RAP4/src/Scripts.ifc`,
`RAP4/src/Scripts.docadl` en in `RAP4/customizations/bootstrap/files/ExecEngineFunctions.php`.

Het register en de code van dezelfde branch lezen hier verschillend. Wat de merge af maakt: de
vier commits van `main` in de v2-lijn, zodat OK-34 en het model hetzelfde zeggen.

### B3 — Twee changelog-regels beschrijven effecten die deze branch niet draagt (nieuw)

De regel over user-prototype in plaats van student-prototype hoort bij commit `3837a04` op
`main`. Op `guardrails-v2` dragen twintig bestanden de oude naam: zestien onder `deployment/` en
vier onder `RAP4/`, waaronder
`RAP4/customizations/bootstrap/files/student-manifest-template.yaml`. Het plan noemt die
hernoeming in §12 nog als werk dat ligt te wachten (regel 522).

De regel over één bestand met de vaste, niet-geheime instellingen hoort bij `7e0b5af`. Dat
bestand, `deployment/kubernetes/base/rap/rap.env`, bestaat op `main` en op `guardrails-v2` niet.

De drie overige changelog-regels sluiten wel aan bij commits op deze branch: `8a083a8` voor de
verborgen tabbladen en `76ea58d` voor het harnas en de pijplijn.

### B4 — De herkomstverwijzingen in de meta-regels zijn deels niet aan te klikken (nieuw)

Vijf van de negen verwijzingen zijn na te lopen: OK-26 wijst naar D11 (architectuurdocument,
regel 31), OK-27 naar D24 (regel 44), OK-28 naar denklijn 2 (plan, regel 422), OK-29 naar
paragraaf 4 (plan, regel 171) en OK-33 mede naar L1 (plan, regel 500).

Vier verwijzingen vragen nog een aanwijsbare plek. OK-33 en OK-34 noemen "vraagstuk 1" en
"vraagstuk 2 in het plan", terwijl §12 drie vraagstukken draagt zonder nummer (regels 525, 548
en 570); de lezer moet tellen. OK-30, OK-31 en OK-32 noemen "Stef, gesprek van 8 september". Van
dat gesprek staat de neerslag in §3 van het plan (A1 tot en met A5, V1 tot en met V4), maar de
zin waaruit deze drie keuzes voortkomen, moet nog worden opgeschreven.

### B5 — Het plan spreekt zichzelf tegen over het bestaan van de registers (nieuw)

Regel 146 van het plan zegt dat RAP nog geen `CLAUDE.md`, `Ontwerpkeuzes.md`, `Requirements.xlsx`
of changelog heeft en dat die er in denklijn 0 komen. Regel 408 van hetzelfde bestand zegt dat de
registers bestaan. Regel 218 beschrijft het overzetten van D1 tot en met D25 als OK-1 tot en met
OK-25 als onderdeel van denklijn 0, terwijl het register in zijn inleiding (regels 6 tot en met
11) uitlegt dat dat overzetten juist niet gebeurt en waarom.

### B6 — Register en plan zeggen bij vier keuzes net iets anders (nieuw)

De inhoud loopt niet uiteen, de woorden wel, en op één punt de strekking.

Bij OK-27 is het verschil inhoudelijk. Het register zegt dat deze keuze bepaalt wie er wint en
niet hoe de bijgewerkte tekst eruitziet, en verwijst voor dat tweede naar OK-33. Rij 1 van de
tabel in §12 (regel 539) leest OK-27 nog als "De hele tekst opnieuw genereren, zoals OK-27 nu
zegt". Dat is de oude lezing.

Bij OK-31 noemt het plan de volgorde: de taaldienst eerst, de voortbrengingsdienst met de knop in
denklijn 3. Het register noemt die volgorde niet. Bij OK-28 noemt het plan de namen `Diagnostic`
en `Load`, bij OK-29 `ampersand export` en `/fspec`; het register houdt beide keuzes naamloos.

Daarnaast draagt het plan de woorden daemon, FSpec en view, en het register taaldienst, twin en
weergave. Wat nog moet komen, is een woordenlijst of één gekozen woord per begrip, zodat een
lezer die van het plan naar het register springt geen tolk nodig heeft.

### B7 — D11 en OK-26 spreken over dezelfde zaak op een andere korrel (nieuw)

D11 zegt "één twin per scriptversie in geheugen", OK-26 zegt "één twin per script". Sinds het
besluit over `ScriptVersion` bestaat de scriptversie niet meer als begrip. OK-26 noemt D11 als
herkomst, maar D11 draagt geen meta-regel en geen verwijzing terug. De skill vraagt bij een
keuze die een oudere vervangt een aantekening in beide richtingen. Wat dit af maakt: D11 een
status geven die naar OK-26 wijst.

### B8 — De pins staan in de code verder dan in de registers (nieuw)

Commit `3a276ce` zet `RAP4/Dockerfile.v2` op `ampersandtarski/ampersand:v5.9.7` (regel 14) en
`ampersandtarski/prototype-framework:v2.8.0` (regel 18). De toolchain-tabel in
`RAP-guardrails/CLAUDE.md` noemt bij het framework voor het v2-werk nog geen versie. Regel 101
van het plan noemt v2.6.0 voor die tweede werkbank. Het werklogboek motiveert de wijziging om
01:10 uur met reproduceerbaarheid; een ontwerpkeuze met een nummer draagt zij nog niet.

### B9 — Vijf besluiten uit de nacht wachten nog op een plaats in een register (nieuw)

Het werklogboek beschrijft ze; het register draagt ze nog niet.

Het eerste is de taaldienst-branch. `feature/ampersand-serve` liep 166 commits achter en is
overgezet naar een nieuwe branch `daemon-split` vanaf de hoofdlijn, in plaats van gerebased. Het
conflict in `ampersand.cabal` is opgelost door de opzet van de hoofdlijn te houden. Dat is een
keuze met alternatieven, gemaakt in de Ampersand-repository.

Het tweede is `POST /population`: een nieuw endpoint op de taaldienst dat een script aanneemt en
een populatie teruggeeft, met `createFspec` en `populationToJSON` als hergebruikte kern. Dit
raakt het koppelvlak dat OK-30 beschrijft. Waar deze keuze thuishoort — in RAP's register of in
dat van Ampersand — is nog te bepalen.

Het derde is de beperking die daarbij hoort: het endpoint neemt één bestand aan, dus een script
met `INCLUDE` werkt er niet mee. Voor RAP's eigen model is een variant nodig die een map
aanneemt.

Het vierde is de gelijkheidstoets als guardrail bij de verhuizing: de uitvoer van het endpoint is
teken voor teken gelijk aan wat het commando in een bestand schrijft, gemeten met `diff`. Die
toets verwijst nog niet naar OK-30, de keuze die zij bewaakt.

Het vijfde is de merge-gate. De commit-grendel met T1 komt niet op `main` vóór de v2-merge, omdat
het model van `main` niet bouwt met v5.9.7: `RELATION pf_ifcRoles` struikelt over het liggende
streepje. Dat staat in `CLAUDE.md` en in het werklogboek, en het is een keuze over de
merge-discipline met een aanwijsbare grond.

### B10 — De schemadocumentatie moet nog komen, en welke vorm leidt is nog niet vastgelegd (nieuw)

Artefact A-11 beschrijft `docs/schemaDoc.xlsx` als leidende bron met `Ontwerpkeuzes.md` als
gegenereerde vorm, en regel 334 van het plan noemt een script `docs/ontwerp/genereer.sh` dat die
route bewaakt. `RAP-guardrails/CLAUDE.md` noemt onder "De registers" alleen het `.md`-bestand en
gebruikt het woord leidend niet. Een `schemaDoc.xlsx` bestaat in de repository nog niet; de vijf
xlsx-bestanden die er staan zijn `RAP structure.xlsx`, `RAP4/SIAMv4/_SIAM_pop.xlsx`,
`RAP4/src/RAP4.xlsx`, `docs/Deployment of RAP.xlsx` en het ongetrackte `Event analysis RAP.xlsx`.

Zolang §10 van het globale CLAUDE.md geldt, is het `.md` de leidende vorm omdat het project geen
andere aanwijst. Wat nog moet komen: die zin met zoveel woorden in de project-CLAUDE.md, zodat
A-11 en de praktijk hetzelfde zeggen.

### B11 — Twee getallenreeksen dragen nog een gat (nieuw)

Het harnas kent de trappen T0, T1, T3 en T4; T2 komt in `Testing/run-all.sh` en in de tabel in
`CLAUDE.md` niet voor. Of dat nummer bewust vrij blijft en waarvoor, moet nog worden
opgeschreven.

Paragraaf 12 van het plan verwijst naar `metingen.yml` als de plek waar de metingen samenkomen
(regel 521). Dat bestand bestaat nog niet. De twee metingen uit de nacht — 1,3 MB populatie en
ongeveer zeven seconden voor een script van zevenhonderd regels — staan alleen in het
werklogboek.

### B12 — OK-10 en OK-11 zijn in een ander register al toegekend (nieuw)

`/Users/stef/git/PrototypeFramework-worklist/DesignChoices.md` draagt OK-10 (regel 127) en OK-11
(regel 232), beide met datum 2026-08-17. Dat register is Nederlandstalig en gebruikt hetzelfde
voorvoegsel. Nummers zijn per project, dus dit is geen hergebruik. Het plan citeerde tot commit
`e65ea84` "OK-10/OK-11" zonder te noemen uit welk register die kwamen, terwijl het op regel 218
diezelfde nummers vrijhoudt voor D10 en D11 van RAP. De huidige plantekst noemt ze niet meer.
Wat dit af maakt bij het overzetten van D1 tot en met D25: bij een verwijzing naar een keuze uit
een ander project het register erbij noemen.

### B13 — De beslissingentabel staat naast het register, zonder onderlinge verwijzing (meegegeven)

Bekend was dat D1 tot en met D25 nog in het architectuurdocument staan. Nieuw daarbij is dat dat
document zichzelf in zijn kop de "single source of truth voor de doel-architectuur" noemt, en dat
`CLAUDE.md` onder "Wat verouderd bleek" schrijft dat D19 en D25 achterlopen op de code. Twee
documenten claimen zo hetzelfde gebied. Wat dit af maakt, staat in B13 van de work-items.

### B14 — De nulmeting van metriek 1 ligt er, en drie uitkomsten wachten op een issue (nieuw)

Het werklogboek beschrijft om 01:55 uur de eerste meting van de heenweg met
`Testing/meet-heenweg.py`: van 200 enkelvoudige scripts uit het corpus van de compiler leveren er
197 een populatie op, wat neerkomt op 98,5 procent, in negen minuten. Drie scripts leveren er
geen. Zij schenden een invariant van FormalAmpersand op de populatie die de meatgrinder daarvan
maakt: bij `EnforceTest1` draagt niet elke `PairView` een `showADL`, en bij de twee scripts rond
issue 1183 draagt een begripsdefinitie meer dan één betekenis.

Deze uitkomst hoort bij metriek 1 uit §4 van het plan en raakt denklijn 5, want daar staat de
aanname dat de invarianten van FormalAmpersand op gegronde data afvuren. Wat nog moet komen: een
issue in de Ampersand-repository voor de drie scripts, en de meting als eerste regel in de reeks
waar §12 naar verwijst.

Het werklogboek meldt daarnaast dat de commit-grendel zelf één keer met een foute verwachting
geweigerd heeft, met exitcode 1 en een uitleg. Dat is de eigen waarneming die waarde 6 vraagt.

## Work-items die hieruit volgen

| # | Work-item | Herkomst | Af wanneer |
| --- | --- | --- | --- |
| W1 | Het register en §9 van het plan op één stand brengen, met OK-33 en OK-34 op beide branches | B1 | `Ontwerpkeuzes.md` en §9 noemen dezelfde negen keuzes, en §12 draagt op beide branches de twee "Beslist"-regels |
| W2 | De vier commits van `main` in de v2-lijn opnemen | B2, B3 | `git merge-base --is-ancestor main guardrails-v2` slaagt, en `ScriptVersion` komt in `RAP4/src` niet meer voor |
| W3 | De changelog-regels laten aansluiten bij de branch die zij beschrijft, en elke regel een OK- of R-verwijzing geven | B3, waarde 7 | Elk van de vijf regels noemt de commit of de keuze waar zij uit voortkomt, en beschrijft een effect dat op die branch bestaat |
| W4 | De drie open vraagstukken in §12 nummeren, en OK-33 en OK-34 naar dat nummer laten verwijzen | B4 | De meta-regels van OK-33 en OK-34 wijzen naar een kop die het nummer draagt |
| W5 | Van het gesprek van 8 september de neerslag opschrijven waaruit OK-30, OK-31 en OK-32 voortkomen | B4 | De drie meta-regels wijzen naar een plek in de repository |
| W6 | Regel 146 en regel 218 van het plan bijwerken naar de stand van 9 september | B5 | Het plan zegt op één plaats welke registers bestaan en wat er met D1 tot en met D25 gebeurt |
| W7 | Rij 1 van de tabel in §12 herschrijven, zodat OK-27 daar hetzelfde zegt als in het register | B6 | De tabel noemt richting 1 zonder OK-27 als beschrijving ervan |
| W8 | Eén woord per begrip kiezen tussen plan en register, en de gekozen woorden in een lijst zetten | B6 | Plan en register gebruiken dezelfde woorden voor taaldienst, twin en weergave |
| W9 | D1 tot en met D25 overzetten naar het register, elk met status en herkomst, met een controle tegen de code voor D19 en D25 | B7, B13, meegegeven | Elke D-rij draagt een OK-nummer of een status, en het architectuurdocument verwijst naar het register |
| W10 | De versie van het v2-framework in de toolchain-tabel en in regel 101 van het plan gelijktrekken met `Dockerfile.v2` | B8 | Tabel, plan en bouwbestand noemen v2.8.0 |
| W11 | Een ontwerpkeuze vastleggen over de pins op gepubliceerde images in plaats van lokaal gebouwde | B8 | Een nieuw OK-nummer draagt de keuze met haar overwegingen |
| W12 | De vijf besluiten uit het werklogboek een plaats in een register geven, en voor `POST /population` bepalen welk register dat is | B9 | Elk van de vijf draagt een OK-nummer, in RAP of in Ampersand |
| W13 | De gelijkheidstoets op `POST /population` naar OK-30 laten verwijzen | B9, waarde 7 | Het meetscript noemt de keuze die het bewaakt |
| W14 | In de project-CLAUDE.md vastleggen welke vorm van het ontwerpkeuzenregister leidend is | B10 | De zin staat er, en A-11 en de praktijk zeggen hetzelfde |
| W15 | `docs/schemaDoc.xlsx` aanleggen voor het RAP-model | B10, A-10 | Het werkboek draagt de conceptenmatrix, de relatiematrix en de regelmatrix van `RAP4.adl` |
| W16 | Opschrijven waarvoor T2 in het harnas vrij blijft | B11 | De tabel in `CLAUDE.md` noemt T2 met zijn bestemming, of de reeks loopt aaneengesloten |
| W17 | `metingen.yml` aanleggen en de metingen uit de nacht erin zetten: de nulmeting van 98,5 procent, en de 1,3 MB en zeven seconden per script van zevenhonderd regels | B11, B14, waarde 11 | Het bestand bestaat en draagt één regel per run |
| W18 | Een issue in de Ampersand-repository voor de drie scripts waarvan de meatgrinder-populatie een invariant van FormalAmpersand schendt | B14 | Het issue bestaat en noemt `EnforceTest1` en de twee scripts rond issue 1183 |
| W19 | `Requirements.xlsx` aanleggen met de negen kandidaten hieronder | Meegegeven, A-6 | Elke eis draagt een R-nummer, een status, een herkomst en een prioriteit |

## Eisen die zichtbaar zijn geworden en nog een register vragen

RAP heeft nog geen `Requirements.xlsx`; dat was meegegeven. Nieuw is welke eisen tijdens deze
ronde zichtbaar werden. Regel 219 van het plan noemt al waar de herkomst vandaan komt: Simons
opdrachtsomschrijving, Stefs opdracht van 7 september, en de journeys. Deze negen sluiten daarbij
aan.

| Kandidaat | Wat de eis zegt | Voorgestelde herkomst |
| --- | --- | --- |
| 1 | Een script dat de Atlas in en uit gaat zonder dat iemand iets wijzigt, komt er teken voor teken identiek uit | Plan §12 regel 533, OK-29 overweging 2, OK-33 |
| 2 | Een compilerfout verschijnt naast het element waar hij over gaat, en niet in een logvenster | OK-28, plan regel 350 |
| 3 | Een gebruiker maakt zijn laatste bewerking ongedaan | OK-34, plan §12 regel 548 |
| 4 | De opmaak en het commentaar van de gebruiker blijven staan na een bewerking in de Atlas | V4 en L1 in het plan, OK-33 |
| 5 | De editor laat concepten, relaties, regels en purposes bewerken | Plan regel 169, antwoord op V4 |
| 6 | De acceptatie-journey loopt van inloggen tot een draaiend prototype met de nieuwe relatie erin | Plan §4, journey `atlas-edit-to-prototype.test.js` |
| 7 | Elke merge naar `main` levert een RAP die werkt | Commit `7333465`, `CLAUDE.md` onder "Wat RAP is" |
| 8 | Een gebruiker heeft aan een browser genoeg en installeert niets | D19 |
| 9 | Een boxitem is alleen leesbaar tenzij een annotatie het openstelt | `CLAUDE.md` onder "Schrijfrechten in interfaces", plan regel 150 |

## Wat nieuw is ten opzichte van wat de coördinator meegaf

Van de veertien bevindingen zijn er dertien nieuw. B13 bouwt voort op wat al bekend was en voegt
daar de dubbele claim op hetzelfde gebied aan toe. De twee meegegeven punten — de tabel D1 tot en
met D25 en het ontbreken van `Requirements.xlsx` — staan hierboven alleen waar zij een nieuw
gevolg dragen.

## `git status --porcelain`

Van `/Users/stef/git/RAP-guardrails` (branch `guardrails-v2`, `da14089`) kwam een lege uitvoer:
de werkmap is schoon.

Van `/Users/stef/git/RAP` (branch `feature/interactive-editor`, `a3b0e82`) kwamen 57 regels,
deze bevindingennotitie meegeteld. Beide werkmappen bewogen tijdens het onderzoek, dus een
latere run kan een ander aantal geven.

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
?? docs/wachters/2026-09-09-registerwachter.md
```
