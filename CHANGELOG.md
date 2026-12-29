# Changelog

Alle merkbare wijzigingen aan RAP, in de stijl van [Keep a Changelog](https://keepachangelog.com/nl/1.1.0/).
Eén regel per effect dat een gebruiker of beheerder merkt. Interne opschoning, refactors en
tests staan in de commit-berichten en niet hier.

## [Onuitgebracht]

### Gewijzigd

- RAP draait op prototype-framework v3.4.0 met Ampersand-compiler v6.10.1.
  De compilerdienst bewaart een script daarmee als digital twin, waarin ook een script
  met typefouten te bewerken is.
- De Atlas legt van relaties, conceptdefinities, specialisaties, patterns en purposes vast
  waar zij in het script staan, met een sorteersleutel die de volgorde van het script geeft.

## [5.0.0] — 2026-12-13

### Gewijzigd

- RAP draait op prototype-framework v3.3.7 met Ampersand-compiler v6.7.4, en heeft daarmee
  de generieke Angular-frontend in plaats van de eigen schermen in AngularJS.
- Wie een script compileert, krijgt geen waarschuwingen meer over de regels van FormalAmpersand,
  het metamodel waarmee RAP de Atlas vult, maar alleen meldingen over het eigen script.
- RAP aanvaardt scripts in de syntaxis van Ampersand 6: een interface staat buiten het
  CONTEXT-blok met `ON <context>`, en een naam staat niet tussen dubbele aanhalingstekens.
- Een script heeft alleen zijn laatste inhoud; de versiegeschiedenis van een script is vervallen.
- De compiler draait naast RAP als eigen dienst (`ampersand-daemon`), die RAP intern aanroept.
- Een release zet de image `ampersandtarski/ampersand-rap` op Docker Hub onder het versienummer
  en onder `latest`. Een push naar `main` rolt niets meer uit.
- De uitgerolde onderdelen heten user-prototype in plaats van student-prototype, omdat RAP
  bedoeld is voor iedereen die een Ampersand-specificatie maakt en niet alleen voor een cursus.
- De vaste, niet-geheime instellingen staan in één bestand dat Kubernetes en Docker Compose
  allebei lezen, zodat een wijziging niet meer op twee plaatsen hoeft.
- Tabbladen in de Atlas zonder inhoud blijven verborgen, zodat zichtbaar is wat een script wél bevat.

### Toegevoegd

- Een regressieharnas dat in oplopende zwaarte controleert of de manifesten, het model, de image
  en de journeys nog kloppen, met een commit-grendel voor de twee goedkoopste toetsen.
- De journeys draaien bij elke pull request en vóór elke release.

### Verwijderd

- De uitrol naar de sites van de OU en Ordina, met hun Kubernetes-overlays, Azure-scripts,
  serverstack en OAuth-instellingen; die sites bestaan niet meer. De tag
  `archief/uitrol-ou-ordina` bewaart de laatste stand.
- De belastingtoetsen van Gatling en de toets van RobotFramework, die op de live site van de OU draaiden.
