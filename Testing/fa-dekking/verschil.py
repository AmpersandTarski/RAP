"""Vergelijk het oordeel van de compiler met dat van de typeregels van FormalAmpersand, na wijzigingen
zoals een architect ze in de Atlas maakt.

Gebruik: verschil.py <Terms.adl> <ampersand> <pop.json> <werkmap> [max]

Per wijziging (één ISA-pijl weg, of één generalisatie MULTITABLE) maakt het script een gewijzigde
populatie. De compiler leest die als script; zijn meldingen over een compositie van twee relaties
worden paren (r[A*B], s[C*D]). De regel CompositionOfRelationsMatches geeft haar schendingen,
die via first;bind en second;bind dezelfde vorm krijgen. Elke regel van de uitvoer is één wijziging:
GELIJK of VERSCHIL, met beide verzamelingen.
"""
import json, os, re, subprocess, sys

FA = 'FormalAmpersand.'
terms, amp, popf, werk = sys.argv[1:5]
maxi = int(sys.argv[5]) if len(sys.argv) > 5 else 30
hier = os.path.dirname(os.path.abspath(__file__))
os.makedirs(werk, exist_ok=True)

pop = json.load(open(popf))
rel = {l['relation']: [(p['src'], p['tgt']) for p in l['links']] for l in pop['links']}
def r(n):
    return rel.get(FA + n, [])

isa = [(a, b) for a, b in r(f'isa[{FA}Concept*{FA}Concept]') if a != b]
ttype = dict(r(f'ttype[{FA}Concept*{FA}TType]'))
generalisaties = sorted({b for _, b in isa if ttype.get(b) != 'MULTITABLE'})
mutaties = [f'geenclassify={a}:{b}' for a, b in sorted(isa)] + [f'ttype={g}:MULTITABLE' for g in generalisaties]
mutaties = mutaties[:maxi]

naam = dict(r(f'name[{FA}Relation*{FA}RelationName]'))
bron = dict(r(f'source[{FA}Relation*{FA}Concept]'))
doel = dict(r(f'target[{FA}Relation*{FA}Concept]'))
bind = dict(r(f'bind[{FA}BindedRelation*{FA}Relation]'))
def tekst(binded):
    x = bind[binded]
    return f'{naam[x]}[{bron[x]}*{doel[x]}]'

PAT_C = re.compile(r'composition\.\s*\n\s*The target of (\S+), which is \S+, should .*? the source of (\S+), which is', re.S)
PAT_R = re.compile(r'The target of "([^"]+)", which is "[^"]*", should .*? the source of "([^"]+)", which is')
# een relatie met signatuur, zoals r[A*B]; I[C] en V[A*B] zijn geen relaties en vallen buiten de regel
REL = re.compile(r'^(?![IV]\[)[^\s\[\]();~]+\[[^\]]+\*[^\]]+\]$')

def compiler(mutjson):
    uit = subprocess.run([amp, 'check', mutjson], capture_output=True, text=True)
    paren = set()
    for a, b in PAT_C.findall(uit.stdout + uit.stderr):
        if REL.match(a) and REL.match(b):
            paren.add((a, b))
    return paren

def regel(mutjson, n):
    adl = os.path.join(werk, f'regel{n}.adl')
    subprocess.run(['python3', os.path.join(hier, 'faregel.py'), terms, mutjson, adl], check=True)
    uit = subprocess.run([amp, 'check', adl], capture_output=True, text=True)
    return {(tekst(a), tekst(b)) for a, b in PAT_R.findall(uit.stdout + uit.stderr)}

for n, mu in enumerate(mutaties):
    mj = os.path.join(werk, f'mut{n}.json')
    subprocess.run(['python3', os.path.join(hier, 'muteer.py'), popf, mj, mu], check=True)
    c, g = compiler(mj), regel(mj, n)
    print(('GELIJK' if c == g else 'VERSCHIL'), mu, 'compiler:', sorted(c), 'regel:', sorted(g), flush=True)
