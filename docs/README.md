# Documentatie van RAP — leeswijzer

## De Atlas als editor (lopend werk)

- [STAND.md](STAND.md) — **begin hier.** Eén pagina: wat werkt, wat nog niet, waar het werk staat en wat de volgende stap is.
- [plan-atlas-als-editor.md](plan-atlas-als-editor.md) — het uitvoeringsplan: doel, volgorde van de denklijnen, de maten waarmee we voortgang meten, en de open vraagstukken.
- [onderzoek/Typefouten-en-FormalAmpersand.md](onderzoek/Typefouten-en-FormalAmpersand.md) — welke fouten van de compiler RAP als procesregel kan melden (december 2026).
- [ontwerp/Ontwerpkeuzes.md](ontwerp/Ontwerpkeuzes.md) — het register van ontwerpkeuzes, OK-26 tot en met OK-35.
- [nacht/OCHTENDVERSLAG.md](nacht/OCHTENDVERSLAG.md) en [wachters/](wachters/) — verslagen van 7 tot 9 september, met de stand van toen.
- [architecture-interactive-editor.md](architecture-interactive-editor.md) — de doel-architectuur en het beslissingenlog D1–D25 (juni 2026). Beschrijft waar we heen willen; twee beslissingen lopen achter op de code.
- `../literature_search/` — het literatuuronderzoek bij het plan (spreadsheet, worklist, rapport).

## Deployment of RAP

The deployment of RAP is elaborated in the following topics:

[Prepare Azure Kubernetes Service (AKS)](preparing-azure.md)

Setting up an Kubernetes Cluster on Azure using the PaaS solution Azure Kubernetes Service (AKS)

[Prepare windows environment](preparing-windows.md)

Prepare Windows to connect to a Kubernetes Cluster, create resources, etc.

[RAP deployment](rap-deployment.md)

The architecture of a deployed instance on RAP, for both Docker-compose and Kubernetes.

[Gatling Testing](tests.md)

Testing RAP using the [Gatling test framework](https://gatling.io/).
