#!/bin/bash
# Toets de typeregels van FormalAmpersand op elk script dat moet slagen.
# Een script dat de compiler aanvaardt, mag geen schending geven. Uitvoer: één regel per script.
S=$(cd "$(dirname "$0")" && pwd); W0=${WERK:?zet WERK op een werkmap}
AMP=${AMPERSAND:?zet AMPERSAND op de compiler}
TA=${AMPERSAND_SRC:?zet AMPERSAND_SRC op de broncode van Ampersand}/AmpersandData/FormalAmpersand/Terms.adl
W=$W0/precisie2
rm -rf "$W"; mkdir -p "$W"
cd "$AMPERSAND_SRC/testing"
find . -path '*hould[SP]*' -name '*.adl' | grep -iv fail | sort > "$W/lijst.txt"
while IFS= read -r f; do
  sleutel=$(echo "$f" | tr '/' '_')
  uit="$W/$sleutel.d"
  mkdir -p "$uit"
  if ! "$S/grind.sh" "$PWD/$f" "$uit" >/dev/null 2>&1; then echo "GEEN-GRIND $f"; continue; fi
  pop=$(ls "$uit"/*_generated_pop.json 2>/dev/null | head -1)
  [ -n "$pop" ] || { echo "GEEN-POP $f"; continue; }
  python3 "$S/faregel.py" "$TA" "$pop" "$uit/regel.adl" || { echo "HARNAS-FOUT $f"; continue; }
  n=$(grep -o '"Composition"' "$pop" | wc -l | tr -d ' ')
  if "$AMP" check "$uit/regel.adl" > "$uit/check.txt" 2>&1; then
    echo "STIL $n $f"
  else
    echo "MELDING $n $f"
  fi
done < "$W/lijst.txt"
