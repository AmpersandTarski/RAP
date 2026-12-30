# Waar we staan

*Bijgewerkt 27 december 2026. Eén pagina. Wie meer detail wil, vindt onderaan waar dat staat.*

## Kun je RAP gebruiken?

Ja, op je eigen machine: `docker compose up -d --build`, dan de installer, dan <http://localhost:8088>
([deployment-guide.md](deployment-guide.md)).
Een publieke site is er niet; die bij de OU en bij Ordina zijn er niet meer, en hun configuratie is uit de repository.
Een release zet de image `ampersandtarski/ampersand-rap` op Docker Hub; de eerste op deze basis is v5.0.0.
Sinds 27 december staat dit werk op `main`: de werktak `atlas-basis` is via PR #395 samengevoegd.
De toetsen T0, T1, T3 en T4 waren groen op 13 december, met compiler v6.1.1 in prototype-framework v3.0.1,
en de drie controles van PR #395 waren groen vlak voor de merge.

## Wat kun je nog niet?

Bewerken in de Atlas. Dat is waar dit hele project over gaat, en het bestaat nog niet.
In de Atlas kun je kijken; typen kan alleen in de scripteditor.

De weg terug, van een gewijzigde populatie naar bijgewerkte tekst, bestaat evenmin in RAP.
De compiler biedt haar sinds v6.2.0 aan (`POST /import` van `ampersand serve`);
RAP roept haar nog niet aan (RAP#392).
RAP zet compiler v6.1.1 vast, en die is ouder dan de twin en `/import`.

## Wat er sinds september bij is gekomen

**RAP bouwt op Ampersand 6.**
Het model is op 1 december omgezet naar de syntaxis van Ampersand 6:
interfaces buiten het CONTEXT-blok, met `ON` erbij.
Sinds 2 december staat de werktak op prototype-framework v3.0.1 met compiler v6.1.1,
en de compiler draait in de lokale stack als aparte dienst.
Sinds 12 december staat er geen naam meer tussen dubbele aanhalingstekens:
elke naam is een identifier, en een declaratie houdt haar oude tekst als `LABEL`, zodat de gebruiker dezelfde namen ziet.
Vijftien modelbestanden die RAP niet inlas, zijn weg; zij hadden nog de oude syntaxis.
De compiler gaf eerst 1161 waarschuwingen en nu 21, over oscillatie en een cartesisch product (plan §12).

**De werktak heeft `main` opgenomen.**
Op 9 september liep dat vast, omdat `main` de versiegeschiedenis van scripts al kwijt was en de werktak er nog op leunde.
Op 2 december is `main` alsnog in de werktak opgenomen: een script heeft nu alleen zijn laatste inhoud.

**Er is besloten hoe de Atlas met fouten omgaat** (ontwerpkeuze OK-35, 6 december).
Een architect mag een fout laten staan en ziet haar als rode melding bij het element.
Zo'n fout is de schending van een procesregel, en die houdt geen bewerking tegen.
Alleen een term die niet parseert en een relatienaam die bij meer dan één relatie past, worden bij de invoer geweigerd.

**Er is gemeten welke fouten RAP zelf kan melden.**
Alle typefouten in een term komen uit één functie van de compiler, `term2Expr`, die twaalf soorten fouten geeft.
Van de 136 testscripts die bij `ampersand check` falen,
gaat de eerste fout bij 82 over iets wat als procesregel over FormalAmpersand te schrijven is.
Bij 14 is het een parseerfout, bij 37 hoort de fout bij de digital twin in de compiler, en bij 3 is het nog open.
Eén proefregel werkt van begin tot eind.

## Waar het werk staat

| Plek | Wat erop staat |
| --- | --- |
| `main` op GitHub, map `~/git/RAP` | RAP, met al het werk aan de Atlas als editor sinds de merge van `atlas-basis` op 27 december (PR #395) |
| tag `archief/rest-22-juni-2026` | Werk van 22 juni dat een eigen besluit vraagt (plan §12); geen tak bouwt erop |
| tag `archief/uitrol-ou-ordina` | De laatste stand met de uitrol naar de sites van de OU en Ordina |
| repository Ampersand | De compiler als dienst, de weg terug (`/import`) en de twin, uitgebracht sinds v6.2.0 |

## Wat er openstaat

Het werk gaat verder met RAP#393, het scherm van een relatiedeclaratie, en RAP#392, de weg terug via de compiler.
De vier wachters hebben de merge van 27 december niet gekeurd; het harnas en de controles van GitHub waren daar de poort.
Hun keuring staat nog open.

## Waar je verder leest

- [plan-atlas-als-editor.md](plan-atlas-als-editor.md) is het uitvoeringsplan:
  §1 voor het doel, §10 voor de denklijnen, §12 voor wat er open ligt.
- [onderzoek/Typefouten-en-FormalAmpersand.md](onderzoek/Typefouten-en-FormalAmpersand.md)
  verantwoordt de verdeling van de fouten, met de tabel per script.
- [ontwerp/Ontwerpkeuzes.md](ontwerp/Ontwerpkeuzes.md) bevat de ontwerpkeuzes OK-26 tot en met OK-35.
- [nacht/OCHTENDVERSLAG.md](nacht/OCHTENDVERSLAG.md) en [wachters/](https://github.com/AmpersandTarski/RAP/tree/main/docs/wachters) zijn verslagen van 7 tot 9 september;
  zij beschrijven de stand van toen.
- [architecture-interactive-editor.md](architecture-interactive-editor.md) beschrijft de doel-architectuur van juni (D1 tot en met D25).
  Het register van ontwerpkeuzes heeft die beslissingen overgenomen, en twee ervan lopen achter op de code:
  D25 noemt de transactionele interface lopend werk terwijl zij af is,
  en D19 noemt Monaco toekomstig werk terwijl het framework hem levert.
