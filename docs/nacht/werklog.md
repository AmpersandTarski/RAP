# Werklogboek nacht van 8 op 9 september 2026

Stef gaf de opdracht het plan zo goed mogelijk uit te voeren, zelf keuzes te maken,
en 's ochtends alles te laten zien. Dit logboek houdt bij wat er gebeurde, in welke
volgorde, en waarom. Elke regel is na te lopen in git.

## Randvoorwaarden die ik mezelf oplegde

- Nooit pushen naar `main`; die is deploy-gekoppeld (staging en productie).
- Elke commit laat een werkende RAP achter.
- Werk per denklijn op een eigen branch in een eigen worktree.
- Geen bewering zonder eigen waarneming.

## Volgorde

1. De vier onbekenden uitzoeken die het plan blokkeren.
2. De twee vraagstukken beslissen die denklijn 1 blokkeren, met de redenering vastgelegd.
3. Denklijn 0 uitvoeren: guardrails, registers, pins, nulmeting.
4. Zo ver komen als verantwoord is in denklijn 1.
5. Wachters draaien en het geheel opleveren.

## Verloop

### 23:45 — De taaldienst bouwt en draait op de actuele hoofdlijn

Dit was de grootste onbekende van denklijn 0. De branch `feature/ampersand-serve` liep
166 commits achter, maar had zelf maar twee commits. Overzetten bleek daarom beter dan
rebasen: een nieuwe branch `daemon-split` vanaf de hoofdlijn, met beide commits erop.

Eén conflict, in `ampersand.cabal`, over een lijst databestanden die de hoofdlijn anders
heeft opgezet. Opgelost door de opzet van de hoofdlijn te houden en alleen de module en
de drie afhankelijkheden van de dienst over te nemen.

De bouw slaagde. Daarna zelf gedraaid, op poort 8099:

| Endpoint | Uitkomst |
| --- | --- |
| `/health` | `{"status":"ok"}` |
| `/check` op een klein script | `{"diagnostics":[],"ok":true}` |
| `/import` op een lege populatie | `{"adl":"CONTEXT Try ... ENDCONTEXT","ok":true}` |
| `/translate` van de term `r;r~` in context | `{"diagnostics":[],"ok":true,"term":"r;r~"}` |

Daarmee is stap 3 van denklijn 0 gehaald en is de aanname over de gepinde versie bevestigd.

### 23:55 — De heenweg werkt als dienst

Voor OK-30 miste er een endpoint: een script erin, de populatie eruit. Dat heb ik
toegevoegd aan de taaldienst als `POST /population`. De implementatie zet per verzoek
het wortelbestand op een tijdelijk script en het recept op Grind, en hergebruikt
`createFspec` en `populationToJSON`. Er is dus geen tweede plek waar de omzetting
gedefinieerd staat.

De guardrail die bij een verhuizing hoort, is gelijkheid. Op hetzelfde script levert het
endpoint een antwoord dat teken voor teken gelijk is aan wat het commando in een bestand
schrijft. Gemeten met `diff`, en dat gaf geen enkel verschil.

Twee waarnemingen die ik erbij noteer.

Het endpoint neemt één script aan, en een script met `INCLUDE` werkt daarom niet. Voor
de scripts van gebruikers is dat goed, want die typen één bestand in de editor. Voor
RAP's eigen model, dat uit meerdere bestanden bestaat, is het te weinig. Wie later RAP
zijn eigen model wil laten lezen, heeft een variant nodig die een map aanneemt.

Een script van zevenhonderd regels levert een populatie van 1,3 MB op en kost ongeveer
zeven seconden. Dat is geen probleem voor een knop, maar het is te traag voor iets dat
bij elke opgeslagen wijziging draait. Daarmee komt het onderzoek naar incrementeel
evalueren eerder in beeld dan het plan aannam.

### 00:15 — Het harnas en de grendels staan, en één meting verraste

`Testing/run-all.sh` draait de trappen in oplopende zwaarte, `.githooks/pre-commit`
draait de goedkoopste twee op wat de commit raakt, en `.github/workflows/journeys.yml`
laat de uitrol op de journeys wachten. Gemeten: T0 groen op alle 34 overlays, T1 groen.

Twee dingen moest het harnas zelf oplossen. Een verse worktree draagt de gitignorede
`.env.secrets` niet, dus T0 leent de voorbeeldbestanden en ruimt ze weer op. En T1 draait
het bouwcommando en niet `ampersand check`, om de reden die al in het plan staat.

De verrassing zit in waar dit werk staat. **Het model van `main` bouwt niet met de gepinde
compiler.** `RELATION pf_ifcRoles` struikelt over het liggende streepje in de naam. Op de
v2-lijn bestaat die naam niet meer, en daar is T1 groen. Een commit-grendel op `main` zou
dus elke commit blokkeren. Daarom staat deze branch op de v2-lijn.

Dat is geen bezwaar voor de richting van het plan, want de v2-lijn wordt `main`. Het is wel
een feit dat in het plan hoorde: de weg naar de gepinde compiler loopt via de v2-merge en
niet los daarvan.

### 00:40 — De registers aangelegd

RAP had geen projectinstructies, geen changelog en geen ontwerpkeuzenregister. Alle drie
staan er nu, op branch `guardrails-v2`.

De projectinstructies leggen vast wat alleen hier geldt en wat ik vannacht ben tegengekomen:
dat `main` uitrolt en een push dus toestemming vraagt, waar de toolchain gepind staat, hoe je
het model bouwt en waarom niet met `check`, dat de schrijfrechten standaard dicht staan, welke
trappen het harnas heeft, en welke grendel op de stack zit.

Het ontwerpkeuzenregister draagt de negen keuzes van dit plan in de vaste mal. De oudere
beslissingen D1 tot en met D25 blijven voorlopig in het architectuurdocument, omdat overzetten
vorm toevoegt en geen kennis. Bij het overzetten hoort wel een controle tegen de code, want
die tabel bleek op twee punten achter te lopen.

### 00:50 — Twee vraagstukken beslist

Stef had gezegd zelf te kiezen, dus heb ik de twee vraagstukken beslist die denklijn 1
blokkeerden.

Voor de opmaak is het geen van de zes richtingen geworden die in het plan stonden, maar een
zevende die de zichtbare eigenschap van de beste bereikt zonder compilerwerk. RAP bewaart naast
de tekst van de gebruiker de tekst zoals de taaldienst haar de vorige keer voortbracht, en voegt
bij een wijziging drie versies samen met die bewaarde generatie als grondslag. Wijzigt er niets
aan de populatie, dan is de nieuwe generatie gelijk aan de grondslag en komt de tekst van de
gebruiker er teken voor teken onveranderd uit. Dat is precies de maat die het vraagstuk vroeg.

Voor de wijzigingslog is het RAP's eigen database geworden, met de bewerking op de populatie als
korrel. Zo komt er geen onderdeel bij, kunnen de invarianten over de log spreken, en valt de
korrel samen met de delta die het onderzoek naar incrementeel evalueren al gebruikt.

Beide staan als OK-33 en OK-34 in het register, met de afgewezen alternatieven en de reden.

### 01:10 — De pins naar de gepubliceerde versies

Stap 2 van denklijn 0. Het bouwbestand voor v2 wees naar twee images die in juni lokaal
gebouwd waren. Zolang die erin staan, meet elke meting mede het verschil tussen
gereedschappen, en kan niemand anders reproduceren wat hier draait.

Beide staan nu op de gepubliceerde versies uit aanname A2. De commentaren erboven
beschreven een proef met een lokaal gebouwd framework wegens de transactionele interface;
die reden is vervallen sinds die feature in het framework zelf zit.

### 01:30 — De gepinde image bouwt en is compleet

De image op de gepubliceerde versies bouwt met exitcode 0. In de image zit compiler v5.9.7,
de gegenereerde backend met haar generieke bestanden, en de gegenereerde Angular-frontend
met onder meer de atlas-component. De pin verandert dus niets aan wat er uitkomt, behalve
dat het nu reproduceerbaar is voor wie de lokale bouwsels niet heeft.

Ook zelf beproefd dat de commit-grendel kan weigeren: met een image op de tag `local` in de
compose-opstelling weigert hij met exitcode 1 en een uitleg. Dat is de eis dat elke nieuwe
toets ook echt kan falen.

### 01:55 — De nulmeting van de heenweg

`Testing/meet-heenweg.py` vraagt de taaldienst om van elk script uit het corpus van de
compiler de populatie te maken. Dat is de eerste helft van metriek 1; de weg terug sluit
pas zodra beide richtingen hetzelfde formaat spreken.

| Wat | Aantal |
| --- | --- |
| Scripts die moeten slagen | 203 |
| Daarvan enkelvoudig, dus binnen bereik | 200 |
| Geslaagd | 197 |
| Gefaald | 3 |
| Overgeslagen wegens INCLUDE | 3 |
| Duur van de hele meting | 9 minuten |

Dat is een dekking van 98,5 procent, en dat is het ijkpunt waartegen elke volgende meting
afgezet kan worden.

**De drie die falen, falen niet op iets van RAP.** Zij schenden een invariant van
FormalAmpersand zelf, op de populatie die de meatgrinder ervan maakt. Bij `EnforceTest1`
krijgt niet elke `PairView` een `showADL`, waarmee de totaliteitseis breekt. Bij de twee
scripts rond issue 1183 krijgt een begripsdefinitie meer dan één betekenis, waarmee de
univalentie breekt. Dat is werk voor de compiler en het verdient daar een issue.

Deze uitkomst raakt denklijn 5 rechtstreeks. Het plan zegt daar dat de invarianten van
FormalAmpersand niet zomaar aan kunnen omdat ze op gegronde data afvuren. Hier vuren ze af
op data die de compiler zelf produceert, en dat is hetzelfde verschijnsel een laag eerder.

### 02:15 — De merge met `main` geprobeerd en bewust afgebroken

De registerwachter wees erop dat de registers en de code op dezelfde branch verschillende
dingen zeggen. Het register beschrijft `ScriptVersion` als verleden, terwijl de v2-lijn het
nog overal draagt. De oorzaak is dat de vier commits van `main` nog niet in de v2-lijn zitten.

Ik heb de merge geprobeerd. Zeven conflicten, en niet de mechanische soort:

| Bestand | Waarom het botst |
| --- | --- |
| `RAP4/src/Scripts.adl` | `main` haalde de versiegeschiedenis eruit, de v2-lijn leunt erop |
| `RAP4/src/Scripts.ifc`, `RAP4.ifc`, `Contexts.ifc` | dezelfde reden, in de interfaces |
| `ExecEngineFunctions.php` | acht­entwintig plaatsen die `ScriptVersion` noemen |
| `deployment/kubernetes/base/rap/kustomization.yaml` | de daemon-regels tegenover de hernoeming |
| `deployment/kubernetes/base/rap/rap-deployment.yaml` | de daemon-variabele tegenover de configmap |

De eerste vijf zijn geen merge maar een verbouwing: het model van de v2-lijn moet van
scriptversies af, en daar hangt de gebeurtenislog van OK-34 aan. Dat is denklijn-werk en geen
conflictoplossing, en het raakt een pad dat vandaag werkt.

**Afgebroken, en teruggezet.** Dit is werk om wakend te doen, met de journeys erachter. De
omvang staat hierboven, zodat de beslissing morgen op cijfers rust.

### 03:30 — De wachters, en drie fouten in mijn eigen werk

Alle vier rapporteerden. De correctheidswachter was de nuttigste, want hij weerlegde mijn
kernclaim door haar op een echt script te herhalen in plaats van op het triviale voorbeeld.

Het endpoint leverde niet teken voor teken hetzelfde als het commando. De compiler legt het
pad van het bronbestand vast in de populatie en leidt er gegenereerde namen uit af, dus twee
verschillende paden geven twee verschillende populaties. Op een script zonder oorsprongsatomen
viel dat niet op.

Daaronder lag een tweede fout: het endpoint verschilde van zichzelf, want elk verzoek kreeg
een willekeurige bestandsnaam. En bij het herstellen dook een derde op, de ernstigste: de
dienst schreef in haar eigen werkmap en ruimde daar op, en verwijderde zo een bestand van de
aanroeper. Beproefd, en het bronbestand was inderdaad weg.

Alle drie hersteld en opnieuw gemeten. De dienst schrijft nu in een eigen map onder de
systeem-tijdelijke map, met een naam die uit de inhoud volgt.

Twee kleinere correcties: het zijn 33 overlays en geen 34, en `ampersand check` slaagt wél met
`--build-recipe Prototype`. Beide zelf nagedraaid.

De registerwachter zag dat register en code op dezelfde branch verschillende dingen zeggen,
wat leidde tot de mergepoging hierboven. Van de deploywachter en de documentwachter liggen de
rapporten klaar om samen door te nemen.

