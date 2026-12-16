# Deploywachter — 9 september 2026

Stand van de repo op het moment van meten: 9 september 2026, 00:19 uur.
De branch `main` staat op `7e0b5af` en `origin/main` op `8750554`; beide stonden stil.
De werkbanken liepen door: `guardrails-v2` van `7844f77` via `3a276ce` naar `da14089`,
en de werkmap `/Users/stef/git/RAP` (branch `feature/interactive-editor`) van `e65ea84`
naar `32263e7`. Waar een waarneming aan een commit hangt, staat die commit erbij, en bij
elke telling staat het moment waarop zij gedaan is.

## Wat is gevraagd, wat de vrager ermee wil, en waaronder gemeten is

Gevraagd is de straat te toetsen op het nachtwerk van 8 op 9 september en op de twee
commits die eerder die dag op `main` landden. De achterliggende wens is dat het werk aan
de Atlas-als-editor door kan zonder dat de uitrol naar `rap.cs.ou.nl` daaronder lijdt: er
moet een gate voor `main` staan die daadwerkelijk iets tegenhoudt, en de nieuwe
guardrails moeten op een andere machine hetzelfde doen als hier. Het werk is gedaan onder
vier aannames, die hieronder telkens terugkomen.

De eerste aanname is dat ik het cluster niet zie. Alles wat over de draaiende toestand op
Azure gezegd wordt, is afgeleid uit de manifesten en de workflows, niet uit `kubectl get`.
De tweede is dat ik niet naar buiten kan: of `imranismail/setup-kustomize@v2` bestaat en
of `ampersandtarski/rap4-user-prototype:2025-03-03` op Docker Hub staat, heb ik niet
kunnen vaststellen. De derde is dat ik niets heb uitgerold, gebouwd of gestart; gedraaid
zijn alleen `git` in leesmodus en `kustomize build`. De vierde is dat de werkmap tijdens
het onderzoek doorliep, dus de laatste paragraaf van dit stuk toont de stand van
`git status --porcelain` op het moment van afsluiten en niet van beginnen.

## Het antwoord dat het minst welkom is

De journeys-gate en de uitrol raken elkaar niet. `journeys.yml` start de stack uit
`docker-compose.yml`, en die bouwt `RAP4/Dockerfile.v2`: de v2-lijn met het Angular-front.
`Deploy_workflow.yml` bouwt op regel 57-58 `./RAP4/Dockerfile`, de v1-lijn
op `prototype-framework:v1.18.1`, en die image gaat naar staging en productie. Wat
de gate toetst, komt dus niet op de server, en wat op de server komt, is door de gate niet
aangeraakt.

Daarbij was de gate tot vanochtend vroeg aan deze machine gebonden. Toen de workflow
geschreven werd (`76ea58d`, 23:58) wees `RAP4/Dockerfile.v2` naar
`ampersandtarski/ampersand:local` en `ampersandtarski/prototype-framework:local`, twee
images die alleen hier liggen. Commit `3a276ce` (00:11) heeft ze op `v5.9.7` en `v2.8.0`
gezet, dus dat deel is opgelost. Wat er nog moet komen, is dat de straat zelf die
koppeling bewaakt, want de hook die `:local` weigert staat op geen enkele werkbank aan
(zie toets 3).

## De merges sinds de vorige merge

Sinds `8750554`, de laatste commit die op `origin/main` staat, zijn er vier commits op de
lokale `main` bijgekomen: `db27bd6`, `3a56597`, `3837a04` en `7e0b5af`. `git log --merges
8750554..main` geeft geen enkele regel, dus geen van de vier landde als merge-commit; de
eerste-ouderlijn is lineair. Het globale CLAUDE.md §7 vraagt om een expliciete
merge-commit per denklijn, met in het bericht de uitkomst van de gate. Diezelfde paragraaf
kent ook de soloregel: in een soloproject werk en commit je direct op `main`. Welke van
beide hier geldt, bepaalt of dit een bevinding is; RAP heeft meerdere sessies en
werkbanken naast elkaar, dus die keuze hoort in de project-CLAUDE.md te staan. Wat er nog
moet komen, is die keuze en, als de teamregel geldt, de gate-verantwoording in het
merge-bericht; nu draagt elk commit-bericht zijn eigen meting en is er geen plek waar de
gate van de denklijn als geheel staat.

De verantwoording per commit is er wel, en zij is grotendeels navolgbaar.

`3837a04` (hernoeming student naar user) meldt: "kustomize build slaagt op alle 34
kustomizations". Ik heb dat nagemeten door de map `deployment` uit die commit uit te
pakken en elke `kustomization.yaml` te bouwen. Alle overlays bouwen, zoals de commit
beweert. Het aantal dat ik tel is 33, niet 34: `git ls-tree -r --name-only 3837a04 |
grep -c kustomization.yaml` geeft 33, en `find` geeft er ook 33, zowel in
`/Users/stef/git/RAP/deployment` als in `/Users/stef/git/RAP-guardrails/deployment`,
waar het werk gedaan is. Genegeerde bestanden zitten daar niet tussen. Hetzelfde getal 34
staat in `76ea58d`. Wat er nog moet komen, is één telling die beide berichten deelt.

`7e0b5af` (rap.env als enige bron) meldt: "de container krijgt vóór en na deze commit
exact dezelfde acht variabelen met dezelfde waarden". Dat klopt, en ik heb het zelf
gemeten. Ik heb `deployment` uit `3837a04` en uit `7e0b5af` uitgepakt, elke overlay met
`kustomize build` gerenderd en de uitvoer paarsgewijs vergeleken. Het enige verschil in
alle 33 renders is dat vier sleutels van het inline `env`-blok naar de configmap
verhuizen: `AMPERSAND_DBNAME`, `AMPERSAND_DEBUG_MODE`, `AMPERSAND_LOG_CONFIG` en
`RAP_STUDENT_PROTO_LOG_CONFIG`, met dezelfde waarden. Samen met `DISABLE_DB_INSTALL`,
`AMPERSAND_PRODUCTION_MODE`, `AMPERSAND_SERVER_URL` en `RAP_DEPLOYMENT` zijn dat de acht
uit het bericht.

De redenering in datzelfde bericht wijst een andere kant op dan de render. Het bericht
zegt dat de instellingen "op twee plaatsen" stonden en dat "inline wint van envFrom, dus
de configmap bestuurde niets". De verwijderde `administration-configmap.yaml` bevatte
alleen `DISABLE_DB_INSTALL` en `AMPERSAND_PRODUCTION_MODE`; het inline blok bevatte de
zes andere. Er was dus geen overlap, en die twee sleutels werden vóór de commit wel
degelijk door de configmap bestuurd. De uitkomst van de commit blijft staan; de
motivering beschrijft een situatie die de manifesten niet tonen.

Eén overlay houdt na de commit twee bronnen voor dezelfde sleutel. Regel 20-21 van
`deployment/kubernetes/overlays/ou/staging/rap/rap-deployment.yaml` zet
`AMPERSAND_LOG_CONFIG` inline op `logging.debug.yaml`, terwijl de gegenereerde configmap
`logging.yaml` draagt. Inline heeft in Kubernetes voorrang, dus de waarde die staging
krijgt verandert niet. Wat er nog moet komen, is een keuze: de sleutel per omgeving
laten of hem uit `rap.env` halen, zodat er één plek is waar staging zijn logconfiguratie
vandaan haalt.

Naar `main` is niets gepusht. `git reflog show origin/main` heeft als jongste regel
`8750554 update by push`, dus de vier commits staan alleen lokaal en de regel uit §7 dat
een push naar een deploy-gekoppelde `main` toestemming van Stef vraagt, is niet
overtreden.

## De vijf toetsen uit de opdracht

### 1. De aanroep van journeys.yml vanuit RAP.yml

De aanroep zelf klopt. `RAP.yml` regel 14-16 definieert de job `Journeys` met `uses:
./.github/workflows/journeys.yml`, en `journeys.yml` regel 10-13 draagt `workflow_call`
naast `pull_request`. Een lokale herbruikbare workflow mag zo aangeroepen worden; er zijn
geen `inputs` of `secrets` nodig en er worden er ook geen meegegeven. Staging wacht via
`needs: Journeys` (regel 20) en Production wacht nog steeds op Staging via `needs:
Staging` (regel 32). Valt Journeys om, dan slaat GitHub Staging over en daarmee ook
Production.

Twee dingen vallen buiten die keten. `RAP.yml` regel 7-8 filtert op `paths: RAP4/**`, dus
een push naar `main` die alleen `deployment/**` raakt, start deze pijplijn niet en daarmee
ook de kustomize-toets niet. Precies dat is wat `3837a04` en `7e0b5af` deden. En
`RAPUsers.yml`, de tweede pijplijn, roept `Deploy_workflow.yml` rechtstreeks aan
zonder `needs: Journeys`; daar staat geen toets vóór de uitrol.

### 2. Is journeys.yml draaibaar in GitHub Actions?

Van de gebruikte actions zijn `actions/checkout@v4` en `actions/setup-node@v4` de
gangbare officiële; `imranismail/setup-kustomize@v2` is een externe action die in deze
repo verder nergens gebruikt wordt en die ik zonder netwerk niet heb kunnen verifiëren.
Wat er nog moet komen, is een controle of die tag bestaat, of anders een stap die
kustomize met een gepinde versie zelf ophaalt.

Het pad naar de lockfile klopt: `Testing/Puppeteer/package-lock.json` staat in git en
`cache-dependency-path` (regel 43) wijst er precies naar. Ook `working-directory:
Testing/Puppeteer` bij `npm ci && npm test` (regel 59-60) klopt met de plek van
`package.json`.

De stap `docker compose up -d` (regel 46) draait op het compose-bestand in de repowortel.
Dat bestand geeft de dienst `rap4` zowel een `image:` als een `build:`, en op een verse
runner is die image er niet. Compose bouwt hem dan uit `RAP4/Dockerfile.v2`. Sinds
`3a276ce` staan daar gepubliceerde basis-images in, dus de bouw kan slagen; hij vraagt wel
een volledige `ng build` van het Angular-front binnen de stap, zonder cache. De wachtlus
op regel 50-53 geeft daar vijf minuten voor, gerekend vanaf het moment dat compose klaar
is. Wat er nog moet komen, is een eigen bouwstap met `docker/build-push-action` en cache,
of een ruimere wachttijd.

De poort komt overeen: compose publiceert `8088:80` en `Testing/Puppeteer/config.js` regel
21 gebruikt `http://localhost:8088` als standaard.

De inlogstap is nagekeken en houdt stand. `globalSetup.js` regel 34-36 logt één keer in en
werpt een fout als dat niet lukt, met de gebruikersnaam `stefj` en het wachtwoord `welkom`
uit `config.js` regel 47-48. Dat account staat in de startpopulatie: `RAP4/src/RAP4.adl`
regel 15 doet `INCLUDE "RAP4.xlsx"` met de toelichting "Initial, minimal set of people and
accounts", en in de gedeelde tekenreeksen van dat werkboek staan zowel `stefj` als
`welkom`. Een verse database krijgt die populatie mee, want de gerenderde configmap zet
`DISABLE_DB_INSTALL` op `false`. Of het inloggen op zo'n verse database ook slaagt, heb ik
niet waargenomen: er is hier geen stack gestart.

### 3. De versiepins

| Wat | Versie | Waar |
| --- | --- | --- |
| Framework van de draaiende RAP | `prototype-framework:v1.18.1` | `RAP4/Dockerfile` regel 4 |
| Framework van de gebruikersprototypen | `prototype-framework:v1.18.1` | `RAP4USER/Dockerfile` regel 1 |
| Compiler in de v2-bouw | `ampersand:v5.9.7` | `RAP4/Dockerfile.v2` regel 14 (na `3a276ce`) |
| Framework in de v2-bouw | `prototype-framework:v2.8.0` | `RAP4/Dockerfile.v2` regel 18 (na `3a276ce`) |
| Compiler in het harnas en de hook | `ampersand:v5.9.7` | `Testing/run-all.sh` regel 18, `.githooks/pre-commit` regel 47 |
| Compiler op de zusterbranch | `ampersand:v5.9.7` | `RAP4/Dockerfile.v2` regel 12 op `incremental-evaluation` |
| Framework op de zusterbranch | `prototype-framework:v2.6.0` | `RAP4/Dockerfile.v2` regel 14 op `incremental-evaluation` |
| RAP-image in het compose-bestand op `main` | `ampersand-rap:2025-03-03` | `docker-compose.yml` regel 44 op `main` |
| RAP-image in de k8s-basis | `ampersand-rap:v2` | `deployment/kubernetes/base/rap/rap-deployment.yaml` regel 22 |
| RAP-image in de OU-overlays | `ampersand-rap:2025-03-03` | `overlays/ou/staging` en `overlays/ou/production`, regel 13 |
| Compiler in het serverstack-bestand | `ampersand:v5.6.0` | `docker-compose.deploy.yml` regel 94 (v2-lijn) |
| Enroll-image | `enroll:latest` | `base/enroll/enroll-deployment.yaml` regel 18 |

Twee punten daaruit. De compiler staat op drie plekken gelijk op `v5.9.7`, en regel 27 van
`CLAUDE.md` op `guardrails-v2` beschrijft diezelfde stand. Het framework staat op
`v2.8.0` op `guardrails-v2` en op `v2.6.0` op `incremental-evaluation`; de tabelregel
in `CLAUDE.md` regel 28 noemt voor het framework geen versie. Wat er nog moet komen, is één
versie voor beide branches en de versie ingevuld in die tabel.

De vraag naar `:local` op een branch die naar `main` kan: die staat er nog één keer. In
`deployment/kubernetes/base/rap/daemon-deployment.yaml` regel 19 op `guardrails-v2` staat
`ampersandtarski/ampersand-daemon:local`, en die basis wordt door elke overlay
overgenomen. Ik heb `kustomize build` op `overlays/ou/production` van `guardrails-v2`
gedraaid: alle 33 kustomizations bouwen, en regel 319 van de gerenderde uitvoer bevat
`image: ampersandtarski/ampersand-daemon:local`. In de Ampersand-repo (worktree
`~/git/Ampersand-daemon`, branch `daemon-split`, werkmap schoon) komt de naam
`ampersand-daemon` nergens voor, en `.github/workflows/release.yml` regel 36 publiceert
alleen `ampersandtarski/ampersand`. Wat er nog moet komen, is een bouw- en publicatiepad
voor het daemon-image met een versietag, vóór `daemon-deployment.yaml` in een overlay
belandt die het cluster raakt.

De grendel hiervoor zou bij déze merge aanslaan, als hij aanstond. `.githooks/pre-commit`
regel 21-22 leest de regels die een commit toevoegt, en omdat `daemon-deployment.yaml`
op `main` niet bestaat, staat die `:local`-regel bij het oplossen van de merge als toevoeging
in de index. De proefmerge hieronder geeft zeven conflicten, dus dit wordt een
conflict-oplossende commit, en daarbij draait git de `pre-commit`-hook.

Twee dingen staan die werking in de weg. `git config --get core.hooksPath` geeft in
`/Users/stef/git/RAP` én in `/Users/stef/git/RAP-guardrails` geen waarde, dus de hook
staat op geen van beide werkbanken aan. En een merge die géén conflict geeft, krijgt geen
`pre-commit`; een `pre-merge-commit` staat er niet. Wat er nog moet komen, is de hook
aanzetten (`git config core.hooksPath .githooks`), een `pre-merge-commit` ernaast, en
dezelfde controle als stap in `journeys.yml`, zodat zij ook geldt op een machine waar
niemand een hook zet.

### 4. De grendel op de compose-stack

`mkdir` werkt als grendel: de aanroep op `Testing/run-all.sh` regel 90 slaagt precies één
keer, ook als twee sessies hem tegelijk doen, zoals §7 vraagt. Op macOS bestaat `flock` niet, dus
deze vorm is er de draagbare tegenhanger van. De volgorde klopt ook: de `trap` op regel 93 wordt pas
gezet nádat de eigen `mkdir` geslaagd is, dus een sessie die de grendel niet krijgt, ruimt
die van een ander niet op.

De vrijgave bij een rode toets is gedekt. Een falende journey loopt via regel 95 naar
`faal`, dat `exit 1` doet, waarna de EXIT-trap `rmdir` uitvoert; hetzelfde geldt voor een
stack die niet start (regel 94) en voor Ctrl-C.

Twee dingen blijven open. Een sessie die met `kill -9` eindigt of een laptop die dichtgaat,
laat `/tmp/rap-stack.lock` staan, en in die map staat niets waaruit een volgende sessie
kan afleiden of het proces nog leeft; §7 vraagt om een grendel van een verdwenen proces
over te nemen. Wat er nog moet komen, is een `pid`-bestand in de grendelmap en een
controle met `kill -0`. En de grendel dekt `T4`, niet `T3`: `docker compose build` op
regel 80 draait erbuiten, evenals elke handmatige `docker compose up`.

Twee dingen daarnaast, in hetzelfde bestand. De opruimtrap van T0 (regel 40) is een
`RETURN`-trap; loopt T0 via `faal` naar `exit 1` op regel 51, dan draait zij niet en
blijven de geleende `.env.secrets` in de werkmap staan. En `T0`, `T1`, `T3` en `T4` geven
`return 0` met de melding "overgeslagen" wanneer `kustomize` of `docker` ontbreekt,
waarna het script afsluit met "Harnas groen tot en met T4". Wat er nog moet komen, is een
uitkomst die overslaan van slagen onderscheidt, zodat een groene regel altijd een meting
dekt.

### 5. Laten de twee commits op main de uitrol intact?

In de gerenderde manifesten wel: de container krijgt dezelfde acht variabelen met dezelfde
waarden, zoals hierboven nagemeten. In het cluster verandert er door `7e0b5af` niets,
want de straat past geen manifesten toe. `Deploy_workflow.yml` regel 93-97 doet uitsluitend
`kubectl set image`; `kubectl apply -k` komt alleen voor in `docs/deployment-guide.md`
regel 213 en 242, `docs/rap-deployment.md` regel 205 en 281. De nieuwe configmap bereikt
het cluster dus pas als iemand met de hand toepast, en tot dat moment draait daar de oude
`administration-configmap` met twee sleutels naast het oude inline blok.

Bij `3837a04` heeft dat een gevolg dat het noemen waard is. De hernoeming zet in
`RAPUsers.yml` regel 17-19 `deploymentName: user-prototype`, waarmee de uitrolstap
`kubectl set image deployment/user-prototype-staging` gaat aanroepen. Tenzij iemand de
hernoemde manifesten met de hand heeft toegepast, bestaat dat deployment in het cluster
nog onder de naam `student-prototype-staging`, en dan komt de stap niet door. Hetzelfde
geldt voor de image: de overlays wijzen naar `ampersandtarski/rap4-user-prototype:2025-03-03`
(bijvoorbeeld `overlays/general/production/rap/rap-deployment.yaml` regel 19), en of die
naam met die tag op Docker Hub staat, heb ik zonder netwerk niet kunnen vaststellen. Wat
er nog moet komen, is één toepassing van de hernoemde manifesten op staging vóór de
volgende push die `RAP4USER/**` raakt, of een tussenstap die de oude deployments verwijdert.

## De pins en de reproduceerbaarheid van de image

Dezelfde commit levert op dit moment niet noodzakelijk hetzelfde image.
`RAP4/Dockerfile` regel 22 haalt kubectl op via `stable.txt`, dus de versie hangt van
de bouwdatum af; regel 53-54 draait `npm update` gevolgd door `npm install` zonder
lockfile. `RAP4/Dockerfile.v2` regel 28 haalt kubectl op dezelfde manier op. Wat er nog
moet komen, is een vaste kubectl-versie en een `npm ci` op een meegeleverde lockfile.

Daarbij bouwt `Deploy_workflow.yml` de image twee keer: eerst in de staging-run met de
tags `staging-latest` en `staging-<sha>`, daarna in de production-run met
`production-latest` en `production-<sha>` (regel 60-62). Productie krijgt dus een nieuw
gebouwde image en niet de image die staging draaide. Wat er nog moet komen, is één bouw
per commit en een productiestap die alleen de tag verlegt.

Een grendel tegen gelijktijdige uitrol staat er nog niet. `grep -rn concurrency
.github/workflows/` geeft geen treffer, dus twee pushes naar `main` kort na elkaar kunnen
twee keer `kubectl set image` op hetzelfde deployment doen, en `RAP.yml` en `RAPUsers.yml`
kunnen tegelijk in dezelfde namespace werken. A-23 noemt `concurrency:` als de vorm
hiervoor; in VoedselVeurElkaar staat zij als `concurrency: productie`.

## De verschillen tussen de deployvarianten

| Onderwerp | Compose op `main` | Kubernetes op `main` |
| --- | --- | --- |
| Naam van de database | `AMPERSAND_DBNAME=rap4` (`docker-compose.yml` regel 60) | `AMPERSAND_DBNAME=rap` (`rap.env` regel 15) |
| Productiemodus | `AMPERSAND_PRODUCTION_MODE=${DISABLE_DB_INSTALL}` (regel 56) | twee losse sleutels, beide `false` (`base/rap/kustomization.yaml` regel 18-19) |
| Image van het gebruikersprototype | `rap4-student-prototype:2025-03-03` (regel 39 en 63) | `rap4-user-prototype:2025-03-03` (overlays, regel 19) |
| RAP-image | `ampersand-rap:2025-03-03` (regel 44) | `ampersand-rap:v2` in de basis, `2025-03-03` in de OU-overlays |
| Bron van de vaste instellingen | inline in het `environment:`-blok | `rap.env` via `configMapGenerator` |

`rap.env` regel 8-10 beschrijft zichzelf als bestand dat door Docker Compose via
`env_file:` én door kustomize gelezen wordt. Op `main` leest alleen kustomize het:
`git grep env_file main` geeft als enige treffer die commentaarregel zelf. Wat er nog
moet komen, is `env_file: deployment/kubernetes/base/rap/rap.env` op de dienst `rap4`,
en daarbij een besluit over `AMPERSAND_DBNAME`, want `rap` en `rap4` staan nu naast
elkaar terwijl het bestand de waarde als omgevingsonafhankelijk beschrijft.

Er staat nog een derde plek met dezelfde instellingen. `RAP_Environment` in de wortel is
een bestand onder versiebeheer met elf sleutels, waaronder `AMPERSAND_DBPASS`, en
`git grep RAP_Environment main` geeft geen enkele verwijzing ernaar. Wat er nog moet
komen, is dit bestand opruimen of documenteren waar het voor dient; zolang het
meegecommit wordt, staat er een wachtwoordsleutel in de repo.

De gate en de server verschillen ook in wat ze meten. `journeys.yml` regel 68 gooit met
`down -v` de volumes weg, terwijl `run-all.sh` regel 96 `docker compose down` zonder `-v`
doet. Een journey die lokaal op een gevulde database slaagt, draait in de pijplijn dus op
een lege.

## Productiedata bij een modelwijziging

`db27bd6` haalt het concept `ScriptVersion` weg en daarmee de relaties `version`,
`content` en `source`, en hertypeert de compile-artefacten van `ScriptVersion` naar
`Script`. Dat verandert het databaseschema dat de compiler genereert.

De gerenderde configuratie voor productie zet daar niets tegenover. In de uitvoer van
`kustomize build deployment/kubernetes/overlays/ou/production` staan op regel 105-106
`AMPERSAND_PRODUCTION_MODE: "false"` en `DISABLE_DB_INSTALL: "false"`. Beide stonden er al
vóór de twee commits van vandaag; zij komen niet uit `7e0b5af`. Een zoektocht naar een
back-up- of migratiestap (`git grep -lni "mysqldump|backup|migrat"` buiten de docs) levert
alleen treffers in de ACE-editorbibliotheek, dus in de straat staat zo'n stap niet.

Wat er nog moet komen, is een van deze twee vóór de v2-lijn naar `main` gaat: productie op
`AMPERSAND_PRODUCTION_MODE=true` met een expliciete migratiestap, of een
`mysqldump`-stap in de straat vóór de uitrol, met het terugzetten beschreven. Daarbij
hoort de vraag wat er met de bestaande scripts van gebruikers gebeurt wanneer
`ScriptVersion` verdwijnt; die vraag hoort in het merge-bericht van de denklijn beantwoord
te worden.

Nog één waarneming uit dezelfde renders: `AMPERSAND_SERVER_URL` heeft de waarde
`https://localhost` in elk van de gerenderde overlays, ook in `ou/production` en
`ou/staging`; `git grep -n AMPERSAND_SERVER_URL main -- deployment/kubernetes/overlays`
geeft geen treffer, dus geen enkele overlay overschrijft hem. Juist deze
sleutel bleef in `7e0b5af` inline staan met de motivering dat hij per omgeving verschilt.
Ook dit is bestaand en niet door deze commits ontstaan. Wat er nog moet komen, is
`https://rap.cs.ou.nl` respectievelijk `https://staging.rap.cs.ou.nl` in de OU-overlays,
of de sleutel naar `rap.env` verplaatsen als het framework hem al uit `RAP_HOST_NAME`
afleidt.

## De open branches en worktrees

Drie worktrees staan open; de tellingen hieronder zijn van 00:22.
De map `/Users/stef/git/RAP` draagt `feature/interactive-editor`, 55 commits voor op
`main`, met 58 regels in `git status --porcelain`.
De map `/Users/stef/git/RAP-guardrails` draagt `guardrails-v2`, 60 commits voor op `main`,
met een schone werkmap; de python-cache van de meetscripts die er eerder in stond, is door
`3a276ce` in `.gitignore` gezet. De map `/Users/stef/git/RAP-incremental-evaluation`
draagt `incremental-evaluation`, 41 commits voor, werkmap schoon. Daarnaast staat
`~/git/Ampersand-daemon` op `daemon-split` in de Ampersand-repo, met een schone werkmap.

Drie lokale branches zitten volledig in `main` en kunnen weg: `guardrails` (staat op
precies `7e0b5af`, dus gelijk aan `main`), `RAPtest` en `feature/remove-script-history`.
Nog open, met hun voorsprong op `main`: `documentation` (12), `feat/295-rap4-use-new-frontend`
(2), `names-and-labels` (37) en `staging-ou` (4), naast de drie worktree-branches.

De merge van `guardrails-v2` naar `main` heb ik droog laten proefdraaien met
`git merge-tree --write-tree`. Zeven bestanden geven een conflict:
`RAP4/customizations/bootstrap/files/ExecEngineFunctions.php`, `RAP4/src/Contexts.ifc`,
`RAP4/src/RAP4.ifc`, `RAP4/src/Scripts.adl`, `RAP4/src/Scripts.ifc`,
`deployment/kubernetes/base/rap/kustomization.yaml`
en `deployment/kubernetes/base/rap/rap-deployment.yaml`. De laatste twee zijn precies de
bestanden die `7e0b5af` herschreef, dus bij het oplossen daarvan komen de configmap-opzet
en de daemon-regels samen. De hernoeming student naar user geeft géén conflict: git
herkent de hernoeming, en de proefboom bevat alleen `user-prototype-*.yaml`, niet allebei
de namen.

## Waar een handstap in de straat zit

Drie plekken vragen een mens.

De manifesten in `deployment/kubernetes` worden nergens door een workflow toegepast; het
enige wat de straat op het cluster verandert, is `kubectl set image`. Daardoor lopen de
vastgelegde gewenste toestand en de draaiende toestand structureel uiteen: het manifest
zegt `ampersand-rap:2025-03-03`, de pijplijn zet `ampersand-rap:production-<sha>`, en een
`kubectl apply -k` zou de server naar de oudere image terugzetten.

De hook uit `.githooks/pre-commit` moet elke werkbank zelf aanzetten, en op beide
werkbanken staat hij nu uit.

De grendel `/tmp/rap-stack.lock` bestaat alleen op deze laptop, in dit ene script; twee
GitHub-runs of een collega met een eigen kloon merken er niets van. Dat is voor de runner
onschadelijk, en tegelijk betekent het dat de bescherming tegen twee gelijktijdige
uitrollen nergens in de straat zelf zit.

## Nieuw ten opzichte van wat de coördinator meegaf

Bekend was: `main` is deploy-gekoppeld; het model van `main` bouwt niet met de gepinde
compiler; de bestandsnamen student-prototype zijn hernoemd. Alles hierboven valt daarbuiten.
De punten die ik als nieuw aanmerk, zijn deze: de gate toetst `Dockerfile.v2` terwijl de
straat `Dockerfile` uitrolt; `ampersand-daemon:local` staat nog in de k8s-basis en heeft
geen publicatiepad; de hook staat op beide werkbanken uit en mist een `pre-merge-commit`;
het harnas meldt groen wanneer het gereedschap ontbreekt; de RETURN-trap
in T0 laat bij een rode T0 geleende bestanden staan; er is geen `concurrency:` in de
workflows; productie wordt opnieuw gebouwd in plaats van gepromoveerd; kubectl en npm
maken de bouw datumafhankelijk; de configmap uit `7e0b5af` bereikt het cluster niet via de
straat; de hernoeming raakt `kubectl set image` in `RAPUsers.yml`; de motivering in
`7e0b5af` over overlap tussen configmap en inline blok wordt door de render niet gedragen;
het aantal kustomizations is 33 en niet 34; `AMPERSAND_SERVER_URL` is overal `localhost`
en `ou/staging` heeft twee bronnen voor `AMPERSAND_LOG_CONFIG`; compose en kustomize
verschillen op databasenaam en prototype-image; `rap.env` beschrijft een compose-koppeling
die er nog niet is; `RAP_Environment` staat onder versiebeheer met een wachtwoordsleutel
en `main` draagt vier commits zonder merge-commit en zonder push; en de proefmerge van
`guardrails-v2` geeft zeven conflicten, waarvan twee in de uitrol.

## `git status --porcelain`

Van `/Users/stef/git/RAP` (branch `feature/interactive-editor`, `32263e7`), gemeten op
9 september 2026 om 00:22. De werkmap liep tijdens dit onderzoek door, dus dit is de
stand bij het afsluiten.

```
 M .github/workflows/RAPUsers.yml
 M .vscode/settings.json
 M RAP4/Dockerfile
 M RAP4/SIAMv4/SIAM_AccountSessionRoles.adl
 M RAP4/customizations/bootstrap/files/student-manifest-template.yaml
 M RAP4/customizations/public/app/ext/AceEditor/lib/ace/src-min-noconflict/mode-matlab.js
 M RAP4/customizations/public/app/ext/AceEditor/lib/ace/src-min-noconflict/mode-praat.js
 M RAP4/src/Scripts.adl
 M RAP4/src/Scripts.docadl
 M RAP4/src/Scripts.ifc
 M RAP4USER/Dockerfile
 M RAP4USER/README.md
 M RAP4USER/templates/README.md
 M RAP_Environment
 M Testing/Gatling/src/test/resources/io/gatling/tests/requests/correct_script_content.json
 M Testing/Gatling/src/test/resources/io/gatling/tests/requests/new_script_content.json
 M Testing/Puppeteer/README.md
 M Testing/SpecFlow/SpecFlowRAP/SpecFlowCalculator.Specs/Features/Prototype.feature
 M Testing/SpecFlow/SpecFlowRAP/SpecFlowCalculator.Specs/Features/RAPAtlas.feature
 M Testing/SpecFlow/SpecFlowRAP/SpecFlowCalculator.Specs/StepDefinitions/PrototypeStepDefinitions.cs
 M Testing/SpecFlow/SpecFlowRAP/SpecFlowCalculator.Specs/StepDefinitions/RAPAtlasStepDefinitions.cs
 M Testing/SpecFlow/SpecFlowRAP/SpecFlowCalculator.Specs/StepDefinitions/RAPStepDefinitions.cs
 D deployment-analysis/scenario.tex
 D deployment/kubernetes/base/rap/administration-configmap.yaml
 M deployment/kubernetes/base/rap/daemon-deployment.yaml
 M deployment/kubernetes/base/rap/kustomization.yaml
 M deployment/kubernetes/base/rap/rap-deployment.yaml
 M deployment/kubernetes/base/rap/student-prototype-cleanup.yaml
 M deployment/kubernetes/base/rap/student-prototype-deployment.yaml
 M deployment/kubernetes/overlays/general/dev/rap/kustomization.yaml
 M deployment/kubernetes/overlays/general/dev/rap/rap-deployment.yaml
 M deployment/kubernetes/overlays/general/dev/rap/student-prototype-cleanup.yaml
 M deployment/kubernetes/overlays/general/dev/rap/student-prototype-deployment.yaml
 M deployment/kubernetes/overlays/general/production/rap/kustomization.yaml
 M deployment/kubernetes/overlays/general/production/rap/rap-deployment.yaml
 M deployment/kubernetes/overlays/general/production/rap/student-prototype-cleanup.yaml
 M deployment/kubernetes/overlays/general/production/rap/student-prototype-deployment.yaml
 M deployment/kubernetes/overlays/general/staging/rap/kustomization.yaml
 M deployment/kubernetes/overlays/general/staging/rap/rap-deployment.yaml
 M deployment/kubernetes/overlays/general/staging/rap/student-prototype-cleanup.yaml
 M deployment/kubernetes/overlays/general/staging/rap/student-prototype-deployment.yaml
 M deployment/kubernetes/overlays/local/dev/rap/rap-deployment.yaml
 M deployment/kubernetes/overlays/ordina/production/rap/rap-deployment.yaml
 M deployment/kubernetes/overlays/ordina/staging/rap/rap-deployment.yaml
 M deployment/testpod.ps1
 M docs/deployment-guide.md
 M docs/docker-deployment-guide.md
 M docs/rap-deployment.md
?? .metals/
?? .scala-build/
?? "Event analysis RAP.xlsx"
?? Testing/Puppeteer/journeys/_drive.js
?? deployment/kubernetes/base/rap/rap.env
?? docker-compose.png
?? "docs/Gmail - Vraag thesis.pdf"
?? docs/solution-architecture/
?? docs/wachters/2026-09-09-deploywachter.md
?? docs/wachters/2026-09-09-registerwachter.md
```

Van `/Users/stef/git/RAP-guardrails` (branch `guardrails-v2`) op hetzelfde moment: de
uitvoer is leeg, want `3a276ce` heeft `__pycache__/` in `.gitignore` gezet.
