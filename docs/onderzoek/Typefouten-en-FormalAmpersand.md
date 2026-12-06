# Welke fouten van de compiler FormalAmpersand zelf kan melden

Een architect die in de Atlas bewerkt,
mag een fout laten staan en ziet haar als rode melding bij het element (ontwerpkeuze OK-35).
Stef wil dat zoveel mogelijk van die meldingen uit FormalAmpersand komen,
als procesregels in het model van RAP,
zodat de digital twin van het script in de taaldienst alleen de rest hoeft te doen.
Dit verslag beantwoordt de vraag die daaruit volgt: welke fouten geeft de compiler,
en welke daarvan kan FormalAmpersand ook signaleren?

## Samenvatting

Alle typefouten in een term komen uit één functie van de compiler, `term2Expr`.
Die geeft twaalf soorten fouten.
Elf ervan worden in RAP een procesregel (Stef, 6 december 2026);
tien zijn rechtstreeks als regel te schrijven zodra de Atlas zelf de bron
en het doel van elke deelterm afleidt,
en het ontbrekende concrete type vraagt dat die afleiding ook van boven naar beneden werkt.
De twaalfde, een dubbelzinnige relatienaam, wordt een invariant:
de binding van een naam aan een relatie gebeurt bij de invoer,
in dezelfde transactie als het parsen (Stef, 6 december 2026, keuze A).

De compiler heeft 146 scripts die moeten falen.
Van de 136 die bij `ampersand check` falen,
gaat de eerste fout bij 82 scripts over iets wat in relatiealgebra over de populatie van FormalAmpersand uit te drukken is.
Die fouten kan RAP dus als procesregel melden.
Bij 14 scripts is de fout een parseerfout.
Die houdt de bewerking wel tegen: een term die de architect als tekst typt,
parseert in dezelfde transactie, en een term die niet parseert, komt de Atlas niet in.
Bij 37 scripts hoort de fout bij de digital twin, en bij 3 is het nog open.
Van die 37 ontstaan er 27 niet uit een bewerking in de Atlas: 21 gaan over meer contexten tegelijk,
en 6 over de populatie van de gebruiker.
De overige 10 scripts slagen bij `check` en falen pas bij het maken van een prototype.

FormalAmpersand meldt vandaag geen van deze fouten.
Zijn 75 regels houden vooral de eigen administratie bij,
zoals de afsluiting van ISA en het opruimen van ongebruikte namen.
De procesregels moeten dus geschreven worden.
Dat het kan, laat één proefregel zien: zij vindt een fout in een compositie na een bewerking,
en zwijgt bij 540 composities in vier correcte scripts.

Hoe een term de Atlas binnenkomt, hangt af van de interface (Stef, 6 december 2026).
Kiest de architect de delen van een term uit lijsten, dan is er niets te parseren.
Typt hij de term als tekst, dan parseert de parser van termen haar in de transactie van de bewerking, en slaat de Atlas alleen een term op die als boom geparseerd is; bij een parseerfout rolt de transactie terug.
In beide gevallen staat elke term in de Atlas als boom,
zodat de procesregels over typen en namen er altijd op kunnen werken.

## Werkwijze

De meting draaide `ampersand check` op elk script in de testset van de compiler waarvan de map zegt dat het moet falen (`shouldFail`, `ParserOrTypecheckFailures`, `InvariantViolations`).
De compiler was v6.1.0 van de tak `interface-on-shorthand`, op 30 november 2026 gebouwd;
dat is niet de vastgepinde v6.1.1, en ook niet `main`.
Per script telt alleen de eerste fout.
Een script met meer fouten van verschillende soort staat dus maar onder één soort.
De volledige lijst van typefouten in termen komt uit de broncode,
in de sectie over `term2Expr` hieronder.
De indeling naar soort is met de hand opgesteld als lijst van patronen in de meldingstekst,
en een steekproef van 32 scripts is nagelezen.

Of een fout in FormalAmpersand uit te drukken is, is in deze meting gelezen en niet gemeten,
behalve bij de proefregel hieronder.
De vraag per soort was: hoe ziet de foute toestand eruit als populatie van de Atlas,
en welke relaties zou een regel daarvoor lezen?

Plan-metriek 2 noemt 37 scripts met een bereikbaar maximum van 31.
Dit verslag telt alle 146, omdat ook de scripts onder `prototype/shouldFail` en `MultiContext` fouten bij `check` geven die een architect in de Atlas kan maken.

De testset toont alleen de fouten waarvan toevallig een voorbeeld bestaat.
De volledige lijst van typefouten in termen staat daarom hieronder, afgeleid uit de broncode.

## De fouten van term2Expr

Elke term in een script gaat in de compiler door één functie,
`term2Expr` in `src/Ampersand/ADL1/P2A_Converters.hs`, die in oudere versies `pExpr2aExpr` heette.
Zij zet een geparseerde term om in een getypeerde term,
met precies één concrete signatuur voor de term en voor elk van haar deeltermen.
Lukt dat niet, dan geeft zij een fout.
Stef besliste op 6 december 2026 dat elk van die fouten in RAP een procesregel wordt,
met één uitzondering die hij dezelfde dag koos: de dubbelzinnige relatienaam (fout 10).
De tabel noemt ze allemaal, met de regelnummers in v6.5.0 (commit `e24bdff20`),
en per fout wat de procesregel over de populatie van de Atlas leest.
De meldingen met `fatal` zijn fouten in de compiler zelf en staan er niet bij.

| Nr | Fout | Melding van de compiler | Regel in v6.5.0 | Wat de procesregel leest |
| --- | --- | --- | --- | --- |
| 1 | onbekend concept | Concept C does not occur in any concept definition, relation or rule. | 353, via 1863–1885 | elk concept dat een term noemt (in `I[C]`, `V[A*B]`, een atoom `'a'[C]`, een operator met concept, of `r[A*B]`) is een concept van de context |
| 2 | onbekende relatie | Undeclared relation r[A*B] | 1895 | elke relatie waarnaar een term verwijst, bestaat in de context met die naam, en met die signatuur als de term haar noemt |
| 3 | ster niet endomorf | Kleene star (\*) requires an endomorphic relation | 1934 | bron en doel van het argument van `*` zijn gelijk |
| 4 | plus niet endomorf | Kleene plus (+) requires an endomorphic relation | 1940 | idem voor `+` |
| 5 | transitieve reductie niet endomorf | Transitive reduction (%) requires an endomorphic relation | 1949 | idem voor `%` |
| 6 | compositie, relatieve optelling of diamant past niet | Cannot match the signatures on the left and right of the composition. | 2110 | het doel van de linkerterm en de bron van de rechterterm hebben een meet |
| 7 | rechterresidu past niet | idem, "right residual" | 2169 | de bronnen van beide termen hebben een meet |
| 8 | linkerresidu past niet | idem, "left residual" | 2228 | de doelen van beide termen hebben een meet |
| 9 | inclusie, gelijkheid, doorsnede, vereniging of verschil past niet | Cannot match the source concepts … / target concepts … / signatures at either side … / Cannot assign a type to I because A and B are not equal. | 1982–1998 | de bronnen en de doelen van beide kanten hebben een join (bij de doorsnede een meet); is één kant een identiteit, dan hebben bron en doel van de andere kant een meet |
| 10 | dubbelzinnig | Ambiguity in (sub)expression r. | 1819 | geen procesregel maar een invariant: een verwijzing in de boom wijst altijd naar één relatie, en de binding gebeurt bij de invoer; past een naam bij meer relaties, dan wordt de bewerking geweigerd en typt de architect de signatuur erbij |
| 11 | geen concreet type | Cannot determine a concrete type for … term. The inferred signature contains TOP | 1725, 1727, 1729, 1764 | een `I`, `V` of atoom zonder concept waarvan de omgeving het type niet vastlegt |
| 12 | past niet op de omgeving | The term t has source B, which is narrower than (of: incompatible with) A. | 2321 | de bron of het doel van een term tegen het concept dat een box, VIEW, IDENT of paarweergave oplegt (aanroepen op 932, 1000, 1264 en 1424); vraagt `objTerm` |

De meet uit fout 6 tot en met 9 is in v6.5.0 nauwkeurig vastgelegd (`meet` in `src/Ampersand/Core/AbstractSyntaxTree.hs`, regel 2552).
Twee concepten hebben een meet als zij in dezelfde typologie liggen
en een gemeenschappelijke specialisatie hebben,
of als hun gemeenschappelijke generalisatie niet als `MULTITABLE` gemarkeerd is (issue #1716).
De proefregel hieronder toetst alleen de gemeenschappelijke generalisatie (`isa*;isa~*`)
en moet de uitzondering voor `MULTITABLE` er nog bij krijgen.

Fout 1 en 2 vragen alleen de boom en de namen in de context.
Fout 3 tot en met 9 en fout 12 vragen bovendien de bron en het doel van elke deelterm.
Die staan na een bewerking niet meer goed in `sign`, want de grinder vult `sign` uit de typechecker.
De Atlas moet ze daarom zelf afleiden, van onder naar boven, met één afleiding per operator.
Fout 11 vraagt dat de afleiding ook van boven naar beneden werkt,
zoals `refineANY` in de compiler het type van een `I` of `V` uit de omgeving haalt.
Fout 10 komt in de Atlas niet voor, omdat de binding bij de invoer gebeurt.
Een procesregel die elke naam met meer kandidaten meldt, zou strenger zijn dan de compiler:
bij `contain[Device*Part]` en `contain[Rack*Part]` lost de compiler `assign;contain` met `assign[Order*Device]` via de typen op, en zo'n regel zou die term toch melden.

## Resultaten

| Soort | Scripts | Voorbeeld van de compiler | Wie meldt | Wat een regel daarvoor leest |
| --- | --- | --- | --- | --- |
| termtype | 30 | Cannot match the signatures on the left and right of the composition. | procesregel | bron en doel van de twee kanten van een operator, via de ISA-keten; vraagt afgeleide signaturen (zie hieronder) |
| omgevingstype | 18 | The term s has source B, which is narrower than A. | procesregel | de signatuur van een term tegen het concept dat een box, VIEW of IDENT oplegt; vraagt `objTerm`, dat RAP nog niet meeneemt |
| naam | 14 | Undeclared relation r[B*B] | procesregel | een verwijzing naar een element dat er niet is: totaliteit van `bind` en van de andere verwijzingen |
| uniek | 11 | Every rule must have a unique name. | procesregel | één naam per element binnen een context |
| typologie | 4 | Multiple roots found in typology | procesregel | `isa`, de afsluiting `isa*` en `ttype` |
| endo | 3 | Kleene star (*) requires an endomorphic relation | procesregel | bron en doel van het argument van de ster |
| sessie | 1 | The special concept SESSION cannot contain an initial population. | procesregel | populatie op het concept SESSION |
| operator | 1 | Illegal use of '>' | procesregel | `ttype` van het concept waarop vergeleken wordt |
| meercontext | 21 | The context CycleA includes itself | twin | bestanden en meer contexten; de Atlas bewerkt één context (OK-26) |
| parse | 14 | UnexpectedChar '_' | invariant van de parser | de tekst is geen ADL en levert geen boom op; een term als tekst parseert in de transactie, en een parseerfout draait de bewerking terug |
| inferentie | 6 | Ambiguity in subexpression r. | twin | de compiler kiest een relatie of type uit meer kandidaten; dat is zoeken, geen regel over een gegeven populatie |
| populatie | 6 | There is a violation of RULE ruleOne | twin | de populatie van de gebruiker tegen zijn eigen regels; dat is de specificatie uitvoeren |
| atoomwaarde | 3 | The target of "0" is Count, which requires representation as integer. | twin | de tekst van een atoom als getal of datum lezen; dat is parsen |
| database | 1 | The table 'Thing' would have 67 columns | twin | de breedte van een tabel in de voortgebrachte database |
| oneindig | 3 | A term in rule notOlder needs all atoms of the concept Age, which has the type INTEGER. | open | een term die alle atomen van een oneindig concept vraagt; waarschijnlijk uit te drukken over de vorm van de term |
| prototype | 10 | (`check` slaagt) | buiten deze meting | de fout verschijnt pas bij het maken van een prototype |

De tabel per script staat in de bijlage.

### Wat FormalAmpersand en RAP er vandaag van hebben

De populatie die de grinder van de compiler levert, bevat de hele termboom.
Een samengestelde term heeft `first`, `second` en `operator`, een enkelvoudige `arg` en `operator`,
en een blad wijst met `bind` naar zijn relatie; RAP neemt al die relaties mee.
Elke term heeft ook een `sign`, maar die komt uit de typechecker van de compiler.
Na een bewerking in de Atlas is zij dus verouderd.
Een regel die `sign` leest, ziet de toestand van de laatste compilatie en niet die van de bewerking.
De procesregels moeten daarom de bron
en het doel van een samengestelde term zelf afleiden uit die van zijn delen:
bij een compositie de bron van de linker en het doel van de rechter, bij een converse andersom,
en zo per operator.

Drie relaties ontbreken in RAP voor de regels in de tabel.
`objTerm` koppelt een veld van een interface aan zijn term, en is nodig voor de soort omgevingstype.
`isaStar` is de afsluiting van ISA; de grinder levert er geen paren van,
en een regel kan haar vervangen door `isa*`, zoals de proefregel doet.
De identiteitsregels in `MultiContext.adl` (zoals "identity of a rule") gaan waarschijnlijk over de soort uniek, maar hun inhoud is voor dit verslag niet nagelezen.

## De proefregel

De proef toetst één regel van begin tot eind, met de compiler als rekenmachine.
Een correct script wordt gegrind tot populatie van FormalAmpersand.
`Testing/fa-dekking/proef.py` zet die populatie in een proefcontext, met één regel:

```
RULE compositieKlopt :
  I[BinaryTerm] /\ operator;"Composition"[Operator];operator~
    /\ first;I[BindedRelation];first~ /\ second;I[BindedRelation];second~
  |- first;bind;target;isa*;isa~*;source~;bind~;second~
```

Lees haar zo: bij een compositie van twee relaties hebben het doel van de linker en de bron van de rechter een gemeenschappelijk generiek concept.
In de proef is zij een invariant, zodat `ampersand check` de schendingen telt;
in RAP wordt zij een procesregel.

Het script had `RELATION r[A*B]`, `RELATION s[B*C]` en de regel `r;s |- t`.
De bewerking gaf `r` het doel `C`, zoals een architect dat in de Atlas zou doen.
De regel meldde precies de compositie `r;s` in die regel.
De compiler meldde op het bewerkte script die fout en een tweede, in `r;(s;t~)`.
De proefregel zag die tweede niet, omdat zij alleen composities van twee losse relaties toetst;
de afgeleide signaturen uit de vorige paragraaf vullen dat gat.

De eerste versie van de regel eiste dat de twee concepten in één ISA-keten liggen.
Op een script met `CLASSIFY B ISA A`
en `CLASSIFY C ISA A` meldde zij dan een schending bij `r[X*B];s[C*Y]`,
terwijl de compiler die compositie aanvaardt ("should be equal to (or share a concept with)").
Met een gemeenschappelijk generiek concept als eis is de proef schoon.
Daarna vond de regel geen schending in Kernmodel (63 composities), Arbeidsduur (198),
MetaModel (165) en Archimate1 (114), vier correcte scripts uit de testset van de compiler.

## De eerste regel in FormalAmpersand

Van de proefregel is de eerste typeregel van FormalAmpersand gemaakt,
op de tak `fa-typeregels` van de compiler (commit `a1d16e3d7`).
De regel `FormalAmpersand.CompositionOfRelationsMatches` staat in het patroon `TypeChecking` van `Terms.adl`.
Zij volgt `meet` van v6.5.0: twee concepten passen bij elkaar als zij een gemeenschappelijke specialisatie hebben, of anders een kleinste gemeenschappelijke generalisatie die niet `MULTITABLE` is.
Zij leest alleen relaties die FormalAmpersand al had,
met `isaStar` uit de afsluitingsregels van `Concepts.adl`.

De regel volgt het voorbeeld van `AmpersandData/Semantics/TypeChecking.adl`.
Dat bestand en `DomainAnalysis.adl` zijn op 19 maart 2024 als ongebruikt uit FormalAmpersand verplaatst (commit `bdf8d92c7`), en volgen een oudere typechecker dan `term2Expr`.

`proofs/compositionType/CompositionType.lean` bewijst dat de regel geldt precies wanneer de compiler een meet vindt (PRF-31).
Het bewijs neemt `meetX` en `joinX` van de compiler over, met hun `foldr`, en heeft één voorwaarde:
twee concepten met een gemeenschappelijke generalisatie hebben een kleinste.

`isa` werd alleen door de grinder gevuld,
en volgde een bewerking van een CLASSIFY in de Atlas dus niet.
In alle 190 gegrinde populaties is `isa` gelijk aan `genspc~;gengen` over `IsE` en `Isa`,
en zo rekent `Transformers.hs` haar ook uit.
Een ENFORCE in `Concepts.adl` houdt `isa` nu zo bij.

Drie metingen toetsen de regel.

- Op de populaties van de 190 scripts die moeten slagen en te grinden zijn, meldt zij niets;
  daarin staan 69 composities van twee relaties.
- Na 229 bewerkingen van die populaties,
  telkens één CLASSIFY weg of één generalisatie `MULTITABLE`,
  melden compiler en regel dezelfde composities van twee relaties.
  De compiler leest daarvoor de bewerkte populatie als script.
  In 10 bewerkingen melden beide een fout; in 2 meldt alleen de compiler er een,
  bij een compositie met een identiteit `I[C]`, die buiten deze regel valt.
- De volledige testreeks van de compiler slaagt met de gewijzigde FormalAmpersand,
  de rondgang over FormalAmpersand inbegrepen.

Bij deze metingen bleek dat de weg terug een term als tekst leest,
met de signatuur van elke relatie erin.
Wijzigt de architect in de boom het doel van een relatie, dan klopt die tekst niet meer,
en meldt de compiler een onbekende relatie in plaats van een typefout.
De tekst van een term moet dus uit de boom volgen voordat de weg terug zulke bewerkingen aankan.

## Beperkingen aan het onderzoek

De meting telt alleen de eerste fout per script, met een compiler die niet de vastgepinde is.
Behalve de proefregel is geen enkele regel uit de tabel geschreven en gemeten;
de kolom "wie meldt" is een oordeel na lezing.
Hoe de populatie van een script dat niet compileert eruitziet, is niet gemeten,
want de grinder levert alleen populatie van een script dat compileert.
In de Atlas ontstaat zo'n populatie door bewerkingen vanuit een correcte toestand,
en zo deed de proef het ook.

## Herhalen

`Testing/fa-dekking/draai.sh <uitmap>` draait de compiler op alle 146 scripts,
en `indeling.py <uitmap> [tabel.md]` deelt ze in en telt.
`precisie.sh <werkmap>` grindt de vier correcte scripts en toetst de proefregel erop.
De scripts lezen de compiler uit `AMPERSAND` en de kloon van Ampersand uit `AMPERSAND_SRC`.
`precisie-alle.sh` grindt alle scripts die moeten slagen
en toetst er het patroon `TypeChecking` van FormalAmpersand op,
en `verschil-alle.sh` legt daarna per bewerking het oordeel van de compiler naast dat van de regel;
beide schrijven in de werkmap `WERK`.

## Bijlage: de indeling per script

| Script | Soort | Melder | Eerste melding van de compiler |
| --- | --- | --- | --- |
| `Sentinel/Tests/ShouldFail/InterfaceRefTypeCheckTest.adl` | omgevingstype | FA | The interface DogInterface works on concept Dog, which is narrower (i.e. more specific) than Animal. Use an in |
| `Sentinel/Tests/ShouldFail/OnlyProto/ViewAnnotationCheck.adl` | prototype | buiten | This script of ViewAnnotationCheck contains no type errors and no population errors.  |
| `Sentinel/Tests/ShouldFail/singletontest.adl` | parse | parser | UnexpectedChar '\'' |
| `Check/ShouldFail/ARM20-Test2.adl` | omgevingstype | FA | The term critBF has source Criterium, which is narrower than Verwachting. |
| `Check/ShouldFail/Bug_SingletonExpression.adl` | omgevingstype | FA | The term rel has source A, which is incompatible with B. |
| `Check/ShouldFail/EnforceTest1.adl` | naam | FA | Concept NPReg does not occur in any concept definition, relation or rule. |
| `Check/ShouldFail/Issue.adl` | populatie | twin | There are 2 violations of RULE Rule6681284757817131939: |
| `Check/ShouldFail/Issue1063.adl` | populatie | twin | There is a violation of RULE ruleOne: |
| `Check/ShouldFail/Issue1281.adl` | termtype | FA | Cannot match the source concepts nor the target concepts in the equation) |
| `Check/ShouldFail/Issue298.adl` | populatie | twin | There is a violation of RULE ruleOne: |
| `Check/ShouldFail/Issue335.adl` | termtype | FA | Cannot match the source concepts nor the target concepts in the inclusion) |
| `Check/ShouldFail/Issue406.adl` | parse | parser | unexpected end of input |
| `Check/ShouldFail/Session.adl` | sessie | FA | The special concept 'SESSION' cannot contain an initial population. However it is populated with '("SESSION_13 |
| `Kleene/typecheck/shouldFail/KleenePlusNonEndo.adl` | endo | FA | Kleene plus (+) requires an endomorphic relation (source must equal target). |
| `Kleene/typecheck/shouldFail/KleeneStarNonEndo.adl` | endo | FA | Kleene star (*) requires an endomorphic relation (source must equal target). |
| `Kleene/typecheck/shouldFail/kleeneReductionNonEndo.adl` | endo | FA | Transitive reduction (%) requires an endomorphic relation (source must equal target). |
| `MultiContext/shouldFailAsContext/named_database_read_without_installer.adl` | prototype | buiten | /Users/stef/git/Ampersand/testing/Travis/testcases/MultiContext/shouldFailAsContext/named_database_read_withou |
| `MultiContext/shouldFail/alias_for_two_files.adl` | meercontext | twin | The name X.Person is ambiguous. |
| `MultiContext/shouldFail/alias_is_reserved.adl` | meercontext | twin | The alias PrototypeContext is a name space of the Ampersand system. |
| `MultiContext/shouldFail/alias_missing.adl` | parse | parser | expecting NAMED or FRONTEND |
| `MultiContext/shouldFail/ambiguous_prefix.adl` | meercontext | twin | The name Kurk.A is ambiguous. |
| `MultiContext/shouldFail/context_not_in_file.adl` | meercontext | twin | The file /Users/stef/git/Ampersand/testing/Travis/testcases/MultiContext/contexts/registry.adl contains no con |
| `MultiContext/shouldFail/cycle_a.adl` | meercontext | twin | The context CycleA includes itself: |
| `MultiContext/shouldFail/cycle_self.adl` | meercontext | twin | The context Fail includes itself: |
| `MultiContext/shouldFail/declaration_with_prefix.adl` | prototype | buiten | This script of Fail contains no type errors and no population errors.  |
| `MultiContext/shouldFail/from_missing.adl` | meercontext | twin | The context Registry is not in this file. |
| `MultiContext/shouldFail/frontend_named_like_backend.adl` | meercontext | twin | The front-end Permits has the name of a back-end, so the two would be one service. Give the front-end another  |
| `MultiContext/shouldFail/frontend_two_backends.adl` | meercontext | twin | The front-end Desk talks to two back-ends: Permits and Registry. |
| `MultiContext/shouldFail/include_takes_no_alias.adl` | parse | parser | unexpected identifier AS |
| `MultiContext/shouldFail/included_file_missing.adl` | meercontext | twin | While looking for /Users/stef/git/Ampersand/testing/Travis/testcases/MultiContext/contexts/does_not_exist.adl |
| `MultiContext/shouldFail/interface_inside_context.adl` | meercontext | twin | The interface As stands inside the context Inside. |
| `MultiContext/shouldFail/interface_of_included_context.adl` | meercontext | twin | The name Lib.Members refers to an interface of another context. |
| `MultiContext/shouldFail/interface_on_context_not_in_file.adl` | meercontext | twin | The context Elsewhere is not in this file. |
| `MultiContext/shouldFail/interface_two_declarations.adl` | uniek | FA | There are 2 declarations of the interface As, so this use does not say which one it means. |
| `MultiContext/shouldFail/interface_use_without_declaration.adl` | meercontext | twin | There is no declaration of the interface As in interface_use_without_declaration.adl. |
| `MultiContext/shouldFail/misspelled_concept.adl` | meercontext | twin | The name Reg.Persn does not denote a concept. |
| `MultiContext/shouldFail/misspelled_relation.adl` | naam | FA | Undeclared relation Reg.adress |
| `MultiContext/shouldFail/name_without_prefix.adl` | naam | FA | Undeclared relation name |
| `MultiContext/shouldFail/named_database_without_includer.adl` | meercontext | twin | The contexts Library, Registry land on one database, Shared, and none of them includes all the others. |
| `MultiContext/shouldFail/named_databases_read_each_other.adl` | meercontext | twin | The databases Archive and School read each other: |
| `MultiContext/shouldFail/named_two_databases.adl` | meercontext | twin | The context Library lands on two databases: Campus and Archive. |
| `MultiContext/shouldFail/prefix_follows_no_path.adl` | meercontext | twin | The name Reg.Geo.Town does not denote a concept. |
| `MultiContext/shouldFail/represent_of_included_concept.adl` | meercontext | twin | A REPRESENT statement mentions the concept Reg.Name, which belongs to another context. |
| `MultiContext/shouldFail/rule_declared_with_prefix.adl` | prototype | buiten | This script of Fail contains no type errors and no population errors.  |
| `MultiContext/shouldFail/same_name_needs_alias.adl` | meercontext | twin | The context Migration includes two contexts with the name Kurk. |
| `MultiContext/shouldFail/type_error_across_contexts.adl` | termtype | FA | Cannot match the target concepts of the right side of the inclusion. |
| `MultiContext/shouldFail/unknown_alias.adl` | naam | FA | Undeclared relation Rgs.address |
| `Parsing/shouldFail/DanglingPurposeEnforce.adl` | naam | FA | Purpose refers to non-existent ENFORCE doesNotExist |
| `Parsing/shouldFail/DanglingPurposeRole.adl` | naam | FA | Purpose refers to non-existent ROLE Contentmanager |
| `Parsing/shouldFail/DottedContextName.adl` | prototype | buiten | This script of Registry.Permits contains no type errors and no population errors.  |
| `Parsing/shouldFail/DuplicateEnforceName.adl` | uniek | FA | Every ENFORCE statement must have a unique name. fill, however, is used at:/Users/stef/git/Ampersand/testing/T |
| `Parsing/shouldFail/Issue1029a.adl` | uniek | FA | Every rule must have a unique name. aap, however, is used at:/Users/stef/git/Ampersand/testing/Travis/testcase |
| `Parsing/shouldFail/Issue1029b.adl` | uniek | FA | Every rule must have a unique name. aap, however, is used at:/Users/stef/git/Ampersand/testing/Travis/testcase |
| `Parsing/shouldFail/Issue1189.adl` | typologie | FA | Representation mismatch |
| `Parsing/shouldFail/Issue923.adl` | parse | parser | NonTerminatedString ")" |
| `Parsing/shouldFail/Issue960.adl` | parse | parser | UnterminatedComment |
| `Parsing/shouldFail/LowercaseContextName.adl` | parse | parser | unexpected keyword "IN" |
| `TypeChecker/shouldFail/CompositionISAEndoSuperUnrelated.adl` | termtype | FA | Cannot match the signatures on the left and right of the composition. |
| `TypeChecker/shouldFail/CompositionISAHeteroSubUnrelated.adl` | termtype | FA | Cannot match the signatures on the left and right of the composition. |
| `TypeChecker/shouldFail/CompositionTypeMismatch.adl` | termtype | FA | Cannot match the target concepts of the right side of the equation. |
| `TypeChecker/shouldFail/DiamondTypeMismatch.adl` | termtype | FA | Cannot match the target concepts of the right side of the equation. |
| `TypeChecker/shouldFail/DifferenceTypeMismatch.adl` | termtype | FA | Cannot match the source concepts nor the target concepts in the difference) |
| `TypeChecker/shouldFail/FlipTypeMismatch.adl` | termtype | FA | Cannot match the source concepts nor the target concepts in the equation) |
| `TypeChecker/shouldFail/FullRelationTypeMismatch.adl` | termtype | FA | Cannot match the target concepts of the right side of the equation. |
| `TypeChecker/shouldFail/IdentityTypeMismatch.adl` | termtype | FA | Cannot match the signatures at either side of the equation. |
| `TypeChecker/shouldFail/IntersectionTypeMismatch.adl` | termtype | FA | Cannot match the source concepts nor the target concepts in the intersection) |
| `TypeChecker/shouldFail/Issue_1531.adl` | naam | FA | Cannot compile INTERFACE Eenheid because Eenheid does not occur in a RELATION, CLASSIFY, REPRESENT, or RULE st |
| `TypeChecker/shouldFail/LeftResidualFlipped.adl` | termtype | FA | Cannot match the target concepts of the right side of the equation. |
| `TypeChecker/shouldFail/LeftResidualNested.adl` | termtype | FA | Cannot match the signatures on the left and right of the left residual. |
| `TypeChecker/shouldFail/LeftResidualTypeMismatch.adl` | termtype | FA | Cannot match the signatures on the left and right of the left residual. |
| `TypeChecker/shouldFail/LeftResidualUnrelatedTargets.adl` | termtype | FA | Cannot match the signatures on the left and right of the left residual. |
| `TypeChecker/shouldFail/RelationalAdditionTypeMismatch.adl` | termtype | FA | Cannot match the target concepts of the right side of the equation. |
| `TypeChecker/shouldFail/RightResidualFlipped.adl` | termtype | FA | Cannot match the signatures on the left and right of the right residual. |
| `TypeChecker/shouldFail/RightResidualTypeMismatch.adl` | termtype | FA | Cannot match the signatures on the left and right of the right residual. |
| `TypeChecker/shouldFail/RightResidualUnrelatedSources.adl` | termtype | FA | Cannot match the signatures on the left and right of the right residual. |
| `TypeChecker/shouldFail/SingletonStringForIntegerType.adl` | atoomwaarde | twin | The target of "0" is Count, which requires representation as integer. However, a string is encountered. |
| `TypeChecker/shouldFail/UnionTypeMismatch.adl` | termtype | FA | Cannot match the source concepts nor the target concepts in the union) |
| `prototype/shouldFail/Bug_ANY_in_violation_view.adl` | populatie | twin | There is a violation of RULE BewerkersHebbenPrecies1verantwoordelijke: |
| `prototype/shouldFail/InterfaceRefCheck.adl` | omgevingstype | FA | The interface Orange works on concept Orange, which is narrower (i.e. more specific) than Citrus. Use an inter |
| `prototype/shouldFail/InvariantViolations/IDENT-test-fail.adl` | populatie | twin | There are 2 violations of RULE identity5542513797998279375: |
| `prototype/shouldFail/InvariantViolations/Issue708.adl` | parse | parser | UnexpectedChar '_' |
| `prototype/shouldFail/InvariantViolations/showViolationMessages.adl` | populatie | twin | There is a violation of RULE TotalR: |
| `prototype/shouldFail/Issue142.adl` | prototype | buiten | This script of Issue142 contains no type errors and no population errors.  |
| `prototype/shouldFail/Issue766.adl` | omgevingstype | FA | The term I[Datatype] has source Datatype, which is narrower than Class. |
| `prototype/shouldFail/ParserOrTypecheckFailures/443_InterfaceRefType.adl` | naam | FA | Cannot compile INTERFACE B because B does not occur in a RELATION, CLASSIFY, REPRESENT, or RULE statement. |
| `prototype/shouldFail/ParserOrTypecheckFailures/ARM20-Test2wrong.adl` | omgevingstype | FA | The term expID has source Verwachting, which is incompatible with Criterium. |
| `prototype/shouldFail/ParserOrTypecheckFailures/ARM_Test10.adl` | parse | parser | UnexpectedChar '_' |
| `prototype/shouldFail/ParserOrTypecheckFailures/ComparisonTest2.adl` | operator | FA | Illegal use of '>' |
| `prototype/shouldFail/ParserOrTypecheckFailures/CyclicInterfaceRef.adl` | naam | FA | Cannot compile INTERFACE Child because A does not occur in a RELATION, CLASSIFY, REPRESENT, or RULE statement. |
| `prototype/shouldFail/ParserOrTypecheckFailures/DoubleLabel.adl` | uniek | FA | The label 'l' occurs 2 times in the BOX defined at: |
| `prototype/shouldFail/ParserOrTypecheckFailures/DoubleLabelInView.adl` | uniek | FA | The label 'l' occurs 2 times in the VIEW statement defined at: |
| `prototype/shouldFail/ParserOrTypecheckFailures/DuplicateInterfaces.adl` | uniek | FA | There are 3 declarations of the interface InterfaceA, so this use does not say which one it means. |
| `prototype/shouldFail/ParserOrTypecheckFailures/InterfaceRefCheck.adl` | omgevingstype | FA | Incompatible reference to interface Orange. |
| `prototype/shouldFail/ParserOrTypecheckFailures/InterfaceTest1.adl` | omgevingstype | FA | The term name has target Identifier, which is incompatible with BusinessActor. |
| `prototype/shouldFail/ParserOrTypecheckFailures/Issue142Fail.adl` | naam | FA | Undeclared relation boxDoc[Application*Documentation] |
| `prototype/shouldFail/ParserOrTypecheckFailures/Issue163.adl` | omgevingstype | FA | The term s has source B, which is narrower than A. |
| `prototype/shouldFail/ParserOrTypecheckFailures/Issue181.adl` | typologie | FA | Concepts in the same typology must have the same TYPE. |
| `prototype/shouldFail/ParserOrTypecheckFailures/Issue726.adl` | atoomwaarde | twin | The target of "Aap" is B, which requires representation as integer. However, a string is encountered. |
| `prototype/shouldFail/ParserOrTypecheckFailures/Issue757.adl` | omgevingstype | FA | The term sessionRegForm2 has target RegForm2, which is incompatible with RegForm1. |
| `prototype/shouldFail/ParserOrTypecheckFailures/Issue890.adl` | inferentie | twin | Cannot determine a concrete type for nullary term "_SESSION". The inferred signature contains [TOP] |
| `prototype/shouldFail/ParserOrTypecheckFailures/ParseFail.adl` | parse | parser | unexpected end of input |
| `prototype/shouldFail/ParserOrTypecheckFailures/RuleNamesMustBeUnique.adl` | uniek | FA | Every rule must have a unique name. rulename, however, is used at:/Users/stef/git/Ampersand/testing/Travis/tes |
| `prototype/shouldFail/ParserOrTypecheckFailures/SingleRoot.adl` | typologie | FA | Multiple roots found in typology: fromList [B], fromList [C] |
| `prototype/shouldFail/ParserOrTypecheckFailures/Ticket237.adl` | parse | parser | UnterminatedMarkup |
| `prototype/shouldFail/ParserOrTypecheckFailures/Ticket441.adl` | omgevingstype | FA | The term orgID has source Organisatie, which is incompatible with OrganiekeEenheid. |
| `prototype/shouldFail/ParserOrTypecheckFailures/Ticket442.adl` | naam | FA | Interface ShowA not found |
| `prototype/shouldFail/ParserOrTypecheckFailures/Ticket726.adl` | atoomwaarde | twin | The target of "Aap" is B, which requires representation as integer. However, a string is encountered. |
| `prototype/shouldFail/ParserOrTypecheckFailures/Try10.adl` | omgevingstype | FA | The term s has source C, which is incompatible with A. |
| `prototype/shouldFail/ParserOrTypecheckFailures/Try11.adl` | uniek | FA | Every rule must have a unique name. Test, however, is used at:/Users/stef/git/Ampersand/testing/Travis/testcas |
| `prototype/shouldFail/ParserOrTypecheckFailures/Try13.adl` | uniek | FA | Every view definition must have a unique name. Try13, however, is used at:/Users/stef/git/Ampersand/testing/Tr |
| `prototype/shouldFail/ParserOrTypecheckFailures/Try15.adl` | uniek | FA | There are 2 declarations of the interface TESTTry15, so this use does not say which one it means. |
| `prototype/shouldFail/ParserOrTypecheckFailures/Try20.adl` | naam | FA | Concept B does not occur in any concept definition, relation or rule. |
| `prototype/shouldFail/ParserOrTypecheckFailures/Try34.adl` | termtype | FA | Cannot match the target concepts of the right side of the inclusion. |
| `prototype/shouldFail/ParserOrTypecheckFailures/Try41.adl` | termtype | FA | Cannot match the source concepts on the left side of the intersection. |
| `prototype/shouldFail/ParserOrTypecheckFailures/Try48.adl` | parse | parser | unexpected double quoted string "" |
| `prototype/shouldFail/ParserOrTypecheckFailures/Try49.adl` | parse | parser | unexpected double quoted string "" |
| `prototype/shouldFail/ParserOrTypecheckFailures/ViewAnnotationCheck.adl` | omgevingstype | FA | The VIEW OrangeView is defined for Orange. |
| `prototype/shouldFail/Test1_NarrowViolation.adl` | omgevingstype | FA | The term I[Book] has source Book, which is narrower than Product. |
| `prototype/shouldFail/Test2_NarrowView.adl` | omgevingstype | FA | The term I[Book] has source Book, which is narrower than Product. |
| `prototype/shouldFail/Test3_NarrowIdent.adl` | omgevingstype | FA | The term I[Book] has source Book, which is narrower than Product. |
| `prototype/shouldFail/Test4_NarrowInterface.adl` | omgevingstype | FA | The term I[Book] has source Book, which is narrower than Product. |
| `prototype/shouldFail/Try50.adl` | omgevingstype | FA | The term s has source S, which is narrower than G. |
| `prototype/shouldFail/overlappingRelations.adl` | inferentie | twin | Ambiguity in subexpression r. |
| `prototype/shouldFail/try12.adl` | naam | FA | Undeclared relation r[B*B] |
| `prototype/shouldFail/try17.adl` | inferentie | twin | Ambiguity in expression result1=enrolls;r. |
| `prototype/shouldFail/try18b.adl` | termtype | FA | Cannot match the signatures on the left and right of the composition. |
| `prototype/shouldFail/try18fail.adl` | inferentie | twin | Ambiguity in subexpression t. |
| `prototype/shouldFail/try2.adl` | termtype | FA | Cannot match the signatures on the left and right of the composition. |
| `prototype/shouldFail/try2b.adl` | naam | FA | Concept B does not occur in any concept definition, relation or rule. |
| `prototype/shouldFail/try36.adl` | inferentie | twin | Ambiguity in expression r=r. |
| `prototype/shouldFail/try4.adl` | typologie | FA | Multiple roots found in typology: fromList [A], fromList [B] |
| `prototype/shouldFail/try41a.adl` | prototype | buiten | /Users/stef/git/Ampersand/testing/Travis/testcases/prototype/shouldFail/try41a.adl:8:1 warning: The violations |
| `prototype/shouldFail/try5.adl` | prototype | buiten | This script of Try5 contains no type errors and no population errors.  |
| `prototype/shouldFail/try5a.adl` | prototype | buiten | This script of Try5 contains no type errors and no population errors.  |
| `prototype/shouldFail/try6.adl` | prototype | buiten | This script of Try6 contains no type errors and no population errors.  |
| `prototype/shouldFail/try7.adl` | parse | parser | unexpected operator '=' |
| `prototype/shouldFail/try8.adl` | termtype | FA | Cannot match the source concepts on the left side of the inclusion. |
| `prototype/shouldFail/try9.adl` | inferentie | twin | Cannot determine a concrete type for binary term r;V. The inferred signature contains [A*TOP] |
| `prototype/shouldFail/tryRieks.adl` | termtype | FA | Cannot match the source concepts nor the target concepts in the equation) |
| `infinite/shouldFail/complement.adl` | oneindig | open | A term in rule notOlder needs all atoms of the concept Age, which has the type INTEGER. |
| `infinite/shouldFail/identity.adl` | oneindig | open | A term in rule everyAgeIsUsed needs all atoms of the concept Age, which has the type INTEGER. |
| `infinite/shouldFail/universal.adl` | oneindig | open | A term in rule hasAge needs all atoms of the concept Age, which has the type INTEGER. |
| `multitable/typechecker/shouldFail/cps_siblings-marked.adl` | termtype | FA | Cannot match the signatures on the left and right of the composition. |
| `multitable/typechecker/shouldFail/isc_ident-marked.adl` | termtype | FA | Cannot match the source concepts nor the target concepts in the intersection) |
| `multitable/typechecker/shouldFail/isc_rel-marked.adl` | termtype | FA | Cannot match the source concepts on the left side of the intersection. |
| `multitable/typechecker/shouldFail/rowsize.adl` | database | twin | The table 'Thing' would have 67 columns and a row definition of about 68487 bytes, |
