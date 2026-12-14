# gomogroup.com: issues found during the v1.5 crawl (2026-12-14)

These are issues on the live website itself. The agentic package works around them, but they should be fixed in WordPress.

Items marked *(re-checked)* were confirmed again in the 2026-12-14 crawl. Items marked *(from 2026-11-17)* or *(from 2026-10-19)* were reported earlier and were not specifically re-tested this time.

## New in this crawl
- **The ARD manifest is not fully advertised on the live site.** `/.well-known/ard.json` is live (v1.4.0) and every page has `<link rel="ard">`, but:
  - the live `robots.txt` has the line commented out (`# Agentmap: https://www.gomogroup.com/.well-known/ard.json`), so robots.txt parsers and Lighthouse ignore it. Paste `robots-addition.txt` exactly as supplied;
  - page responses carry no HTTP `Link: <…/.well-known/ard.json>; rel="ard"` header, although the plugin sends one. The pages are served from SiteGround's proxy cache (`x-proxy-cache-info` header), which appears to drop it. Purge the cache after deploying v1.5.0 and check again; if it is still missing, ask SiteGround to pass `Link` headers through.
- **Menu teasers link to a redirect.** 38 pages (the main menu's case teasers) link to `/case/case-gen-ai/`, which redirects to an insight. Point them at the final URL.
- **The site dropped Yoast's reading-time tag on some articles.** Since the 2026-12-10 republish, some articles no longer have `twitter:data1` ("Est. reading time"). The package falls back to the visible "READING TIME / LÄSTID" label, but that label can be far too low: the Swedish GEO glossary (`/insikter/geo-ai-sok-ordlista/`, ~8,000 words) shows 5 minutes, and `/insikter/framtidens-marknadsforing-chatgpt3/` shows 5 where Yoast said 10. The package keeps the earlier Yoast values for these two. Restore the Yoast tag or correct the labels.
- **New team profile pages are noindex.** Oliver Wilkenson (EN/SV), Ville Olsson (EN/SV), Sahil Sawant, Shikhar Deopa, Khushi Dadhich and Rutuja Parge (EN/SV) have profile pages set to noindex, and the pages are missing from the sitemap. Pratiksha Jondhalekar is on the about pages without a profile. The package lists everyone from the about and contact pages but does not publish the noindex profile URLs. Add bios, then remove noindex.
- **Most new cases are missing from the case archives.** `/en/case/` and `/case/` add only the AI training case. `/en/case/published-answers-lifted-google-ai-citations-from-16-to-27/`, `/case/publicerade-svar-lyfte-google-ai-citeringar-fran-16-till-27/`, `/en/case/auag-funds-generative-engine-optimization-case-study/` and the restored `/case/generativ-ai-fran-hype-till-faktisk-affarsnytta-2/` are in the sitemap but not on the archives (the October case `/en/case/translation-agency-agentic-web-layer/` is not listed either). Add them so visitors and crawlers can find them from the archive.
- **Menu label differs by language.** The English Solutions menu now calls the generative AI offering "AI Implementation"; the Swedish menu and the page itself say "Generative AI". Make them consistent if that is not intended.
- **The AuAg Funds GEO case has no Swedish version.** The other two new cases are published in both languages.
- **Bulk republish on 2026-12-10.** 137 pages got a new modified date that day. Most of them had only their SEO title or meta description changed, and 16 insight titles (14 Swedish, 2 English) dropped the "av/by Gabriel Ghavami" byline. That is fine, but `dateModified` no longer tells agents when the content itself changed.

## Resolved since the v1.4 crawl
- **Broken menu links.** The EN "GEO Service Overview" (`?post_type=services&p=41769`) and SV "Västsvenska Handelskammaren" (`?post_type=case&p=47687`) links are gone.
- **The removed Swedish AI workshops case.** It is back as `/case/generativ-ai-fran-hype-till-faktisk-affarsnytta-2/`, and the English case's hreflang points to it. The old URL without `-2` still returns 404 but is no longer linked. Consider a 301 from it to the new URL.
- **"195% increase in organic clicks"** no longer appears in the case teasers (see below for "400+ hours").
- **Sitemap URLs that redirect.** Most of the redirecting URLs reported in November have been removed from the sitemap. Three remain (see below).

## Needs a decision from GO MO
1. **Atlas Copco is named in the main menu.** Both languages now say "Atlas Copco" in the Case mega-menu, and the Swedish case page names the client. The English case page still anonymises it ("Swedish manufacturing giant"). The package keeps the client anonymised. Confirm whether the client may be named, and make the site consistent.

## Still open from earlier crawls
- **Founding year conflicts with the confirmed year** *(re-checked)*. GO MO has confirmed 2013 (2026-11-17), and the package publishes 2013. Two places on the site still disagree and should be corrected:
  - the Organization structured data says `foundingDate: 2014`;
  - Ida E. Ghavami's profile (EN and SV) says GO MO started in 2012. Her profile text was edited in December, but the year was not changed.
- **The English event pages declare Swedish canonicals** *(re-checked)*. All three `/en/event/…` pages set `<link rel="canonical">` to the Swedish `/event/…` path. One of those Swedish paths, `/event/b2b-geo-seminar-may-2026/`, 301-redirects back to the English page, so the canonical goes in a loop. Each event page should be canonical to itself. The package keeps the English URLs.
- **The site's Organization structured data is out of date** *(re-checked)*. The custom Organization block on every page says:
  - "a team of 50+ specialists" (the about page says about 70 employees, 150+ with GO MO DBS);
  - `foundingDate: 2014`;
  - the old Stockholm address, Svartmangatan 16, 111 29 (now Upplandsgatan 7, 111 23).

  Update it, or remove it in favour of Yoast's Organization node.
- **Menu links that redirect** *(re-checked)*. The SV "Industrial Manufacturing (Enterprise)" link (`/case/fran-genai-ide-till-handling-…/`) and the EN link (`/en/case/building-a-genai-fueled-content-supply-chain-…/`) still 301-redirect to insights.
- **Old SEO automation figure still in case teasers** *(re-checked)*. "195% increase in organic clicks" is gone, but the homepage case carousel and the "next case" teaser on 10 English service and solution pages still say "saved 400+ hours". The case page reports 32× organic clicks (250 → ~8,100 a month). The package uses the case page's figures.
- **Language pairs missing in hreflang:**
  - The West Sweden Chamber of Commerce case (EN ↔ SV) and the events have no hreflang pair. The package keeps the earlier pairs.
  - `/insikter/cmos-of-tomorrow-niklas-digiexam/` points its English hreflang at `/en/insight/cmos-of-tomorrow-niklas-digiexam/`, which redirects. It should point at `/en/case/cmos-of-tomorrow-niklas-digiexam/`.
- **The Isabelle Coquet and Oliver Sträng Paschetto profiles** are still noindex with no bio. The package keeps them on request.
- **Swedish YouTube page title typo** *(re-checked)*. It reads "**2B** YouTube-marknadsföring för industriföretag" (missing "B").
- **Legacy internal links** *(from 2026-11-17)*. Older posts link to 87 retired URLs (for example `/insikter/gabriel-ghavami/…`, `/digital-marknadsforing/`, `/en/services/web-development/`).
  - 82 of them redirect.
  - `/en/services/` and `/vara-tjanster/` return 404.
  - Update the links to the final URLs.
- **Off-domain link in the Swedish TÜV NORD case** *(from 2026-11-17)*. The "B2B digital marknadsföring" link points to an external non-public domain instead of `https://www.gomogroup.com/b2b-digital-marknadsforing/`.

## SEO and agent-readiness gaps
- **Author markup lags the visible bylines** *(from 2026-11-17)*.
  - Only 70 of the 118 articles with an author box also carry the author as Person structured data. Henrik Anderberg's 18 articles and the 30 articles by other colleagues have none.
  - 56 insights have no author at all.
  - Adding `author` Person markup wherever the box is shown would strengthen E-E-A-T signals for GEO.
- **Booking page with an external canonical** *(from 2026-11-17)*. `/boka-analys/` (published 2026-11-16) is `noindex` and sets its canonical to a Google Calendar booking URL. That is fine for a booking page, but link to it only from CTAs and keep it out of the sitemap.
- **The English event pages are missing from the sitemap.** The sitemap lists only the Swedish `/event/` paths *(re-checked)*.
- **Unrelated SEO title on the Volvo case (SV)** *(from 2026-10-19)*.
- **Sitemap URLs that redirect** *(re-checked)*. The sitemap still lists `/event/b2b-geo-seminar-may-2026/` (redirects to the English event) and the two `/videos/…` pages (redirect to the homepage; remove them from `videostype-sitemap.xml`).
- **Noindex pages** *(re-checked)*. `/vara-tjanster/google-ads-stockholm/` (noindex, nofollow) and `/en/category/uncategorized/` are left out. Check that this is intended.
- **Broken GA4 landing page.** `/ga4/` redirects to the homepage *(re-checked)*.
- **Orphan pages** *(re-checked)*. These are noindex and are left out: the thank-you pages (including `/tack/` and `/tack-download/`), `/chatgpt-kurs/`, `/vinga-hiss/`, `/boka-analys/`, `/en/email-signature/`, the logo and brand guideline pages (now linked from the footer), `/en/about-us-new/`, and `/knowledge-hub/` with its 4 posts. Unpublish anything that shouldn't be public.
- **Bot protection served to crawlers** *(re-checked)*. During this crawl, the SiteGround "Checking the site connection security" page was again served to a few requests; every page loaded on retry. Consider allowlisting AI user agents in SiteGround's bot protection.

## Broken links and content errors
- **Links to `/page-404/`** from `/solution/segment-b2b-saas-tech/` and `/solution/segment-sme/` *(re-checked)*.
- **Links to unpublished draft pages** (`website-design-new`, `website-development-new`) from the website design and development pages (EN and SV) *(re-checked)*.
- **Missing contact form** *(re-checked)*. The Swedish YouTube page and `/insikter/best-practice-mot-digital-tillvaxt/` show "Fel: Kontaktformulär hittades inte."
- **Wrong city.** The `google-ads-goteborg` H1 says "Annonsering: Google Ads i Stockholm" *(re-checked)*.
- **Copy carried over from other pages:**
  - "All four companies now have:" appears on the HighFive and West Sweden Chamber of Commerce cases *(re-checked)*.
  - Four pages still contain "wireframe your new website" *(re-checked)*.
  - The EN security-company case uses the Alfa Laval H1, and `seo-byra-goteborg` contains SEA copy *(from 2026-10-19)*.
- **Inconsistent figures:**
  - The Swedish-manufacturer case's meta description says 2% → **11%**, while the page says 2% → **7%** *(re-checked)*.
  - The Fru Bohlin traffic uplift is given as 1,200%, 1,255% and 1,180% *(from 2026-10-19)*.
- **Wrong names.** The Digiexam interviewee is captioned "Niklas Vernersson" on three pages but is Niklas Borgström *(re-checked)*. Anja Simonsson's title and the Gustafsson/Gustavsson spelling also differ between pages *(from 2026-10-19)*.
- **Inconsistent job titles.** Henrik Anderberg is "EVP / Vice VD" on cards but "Chief Client Officer" in his page title. Puja Kumari is "Vice Managing Director" on cards but "User Experience Manager" in her title *(re-checked)*.
- **Untranslated Swedish profiles.** The Swedish team profiles show English bios *(from 2026-10-19)*.
- **Stale career form** *(re-checked)*. The career form still defaults to "Head of Client Success" (on 8 pages).
- **Typos.** "Generetativ" on the SV enterprise solution page *(re-checked)*. A stray `/div>` on the SV solution pages *(from 2026-10-19)*.
