"""Wijzig een gegrinde populatie zoals een architect in de Atlas: muteer.py <pop.json> <uit.json> mutatie...
Mutaties: target=<relatienaam>:<concept>, source=<relatienaam>:<concept>, ttype=<concept>:<TType>.
"""
import json, sys

FA = 'FormalAmpersand.'
pop = json.load(open(sys.argv[1]))
links = {l['relation']: l for l in pop['links']}

def paren(n):
    return links[n]['links']

namen = paren(f'{FA}name[{FA}Relation*{FA}RelationName]')
for mu in sys.argv[3:]:
    soort, waarde = mu.split('=')
    a, b = waarde.split(':')
    if soort in ('target', 'source'):
        ids = {p['src'] for p in namen if p['tgt'] == a}
        assert ids, 'geen relatie ' + a
        for p in paren(f'{FA}{soort}[{FA}Relation*{FA}Concept]'):
            if p['src'] in ids:
                p['tgt'] = b
    elif soort == 'geenisa':
        k = f'{FA}isa[{FA}Concept*{FA}Concept]'
        links[k]['links'] = [p for p in paren(k) if not (p['src'] == a and p['tgt'] == b)]
    elif soort == 'geenclassify':
        # haal de classificatie a ISA b weg; blijft er van het IsE-atoom niets over dan a zelf, dan gaat het hele atoom weg
        spc = {p['src'] for p in paren(f'{FA}genspc[{FA}IsE*{FA}Concept]') if p['tgt'] == a}
        gg = f'{FA}gengen[{FA}IsE*{FA}Concept]'
        links[gg]['links'] = [p for p in paren(gg) if not (p['src'] in spc and p['tgt'] == b)]
        leeg = {e for e in spc if not any(p['src'] == e and p['tgt'] != a for p in paren(gg))}
        for k, l in links.items():
            if '[FormalAmpersand.IsE*' in k:
                l['links'] = [p for p in l['links'] if p['src'] not in leeg]
    elif soort == 'ttype':
        for p in paren(f'{FA}ttype[{FA}Concept*{FA}TType]'):
            if p['src'] == a:
                p['tgt'] = b
    else:
        sys.exit('onbekende mutatie ' + mu)
json.dump(pop, open(sys.argv[2], 'w'))
