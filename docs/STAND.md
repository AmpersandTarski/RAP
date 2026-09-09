# Waar we staan

*Bijgewerkt 9 september 2026. Eén pagina. Wie meer detail wil, vindt onderaan waar dat staat.*

## Kun je RAP gebruiken?

Ja. RAP draait op je eigen machine op http://localhost:8088 en antwoordt. Je schrijft een
script in de editor, drukt op compileren, en ziet het resultaat in de Atlas. Dat werkte
gisteren en het werkt vandaag; er is niets aan veranderd.

Op staging en productie draait de RAP die er stond. Er is sinds 7 september niets uitgerold.

## Wat kun je nog niet?

Bewerken in de Atlas. Dat is waar dit hele project over gaat, en het bestaat nog niet. In de
Atlas kun je kijken; typen kan alleen in de scripteditor.

De weg terug, van een gewijzigde populatie naar bijgewerkte tekst, bestaat evenmin in RAP.
De onderdelen ervan liggen wel klaar, maar ze zijn nog niet aan elkaar geknoopt.

## Wat er sinds 7 september bij is gekomen

Alles hieronder staat naast RAP en niet erin. Zolang de branches niet gemerged zijn, verandert
er niets aan wat draait.

**De compiler kan als dienst draaien.** Dat is het fundament onder het plan, en tot 8 september
wisten we niet of dat zou lukken op de huidige compilerversie. Het lukt. De dienst antwoordt op
vragen over een script, vertaalt een populatie terug naar tekst, en typecheckt een losse term.
Er is een vraag bij gekomen waarmee RAP zijn script kan aanbieden en de populatie terugkrijgt;
van de 200 zelfstandige scripts uit het compilercorpus lukken er 197.

**Er staat gereedschap dat controleert of een wijziging RAP stukmaakt**, voordat je haar
vastlegt. En de uitrol naar staging wacht voortaan op die controle, wat eerder niet zo was.

**Er staat opgeschreven wat we besloten hebben en waarom**, in registers die RAP niet had:
projectinstructies, een changelog en een ontwerpkeuzenregister.

## Waar dat staat

| Branch | Repository | Wat erop staat |
| --- | --- | --- |
| `main` | RAP | Wat draait, plus twee opgeruimde dingen van 8 september |
| `feature/interactive-editor` | RAP | Het plan, de verslagen en de v2-lijn |
| `guardrails-v2` | RAP | Het gereedschap, de registers, de versiepins |
| `daemon-split` | Ampersand | De compiler als dienst |

## Wat de eerstvolgende stap is

`main` en de werkbranch zijn uit elkaar gelopen. Op `main` is de versiegeschiedenis van scripts
weggehaald; de werkbranch leunt daar nog overal op, in het model, in de interfaces en op
achtentwintig plaatsen in de PHP. Die twee samenvoegen is een verbouwing van ongeveer een dag
en geen conflictje. Zolang dat niet gebeurd is, zeggen de registers en de code op dezelfde
branch verschillende dingen.

Daarna is de eerste zichtbare stap dat RAP zijn script aan de dienst aanbiedt in plaats van de
compiler zelf aan te roepen. Daar hangt één vraag aan: de populatie bevat het pad van het
bronbestand, dus de gegenereerde namen in de Atlas veranderen bij die overstap.

## Waar je verder leest

Begin hier, en ga pas dieper als je een vraag hebt die deze pagina niet beantwoordt.

- [plan-atlas-als-editor.md](plan-atlas-als-editor.md) is het uitvoeringsplan: wat we gaan
  bouwen, in welke volgorde, met welke maat we vooruitgang meten, en welke drie vragen nog
  openstaan. Lang, dus lees §1 voor het doel, §10 voor de volgorde en §12 voor wat er open ligt.
- [nacht/OCHTENDVERSLAG.md](nacht/OCHTENDVERSLAG.md) beschrijft wat er in de nacht van 8 op 9
  september is gedaan en wat daaruit kwam, inclusief drie fouten die de wachters vonden.
- [architecture-interactive-editor.md](architecture-interactive-editor.md) beschrijft de
  doel-architectuur en draagt het beslissingenlog D1 tot en met D25 uit juni. **Dit is niet de
  plek om te lezen waar we staan**: het beschrijft waar we heen willen, en twee van de
  beslissingen lopen achter op de code. D25 noemt de transactionele interface als lopend werk
  terwijl zij af is, en D19 zet Monaco als toekomstig werk neer terwijl het framework hem
  levert.
- De vier wachterrapporten in [wachters/](wachters/) bevatten wat er nagemeten is en wat er nog
  open staat.
