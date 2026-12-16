# Lessen van RAP

## De Atlas en zijn foutmeldingen

De Atlas is de editor in RAP waarin een gebruiker een Ampersand-script als populatie bewerkt.
Een typefout of een andere fout die de compiler signaleert,
verschijnt in de Atlas als een overtreding van een procesregel, en een invariant houdt haar niet tegen.
Stef op 6 december 2026:
"De atlas bevat wel degelijk termen die niet kloppen, want anders kan hij geen foutmeldingen geven.
De gebruiker moet ook fouten kunnen maken en laten staan.
Dus de invarianten van FormalAmpersand, die overeenkomen met typefouten en andere fouten die de compiler signaleert,
komen als procesregels in Ampersand.
De gebruiker kan ze dan oplossen als hij of zij de tijd rijp acht, maar kan intussen gewoon door-editen."
De uitzondering is de parser van termen.
Een term die als tekst in een veld staat, wordt in dezelfde transactie geparseerd,
en een term met een parseerfout leidt tot een rollback.
Stef dezelfde avond: "Dit moet als transactie gebeuren, zodat de atlas alleen een correct geparseerde term kan opslaan.
Dat is dus wel een echte invariant: de parser mag geen fouten hebben of anders rollbacken."

Een fout die FormalAmpersand zelf met een regel kan signaleren, signaleert FormalAmpersand,
en alleen de rest gaat naar de typechecker in de digital twin.
Stef op 6 december 2026: "Ik wil er zoveel mogelijk door FormalAmpersand laten genereren om de digital twin te ontlasten.
Alleen fouten die FormalAmpersand niet kan signaleren moet je de digital twin laten doen,
zodat de gebruiker all fouten krijgt."
FormalAmpersand heeft al regels die dit doen, en een sessie bouwt daarop voort.
Een regel die zij toevoegt of verandert, krijgt een bewijs in Lean dat zij correct is.
Lukt het niet een correcte regel te formuleren, dan gaat de term uit de Atlas naar de digital twin,
en de foutmeldingen of het resultaat gaan terug naar de Atlas.
Stef dezelfde avond: "In FormalAmpersand zitten al de nodige regels die precies dit doen.
Maak daar gebruik van.
Als je een regel toevoegt of verandert in Ampersand, maak dan een Lean bewijs om zeker te weten dat het correct is."

De lijst van fouten die de Atlas moet kunnen melden, komt uit de Haskell-broncode van de compiler,
uit de fouten van `pExpr2aExpr`, en elk daarvan wordt een procesregel.
Op 6 december 2026 had een sessie de fouten geteld aan 136 scripts die bij `check` falen.
Stef vroeg daarop: "Hoe heb je gemeten wat alle compile-time fouten zijn?
Dat moet je uit de Haskell broncode afleiden.
Het gaat om de fouten van pExpr2aExpr.
Die moeten allemaal een procesregel zijn."
De typechecker van de compiler is daarbij het vaste punt,
waaraan FormalAmpersand en het artikel over typechecken worden gelijkgetrokken.
Stef op 7 december 2026: "Ik ben erg tevreden over de typechecker in de compiler,
dus die wil ik graag als vast punt, als benchmark, neerzetten."
Dat vaste punt is de compiler met één correctie erin:
waar de meet van twee concepten op twee manieren kan uitvallen,
meldt hij een dubbelzinnigheid in plaats van "Cannot match".
Stef later die ochtend: "De foutmelding was er al, maar "Cannot match" is in dit geval niet de juiste tekst.
Hij kan zelfs op twee manieren matchen.
En dat laatste is het probleem, dus hij moet een dubbelzinnigheid melden. [...]
Het vaste punt wordt dus de compiler met deze correctie erin."

## Productie

RAP heeft geen productie-site, bij de Open Universiteit noch bij Ordina (Sopra Steria).
Een uitrol, een merge naar `main` of een release raakt dus geen data van gebruikers,
en informatie over die productieomgevingen mag uit de repository weg.
Stef op 13 december 2026:
"Er is op dit moment geen productie-site van RAP, noch op de OU noch bij Ordina (Sopra Steria).
Je mag dus alle informatie over die producties uit de repo opruimen en RAP mergen en releasen."
De opruiming staat op de tak `atlas-basis` in commit f579b41, met de tag `archief/uitrol-ou-ordina` als laatste stand.
Tot die tak in `main` is samengevoegd, beschrijven `docs/deployment-guide.md`, `docs/rap-deployment.md`
en `docs/preparing-azure.md` op `main` nog de uitrol naar de OU en Ordina.
