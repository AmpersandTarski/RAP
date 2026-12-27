# Correctheidswachter — het werk van de nacht van 8 op 9 september 2026

Gevraagd is om vier beweringen uit de commit-berichten van vannacht zelf na te meten, en om
te toetsen of elke nieuwe toets in `Testing/run-all.sh` en in `.githooks/pre-commit` ook
werkelijk rood kan worden. De opdrachtgever wil daarmee bereiken dat de guardrails die
vannacht zijn neergezet, houden wat zij beloven vóórdat de v2-lijn naar `main` gaat. Het werk
is gedaan onder twee aannames: dat de taaldienst op poort 8099 draait uit dezelfde broncode
als commit `99b9d378c`, en dat de scope de drie genoemde commits in `RAP-guardrails` plus dat
ene endpoint in `Ampersand-daemon` is.

Vier dingen die de opdrachtgever waarschijnlijk liever anders had gehoord, staan vooraan.
De groene T1 dekt de image die naar staging uitrolt niet. Het endpoint `POST /population`
geeft op een gewoon script een ander antwoord dan het commando, en zelfs bij twee identieke
verzoeken twee verschillende antwoorden. `Testing/run-all.sh` meldt "Harnas groen" wanneer
`kustomize` en `docker` niet op het pad staan, ook als er overlays kapot zijn. En de
`merge=union` die tijdens deze run aan `.gitattributes` is toegevoegd, geldt op dit moment
voor `*.xls` en niet voor `docs/metingen.yml`.

## Zelf gemeten

### Claim 1 — "T0 groen op alle 34 overlays"

Het groen bevestig ik, het getal niet. Er zijn 33 overlays, geen 34, en dat geldt op elk van
de vier plaatsen waar ik het telde: bij commit `76ea58d`, bij `7844f77`, op `HEAD` van
`guardrails-v2` en op `main`.

```
git -C ~/git/RAP-guardrails ls-tree -r --name-only 76ea58d -- deployment/kubernetes \
  | grep -c kustomization.yaml        # 33, en idem voor 7844f77, HEAD en main
```

Langs een tweede, eigen weg (`scratchpad/t0-eigen.sh`, dat de voorbeeldsecrets zelf leent en
opruimt) kwam ik uit op `totaal=33 groen=33 rood=0`. Daarna draaide ik het harnas zelf:
`bash Testing/run-all.sh` gaf "T0 groen" en "T1 groen (621 waarschuwingen)" in 5,0 seconden.

### Claim 2 — "T1 groen op guardrails-v2, rood op main wegens pf_ifcRoles"

Beide helften bevestig ik. Op de branch levert het bouwcommando exit 0 met precies 621
regels die `warning:` bevatten, gemeten met de gepinde compiler:

```
docker run --rm --platform linux/amd64 -v "$PWD/RAP4:/w" -v "$uit:/out" -w /w \
  ampersandtarski/ampersand:v5.9.7 proto --no-frontend RAP4.adl \
  --proto-dir /out --crud-defaults cRud
```

Voor `main` pakte ik de boom uit met `git archive main | tar -x -C <scratchpad>` — dat laat de
werkboom ongemoeid — en draaide hetzelfde commando. De uitkomst is exit 10 met één fout:
`/w/src/RAP4.adl:185:16 error: UnexpectedChar '_'`. Regel 185 van `RAP4/src/RAP4.adl` op
`main` is `RELATION pf_ifcRoles[PF_Interface*Role]`, en kolom 16 is het liggende streepje.
Op `guardrails-v2` levert `git grep pf_ifcRoles` in `RAP4` geen enkele treffer.

### Claim 3 — "teken voor teken gelijk aan wat het commando in een bestand schrijft"

Op een ander script dan het triviale voorbeeld houdt deze gelijkheid geen stand. Ik nam
`testing/Travis/testcases/Misc/Kernmodel.adl` uit het corpus van de daemon: 523 regels, 65
`PURPOSE`- en `MEANING`-blokken, 11 interfaces en 33 populaties, zonder `INCLUDE`. Beide
kanten draaiden op dezelfde binary als de dienst op poort 8099, te weten
`.stack-work/install/aarch64-osx/…/9.6.6/bin/ampersand`, versie
`Ampersand-v5.9.7 [daemon-split:2fbb984a4*]`.

```
ampersand population model.adl --build-recipe Grind --output-format json --output-dir uit
curl -s -X POST -H 'Content-Type: application/json' --data-binary @body.json \
     http://localhost:8099/population
cmp uit/model_generated_pop.json http.json
```

`cmp` meldt het eerste verschil op teken 8233, regel 183. Het bestand telt 603 476 bytes, het
antwoord 582 343. Beide hebben 14 512 regels en per concept exact evenveel atomen, dus de
inhoud loopt niet uiteen; van de 1698 atomen verschillen er 335 in hun naam. De oorzaak staat
in de `FormalAmpersand.Origin`-atomen, die het absolute pad van het bronbestand dragen:

```
commando:  …/verg-kernmodel/model.adl:103:4
endpoint:  /tmp/ampersand-serve91586-259.adl:103:4
```

Elk verzoek krijgt een eigen tijdelijk bestand, en de gegenereerde namen (`FORM…`,
`BoxItem…`, `FieldDef…`) worden uit die oorsprong afgeleid. Daarom verschilt het endpoint ook
van zichzelf: twee identieke verzoeken achter elkaar leverden een verschil op teken 8231,
regel 183 (`scratchpad/herhaal.sh`). Het commando is wél reproduceerbaar zolang pad én
bestandsnaam gelijk blijven; verandert alleen de map, dan verschilt de uitvoer eveneens.

Wat het commit-bericht over de implementatie zegt, bevestig ik wel. `Population.hs` regel 44
schrijft `populationToJSON env fSpec` naar het bestand, en `Serve.hs` geeft dezelfde
uitdrukking terug in het antwoord. Het verschil zit uitsluitend in de fSpec, die uit een ander
pad is opgebouwd.

Op het triviale script (`CONTEXT T ENDCONTEXT`) komt geen enkel pad in het antwoord voor; de
gelijkheid die het commit-bericht meldt, geldt dus voor scripts zonder oorsprongsatomen.

### Claim 4 — "`ampersand check` faalt terwijl `ampersand proto` slaagt"

Bevestigd voor het standaardrecept, met een nuance die het beeld verandert. Met v5.9.7 geeft
`check RAP4.adl` exit 10 en vijf fouten in `src/PrototypeContextBridge.adl` over
`sessionAllowedRoles` (regel 30) en `sessionActiveRoles` (regels 37, 41 en 43), terwijl
`proto --no-frontend …` op hetzelfde model exit 0 geeft. Met het recept erbij verdwijnt het
verschil: `check --build-recipe Prototype RAP4.adl` geeft exit 0 en besluit met "This script
of RAP4 contains no type errors and no population errors."

### De vlaggen en de pin van T1

`Testing/run-all.sh` regel 63–66 spiegelt `RAP4/Dockerfile.v2` regel 45–48: dezelfde compiler
`ampersandtarski/ampersand:v5.9.7` en dezelfde vlaggen `proto --no-frontend … --crud-defaults
cRud`, waar de Dockerfile er `--verbose` bij zet. Voor die image klopt de bewering. Zij klopt
sinds commit `3a276ce` van vannacht; bij `76ea58d`, toen het commit-bericht werd geschreven,
stond `Dockerfile.v2` nog tweemaal op `:local` en was de compiler achter T1 een andere dan die
van de image.

De image die uitrolt, bouwt anders. `.github/workflows/Deploy_workflow.yml` regel 58 bouwt
`./RAP4/Dockerfile`, en dat bestand begint op regel 4 bij `prototype-framework:v1.18.1`.
De compilerregel in dat bestand staat uitgecommentarieerd (regels 33–34), dus de bouw gebruikt
de `ampersand` die in het framework-image zit:

```
docker run --rm --entrypoint ampersand ampersandtarski/prototype-framework:v1.18.1 --version
Ampersand-v4.7.7 [2ec5b6dbd933f24fb7a1cce1ed63a1c8c55229ed:refs/tags/v4.7.7]
```

Het bouwcommando daar luidt `ampersand proto RAP4.adl --proto-dir /var/www --build-recipe RAP
--verbose` (regels 41–44): een ander recept, geen `--no-frontend` en geen `--crud-defaults`.
T1 groen zegt daarmee iets over de v2-image en niet over de image die vanaf `main` naar
staging gaat.

### Kan elke nieuwe toets falen?

Ik heb dit op kopieën in de scratchpad aangetoond; aan de originelen is niets veranderd.
`bash -n` op `Testing/run-all.sh` en op `.githooks/pre-commit` geeft beide keren exit 0.

T0 kan rood worden. Eén kapotte `kustomization.yaml` in de kopie levert exit 1 met de naam van
de overlay en de fout van `kustomize` erbij (`scratchpad/faal-t0.sh`). Met twéé kapotte
overlays meldt het harnas er één en eindigt daarna, zonder zijn eigen regel "ROOD: T0: niet
elke overlay bouwt" (`scratchpad/faal-t0b.sh`, exit 1, één gemelde overlay). De oorzaak zit in
regel 10 (`set -euo pipefail`) samen met regel 47: de diagnostische pijp
`kustomize build "$d" 2>&1 | head -3 | sed …` erft de foutcode van `kustomize`, waarop `set -e`
de run afbreekt. De teller `stuk` en de aanroep van `faal` worden daardoor niet bereikt.

Na zo'n rode T0 blijven de geleende secrets staan. `faal` doet `exit 1`, en de
`trap opruimen RETURN` op regel 40 vuurt bij een `exit` niet. In de kopie stonden na de rode
run nog `deployment/kubernetes/base/rap/database/mariadb/.env.secrets` en
`…/database/rap/.env.secrets`. Beide vallen onder `.gitignore` regel 13 (`.env.*`), dus
`git status` toont ze niet.

Zonder gereedschap meldt het harnas groen. In de kopie mét twee kapotte overlays gaf
`PATH=/usr/bin:/bin bash Testing/run-all.sh` het volgende, met exit 0:

```
kustomize ontbreekt, T0 overgeslagen
docker ontbreekt, T1 overgeslagen
Harnas groen tot en met T1
```

In de pijplijn speelt dit voor T0 niet: `journeys.yml` installeert `kustomize` in een eigen
stap vóór de T0-stap. Die workflow draait T1 niet.

De grendel op de tag `:local` werkt. In een schone testrepo weigert de hook een commit die
`FROM ampersandtarski/ampersand:local` toevoegt op branch `feature/proef`, met de tekst "Een
image met de tag :local hoort niet op branch feature/proef". Dezelfde wijziging op
`spike/proef` gaat door (`scratchpad/hooktest2.sh`, gevallen B en C).

De T1-grendel in de hook werkt, en kijkt naar de werkboom. Een `.adl` met
`RELATION kapot_naam[A*B]` erin wordt geweigerd zolang de werkboom die regel ook bevat (geval
F). Zet ik de kapotte versie alléén in de index en herstel ik de werkboom met
`git show HEAD:… > …`, dan bouwt de hook de gezonde werkboom, laat de commit door, en bevat de
commit het model dat niet bouwt (`scratchpad/hookt1b.sh`, geval G). De hook gebruikt op regel
50 `$WORTEL/RAP4` en niet de inhoud van de index.

De T0-grendel in de hook leent de voorbeeldsecrets niet. In een verse kloon zonder
`.env.secrets` voegde ik één commentaarregel toe aan
`deployment/kubernetes/base/enroll/kustomization.yaml`. De hook noemde daarop 17 overlays die
niet bouwen — de overlay die ik aanraakte hoorde daar niet bij — en weigerde de commit met
"T0 is rood; de commit gaat niet door" (`scratchpad/hooktest5.sh`, exit 1). Datzelfde getal 17
van 33 mat ik langs een eigen lus rechtstreeks in de repo, met alle 33 groen zodra de
voorbeeldsecrets er staan. `run-all.sh` lost dit op de regels 33–40 op, `journeys.yml` in zijn
T0-stap, en de hook nog niet.

Mijn eerste opzet van deze proef mat iets anders dan zij beweerde. Het bestand
`deployment/kubernetes/base/enroll/kustomization.yaml` eindigt zonder regelovergang, dus mijn
`printf '# commentaar\n' >>` plakte aan de laatste waarde vast en brak de YAML. Dat is
dezelfde valkuil die `.gitattributes` trof. Met een voorafgaande regelovergang komt de proef
uit op de 17 hierboven.

### De metingenreeks

`Testing/meet-heenweg.py` is met commit `7844f77` meegekomen. De run die om 00:06:39 begon,
eindigde tijdens mijn onderzoek om 00:15 en leverde de eerste regel van `docs/metingen.yml`,
die sindsdien in commit `6d03a79` vastligt:

```
- {"datum": "2026-09-09", "meting": "heenweg",
   "corpus": "/Users/stef/git/Ampersand-daemon/testing/Travis/testcases",
   "scripts_totaal": 203, "enkelvoudig": 200, "geslaagd": 197, "gefaald": 3, "stuk": 0,
   "overgeslagen_include": 3, "dekking_procent": 98.5, "duur_seconden": 558.8}
```

De drie scripts die een `ok: false` teruggaven, staan in `/tmp/heenweg-fouten.txt`:
`Check/EnforceTest1.adl`, `FuncSpec/testIssue1183.adl` en
`Parsing/shouldSucceed/Issue1183.adl`. Ik heb `docs/metingen.yml` niet aangemaakt en niet
aangeraakt; het verscheen uit de eigen achtergrondrun van de opdrachtgever, en mijn
beginmeting van `git status --porcelain` in die repo was leeg.

De regel noemt het corpus als pad. Wie deze meting later wil herhalen, heeft daarnaast de
commit van dat corpus nodig, want anders meet een volgende run tegen een andere lat.

### Wat er tijdens deze run bij kwam

Drie commits landden op `guardrails-v2` terwijl ik meette: `3a276ce`, `6d03a79` en `da14089`.
Twee waarnemingen daaruit horen bij wat ik bewaak.

De pin in `RAP4/Dockerfile.v2` staat nu op `ampersandtarski/ampersand:v5.9.7` en
`prototype-framework:v2.8.0`, waar eerst tweemaal `:local` stond. De vlaggen van T1 blijven
daarmee gelijk aan die van de image.

De `merge=union` voor de metingenreeks komt op dit moment op de verkeerde regel terecht. Het
oude `.gitattributes` eindigde zonder regelovergang, waardoor de nieuwe regel aan de vorige
vastplakte:

```
$ tail -1 .gitattributes
*.xls diff=exceldocs/metingen.yml merge=union

$ git check-attr -a docs/metingen.yml
(geen uitvoer)

$ git check-attr -a foo.xls
foo.xls: diff: exceldocs/metingen.yml
foo.xls: merge: union
```

In `Ampersand-daemon` landde tijdens deze run commit `8362d08c8`, die op claim 3 ingaat. Het
endpoint zet zijn script nu in een eigen map onder de systeem-tijdelijke map, met een naam die
uit een hash van de inhoud volgt, en neemt een optionele `name` in het verzoek aan. Het
commit-bericht meldt daarbij iets dat mijn proef niet raakte: met een naam van de aanroeper
kon de dienst een bestand van die aanroeper overschrijven en daarna verwijderen.

Twee dingen kan ik van die commit niet zelf vaststellen. De dienst op poort 8099 draaide op de
binary van 23:52:53, en op het moment dat ik dit schrijf luistert er niets meer op die poort,
dus de bewering "twee gelijke verzoeken leveren nu teken voor teken hetzelfde op" heb ik niet
nagemeten. En de gelijkheid met het commando blijft afhangen van het pad: de `Origin`-atomen
dragen straks `<systeem-tijdelijke map>/ampersand-serve-<hash>/script.adl`, zodat het commando
vanuit diezelfde map op diezelfde bestandsnaam moet draaien om dezelfde bytes te geven. Het
commit-bericht noemt dat zelf een migratievraag bij OK-30.

### De registers

`OK-30` bestaat en staat op regel 19 van `docs/ontwerp/Ontwerpkeuzes.md`, zoals `Serve.hs`
in zijn commentaar vermeldt. De telling "34" komt in geen enkel `.md`-bestand voor; zij staat
alleen in het commit-bericht van `76ea58d`. Beide werkstroombestanden laten zich lezen:
`journeys.yml` en `RAP.yml` leveren allebei een geldige YAML-boom op met de sleutels `name`,
`on` en `jobs`. `journeys.yml` heeft `workflow_call` in zijn `on`, en `RAP.yml` geeft
`Staging` een `needs: Journeys`.

## Overgenomen als claim

De binary achter poort 8099 meldt zichzelf als `daemon-split:2fbb984a4*`. Het sterretje
betekent een werkboom met wijzigingen ten tijde van de bouw om 23:52:53, en de commit
`99b9d378c` viel een minuut later. Dat de draaiende dienst exact de gecommitte broncode is,
kan ik niet uit de binary aflezen; ik ga ervan uit dat het zo is.

T3 en T4 heb ik niet gedraaid. De coördinator vroeg geen stack te starten of te stoppen, en
T3 bouwt de image van bijna vier gigabyte. Wat ik ervan las: `docker-compose.yml` kent een
service `rap4` die uit `RAP4/Dockerfile.v2` bouwt, en `Testing/Puppeteer/package.json` regel 7
zet `test` op `jest`, met de journeys in `Testing/Puppeteer/journeys`.

Of `journeys.yml` in GitHub Actions doet wat het belooft, weet ik alleen uit lezing. De
workflow is nog niet gedraaid, want de branch staat niet op `main` en er is geen pull request.

Van het bewijs dat elke nieuwe toets ooit één keer gefaald heeft, vond ik in de commits en de
documentatie alleen het geval van T1 op `main`. Voor T0, voor de grendel op de tag `:local` en
voor de T0- en T1-stappen in de hook leveren mijn eigen proeven van vannacht dat bewijs; vóór
deze run stond het nergens vast.

## Nog te doen

1. Het getal in het commit-bericht van `76ea58d` rechtzetten naar 33 overlays, of in de
   changelog vermelden dat de telling 33 is, zodat een latere lezer tegen het juiste getal
   afzet.
2. T1 laten dekken wat naar staging uitrolt: `Deploy_workflow.yml` regel 58 op
   `RAP4/Dockerfile.v2` zetten, of een tweede trap toevoegen die `RAP4/Dockerfile` bouwt met
   de compiler die daar in zit (Ampersand v4.7.7, recept `RAP`).
3. In `CLAUDE.md` bij "Het model bouwen: niet met `check`" vermelden dat
   `check --build-recipe Prototype` het model wél doorlaat, en waarom de keuze toch op `proto`
   viel; die afweging als overweging bij de betreffende ontwerpkeuze opnemen.
4. De uitkomst van commit `8362d08c8` nameten zodra de dienst weer luistert: twee gelijke
   verzoeken naast elkaar leggen, en bevestigen dat de hash over een herstart van de dienst
   heen dezelfde blijft. Diezelfde vergelijking daarna als regressietest in het harnas
   opnemen, met een script dat oorsprongsatomen bevat en met het commando dat vanuit dezelfde
   map op dezelfde bestandsnaam draait.
5. De vergelijking uit punt 4 vastleggen als toets die eerst één keer faalt, zodat vaststaat
   dat zij rood kan worden.
6. `run-all.sh` een rode uitslag laten geven wanneer `kustomize` of `docker` ontbreekt, zodat
   "Harnas groen" alleen na een echte meting verschijnt.
7. De diagnostische pijp in T0 (regel 45) zo schrijven dat `set -e` de lus niet afbreekt,
   zodat alle kapotte overlays in één run zichtbaar worden en de regel van `faal` verschijnt.
8. De opruiming van de geleende `.env.secrets` ook bij een rode T0 laten lopen, bijvoorbeeld
   met een `trap … EXIT` naast de bestaande `trap … RETURN`.
9. De hook zijn T0 dezelfde voorbeeldsecrets laten lenen als `run-all.sh`, zodat een commit in
   een verse kloon niet op 17 van de 33 overlays strandt.
10. De hook zijn T1 laten bouwen wat gecommit wordt, bijvoorbeeld via
    `git checkout-index` naar een tijdelijke map, zodat een gedeeltelijke stage dezelfde
    inhoud toetst als de commit.
11. In `.gitattributes` een regelovergang zetten vóór `docs/metingen.yml merge=union`, en de
    werking daarna bevestigen met `git check-attr -a docs/metingen.yml`.
12. De regel in `docs/metingen.yml` de commit van het corpus meegeven naast het pad, zodat een
    volgende meting tegen dezelfde referentieset afgezet kan worden.
13. `journeys.yml` aanvullen met T1, of vastleggen waarom de pijplijn het model niet met de
    gepinde compiler bouwt.
14. De drie scripts uit `/tmp/heenweg-fouten.txt` als vaste lijst in de repo opnemen, zodat
    zichtbaar blijft welke gevallen de heenweg nog niet aankan.
15. Het endpoint een andere HTTP-status dan 200 laten geven bij `{"ok": false}`, zodat een
    client die alleen de status leest de diagnostiek niet voor populatie aanziet.
16. De kop van `run-all.sh` (regel 4) aanpassen: T1 draait een container, terwijl er "alles
    wat zonder containers kan (T0, T1)" staat.
17. Toetsen wat er gebeurt bij twee gelijktijdige verzoeken met dezelfde inhoud. Zij delen na
    `8362d08c8` één map, en `bracket` ruimt die op zodra het eerste verzoek klaar is, terwijl
    het tweede er dan nog uit kan lezen.
18. Een regelovergang zetten aan het eind van
    `deployment/kubernetes/base/enroll/kustomization.yaml`, zodat een toevoeging aan het eind
    niet aan de laatste waarde vastplakt.

## Nieuw ten opzichte van wat de coördinator meegaf

Nieuw zijn: de telling 33 in plaats van 34; het verschil tussen T1 en de image die uitrolt
(v5.9.7 tegenover v4.7.7, andere vlaggen); dat `check --build-recipe Prototype` het model wél
doorlaat; dat het endpoint op `Kernmodel.adl` 335 van de 1698 atomen anders benoemt en niet
met zichzelf overeenkomt; de vier waarnemingen aan `run-all.sh` (groen zonder gereedschap,
stoppen bij de eerste overlay, ontbrekende `faal`-regel, achtergebleven secrets); de twee
waarnemingen aan de hook (werkboom in plaats van index, 17 van 33 overlays rood zonder
secrets); dat de `merge=union` in `.gitattributes` op `*.xls` terechtkomt in plaats van op
`docs/metingen.yml`; dat de metingenregel het corpus alleen als pad noemt; en dat de lopende
wijziging in `withTmpScript` het antwoord met zichzelf laat overeenkomen zonder de map vast te
leggen.

Niet opnieuw gemeld, zoals gevraagd: dat het model van `main` niet met v5.9.7 bouwt (wel
zelf nagemeten en bevestigd, want claim 2 vroeg erom), dat `/population` geen `INCLUDE`
aankan, en de duur van een script van 705 regels.

## Bewijs dat er niets veranderd is

Aan het begin van de run was `git status --porcelain` leeg in `RAP-guardrails` en in
`Ampersand-daemon`, en telde `RAP` 58 regels. Aan het eind:

```
$ git -C ~/git/RAP-guardrails status --porcelain
(leeg)

$ git -C ~/git/Ampersand-daemon status --porcelain
(leeg)

$ git -C ~/git/RAP status --porcelain | grep wachters
 M docs/wachters/2026-09-09-correctheidswachter.md

$ git -C ~/git/RAP status --porcelain | wc -l
57
```

De enige regel die door mij bij kwam, is dit bestand zelf, dat de opdrachtgever tijdens de run
al eens vastlegde in commit `7e17540` en dat ik daarna nog heb bijgewerkt. Alles wat verder in
de drie repositories bewoog, kwam uit zijn eigen commits van vannacht. `docs/metingen.yml` in
`RAP-guardrails` verscheen uit de achtergrondrun van de opdrachtgever en ligt sinds commit
`6d03a79` vast. Al mijn scripts, kopieën en testrepo's staan in de scratchpad van deze sessie.
