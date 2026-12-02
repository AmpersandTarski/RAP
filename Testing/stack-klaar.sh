#!/usr/bin/env bash
# Wacht tot de lokale stack antwoordt, en installeer de database als zij leeg is.
#
#   Testing/stack-klaar.sh [basis-url]     (standaard http://localhost:8088)
#
# Een verse stack heeft een lege database: de backend antwoordt dan eerst
# "Cannot connect to the database" en daarna "Try reinstalling the application".
# Het harnas (T4) en de workflow journeys.yml roepen dit script aan, zodat beide
# dezelfde begintoestand krijgen. admin/installer mag alleen omdat de compose in
# ontwikkelmodus draait (AMPERSAND_PRODUCTION_MODE=false).
set -uo pipefail

BASIS="${1:-http://localhost:8088}"
NAV="$BASIS/api/v1/app/navbar"

for _ in $(seq 1 100); do
  antw="$(curl -s "$NAV" 2>/dev/null || true)"
  case "$antw" in
    *"Try reinstalling"*)
      curl -fsS "$BASIS/api/v1/admin/installer?defaultPop=true" | grep -q "successfully reinstalled" \
        || { echo "stack-klaar: de installatie van de database mislukt" >&2; exit 1; }
      echo "stack-klaar: database geïnstalleerd"
      exit 0 ;;
    *'"navs"'*)
      echo "stack-klaar: RAP antwoordt"
      exit 0 ;;
  esac
  sleep 3
done
echo "stack-klaar: RAP antwoordt niet binnen vijf minuten" >&2
exit 1
