#!/usr/bin/env python3
"""Meet de heenweg: hoeveel scripts uit het corpus zet de taaldienst om in populatie?

Dit is de eerste helft van metriek 1. De tweede helft, de weg terug, sluit pas
zodra beide richtingen hetzelfde formaat spreken (aanname A3, denklijn 1).

    python3 Testing/meet-heenweg.py <corpusmap> [--dienst http://localhost:8099]

Schrijft één regel per script naar stdout en een samenvatting als YAML naar
docs/metingen.yml, zodat een latere meting ertegen af te zetten is.
"""
from __future__ import annotations

import argparse
import json
import pathlib
import subprocess
import sys
import time
import urllib.error
import urllib.request
from datetime import date


def scripts_die_moeten_slagen(wortel: pathlib.Path) -> list[pathlib.Path]:
    """Elk .adl-bestand in een map waarvan testinfo.yaml exitcode 0 verwacht."""
    gevonden: list[pathlib.Path] = []
    for info in sorted(wortel.rglob("testinfo.yaml")):
        tekst = info.read_text()
        if "exitcode: 0" not in tekst:
            continue
        gevonden.extend(sorted(info.parent.glob("*.adl")))
    return gevonden


def vraag_populatie(dienst: str, script: str, seconden: int = 120):
    verzoek = urllib.request.Request(
        f"{dienst}/population",
        data=json.dumps({"script": script}).encode(),
        headers={"Content-Type": "application/json"},
    )
    with urllib.request.urlopen(verzoek, timeout=seconden) as antwoord:
        return json.loads(antwoord.read())


def main() -> int:
    p = argparse.ArgumentParser()
    p.add_argument("corpus", type=pathlib.Path)
    p.add_argument("--dienst", default="http://localhost:8099")
    p.add_argument("--metingen", type=pathlib.Path, default=pathlib.Path("docs/metingen.yml"))
    a = p.parse_args()

    bestanden = scripts_die_moeten_slagen(a.corpus)
    if not bestanden:
        print("geen scripts gevonden", file=sys.stderr)
        return 2

    geslaagd, met_include, gefaald, stuk = [], [], [], []
    begin = time.time()
    for i, f in enumerate(bestanden, 1):
        tekst = f.read_text(errors="replace")
        naam = str(f.relative_to(a.corpus))
        if "INCLUDE" in tekst:
            # Het endpoint neemt één script aan; een INCLUDE verwijst naar een
            # buurbestand dat de dienst niet heeft. Apart tellen, niet als fout.
            met_include.append(naam)
            print(f"[{i:3}/{len(bestanden)}] include  {naam}")
            continue
        try:
            uit = vraag_populatie(a.dienst, tekst)
        except Exception as e:  # noqa: BLE001 — elke storing telt als stuk
            stuk.append((naam, str(e)[:80]))
            print(f"[{i:3}/{len(bestanden)}] STUK     {naam}: {str(e)[:60]}")
            continue
        if isinstance(uit, dict) and uit.get("ok") is False:
            gefaald.append(naam)
            print(f"[{i:3}/{len(bestanden)}] fout     {naam}")
        else:
            aantal = len(uit.get("atoms", [])) if isinstance(uit, dict) else 0
            geslaagd.append(naam)
            print(f"[{i:3}/{len(bestanden)}] ok       {naam}  ({aantal} concepten)")
    duur = time.time() - begin

    telbaar = len(geslaagd) + len(gefaald) + len(stuk)
    percentage = round(100 * len(geslaagd) / telbaar, 1) if telbaar else 0.0

    print(
        f"\ngeslaagd {len(geslaagd)}  gefaald {len(gefaald)}  stuk {len(stuk)}  "
        f"overgeslagen wegens INCLUDE {len(met_include)}  van {len(bestanden)}"
    )
    print(f"heenweg-dekking: {percentage}% van de {telbaar} enkelvoudige scripts")

    regel = {
        "datum": date.today().isoformat(),
        "meting": "heenweg",
        "corpus": str(a.corpus),
        "scripts_totaal": len(bestanden),
        "enkelvoudig": telbaar,
        "geslaagd": len(geslaagd),
        "gefaald": len(gefaald),
        "stuk": len(stuk),
        "overgeslagen_include": len(met_include),
        "dekking_procent": percentage,
        "duur_seconden": round(duur, 1),
    }
    a.metingen.parent.mkdir(parents=True, exist_ok=True)
    with a.metingen.open("a") as fh:
        fh.write("- " + json.dumps(regel, ensure_ascii=False) + "\n")
    print(f"regel toegevoegd aan {a.metingen}")

    if gefaald or stuk:
        with open("/tmp/heenweg-fouten.txt", "w") as fh:
            for n in gefaald:
                fh.write(f"fout  {n}\n")
            for n, e in stuk:
                fh.write(f"stuk  {n}: {e}\n")
        print("de mislukte gevallen staan in /tmp/heenweg-fouten.txt")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
