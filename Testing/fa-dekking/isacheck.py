"""Vergelijk de gegrinde isa met een afleiding uit IsE en Isa: isacheck.py <pop.json>...

Afleiding: voor een IsE e: genspc(e) isa g voor elke g in gengen(e);
voor een Isa a: (gengen(a), genspc(a)) en (genspc(a), gengen(a)) apart geteld, om te zien welke klopt.
"""
import json, sys
from collections import Counter

FA = 'FormalAmpersand.'
uitslag = Counter()
for f in sys.argv[1:]:
    rel = {l['relation']: [(p['src'], p['tgt']) for p in l['links']] for l in json.load(open(f))['links']}
    def r(n):
        return rel.get(FA + n, [])
    isa = set(r(f'isa[{FA}Concept*{FA}Concept]'))
    spcE = dict(r(f'genspc[{FA}IsE*{FA}Concept]'))
    afg = {(spcE[e], g) for e, g in r(f'gengen[{FA}IsE*{FA}Concept]') if e in spcE}
    spcA = dict(r(f'genspc[{FA}Isa*{FA}Concept]'))
    genA = dict(r(f'gengen[{FA}Isa*{FA}Concept]'))
    isaA1 = {(genA[a], spcA[a]) for a in spcA if a in genA}
    isaA2 = {(spcA[a], genA[a]) for a in spcA if a in genA}
    unie = r(f'unionMember[{FA}Concept*{FA}Concept]')
    sleutel = ('gelijk-zonder-Isa' if isa == afg and not spcA else
               'gelijk-met-Isa-gen-spc' if isa == afg | isaA1 else
               'gelijk-met-Isa-spc-gen' if isa == afg | isaA2 else
               'ANDERS')
    uitslag[sleutel] += 1
    if sleutel == 'ANDERS':
        print('ANDERS', f.split('/')[-2], 'alleen in isa:', sorted(isa - afg - isaA1 - isaA2)[:5],
              'alleen afgeleid:', sorted((afg | isaA1 | isaA2) - isa)[:5], 'unie:', unie[:3])
print(dict(uitslag))
