#!/bin/bash
# Draai `ampersand check` op elk script in de testset van de compiler dat moet falen,
# en bewaar de uitvoer per script in <uitmap>. Daarna deelt indeling.py ze in.
#   AMPERSAND=<binary> AMPERSAND_SRC=<kloon van Ampersand> draai.sh <uitmap>
AMP=${AMPERSAND:-ampersand}
SRC=${AMPERSAND_SRC:-$HOME/git/Ampersand}
UIT=$(cd "$(dirname "$1")" && pwd)/$(basename "$1")
rm -rf "$UIT"; mkdir -p "$UIT"
"$AMP" --version > "$UIT/_versie.txt" 2>&1
cd "$SRC/testing" || exit 1
find . -ipath '*shouldfail*' -name '*.adl' -o -path '*ParserOrTypecheckFailures*' -name '*.adl' -o -path '*InvariantViolations*' -name '*.adl' | sort -u | while read -r f; do
  naam=$(echo "$f" | sed 's|^\./||; s|/|__|g')
  ( cd "$(dirname "$f")" && "$AMP" check "$(basename "$f")" ) > "$UIT/$naam.txt" 2>&1
  echo "$? $f" >> "$UIT/_exit.txt"
done
wc -l < "$UIT/_exit.txt"
