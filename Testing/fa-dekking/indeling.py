"""Deel elk shouldFail-script in naar foutsoort en naar wie de fout kan melden.

Uitvoer: een markdown-tabel per script en een telling per soort.
"""
import os, re, sys, collections

UIT = sys.argv[1]
exitcode = {}
for r in open(os.path.join(UIT, '_exit.txt')):
    code, pad = r.split(' ', 1)
    exitcode[pad.strip().lstrip('./').replace('/', '__') + '.txt'] = int(code)

# (patroon, soort) — de eerste die past, wint; volgorde is van belang.
SOORTEN = [
    (r'contains no type errors|warning:', 'prototype'),
    (r'violations? of RULE', 'populatie'),
    (r'UnexpectedChar|Unterminated|NonTerminated|unexpected |expecting |Parse error|unexpected end', 'parse'),
    (r'includes itself|not in this file|contains no context|While looking for|alias|front-end|databases? |lands on|land on one database|includes two contexts|belongs to another context|of another context|stands inside the context|no declaration of the interface|is ambiguous\.|does not denote a concept', 'meercontext'),
    (r'Undeclared relation|not found|refers to non-existent|does not occur in any concept|does not occur in a RELATION', 'naam'),
    (r'unique name|label `.*` occurs|declarations of the interface', 'uniek'),
    (r'requires an endomorphic', 'endo'),
    (r'Cannot match', 'termtype'),
    (r'Ambiguity in|Cannot determine a concrete type', 'inferentie'),
    (r'has (source|target) .*(narrower|incompatible)|works on concept|Incompatible reference to interface|VIEW .* is defined for', 'omgevingstype'),
    (r'roots found in typology|same TYPE|Representation mismatch', 'typologie'),
    (r'requires representation as', 'atoomwaarde'),
    (r'special concept', 'sessie'),
    (r'Illegal use of', 'operator'),
    (r'needs all atoms of the concept', 'oneindig'),
    (r'would have \d+ columns', 'database'),
]

# Wie kan de fout melden, en waarom.
OORDEEL = {
    'naam': ('FA', 'verwijzing naar een element dat er niet is: totaliteit van `bind` en van de verwijzende relaties (`bindTotal` bestaat al)'),
    'uniek': ('FA', 'twee elementen met dezelfde naam in één context: injectiviteit van `name` binnen de context (zoals `IDENT Interface` in RAP)'),
    'endo': ('FA', 'bron en doel van het argument verschillen: `arg;sign;src` tegen `arg;sign;tgt`, mits `sign` afgeleid wordt'),
    'termtype': ('FA', 'bron of doel van de twee kanten liggen niet in één typologie: `first;sign;tgt` tegen `second;sign;src` via `isaStar`, mits `sign` afgeleid wordt'),
    'omgevingstype': ('FA', 'de term past niet op het concept dat haar omgeving oplegt (een box, VIEW of IDENT): `sign` van de term tegen het concept, via `isaStar`, mits `sign` afgeleid wordt'),
    'typologie': ('FA', 'meer wortels of meer representaties in één typologie: `isaStar` en `ttype`'),
    'operator': ('FA', 'vergelijking `<`/`>` op een concept zonder ordening: `ttype` van het concept'),
    'atoomwaarde': ('twin', 'de tekst van een atoom moet als getal, datum of andere representatie te lezen zijn; dat is parsen, geen relatiealgebra'),
    'sessie': ('FA', 'het concept SESSION krijgt een beginpopulatie: elk paar van een `Population` op SESSION is een schending'),
    'inferentie': ('twin', 'de compiler moet een relatie of een type kiezen uit meer kandidaten; dat is zoeken, geen regel over een gegeven populatie'),
    'oneindig': ('open', 'een term die alle atomen van een oneindig concept nodig heeft (INTEGER); vraagt een analyse van de termvorm, die waarschijnlijk uitdrukbaar is'),
    'parse': ('parser', 'de tekst is geen ADL en levert geen boom op; een term die de architect als tekst typt, parseert in de transactie, en een parseerfout draait haar terug (invariant, OK-35)'),
    'meercontext': ('twin', 'gaat over meer contexten of bestanden; de Atlas bewerkt één context (OK-26)'),
    'populatie': ('twin', 'de populatie van de gebruiker schendt zijn eigen regels; dat vraagt het uitvoeren van de specificatie zelf'),
    'database': ('twin', 'de tabel in de database wordt te breed; dat is een eigenschap van de voortgebrachte database'),
    'prototype': ('buiten', '`check` slaagt; de fout verschijnt pas bij het maken van een prototype'),
}

def eerste_melding(tekst):
    regels = tekst.split('\n')
    for i, r in enumerate(regels):
        if 'error:' in r:
            rest = r.split('error:', 1)[1].strip()
            return rest or (regels[i + 1].strip() if i + 1 < len(regels) else '')
    return ' '.join(x.strip() for x in regels[:3])

rijen = []
for f in sorted(os.listdir(UIT)):
    if f.startswith('_'):
        continue
    tekst = open(os.path.join(UIT, f)).read()
    m = eerste_melding(tekst)
    soort = next((s for p, s in SOORTEN if re.search(p, m)), None)
    if exitcode.get(f) == 0:
        soort = 'prototype'
    if soort is None:
        soort = 'ONBEKEND'
    rijen.append((f[:-4].replace('__', '/'), soort, m))

tel = collections.Counter(s for _, s, _ in rijen)
wie = collections.Counter(OORDEEL.get(s, ('?',))[0] for _, s, _ in rijen)
print('# telling per soort')
for s, n in tel.most_common():
    print(f'{n:4} {s:14} {OORDEEL.get(s, ("?", ""))[0]}')
print('# per melder', dict(wie), 'totaal', len(rijen))
for p, s, m in rijen:
    if s == 'ONBEKEND':
        print('ONBEKEND', p, '::', m[:120])

if len(sys.argv) > 2:
    with open(sys.argv[2], 'w') as uit:
        uit.write('| Script | Soort | Melder | Eerste melding van de compiler |\n| --- | --- | --- | --- |\n')
        for p, s, m in rijen:
            m = m.replace('|', '\\|').replace('`', "'")[:110]
            uit.write(f'| `{p.replace("Travis/testcases/", "")}` | {s} | {OORDEEL[s][0]} | {m} |\n')
