"""Extracts every human prompt and the assistant's complete visible replies from the Claude Code
session transcript (JSONL) into docs/evidence/exchanges.json.
Visible reply = all assistant text blocks between two human prompts (thinking and raw tool output are
left out; tool calls are counted per tool). Usage: python3 scripts/extract-ai-evidence.py <transcript.jsonl>"""
import json, re, sys, collections, os
src = sys.argv[1]
out = os.path.join(os.path.dirname(__file__), '..', 'docs', 'evidence', 'exchanges.json')
events = []
for line in open(src, encoding='utf-8'):
    try: d = json.loads(line)
    except Exception: continue
    ts = d.get('timestamp', '')
    if d.get('type') == 'user' and not d.get('isMeta') and not d.get('isCompactSummary'):
        c = d['message']['content']
        if isinstance(c, list) and any(isinstance(x, dict) and x.get('type') == 'tool_result' for x in c):
            continue
        txt = c if isinstance(c, str) else ' '.join(x.get('text', '') for x in c if isinstance(x, dict) and x.get('type') == 'text')
        imgs = 0 if isinstance(c, str) else sum(1 for x in c if isinstance(x, dict) and x.get('type') == 'image')
        if txt.startswith('This session is being continued'): continue
        if txt.strip() and not txt.lstrip().startswith('<'):
            events.append(('human', ts, txt, imgs))
    elif d.get('type') == 'attachment' or 'attachment' in d:
        a = d.get('attachment') or {}
        if a.get('type') == 'queued_command' and (a.get('origin') or {}).get('kind') == 'human':
            events.append(('human', ts, a.get('prompt', ''), 0))
    elif d.get('type') == 'assistant':
        m = d.get('message', {})
        for x in m.get('content', []):
            if x.get('type') == 'text' and x.get('text', '').strip():
                events.append(('text', ts, x['text'], m.get('model')))
            elif x.get('type') == 'tool_use':
                events.append(('tool', ts, x.get('name'), None))
def clean(p):
    p = re.sub(r'@"/root/\.claude/uploads/[^"]*?/[0-9a-f]{8}-([^"]+)"', r'[attached: \1]', p)
    return p.strip()
ex = []
for kind, ts, val, extra in events:
    if kind == 'human':
        if val.strip().startswith('[Request interrupted'):
            if ex: ex[-1]['interrupted'] = True
            continue
        ex.append({'time': ts[:16].replace('T', ' ') + ' UTC', 'prompt': clean(val), 'images': extra, 'reply': [], 'tools': collections.Counter(), 'models': set()})
    elif ex:
        if kind == 'text': ex[-1]['reply'].append(val.strip()); ex[-1]['models'].add(extra)
        else: ex[-1]['tools'][val] += 1
for e in ex:
    e['tools'] = dict(e['tools'].most_common()); e['models'] = sorted(m for m in e['models'] if m)
json.dump(ex, open(out, 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
print(len(ex), 'prompts →', os.path.normpath(out))
for i, e in enumerate(ex): print(i, e['time'], len(e['reply']), sum(e['tools'].values()), e.get('interrupted', ''), e['prompt'][:60].replace('\n', ' '))
