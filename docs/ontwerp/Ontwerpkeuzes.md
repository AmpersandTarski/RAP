# Ontwerpkeuzes van RAP

Dit register houdt de actuele ontwerpkeuzes bij, elk met de overwegingen die eraan ten
grondslag liggen. Het toont de stand van nu; de geschiedenis zit in git.

De oudere beslissingen D1 tot en met D25 staan nog als tabel in
[architecture-interactive-editor.md](../architecture-interactive-editor.md). Ze zijn hier
nog niet naartoe gehaald omdat die tabel de overwegingen al draagt en het overzetten vorm
toevoegt en geen kennis. Wel is inmiddels gebleken dat die tabel op twee punten achterloopt
op de code, dus bij het overzetten hoort een controle tegen de code. Dat staat als
work-item in het plan.

Nummers zijn stabiel: eenmaal toegekend blijft een nummer aan dezelfde keuze hangen, ook
als die keuze vervalt.

## De verhouding tussen RAP en de compiler

**De vertaling tussen tekst en populatie ligt bij de diensten, en de RAP-image draagt geen compiler.**
*OK-30 · geldig · 2026-09-08 · herkomst: Stef, gesprek van 8 september*

RAP biedt zijn script aan de taaldienst aan en krijgt de populatie terug, die het in zijn
eigen database laadt. Het bakken van een prototype loopt langs dezelfde weg: RAP stuurt de
getypeerde populatie en de voortbrengingsdienst levert het image en de overige artefacten.
In de image van RAP zit geen compiler.

*Overwegingen:*

1. Het doel is één plek te hebben waar de betekenis van een Ampersand-script wordt bepaald,
   zodat een wijziging in de compiler niet op twee plaatsen hoeft te landen.
2. De omzetting is werk voor een specialist. De compiler kan meer dan een script omzetten
   in een prototype, en die kunde komt beschikbaar zodra hij als dienst bereikbaar is.
3. Het alternatief was de compiler als programma in de RAP-image houden, zoals vandaag via
   `COPY --from=compiler` in `Dockerfile.v2`. Dan staan er twee compilerversies naast
   elkaar, en ligt de vertaling op een plek waar zij niet thuishoort.

*Impact op de specificatie:* de ExecEngine-functies die vandaag een commando aanroepen,
roepen straks een dienst aan; de modelrelaties eromheen blijven gelijk.

*Impact in productie:* de `COPY --from=compiler` in het bouwbestand vervalt, er is nog één
pin voor de compiler, en de diensten komen als eigen containers in de stack.

**De compiler staat als twee diensten naast RAP.**
*OK-31 · geldig · 2026-09-08 · herkomst: Stef, gesprek van 8 september*

De taaldienst parseert, typecheckt en hertaalt, en houdt per script het getypeerde model in
geheugen als twin van de populatie. De voortbrengingsdienst bakt het prototype-image en
genereert de overige artefacten, en houdt niets vast. Elke boodschap tussen beide draagt de
compilerversie, en een dienst weigert bij een verschil.

*Overwegingen:*

1. Het doel is de dienst waar de editor op wacht snel en onbevoegd te houden.
2. De twee vragen verschillen in alles wat een dienstgrens rechtvaardigt: de een wordt bij
   elke opslag bevraagd en heeft niets buiten haar geheugen nodig, de ander draait op een
   knop, mag minuten duren en heeft toegang tot Docker of Kubernetes nodig.
3. Het alternatief was één dienst met beide taken. Dan draagt de dienst in de interactieve
   weg bevoegdheden die zij nooit gebruikt, en houdt een trage bouw de terugkoppeling op.
4. Omdat de getypeerde populatie over de lijn gaat, verschuift de betekenis stilletjes bij
   een versieverschil. Daarom draagt elke boodschap de versie.

*Impact op de specificatie:* geen; dit is een keuze over de omgeving en niet over het model.

*Impact in productie:* twee containers in plaats van één, elk met een eigen pin, en alleen
de voortbrengingsdienst met toegang tot de uitrolmiddelen.

**Beide diensten zijn in Haskell geschreven, en daar liggen de verschillen tussen FormalAmpersand en de A-structuur glad.**
*OK-32 · geldig · 2026-09-08 · herkomst: Stef, gesprek van 8 september*

Wat tussen RAP en de diensten over de lijn gaat, is altijd de A-structuur: de getypeerde
vorm, waarin elke term zijn signatuur draagt en elke relatie in een term aan haar declaratie
gebonden is. FormalAmpersand weerspiegelt die vorm, met kleine verschillen, en die
verschillen worden aan de kant van de diensten opgelost.

*Overwegingen:*

1. Het doel is dat de PHP-laag van RAP een lader blijft die niets van de compilerstructuur
   hoeft te weten.
2. Dat de populatie de A-structuur draagt, is na te gaan in de meatgrinder: die levert
   `bind` voor de binding van een relatie en `sign` voor de signatuur van een term.
3. De verschillen zijn echt. Het model kent nog een concept `Epsilon` dat de compiler sinds
   januari 2026 niet meer heeft.
4. Het alternatief was het gladstrijken aan de RAP-kant. Dan verhuist kennis van de
   compilerstructuur naar PHP en loopt zij bij elke compilerwijziging achter.

*Impact op de specificatie:* het deel van FormalAmpersand dat RAP overneemt, volgt de
A-structuur; wat daar niet op af te beelden is, gaat niet over de lijn.

*Impact in productie:* de diensten delen één taal en één bouwstraat.

## De verhouding tussen tekst en populatie

**Eén twin per script, en de RAP-context ís de compilercontext.**
*OK-26 · geldig · 2026-09-07 · herkomst: D11*

Een architect bewerkt in de Atlas één context, die van het geopende script, en de taaldienst
houdt daar één twin voor bij.

*Overwegingen:*

1. Het doel is de eenvoud te bewaren zolang de compiler één context per keer compileert.
2. FormalAmpersand staat meerdere contexten per populatie toe, maar die vrijheid gebruiken
   vraagt compilerwerk dat vandaag geen doel dient.
3. Het alternatief was contexten in RAP vrij te laten en de compiler per fragment aan te
   roepen. Zodra Ampersand modulair compileert, vervalt deze beperking via een nieuwe keuze.

*Impact op de specificatie:* de relatie tussen script en context blijft enkelvoudig.

*Impact in productie:* de taaldienst houdt één twin per geopend script in geheugen.

**De autoriteit ligt bij de populatie zodra een Atlas-bewerking is opgeslagen; de tekst is dan een gegenereerde weergave.**
*OK-27 · geldig · 2026-09-07 · herkomst: D24*

Wie in de editor typt, maakt de tekst gezaghebbend tot de volgende compile. Wie in de Atlas
opslaat, maakt de populatie gezaghebbend en laat de taaldienst de tekst bijwerken. Beide
schrijven naar hetzelfde script, en elke wijziging komt als gebeurtenis in de log van OK-34.

*Overwegingen:*

1. Het doel is dat een wijziging in de ene vorm nooit een wijziging in de andere overschrijft.
2. Deze keuze zegt wie er wint, niet hoe de bijgewerkte tekst eruitziet. Dat tweede regelt OK-33.
3. Het alternatief was gelijktijdige tweerichtingssynchronisatie op tekstniveau. Dat vraagt
   een bidirectionele hertaler in de compiler en blijft de opvolger.

*Impact op de specificatie:* het script draagt naast zijn inhoud de laatst voortgebrachte tekst.

*Impact in productie:* een bewerking in de Atlas leidt tot een nieuwe tekst zonder dat de
gebruiker daarvoor iets hoeft te doen.

**In de Atlas mag een fout blijven staan: wat FormalAmpersand kan signaleren, is in RAP een procesregel, de digital twin meldt de rest, en de architect lost elke fout op wanneer hij wil; alleen een term die niet parseert, komt de Atlas niet in.**
*OK-35 · geldig · 2026-12-06 · herkomst: Stef, 30 november, 3 en 6 december 2026; RAP#393, RAP#392, Ampersand#1781*

Elke fout die de compiler signaleert en die FormalAmpersand zelf kan detecteren, staat in het
model van RAP als procesregel, en de architect onderhoudt haar. De fouten die FormalAmpersand niet
kan signaleren, meldt de digital twin van het script in de taaldienst (Ampersand#1781). Zo krijgt
de architect alle fouten. Een bewerking in de Atlas wordt altijd opgeslagen. Een schending van een
procesregel en een melding van de twin staan allebei als rode melding bij het element waar zij
over gaan, en geen van beide houdt een bewerking tegen. De populatie van RAP kan dus een
specificatie bevatten die niet compileert; de meldingen zeggen precies wat er nog aan ontbreekt.
De parseerfout is de uitzondering. Typt de architect een term als tekst, dan parseert de parser
van termen haar in de transactie van de bewerking, bindt hij elke relatienaam aan precies één
relatie, en slaat de Atlas alleen een term op die zo als boom geparseerd is. Dat de tekst van een term parseert, is dus een invariant: bij een parseerfout
rolt de transactie terug en staat de melding bij het veld. Kiest de architect de delen van een
term in de interface uit lijsten, dan is er niets te parseren.

*Overwegingen:*

1. Het doel is dat een architect zonder kennis van ADL ziet wat er mis is, bij het element
   waarin hij het deed, terwijl hij zelf bepaalt wanneer hij het herstelt. Een specificatie in
   wording is vaak tijdelijk inconsistent: wie een relatie toevoegt op een concept dat er nog
   niet is, of een regel schrijft voor de relaties die hij erna declareert, maakt onderweg een
   fout die hij later vanzelf oplost.
2. Een eis die tijdelijk geschonden mag zijn, noemen we in Ampersand een procesregel. Dat is
   precies de status die een fout in een specificatie in wording heeft; een invariant zou elke
   bewerking weigeren die haar schendt en de architect halverwege laten vastlopen.
3. Een eerdere versie van deze keuze (3 december 2026) liet alleen toe wat de compiler
   aanvaardde, met een melding bij het veld in een dry-run en Opslaan pas bij een typecorrecte
   context. Stef wees haar op 6 december 2026 af: de Atlas moet fouten kunnen bevatten, anders
   kan hij geen fouten melden, en de architect moet een fout kunnen laten staan.
4. Zoveel mogelijk fouten komen uit FormalAmpersand, om de twin te ontlasten (Stef, 6 december
   2026). RAP berekent de schendingen van zijn procesregels zelf, na elke bewerking, op zijn
   eigen populatie. Een typecheck van een heel script door de taaldienst kost 60 tot 450 ms
   (Apple M4 Pro, vier scripts van 324 tot 1280 regels); elke fout die een procesregel wordt,
   haalt werk weg uit die rondgang.
5. Welke fouten FormalAmpersand kan detecteren, staat per foutsoort van de compiler in
   `docs/onderzoek/Typefouten-en-FormalAmpersand.md`. Een fout kan alleen een procesregel worden
   als de populatie van de Atlas de relaties bevat waarover de fout gaat, en als iemand die
   relaties na een bewerking bijwerkt. Elke fout van `term2Expr`, de functie van de compiler
   die een term typeert, wordt een procesregel (Stef, 6 december 2026); de twaalf soorten staan
   in dat verslag. De uitzondering is een dubbelzinnige relatienaam: een verwijzing in de boom
   wijst altijd naar één relatie, en de taaldienst bindt de naam bij de invoer, in dezelfde
   transactie als het parsen. Past de naam bij meer relaties, dan wordt de bewerking geweigerd en
   typt de architect de signatuur erbij. Het afgewezen alternatief bewaarde alleen de naam, met
   een procesregel voor elke naam met meer kandidaten; die regel zou ook termen melden die de
   compiler via de typen oplost.
6. Een tekst die niet parseert, heeft geen boom, en over een term zonder boom kan geen
   procesregel iets zeggen. Daarom houdt de parseerfout als enige een bewerking tegen (Stef,
   6 december 2026). Zo staat elke term in de Atlas als boom, hoe de interface haar ook
   invoert. Een onbekende naam of een typefout in een term die wel parseert, blijft een
   procesregel.

*Impact op de specificatie:* het model van RAP krijgt een procesregel per fout van de compiler
die in relatiealgebra over FormalAmpersand uit te drukken is. De rol van de architect onderhoudt
haar, en zij is gerelativeerd naar één context, zodat de schendingen in het ene script niet in de
Atlas van een ander verschijnen. De meldingen van de twin komen als populatie binnen (OK-28) en
staan naast de schendingen bij het element. Een veld waarin de architect een term als tekst
typt, roept binnen de transactie de parser van de taaldienst aan, en een invariant eist dat de
term daarna een boom heeft.

*Impact in productie:* een bewerking in de Atlas kost RAP één transactie met de evaluatie van de
procesregels die zij raakt, en een rondgang langs de twin voor de fouten die geen procesregel
zijn. Hoe meer fouten procesregel worden, hoe lichter die rondgang.

**Het script draagt naast de tekst van de gebruiker de laatst voortgebrachte tekst, en die dient als grondslag bij een samenvoeging.**
*OK-33 · geldig · 2026-09-08 · herkomst: vraagstuk 1 in het plan, literatuurvraag L1*

Bij elk script staat naast de tekst van de gebruiker ook de tekst zoals de taaldienst haar de
vorige keer voortbracht. Wijzigt de populatie, dan zijn er drie versies om samen te voegen: de
bewaarde generatie als grondslag, de nieuwe generatie als de ene tak, en de tekst van de
gebruiker als de andere. Wat in beide takken gelijk bleef, houdt de vorm die de gebruiker
eraan gaf. Bij een botsing blijft de tekst van de gebruiker staan en verschijnt een melding.

*Overwegingen:*

1. Het doel is dat een architect niet met verspringende opmaak wordt geconfronteerd, want
   dat treft iedereen bij elke bewerking, ook wie de tekst alleen leest.
2. De maat die daarbij hoort, wordt hiermee gehaald zonder één regel compilercode: wijzigt
   er niets aan de populatie, dan is de nieuwe generatie gelijk aan de grondslag en levert de
   samenvoeging de tekst van de gebruiker teken voor teken onveranderd terug.
3. Opmaak in de populatie opnemen is afgewezen, omdat opmaak dan deel wordt van de
   specificatie en twee scripts met dezelfde betekenis gaan verschillen.
4. Bereiken per element bijhouden is afgewezen voor nu, omdat het begin- en eindposities
   vraagt en de compiler vandaag alleen een punt per element kent.
5. Bidirectioneel hertalen blijft de opvolger. De bewaarde generatie is dan al het
   complement dat een symmetrische lens vraagt.
6. Een samenvoeging per regel, met `diff3`, haalt het doel niet. Op 2 december 2026 is gemeten
   dat de tekst van de gebruiker en de tekst die de compiler voortbrengt vrijwel geen regel
   gemeen hebben, zodat één relatie die er in de Atlas bijkwam, botste over het hele script van
   zes regels. De samenvoeging werkt daarom per element: per relatie, regel of concept.

*Impact op de specificatie:* een tweede tekstrelatie bij het script, voor de laatst
voortgebrachte versie.

*Impact in productie:* de samenvoeging draait in RAP en niet in de compiler, en een botsing
levert een melding op in plaats van verlies.

**In RAP's eigen database staat van elke opgeslagen bewerking een gebeurtenis.**
*OK-34 · geldig · 2026-09-08 · herkomst: vraagstuk 2 in het plan, besluit van Stef over ScriptVersion*

Bij elke opgeslagen bewerking hoort een gebeurtenis in de populatie van RAP: welke paren erbij
kwamen, welke verdwenen, in welk script, door wie en wanneer. Ongedaan maken is het
omkeren van de laatste gebeurtenis.

*Overwegingen:*

1. Het doel is ongedaan maken mogelijk te maken zonder dat het beslag op de database
   meegroeit met het aantal bewerkingen, zoals bij een volledige kopie per compile gebeurde.
2. De log leeft in RAP's eigen database, zodat er geen onderdeel bij komt en de invarianten
   van RAP over de log kunnen spreken.
3. De korrel is de bewerking op de populatie en niet het bestand, omdat een gebruiker in
   bewerkingen denkt en omdat dezelfde delta al gebruikt wordt door het onderzoek naar
   incrementeel evalueren.
4. Een lichtgewicht broker is afgewezen omdat de log dan buiten het model staat. Git is
   afgewezen omdat het de tekst weer leidend maakt en daarmee het opmaakvraagstuk binnenhaalt.

*Impact op de specificatie:* een concept voor de gebeurtenis, met relaties naar het script,
de gebruiker, het tijdstip en de toegevoegde en verwijderde paren.

*Impact in productie:* de opslag groeit met het aantal bewerkingen en niet met de omvang van
het model; het opschonen is een eigen besluit zodra de eerste metingen er zijn.

## Terugkoppeling en meten

**Compilerfouten komen als populatie de Atlas binnen, niet als tekst in een logvenster.**
*OK-28 · geldig · 2026-09-07 · herkomst: het plan, denklijn 2*

De taaldienst geeft haar oordeel als gestructureerde berichten met bestand, regel, kolom,
ernst en tekst. RAP bewaart die als atomen van een concept voor meldingen, gekoppeld aan het
script en waar mogelijk aan het element waar de fout over gaat.

*Overwegingen:*

1. Het doel is dat een typefout naast de relatie verschijnt waar hij bij hoort, net zoals een
   schending van een regel dat doet.
2. Daarmee wordt het vervangen van compilerchecks door procesregels geleidelijk: elke check
   die een regel wordt, verdwijnt uit het meldingenpad zonder dat de gebruiker het merkt.
3. Het alternatief was de uitvoer van de compiler als tekst tonen. Dan moet de gebruiker zelf
   de brug slaan tussen een regelnummer en het element dat hij bewerkt.
4. Sinds OK-35 is elke fout die in relatiealgebra over FormalAmpersand uit te drukken is, een
   procesregel, en staat haar schending bij het element. Het concept voor meldingen bevat dus
   het oordeel van de digital twin over wat nog geen procesregel is, en ook dat oordeel staat
   bij het element en houdt geen bewerking tegen.

*Impact op de specificatie:* een concept voor meldingen met relaties naar het script en naar
het element.

*Impact in productie:* het framework biedt al een aanknopingspunt om vanuit een melding de
cursor in de editor te zetten, dus de tekstkant hoeft niet gebouwd te worden.

**De round-trip-maat vergelijkt gecompileerde specificaties en geen tekst.**
*OK-29 · geldig · 2026-09-07 · herkomst: het plan, par. 4*

Twee scripts die verschillen in witruimte, volgorde en commentaar zijn dezelfde specificatie.
De maat vergelijkt daarom de gecompileerde vorm op de bewerkbare elementen, met
genormaliseerde termen.

*Overwegingen:*

1. Het doel is een maat die stijgt wanneer de vertaling beter wordt en niet wanneer de opmaak
   toevallig gelijk uitvalt.
2. Deze maat ziet het opmaakvraagstuk niet, en dat hoort zo. Daarvoor is de onveranderde rondgang de
   maat: een script dat de Atlas in en uit gaat zonder wijziging komt er teken voor teken
   identiek uit.
3. Het alternatief was tekst met tekst vergelijken. Dan meet je opmaak en niet betekenis.

*Impact op de specificatie:* geen; dit is een keuze over meten.

*Impact in productie:* geen; de maat draait in het harnas en niet in het draaiende systeem.

## Nog te besluiten

**Welke commando's krijgt een compiler die delen vertaalt?**
*open · 2026-09-08 · herkomst: vraagstuk 3 in het plan, vraag V2 van Stef*

De compiler kent één maat: geef hem een script en hij levert een prototype, een document of
een populatie. Zodra hij losse termen, losse interfaces en losse patterns vertaalt, past die
maat niet meer. Vier assen bepalen het antwoord: de eenheid van vertaling, de herkomst van de
context bij een deel, wat een deelvertaling oplevert, en of de commandoregel de eerste vorm
blijft of een schil om de dienst wordt. Het vraagstuk hoort bij denklijn 6 en raakt denklijn 2.
