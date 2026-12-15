# Next update backlog

Read this before starting each monthly agentic web update. Move an item to `CHANGELOG.md` when it ships, and add new items here as they come up.

## For the January 2027 update

### Add `llms-full.txt` (requested 2026-12-15)
`llms.txt` is a short index of links. `llms-full.txt` is its companion: the full text of the key pages in one Markdown file, so an LLM can read the whole site in one fetch.
- **Content:** the full Markdown of the key pages. That means company and about, every service, every case study, offices, team, FAQ and recent insights, in English and Swedish. Build it from the same crawl as the rest of the package (`_source/md/`), cleaned of navigation and footer text.
- **Format:** an H1 with the company name, then one H2 section per page, each starting with its source URL. Same rules as `llms.txt`: real Markdown, links as `[text](url)`.
- **Serving:** at `https://www.gomogroup.com/llms-full.txt` as `text/plain; charset=utf-8`, the same way `llms.txt` is served today. Check there is no physical file in the web root that would override it.
- **Discovery:** link to it from `llms.txt` ("Machine-Readable Resources"), `ai.txt`, `api-catalog.json`, `agent-index.json`, `ard.json` and the agent page.
- **Freshness:** the plugin's Sync should rebuild it, so it doesn't go stale between monthly updates.
- **Size:** keep it to a few hundred KB. Leave out long insight archives if it grows past that.
- **Tests:** add a check to `run-tests.sh` that it exists, has an H1, has a source URL in every section, links back from `llms.txt`, and contains no 404 or redirecting URLs.

## Ongoing reminders
- **WebMCP origin-trial token:** check its expiry date on the Chrome origin-trials page each month. Renew it about two weeks before expiry, paste it under Tools → GO MO Agent API, then purge the caches.
- **New Contact Form 7 forms:** a new form is named `submit_form` until its id is added to `FORM_PURPOSES` in `gomo-api/includes/class-webmcp.php`. Check for new forms each month.
