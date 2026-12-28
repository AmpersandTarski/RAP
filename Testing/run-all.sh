#!/usr/bin/env bash
# Het regressieharnas van RAP, in oplopende zwaarte.
#
#   ./Testing/run-all.sh            draait alles wat zonder containers kan (T0, T1)
#   ./Testing/run-all.sh --tot T3   draait tot en met de image-bouw
#   ./Testing/run-all.sh --tot T4   draait ook de journeys tegen de lokale stack
#
# Elke trap stopt de hele run zodra zij rood is, zodat de eerste fout de fout is
# die je leest. De trappen staan beschreven in docs/plan-atlas-als-editor.md, par. 5.
set -euo pipefail

WORTEL="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$WORTEL"

TOT="${2:-T1}"
[ "${1:-}" = "--tot" ] || TOT="T1"

COMPILER="${RAP_COMPILER_IMAGE:-ampersandtarski/ampersand:v6.10.1}"
GRENDEL="/tmp/rap-stack.lock"

groen() { printf '\033[32m%s\033[0m\n' "$1"; }
rood()  { printf '\033[31m%s\033[0m\n' "$1"; }
kop()   { printf '\n=== %s ===\n' "$1"; }

faal() { rood "ROOD: $1"; exit 1; }

# --- T0: verwijst de uitrol nergens naar iets dat niet bestaat? --------------
t0() {
  kop "T0  kustomize build op elke overlay"
  command -v kustomize >/dev/null || { echo "kustomize ontbreekt, T0 overgeslagen"; return 0; }
  # Een verse kloon of worktree draagt de gitignorede .env.secrets niet. Zonder
  # die bestanden faalt kustomize op iets dat niets met de wijziging te maken
  # heeft, dus vullen we ze tijdelijk uit het voorbeeld en ruimen ze daarna op.
  local geleend=()
  while IFS= read -r v; do
    local echt="${v%example.env.secrets}.env.secrets"
    if [ ! -f "$echt" ]; then cp "$v" "$echt"; geleend+=("$echt"); fi
  done < <(find deployment -name "example.env.secrets")
  opruimen() { local f; for f in "${geleend[@]:-}"; do [ -z "$f" ] || rm -f "$f"; done; }
  trap opruimen RETURN

  local stuk=0
  while IFS= read -r k; do
    local d; d="$(dirname "$k")"
    if ! kustomize build "$d" >/dev/null 2>&1; then
      rood "  $d"
      kustomize build "$d" 2>&1 | head -3 | sed 's/^/    /'
      stuk=1
    fi
  done < <(find deployment/kubernetes -name kustomization.yaml | sort)
  [ "$stuk" -eq 0 ] || faal "T0: niet elke overlay bouwt"
  groen "T0 groen"
}

# --- T1: bouwt het model met de gepinde compiler? ---------------------------
# Niet `ampersand check` zonder recept: dat laadt PrototypeContext niet, terwijl
# RAP's brug naar de framework-rollen daarnaar verwijst. Met --build-recipe
# Prototype slaagt check wel. Hier draait het bouwcommando met dezelfde vlaggen
# als de Dockerfile, omdat dat ook de generatie zelf beproeft.
t1() {
  kop "T1  ampersand proto met de gepinde compiler"
  command -v docker >/dev/null || { echo "docker ontbreekt, T1 overgeslagen"; return 0; }
  local uit; uit="$(mktemp -d)"
  if docker run --rm --platform linux/amd64 \
       -v "$WORTEL/RAP4:/w" -v "$uit:/out" -w /w "$COMPILER" \
       proto --no-frontend RAP4.adl --proto-dir /out --crud-defaults cRud \
       > "$uit/log.txt" 2>&1; then
    groen "T1 groen  ($(grep -c 'warning:' "$uit/log.txt" || true) waarschuwingen)"
    rm -rf "$uit"
  else
    tail -20 "$uit/log.txt" | sed 's/^/    /'
    rm -rf "$uit"
    faal "T1: het model bouwt niet"
  fi
}

# --- T3: bouwt de image? ----------------------------------------------------
t3() {
  kop "T3  docker compose build"
  command -v docker >/dev/null || { echo "docker ontbreekt, T3 overgeslagen"; return 0; }
  docker compose build rap4 >/dev/null 2>&1 || faal "T3: de image bouwt niet"
  groen "T3 groen"
}

# --- T4: doet RAP het nog voor een gebruiker? -------------------------------
# Eén stack per machine, dus een grendel. mkdir slaagt precies één keer, ook als
# twee sessies het tegelijk proberen; flock bestaat niet op macOS.
t4() {
  kop "T4  Puppeteer-journeys tegen de lokale stack"
  command -v docker >/dev/null || { echo "docker ontbreekt, T4 overgeslagen"; return 0; }
  if ! mkdir "$GRENDEL" 2>/dev/null; then
    faal "T4: de grendel $GRENDEL staat; een andere sessie gebruikt de stack"
  fi
  trap 'rmdir "$GRENDEL" 2>/dev/null || true' EXIT
  docker compose up -d >/dev/null 2>&1 || faal "T4: de stack start niet"
  Testing/stack-klaar.sh || { docker compose down >/dev/null 2>&1; faal "T4: de stack wordt niet klaar"; }
  ( cd Testing/Puppeteer && npm test ) || { docker compose down >/dev/null 2>&1; faal "T4: een journey is rood"; }
  docker compose down >/dev/null 2>&1
  rmdir "$GRENDEL" 2>/dev/null || true
  trap - EXIT
  groen "T4 groen"
}

t0
t1
case "$TOT" in
  T0|T1) ;;
  T3) t3 ;;
  T4) t3; t4 ;;
  *) faal "onbekende trap: $TOT" ;;
esac

echo
groen "Harnas groen tot en met $TOT"
