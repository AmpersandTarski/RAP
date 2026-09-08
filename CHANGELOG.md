# Changelog

Alle merkbare wijzigingen aan RAP, in de stijl van [Keep a Changelog](https://keepachangelog.com/nl/1.1.0/).
Eén regel per effect dat een gebruiker of beheerder merkt. Interne opschoning, refactors en
tests staan in de commit-berichten en niet hier.

## Nog niet uitgebracht

### Gewijzigd

- De uitgerolde onderdelen heten user-prototype in plaats van student-prototype, omdat RAP
  bedoeld is voor iedereen die een Ampersand-specificatie maakt en niet alleen voor een cursus.
- De vaste, niet-geheime instellingen staan in één bestand dat Kubernetes en Docker Compose
  allebei lezen, zodat een wijziging niet meer op twee plaatsen hoeft.
- Tabbladen in de Atlas zonder inhoud blijven verborgen, zodat zichtbaar is wat een script wél bevat.

### Toegevoegd

- Een regressieharnas dat in oplopende zwaarte controleert of de uitrol, het model, de image
  en de journeys nog kloppen, met een commit-grendel voor de twee goedkoopste toetsen.
- De uitrol naar staging wacht op de journeys, zodat een push naar `main` niet meer uitrolt
  zonder dat er iets gedraaid heeft.
