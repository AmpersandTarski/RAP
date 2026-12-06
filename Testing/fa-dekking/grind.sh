#!/bin/bash
# Grind een script naar een FormalAmpersand-populatie in JSON: grind.sh <script.adl> <uitmap>
AMP=${AMPERSAND:?zet AMPERSAND op de compiler}
mkdir -p "$2"
cd "$(dirname "$1")" && "$AMP" population "$(basename "$1")" --output-dir="$2" --build-recipe Grind --output-format json --verbosity error
