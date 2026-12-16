#!/bin/bash
# Vergelijk compiler en typeregel na wijzigingen in CLASSIFY en MULTITABLE, op elke gegrinde populatie met ISA.
S=$(cd "$(dirname "$0")" && pwd); W0=${WERK:?zet WERK op een werkmap}
AMP=${AMPERSAND:?zet AMPERSAND op de compiler}
TA=${AMPERSAND_SRC:?zet AMPERSAND_SRC op de broncode van Ampersand}/AmpersandData/FormalAmpersand/Terms.adl
rm -rf "$W0/vsalle"; mkdir -p "$W0/vsalle"
find "$W0/precisie2" -name '*_generated_pop.json' | sort > "$W0/vsalle/lijst.txt"
n=0
while IFS= read -r pop; do
  n=$((n+1))
  if grep -q '"FormalAmpersand.isa\[' "$pop" && python3 -c "import json,sys; p=json.load(open(sys.argv[1])); sys.exit(0 if any(l['relation'].startswith('FormalAmpersand.isa[') and any(x['src']!=x['tgt'] for x in l['links']) for l in p['links']) else 1)" "$pop"; then
    naam=$(basename "$(dirname "$pop")")
    python3 "$S/verschil.py" "$TA" "$AMP" "$pop" "$W0/vsalle/w$n" 12 | sed "s|^|$naam |"
  fi
done < "$W0/vsalle/lijst.txt"
echo klaar
