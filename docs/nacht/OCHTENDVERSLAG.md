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

**De taaldienst bouwt op de gepinde compiler.** Dit was de enige echte onbekende die
overbleef. De oude branch liep honderdzesenzestig commits achter maar had zelf maar twee
commits, dus overzetten was beter dan rebasen. Eén conflict, over een lijst databestanden,
opgelost in het voordeel van de hoofdlijn. Daarna zelf gedraaid en alle endpoints bevraagd:
gezondheid, controle van een script, hertaling van een populatie naar tekst, en het
typecheckern van een losse term. Alle vier antwoordden zoals verwacht.

**De heenweg werkt nu als dienst.** Voor OK-30 miste er een endpoint dat een script aanneemt
en de populatie teruggeeft. Dat heb ik toegevoegd, met hergebruik van dezelfde functies die
het commando gebruikt, zodat er geen tweede plek is waar de omzetting gedefinieerd staat. De
guardrail bij een verhuizing is gelijkheid, en die is gehaald: het antwoord van de dienst is
teken voor teken gelijk aan wat het commando in een bestand schrijft.

**Twee grenzen die ik erbij noteer.** Het endpoint neemt één script aan, dus een script met
`INCLUDE` werkt niet. Voor scripts van gebruikers is dat goed, want die typen één bestand.
Voor RAP's eigen model, dat uit meerdere bestanden bestaat, is het te weinig. En een script
van zevenhonderd regels kost ongeveer zeven seconden; dat is prima voor een knop en te traag
voor iets dat bij elke opslag draait.

## Wat ik heb gebouwd

**Het harnas.** `Testing/run-all.sh` draait de trappen in oplopende zwaarte en stopt bij de
eerste rode. Twee dingen moest het zelf oplossen. Een verse worktree draagt de gitignorede
secretbestanden niet, dus leent het harnas de voorbeelden en ruimt ze op. En de modeltoets
draait het bouwcommando en niet `ampersand check`, omdat dat laatste PrototypeContext niet
laadt en dan een fout meldt op een model dat prima bouwt.

**De commit-grendel.** `.githooks/pre-commit` draait de twee goedkoopste toetsen op wat de
commit raakt, en weigert een lokaal gebouwde image buiten een spike-branch.

**Het gat in de pijplijn gedicht.** De bestaande toetsen hingen aan een pull request, de
uitrol aan een push naar `main`. De journeys draaien nu als herbruikbare workflow, en de
uitrol naar staging wacht erop.

**De registers.** RAP heeft nu projectinstructies, een changelog en een ontwerpkeuzenregister
met de negen keuzes van dit plan in de vaste mal.

**De pins.** Het bouwbestand voor v2 wees naar images die in juni lokaal gebouwd waren; het
wijst nu naar de gepubliceerde versies uit aanname A2.

## De twee besluiten die ik voor je genomen heb

Je zei zelf te kiezen, dus dat heb ik gedaan. Beide staan met hun overwegingen en de
afgewezen alternatieven in het register.

**De opmaak.** Geen van de zes richtingen uit het plan, maar een zevende. RAP bewaart naast
de tekst van de gebruiker ook de tekst zoals de dienst haar de vorige keer voortbracht, en
voegt bij een wijziging drie versies samen met die bewaarde generatie als grondslag. Wijzigt
er niets aan de populatie, dan komt de tekst van de gebruiker er teken voor teken
onveranderd uit. Dat haalt de maat die het vraagstuk vroeg, zonder een regel compilercode.

**De wijzigingslog.** De gebeurtenissen leven in RAP's eigen database, met de bewerking op de
populatie als korrel. Zo komt er geen onderdeel bij, kunnen de invarianten over de log
spreken, en valt de korrel samen met de delta die het onderzoek naar incrementeel evalueren
al gebruikt.

## Wat ik bewust niet heb gedaan

Ik heb de aanroep in RAP niet omgezet van het commando naar de dienst. Dat verandert een pad
dat vandaag werkt, en de journey die het zou moeten bewaken vraagt een volledige stack. Dat
is werk om wakend te doen.

Ik heb niets naar `main` gepusht. Die rolt uit naar staging en productie, en dat vraagt jouw
toestemming.

Ik heb de vijftig ongecommitte bestanden in je werkmap niet aangeraakt.
