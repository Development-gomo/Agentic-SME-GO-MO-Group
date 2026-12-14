"""Build _source/pages.json and _source/md/ from a Firecrawl crawl.

Usage:  python3 build_dataset.py <crawl-dir>
<crawl-dir>/records.json holds one record per scraped URL (Firecrawl batch scrape with
markdown + rawHtml, metadata pulled from the raw HTML: canonical, robots, title,
description, dates, hreflang). Only final, indexable 200 URLs are kept, plus the
noindex team profiles listed in KEEP_NOINDEX. Language pairs come from WPML hreflang;
where a page carries no hreflang pair, the previous build's pair is kept if both URLs
are still live.
"""
import json, re, sys
from pathlib import Path
HERE = Path(__file__).resolve().parent
B = "https://www.gomogroup.com/"
KEEP_NOINDEX = {B + p for p in ("en/team/isabelle-coquet/", "medarbetare/isabelle-coquet/",
                                "en/team/oliver-strang-paschetto/", "medarbetare/oliver-strang-paschetto/")}

def classify(path):
    p = path.strip("/").split("/")
    lang = "en" if p and p[0] == "en" else "sv"
    if lang == "en": p = p[1:]
    head = p[0] if p else ""
    t = {"services": "service", "vara-tjanster": "service", "solution": "solution",
         "case": "case", "insight": "insight", "insikter": "insight", "team": "team",
         "medarbetare": "team", "career": "career", "karriar": "career",
         "event": "event", "videos": "video"}.get(head, "page")
    if len(p) == 1 and t != "page":
        t = "page"
    if head in ("privacy-policy", "cookie-policy", "code-of-conduct", "gdpr", "cookies-regler"):
        t = "legal"
    return lang, t, (p[-1] if p else "home")

def persons(node, out):
    if isinstance(node, dict):
        if node.get("@type") == "Person" and node.get("name"):
            out.append(node["name"])
        for v in node.values(): persons(v, out)
    elif isinstance(node, list):
        for v in node: persons(v, out)
    return out

def slash(u): return (u or "").split("#")[0].split("?")[0].rstrip("/") + "/"

recs = json.load(open(Path(sys.argv[1]) / "records.json", encoding="utf-8"))
# Optional {url: "YYYY-MM-DD"} from the live sitemaps' <lastmod>. Used only when a page has no
# modified-date tag of its own (e.g. /en/services/chatgpt-ads/ in the 2026-12-14 crawl).
_lm = Path(sys.argv[1]) / "sitemap-lastmod.json"
LASTMOD = {slash(u): d for u, d in json.load(open(_lm, encoding="utf-8")).items()} if _lm.exists() else {}
previous = {p["url"]: p for p in json.load(open(HERE / "pages.json", encoding="utf-8"))}
pages = []
for r in recs:
    u = slash(r["source"])
    if (r["status"] or 0) != 200 or slash(r["final"]) != u or r.get("challenge"):
        continue
    # The agent layer describes the site; it is not a site page. Skip media/file URLs too.
    if u.startswith(B + "agent/") or u.startswith(B + "wp-content/") or re.search(r"\.[a-z0-9]{2,4}/$", u[len(B):]):
        continue
    noindex = "noindex" in (r.get("robots") or "")
    if noindex and u not in KEEP_NOINDEX:
        continue
    lang, typ, slug = classify(u.replace(B, "/"))
    title = re.sub(r"\s*[|–-]\s*GO MO Group\s*$", "", r.get("title") or "").strip()
    row = {"url": u, "lang": lang, "type": typ, "slug": slug, "title": title,
           "description": r.get("description") or None, "published": r.get("published"),
           "modified": r.get("modified") or LASTMOD.get(u),
           "author": (lambda n: n[0] if typ == "insight" and len(set(n)) == 1 else None)(persons(r.get("ld"), [])), "alternate": None,
           "_hreflang": {l: slash(h) for l, h in r.get("hreflang") or [] if l in ("en", "sv")},
           "markdown": r.get("markdown", "")}
    if noindex: row["robots"] = "noindex, follow"
    pages.append(row)

by = {p["url"]: p for p in pages}
# Hand-curated EN/SV pairs (cases, services, solutions) fill in where the site outputs no hreflang pair.
CURATED_PAIRS = {}
for name in ("case-studies.json", "services.json", "solutions.json"):
    f = HERE / "curated" / name
    for x in (json.load(open(f, encoding="utf-8")) if f.exists() else []):
        if x.get("url") and x.get("url_sv"):
            CURATED_PAIRS[slash(x["url"])] = slash(x["url_sv"]); CURATED_PAIRS[slash(x["url_sv"])] = slash(x["url"])
def valid_pair(p, u):  # an alternate must be another indexed page in the other language
    return u in by and u != p["url"] and by[u]["lang"] != p["lang"]
for p in pages:
    other = "sv" if p["lang"] == "en" else "en"
    for cand in (p["_hreflang"].get(other), CURATED_PAIRS.get(p["url"]), ((previous.get(p["url"]) or {}).get("alternate") or {}).get("url")):
        if cand and valid_pair(p, cand):
            p["alternate"] = {"lang": other, "url": cand}
            break
for p in pages:  # symmetric pairs
    a = p["alternate"]
    if a and not by[a["url"]]["alternate"]:
        by[a["url"]]["alternate"] = {"lang": p["lang"], "url": p["url"]}
for p in pages:
    p.pop("_hreflang")

pages.sort(key=lambda p: (p["type"], p["lang"], p["url"]))
json.dump(pages, open(HERE / "pages.json", "w", encoding="utf-8"), ensure_ascii=False, indent=1)
md = HERE / "md"
for f in md.glob("*.md"): f.unlink()
for p in pages:
    key = p["url"].replace(B, "").strip("/").replace("/", "__") or "home"
    (md / f"{key}.md").write_text(p["markdown"], encoding="utf-8")
from collections import Counter
print(len(pages), sorted(Counter((p["lang"], p["type"]) for p in pages).items()))
print("paired:", sum(1 for p in pages if p["alternate"]))
