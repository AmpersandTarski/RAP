"""Maak van een gegrinde FormalAmpersand-populatie een proefcontext met één typeregel.

Gebruik: proef.py <pop.json> <uit.adl> [relatieNaam nieuwDoel]
Met de twee laatste argumenten krijgt de relatie met die naam een ander doelconcept,
zoals een architect dat in de Atlas zou doen.

De regel `compositieKlopt` zegt: bij een compositie van twee gebonden relaties ligt het
doel van de linker en de bron van de rechter in één ISA-keten. In RAP wordt dit een
procesregel; hier is zij een invariant, zodat `ampersand check` de schendingen telt.
"""
import json, sys

pop = json.load(open(sys.argv[1]))
mutatie = sys.argv[3:5] if len(sys.argv) > 4 else None

NODIG = {
    'first[BinaryTerm*Term]', 'second[BinaryTerm*Term]', 'operator[BinaryTerm*Operator]',
    'bind[BindedRelation*Relation]', 'source[Relation*Concept]', 'target[Relation*Concept]',
    'isa[Concept*Concept]', 'name[Relation*RelationName]',
}
rel = {}
for l in pop['links']:
    n = l['relation'].replace('FormalAmpersand.', '')
    if n in NODIG:
        rel[n] = [(p['src'], p['tgt']) for p in l['links']]

if mutatie:
    naam, nieuw = mutatie
    ids = {s for s, t in rel['name[Relation*RelationName]'] if t == naam}
    assert ids, f'geen relatie met naam {naam}'
    rel['target[Relation*Concept]'] = [(s, nieuw if s in ids else t) for s, t in rel['target[Relation*Concept]']]

def q(x):
    return '"' + x.replace('\\', '\\\\').replace('"', '\\"') + '"'

uit = ['CONTEXT Proef', 'CLASSIFY BinaryTerm ISA Term', 'CLASSIFY BindedRelation ISA Term']
for n in sorted(NODIG):
    uit.append(f'RELATION {n}')
    paren = rel.get(n, [])
    if paren:
        uit.append(f'POPULATION {n} CONTAINS [ ' + ', '.join(f'({q(s)}, {q(t)})' for s, t in paren) + ' ]')
uit += [
    'RULE compositieKlopt :',
    '  I[BinaryTerm] /\\ operator;"Composition"[Operator];operator~',
    '    /\\ first;I[BindedRelation];first~ /\\ second;I[BindedRelation];second~',
    '  |- first;bind;target;isa*;isa~*;source~;bind~;second~',
    'MEANING "Bij een compositie van twee relaties ligt het doel van de linker en de bron van de rechter in één ISA-keten."',
    'ENDCONTEXT',
]
open(sys.argv[2], 'w').write('\n'.join(uit) + '\n')
