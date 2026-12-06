#!/usr/bin/env python3
"""Met à jour les traductions du thème.

Usage, depuis la racine du thème : python3 bin/i18n.py
Nécessite xgettext et msgfmt (paquet gettext) et polib (pip install polib).

1. Extrait les chaînes du code (PHP, JS) et celles que WordPress traduit
   lui-même (theme.json, block.json, en-têtes des compositions, description
   du thème) dans languages/spiphoto-fse.pot.
2. Met à jour languages/fr_FR.po en gardant les traductions existantes, et
   liste les chaînes nouvelles à traduire (à compléter dans fr_FR.po, puis
   relancer le script).
3. Compile fr_FR.mo et les fichiers JSON des scripts de l'éditeur.
"""
import hashlib, json, re, subprocess, sys, glob, os, tempfile
import polib

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
S = tempfile.mkdtemp()
os.chdir(ROOT)

# 1. Strings from code (xgettext).
kw = ['__:1', '_e:1', 'esc_html__:1', 'esc_html_e:1', 'esc_attr__:1', 'esc_attr_e:1',
      '_x:1,2c', 'esc_html_x:1,2c', 'esc_attr_x:1,2c', '_n:1,2']
php = sorted(['functions.php'] + glob.glob('patterns/*.php'))
subprocess.run(['xgettext', '--from-code=UTF-8', '-L', 'PHP', '--add-comments=translators', '--no-wrap',
                *[f'--keyword={k}' for k in kw], '-o', f'{S}/php.pot', *php], check=True)
js = sorted(glob.glob('blocks/*/editor.js'))
if js:
    subprocess.run(['xgettext', '--from-code=UTF-8', '-L', 'JavaScript', '--keyword=__:1', '--no-wrap',
                    '-o', f'{S}/js.pot', *js], check=True)

pot = polib.POFile(wrapwidth=0)
pot.metadata = {
    'Project-Id-Version': 'SPIPHOTO FSE',
    'Report-Msgid-Bugs-To': 'https://github.com/manubarnum/spiphoto_web/issues',
    'MIME-Version': '1.0',
    'Content-Type': 'text/plain; charset=UTF-8',
    'Content-Transfer-Encoding': '8bit',
    'X-Domain': 'spiphoto-fse',
}
def add(msgid, ctx=None, ref=None, plural=None, comment=None):
    for e in pot:
        if e.msgid == msgid and e.msgctxt == ctx:
            if ref and ref not in [r[0] for r in e.occurrences]:
                e.occurrences.append((ref, ''))
            return
    e = polib.POEntry(msgid=msgid, msgctxt=ctx, msgstr='')
    if plural:
        e.msgid_plural = plural
        e.msgstr_plural = {0: '', 1: ''}
    if ref:
        e.occurrences = [(ref, '')]
    if comment:
        e.comment = comment
    pot.append(e)

for f in [f'{S}/php.pot'] + ([f'{S}/js.pot'] if js else []):
    for e in polib.pofile(f):
        for ref in (e.occurrences or [(None, None)]):
            add(e.msgid, e.msgctxt, ref[0], e.msgid_plural or None, e.comment or None)

# 2. Strings WordPress translates itself.
m = re.search(r'^Description:\s*(.+)$', open('style.css').read(), re.M)
add(m.group(1).strip(), None, 'style.css', comment='Description of the theme')
theme = json.load(open('theme.json'))
st = theme['settings']
for c in st['color']['palette']: add(c['name'], 'Color name', 'theme.json')
for c in st['typography'].get('fontSizes', []): add(c['name'], 'Font size name', 'theme.json')
for c in st['typography'].get('fontFamilies', []): add(c['name'], 'Font family name', 'theme.json')
for c in st.get('spacing', {}).get('spacingSizes', []): add(c['name'], 'Space size name', 'theme.json')
for c in theme.get('customTemplates', []): add(c['title'], 'Custom template name', 'theme.json')
for c in theme.get('templateParts', []): add(c['title'], 'Template part name', 'theme.json')
for f in sorted(glob.glob('blocks/*/block.json')):
    b = json.load(open(f))
    add(b['title'], 'block title', f)
    add(b['description'], 'block description', f)
for f in sorted(glob.glob('patterns/*.php')):
    h = open(f).read()
    t = re.search(r'^ \* Title:\s*(.+)$', h, re.M)
    d = re.search(r'^ \* Description:\s*(.+)$', h, re.M)
    add(t.group(1).strip(), 'Pattern title', f)
    if d: add(d.group(1).strip(), 'Pattern description', f)

os.makedirs('languages', exist_ok=True)
pot.save('languages/spiphoto-fse.pot')

# 3. French.
FR = {}
if len(sys.argv) > 1:  # amorçage : traductions fournies en JSON
    FR = json.load(open(sys.argv[1]))
elif os.path.exists('languages/fr_FR.po'):
    for e in polib.pofile('languages/fr_FR.po'):
        key = (e.msgctxt + '\u0004' if e.msgctxt else '') + e.msgid
        if e.msgid_plural:
            if e.msgstr_plural.get(0):
                FR[key] = [e.msgstr_plural[0], e.msgstr_plural[1]]
        elif e.msgstr:
            FR[key] = e.msgstr
po = polib.POFile(wrapwidth=0)
po.metadata = dict(pot.metadata, **{'PO-Revision-Date': '2026-12-06 12:00+0100', 'Last-Translator': 'SPIPHOTO', 'Language-Team': 'French', 'Language': 'fr_FR', 'Plural-Forms': 'nplurals=2; plural=(n > 1);'})
missing = []
for e in pot:
    key = (e.msgctxt + '\u0004' if e.msgctxt else '') + e.msgid
    n = polib.POEntry(msgid=e.msgid, msgctxt=e.msgctxt, occurrences=e.occurrences, comment=e.comment)
    if e.msgid_plural:
        n.msgid_plural = e.msgid_plural
        v = FR.get(key)
        n.msgstr_plural = {0: v[0], 1: v[1]} if v else {0: '', 1: ''}
    else:
        n.msgstr = FR.get(key, '')
        if key not in FR: missing.append(key)
    po.append(n)
po.save('languages/fr_FR.po')
subprocess.run(['msgfmt', '--check', '-o', 'languages/fr_FR.mo', 'languages/fr_FR.po'], check=True)
unused = [k for k in FR if k not in {((e.msgctxt + '\u0004') if e.msgctxt else '') + e.msgid for e in pot}]

# 4. JSON for the editor scripts (one file per script, md5 of its path in the theme).
for old in glob.glob('languages/spiphoto-fse-fr_FR-*.json'):
    os.remove(old)
for f in js:
    data = {'': {'domain': 'messages', 'lang': 'fr_FR', 'plural-forms': 'nplurals=2; plural=(n > 1);'}}
    for e in po:
        if any(o[0] == f for o in e.occurrences) and e.msgstr:
            data[e.msgid] = [e.msgstr]
    out = {'translation-revision-date': '', 'generator': 'spiphoto-fse', 'domain': 'messages',
           'locale_data': {'messages': data}}
    md5 = hashlib.md5(f.encode()).hexdigest()
    json.dump(out, open(f'languages/spiphoto-fse-fr_FR-{md5}.json', 'w'), ensure_ascii=False, separators=(',', ':'))
    print('json', f, md5)

print(len(pot), 'chaînes ;', len(missing), 'sans traduction (texte source affiché) :')
for k in missing:
    print('  ', k.replace('\u0004', ' | '))
if unused:
    print('Traductions qui ne servent plus :', unused)
