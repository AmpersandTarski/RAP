# Investigative Report: Atlas als editor — literatuur bij het plan

*7 september 2026. Hoort bij [docs/plan-atlas-als-editor.md](../docs/plan-atlas-als-editor.md), §11. De spreadsheet `literature_search.csv` draagt per publicatie de betrouwbaarheidsscore, de reden van relevantie en het bewijs; `worklist.md` noemt de 37 titels die via de OU-bibliotheek nog als volledige tekst binnen moeten komen. Van 17 publicaties staat een open-access-kopie in `copies/`.*

Het plan neemt vier keuzes waarvan aannemelijk is dat onderzoekers ze al hebben doordacht, en stelt een vijfde vraag over de iteratielus. Per vraag staat hieronder eerst wat de literatuur zegt, met de afwegingen naast elkaar, en pas daarna welke keuze het plan daaruit haalt. De score achter een sleutel is de betrouwbaarheid uit de spreadsheet (1–10).

## Vraag 1 · Tekst en populatie in twee richtingen consistent houden

*Keuze in het plan:* OK-27 (autoriteit per bewerkingsmoment; de tekst is na een Atlas-edit een gegenereerde view) en OK-29 (de round-trip-maat vergelijkt FSpecs, geen tekst).

### Wat de literatuur zegt

Het probleem heeft een naam en een theorie: **bidirectionele transformaties** (BX). Drie gemeenschappen werken eraan, elk met eigen begrippen, en het overzichtsartikel van Czarnecki e.a. brengt ze bijeen [@Czarnecki2009BXCrossDiscipline, 7]. Uit de programmeertalen komen de **lenzen** van Foster e.a. [@Foster2007Lenses, 9]: een paar functies *get* (van bron naar zicht) en *put* (een gewijzigd zicht terug in de bron) met twee wetten. *GetPut* zegt dat een ongewijzigd zicht de bron ongemoeid laat; *PutGet* zegt dat wat je terugschrijft er bij de volgende *get* weer precies zo uitkomt. Metriek 1 van het plan is de *PutGet*-wet op de bewerkbare elementen. Stevens formuleert voor modeltransformaties dezelfde eisen als *correctness* en *hippocraticness* [@Stevens2008QVTSemantics, 8]; het laatste betekent dat een transformatie die twee al consistente vormen aantreft, niets verandert.

Twee verfijningen raken het plan direct. Ten eerste de **symmetrische lens** [@Hofmann2011SymmetricLenses, 8]: als beide kanten informatie dragen die de andere mist, zoals commentaar en opmaak in de tekst en niets vergelijkbaars in de populatie, dan heeft de lens een *complement* nodig waarin die privé-informatie bewaard blijft. Zonder complement gaat zij bij elke rondgang verloren. Ten tweede **delta-lenzen** en **edit-lenzen** [@Diskin2011DeltaLenses, 7; @Hofmann2012EditLenses, 8]: een transformatie die alleen toestanden ziet, kan niet weten of een concept hernoemd is of verwijderd en opnieuw aangemaakt. Wie de *wijziging* doorgeeft in plaats van de nieuwe toestand, behoudt de identiteit van elementen. De event-laag "T1-edit → T3" uit D24 is een delta-benadering; een export van de hele populatie is een toestandsbenadering.

Uit de modelleerwereld komen **triple graph grammars** [@Schuerr1995TGG, 7]: één declaratieve regelset waaruit de heenweg, de terugweg en de consistentiecheck alle drie worden afgeleid. Giese en Wagner laten zien dat die aanpak incrementeel kan, met kosten die de wijziging volgen in plaats van de modelgrootte [@Giese2008IncrementalSync, 8]. Ampersand heeft nu twee losse programma's voor de twee richtingen (de meatgrinder en `AtlasImport.hs`); de TGG-literatuur laat zien wat één bron zou opleveren, en ook wat het kost. De benchmark van Anjorin e.a. vergelijkt BX-gereedschappen op dezelfde scenario's en toont hoe je een synchronisator meet [@Anjorin2019Benchmarx, 8].

Voor de specifieke stap tekst ↔ syntaxboom is er een eigen lijn. **Invertible syntax descriptions** [@Rendel2010InvertibleSyntax, 6] en **FliPpr** [@Matsuda2013FliPpr, 7] leveren parser en pretty-printer uit één beschrijving, zodat `parse . print = id` per constructie geldt. **BiYacc** gaat verder [@Zhu2016ReflectivePrinting, 6]: de *reflective printer* neemt de oorspronkelijke tekst als tweede argument en schrijft alleen de gewijzigde delen terug, met behoud van commentaar en opmaak. De Jonge en Visser geven het algoritme dat hetzelfde doet voor refactorings: alleen de tekst van gewijzigde knopen wordt opnieuw gegenereerd [@DeJonge2012LayoutPreservation, 7]. **Putback-gebaseerd** programmeren [@Ko2016BiGUL, 7] keert de gewone volgorde om: schrijf de *put* en laat de *get* volgen, want een geldige *put* legt de *get* eenduidig vast.

### Afweging

| Benadering | Wat zij geeft | Wat zij kost |
| --- | --- | --- |
| Toestand-export + herschrijven (OK-27 zoals gepland) | eenvoudig; hergebruikt `AtlasImport.hs` en `showP`; meetbaar met *PutGet* | commentaar en opmaak in de tekst gaan verloren; hernoemen is niet van verwijderen+aanmaken te onderscheiden |
| Symmetrische lens met complement | bewaart de tekst-eigen informatie | vraagt een opslag van het complement per ScriptVersion en een lens-implementatie |
| Delta-/edit-lens | behoudt identiteit bij hernoemen; kosten volgen de wijziging | vraagt de event-laag van D24 vóór de eerste terugweg werkt |
| Reflective printing (BiYacc-stijl) | opmaakbehoud zonder complement-opslag: de oude tekst ís het complement | vraagt een printer die de oude tekst leest; `showP` doet dat nu niet |
| TGG: één regelset voor beide richtingen | één bron, drie afgeleide operaties, incrementeel | een herontwerp van meatgrinder én import; groot |

### Selectie

Het plan houdt OK-27 als eerste stap, omdat metriek 1 daarmee meteen te draaien is en omdat de lens-wetten precies zeggen wat die metriek meet. De literatuur verandert wel twee dingen. OK-27 krijgt als overweging dat de gekozen vorm een *toestand*-benadering is en daardoor identiteit bij hernoemen en tekst-eigen informatie verliest; de eerste gebruikersproef (denklijn 5) meet of dat hindert. En de opvolger ligt vast: als opmaakbehoud nodig blijkt, is *reflective printing* [@Zhu2016ReflectivePrinting; @DeJonge2012LayoutPreservation] de route met de kleinste ingreep, omdat de oude `ScriptVersion` al het complement is dat een symmetrische lens zou vragen. Een TGG-herontwerp komt pas in beeld bij denklijn 6.

## Vraag 2 · Structurele editors tegenover tekst, en de leerdrempel

*Keuze in het plan:* denklijn 5 maakt de Atlas tot editor voor architecten; de gebruikersproef toetst Simons hypothese.

### Wat de literatuur zegt

De hypothese achter de opdracht, dat gereedschap en leerinspanning de adoptie van formele methoden remmen, staat in de survey van Woodcock e.a. over 62 industriële projecten [@Woodcock2009FormalMethods, 8]: praktijkmensen noemen toolondersteuning en vereiste expertise als terugkerende obstakels. Ko e.a. geven een empirische taxonomie van zes leerdrempels bij beginnende programmeurs [@Ko2004SixBarriers, 7] — ontwerp, selectie, coördinatie, gebruik, begrip en informatie — die als codeerschema voor een gebruikersproef dient.

Over **projectionele editors** (editors die direct op de boomstructuur werken en tekst alleen tonen) is het beeld genuanceerd. Het gecontroleerde experiment van Berger e.a. [@Berger2016ProjectionalExperiment, 8] laat zien dat deelnemers na korte training langzamer bewerken in een projectionele editor dan in tekst; het verschil krimpt met ervaring en structurele bewerkingen zijn concurrerend. Voelter e.a. catalogiseren de usability-problemen — selectie, kopiëren, "typen als tekst" — en de mechanismen die ze verzachten [@Voelter2014UserFriendlyProjectional, 7; @Voelter2016GrammarCells, 7]; de mbeddr-casus rapporteert wat gebruikers over jaren accepteerden [@Voelter2017Mbeddr, 7]. **Barista** kiest de tussenweg: structureel onder de motorkap, tekstachtig aan de oppervlakte [@Ko2006Barista, 8]. **Hazelnut** en **Hazel** [@Omar2017Hazelnut, 8; @Omar2019Hazel, 8] tonen wat een editor kan als elke tussenstand welgevormd is dankzij *typed holes*: directe terugkoppeling na elke bewerking, zonder "kapotte" toestanden. De language-workbench-vergelijkingen van Erdweg e.a. [@Erdweg2013LanguageWorkbenches, 7; @Erdweg2015EvaluatingWorkbenches, 8] geven een kenmerkmodel en benchmarkopdrachten waarin editor-diensten als foutmarkering en live-validatie expliciet meetellen.

### Afweging

| Editorvorm | Voor de architect zonder ADL | Kosten en tegenbewijs |
| --- | --- | --- |
| Alleen tekst (Monaco) | vertrouwd voor wie tekst kent | de leerdrempel van ADL blijft; het doel uit §1 wordt niet gehaald |
| Alleen structureel (Atlas-formulieren) | geen syntaxis te leren; elke stand welgevormd (Hazelnut) | trager bewerken voor wie tekst gewend is (Berger 2016); usability-valkuilen (Voelter 2014) |
| Hybride (Barista-stijl) | beide werelden | de moeilijkste bouw; nog geen bewijs voor specificatietalen |
| Twee gekoppelde vormen naast elkaar (huidig plan: Atlas én tekst, gesynchroniseerd) | de architect kiest per taak; de tekst blijft voor wie haar kent | vraagt de synchronisatie van vraag 1 |

### Selectie

Het plan houdt de twee gekoppelde vormen. De literatuur voegt drie dingen toe aan denklijn 5. De gebruikersproef krijgt de zes drempels van Ko als codeerschema en de benchmarkopdrachten van Erdweg als taakbron. De verwachting voor de proef wordt bijgesteld naar wat Berger mat: een architect zonder ADL-kennis werkt in het begin langzamer dan een ADL-schrijver in tekst, en dat is geen tegenbewijs voor de hypothese, zolang hij de taak *afkrijgt*. En de Atlas-interfaces volgen het Hazelnut-principe: elke opgeslagen tussenstand is een geldige populatie, met ontbrekende delen als expliciete "gaten" (Simons tijdelijke namen en TTypes uit `Atlas.adl` zijn precies dat).

## Vraag 3 · Een fragment typechecken tegen een bewaarde context

*Keuze in het plan:* denklijn 2 (daemon met FSpec-twin per ScriptVersion, D5/D9/D11) en denklijn 6 (fragmenten vertalen).

### Wat de literatuur zegt

Incrementeel controleren na een bewerking is een resultaat uit 1981: Demers, Reps en Teitelbaum herberekenen na een boomvervanging alleen de attributen die ervan afhangen, in tijd evenredig met de geraakte verzameling [@Demers1981IncrementalAG, 8]. De moderne vorm heet **co-contextueel typechecken** [@Erdweg2015CoContextual, 8]: typeregels worden zo herschreven dat een fragment zónder zijn context gecontroleerd wordt en in plaats daarvan *eisen aan de context* oplevert; die eisen worden pas bij het samenvoegen opgelost. Zo kan elk deel afzonderlijk gecontroleerd en gecachet worden. Pacak e.a. leiden zulke incrementele checkers systematisch af door de typeregels in Datalog te schrijven en een incrementele Datalog-engine het werk te laten doen [@Pacak2020IncrementalTypeCheckers, 8]; Szabó e.a. doen dat voor overload-resolutie [@Szabo2018IncrementalOverload, 6], hetzelfde probleem als Ampersands disambiguatie van overladen relatienamen.

Naamresolutie krijgt in deze lijn een eigen plaats. **Scope graphs** [@Neron2015NameResolution, 7] modelleren bindingen als een graaf los van de syntaxboom; **NaBL2** en **Statix** [@VanAntwerpen2016ConstraintLanguage, 7; @VanAntwerpen2018ScopesAsTypes, 8] schrijven de hele statische semantiek als constraints over die graaf, uitgevoerd door één generieke solver.

Voor de architectuur van een dienst die zo'n controle levert, breidt Rodriguez-Echeverria e.a. het **Language Server Protocol** uit van tekst naar grafische en structurele clients [@RodriguezEcheverria2018LSPGraphical, 6], de protocolvorm die D4 "later" noemt. En de vraag wanneer de daemon zijn twin moet verversen is een bouwsysteem-vraag: Mokhov e.a. ontleden bouwsystemen in *schedulers* en *rebuilders* (dirty bit, verifiërende traces, constructieve traces) en tonen hoe die vrij te combineren zijn [@Mokhov2018BuildSystems, 8].

### Afweging

| Aanpak voor fragmentcontrole | Geeft | Kost |
| --- | --- | --- |
| Hele script hercompileren per opslag (huidige daemon `/check`) | juistheid zonder compilerwijziging; nu beschikbaar | latentie groeit met scriptgrootte; geen fragment-verdict |
| Twin in geheugen + term tegen twin (`/translate`, D5) | snel voor losse termen; hergebruikt `pTerm` | de twin veroudert; verversregel nodig (D9) |
| Co-contextuele herschrijving van de typechecker | echte fragmentcontrole, cachebaar | herschrijving van `P2A_Converters`; groot |
| Typeregels naar Datalog / Statix | incrementaliteit "gratis" van de engine | een tweede formulering van het typesysteem naast de Haskell-code, die synchroon moet blijven |

### Selectie

Denklijn 2 blijft bij de twin-aanpak: het hele script als eenheid, met de twin als cache en één verversregel. De literatuur maakt die regel concreet: de twin is een *verifying trace* in de zin van Mokhov — ververs als de inhoudshash van de ScriptVersion verschilt, niet op versienummer alleen — en dat beantwoordt de open vraag 2 in §7 van het architectuurdocument. Voor denklijn 6 is co-contextueel typechecken de aangewezen richting, met de Datalog-route als alternatief dat een tweede formulering van het typesysteem vraagt; die afweging hoort in het onderzoeksvraag-issue van denklijn 6. Scope graphs zijn de theorie waarin de disambiguatie van #1417 past en waarmee de constraints van vraag 4 hun grens vinden.

## Vraag 4 · Welgevormdheid als constraints op het metamodel

*Keuze in het plan:* denklijn 4 meet hoeveel compilerchecks als RAP-invarianten op de FormalAmpersand-populatie kunnen (metriek 2); aanname A5 laat typechecken bij de compiler.

### Wat de literatuur zegt

De modelleerwereld doet al twintig jaar wat denklijn 4 wil: **welgevormdheidsregels als constraints op het metamodel**, automatisch gecontroleerd per modelelement [@Paige2007MetamodelConformance, 8]. De taal daarvoor is OCL [@Cabot2012OCLGuide, 7]; het gereedschap USE controleert OCL-invarianten op instanties en toont schendingen per object [@Gogolla2007USE, 8], precies wat RAP met invarianten op een populatie doet. De grenzen zijn bekend. Mandel en Cengarle tonen dat OCL zonder recursie niet relationeel compleet is: geen transitieve sluiting [@Mandel1999ExpressivePowerOCL, 6]. Ampersands relatiealgebra heeft die sluiting wél, dus de invariantroute reikt hier verder dan de OCL-literatuur suggereert. Cabot e.a. markeren de volgende grens: eigenschappen als *vervulbaarheid* van een set constraints vragen een solver, geen checker [@Cabot2008OCLConstraintProgramming, 7]. En naambinding is constraint-vormig [@Konat2013NameBinding, 7], terwijl het *type van een samengestelde term* unificatie vraagt en buiten een constraint over bestaande elementen valt.

Over de kosten van live-controle is er empirie. Egyed laat zien dat *instant* consistentiecontrole schaalt door per regelinstantie bij te houden welke elementen zij las, zodat een wijziging alleen de geraakte regels herevalueert; op 34 modellen blijft de kost per wijziging vrijwel onafhankelijk van de modelgrootte [@Egyed2006InstantConsistency, 8; @Egyed2011TrackingInconsistencies, 8]. EMF-IncQuery en VIATRA doen hetzelfde met Rete-netwerken voor graafpatronen en rapporteren tien jaar ervaring: incrementeel evalueren ruilt geheugen voor latentie [@Ujhelyi2014EMFIncQuery, 8; @Varro2016VIATRA, 8; @Bergmann2008IncrementalPatternMatching, 6]. Dat is dezelfde afweging als in het incremental-evaluation-onderzoek van Ampersand (#1682/#1687), nu voor het geval Atlas-op-metamodel.

### Afweging

| Soort compilercheck | Als RAP-invariant op FormalAmpersand? | Bron |
| --- | --- | --- |
| Bestaan en uniciteit (relatie gedeclareerd, concept heeft REPRESENT, geen dubbele declaratie) | ja; eerste-orde over bestaande elementen | Paige 2007, Gogolla 2007 |
| Bereikbaarheid en sluiting (cyclische CLASSIFY, gebruikt-vóór-gedefinieerd over patterns) | ja; relatiealgebra heeft sluiting waar OCL die mist | Mandel 1999 |
| Naambinding en scope | grotendeels; scope-regels zijn constraints | Konat 2013, Néron 2015 |
| Type van samengestelde termen (unificatie, disambiguatie #1417) | niet als constraint over bestaande elementen; vraagt een solver of de compiler | Cabot 2008, Van Antwerpen 2018 |
| Vervulbaarheid van een regelset | niet; solver-probleem | Cabot 2008 |

### Selectie

Denklijn 4 houdt metriek 2 en aanname A5, en krijgt een verwachting vooraf: de shouldFail-scripts die op bestaan, uniciteit, sluiting of scope falen, horen door invarianten gedekt te raken; de scripts die op het type van een samengestelde term falen, blijven een daemon-vraag. Het issue van denklijn 4 codeert elk shouldFail-script vooraf in deze vijf klassen, zodat de lus zijn plafond kent en een plateau geen verrassing is. Voor de kosten geldt Egyeds recept: RAP evalueert invarianten al per geraakte conjunct; de metingen in `metingen.yml` laten zien of dat op de metamodel-populatie volstaat, en anders is de interventieladder uit het incremental-evaluation-onderzoek de volgende trede.

## Vraag 5 · Iteratielussen van agents met uitvoeringsfeedback

*Keuze in het plan:* §7, de binnenlus met een mechanische metriek en een guard; het oordeel komt uit het harnas, niet uit de agent.

### Wat de literatuur zegt

Dit veld is jong, maar heeft peer-reviewed empirie. Twee papers uit ICLR 2024 bakenen af wat een agent aan eigen oordeel kan. Huang e.a. laten zien dat *intrinsieke* zelfcorrectie, zonder externe feedback, de prestaties op redeneertaken verlaagt, en dat eerder gerapporteerde winsten steunden op orakel-antwoorden die bepaalden wanneer te stoppen [@Huang2024CannotSelfCorrect, 8]. Olausson e.a. meten *self-repair* bij codegeneratie zorgvuldig: de winst boven gewoon opnieuw proberen is klein en wordt bijna geheel verklaard door de kwaliteit van de feedback; menselijke feedback verbetert de reparatie sterk, zelfgegenereerde nauwelijks [@Olausson2024SelfRepair, 8]. Daartegenover staan de methoden die wél werken, en die hebben één ingrediënt gemeen: een *extern* signaal. Reflexion verbetert over pogingen door te reflecteren op testuitkomsten [@Shinn2023Reflexion, 9]; Self-Debugging gebruikt uitvoeringsresultaten [@Chen2024SelfDebug, 8]; Self-Refine met alleen eigen feedback boekt op code de kleinste winst [@Madaan2023SelfRefine, 8].

SWE-bench is het referentieontwerp voor "de machine oordeelt, de agent stelt voor" [@Jimenez2024SWEbench, 9]: een patch telt als opgelost als de *fail-to-pass*-tests van de referentie-oplossing slagen én de tests die al slaagden groen blijven. Dat zijn de twee rollen die het plan *metriek* en *guard* noemt. Over de vorm van de lus zeggen drie preprints iets, met de lagere betrouwbaarheid van dien. SWE-agent toont dat de *interface* die een agent krijgt (begrensde weergaven, bewerkingen die door een syntaxcheck gaan) zwaarder weegt dan de prompt [@Yang2024SWEagent, 6]. Agentless laat een vaste pijplijn (lokaliseer, repareer, valideer met reproductietests) even goed of beter presteren dan open agents, tegen lagere kosten [@Xia2024Agentless, 7]. AlphaCodium verdubbelt de nauwkeurigheid met een test-gedreven flow waarin gegenereerde tests aan gegeven publieke tests verankerd zijn, zodat de maat niet wegdrijft [@Ridnik2024AlphaCodium, 6].

### Afweging

| Lusontwerp | Bewijs voor | Bewijs tegen |
| --- | --- | --- |
| Agent beoordeelt zelf of een wijziging beter is | Self-Refine op taaltaken | Huang 2024, Olausson 2024: op code en redeneren geen winst zonder extern signaal |
| Extern mechanisch oordeel (tests, metriek) beslist | Reflexion, Self-Debug, SWE-bench, AlphaCodium | de metriek kan het doel missen (Goodhart); vraagt een guard en verankerde corpora |
| Open agent met veel vrijheid | SWE-agent bij goede interface | Agentless: een vaste pijplijn doet het even goed, goedkoper |
| Vaste pijplijn met validatiestap | Agentless | minder flexibel bij onverwachte fouten |

### Selectie

De literatuur ondersteunt de keuze van §7 en scherpt haar aan. Het oordeel in de binnenlus komt uit `run-all.sh`, nooit uit een zelfbeoordeling van de agent; de corpora van metriek 1 en 2 staan vast en zijn verankerd aan de compiler-testsuite (AlphaCodium's principe), en de guard speelt de rol van de al slagende tests in SWE-bench. De vorm van de lus is dichter bij Agentless dan bij een open agent: één wijziging, één meting, één besluit, met de scripts van §8 als de begrensde interface die SWE-agent belangrijker vond dan de prompt. Wat de literatuur niet levert, is bewijs over lussen op dit schaalniveau (weken, meerdere repositories); daar blijft het wachterlog de eigen meting.

## Wat nog open staat

- 37 titels staan op `worklist.md` voor de volledige tekst via de OU-bibliotheek; de kolom *cited_result* van de spreadsheet is voor die rijen nog leeg. Voor de 17 lokaal aanwezige teksten is die kolom gevuld met de zin en het regelnummer waar het geciteerde cijfer staat.
- Vier cijfers in dit rapport komen uit publicaties waarvan de volledige tekst nog niet op deze machine staat, en zijn dus uit geheugen: de 62 projecten van Woodcock (2009), de 34 modellen van Egyed (2011), de richting van het effect bij Berger (2016) en de uitspraak van Mandel en Cengarle (1999) over transitieve sluiting. Zij wachten op de OU-tekst; de kwalitatieve claim staat, het getal is voorlopig.
- Vijf rijen melden bij `verify_urls.py` een titelverschil: Crossref levert de titel zonder ondertitel (Foster 2007, Rendel 2010, Erdweg 2015, Ko 2006, Woodcock 2009). De DOI's zijn juist; de spreadsheet houdt de volledige titel.
- De zoektocht liep via OpenAlex, Crossref en Semantic Scholar op titel en DOI. De OU-catalogus (WorldCat) is niet doorzocht; een tweede ronde daar kan titels toevoegen die de API's missen, met name uit de MODELS/SLE-gemeenschap over tekst-model-synchronisatie in Xtext/EMF.
- Geen van de gevonden studies meet een structurele editor voor een *specificatietaal* bij *architecten*; de gebruikersproef van denklijn 5 is op dat punt zelf de eerste meting.
