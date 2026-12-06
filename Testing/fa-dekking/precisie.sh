#!/bin/bash
# Grind correcte scripts uit de testset van de compiler en toets dat de proefregel
# in proef.py er geen schending in vindt (precisie).
#   AMPERSAND=<binary> AMPERSAND_SRC=<kloon van Ampersand> precisie.sh <werkmap> [script ...]
AMP=${AMPERSAND:-ampersand}
SRC=${AMPERSAND_SRC:-$HOME/git/Ampersand}
HIER=$(cd "$(dirname "$0")" && pwd)
WERK=$(cd "$(dirname "$1")" && pwd)/$(basename "$1"); shift
rm -rf "$WERK"; mkdir -p "$WERK"
for naam in "${@:-Kernmodel Arbeidsduur MetaModel Archimate1}"; do
 for n in $naam; do
  f=$(find "$SRC/testing" -name "$n.adl" | head -1)
  [ -n "$f" ] || { echo "$n: niet gevonden"; continue; }
  ( cd "$(dirname "$f")" && "$AMP" population "$(basename "$f")" --output-dir="$WERK" --build-recipe Grind --output-format json --verbosity error >/dev/null 2>&1 )
  pop="$WERK/${n}_generated_pop.json"
  [ -f "$pop" ] || { echo "$n: grind mislukt"; continue; }
  python3 "$HIER/proef.py" "$pop" "$WERK/$n-proef.adl"
  composities=$(grep -o '"Composition"' "$pop" | wc -l | tr -d ' ')
  uitslag=$("$AMP" check "$WERK/$n-proef.adl" 2>&1 | grep -E "no type errors|violation" | head -1)
  echo "$n: $composities composities; $uitslag"
 done
done
