"""Toets de typeregels uit FormalAmpersand (PATTERN FormalAmpersand.TypeChecking in Terms.adl) op een
gegrinde populatie, met `ampersand check` als rekenmachine.

Gebruik: faregel.py <Terms.adl> <pop.json> <uit.adl> [mutatie ...]
Een mutatie is een van:
  target=<relatienaam>:<concept>   de relatie krijgt een ander doel, zoals een architect dat in de Atlas doet
  source=<relatienaam>:<concept>   idem voor de bron
  ttype=<concept>:<TType>          het concept krijgt een ander technisch type, bijvoorbeeld MULTITABLE

De ROLE-regels worden weggelaten, zodat de procesregels invarianten worden en `check` hun schendingen meldt.
isaStar vult de grinder niet (in RAP doet de ExecEngine dat); dit script rekent haar uit isa uit.
"""
import json, re, sys

FA = 'FormalAmpersand.'
NODIG = [
    'first[BinaryTerm*Term]', 'second[BinaryTerm*Term]', 'operator[BinaryTerm*Operator]',
    'arg[UnaryTerm*Term]', 'operator[UnaryTerm*Operator]',
    'bind[BindedRelation*Relation]', 'source[Relation*Concept]', 'target[Relation*Concept]',
    'name[Relation*RelationName]', 'isa[Concept*Concept]', 'ttype[Concept*TType]',
    'genspc[IsE*Concept]', 'gengen[IsE*Concept]', 'genspc[Isa*Concept]', 'gengen[Isa*Concept]',
]

def vol(n):
    """first[BinaryTerm*Term] -> FormalAmpersand.first[FormalAmpersand.BinaryTerm*FormalAmpersand.Term]"""
    naam, rest = n.split('[')
    s, t = rest.rstrip(']').split('*')
    return f'{FA}{naam}[{FA}{s}*{FA}{t}]'

terms, popf, uitf = sys.argv[1:4]
mutaties = sys.argv[4:]

tekst = open(terms).read()
m = re.search(r'PATTERN FormalAmpersand\.TypeChecking.*?ENDPATTERN', tekst, re.S)
assert m, 'geen PATTERN FormalAmpersand.TypeChecking in ' + terms
patroon = '\n'.join(r for r in m.group(0).split('\n') if not r.strip().startswith('ROLE '))

pop = json.load(open(popf))
rel = {n: [] for n in NODIG}
for l in pop['links']:
    for n in NODIG:
        if l['relation'] == vol(n):
            rel[n] = [(p['src'], p['tgt']) for p in l['links']]

def per_naam(naam):
    ids = {s for s, t in rel['name[Relation*RelationName]'] if t == naam}
    assert ids, f'geen relatie met naam {naam}'
    return ids

for mu in mutaties:
    soort, waarde = mu.split('=')
    links, rechts = waarde.split(':')
    if soort in ('target', 'source'):
        ids = per_naam(links)
        k = f'{soort}[Relation*Concept]'
        rel[k] = [(s, rechts if s in ids else t) for s, t in rel[k]]
    elif soort == 'ttype':
        k = 'ttype[Concept*TType]'
        rel[k] = [(s, t) for s, t in rel[k] if s != links] + [(links, rechts)]
    else:
        sys.exit('onbekende mutatie ' + mu)

# isa volgt de classificaties, zoals ENFORCE FormalAmpersand.isa in Concepts.adl dat in RAP doet
def gen(soort):
    spc = dict(rel[f'genspc[{soort}*Concept]'])
    return {(spc[e], g) for e, g in rel[f'gengen[{soort}*Concept]'] if e in spc}
rel['isa[Concept*Concept]'] = sorted(gen('IsE') | gen('Isa'))

# isaStar: de reflexief-transitieve afsluiting van isa over alle concepten
concepten = {c for c, _ in rel['ttype[Concept*TType]']} | {c for p in rel['isa[Concept*Concept]'] for c in p}
ster = {(c, c) for c in concepten} | set(rel['isa[Concept*Concept]'])
while True:
    nieuw = {(a, d) for a, b in ster for c, d in ster if b == c} - ster
    if not nieuw:
        break
    ster |= nieuw
rel['isaStar[Concept*Concept]'] = sorted(ster)

def q(x):
    return '"' + x.replace('\\', '\\\\').replace('"', '\\"') + '"'

uit = ['CONTEXT FormalAmpersand',
       f'CLASSIFY {FA}BinaryTerm ISA {FA}Term', f'CLASSIFY {FA}UnaryTerm ISA {FA}Term',
       f'CLASSIFY {FA}BindedRelation ISA {FA}Term']
for n, paren in rel.items():
    uit.append(f'RELATION {vol(n)}')
    if paren:
        uit.append(f'POPULATION {vol(n)} CONTAINS [ ' + ', '.join(f'({q(s)}, {q(t)})' for s, t in paren) + ' ]')
uit += [patroon, 'ENDCONTEXT']
open(uitf, 'w').write('\n'.join(uit) + '\n')
