"""Tel composities van twee gebonden relaties in gegrinde populaties: telcps.py <pop.json>..."""
import json, sys

FA = 'FormalAmpersand.'
totaal = 0
for f in sys.argv[1:]:
    rel = {}
    for l in json.load(open(f))['links']:
        rel[l['relation']] = [(p['src'], p['tgt']) for p in l['links']]
    cps = {s for s, t in rel.get(f'{FA}operator[{FA}BinaryTerm*{FA}Operator]', []) if t == 'Composition'}
    gebonden = {s for s, _ in rel.get(f'{FA}bind[{FA}BindedRelation*{FA}Relation]', [])}
    first = dict(rel.get(f'{FA}first[{FA}BinaryTerm*{FA}Term]', []))
    second = dict(rel.get(f'{FA}second[{FA}BinaryTerm*{FA}Term]', []))
    totaal += sum(1 for c in cps if first.get(c) in gebonden and second.get(c) in gebonden)
print(totaal)
