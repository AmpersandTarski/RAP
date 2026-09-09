# Documentatie van RAP — leeswijzer

## De Atlas als editor (lopend werk)

- [STAND.md](STAND.md) — **begin hier.** Eén pagina: wat werkt, wat nog niet, waar het werk staat en wat de volgende stap is.
- [plan-atlas-als-editor.md](plan-atlas-als-editor.md) — het uitvoeringsplan: doel, volgorde van de denklijnen, de maten waarmee we voortgang meten, en de open vraagstukken.
- [nacht/OCHTENDVERSLAG.md](nacht/OCHTENDVERSLAG.md) — wat er in de nacht van 8 op 9 september is gedaan, met de uitkomsten en de fouten die de wachters vonden.
- [architecture-interactive-editor.md](architecture-interactive-editor.md) — de doel-architectuur en het beslissingenlog D1–D25 (juni 2026). Beschrijft waar we heen willen; twee beslissingen lopen achter op de code.
- [wachters/](wachters/) — wat de wachters nagemeten hebben.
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
