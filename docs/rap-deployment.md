# Deployment of RAP

RAP is an information system that Ampersand generated from its own model, `RAP4/RAP4.adl`.
It lets a user upload an Ampersand script, compiles it, shows the result in the Atlas,
and can generate a prototype of the information system the script describes.
This page describes the parts a running RAP consists of.
[How to run RAP](deployment-guide.md) describes how to start them.

## The RAP image

`RAP4/Dockerfile` builds the image `ampersandtarski/ampersand-rap`.
It starts from `ampersandtarski/prototype-framework:v3.4.0`, the PHP framework that turns the output of the Ampersand compiler into a web application,
and which brings compiler v6.10.1 along.
The build compiles the RAP model twice: once into the PHP back end, and once into the Angular front end.
It also copies RAP's customizations into the framework (`RAP4/customizations/`),
among which the ExecEngine functions that compile a user's script.
The back end publishes an OpenAPI description at `/api/v1/openapi.json`.

## The containers

A running RAP has three parts, both in `docker-compose.yml` and in `deployment/kubernetes/base/rap`:

| Part | What it does |
| --- | --- |
| RAP (`rap4`) | The web application, from the RAP image. |
| Database | MariaDB, which holds RAP's population: accounts, scripts and their compiled metapopulation. |
| `ampersand-daemon` | The Ampersand compiler as a long-running service (`ampersand serve`, image `ampersandtarski/ampersand:v6.10.1`). RAP calls it at `http://ampersand-daemon:8080`; it is not reachable from outside. |

The compiler in the daemon is the same version as the one in the RAP image,
so a script means the same thing to both.

## User prototypes

When a user asks for a prototype of their script,
RAP starts a container from the image `ampersandtarski/rap4-user-prototype` (built from `RAP4USER/`)
with `docker run` under Docker Compose, or with `kubectl apply` on Kubernetes (`RAP_DEPLOYMENT=Kubernetes`).
On Kubernetes, a CronJob removes prototypes that are older than one hour.
The user-prototype image still builds on prototype-framework v1.18.1, and the journeys do not test this route.
Docker Hub has no `rap4-user-prototype` image (only its predecessor `rap4-student-prototype`),
so this route needs a build of `RAP4USER/` first.

## Kubernetes objects

| Object | Purpose | File |
| --- | --- | --- |
| RAP deployment, service and ingress | The web application, reachable through ingress-nginx. | `base/rap/rap-*.yaml` |
| MariaDB | RAP's database, with persistent storage. | `base/rap/database/` |
| ampersand-daemon | The compiler as an internal service. | `base/rap/daemon-*.yaml` |
| phpMyAdmin | Inspecting the database; reach it with `kubectl port-forward`. | `base/rap/phpmyadmin.yaml` |
| Elevated-rights service account | Lets RAP create user prototypes in the cluster. | `base/rap/elevated-rights-service-account.yaml` |
| User-prototype preload and cleanup | Keeps the prototype image on the nodes, and removes old prototypes every hour. | `base/rap/user-prototype-*.yaml` |
| Enroll | A demonstration information system. | `base/enroll/` |
| Ingress-nginx, cert-manager, monitoring | Cluster-wide pieces. | `general/` |

An overlay under `overlays/` patches what differs per environment: host names, certificate issuer and secrets.
[Kubernetes terminology](kubernetes-terminology.md) explains the Kubernetes terms used here.
