#!/usr/bin/env python3
"""Zet de populatie van RAP met versiegeschiedenis om naar het model zonder versies.

RAP tot en met de image 2025-03-03 (framework v1.18.1) bewaarde van elk script zijn versies
(`ScriptVersion`). Het model op atlas-basis bewaart alleen de laatste inhoud van een script,
en zet het bronbestand rechtstreeks aan het script (`source[Script*FileObject]`).
Een nieuwe installatie van de database wist alles, dus de gegevens van gebruikers gaan mee via
de export van de oude RAP (`GET /api/v1/admin/exporter/export/all`) en de import van de nieuwe
(`POST /api/v1/admin/import`). Dit script zit daartussen.

Wat meegaat, zijn de gegevens van gebruikers: accounts, personen, de rollen van een account,
en scripts met hun inhoud, indiener, tijdstip, opdracht en bronbestand.
Wat achterblijft, maakt RAP zelf opnieuw: sessies, de administratie van het framework,
de uitkomsten van het compileren en de Atlas. Die komen terug zodra een gebruiker zijn script compileert.

Gebruik: populatie-zonder-versies.py <export-oud.json> <uit.json>
Het script meldt per relatie hoeveel paren meegaan, en welke relaties met paren achterblijven.
"""
import json
import sys

# De relaties die meegaan, met hun signatuur zoals beide versies van het framework haar schrijven.
MEE = [
    "accUserid[Account*Userid]",
    "accPassword[Account*Password]",
    "accPerson[Account*Person]",
    "accPersonRef[Account*PersonRef]",
    "accAllowedRoles[Account*Role]",
    "accIsActive[Account*Account]",
    "accIsInitialized[Account*Account]",
    "personFirstName[Person*FirstName]",
    "personLastName[Person*LastName]",
    "personRef[Person*PersonRef]",
    "submittor[Script*Account]",
    "submitted[Script*DateTime]",
    "assignment[Script*Assignment]",
    "content[Script*ScriptContent]",
    "filePath[FileObject*FilePath]",
    "originalFileName[FileObject*FileName]",
]
# Concepten waarvan alle atomen meegaan; andere atomen gaan mee als ze in een meegenomen paar staan.
CONCEPTEN = ["Account", "Person", "Script"]


def omzetten(oud):
    paren = {r["relation"]: r["links"] for r in oud["links"]}
    links = {rel: list(paren.get(rel, [])) for rel in MEE}

    # Een account had meer standaardrollen (accDefaultRoles) en heeft er nu één (accDefaultRole, sinds
    # bfce246). Die ene is User als die erbij hoorde, anders de eerste; de andere worden toegestane rollen,
    # zodat geen account een rol kwijtraakt.
    standaard = {}
    for p in paren.get("accDefaultRoles[Account*Role]", []):
        standaard.setdefault(p["src"], set()).add(p["tgt"])
    links["accDefaultRole[Account*Role]"] = [
        {"src": acc, "tgt": "User" if "User" in rollen else min(rollen)} for acc, rollen in sorted(standaard.items())
    ]
    toegestaan = {(p["src"], p["tgt"]) for p in links["accAllowedRoles[Account*Role]"]}
    for acc, rollen in sorted(standaard.items()):
        for rol in sorted(rollen):
            if (acc, rol) not in toegestaan:
                links["accAllowedRoles[Account*Role]"].append({"src": acc, "tgt": rol})
    omgezet = {"accDefaultRoles[Account*Role]"}

    # De laatste versie van een script staat vooraan in zijn reeks (seqFirstItem); haar bronbestand
    # wordt het bronbestand van het script.
    laatste = {p["src"]: p["tgt"] for p in paren.get("seqFirstItem[Sequence*Item]", [])}
    bron = {p["src"]: p["tgt"] for p in paren.get("source[ScriptVersion*FileObject]", [])}
    links["source[Script*FileObject]"] = [
        {"src": script, "tgt": bron[versie]} for script, versie in sorted(laatste.items()) if versie in bron
    ]

    # Alleen bestanden van een laatste versie gaan mee.
    bestanden = {p["tgt"] for p in links["source[Script*FileObject]"]}
    for rel in ("filePath[FileObject*FilePath]", "originalFileName[FileObject*FileName]"):
        links[rel] = [p for p in links[rel] if p["src"] in bestanden]

    atomen = [
        {"concept": b["concept"], "atoms": b["atoms"]} for b in oud["atoms"] if b["concept"] in CONCEPTEN
    ]
    atomen.append({"concept": "FileObject", "atoms": sorted(bestanden)})
    nieuw = {"atoms": atomen, "links": [{"relation": r, "links": l} for r, l in links.items()]}
    omgezet |= {"seqFirstItem[Sequence*Item]", "source[ScriptVersion*FileObject]"}
    achter = sorted(r for r, l in paren.items() if l and r not in MEE and r not in omgezet)
    return nieuw, achter


def main():
    oud = json.load(open(sys.argv[1], encoding="utf-8"))
    nieuw, achter = omzetten(oud)
    json.dump(nieuw, open(sys.argv[2], "w", encoding="utf-8"), ensure_ascii=False, indent=1)
    for r in nieuw["links"]:
        print(f"mee      {len(r['links']):5}  {r['relation']}")
    for r in achter:
        print(f"achter          {r}")


if __name__ == "__main__":
    main()
