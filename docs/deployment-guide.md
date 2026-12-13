# How to run RAP

RAP is the development environment for Ampersand: you write an Ampersand script,
RAP compiles it and shows the result in the Atlas.
There is no public RAP site at the moment, so you run RAP yourself.
This guide describes three ways: on your laptop with Docker Compose,
on a Kubernetes cluster, and with the image that each release publishes.

## On your laptop with Docker Compose

You need Docker (Docker Desktop, Rancher Desktop or Colima).
The RAP image is built for `linux/amd64`; on an Apple Silicon Mac it runs emulated.

```shell
git clone https://github.com/AmpersandTarski/RAP.git
cd RAP
docker compose up -d --build
```

The first build takes several minutes, because it compiles the RAP model and builds the Angular front end.
The database is empty at first. Install the schema and the initial population with:

```shell
curl 'http://localhost:8088/api/v1/admin/installer?defaultPop=true'
```

Then open <http://localhost:8088>.
The initial population contains demo accounts with the password `welkom`, such as `stefj`.
The installer resets the database, so run it again only when the model changed and the data may go.

`docker-compose.yml` starts three containers:
`rap4` (RAP itself), `rap4-db` (MariaDB) and `ampersand-daemon` (the Ampersand compiler as a service, which RAP calls internally).
[Deployment of RAP](rap-deployment.md) explains what each container does.

## On a Kubernetes cluster

The manifests are in `deployment/kubernetes/` and use Kustomize.
`base/` holds the application, `general/` the cluster-wide pieces (ingress-nginx, cert-manager, monitoring),
and `overlays/local/dev` an environment for a local cluster such as k3d, with the host names `rap.localhost` and `enroll.rap.localhost`.

```shell
for v in $(find deployment -name example.env.secrets); do cp "$v" "${v%example.env.secrets}.env.secrets"; done
kubectl apply -k deployment/kubernetes/general
kubectl apply -k deployment/kubernetes/overlays/local/dev
```

Fill in the `.env.secrets` files with real passwords before you apply them anywhere but on your own machine.
Every pull request checks that each kustomization builds (`kustomize build`); the manifests are not tested on a running cluster.
For a site of your own, add an overlay next to `local/dev` that sets your host names, certificate issuer and secrets.

## A release

A release publishes the image `ampersandtarski/ampersand-rap` on Docker Hub,
under its version number and under `latest`.
The workflow `.github/workflows/release.yml` starts when a GitHub release is published:
it runs the journeys first and pushes the image only when they pass.

```shell
gh release create v5.0.1 --target main --title "RAP v5.0.1" --notes "..."
```

A push to `main` deploys nothing.

## Earlier deployments

RAP used to run at the Open Universiteit and at Ordina, with Azure Kubernetes Service, Traefik and a deployment pipeline per site.
Those sites are gone, and so is their configuration in this repository.
The tag `archief/uitrol-ou-ordina` marks the last commit that still contains it.
