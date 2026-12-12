# De gegevens van RAP meenemen naar het model zonder versies

Dit draaiboek is voor wie RAP in productie bijwerkt van de image `ampersand-rap:2025-03-03` (framework v1.18.1)
naar de lijn van `atlas-basis` (framework v3.0.1, compiler v6.1.1).
Die overstap verandert het databaseschema, omdat het concept `ScriptVersion` verdwijnt.
De nieuwe RAP installeert zijn database daarom opnieuw, en daarbij gaat de populatie verloren.
De accounts en scripts van gebruikers gaan mee via een export uit de oude RAP en een import in de nieuwe.

## Wat meegaat en wat niet

Mee gaan de accounts met hun gebruikersnaam, wachtwoord, persoon en rollen,
en de scripts met hun inhoud, indiener, tijdstip, opdracht en het bronbestand van hun laatste versie.
Een account had in de oude RAP meer standaardrollen en heeft er nu één:
dat is `User` als die erbij hoorde, en de andere worden toegestane rollen.

De eerdere versies van een script gaan niet mee, net zo min als sessies,
de administratie van het framework, de uitkomsten van het compileren en de Atlas.
De Atlas en de uitkomsten komen terug zodra een gebruiker zijn script opnieuw compileert.

## De stappen

1. Een account met de rol AccountManager geeft zichzelf in de oude RAP de rol Administrator,
   in het scherm Accounts, en logt opnieuw in.
2. Met dat account in de browser levert `https://<host>/api/v1/admin/exporter/export/all` de hele populatie als JSON.
   Dat bestand is ook de back-up; het blijft bewaard tot de nieuwe RAP in gebruik is.
   Een `mysqldump` van de database ernaast maakt de terugweg volledig.
3. `python3 populatie-zonder-versies.py export.json import.json` zet de populatie om.
   Het script meldt per relatie hoeveel paren meegaan en welke relaties achterblijven.
4. De nieuwe image rolt uit, en de database wordt opnieuw geïnstalleerd
   (`/api/v1/admin/installer?defaultPop=true`).
5. Een account met de rol AccountManager uit de standaardpopulatie geeft zichzelf de rol Administrator,
   en laadt `import.json` in met `POST /api/v1/admin/import` (het scherm Population import van het framework).
   Daarmee krijgen de accounts uit productie hun eigen wachtwoord terug;
   tussen stap 4 en deze stap gelden de wachtwoorden van de standaardpopulatie.

## Hoe het getoetst is

Op 12 december 2026 draaide de image `ampersand-rap:2025-03-03` lokaal met een eigen database.
Drie scripts met vier versies en twee bestanden zijn daarin geladen, waarbij één script twee versies had.
De export, de omzetting en de import in een verse database van `atlas-basis` gaven drie scripts met hun volledige inhoud,
het bronbestand van de laatste versie, en één standaardrol per account.
De acht journeys van `Testing/Puppeteer` slaagden daarna tegen die database.

Niet getoetst zijn het opnieuw compileren van een gemigreerd script,
en het toekennen van de rol Administrator via het scherm: dat gebeurde in de proef met SQL.
De rechten in het model staan het toe (`accAllowedRoles cRUd` in `INTERFACE Account`).

## Valkuil bij het inladen

Twee versies van één script tegelijk inladen in de oude RAP laat de ExecEngine afbreken met "Maximum reruns exceeded".
De regels die versies in een reeks zetten, maken dan elkaars werk ongedaan.
In de nieuwe RAP bestaan die regels niet meer; de import in stap 5 heeft er geen last van.
