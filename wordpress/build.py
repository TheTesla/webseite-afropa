#!/usr/bin/env python3
"""Erzeugt aus den Hugo-Inhalten die WordPress-Pakete in wordpress/dist/.
Aufruf im Projektordner:  npm run build && python3 wordpress/build.py"""
import json, pathlib, re, shutil, zipfile, html

ROOT = pathlib.Path(__file__).resolve().parent.parent
WP, PUB = ROOT / "wordpress", ROOT / "public"

def front(md):
    kopf = md.read_text(encoding="utf-8").split("---")[1]
    return {k: v.strip().strip('"') for k, v in (z.split(":", 1) for z in kopf.strip().splitlines())}

def lies(pfad):
    return (PUB / pfad / "index.html").read_text(encoding="utf-8")

def attribute(t):  # Hugo --minify lässt Anführungszeichen weg
    return re.sub(r'(\s(?:href|class|id|datetime|rel)=)([^"\'\s>]+)', r'\1"\2"', t)

def blocks(t):
    t = attribute(t).strip()
    if not t: return ""
    t = re.sub(r'<p class="todo">(.*?)</p>', r'<!-- wp:paragraph {"className":"todo"} -->\n<p class="todo">\1</p>\n<!-- /wp:paragraph -->', t, flags=re.S)
    t = re.sub(r'<p>(.*?)</p>', r'<!-- wp:paragraph -->\n<p>\1</p>\n<!-- /wp:paragraph -->', t, flags=re.S)
    t = re.sub(r'<h2[^>]*>(.*?)</h2>', r'<!-- wp:heading -->\n<h2 class="wp-block-heading">\1</h2>\n<!-- /wp:heading -->', t, flags=re.S)
    def liste(m):
        li = "".join(f"<!-- wp:list-item -->\n<li>{x.strip()}</li>\n<!-- /wp:list-item -->" for x in re.split(r"<li>", m[1].replace("</li>", "")) if x.strip())
        return f'<!-- wp:list -->\n<ul class="wp-block-list">{li}</ul>\n<!-- /wp:list -->'
    t = re.sub(r"<ul>(.*?)</ul>", liste, t, flags=re.S)
    return re.sub(r"<table>.*?</table>", lambda m: f'<!-- wp:table -->\n<figure class="wp-block-table">{m[0]}</figure>\n<!-- /wp:table -->', t, flags=re.S)

def artikel(seite):
    inner = re.search(r"<article>(.*)</article>", lies(seite), re.S)[1]
    inner = re.sub(r"<h1>.*?</h1>", "", inner, count=1, flags=re.S)
    return re.sub(r"<p class=\"?date\"?>.*?</p>", "", inner, count=1, flags=re.S)

seiten, termine = [], []
for md in sorted((ROOT / "content").rglob("*.md")):
    rel = md.relative_to(ROOT / "content").with_suffix("").as_posix()
    f = front(md)
    if rel == "_index" or rel == "veranstaltungen/_index": continue
    if rel.startswith("veranstaltungen/"):
        start = f["date"][:16] if "T" in f["date"] else f["date"] + "T00:00"
        termine.append({"slug": md.stem, "titel": f["title"], "beschreibung": f["description"], "start": start,
                        "ganztags": "1" if f["allday"] == "true" else "", "inhalt": blocks(artikel(rel))})
        continue
    pfad = rel.removesuffix("/_index")
    if rel == "projekte/_index":
        inhalt = ""
    else:
        inhalt = blocks(artikel(pfad))
    seiten.append({"pfad": pfad, "titel": f["title"], "beschreibung": f["description"], "reihenfolge": int(f.get("weight", 0)), "inhalt": inhalt})

# Startseite: alles aus <main> außer Überschrift und Terminliste
haupt = attribute(re.search(r"<main[^>]*>(.*)</main>", lies(""), re.S)[1])
haupt = re.sub(r"<h1>.*?</h1>", "", haupt, flags=re.S)
haupt = re.sub(r"<h2[^>]*>Zuletzt im Weltclub</h2>\s*<ul class=\"grid\">.*?</ul>", "", haupt, flags=re.S)
seiten.append({"pfad": "start", "titel": "Start", "beschreibung": "", "reihenfolge": 0, "inhalt": f"<!-- wp:html -->\n{haupt.strip()}\n<!-- /wp:html -->"})
seiten.sort(key=lambda s: s["pfad"].count("/"))  # Elternseiten zuerst

menue = [{"titel": t, "pfad": p} for t, p in [("Weltclub & Café", "weltclub"), ("Termine", "veranstaltungen"), ("Beratung", "beratung"),
         ("Projekte", "projekte"), ("Über uns", "ueber-uns"), ("Mitmachen", "mitmachen"), ("Spenden", "spenden")]]
(WP / "weltclub-kern/inhalte.json").write_text(json.dumps({"seiten": seiten, "termine": termine, "menue": menue}, ensure_ascii=False, indent=1), encoding="utf-8")

css = (ROOT / "assets/css/main.css").read_text()
css += "nav a{color:var(--fg)}nav .current-menu-item>a{border-bottom:3px solid var(--accent);font-weight:700}.wp-block-table{margin:1rem 0}\n"
(WP / "weltclub-theme/style.css").write_text((WP / "weltclub-theme/theme.css.head").read_text() + css)

(WP / "dist").mkdir(exist_ok=True)
for name in ("weltclub-theme", "weltclub-kern"):
    with zipfile.ZipFile(WP / "dist" / f"{name}.zip", "w", zipfile.ZIP_DEFLATED) as z:
        for f in sorted((WP / name).rglob("*")):
            if f.is_file() and f.name != "theme.css.head": z.write(f, f"{name}/{f.relative_to(WP / name)}")
print(len(seiten), "Seiten,", len(termine), "Termine")
