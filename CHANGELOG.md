# Changelog: GO MO Group Agentic Web Package

## v1.5.1 (plugin patch, 2026-12-14)

PageSpeed on `/kontakta-oss/` failed "Accessibility tree is not well-formed" in Agentic Browsing (3/4) with "Select element must have an accessible name", for the country dropdown. The site's form fields sit inside empty `<label>`s: text fields fall back to their placeholder, but a dropdown has none. The service-page dropdowns ("What are you looking for?") are built the same way. This was already the case before v1.5.0. Only the WordPress plugin changes.

- **`gomo-api/includes/class-webmcp.php`:** every named Contact Form 7 dropdown without an accessible name (no `aria-label`, `aria-labelledby`, `title` or `<label for>`) gets an `aria-label`. It uses the same text as its WebMCP description without "(required)": "Land där företaget finns" / "Country the business is based in" for `country`, otherwise its first option. This is an accessibility fix, so it applies even when the WebMCP form labels are switched off.
- Plugin version 1.5.1 (`GOMO_API_VERSION`, which also appears in `/agent/v1/` responses). The data, discovery files and MCP server are unchanged.
- **Tests:** `tests/php/webmcp_test.php` now has 81 checks. All three dropdowns in the fixtures get a name, existing names are kept, and nothing else changes when WebMCP is off.

## v1.5.0 (agentic-web-2026-12)

Built from a Firecrawl crawl of www.gomogroup.com on **2026-12-14**.

**Coverage.** Discovery combined the live sitemaps (329 URLs), the Firecrawl site map, the v1.4.0 page index, the WordPress REST API (all public post types, both languages) and every internal link found in the raw HTML of each crawled page, followed for up to three rounds. 414 URLs were fetched. Each one is either in the index, redirects to a URL in the index, returns 404, is marked `noindex`, or is a file or feed rather than a page.

**Change detection.** Every page was compared with v1.4.0 on modification date, title, meta description and page-specific text, after removing site-wide elements (menus, footer, related-post widgets, lazy-load placeholders and teaser link labels).

Compared with v1.4.0 (crawled 2026-11-17), the page index grows **from 327 to 333 URLs (136 English, 197 Swedish)**: 6 pages added, 0 removed and 183 updated. All other canonical URLs are unchanged, so existing integrations keep working.

### Pages added (6)

| URL | Language | Type | Published | Note |
|---|---|---|---|---|
| https://www.gomogroup.com/case/generativ-ai-fran-hype-till-faktisk-affarsnytta-2/ | sv | case | 2025-07-31 | Swedish version of `generative-ai-from-hype-to-real-business-value` ("Effektivisera med AI-workshops"). Replaces the URL removed in v1.4.0. |
| https://www.gomogroup.com/en/case/ai-training-daily-ai-habit/ | en | case | 2026-11-30 | New case: 5,000 people trained since 2023; 57% daily AI use two months after training. |
| https://www.gomogroup.com/en/case/published-answers-lifted-google-ai-citations-from-16-to-27/ | en | case | 2026-12-01 | New GEO case: Google AI citations 16% → 27% in three weeks. |
| https://www.gomogroup.com/en/case/auag-funds-generative-engine-optimization-case-study/ | en | case | 2026-12-02 | New GEO case: AuAg Funds, 116 conversions from AI tools at 12.4%. English only. |
| https://www.gomogroup.com/case/publicerade-svar-lyfte-google-ai-citeringar-fran-16-till-27/ | sv | case | 2026-12-04 | Swedish version of the above. |
| https://www.gomogroup.com/case/sa-blir-ai-en-del-av-arbetsdagen-lardomar-fran-fler-an-5-000-utbildade-sedan-2023/ | sv | case | 2026-12-07 | Swedish version of the above. |

38 new URLs were found and left out because the site marks them `noindex`:
- `/boka-analys/` (Boka kostnadsfri analys – se hur ert företag hittas)
- `/chatgpt-kurs/` (ChatGPT-utbildning övningsdokument och kursmaterial)
- `/en/about-us-new/` (About GO MO Group \| B2B Commercial Transformation)
- `/en/email-signature/` (Professional Email Signature Generator - Easy Setup)
- `/en/logo-brand-guidelines/` (Logo & Brand Guidelines – Visual Identity Standards)
- `/en/team/khushi-dadhich/` (Khushi Dadhich \| GO MO Group)
- `/en/team/oliver-wilkenson/` (Oliver Wilkenson \| GO MO Group)
- `/en/team/rutuja-parge/` (Rutuja Parge \| GO MO Group)
- `/en/team/sahil-sawant/` (Sahil Sawant \| GO MO Group)
- `/en/team/shikhar-deopa/` (Shikhar Deopa \| GO MO Group)
- `/en/team/ville-olsson/` (Ville Olsson \| GO MO Group)
- `/en/thank-you-download/` (Thank You for Downloading - Check Your Inbox)
- `/en/thank-you-geo-playbook/` (GEO Playbook Download Confirmed - Check Your Inbox)
- `/en/thank-you-webinar-2/` (Your Webinar Spot Is Secured - Registration Complete)
- `/en/thank-you-webinar-3/` (Webinar Registration Confirmed - Thank You for Signing Up)
- `/en/thank-you-webinar-4/` (You're All Set - Webinar Registration Successfully Confirmed)
- `/en/thank-you-webinar-5/` (Your Webinar Spot Is Reserved - Registration Complete)
- `/en/thank-you-webinar-6/` (Successfully Registered - Thank You for Signing Up)
- `/en/thank-you-webinar-7/` (Registration Complete - Your Webinar Access Is Confirmed)
- `/en/thank-you-webinar-8/` (Webinar Registration Confirmed - You're All Set)
- `/en/thank-you-webinar/` (Webinar Registration Confirmed - Thank You for Joining)
- `/en/thank-you/` (Thank You for Your Message - We'll Contact You Soon)
- `/knowledge-hub/` (Knowledge Hub - Utforska expertkunskap och resurser)
- `/knowledge-hub/15-snabba-ai-for-forsaljning/` (15 snabba: AI för försäljning \| GO MO Group)
- `/knowledge-hub/ai-och-mansklig-synergi-med-bybrick-med-gabriel-ghavami/` (AI och Mänsklig Synergi med byBrick med @Gabriel Ghavami \| GO MO Group)
- `/knowledge-hub/b2b-marknadsforing-med-ai-chatgpt-och-gemini-go-mo-group/` (B2B SEO-bolaget om framtidens marknadsföring med AI: ChatGPT och Gemini \| GO MO Group)
- `/knowledge-hub/skiftet-till-en-digital-first-era-go-mo-group/` (Pull Marketing vs. Push Marketing: Viktiga skillnader i strategi och utvecklingen mot en digital-first, AI-förstärkt era \| GO MO Group)
- `/logo-brand-guidelines/` (Logo & Brand Guidelines – Riktlinjer för varumärket)
- `/medarbetare/khushi-dadhich/` (Khushi Dadhich \| GO MO Group)
- `/medarbetare/oliver-wilkenson/` (Oliver Wilkenson \| GO MO Group)
- `/medarbetare/rutuja-parge/` (Rutuja Parge \| GO MO Group)
- `/medarbetare/sahil-sawant/` (Sahil Sawant \| GO MO Group)
- `/medarbetare/shikhar-deopa/` (Shikhar Deopa \| GO MO Group)
- `/medarbetare/ville-olsson/` (Ville Olsson \| GO MO Group)
- `/tack-download/` (Tack för din nedladdning - Kolla din inkorg)
- `/tack/` (Tack för ditt meddelande - Vi kontaktar dig snart)
- `/vara-tjanster/google-ads-stockholm/` (Google Ads Stockholm \| GO MO Group)
- `/vinga-hiss/` (Vinga Hiss ChatGPT-prompt och AI-verktyg)

The new team profiles among them belong to people who are listed in the team data; their profile URLs are not published while the site keeps them `noindex`.

### Pages removed (0)

None. Every v1.4.0 URL still returns 200 at the same address. Known redirecting URLs (for example `/case/case-gen-ai/` and old team URLs that redirect to the about page) stay out of the index.

### Pages updated (183)

The site republished most pages on 2026-12-10 (137 pages carry that modified date). For most of them only the SEO title or meta description changed. Site-wide, link and button labels became more descriptive ("Read more about …", "Summarize with ChatGPT", social links) and many images got alt text; those changes are not listed per page.

**Team listings changed (4)**

| URL | What changed |
|---|---|
| https://www.gomogroup.com/en/about-us/ | Team grid: Pratiksha Jondhalekar (Jr. Recruitment Specialist), Khushi Dadhich (Sr. Human Resource Specialist), Shikhar Deopa and Rutuja Parge (Sr. SEO Analyst), Sahil Sawant (Marketing Automation Specialist) and Ville Olsson (Copywriter) added. New titles for Priya Bhoi, Veeraj Dattatray Jadhav, Prasad Gokhale, Shashank Ambagade, Mridul Malhotra, Jigar Kantilal Dhulla, Meenal Yelsangikar, Roshni Bhuta, Pratik Chiwarkar and Krantiraj Mohanrao Patil. Nobody removed. |
| https://www.gomogroup.com/om-oss/ | Same team grid changes as `/en/about-us/` (Ville Olsson was already listed). |
| https://www.gomogroup.com/en/contact-us/ | Contact roster now lists 12 people (Gabriel Ghavami, Safa Soltani, Henrik Anderberg, Anuvinder Singh, Puja Kumari, Lina Nygren, Ida E. Ghavami, Naghme Mehrooz, Rickard Koskenniemi, Isabelle Coquet, Oliver Sträng Paschetto, Oliver Wilkenson), each with call, email and LinkedIn buttons instead of role captions. Phone numbers and emails are unchanged. |
| https://www.gomogroup.com/kontakta-oss/ | Same roster change as `/en/contact-us/`. New page title. |

**Archive pages changed (3)**

| URL | What changed |
|---|---|
| https://www.gomogroup.com/case/ | Adds the new AI training case (`/case/sa-blir-ai-en-del-av-arbetsdagen-…/`). The other new Swedish cases are not listed (see SITE-FINDINGS.md). New title. |
| https://www.gomogroup.com/en/case/ | Adds the new AI training case (`/en/case/ai-training-daily-ai-habit/`). The two new GEO cases are not listed (see SITE-FINDINGS.md). New title. |
| https://www.gomogroup.com/insikter/ | Teaser titles shortened ("| GO MO Group" removed). New title. |

**Body content changed (20)**

| URL | What changed |
|---|---|
| https://www.gomogroup.com/en/case/first-swedish-b2b-website-full-agentic-layer/ | Flow diagram labels added ("Buyer asks an AI agent", "Buyer confirms", "Lead lands in WooCommerce").  |
| https://www.gomogroup.com/case/forsta-svenska-b2b-webbplatsen-med-agentiskt-lager/ | Swedish version of the above.  |
| https://www.gomogroup.com/en/case/how-segmented-b2b-outreach-generated-15-sales-qualified-leads/ | Email sequence diagram labels added (Email 1–3). Modified 2026-12-10 (was 2026-10-28). |
| https://www.gomogroup.com/case/sa-gav-en-segmenterad-b2b-kampanj-15-kvalificerade-leads/ | Swedish version of the above. Modified 2026-12-10 (was 2026-10-28). |
| https://www.gomogroup.com/en/insight/we-tested-llms-txt-so-you-dont-have-to-heres-what-the-data-actually-says/ | Calls to action reworded; the full experiment is now offered as a PDF. New meta description; modified 2026-12-10 (was 2026-07-08). |
| https://www.gomogroup.com/en/insight/b2b-sales-as-we-know-it-is-dead/ | Author box added (Gabriel Ghavami, Founder & CEO).  |
| https://www.gomogroup.com/en/insight/voice-search-optimization/ | Author box added (Shweta Dabholkar, Sr. Content Writer). Modified 2026-12-01 (was 2026-06-04). |
| https://www.gomogroup.com/en/insight/project-management-challenges-and-solutions/ | Author box added (Henrik Anderberg) and a link to Ida E. Ghavami's profile. Modified 2026-12-08 (was 2024-05-10). |
| https://www.gomogroup.com/en/insight/how-to-reduce-the-bounce-rate/ | External source links (Neil Patel, Backlinko) removed; broken internal link to `/en/insikter/…` fixed. Modified 2026-12-02 (was 2026-06-04). |
| https://www.gomogroup.com/insikter/framtidens-marknadsforing-chatgpt3/ | External source links removed; back link now points to `/insikter/`. Modified 2026-12-01 (was 2026-06-04). |
| https://www.gomogroup.com/insikter/mobil-e-handel-kop/ | "Läs också" link added. Modified 2026-12-10 (was 2024-05-11). |
| https://www.gomogroup.com/insikter/internationell-och-flersprakig-seo/ | "Läs också" link to the hotel SEO case added. New title. Title: “Internationell och flerspråkig SEO: så bör du tänka, av Gabriel Ghavami” → “Internationell och flerspråkig SEO: så bör du tänka”; modified 2026-12-10 (was 2026-06-04). |
| https://www.gomogroup.com/insikter/datadriven-marknadsforing/ | "Läs också" link added. New title. Title: “Datadriven kommunikation ger tydliga resultat - Gabriel Ghavami” → “Datadriven kommunikation ger tydliga resultat”; modified 2026-12-10 (was 2024-05-11). |
| https://www.gomogroup.com/en/insight/pull-marketing-vs-push-marketing/ | "Related: B2B digital marketing" link added. Modified 2026-12-10 (was 2024-05-10). |
| https://www.gomogroup.com/en/insight/utilizing-googles-data-to-win/ | "Pull marketing" tag added.  |
| https://www.gomogroup.com/vara-tjanster/pull-marketing/ | New paragraph linking to the insurance company case; image alt texts added. Modified 2026-12-08 (was 2024-07-30). |
| https://www.gomogroup.com/vara-tjanster/webbyra-stockholm/ | Link to the Gothenburg web agency page added; image alt texts added. Modified 2026-12-08 (was 2025-04-28). |
| https://www.gomogroup.com/vara-tjanster/agentic-web/ | "Cloudflare Radar" source label removed.  |
| https://www.gomogroup.com/en/team/ida-e-ghavami/ | Link to the project management article added. Still says GO MO started in 2012 (see SITE-FINDINGS.md). Modified 2026-12-08 (was 2025-04-28). |
| https://www.gomogroup.com/medarbetare/rickard-koskenniemi/ | Contact links now have accessible labels ("Ring", "LinkedIn-profil"). Number and email unchanged.  |

**Minor or markup-only body changes (10)**

| URL | What changed |
|---|---|
| https://www.gomogroup.com/en/career-form/ | Heading "Apply to GO MO Group" added. Title: “Career application” → “Career Application Form - Join Our Digital Team Today”; new meta description. |
| https://www.gomogroup.com/karriar-form/ | Heading "Ansök till GO MO Group" added. Title: “Karriär form” → “Karriärformulär - Skicka in din ansökan”. |
| https://www.gomogroup.com/en/events/ | Teaser text fix. New meta description. |
| https://www.gomogroup.com/events/ | Teaser text fix. New meta description. |
| https://www.gomogroup.com/insikter/ai-i-marknadsforing-slutet-for-webbplatstrafik-som-vi-kanner-den/ | Invisible character added at the start of the text; no visible change. Modified 2026-12-10 (was 2026-06-24). |
| https://www.gomogroup.com/en/event/b2b-marketing-seminar-for-future-of-search/ | Previous/next gallery navigation added. New meta description; modified 2026-12-10 (was 2026-06-04). |
| https://www.gomogroup.com/event/b2b-marketing-seminar-for-future-of-search/ | Previous/next gallery navigation added. New meta description; modified 2026-12-10 (was 2026-06-04). |
| https://www.gomogroup.com/en/event/b2b-geo-seminar-june-2026/ | Previous/next gallery navigation added. New meta description; modified 2026-12-10 (was 2026-10-20). |
| https://www.gomogroup.com/event/b2b-geo-seminar-june-2026/ | Previous/next gallery navigation added. New meta description; modified 2026-12-10 (was 2026-10-20). |
| https://www.gomogroup.com/en/event/b2b-geo-seminar-may-2026/ | Previous/next gallery navigation added.  |

**Title changed (45)**

| URL | What changed |
|---|---|
| https://www.gomogroup.com/case/medtech-webbinarium-b2b-eventmarknadsforing/ | Title: “Så lockade ett medicinteknikföretag deltagare från cirka 115 organisationer till sitt webbinarium” → “Medtech-webbinarium som lockade 115 organisationer”; modified 2026-12-10 (was 2026-11-03). |
| https://www.gomogroup.com/code-of-conduct/ | Title: “Uppförandekod” → “Uppförandekod – Våra etiska riktlinjer och principer”. |
| https://www.gomogroup.com/cookies-regler/ | Title: “Cookies & regler” → “Cookies & regler – Så hanterar vi dina personuppgifter”; new meta description; modified 2026-11-27 (was 2025-07-14). |
| https://www.gomogroup.com/en/ | Title: “GO MO – International B2B Agency \| Digital Marketing & Generative AI” → “B2B Digital Marketing & AI Agency”; modified 2026-11-30 (was 2026-05-13). |
| https://www.gomogroup.com/en/career/sr-seo-analyst/ | Title: “Sr. SEO Analyst” → “Senior SEO Analyst – Join Our Team”; modified 2026-12-10 (was 2026-02-20). |
| https://www.gomogroup.com/en/case/medtech-webinar-b2b-event-marketing/ | Title: “A MedTech company needed to fill the room. We did it with the right people.” → “MedTech webinar that filled the room”; modified 2026-12-01 (was 2026-10-16). |
| https://www.gomogroup.com/en/case/seo-for-global-giants-volvo-group/ | Title: “SEO and business development for global markets by Gabriel Ghavami” → “SEO and Business Development for Global Markets”; modified 2026-12-10 (was 2025-02-18). |
| https://www.gomogroup.com/en/case/swedish-manufacturer-enterprise-digital-marketing/ | Title: “Enterprise Digital Marketing for a Swedish Manufacturing Giant” → “Enterprise Digital Marketing for a Swedish Manufacturer”; new meta description; modified 2026-12-10 (was 2026-02-20). |
| https://www.gomogroup.com/en/code-of-conduct/ | Title: “Code of Conduct” → “Code of Conduct – Our Business Ethics and Standards”. |
| https://www.gomogroup.com/en/cookie-policy/ | Title: “Cookie Policy” → “Cookie Policy – How GO MO Group Uses Website Cookies”; new meta description; modified 2026-11-27 (was 2025-07-14). |
| https://www.gomogroup.com/en/geo-playbook/ | Title: “GEO Playbook – Your Guide to AI Search Visibility” → “GEO Playbook: Your Guide to AI Search Visibility”; new meta description. |
| https://www.gomogroup.com/en/insight/future-of-search-strategy-b2b-enterprises/ | Title: “Learn How GEO is Reshaping Digital Strategy for B2B Enterprises” → “How GEO Is Reshaping Digital Strategy for B2B Enterprises”; modified 2026-12-10 (was 2026-03-04). |
| https://www.gomogroup.com/en/insight/harnessing-indias-innovation-and-growth-insights-from-cecilia-oskarsson/ | Title: “Harnessing India’s Innovation & Growth \| Insights from Cecilia Oskarsson” → “India's Innovation & Growth \| Cecilia Oskarsson Insights”; new meta description; modified 2026-12-10 (was 2026-04-03). |
| https://www.gomogroup.com/en/insight/how-centralized-b2b-seo-facilitates-economies-of-scale/ | Title: “Centralized B2B SEO Facilitates Economies of Scale by Gabriel Ghavami” → “Centralized B2B SEO Facilitates Economies of Scale”; modified 2026-12-10 (was 2024-05-09). |
| https://www.gomogroup.com/en/insight/inside-the-partnership-shaping-the-next-phase-of-sweden-and-india-collaboration/ | Title: “Inside the Sweden–India Partnership Shaping the Future of Industry” → “The Sweden–India Partnership Shaping the Future of Industry”; modified 2026-12-10 (was 2026-04-03). |
| https://www.gomogroup.com/en/insights/ | Title: “Digital Marketing Insights” → “Digital Marketing Insights for Business Growth Online”. |
| https://www.gomogroup.com/en/privacy-policy/ | Title: “Privacy Policy” → “Privacy Policy – How We Protect Your Personal Data”; new meta description. |
| https://www.gomogroup.com/en/services/seo-search-engine-optimization/ | Title: “B2B SEO agency” → “B2B SEO Agency \| Search Engine Optimization”; modified 2026-12-10 (was 2024-07-30). |
| https://www.gomogroup.com/en/team/lina-nygren/ | Title: “Lina Nygren, Vice President SME Strategy & Success” → “Lina Nygren, VP SME Strategy & Success”; modified 2026-12-10 (was 2026-09-18). |
| https://www.gomogroup.com/gdpr/ | Title: “Integritetspolicy” → “Integritetspolicy och dataskydd för GO MO Group”; new meta description. |
| https://www.gomogroup.com/insikter/agil-digital-strategi/ | Title: “Agil B2B digital strategi som når B2B-kunder \| Gabriel Ghavami” → “Agil B2B digital strategi som når B2B-kunder”; modified 2026-12-10 (was 2024-05-11). |
| https://www.gomogroup.com/insikter/att-ta-tillvara-indiens-innovation-och-tillvaxt-insikter-fran-cecilia-oskarsson/ | Title: “Att ta tillvara Indiens innovation och tillväxt \| Cecilia Oskarsson” → “Indiens innovation och tillväxt \| Cecilia Oskarsson”; modified 2026-12-10 (was 2026-06-03). |
| https://www.gomogroup.com/insikter/bygging-uddemann-och-gomo-group-digital-partnerskap/ | Title: “SEO och webbutveckling för Bygging-Uddemann av Gabriel Ghavami” → “SEO och webbutveckling för Bygging-Uddemann”; modified 2026-12-10 (was 2024-05-11). |
| https://www.gomogroup.com/insikter/content-marketing-byra-stockholm-och-goteborg/ | Title: “Content agency in Stockholm and Gothenburg by Gabriel Ghavami” → “Contentbyrå i Stockholm och Göteborg”; new meta description; modified 2026-12-10 (was 2024-06-14). |
| https://www.gomogroup.com/insikter/digital-marknadsforing-seo-och-utvecklingen/ | Title: “Kundanpassad digital marknadsföring och SEO - Gabriel Ghavami” → “Kundanpassad digital marknadsföring och SEO”; new meta description; modified 2026-12-10 (was 2024-05-11). |
| https://www.gomogroup.com/insikter/digital-narvaro-och-dess-betydelse/ | Title: “Varför är den digitala närvaron viktig för företag idag? Av Gabriel Ghavami” → “Varför är digital närvaro viktig för företag idag?”; new meta description; modified 2026-12-10 (was 2024-05-11). |
| https://www.gomogroup.com/insikter/digitala-tidens-saljare/ | Title: “Den digitala tidens säljare, trogna kunder och Google, av Gabriel Ghavami” → “Den digitala tidens säljare, trogna kunder och Google”; new meta description; modified 2026-12-10 (was 2024-05-11). |
| https://www.gomogroup.com/insikter/effekt-av-rykteshantering-och-positiva-omdomen/ | Title: “Rykteshantering på nätet och effekten av positiva omdömen - Gabriel Ghavami” → “Rykteshantering online och effekten av positiva omdömen”; new meta description; modified 2026-12-10 (was 2024-05-11). |
| https://www.gomogroup.com/insikter/faktorer-for-jamforelse-av-byraer/ | Title: “4 viktiga frågor att ställa när du väljer digital byrå - Gabriel Ghavami” → “4 viktiga frågor att ställa när du väljer digital byrå”; modified 2026-12-10 (was 2024-05-14). |
| https://www.gomogroup.com/insikter/fyra-skal-varfor-ditt-seo-arbete-inte-kan-vanta-langre/ | Title: “4 skäl till varför ditt SEO-arbete inte kan vänta längre - Gabriel Ghavami” → “4 skäl till varför ditt SEO-arbete inte kan vänta längre”; new meta description; modified 2026-12-10 (was 2024-05-11). |
| https://www.gomogroup.com/insikter/gdpr-forberedelse/ | Title: “GDPR - what is it and how can you prepare? by Gabriel Ghavami” → “GDPR: vad är det och hur förbereder du dig?”; modified 2026-12-10 (was 2024-05-11). |
| https://www.gomogroup.com/insikter/ledarskapsmentaliteten-som-formar-tillverkningsindustrins-framtid/ | Title: “Inblick i ledarskapsmentaliteten som formar tillverkningsindustrins framtid” → “Ledarskapsmentaliteten som formar industrins framtid”; modified 2026-12-10 (was 2026-04-03). |
| https://www.gomogroup.com/insikter/ny-hemsida-tips/ | Title: “Ny hemsida? Läs våra SEO-tips för lanseringen - Gabriel Ghavami” → “Ny hemsida? Läs våra SEO-tips för lanseringen”; new meta description; modified 2026-12-10 (was 2024-05-11). |
| https://www.gomogroup.com/insikter/oka-din-trafik-seo/ | Title: “4 Sharp SEO Tricks to Increase Your Traffic by Gabriel Ghavami” → “4 vassa SEO-knep för att öka din trafik”; new meta description; modified 2026-12-10 (was 2026-06-04). |
| https://www.gomogroup.com/insikter/onlinemarknadsforing/ | Title: “Onlinemarknadsföring: 4 grundläggande fördelar \| Gabriel Ghavami” → “Onlinemarknadsföring: 4 grundläggande fördelar”; new meta description; modified 2026-12-10 (was 2024-05-11). |
| https://www.gomogroup.com/insikter/pull-marketing-och-seo-ar-har-att-stanna/ | Title: “SEO & B2B Marketing \| Select Pull Marketing by Gabriel Ghavami” → “Pull-marketing och SEO i B2B-marknadsföring”; new meta description; modified 2026-12-10 (was 2026-06-04). |
| https://www.gomogroup.com/insikter/seo-digital-tillvaxt-och-digital-kommunikation/ | Title: “5 steg för digital tillväxt genom hållbar SEO, av Gabriel Ghavami” → “5 steg för digital tillväxt genom hållbar SEO”; modified 2026-12-10 (was 2024-05-11). |
| https://www.gomogroup.com/insikter/seo-handlar-om-att-svara-pa-de-fragor-dina-intressegrupper-staller-till-google/ | Title: “Sökmotoroptimering: Betydelsen av användarvänlighet, av Gabriel Ghavami” → “SEO och användarvänlighet: därför hänger de ihop”; new meta description; modified 2026-12-10 (was 2024-05-11). |
| https://www.gomogroup.com/insikter/seo-potential-for-tillverknings-industrin/ | Title: “The potential of SEO for manufacturing companies by Gabriel Ghavami” → “SEO-potentialen för tillverkningsindustrin”; new meta description; modified 2026-12-10 (was 2026-06-04). |
| https://www.gomogroup.com/insikter/seo-tips-for-vinnande-lankbyggen/ | Title: “SEO: 4 Tips for Winning Link Building in 2017 and Beyond by Gabriel Ghavami” → “SEO: 4 tips för vinnande länkbyggen”; new meta description; modified 2026-12-10 (was 2024-05-11). |
| https://www.gomogroup.com/insikter/sokmarknadsforing-och-marknadsforing-online/ | Title: “Increase Your Visibility With Search Marketing by Gabriel Ghavami” → “Öka din synlighet med sökmarknadsföring”; modified 2026-12-10 (was 2024-05-11). |
| https://www.gomogroup.com/insikter/strategi-for-digital-marknadsforing-seo/ | Title: “Digital Marketing: A Must For Every Business by Gabriel Ghavami” → “Digital marknadsföring: ett måste för alla företag”; new meta description; modified 2026-12-10 (was 2026-02-20). |
| https://www.gomogroup.com/insikter/webbyra-i-stockholm/ | Title: “Webbyrå i Stockholm – driv kvalitativ trafik och få affärer” → “Webbyrå i Stockholm – driv kvalitativ trafik och få affärer”; modified 2026-12-10 (was 2024-06-14). |
| https://www.gomogroup.com/karriar/ | Title: “Digital Marknadsföring, Lediga jobb” → “Karriär inom Digital Marknadsföring – Lediga Jobb”. |
| https://www.gomogroup.com/medarbetare/lina-nygren/ | Title: “Lina Nygren, Vice President SME Strategy & Success” → “Möt Lina Nygren, VP SME Strategy & Success”; modified 2026-12-10 (was 2026-11-02). |

**Meta description changed (38)**

| URL | What changed |
|---|---|
| https://www.gomogroup.com/case/hur-ett-b2b-foretag-i-byggsektorn-nadde-1200-romi/ | New meta description; modified 2026-12-10 (was 2026-10-01). |
| https://www.gomogroup.com/case/varumarkessystem-och-identitet/ | New meta description; modified 2026-12-10 (was 2026-06-03). |
| https://www.gomogroup.com/en/case/brand-systems-and-identity/ | New meta description; modified 2026-12-10 (was 2026-06-03). |
| https://www.gomogroup.com/en/case/data-driven-pr/ | New meta description; modified 2026-12-10 (was 2025-02-18). |
| https://www.gomogroup.com/en/digital-marketing-for-scale-ups/ | New meta description; modified 2026-11-30 (was 2026-06-03). |
| https://www.gomogroup.com/en/insight/b2b-digital-marketing/ | New meta description; modified 2026-12-10 (was 2024-05-10). |
| https://www.gomogroup.com/en/insight/b2b-marketing-amidst-covid-19/ | New meta description; modified 2026-12-10 (was 2024-05-09). |
| https://www.gomogroup.com/en/insight/closing-the-b2b-commerce-discovery-gap/ | New meta description; modified 2026-12-10. |
| https://www.gomogroup.com/en/insight/from-ai-hype-to-real-implementation-inside-modern-organisations/ | New meta description; modified 2026-12-10 (was 2026-11-02). |
| https://www.gomogroup.com/en/insight/from-uddevalla-to-the-world-fkab-embarks-on-an-ai-driven-journey-for-sales-and-marketing/ | New meta description; modified 2026-12-10 (was 2026-03-20). |
| https://www.gomogroup.com/en/insight/inside-the-leadership-mindset-shaping-the-future-of-manufacturing/ | New meta description; modified 2026-12-10 (was 2026-06-03). |
| https://www.gomogroup.com/en/insight/thought-leadership/ | New meta description; modified 2026-12-10 (was 2024-05-09). |
| https://www.gomogroup.com/en/insight/welcome-to-the-agentic-era/ | New meta description; modified 2026-12-10 (was 2026-06-04). |
| https://www.gomogroup.com/en/insight/your-buyers-are-asking-ai-is-your-brand-in-the-answer/ | New meta description; modified 2026-12-10 (was 2026-06-01). |
| https://www.gomogroup.com/en/insight/your-website-is-getting-ai-traffic-you-just-cant-see-it-yet/ | New meta description; modified 2026-12-10 (was 2026-06-25). |
| https://www.gomogroup.com/en/services/b2b-youtube-marketing/ | New meta description; modified 2026-12-10 (was 2026-06-17). |
| https://www.gomogroup.com/en/services/website-design/ | New meta description; modified 2026-12-10 (was 2026-05-15). |
| https://www.gomogroup.com/en/services/website-development/ | New meta description; modified 2026-12-10 (was 2026-04-27). |
| https://www.gomogroup.com/insikter/ai-agenter-och-b2b-kopresan-ett-fundamentalt-skifte/ | New meta description; modified 2026-12-10 (was 2026-08-19). |
| https://www.gomogroup.com/insikter/ai-first-marknadsforing-de-nya-reglerna-for-beslutsfattande-inom-b2b-2026/ | New meta description; modified 2026-12-10 (was 2026-11-08). |
| https://www.gomogroup.com/insikter/best-practice-mot-digital-tillvaxt/ | New meta description; modified 2026-12-10 (was 2026-02-20). |
| https://www.gomogroup.com/insikter/centraliserad-b2b-seo/ | New meta description; modified 2026-12-10 (was 2025-04-28). |
| https://www.gomogroup.com/insikter/customer-experience-optimization/ | New meta description; modified 2026-12-10 (was 2024-05-11). |
| https://www.gomogroup.com/insikter/digitala-strategier-och-exekution/ | New meta description; modified 2026-12-10 (was 2026-02-20). |
| https://www.gomogroup.com/insikter/en-valdesignad-hemsida-essentiell-for-foretagets/ | New meta description; modified 2026-12-10 (was 2026-02-20). |
| https://www.gomogroup.com/insikter/marknadsfor-ditt-foretag-med-hjalp-av-digitala-strategier/ | New meta description; modified 2026-12-10 (was 2024-05-11). |
| https://www.gomogroup.com/insikter/modern-hemsida-sokmotorsoptimerad/ | New meta description; modified 2026-12-10 (was 2024-05-11). |
| https://www.gomogroup.com/insikter/professionella-plattformar-for-e-handel/ | New meta description; modified 2026-12-10 (was 2024-05-11). |
| https://www.gomogroup.com/insikter/seo-en-oslagbar-kommunikation/ | New meta description; modified 2026-12-10 (was 2024-05-11). |
| https://www.gomogroup.com/insikter/sokoptimering/ | New meta description; modified 2026-12-10 (was 2024-05-11). |
| https://www.gomogroup.com/insikter/trendspaning-seo-2018/ | New meta description; modified 2026-12-10 (was 2024-05-11). |
| https://www.gomogroup.com/insikter/vad-ar-content-marketing/ | New meta description; modified 2026-12-10 (was 2024-05-11). |
| https://www.gomogroup.com/insikter/vardeskapande-marknadsforing/ | New meta description; modified 2026-12-10 (was 2026-06-04). |
| https://www.gomogroup.com/insikter/vi-testade-llms-txt-har-ar-vad-datan-visar/ | New meta description; modified 2026-12-10 (was 2026-11-08). |
| https://www.gomogroup.com/medarbetare/ida-e-ghavami/ | New meta description; modified 2026-12-10 (was 2026-06-05). |
| https://www.gomogroup.com/solution/segment-sme/ | New meta description; modified 2026-12-10 (was 2026-05-13). |
| https://www.gomogroup.com/vara-tjanster/sem-sokmotorsmarknadsforing/ | New meta description; modified 2026-12-10 (was 2026-02-20). |
| https://www.gomogroup.com/vara-tjanster/webbdesign/ | New meta description; modified 2026-12-10 (was 2026-03-27). |

**Modified date only (63).** The page text, title and description are unchanged.

| URL | Modified |
|---|---|
| https://www.gomogroup.com/ | 2026-11-30 (was 2026-07-28) |
| https://www.gomogroup.com/case/ai-genererade-varumarkesfilmer/ | 2026-12-10 (was 2026-06-03) |
| https://www.gomogroup.com/case/b2b-seo-for-den-globala-ledaren-volvo/ | 2026-12-10 (was 2025-04-30) |
| https://www.gomogroup.com/case/case-hotellet-som-tog-tillbaka-sin-digitala-affar-med-hjalp-av-seo/ | 2026-12-10 (was 2025-02-18) |
| https://www.gomogroup.com/case/case-study-digitaliserad-saljprocess/ | 2026-12-10 (was 2025-02-18) |
| https://www.gomogroup.com/case/case-tuv-nord/ | 2026-12-08 (was 2025-02-18) |
| https://www.gomogroup.com/case/datadriven-pr/ | 2026-12-10 (was 2025-11-05) |
| https://www.gomogroup.com/case/dell-lead-generation/ | 2026-12-10 (was 2025-03-03) |
| https://www.gomogroup.com/case/inredningsbolaget-blev-digitalt/ | 2026-12-10 (was 2025-02-18) |
| https://www.gomogroup.com/case/seo-omstallning-i-plotsligt-marknadsskifte/ | 2026-12-10 (was 2025-03-03) |
| https://www.gomogroup.com/case/storbolaget-tog-tillbaka-stafettpinnen/ | 2026-12-10 (was 2025-02-18) |
| https://www.gomogroup.com/case/tillverkningsbolag-okad-komplexitet-i-b2b-forsaljning/ | 2026-12-10 (was 2025-02-21) |
| https://www.gomogroup.com/case/vastsvenska-handelskammaren-fran-spretig-textproduktion-till-ai-styrd-precision/ | 2026-12-01 (was 2026-11-08) |
| https://www.gomogroup.com/en/case/case-digital-marketing-and-growth-audit/ | 2026-12-10 (was 2025-08-04) |
| https://www.gomogroup.com/en/case/case-tuv-nord/ | 2026-12-10 (was 2025-02-18) |
| https://www.gomogroup.com/en/case/digital-marketing-for-disruptor/ | 2026-12-10 (was 2025-03-03) |
| https://www.gomogroup.com/en/case/digitalizing-the-sales-process-to-create-growth-via-pull-marketing-seo/ | 2026-12-10 (was 2025-02-18) |
| https://www.gomogroup.com/en/case/how-this-big-company-acted-fast-and-took-back-the-lead/ | 2026-12-10 (was 2025-02-18) |
| https://www.gomogroup.com/en/case/increased-conversions-and-a-strong-market-position-through-a-digital-shift/ | 2026-12-10 (was 2025-02-18) |
| https://www.gomogroup.com/en/insight/ai-in-marketing-the-end-of-website-traffic-as-we-know-it/ | 2026-12-10 (was 2026-02-17) |
| https://www.gomogroup.com/en/insight/cmos-of-the-future-stefan-lorentzson/ | 2026-12-10 (was 2024-05-15) |
| https://www.gomogroup.com/en/insight/cmos-of-tomorrow-kristina-alstermark/ | 2026-12-10 (was 2026-02-20) |
| https://www.gomogroup.com/en/insight/engineering-job-opportunities-post-engineering-jobs-go-mo-group/ | 2026-12-10 (was 2026-06-04) |
| https://www.gomogroup.com/en/insight/geo-ai-search-glossary/ | 2026-12-02 (was 2026-09-30) |
| https://www.gomogroup.com/en/insight/google-ai-search-optimisation-guide/ | 2026-12-10 (was 2026-10-15) |
| https://www.gomogroup.com/en/insight/how-to-win-organically-on-linkedin/ | 2026-12-10 (was 2026-10-22) |
| https://www.gomogroup.com/en/insight/paradigm-shift-in-digital-marketing/ | 2026-12-10 (was 2024-05-10) |
| https://www.gomogroup.com/en/insight/the-cmos-of-the-future-interview-with-yaya-selva/ | 2026-12-10 (was 2024-05-15) |
| https://www.gomogroup.com/en/insight/the-ethical-frontier-shaping-the-future-with-generative-ai/ | 2026-12-10 (was 2026-11-09) |
| https://www.gomogroup.com/en/insight/the-relationship-between-seo-and-ux/ | 2026-12-08 (was 2024-05-09) |
| https://www.gomogroup.com/en/insight/website-security-and-rankings/ | 2026-12-01 (was 2026-06-04) |
| https://www.gomogroup.com/en/services/sea-search-engine-advertising/ | 2026-12-10 (was 2026-03-11) |
| https://www.gomogroup.com/en/solution/segment-b2b-saas-tech/ | 2026-12-10 (was 2026-03-24) |
| https://www.gomogroup.com/en/team/rickard-koskenniemi/ | 2026-12-10 (was 2026-03-12) |
| https://www.gomogroup.com/insikter/ar-ai-framtiden-for-bygg-och-fastighetsbranschen-go-mo-group/ | 2026-12-10 (was 2026-02-17) |
| https://www.gomogroup.com/insikter/brewhouse-skriver-om-gomo-groups-seo-seminarium/ | 2026-12-10 (was 2024-05-10) |
| https://www.gomogroup.com/insikter/chatgpt-ads-vs-google-ads-tidiga-b2b-resultat-go-mo-group/ | 2026-12-01 (was 2026-10-21) |
| https://www.gomogroup.com/insikter/cmos-of-tomorrow-kristina-rillion/ | 2026-12-10 (was 2026-02-20) |
| https://www.gomogroup.com/insikter/det-ar-2015-varje-foretag-bor-ha-en-funktionell-hemsida/ | 2026-12-10 (was 2024-05-10) |
| https://www.gomogroup.com/insikter/digitala-marknadsforingsforetag/ | 2026-12-10 (was 2024-05-11) |
| https://www.gomogroup.com/insikter/era-kopare-fragar-ai-finns-ert-varumarke-med-i-svaret/ | 2026-12-10 (was 2026-11-05) |
| https://www.gomogroup.com/insikter/framtidens-sok-ar-redan-har-och-forandrar-digital-strategi-for-b2b-bolag/ | 2026-12-10 (was 2026-06-24) |
| https://www.gomogroup.com/insikter/generativ-ai-en-katalysator-for-affarsomvandling-go-mo-group/ | 2026-12-10 (was 2026-02-17) |
| https://www.gomogroup.com/insikter/generativ-ai-en-omvandlande-kraft-i-affarsvarlden/ | 2026-12-10 (was 2024-05-08) |
| https://www.gomogroup.com/insikter/geo-ai-sok-ordlista/ | 2026-12-02 (was 2026-10-05) |
| https://www.gomogroup.com/insikter/googles-mum-uppdatering/ | 2026-12-10 (was 2026-02-20) |
| https://www.gomogroup.com/insikter/implementera-datadriven-marknadsforing/ | 2026-12-10 (was 2024-05-14) |
| https://www.gomogroup.com/insikter/inblick-i-partnerskapet-som-formar-nasta-fas-av-sverige-indien-samarbetet/ | 2026-12-10 (was 2026-06-03) |
| https://www.gomogroup.com/insikter/konverterar-besokare-fran-chatgpt-och-andra-ai-assistenter-battre/ | 2026-12-10 (was 2026-10-22) |
| https://www.gomogroup.com/insikter/pull-marketing-utmana-villkoren/ | 2026-12-10 (was 2024-09-03) |
| https://www.gomogroup.com/insikter/responsiv-design-leverantor/ | 2026-12-10 (was 2024-05-11) |
| https://www.gomogroup.com/insikter/sefina-pantbank-valjer-go-mo-group-som-seo-leverantor/ | 2026-12-10 (was 2024-05-10) |
| https://www.gomogroup.com/insikter/seo-analys-och-effektiv-sokmotoroptimering/ | 2026-12-10 (was 2024-05-10) |
| https://www.gomogroup.com/insikter/seo-byra-stockholm/ | 2026-12-10 (was 2026-02-20) |
| https://www.gomogroup.com/insikter/seo-uppdateringar-som-kommer-forandra-marknadschefens-satt-att-arbeta/ | 2026-12-10 (was 2024-05-10) |
| https://www.gomogroup.com/insikter/snabbrorliga-ledare-accelererar-med-datadriven-pull-marketing/ | 2026-12-10 (was 2024-05-09) |
| https://www.gomogroup.com/insikter/the-ethical-frontier-generative-ai/ | 2026-12-01 (was 2026-11-09) |
| https://www.gomogroup.com/insikter/tillvaxtstrategi/ | 2026-12-10 (was 2026-02-20) |
| https://www.gomogroup.com/insikter/utnyttja-googles-data-for-att-vinna-den-verkliga-effekten-av-b2b-seo/ | 2026-12-10 (was 2024-05-14) |
| https://www.gomogroup.com/insikter/valkommen-till-den-agentiska-eran-nar-din-nasta-kund-kan-vara-en-ai/ | 2026-12-10 (was 2026-06-03) |
| https://www.gomogroup.com/insikter/vinn-marknadsandelar-via-pull-marknadsforing/ | 2026-12-10 (was 2024-05-10) |
| https://www.gomogroup.com/solution/segment-b2b-saas-tech/ | 2026-12-10 (was 2026-05-13) |
| https://www.gomogroup.com/vara-tjanster/seo-sokmotorsoptimering/ | 2026-12-10 (was 2024-05-28) |

**Every other indexed page (144)** is unchanged apart from the site-wide elements described above. Its crawl text in `_source/md/` is refreshed.

**Language pairs.** `/en/case/generative-ai-from-hype-to-real-business-value/` is paired again, with `/case/generativ-ai-fran-hype-till-faktisk-affarsnytta-2/`. The two new cases are paired with their Swedish versions. `data-driven-pr` and `cmos-of-tomorrow-niklas-digiexam` are now paired in the page index as in the case data (the site outputs no hreflang pair for them). `/en/event/b2b-geo-seminar-may-2026/` is no longer listed as its own Swedish version (a v1.4.0 error). 200 pages are paired.

### Data changes
- **Case studies: 31 → 34.**
  - Added `ai-training-daily-ai-habit`, `published-answers-lifted-google-ai-citations-from-16-to-27` and `auag-funds-generative-engine-optimization-case-study`. Each has the challenge, solution, results and FAQ figures from its case page. AuAg Funds is named because the case page names it.
  - `generative-ai-from-hype-to-real-business-value` has a Swedish URL again (`…-2/`) and both languages.
  - Fixed a truncated headline on the 1200% ROMI construction case ("ROM" → "ROMI").
  - `datePublished`/`dateModified` now follow the live pages for every case (20 updated).
- **Team: 34 → 39.** Pratiksha Jondhalekar, Khushi Dadhich, Shikhar Deopa, Sahil Sawant and Rutuja Parge added from the about pages' team grid. 10 job titles updated (see the about pages above). Ville Olsson is now listed in both languages. Jens Gustavsson (Volvo Group) and Anja Simonsson (Munters) appear on the about pages only as client testimonials and are not added. Contact details (emails, phones, LinkedIn) were checked against both contact pages and are unchanged.
- **Insights (174, no change in count).**
  - 102 `dateModified` values, 42 summaries (meta descriptions) and 29 SEO titles follow the live pages. 16 page titles (14 Swedish, 2 English) dropped the "av/by Gabriel Ghavami" byline.
  - New authors on 3 articles: `b2b-sales-as-we-know-it-is-dead` (Gabriel Ghavami), `project-management-challenges-and-solutions` (Henrik Anderberg) and `voice-search-optimization` (Shweta Dabholkar).
  - Reading time: 18 articles that had none now have one, and 6 values changed with the site's own estimate.
- **Services (25) and solutions (6):** no services added or removed, no price changes. `dateModified` updated on 8 services and 3 solutions.
- **Company:** offices, phone numbers and emails unchanged. The founding year stays 2013 (confirmed by GO MO on 2026-11-17); the site's structured data still says 2014.

### Fixes
- `build_dataset.py` no longer lets the agent layer itself (`/agent/`) or media and file URLs into the page index. The `/agent/` page is now linked from the site header ("For AI agents"), so the crawl finds it.
- `build_insights.py` falls back to the visible "READING TIME / LÄSTID" label where the site dropped Yoast's `twitter:data1` tag. The Yoast value is still preferred, and a label of 0 minutes is ignored. When the label is half or less of the previous release's value (new optional second argument: the previous `curated/insights.json`), the previous value is kept. This keeps the Swedish GEO glossary at 25 minutes (its label says 5 for ~8,000 words) and `sv-framtidens-marknadsforing-chatgpt3` at 10.
- `build_dataset.py` rejects a language pair that points at the page itself or at a page in the same language. A pair carried over from v1.4.0 listed `/en/event/b2b-geo-seminar-may-2026/` as its own Swedish version. Where the site outputs no hreflang pair, the hand-curated pairs in the case, service and solution data are used before the previous release's pairs.
- The case studies keep the editorial order from v1.4.0 (flagship cases first). A draft of this release had sorted them by date. The three new cases follow the other recent full cases.
- The Volvo "36% non-branded organic traffic" stat now cites the home page, where the figure appears (in the case teaser), instead of the Volvo case page, which does not state it.
- New output tests: no page is its own or a same-language alternate, and the curated `url_sv` matches the page index pair. Both failed on the previous build.
- `openapi.json` now marks `CaseStudy.quote.author` and `quote.role`, `TeamMember.bio` and `TeamMember.languages` as nullable. The data has always used null there (unnamed quotes, people without a published bio), so strict clients rejected `case-studies.json` and `team.json` in v1.4.0 too. A new test suite (`tests/openapi_data.test.mjs`, run by `run-tests.sh`) validates every data file and its MCP copy against `openapi.json`.
- The AuAg Funds case has no segment. A draft of this release labelled it SME, which the site does not say.
- `build_dataset.py` takes a page's date from the live sitemap's `<lastmod>` (an optional `sitemap-lastmod.json` in the crawl folder) when the page has no modified-date tag of its own. This fills the one gap carried over from v1.4.0: `/en/services/chatgpt-ads/` now has `dateModified` 2026-10-27.
- The crawler's meta-tag parser handled apostrophes badly and cut some descriptions short; the description fields were re-derived from the raw HTML.

### Package changes
- **Includes the v1.4.1 plugin fix** from `main` (entry below): `gomo-api/includes/class-sync.php` and its test `tests/php/sync_pages_test.php` (16 checks), which `run-tests.sh` now runs. The v1.4.0 folder this release started from did not have it.
- Version **1.5.0** everywhere: `ard.json` (both entries), `agent-index.json`, `ai.txt`, `api-catalog.json`, `llms.txt`, the agent page, `openapi.json`, the WordPress plugin (`GOMO_API_VERSION`) and the MCP server (`package.json`, `VERSION`, `/health`). `SITE_CRAWLED` is 2026-12-14.
- `ard.json` and every link to it (`robots-addition.txt` `Agentmap:`, `<link rel="ard">` on the agent page, `ai.txt`, `llms.txt`, `api-catalog.json`, `agent-index.json`) regenerated; the plugin's `/.well-known/ard.json` route, `<link rel="ard">` on every WordPress page and HTTP `Link` header checked. All use `https://www.gomogroup.com/.well-known/ard.json`.
- `_source/curate_v1_5.py` records this release's curation of the curated JSON, so it can be re-run and reviewed.
- `_source/live-v1.4-snapshot/` replaces `live-v1.3-snapshot/`: the discovery files that were live on 2026-12-14.
- `DEPLOYMENT.md` and `SITE-FINDINGS.md` updated for this crawl. New findings: the live `robots.txt` has `Agentmap:` commented out, and pages are served without the ARD `Link` header.
- **WebMCP support** (new `gomo-api/includes/class-webmcp.php`) for the three WebMCP audits in PageSpeed's Agentic Browsing category, which show "Not applicable" today because the site doesn't enable WebMCP:
  - Prints Chrome's WebMCP origin-trial token as `<meta http-equiv="origin-trial">` on every page. The token is set under **Tools → GO MO Agent API** or as `GOMO_WEBMCP_ORIGIN_TRIAL` in `wp-config.php`. With no token set, nothing is printed.
  - Makes every Contact Form 7 form a declarative WebMCP tool, in English or Swedish to match the page. Each form gets `toolname` and `tooldescription`: `contact_gomo_group`, `request_quote`, `request_download` or `apply_for_job`, with the page title as context on service, download and job pages. Every field gets `toolparamdescription`, because the site's fields have only placeholders and no label text. Contact Form 7 marks required fields only with `aria-required`, which Chrome doesn't put in the tool schema, so the plugin also adds the HTML `required` attribute (the forms have `novalidate`, so submission and Contact Form 7's validation are unchanged) and ends those fields' descriptions in "(required)" / "(obligatoriskt)". The spam-trap field `wpcf7_hp_field` is described as "always leave this empty". The careers form's consent checkbox quotes its text, and a small script (excluded from WP Rocket's JavaScript delay and Cookiebot's auto-blocking) clears an agent's tick right after the agent fills the form, so only the visitor can tick it. A tick the visitor made themselves is kept. Two forms of the same kind on one page get unique names (`_2`).
  - Never adds `toolautosubmit`: an agent fills the form in and the visitor still clicks Send, the same consent rule as `/agent/v1/contact.json`. The form labels can be switched off in the same settings screen. `DEPLOYMENT.md` step 1b has the forms checked in Chrome before any token is added.
  - New test `tests/php/webmcp_test.php` (74 checks, including the consent script run in Node), run on six real forms from the crawl (`tests/php/fixtures/cf7-forms.json`).
- No route, endpoint or MCP tool changed. `openapi.json` only marks four existing fields as nullable (see Fixes). All tests pass (`./run-tests.sh`).

## v1.4.1 (plugin patch, 2026-11-17)

The first live "Sync now" on 2026-11-17 rebuilt the page index from raw WordPress permalinks. It added 7 URLs that redirect elsewhere, both `page-404` pages and `/en/home/`, and it dropped `/en/` and the three English event pages (333 URLs instead of 327). It also added 3 redirecting posts to `insights.json`. Only the WordPress plugin changes; the package data, discovery files and MCP server are unchanged.

**Fixes in `gomo-api/includes/class-sync.php`**
- **Real public URLs.** Posts use WPML's language-correct permalink (English events become `/en/event/…`, not `/event/…`), and a front page maps to its language root (`/`, `/en/`).
- **Non-public posts are left out:** enabled Redirection-plugin sources (exact and regex rules), Yoast Premium redirects, Yoast canonicals that point elsewhere, and 404 template pages. This applies to the page index and to insights, events and careers.
- **New URLs are checked live.** A URL that isn't already in the published index is only added if it answers 200 itself, which catches server-level redirects that WordPress can't see. If the check can't run (loopback blocked, bot protection), the URL is added and listed under NEEDS REVIEW.
- **The published index is never dropped wholesale.** Rows WordPress doesn't produce this time (language roots, curated noindex profiles, pages whose permalink differs from the live URL) are kept while they still resolve to a published post. Deleted pages and rows that became redirects are removed and named in the report.
- **One row per URL.** When two posts claim the same URL, the one whose language matches the path wins.
- **The sync report lists every URL left out, with the reason,** plus rows kept, removed and needing review.

**Tests:** new `tests/php/sync_pages_test.php` (16 checks) reproduces every failure above, including bad rows left behind by the faulty sync. 14 of its checks fail on the v1.4.0 sync code and all 16 pass on the fix. It's added to `run-tests.sh`.

**Docs:** `DEPLOYMENT.md` now says to upload `ard.json` by hand to `public_html/.well-known/` on SiteGround, which serves that folder without WordPress, and to re-upload it with every release.

## v1.4.0 (agentic-web-2026-11)

Built from a Firecrawl crawl of www.gomogroup.com on **2026-11-17**.

**Coverage.** The crawl covered every URL in the live sitemaps, the Firecrawl site map and the v1.3.0 page index: 345 URLs in total. It was then cross-checked against:
- every link in the raw HTML of every crawled page (menus and footers included), giving 444 unique internal URLs; the 106 not in the first crawl were all scraped;
- every published page in the WordPress REST API (51 pages in both languages).

Each URL is either in the index, redirects to a URL in the index, returns 404, or is marked `noindex`.

**Change detection.** Every page was compared with v1.3.0 on modification date, title, meta description and page-specific text, after removing site-wide widgets.

Compared with v1.3.0 (crawled 2026-10-19), the page index grows **from 314 to 327 URLs (133 English, 194 Swedish)**. That is 14 pages added and 1 removed. All other canonical URLs are unchanged, so existing integrations keep working.

### Pages added (14)

| URL | Language | Type | Published |
|---|---|---|---|
| https://www.gomogroup.com/en/services/chatgpt-ads/ | en | service | 2026-10-27 |
| https://www.gomogroup.com/vara-tjanster/chatgpt-ads/ | sv | service | 2026-10-27 |
| https://www.gomogroup.com/en/case/translation-agency-agentic-web-layer/ | en | case | 2026-11-03 |
| https://www.gomogroup.com/case/forsta-svenska-b2b-webbplatsen-med-agentiskt-lager/ | sv | case (translation of `first-swedish-b2b-website-full-agentic-layer`) | 2026-11-05 |
| https://www.gomogroup.com/case/medtech-webbinarium-b2b-eventmarknadsforing/ | sv | case (translation of `medtech-webinar-b2b-event-marketing`) | 2026-10-23 |
| https://www.gomogroup.com/en/insight/how-to-win-organically-on-linkedin/ | en | insight | 2026-10-20 |
| https://www.gomogroup.com/insikter/linkedin-algoritmen-2026-sa-nar-ni-ut-organiskt-enligt-linkedin-sjalva/ | sv | insight | 2026-10-21 |
| https://www.gomogroup.com/insikter/ai-first-marknadsforing-de-nya-reglerna-for-beslutsfattande-inom-b2b-2026/ | sv | insight (translation) | 2026-05-07 |
| https://www.gomogroup.com/insikter/chatgpt-ads-vs-google-ads-tidiga-b2b-resultat-go-mo-group/ | sv | insight (translation) | 2026-10-19 |
| https://www.gomogroup.com/insikter/er-webbplats-far-ai-trafik-ni-kan-bara-inte-se-den-an/ | sv | insight (translation) | 2026-06-16 |
| https://www.gomogroup.com/insikter/era-kopare-fragar-ai-finns-ert-varumarke-med-i-svaret/ | sv | insight (translation) | 2026-11-05 |
| https://www.gomogroup.com/insikter/google-guide-ai-sokoptimering/ | sv | insight (translation) | 2026-10-14 |
| https://www.gomogroup.com/insikter/konverterar-besokare-fran-chatgpt-och-andra-ai-assistenter-battre/ | sv | insight (translation) | 2026-10-15 |
| https://www.gomogroup.com/insikter/vi-testade-llms-txt-har-ar-vad-datan-visar/ | sv | insight (translation) | 2026-05-06 |

Seven new URLs were found and left out because the site marks them `noindex`:
- `/en/category/uncategorized/` and `/vara-tjanster/google-ads-stockholm/`.
- The new team profiles `/en/team/oliver-wilkenson/`, `/medarbetare/oliver-wilkenson/` and `/medarbetare/ville-olsson/`. Both people are still listed in the team data.
- `/boka-analys/`, a booking page published on 2026-11-16 with a Google Calendar canonical. It was found through the WordPress REST API and is not in the sitemap.
- `/category/pressmeddelande/`.

`/en/about-us-new/` (a noindex draft) was edited on 2026-11-12 and is still excluded.

### Pages removed (1)

| URL | Status | Note |
|---|---|---|
| https://www.gomogroup.com/case/generativ-ai-fran-hype-till-faktisk-affarsnytta/ | 404 | The English case `/en/case/generative-ai-from-hype-to-real-business-value/` is still live. It is kept, now without a Swedish alternate. |

None of the v1.3.0 URLs now redirect. Known redirecting URLs stay out of the index.

### Pages updated

**Body content rewritten or substantially changed (13)**

| URL | What changed |
|---|---|
| https://www.gomogroup.com/en/services/generative-engine-optimization-geo/ | Full rewrite. New free Mini GEO Audit (Executive AI Score, platform coverage, GEO and agent readiness). Four fixed-price tiers. New title and description. |
| https://www.gomogroup.com/vara-tjanster/generative-engine-optimization-geo/ | Full rewrite. The Swedish price now matches English: 23 500 kr and 44 000 kr (was 27 500 kr). New title and description. |
| https://www.gomogroup.com/en/services/agentic-web/ | Rewritten around three-way measurement (Agentic Browsing, five AI platforms, live MCP action). The MCP server is hosted separately. |
| https://www.gomogroup.com/vara-tjanster/agentic-web/ | Rewritten as above. New title and description. |
| https://www.gomogroup.com/en/case/seo-automation-gen-ai-b2b-ecommerce/ | New results: 32× organic clicks (250 → ~8,100 a month), 43× impressions, average position 15 → 7, ~12,000 pages. Replaces the "+195% / 5,000+ product pages" figures. New title and description. |
| https://www.gomogroup.com/case/seo-automation-gen-ai-b2b-e-handel/ | Swedish version of the above. |
| https://www.gomogroup.com/en/case/how-segmented-b2b-outreach-generated-15-sales-qualified-leads/ | Expanded with reply-rate benchmarks and an FAQ. New title and description. |
| https://www.gomogroup.com/case/sa-gav-en-segmenterad-b2b-kampanj-15-kvalificerade-leads/ | Swedish version of the above. |
| https://www.gomogroup.com/en/insight/the-ethical-frontier-shaping-the-future-with-generative-ai/ | Rewritten as "AI and Ethics: Shaping the Future of Business", updated 2026-11-09, EU AI Act section, Article markup. |
| https://www.gomogroup.com/insikter/the-ethical-frontier-generative-ai/ | Swedish rewrite: "AI och etik: att forma framtidens affärer". |
| https://www.gomogroup.com/case/vastsvenska-handelskammaren-fran-spretig-textproduktion-till-ai-styrd-precision/ | Rewritten. New title "Egen GPT hos Västsvenska Handelskammaren" and new description. |
| https://www.gomogroup.com/en/insight/chatgpt-ads-vs-google-ads-what-weve-learned-so-far/ | Results table updated (modified 2026-10-21). Now paired with its Swedish translation. |
| https://www.gomogroup.com/en/case/first-swedish-b2b-website-full-agentic-layer/ | Demo updated (modified 2026-10-27). Now paired with its Swedish translation. |

**Team listings changed (4)**

| URL | What changed |
|---|---|
| https://www.gomogroup.com/en/about-us/ | Joshua Amirose, Sanghapriya Waghmare and Aditi Rawal removed. Oliver Wilkenson (Digital Creator) added. Now paired with `/om-oss/` by hreflang. |
| https://www.gomogroup.com/om-oss/ | Sanghapriya Waghmare and Aditi Rawal removed. Oliver Wilkenson and Ville Olsson (Copywriter) added. |
| https://www.gomogroup.com/en/contact-us/ | Joshua Amirose removed. Oliver Wilkenson added. |
| https://www.gomogroup.com/kontakta-oss/ | Oliver Wilkenson and Ville Olsson added. |

**Archive pages listing the new posts and cases (3)**

- https://www.gomogroup.com/case/
- https://www.gomogroup.com/insikter/
- https://www.gomogroup.com/en/insights/

**Content now captured in full (5).** The 2026-10-19 crawl captured only part of these pages. Their edit dates are unchanged.

- https://www.gomogroup.com/insikter/fyra-skal-varfor-ditt-seo-arbete-inte-kan-vanta-langre/
- https://www.gomogroup.com/insikter/satsa-pa-seo-intervju/
- https://www.gomogroup.com/insikter/valkommen-till-den-agentiska-eran-nar-din-nasta-kund-kan-vara-en-ai/
- https://www.gomogroup.com/en/insight/website-security-and-rankings/
- https://www.gomogroup.com/en/insight/b2b-digital-marketing-workshop/

**Title, description or date only (10)**

| URL | What changed |
|---|---|
| https://www.gomogroup.com/en/services/demand-generation/ | Own meta title and description. It previously reused the B2B Lead Generation meta. |
| https://www.gomogroup.com/vara-tjanster/b2b-youtube-marketing/ | New title and description |
| https://www.gomogroup.com/case/digital-marknadsforing-forsakringsbolag/ | New title "Digital tillväxt för försäkringsbranschen" |
| https://www.gomogroup.com/en/insight/from-ai-hype-to-real-implementation-inside-modern-organisations/ | Shorter title. Modified 2026-11-02. |
| https://www.gomogroup.com/en/insight/ai-first-marketing-the-new-rules-of-b2b-decision-making-in-2026/ | Reading time added. Modified 2026-11-08. Now paired with its Swedish translation. |
| https://www.gomogroup.com/en/career/jr-recruitment-specialist/ | Meta description added |
| https://www.gomogroup.com/en/career/sr-paid-marketing-analyst/ | Meta description added |
| https://www.gomogroup.com/medarbetare/lina-nygren/ | "Meet Lina" heading removed |
| https://www.gomogroup.com/en/event/b2b-geo-seminar-june-2026/ | Modified 2026-10-20 |
| https://www.gomogroup.com/event/b2b-geo-seminar-june-2026/ | Modified 2026-10-20 |

**Language pairs changed in the page index.** The site now outputs WPML hreflang tags on 324 pages, and the index follows them.

- Now paired with a Swedish translation:
  - `/en/insight/do-visitors-from-chatgpt-and-other-ai-assistants-convert-better/`
  - `/en/insight/google-ai-search-optimisation-guide/`
  - `/en/insight/we-tested-llms-txt-so-you-dont-have-to-heres-what-the-data-actually-says/`
  - `/en/insight/your-buyers-are-asking-ai-is-your-brand-in-the-answer/`
  - `/en/insight/your-website-is-getting-ai-traffic-you-just-cant-see-it-yet/`
  - `/en/case/medtech-webinar-b2b-event-marketing/`
  - Plus the pages listed in the tables above.
- No longer paired: `/en/case/generative-ai-from-hype-to-real-business-value/`, because its Swedish page was removed.

**Author boxes added to 118 insights.** The site now shows an "About the author" box on 118 of 174 insights; the 2026-10-19 crawl found none. The package records each author and title:

| Author | Title shown | Articles |
|---|---|---|
| Gabriel Ghavami | CEO / Founder & CEO | 70 |
| Henrik Anderberg | Executive Vice President & Vice vd | 18 |
| Krish Mayani Dadlani | Digital Marketing Specialist & GEO Product Lead | 4 |
| Shweta Dabholkar | Sr. Content Writer | 4 |
| Ida E. Ghavami | Sr. Project Manager | 4 |
| Reza Ghazizadeh | Client Success Manager | 4 |
| Maurvi Narvekar | Content Writer | 4 |
| Avichal Singh | HR Manager | 3 |
| Sam Toosi | Client Success Manager | 2 |
| Ellen Håkman | Client Success Manager Trainee | 2 |
| Lina Nygren | VP of SME Strategy & Success | 2 |
| Aditi Rawal | Sr. Analyst | 1 |

**Every other indexed page (≈270)** changed only in site-wide elements: the rotating related-posts widget, and a "Read more about ChatGPT Ads" link on service pages. Their crawl text in `_source/` is refreshed. Their package entries are unchanged apart from refreshed dates. Site-suffix cleanup ("| GO MO Group") was applied to page-index titles.

### Data changes

- **Services: 25 (was 24).**
  - New `chatgpt-ads` service with published pilot pricing: SEK 50,000 media + SEK 20,000 setup and management = SEK 70,000 for 30 days.
  - `geo` has new pricing tiers and facts. The 27,500 SEK Swedish discrepancy is removed.
  - `agentic-web` facts are refreshed and it is linked to its two agentic cases.
- **Case studies: 31 (was 30).**
  - New `translation-agency-agentic-web-layer`.
  - `seo-automation-gen-ai-b2b-ecommerce` has new results.
  - Swedish URLs added for `first-swedish-b2b-website-full-agentic-layer` and `medtech-webinar-b2b-event-marketing`.
  - Swedish URL removed from `generative-ai-from-hype-to-real-business-value`.
- **Insights: 174 (57 en, 117 sv; was 165).** New `author` and `authorRole` fields on 118 articles, taken from the visible author box (or the Person markup where there is no box). Shown on the agent page and documented in the OpenAPI `Insight` schema.
- **Team: 34 (was 35).** Joshua Amirose, Sanghapriya Waghmare and Aditi Rawal removed. Oliver Wilkenson and Ville Olsson added.
- **FAQ:** the Mini GEO Audit answer is updated, and four ChatGPT Ads FAQs are added.
- Contact details, offices, careers (3 roles) and events (3, all past) are unchanged.
- **Company stats:** the "195% more organic clicks in 90 days … 400+ hours saved" stat is replaced with the SEO automation case's current figure (32× organic clicks, 250 → ~8,100 a month).
- **Solutions:** the SaaS/Tech solution now names the Digiexam interviewee correctly as Niklas Borgström, not Niklas Vernersson.

### Fixes from the build review
- **Free tiers were shown as "custom".** A tier priced at 0 (the free Mini GEO Audit and a free channel audit) was treated as "no price". It showed as "custom" in `agent-index.json` and was left out of `llms.txt` and the JSON-LD offers. October had the same bug. Free tiers now render as "free", with `price: 0` in JSON-LD.
- **Fixed prices were shown as "from".** The GEO and ChatGPT Ads pages state fixed prices, but every tier rendered as "from 23,500 SEK" and similar. Services now carry `pricing.price_type: "fixed"`, which prints exact prices and uses `Offer.price` instead of `minPrice`. The OpenAPI `Pricing` schema documents `price_type` and `vat`.
- **The crawl date followed the build date.** `ai.txt` ("Site crawled") and the `llms.txt` verification line used the build date, so a later rebuild without a new crawl would have misstated the crawl date. Both now use `SITE_CRAWLED`.
- Regression checks for all three fixes are added to `tests/test_outputs.py`.

### Fixes from the independent code review
- **MCP readiness could fail permanently (high).** Collections were refreshed only when a tool asked for them. Once bundled events/careers data passed its 48-hour limit, `/ready` returned 503, and a readiness probe that withholds traffic meant no tool call ever triggered recovery. The server now refreshes all collections at startup and in the background (healthy every 5 minutes, failed every minute), and a failing `/ready` also triggers a throttled refresh. New tests: an expired cold start becomes ready with no tool calls, and a failing upstream stays throttled and never reports ready.
- **"Sync now" could publish the WordPress uploader as the article author (medium).** Sync no longer reads `post_author`. It keeps exactly the byline, author title and reading time already published, including an intentionally absent byline, and new articles get no author until curated. New tests cover a preserved byline, an absent byline and a new article.
- **"Sync now" dropped author titles from the agent page (medium).** The PHP renderer now outputs `authorRole` ("Author title"), with a post-sync assertion.
- **MCP rate limiting behind Render's proxy.** The server trusted only loopback proxies, so on Render every client shared one rate-limit bucket and WordPress saw the proxy's IP. A new `TRUST_PROXY` setting (set `1` on Render) fixes this, and `true` is refused because it lets clients forge addresses. Smoke tests confirm separate buckets per client.
- **ARD validation now runs the official schema.** `tests/ard_schema.test.mjs` validates both copies of `ard.json` against the vendored ARD v0.91 entry schema with Ajv, plus the Lighthouse best-practice checks. Ajv is now an explicit dev dependency of `gomo-mcp`.
- Founding year confirmed by GO MO as 2013 (2026-11-17) and recorded in the company data's `founded_note`.
- `DEPLOYMENT.md` adds pre-deploy steps (founding year, now confirmed; run the suite) and host checks: snapshot publication, duplicate-suppressed contact test, upstream (not challenge) data in `/health`, and per-client rate-limit buckets.

### Package changes

- **New `ard.json`:** an Agentic Resource Discovery v0.91 manifest served at `/.well-known/ard.json`.
  - It has two entries: the MCP server (inline server card, 12 tools) and the REST API (OpenAPI).
  - Each entry has domain-anchored `urn:air:gomogroup.com:…` identifiers and 4–5 representative queries.
  - It validates against the official ARD entry schema with no conformance warnings.
- **The plugin serves and advertises `ard.json`:**
  - A rewrite rule for `/.well-known/ard.json`.
  - `<link rel="ard">` on every page and an HTTP `Link: <…>; rel="ard"` header.
  - The file is included in snapshot publication and sync.
- `robots-addition.txt` adds the `Agentmap:` directive. `ai.txt`, `llms.txt`, `api-catalog.json`, `agent-index.json` and the agent page metadata list the manifest.
- Version 1.4.0 across the plugin, MCP server, OpenAPI, data files and discovery files. Site crawled 2026-11-17.
- **"Sync now" keeps page-level article fields.** It no longer overwrites the published author, author title and reading time with WordPress `post_author` values; these come from the page template, not the post author.
- `_source/build_dataset.py` now builds `pages.json` from a Firecrawl crawl record file, taking language pairs from hreflang. `_source/build_insights.py` reads the visible author box.
- `_source/live-v1.3-snapshot/` holds the discovery files that were live before this release. It replaces the v1.2 snapshot.
- Tests:
  - New ARD checks in `tests/test_outputs.py`.
  - `ard` added to the plugin static-route tests.
  - `ard.json` added to snapshot publication tests.
- `PRODUCTION-REVIEW.md` from v1.3.0 is not carried over. Its code findings were resolved in v1.3.0, and the open items are folded into `DEPLOYMENT.md` and `SITE-FINDINGS.md`.

## v1.3.0 (Oct 2026)

Crawled 2026-10-19: 314 URLs. Swedish coverage, insights/events/careers/pages endpoints, rewritten sync, snapshot publication and the dedicated MCP host. See the `Oct 2026/` package.
