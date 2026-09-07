# Documentatie van RAP — leeswijzer

## De Atlas als editor (lopend werk)

- [plan-atlas-als-editor.md](plan-atlas-als-editor.md) — het uitvoeringsplan (september 2026): werkplaats, team, iteratielus, denklijnen, literatuuronderzoek. Begin hier.
- [architecture-interactive-editor.md](architecture-interactive-editor.md) — de doel-architectuur en het beslissingenlog D1–D25 (juni 2026).
- [solution-architecture/](solution-architecture/) — de door Ampersand gegenereerde solution-architectuur van FormalAmpersand, met het iteratierapport van de generator.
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
