"""v1.5.0 curation pass (crawl 2026-12-14). Applies the facts found in the crawl to _source/curated/*.json.

Run once after build_dataset.py and build_insights.py:  python3 curate_v1_5.py
Idempotent: re-running leaves the files unchanged. Every fact below is taken from the live page
named next to it (see _source/md/ for the crawled text).
"""
import json
from pathlib import Path

HERE = Path(__file__).resolve().parent
CUR = HERE / "curated"
B = "https://www.gomogroup.com/"
PAGES = {p["url"]: p for p in json.load(open(HERE / "pages.json", encoding="utf-8"))}

def load(n): return json.load(open(CUR / n, encoding="utf-8"))
def save(n, d): (CUR / n).write_text(json.dumps(d, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")

def dates(*urls):
    ps = [PAGES[u] for u in urls if u and u in PAGES]
    pub = [p["published"] for p in ps if p.get("published")]
    mod = [p["modified"] for p in ps if p.get("modified")]
    return (min(pub) if pub else None), (max(mod) if mod else None)

# ─────────────────────────────── case studies ───────────────────────────────
cases = load("case-studies.json")
by = {c["id"]: c for c in cases}

NEW_CASES = [
    {
        "id": "ai-training-daily-ai-habit",
        "aliases": ["sa-blir-ai-en-del-av-arbetsdagen-lardomar-fran-fler-an-5-000-utbildade-sedan-2023"],
        "client": "Two Swedish companies (an audit and advisory firm and a technical trading company)",
        "headline": "5,000 people trained since 2023: what turns AI into a daily habit",
        "headline_sv": "Så blir AI en del av arbetsdagen: lärdomar från fler än 5 000 utbildade sedan 2023",
        "industry": "cross-industry",
        "segment": None,
        "services": ["generative-ai"],
        "challenge": "Since March 2023 GO MO Group has trained more than 1,000 companies and 5,000 people in western Sweden. The open question after any training is whether the habit sticks: weekly AI use reaches its ceiling quickly, while daily use still varies and is where the value shows.",
        "solution": "Hands-on AI training on employees' own tasks after a clear yes from management: two full days at an audit and advisory firm and three hours for everyone at a technical trading company (September 2026). GO MO surveyed employees eight to ten weeks later, compared the answers with Copilot usage data at one company, drafted a permission-first AI policy and set out six follow-up steps (baseline survey, management workshop, policy, ambassadors, three workflows, re-measure).",
        "summary_sv": "Två dagars AI-utbildning, tre timmar eller ingen alls. GO MO Groups enkäter på tre svenska företag visar hur utbildningstid syns i daglig användning.",
        "results": [
            {"metric": "Employees using AI every day", "value": "57%", "context": "107 respondents at two trained companies, eight to ten weeks after training (Nov 2026)", "period": "2026-11"},
            {"metric": "Employees using AI at least weekly", "value": "89%", "context": "same survey", "period": "2026-11"},
            {"metric": "Daily AI use after two full days of training", "value": "66%", "context": "audit and advisory firm, 50 respondents; three hours of training: 49%; no training yet: 31% (4 of 13)", "period": "2026-11"},
            {"metric": "Daily users reporting large or very large value", "value": "72%", "context": "against 32% of weekly users (104 respondents, two companies)", "period": "2026-11"},
            {"metric": "People trained since 2023", "value": "5,000", "context": "more than 1,000 companies in western Sweden since March 2023", "period": None},
        ],
        "quote": None,
        "url": B + "en/case/ai-training-daily-ai-habit/",
        "url_sv": B + "case/sa-blir-ai-en-del-av-arbetsdagen-lardomar-fran-fler-an-5-000-utbildade-sedan-2023/",
        "languages": ["en", "sv"],
        "kind": "case-study",
        "client_note": "Self-reported survey data from two GO MO clients; no pre-training baseline. Follow-up survey planned January to March 2027 (per the case page).",
    },
    {
        "id": "published-answers-lifted-google-ai-citations-from-16-to-27",
        "aliases": ["publicerade-svar-lyfte-google-ai-citeringar-fran-16-till-27"],
        "client": "Century-old Swedish industrial manufacturer (name withheld)",
        "headline": "Publishing answers raised Google AI citations from 16% to 27%",
        "headline_sv": "Publicerade svar lyfte citeringarna i Google AI från 16 % till 27 %",
        "industry": "manufacturing",
        "segment": "enterprise",  # century-old manufacturer with close to 30 business units (case page)
        "services": ["geo", "seo"],
        "challenge": "Engineers now ask AI search how to choose, mount or repair a part. Those answers mostly cited video platforms, resellers and competitors rather than the manufacturer's own site.",
        "solution": "GO MO researched the real customer questions (nine data sources, close to 30 business units; the client's writers answered 231 questions) and published short question-and-answer blocks on the existing product and solution pages, on the same URLs. 130 questions were tracked daily on six AI engines from four days before go-live, with not-yet-published questions as a comparison group.",
        "summary_sv": "Korta svar på kundernas frågor, direkt på produktsidorna. Så ökade en svensk industritillverkare sina citeringar i Google AI från 16 % till 27 % på tre veckor.",
        "results": [
            {"metric": "Google AI answers citing the site, questions with a published answer", "value": "~27%", "context": "up from ~16%; 21 questions; Google AI Overviews and AI Mode combined; 26–29 Oct vs 17–20 Nov 2026", "period": "3 weeks"},
            {"metric": "Google AI answers citing the site, questions still waiting for an answer", "value": "~7%", "context": "up from ~6%; 16-question comparison group", "period": "3 weeks"},
            {"metric": "Google AI answers citing the site, all tracked questions", "value": "~12%", "context": "up from ~8%; 130 questions", "period": "3 weeks"},
            {"metric": "Answers naming the brand across six AI engines", "value": "+40%", "context": "7.6% to 10.7%, 130 questions", "period": "3 weeks"},
            {"metric": "Google Search Console impressions in one product area", "value": "+48%", "context": "19 days after go-live vs 19 days before; market demand grew 11% at most", "period": "19 days"},
        ],
        "quote": {"text": "My take: the product page beats a new FAQ page, because it already has the trust. The hard part is finding the right questions.", "author": "S Vishnu Vardhan Adithya", "role": "GO MO Group"},
        "url": B + "en/case/published-answers-lifted-google-ai-citations-from-16-to-27/",
        "url_sv": B + "case/publicerade-svar-lyfte-google-ai-citeringar-fran-16-till-27/",
        "languages": ["en", "sv"],
        "kind": "case-study",
    },
    {
        "id": "auag-funds-generative-engine-optimization-case-study",
        "aliases": [],
        "client": "AuAg Funds",
        "headline": "Invisible to ChatGPT. Now AI search brings in 100+ conversions",
        "headline_sv": None,
        "industry": "financial services",
        "segment": None,  # the site does not place it in a segment
        "services": ["geo", "seo"],
        "challenge": "AuAg Funds, a Swedish precious-metals fund manager, was missing from the AI answers investors use for research: a technical barrier stopped AI tools reading the site, key pages and videos were missing from Google's index, and fund facts were not structured for AI to read and quote. It had zero AI visits from January to May 2026.",
        "solution": "A four-step GEO programme: technical SEO to open the site to AI crawlers and search engines (live June 2026), structured data about the funds, brand and experts, answer engine optimisation around investors' questions with E-E-A-T signals, and AI visibility tracking per engine.",
        "summary_sv": None,
        "results": [
            {"metric": "Conversions from AI tools", "value": "116", "context": "from zero AI visits (Jan–May 2026)", "period": "2026"},
            {"metric": "Conversion rate of AI-tool visitors", "value": "12.4%", "context": "against about 10% for organic search and email (GA4 key events)", "period": "2026"},
            {"metric": "Non-brand Google impressions", "value": "+116%", "context": "Sep to Nov 2026", "period": "Sep–Nov 2026"},
            {"metric": "AI mentions", "value": "+28%", "context": "against the July 2026 baseline; 55 in total across Google AI Overviews, Gemini, ChatGPT and AI Mode", "period": None},
            {"metric": "Ranking in Sweden for “gold funds” and “live gold price”", "value": "#1", "context": None, "period": "2026-10"},
        ],
        "quote": None,
        "url": B + "en/case/auag-funds-generative-engine-optimization-case-study/",
        "url_sv": None,
        "languages": ["en"],
        "kind": "case-study",
    },
]
for nc in NEW_CASES:
    if nc["id"] not in by:
        cases.append(nc); by[nc["id"]] = nc

by["auag-funds-generative-engine-optimization-case-study"]["segment"] = None  # an earlier draft guessed "sme"

g = by["generative-ai-from-hype-to-real-business-value"]
sv = B + "case/generativ-ai-fran-hype-till-faktisk-affarsnytta-2/"
g["url_sv"], g["languages"] = sv, ["en", "sv"]
if "generativ-ai-fran-hype-till-faktisk-affarsnytta-2" not in g["aliases"]:
    g["aliases"].append("generativ-ai-fran-hype-till-faktisk-affarsnytta-2")

r = by["how-a-b2b-company-in-the-construction-sector-reached-1200-romi"]
if r["headline"].endswith("ROM"):
    r["headline"] += "I"

for c in cases:  # dates follow the live pages (earliest published, latest modified of the EN/SV pair)
    pub, mod = dates(c.get("url"), c.get("url_sv"))
    c["datePublished"] = pub or c.get("datePublished")
    c["dateModified"] = mod or c.get("dateModified")
# Keep the editorial order from v1.4 (flagship cases first, then the recent full cases in the order they
# were published, then showcases and Swedish-only cases). The new cases follow the other recent ones.
ORDER = [
    "how-a-b2b-company-in-the-construction-sector-reached-1200-romi", "seo-automation-gen-ai-b2b-ecommerce",
    "swedish-manufacturer-enterprise-digital-marketing", "data-driven-pr", "case-tuv-nord", "dell-lead-generation",
    "digital-marketing-for-disruptor", "digitalizing-the-sales-process-to-create-growth-via-pull-marketing-seo",
    "how-this-big-company-acted-fast-and-took-back-the-lead",
    "increased-conversions-and-a-strong-market-position-through-a-digital-shift",
    "international-marketing-for-facility-management-company", "marketing-for-dental-industry",
    "seo-for-global-giants-volvo-group", "seo-shift-in-sudden-market-shift", "generative-ai-from-hype-to-real-business-value",
    "how-the-highfive-group-turned-ai-potential-into-real-business-value",
    "the-west-sweden-chamber-of-commerce-from-scattered-content-creation-to-ai-driven-precision",
    "how-segmented-b2b-outreach-generated-15-sales-qualified-leads", "medtech-webinar-b2b-event-marketing",
    "first-swedish-b2b-website-full-agentic-layer", "translation-agency-agentic-web-layer",
    "ai-training-daily-ai-habit", "published-answers-lifted-google-ai-citations-from-16-to-27",
    "auag-funds-generative-engine-optimization-case-study",
    "case-digital-marketing-and-growth-audit", "cmos-of-tomorrow-niklas-digiexam", "ai-generated-brand-images",
    "ai-powered-brand-videos", "ai-powered-website-designs", "brand-systems-and-identity", "social-content-with-impact",
    "case-hotellet-som-tog-tillbaka-sin-digitala-affar-med-hjalp-av-seo", "digital-marknadsforing-forsakringsbolag",
    "inredningsbolaget-blev-digitalt",
]
cases.sort(key=lambda c: ORDER.index(c["id"]) if c["id"] in ORDER else len(ORDER))
save("case-studies.json", cases)

# ─────────────────────────────── services / solutions ───────────────────────────────
for name in ("services.json", "solutions.json"):
    items = load(name)
    for s in items:
        pub, mod = dates(s.get("url"), s.get("url_sv"))
        if mod and "dateModified" in s:
            s["dateModified"] = mod
    save(name, items)

# ─────────────────────────────── company: team ───────────────────────────────
C = load("company.json")
team = {p["name"]: p for p in C["team"]}
ROLES = {  # /en/about-us/ and /om-oss/ team grid, 2026-12-14 (same titles on both)
    "Priya Bhoi": "Team lead - Design",
    "Veeraj Dattatray Jadhav": "Sr. Full Stack Developer",
    "Prasad Gokhale": "Sr. Full Stack Developer",
    "Shashank Ambagade": "Sr. Full Stack Developer",
    "Mridul Malhotra": "AI & Digital Marketing Engineer",
    "Jigar Kantilal Dhulla": "Engineering Manager",
    "Meenal Yelsangikar": "UI/UX Designer",
    "Roshni Bhuta": "Segment Lead - Digital Marketing",
    "Pratik Chiwarkar": "Full Stack Developer",
    "Krantiraj Mohanrao Patil": "Sr. Analyst - Paid Marketing",
}
for n, role in ROLES.items():
    p = team[n]
    if p.get("role_sv") in (None, p.get("role")):
        p["role_sv"] = role
    p["role"] = role

def person(pid, name, role, url=None, url_sv=None, leadership=False):
    return {"id": pid, "name": name, "role": role, "role_sv": role, "bio": None, "email": None, "telephone": None,
            "telephone_e164": None, "linkedin": None, "location": None, "url": url, "url_sv": url_sv,
            "languages": None, "leadership": leadership, "source_url": B + "en/about-us/"}
# Jens Gustavsson (Volvo Group) and Anja Simonsson (Munters) also appear on the about pages, but in the
# client testimonial slider, not the team grid; they are not team members.
NEW_PEOPLE = [  # listed in the team grid on /en/about-us/ and /om-oss/. Their profile pages are noindex, so (as for
    # Oliver Wilkenson in v1.4) no profile URL is published.
    person("pratiksha-jondhalekar", "Pratiksha Jondhalekar", "Jr. Recruitment Specialist"),
    person("khushi-dadhich", "Khushi Dadhich", "Sr. Human Resource Specialist"),
    person("shikhar-deopa", "Shikhar Deopa", "Sr. SEO Analyst"),
    person("sahil-sawant", "Sahil Sawant", "Marketing Automation Specialist"),
    person("rutuja-parge", "Rutuja Parge", "Sr. SEO Analyst"),
]
for np_ in NEW_PEOPLE:
    if np_["name"] not in team:
        C["team"].append(np_); team[np_["name"]] = np_
v = team["Ville Olsson"]  # now also on the English about page
v["languages"] = ["en", "sv"]
for st in C["company"]["stats"]:  # the 36% figure is shown in the Volvo "next case" teaser, not on the Volvo case page
    if st["value"] == "36%" and "Volvo" in st["label"]:
        st["source_url"] = B + "en/"
        st["label"] = "increase in non-branded organic traffic (Volvo Group case, as shown in the case teaser on the home page)"
C["_meta"]["generated"] = "2026-12-14"
C["_meta"]["source"] = "Firecrawl crawl of gomogroup.com on 2026-12-14 (_source/md). Facts are taken from live pages only."
save("company.json", C)
print("cases", len(cases), "team", len(C["team"]))
