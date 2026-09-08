# Bij de metingen

`metingen.yml` is een append-only lijst: elke meting voegt één regel toe en wijzigt niets.
Zo is een latere meting tegen een eerdere af te zetten. Zet in `.gitattributes` een
`merge=union` op dit bestand als twee branches er tegelijk aan schrijven.

## De heenweg

Deze meting vraagt de taaldienst om van elk script uit het corpus de populatie te maken, en
telt hoeveel er lukken. Zij dekt de eerste helft van metriek 1. De tweede helft, de weg
terug, sluit pas zodra beide richtingen hetzelfde formaat spreken.

Scripts met `INCLUDE` tellen apart mee. Het endpoint neemt één script aan, dus een verwijzing
naar een buurbestand kan het niet volgen. Dat is geen fout van het script en ook niet van de
dienst, maar een grens van de vorm die vandaag over de lijn gaat.

Het getal `concepten` in de uitvoer per script is de omvang van het metamodel en niet van het
script: de populatie is er een van FormalAmpersand, dus die telling is voor elk script vrijwel
gelijk. Zij zegt dus niets over de grootte van wat er is omgezet.
