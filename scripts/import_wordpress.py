#!/usr/bin/env python3
"""Holt Seiten, Beiträge und Bilder der bisherigen WordPress-Seite nach ./import/.
Überschreibt nichts in content/. Aufruf:  python3 scripts/import_wordpress.py [https://afropa.org]
Nur mit Berechtigung des Vereins verwenden."""
import html, json, pathlib, re, sys, urllib.error, urllib.parse, urllib.request
from html.parser import HTMLParser

BASE = (sys.argv[1] if len(sys.argv) > 1 else "https://afropa.org").rstrip("/")
OUT = pathlib.Path("import")

class Markdown(HTMLParser):
    def __init__(self):
        super().__init__(); self.out=[]; self.href=None; self.skip=0; self.images=[]
    def handle_starttag(self, tag, attrs):
        a=dict(attrs)
        if tag in ("script","style","iframe"): self.skip+=1
        elif tag in ("p","div","ul","ol","table","tr"): self.out.append("\n\n")
        elif tag in ("h1","h2","h3","h4"): self.out.append("\n\n"+"#"*max(2,int(tag[1]))+" ")
        elif tag=="li": self.out.append("\n- ")
        elif tag=="br": self.out.append("  \n")
        elif tag=="a": self.href=a.get("href"); self.out.append("[")
        elif tag=="img" and a.get("src"):
            self.images.append(a["src"]); self.out.append(f"\n![{a.get('alt') or ''}]({a['src']})\n")
    def handle_endtag(self, tag):
        if tag in ("script","style","iframe"): self.skip-=1
        elif tag=="a" and self.href is not None: self.out.append(f"]({self.href})"); self.href=None
    def handle_data(self, data):
        if not self.skip: self.out.append(re.sub(r"\s+"," ",data))

def get(url):
    req=urllib.request.Request(url,headers={"User-Agent":"weltclub-migration"})
    with urllib.request.urlopen(req,timeout=30) as r: return r.read()

def items(route, key=None):
    page=1
    while True:
        try: data=json.loads(get(f"{BASE}/wp-json/{route}?per_page=50&page={page}"))
        except urllib.error.HTTPError as e:
            if page>1 and e.code in (400,404): return
            print(f"! {route}: HTTP {e.code}"); return
        batch=data.get(key,[]) if key else data
        yield from batch
        if len(batch)<50: return
        page+=1

def save_image(url):
    url=urllib.parse.urljoin(BASE+"/",url)
    if urllib.parse.urlparse(url).netloc.removeprefix("www.")!=urllib.parse.urlparse(BASE).netloc.removeprefix("www."): return
    name=re.sub(r"[^\w.-]","_",pathlib.PurePosixPath(urllib.parse.urlparse(url).path).name)
    if not name or name.startswith("."): return
    target=OUT/"bilder"/name
    if not target.exists():
        try: target.write_bytes(get(url))
        except OSError as e: print("! Bild",url,e)

def main():
    (OUT/"bilder").mkdir(parents=True,exist_ok=True)
    for kind,route,key in (("seiten","wp/v2/pages",None),("beitraege","wp/v2/posts",None),("termine","tribe/events/v1/events","events")):
        (OUT/kind).mkdir(exist_ok=True); n=0
        for it in items(route,key):
            title=it["title"]["rendered"] if isinstance(it["title"],dict) else it["title"]
            body=it.get("content",{}).get("rendered","") if isinstance(it.get("content"),dict) else it.get("description","")
            body=re.sub(r"\[/?et_pb_[^\]]*\]","",body)
            p=Markdown(); p.feed(body)
            text=re.sub(r"\n{3,}","\n\n","".join(p.out)).strip()
            slug=re.sub(r"[^a-z0-9-]","",str(it.get("slug",it["id"])).lower()) or str(it["id"])
            date=str(it.get("start_date") or it.get("date","")).replace(" ","T")
            (OUT/kind/f"{slug}.md").write_text(f"---\ntitle: {json.dumps(html.unescape(title),ensure_ascii=False)}\ndate: {date}\ndraft: true\n---\n\n{text}\n",encoding="utf-8")
            for src in p.images: save_image(src)
            n+=1
        print(f"{kind}: {n}")

if __name__=="__main__": main()
