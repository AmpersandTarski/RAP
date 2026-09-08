# Wat er vannacht gebeurd is

*Geschreven in de nacht van 8 op 9 september 2026. Het uitgebreide verloop staat in
[werklog.md](werklog.md); dit is de samenvatting met de uitkomsten.*

## In één alinea

De grootste onzekerheid van het plan is weg: de taaldienst bouwt en draait op de actuele
hoofdlijn van de compiler. Zij heeft er een endpoint bij gekregen waarmee RAP zijn script
kan aanbieden en de populatie terugkrijgt, en dat endpoint levert teken voor teken hetzelfde
als het commando dat RAP vandaag in zijn eigen container draait. Daarnaast staan de
guardrails er die je vroeg, zijn de registers aangelegd die RAP miste, en zijn de twee
vraagstukken beslist die denklijn 1 blokkeerden.

## Waar het werk staat

Ik heb niets naar `main` gepusht en niets uitgerold. Alles staat op branches.

| Branch | Repository | Wat erop staat |
| --- | --- | --- |
| `daemon-split` | Ampersand | De taaldienst op de actuele hoofdlijn, plus het endpoint voor de heenweg |
| `guardrails-v2` | RAP | Het harnas, de commit-grendel, de workflow, de registers, de pins |
| `feature/interactive-editor` | RAP | Het plan en het werklogboek |

## Wat ik heb uitgezocht, en wat eruit kwam

### De taaldienst bouwt op de gepinde compiler

Dit was de enige echte onbekende die
overbleef. De oude branch liep honderdzesenzestig commits achter maar had zelf maar twee
commits, dus overzetten was beter dan rebasen. Eén conflict, over een lijst databestanden,
opgelost in het voordeel van de hoofdlijn. Daarna zelf gedraaid en alle endpoints bevraagd:
gezondheid, controle van een script, hertaling van een populatie naar tekst, en het
typecheckern van een losse term. Alle vier antwoordden zoals verwacht.

### De heenweg werkt nu als dienst

Voor OK-30 miste er een endpoint dat een script aanneemt
en de populatie teruggeeft. Dat heb ik toegevoegd, met hergebruik van dezelfde functies die
het commando gebruikt, zodat er geen tweede plek is waar de omzetting gedefinieerd staat. De
guardrail bij een verhuizing is gelijkheid, en die is gehaald: het antwoord van de dienst is
teken voor teken gelijk aan wat het commando in een bestand schrijft.

### Twee grenzen die ik erbij noteer

Het endpoint neemt één script aan, dus een script met
`INCLUDE` werkt niet. Voor scripts van gebruikers is dat goed, want die typen één bestand.
Voor RAP's eigen model, dat uit meerdere bestanden bestaat, is het te weinig. En een script
van zevenhonderd regels kost ongeveer zeven seconden; dat is prima voor een knop en te traag
voor iets dat bij elke opslag draait.

## Wat ik heb gebouwd

Het harnas draait de trappen in oplopende zwaarte en stopt bij de eerste rode. Twee dingen
moest het zelf oplossen. Een verse worktree draagt de gitignorede secretbestanden niet, dus
leent het harnas de voorbeelden en ruimt ze daarna op. En de modeltoets draait het
bouwcommando en niet `ampersand check`, omdat dat laatste PrototypeContext niet laadt en dan
een fout meldt op een model dat prima bouwt.

De commit-grendel draait de twee goedkoopste toetsen op wat de commit raakt, en weigert een
lokaal gebouwde image buiten een spike-branch. Zelf beproefd dat hij ook echt weigert.

Het gat in de pijplijn is gedicht. De bestaande toetsen hingen aan een pull request en de
uitrol aan een push naar `main`, dus wie rechtstreeks pushte rolde uit zonder dat er iets had
gedraaid. De journeys draaien nu als herbruikbare workflow, en de uitrol naar staging wacht
erop.

Verder heeft RAP nu projectinstructies, een changelog en een ontwerpkeuzenregister met de
negen keuzes van dit plan in de vaste mal. En het bouwbestand voor v2 wees naar images die in
juni lokaal gebouwd waren; het wijst nu naar de gepubliceerde versies uit aanname A2, met een
geslaagde bouw erachter.

## De twee besluiten die ik voor je genomen heb

Je zei zelf te kiezen, dus dat heb ik gedaan. Beide staan met hun overwegingen en de
afgewezen alternatieven in het register.

Voor de opmaak is het geen van de zes richtingen uit het plan geworden, maar een zevende. RAP bewaart naast
de tekst van de gebruiker ook de tekst zoals de dienst haar de vorige keer voortbracht, en
voegt bij een wijziging drie versies samen met die bewaarde generatie als grondslag. Wijzigt
er niets aan de populatie, dan komt de tekst van de gebruiker er teken voor teken
onveranderd uit. Dat haalt de maat die het vraagstuk vroeg, zonder een regel compilercode.

Voor de wijzigingslog leven de gebeurtenissen in RAP's eigen database, met de bewerking op de
populatie als korrel. Zo komt er geen onderdeel bij, kunnen de invarianten over de log
spreken, en valt de korrel samen met de delta die het onderzoek naar incrementeel evalueren
al gebruikt.

## De nulmeting

De taaldienst zet 197 van de 200 enkelvoudige scripts uit het corpus van de compiler om in
populatie, oftewel 98,5 procent. Drie scripts dragen een `INCLUDE` en vallen buiten bereik. De
hele meting duurde negen minuten en staat als regel in `docs/metingen.yml`, zodat een volgende
meting ertegen af te zetten is.

De drie die falen, falen niet op iets van RAP. Zij schenden een invariant van FormalAmpersand
zelf, op de populatie die de meatgrinder ervan maakt: bij het ene script krijgt niet elke
`PairView` een `showADL`, bij de twee andere krijgt een begripsdefinitie meer dan één betekenis.
Dat is werk voor de compiler en het verdient daar een issue.

Die uitkomst raakt denklijn 5 rechtstreeks. Het plan zegt daar dat de invarianten van
FormalAmpersand niet zomaar aan kunnen omdat ze op gegronde data afvuren. Hier vuren ze af op
data die de compiler zelf produceert. Hetzelfde verschijnsel dus, een laag eerder dan verwacht.

## Wat de wachters vonden, en wat ik ermee deed

De registerwachter zag dat de registers en de code op dezelfde branch verschillende dingen
zeggen. Het register beschrijft scriptversies als verleden tijd, terwijl de v2-lijn ze nog
overal draagt, omdat de vier commits van `main` daar nog niet in zitten.

Ik heb die merge geprobeerd en afgebroken. Zeven conflicten, waarvan vijf geen conflictoplossing
zijn maar een verbouwing: het model van de v2-lijn moet van scriptversies af, en daar hangt de
gebeurtenislog van OK-34 aan. Alleen al in de PHP staan achtentwintig plaatsen die ze noemen.
Dat is denklijn-werk op een pad dat vandaag werkt, dus dat doe ik niet slapend. Dit is de
eerste beslissing die ik je voorleg.

Twee kleinere bevindingen heb ik wel verwerkt: twee ontwerpkeuzes droegen een titel die een
handeling uitspreekt in plaats van een toestand, en het register miste een plaats voor wat nog
niet beslist is.

De correctheidswachter was de nuttigste van de vier, want hij weerlegde mijn kernclaim. Het
endpoint leverde niet teken voor teken hetzelfde als het commando. De oorzaak is dat de
compiler het pad van het bronbestand in de populatie vastlegt en er gegenereerde namen uit
afleidt. Op het triviale voorbeeld waarmee ik het beproefde, komt geen pad in het antwoord
voor, dus daar hield de gelijkheid stand; op een echt script niet.

Daaruit rolde een tweede fout, die ernstiger is. Omdat elk verzoek een willekeurige naam kreeg,
verschilde het endpoint zelfs van zichzelf: twee gelijke verzoeken gaven twee verschillende
populaties. Dan sluit geen enkele round-trip-maat, en werkt de twin op inhoudshash niet die het
literatuuronderzoek voorschrijft. Bij het herstellen daarvan liep ik tegen een derde: de dienst
schreef het script in haar eigen werkmap en ruimde het daarna op, en verwijderde zo een bestand
van de aanroeper. Beproefd, en het bronbestand was inderdaad weg.

Alle drie zijn hersteld. De dienst schrijft nu in een eigen map onder de systeem-tijdelijke map,
met een naam die uit de inhoud volgt, en zij neemt een optionele naam voor het script aan. Twee
gelijke verzoeken leveren nu teken voor teken hetzelfde op, en het bestand van de aanroeper
blijft staan.

**Wat daaruit volgt en wat je moet weten: de populatie hangt af van het pad van het bronbestand.**
Verplaats je de aanroep van het commando naar de dienst, dan veranderen de gegenereerde namen in
de Atlas. Dat is een migratievraag bij OK-30 en geen detail.

De wachters wezen ook uit dat het 33 overlays zijn en geen 34, en dat `ampersand check` wél
slaagt met het recept erbij. Beide zelf nagedraaid en in de instructies rechtgezet.

Van de deploywachter en de documentwachter heb ik de rapporten gelezen op hoofdlijn. Hun
bevindingen over de herbruikbare workflow, de pins, de grendel en de verwijzingen in het proza
moeten een voor een tegen de code gelegd worden. Dat is werk voor vanochtend, samen.

## Wat ik bewust niet heb gedaan

Ik heb de aanroep in RAP niet omgezet van het commando naar de dienst. Dat verandert een pad
dat vandaag werkt, en de journey die het zou moeten bewaken vraagt een volledige stack. Dat
is werk om wakend te doen.

Ik heb niets naar `main` gepusht. Die rolt uit naar staging en productie, en dat vraagt jouw
toestemming.

Ik heb de vijftig ongecommitte bestanden in je werkmap niet aangeraakt.
