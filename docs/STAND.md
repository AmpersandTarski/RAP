# Waar we staan

*Bijgewerkt 12 december 2026. Eén pagina. Wie meer detail wil, vindt onderaan waar dat staat.*

## Kun je RAP gebruiken?

Ja, de RAP op staging en productie. Daar draait wat op `main` staat, op prototype-framework v1.18.1.
Er is sinds september niets uitgerold; GitHub toont geen run van de RAP-pipeline.

Op je eigen machine draait RAP vandaag niet.
De lokale stack van de werktak `atlas-basis` start wel:
op 2 december waren de toetsen T0, T1, T3 en T4 groen op een verse stack (commit `9a44a1b`).
Op 12 december bouwde het model nog steeds (T1, exit 0), met compiler v6.1.1 en met v6.7.0.

## Wat kun je nog niet?

Bewerken in de Atlas. Dat is waar dit hele project over gaat, en het bestaat nog niet.
In de Atlas kun je kijken; typen kan alleen in de scripteditor.

De weg terug, van een gewijzigde populatie naar bijgewerkte tekst, bestaat evenmin in RAP.
De compiler biedt haar sinds v6.2.0 aan (`POST /import` van `ampersand serve`);
RAP roept haar nog niet aan (RAP#392).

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

**De samenvoeging met `main` is gedaan.**
Op 9 september liep zij vast, omdat `main` de versiegeschiedenis van scripts al kwijt was en de werktak er nog op leunde.
Op 2 december is zij alsnog gedaan: een script heeft nu alleen zijn laatste inhoud.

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
| `main` op GitHub, map `~/git/RAP` | Wat draait, plus de lessen over de Atlas in `Lessen.md` (8 december) |
| `atlas-basis` op GitHub, map `~/git/RAP-atlas-basis` | Al het werk aan de Atlas als editor; de vroegere takken `feature/interactive-editor`, `guardrails-v2` en `atlas-editor-v6` zitten erin |
| tag `archief/rest-22-juni-2026` | Werk van 22 juni dat een eigen besluit vraagt (plan §12); geen tak bouwt erop |
| repository Ampersand | De compiler als dienst, de weg terug (`/import`) en de twin, uitgebracht sinds v6.2.0 |

## Wat er openstaat

Stef koos op 12 december om eerst `atlas-basis` naar `main` te brengen en uit te rollen.
De syntaxis is af, en de route die de gegevens van productie meeneemt, is lokaal getoetst:
een export uit de oude RAP, een omzetting en een import in de nieuwe (`deployment/migratie/LEESMIJ.md`).
Wat nog moet, is de keuring door de wachters, de merge, en de uitvoering op productie door iemand met toegang tot het cluster (plan §13).
Daarna gaat het werk verder met RAP#393, het scherm van een relatiedeclaratie, en RAP#392, de weg terug via de compiler.

## Waar je verder leest

- [plan-atlas-als-editor.md](plan-atlas-als-editor.md) is het uitvoeringsplan:
  §1 voor het doel, §10 voor de denklijnen, §12 voor wat er open ligt.
- [onderzoek/Typefouten-en-FormalAmpersand.md](onderzoek/Typefouten-en-FormalAmpersand.md)
  verantwoordt de verdeling van de fouten, met de tabel per script.
- [ontwerp/Ontwerpkeuzes.md](ontwerp/Ontwerpkeuzes.md) bevat de ontwerpkeuzes OK-26 tot en met OK-35.
- [nacht/OCHTENDVERSLAG.md](nacht/OCHTENDVERSLAG.md) en [wachters/](wachters/) zijn verslagen van 7 tot 9 september;
  zij beschrijven de stand van toen.
- [architecture-interactive-editor.md](architecture-interactive-editor.md) beschrijft de doel-architectuur van juni (D1 tot en met D25).
  Het register van ontwerpkeuzes heeft die beslissingen overgenomen, en twee ervan lopen achter op de code:
  D25 noemt de transactionele interface lopend werk terwijl zij af is,
  en D19 noemt Monaco toekomstig werk terwijl het framework hem levert.
