# GO MO Group: Agentic Web Package v1.5.0

This release refreshes the live v1.4.0 package. It was built from a full Firecrawl crawl on 2026-12-14.

It covers **333 public URLs: 329 indexable pages plus 4 noindex team-profile URLs** (136 English, 197 Swedish), kept on request.

It is a complete, deployable package: every file is here, changed or not. The Agentic Resource Discovery (ARD) manifest at `/.well-known/ard.json` is carried over and updated to v1.5.0. All existing canonical URLs and API routes are unchanged, so existing integrations keep working.

See `CHANGELOG.md` for every page added, updated or removed, and `SITE-FINDINGS.md` for issues on the live website.

## What's in this folder

| File | Deploys to | Notes |
|---|---|---|
| `agent-page.html` | `/agent/` | 491 KB of semantic HTML with JSON-LD. Bilingual: 25 services, 6 solutions, 34 cases, 174 insights (57 EN, 117 SV), 39 people, and a 333-URL page index (noindex URLs are tagged). |
| `agent-index.json` | `/agent/index.json` | Single-file JSON summary. It keeps every v1.2 key, adds the ARD manifest under `machineReadable`, and includes 50 FAQs. |
| `llms.txt` | `/llms.txt` | 358 Markdown links, no bare URLs. Lists every EN and SV insight. |
| `ai.txt` | `/ai.txt` | Permissions, canonical sources (now including `ARD:`), language rules and the consent rule. |
| `api-catalog.json` | `/api-catalog.json` | APIs.json 0.16, including the ARD manifest entry. |
| `ard.json` | `/.well-known/ard.json` | ARD v0.91 manifest with two entries: the MCP server (inline server card, 12 tools) and the REST API (OpenAPI). **On SiteGround, upload it by hand** to `public_html/.well-known/ard.json` (see step 1). |
| `robots-addition.txt` | paste into the live `robots.txt` | AI crawler allowlist, `Sitemap:`, the new `Agentmap:` directive, and `Content-Signal`. |
| `gomo-api/` | `wp-content/plugins/gomo-api/` | WordPress plugin v1.5.0. Serves `/agent/v1/*`, `/openapi.json`, `/.well-known/ard.json` and, optionally, `/agent/`, `/llms.txt`, `/ai.txt` and `/api-catalog.json`. |
| `gomo-mcp/` | Render service at `https://agent-mcp.gomogroup.com/mcp` | MCP server v1.5.0 with 12 tools. Bundled read snapshots keep reads working when the WordPress origin is blocked. |
| `tests/`, `run-tests.sh` | not deployed | Plugin router and contact, sync merge, snapshot publication, WebMCP form labels, generated outputs (including ARD conformance) and MCP protocol. Run `./run-tests.sh` before every deploy. |
| `_source/` | not deployed | Crawl data (`pages.json`, `md/`), curated JSON, `build.py`, `build_dataset.py`, `build_insights.py` and this release's curation pass `curate_v1_5.py`, which regenerate every file above. |

### New in v1.5
- **Includes the v1.4.1 plugin fix** already on `main`: "Sync now" builds the page index from real public URLs and leaves out redirects, 404 pages and non-canonical posts. See the v1.4.1 entry in `CHANGELOG.md`.
- **Content refresh** from the 2026-12-14 crawl:
  - 6 new pages: three new case studies (AI training and daily AI use, EN + SV; published answers lifting Google AI citations from 16% to 27%, EN + SV; AuAg Funds GEO, EN) and the restored Swedish version of the AI workshops case.
  - No pages removed. 183 pages updated, mostly new SEO titles and meta descriptions from the site's 2026-12-10 republish.
  - Team: 5 people added and 10 job titles updated.
- **Generator fixes:** `build_dataset.py` no longer lets the agent layer itself (`/agent/`) or media URLs into the page index; `build_insights.py` falls back to the visible reading-time label where the site dropped the `twitter:data1` tag.
- **WebMCP:** the plugin makes the site's Contact Form 7 forms WebMCP tools and prints Chrome's WebMCP origin-trial token, so the three WebMCP audits in PageSpeed's Agentic Browsing category can apply. It needs a token; see step 1b.
- **Deployment gaps found on the live site** (v1.4.0): the `Agentmap:` line in the live `robots.txt` is commented out, and pages carry no HTTP `Link: …; rel="ard"` header. See step 5 and `SITE-FINDINGS.md`.

### New in v1.4
- **`/.well-known/ard.json`** is an Agentic Resource Discovery manifest that Google Lighthouse checks in its Agentic Browsing audits. The site advertises it in four ways:
  - an `Agentmap:` line in `robots.txt`;
  - a `<link rel="ard">` tag on every page;
  - an HTTP `Link: <https://www.gomogroup.com/.well-known/ard.json>; rel="ard"` header;
  - the well-known path itself.
- **Content refresh:**
  - 14 new pages, including ChatGPT Ads (EN + SV), a new agentic web case and 8 Swedish insights.
  - 1 removed Swedish case.
  - Rewritten GEO, Agentic Web and SEO automation content.
  - Team changes.
- **Language pairs follow the site's hreflang tags.** WPML now outputs them on 324 pages.
- **Insights carry an `author`** where the page marks one up.

## Deployment checklist

### Updating from v1.5.0 to v1.5.1 (plugin patch)
Upload only these two files over the live ones:
- `gomo-api/gomo-api.php`
- `gomo-api/includes/class-webmcp.php`

Don't replace the whole folder, which would drop the `snapshots/` written by Sync.

Then purge the WP Rocket and SiteGround caches. **Tools → GO MO Agent API** should show v1.5.1, and the country dropdown on `/kontakta-oss/` should carry `aria-label="Land där företaget finns"`:

```bash
curl -s https://www.gomogroup.com/kontakta-oss/ | grep -o '<select aria-label="[^"]*"'
```

Re-run PageSpeed on `/kontakta-oss/`: "Accessibility tree is not well-formed" should pass. Nothing else needs doing: no Sync, Permalinks or `ard.json` step. The tag is `december-2026.2`.

### 0. Before you start
- [x] **Founding year confirmed as 2013** (GO MO Group, 2026-11-17). The package publishes 2013. The site's own structured data (still 2014 on 2026-12-14) and one profile (2012) still need correcting in WordPress; see `SITE-FINDINGS.md`.
- [ ] Run `./run-tests.sh` (after `npm ci` in `gomo-mcp/`). Every suite must pass.

### 1. WordPress plugin
- [ ] Back up the entire current `wp-content/plugins/gomo-api/` folder, including `snapshots/`. Then replace it with this `gomo-api/` folder.
- [ ] **Remove the active snapshot pointer `gomo-api/snapshots/current.json`** so the new bundled files become the baseline. Otherwise the snapshot published by the last v1.4.x "Sync now" stays active and agents keep getting November data.
- [ ] Make sure nothing physical sits at the plugin's URLs. Physical files take precedence over rewrite rules. Check for:
  - `/agent/index.json`;
  - root copies of `llms.txt`, `ai.txt`, `api-catalog.json` and `openapi.json`;
  - any physical `/agent/index.html`.

  (`/.well-known/ard.json` is the exception: on SiteGround it must be a physical file, see below.)
- [ ] The plugin serves `/agent/` from `agent-page.html` by default. To keep a WordPress page at `/agent/` instead, untick the setting under **Tools → GO MO Agent API**.
- [ ] **Upload `ard.json` to `public_html/.well-known/ard.json`, replacing the November copy.** SiteGround's nginx serves everything under `/.well-known/` straight from disk, so those requests never reach WordPress and the plugin's own `/.well-known/ard.json` route cannot answer there. Sync never updates this copy, so upload the package's `ard.json` again with every release. Static files on SiteGround get no `Access-Control-Allow-Origin` header; Lighthouse and server-side agents don't need it.
- [ ] **Settings → Permalinks → Save.** Without this, every plugin route returns 404.
- [ ] **Tools → GO MO Agent API → Sync now.** Check the report for "NEEDS CURATION", and confirm it ends with **Published complete snapshot**. Also read the sync page-index sections: "left out" (each excluded URL and why), "removed from the index" and "NEEDS REVIEW" (new URLs it couldn't check live). The page index should stay at about 333 URLs, keep `/en/` and the `/en/event/…` pages, and contain no `/page-404/` or `/en/home/`. A `FAILED` report means the previous publication is still active; fix the reported error before retrying.
- [ ] Exclude the machine-readable routes from host page caching (including `/.well-known/ard.json`), then purge CDN and page caches. The plugin sends `max-age=0, must-revalidate`.
- [ ] Verify:

```bash
curl -s https://www.gomogroup.com/agent/v1/index.json | head -20
```

```bash
curl -s "https://www.gomogroup.com/agent/v1/insights.json?lang=sv&per_page=3"
```

```bash
curl -sI https://www.gomogroup.com/llms.txt | grep -i content-type
```

```bash
curl -s https://www.gomogroup.com/.well-known/ard.json | python3 -m json.tool | head -20
```

```bash
curl -sI https://www.gomogroup.com/en/ | grep -i '^link:'
```

```bash
curl -X POST https://www.gomogroup.com/agent/v1/contact.json -H "Content-Type: application/json" -d '{"agent_context":{"user_authorized_submission":true},"person":{"name":"Test","email":"test@example.com"},"company":{"name":"Test Co"},"inquiry":{"service_interest":"GEO","project_summary":"Deployment test submission"}}'
```

The test lead goes to **ha@gomogroup.com**, with Reply-To set to the submitter. Only send it with the inbox owner's approval, and confirm that it arrives. Then send the identical request again: it must return the same `lead_id` and send no second email. That confirms the database locking and duplicate suppression work on this host.

- [ ] Confirm snapshot publication on this host. After **Sync now**, `gomo-api/snapshots/` must contain a new generation folder and `snapshots/current.json` must name it. If the report says `FAILED`, check that the plugin folder is writable and that all PHP workers share the same filesystem.

- [ ] Run PageSpeed Insights on `https://www.gomogroup.com/en/`. The **Agentic Browsing** category should list the ARD manifest as found and passing.

### 1b. WebMCP (Chrome origin trial)
WebMCP lets an AI agent in Chrome use the site's forms as tools. It is an origin trial: Chrome only turns it on for a site that sends a trial token. Until then, PageSpeed lists the three WebMCP audits (form coverage, tools registered, schemas valid) as "Not applicable".

The plugin adds the WebMCP form labels as soon as it is deployed. Without a token they do nothing in ordinary browsers, so the forms can be checked on the live site first. **Leave the token empty until the Chrome check below passes.**

**A. Check the forms in Chrome (before any token)**
- [ ] Keep **Describe Contact Form 7 forms as WebMCP tools** ticked (it is on by default), then **clear the WP Rocket page cache**. Cached pages don't carry the form labels until they are rebuilt.
- [ ] Check that the footer contact form carries its tool name:

```bash
curl -s https://www.gomogroup.com/en/ | grep -o 'toolname="[^"]*"'
```

Expect `toolname="contact_gomo_group"`.
- [ ] In desktop Chrome, open `chrome://flags/#enable-webmcp-testing`, set it to **Enabled** and relaunch. This turns WebMCP on for every site without a token, in your browser only. Install the **Model Context Tool Inspector** extension.
- [ ] Open `https://www.gomogroup.com/en/` and check in the inspector:
  - `contact_gomo_group` is listed with six parameters, each with a description: five fields plus the spam trap;
  - its schema's `required` list is `your-name`, `your-organization`, `your-subject` and `your-email`;
  - `/kontakta-oss/` and a service page (for example `/en/services/agentic-web/`) list `contact_gomo_group` and `request_quote` the same way.
- [ ] Open the careers form (`/en/career-form/`, reached from a job ad):
  - have the inspector fill `apply_for_job` with `acceptance-689` set to true, **without submitting**;
  - the consent box must end up **unticked** (the page clears it);
  - tick it yourself, then have the inspector fill the form again with `acceptance-689` set to true: your own tick must **stay**;
  - untick it yourself to confirm the visitor can still change it.
- [ ] Don't submit any form from the inspector. Submitting sends a real enquiry or application, and test enquiries need the ha@ inbox owner's agreement.
- [ ] Set the flag back to **Default** when done.

If any check fails, untick **Describe Contact Form 7 forms as WebMCP tools** and report what the inspector showed. Don't add a token.

**B. Turn it on for everyone**
- [ ] **Register for the WebMCP origin trial** at https://developer.chrome.com/origintrials/#/register_trial/4163014905550602241. Use origin `https://www.gomogroup.com` and leave third-party matching off. A GO MO Google account must do this and accept the trial terms.
- [ ] Paste the token under **Tools → GO MO Agent API → Chrome WebMCP origin-trial token**, or put `define('GOMO_WEBMCP_ORIGIN_TRIAL', '…');` in `wp-config.php`. The plugin keeps only base64 characters. Then clear the WP Rocket page cache again.
- [ ] Check that the token tag is on the page:

```bash
curl -s https://www.gomogroup.com/en/ | grep -o '<meta http-equiv="origin-trial"[^>]*>' | cut -c1-80
```

- [ ] Run PageSpeed Insights again on `https://www.gomogroup.com/` and `/en/`. The three WebMCP audits should now apply. Form coverage and schema validity should pass, and "tools registered" should list the page's form tools.

Notes:
- **The token expires.** Renew it in the origin-trials console before the expiry date it shows, and paste the new one. When the trial ends, Chrome ignores the tag. Remove the token then, or replace it when WebMCP ships.
- **PageSpeed may still say "Not applicable"** if its Chrome version isn't in the trial yet. These audits are informative and don't affect any score.
- **Careers forms:** the CV upload field has no `name` attribute (the drag-and-drop upload add-on sets only `data-name`). It isn't a tool parameter, so the two careers-form pages may show a "parameter missing name" warning, but no error. Adding a name could break the upload add-on, so the plugin leaves it alone.
- **Required fields:** Contact Form 7 marks required fields only with `aria-required`. The plugin also adds the HTML `required` attribute, which Chrome uses for the tool schema's `required` list. All Contact Form 7 forms have `novalidate`, so browsers still don't block submission and Contact Form 7's own validation and messages are unchanged. No stylesheet on the site targets `:required` or `:invalid` (checked 2026-12-14).
- **Consent checkbox (careers form):** an agent can set it like any field. The plugin clears it right after an agent fills the form (WebMCP's `toolactivated` event), so it is only ticked if the visitor ticks it. A tick the visitor made themselves, by clicking or with the keyboard, is kept. The script carries `nowprocket` so WP Rocket's delayed JavaScript doesn't hold it back until the first click, and `data-cookieconsent="ignore"` so Cookiebot's auto-blocking doesn't hold it either (it sets no cookies). This covers agents using WebMCP. It can't stop a browser-automation agent that clicks the box like a person.
- **New forms:** a form created later is still labelled, as `submit_form`. To give it a purpose, add its ID to `FORM_PURPOSES` in `includes/class-webmcp.php` or use the `gomo_api_webmcp_form_purpose` filter.

### Contact endpoint safeguards
`agent_context.user_authorized_submission` is a promise made by the calling agent, not an authentication check: anyone can set it. A CAPTCHA or login would block the AI agents this endpoint exists for, so abuse is limited instead:

| Control | Default | Where to change it |
|---|---|---|
| Off switch | On | **Tools → GO MO Agent API → Accept agent contact submissions** |
| Per-client limit | 5 delivery attempts per hour | `define('GOMO_CONTACT_PER_IP_HOUR', 5);` in `wp-config.php` |
| Site-wide limit | 20 delivery attempts per hour | `define('GOMO_CONTACT_GLOBAL_HOUR', 20);` |
| Links allowed in the summary | 3 | `define('GOMO_CONTACT_MAX_LINKS', 3);` |
| Duplicate suppression | Same email, company and service within 24 h returns the original lead ID and sends no second email | — |
| Request body | 32,768 bytes, including requests without Content-Length | PHP and MCP |
| Field limits | Names, email, URLs and text are bounded; summary ≤ 4,000 characters; conversation summary ≤ 2,000 | OpenAPI and MCP schemas |

Quota and duplicate reservations are stored in one non-autoloaded WordPress options row, protected by a MySQL/MariaDB advisory lock.
- The database must support `GET_LOCK` / `RELEASE_LOCK` on the same primary connection as the options reads and writes. Don't route these queries through separate replicas or transaction-pooling connections.
- If locking or persistence fails, the endpoint returns 503 without sending mail.

Quota is reserved **before** mail delivery.
- Known failed deliveries return 502 and can be retried, but they still use up attempt quota.
- An identical inquiry that is already in progress returns 409.
- If the delivery outcome or reservation completion is uncertain, the reservation stays pending for up to 24 hours to avoid sending twice, and the response tells the caller to email instead.

This prevents duplicates; it is not a durable mail queue.

Two settings matter for the per-client limit:
- **Behind a proxy or CDN.** If `REMOTE_ADDR` holds the proxy's address rather than the visitor's, every request shares one bucket. In that case set `define('GOMO_TRUSTED_PROXY_HEADER', 'HTTP_X_FORWARDED_FOR');`, but only if your proxy overwrites that header. On SiteGround, check `REMOTE_ADDR` in a test request first.
- **MCP server.** Without this setting, every MCP submission comes from the MCP host's IP and shares its 5 per hour. Put the same random value in `wp-config.php` (`define('GOMO_MCP_SHARED_SECRET', '…');`) and in the MCP server's `GOMO_MCP_SHARED_SECRET` environment variable. The MCP server then passes on each agent's real IP, signed with the secret.

Watch the ha@ inbox during the first weeks. If spam gets through, lower the limits or switch the endpoint off; the rest of the API is unaffected.

### Snapshot storage and recovery

Sync needs the plugin directory to be writable by the WordPress PHP process. The filesystem must support advisory `flock` and atomic rename within the same directory, and all WordPress workers must share it.

How publication works:
- Sync checks that the required post types exist.
- It prepares every API and discovery file (including `ard.json`) in `gomo-api/snapshots/<generation>/`.
- It then atomically replaces `snapshots/current.json`.
- Each request uses one generation, so it never mixes files from two publications.
- Bundled files stay as the initial baseline and are not overwritten. Earlier generations are kept for rollback and in-flight readers. Remove older, unreferenced generations during scheduled maintenance.

An unexpectedly empty result for a feed that previously had items aborts the entire sync. To remove the last item on purpose (for example, the last open job), temporarily allow only that endpoint:

```php
add_filter('gomo_api_allow_empty_sync', static function ($allow, $endpoint) {
    return $endpoint === 'careers';
}, 10, 2);
```

Remove the filter after that sync. Missing post types and query failures cannot be overridden by this filter.

To roll back:
- Atomically replace `snapshots/current.json` with a pointer to a previous generation that you have checked.
- To return to the bundled baseline, remove the pointer during a maintenance window.
- Purge external caches after either action.

Updating the bundled files alone does not change a snapshot that is already active.

### 2. MCP server: dedicated Render custom domain

The full-build repository holds this package's contents at its root. The MCP repository holds the contents of `gomo-mcp/` at its root. Tag the release `december-2026.1` in both when you push it.

- [ ] Render service source: `Development-gomo/Agentic-MCP-SME-GO-MO-Group`, branch `main`, root directory blank (repository root).
- [ ] Build with `npm ci && npm run build`; start with `npm start`. Render supplies `PORT`.
- [ ] Environment variables:
  - `GOMO_API_BASE=https://www.gomogroup.com/agent/v1` (no trailing slash).
  - **`TRUST_PROXY=1`** (new in v1.4). Render's load balancer is one proxy hop. Without this setting, every client shares one MCP rate-limit bucket, and WordPress receives the proxy's address instead of the agent's. Never set it to `true`; the server refuses to start with that value because it lets clients forge their address.
  - `API_TIMEOUT_MS=10000`.
  - `GOMO_MCP_SHARED_SECRET`, set to the same secret configured in WordPress.
  - Optional cache settings: `MCP_CACHE_REFRESH_MS` (300000), `MCP_CACHE_RETRY_MS` (60000), `MCP_CACHE_MAX_AGE_MS` (604800000) and `MCP_CACHE_VOLATILE_MAX_AGE_MS` (172800000).
- [ ] `agent-mcp.gomogroup.com` stays on its existing CNAME to `gomo-mcp-layer.onrender.com`. Do not modify the separate `mcp.gomogroup.com` service or its DNS records.
- [ ] Verify:

```bash
curl -fsS https://agent-mcp.gomogroup.com/health
```

```bash
curl -fsS https://agent-mcp.gomogroup.com/tools
```

- `/health` should identify `gomo-group`, version `1.5.0`, and report each read collection's cache status.
- `/ready` returns 200 only while every read collection has usable data; use it as the readiness probe. Since v1.4 the server refreshes every collection at startup and keeps them fresh in the background, whether or not tools are being called: healthy collections every 5 minutes, failed ones retried every minute. A failing `/ready` also triggers a (throttled) refresh. An instance that starts with expired bundled data becomes ready by itself once WordPress answers.
- [ ] In `/health`, check that each collection reports `"source": "upstream"` within a few minutes of deploy. If they stay `"bundled"` with an `upstream_error` that mentions HTML or a challenge, SiteGround is blocking Render. Allowlist the `GomoGroup-Agent/1.0` user agent or Render's outbound IPs in SiteGround's bot protection.
- [ ] Check proxy handling. Run this twice from one network and once from another (for example, office and a mobile hotspot):

```bash
curl -s -o /dev/null -D - -X POST https://agent-mcp.gomogroup.com/mcp -H 'Content-Type: application/json' -H 'Accept: application/json, text/event-stream' -d '{"jsonrpc":"2.0","id":1,"method":"tools/list"}' | grep -i ratelimit-remaining
```

  On the first network, `RateLimit-Remaining` should fall from 99 to 98. On the second network it must start again at 99. If it continues from 98, all clients share one bucket: check `TRUST_PROXY`.
- `/tools` should list 12 tools and advertise `https://agent-mcp.gomogroup.com/mcp`.

**Bundled data.** The nine `gomo-mcp/data/*.json` files are public seed snapshots generated from the plugin's bundled data. They let read tools work after a cold start even if SiteGround serves challenge HTML to Render.
- The server refreshes them from the live API in the background (at startup, then every `MCP_CACHE_RETRY_MS` / `MCP_CACHE_REFRESH_MS`). It checks status, content type, size, timeout and completeness before replacing a last-known-good snapshot.
- Tool results include `_meta.freshness`.
- Ordinary collections stop serving after seven days without a successful refresh; events and careers stop after 48 hours.
- Rebuild and deploy whenever WordPress's bundled data changes.

**Contact submissions** are live-only. If the origin returns a challenge or delivery can't be confirmed, the MCP reports that delivery is unconfirmed and does not claim success.

If you host the server yourself instead of on Render, route the entire dedicated hostname to the Node process:

```nginx
location / {
  proxy_pass http://localhost:3000;
  proxy_set_header Host $host;
  proxy_set_header X-Forwarded-For $remote_addr;   # the MCP server rate-limits and forwards per client IP
  proxy_buffering off;
}
```

### 3. robots.txt
- [ ] Replace the AI block in the live `robots.txt` with `robots-addition.txt`. It is unchanged from v1.4 apart from its heading. **The live file still has the `Agentmap:` line commented out (`# Agentmap: …`), so parsers ignore it.** Paste it uncommented, exactly as in `robots-addition.txt`; Lighthouse uses it to find the ARD manifest.
- [ ] The live file already matches `ai.txt` on training (`Content-Signal: ai-train=yes` and `Allow-Training: yes`). Keep the two in agreement if the policy changes.

## Regenerating

```bash
cd _source && python3 build.py
```

Edit `_source/curated/*.json` and run it again. Every output file is regenerated from the same data, so URLs and counts can't drift.

`PAGE_PUBLISHED` (2026-05-26) and `SITE_CRAWLED` (2026-12-14) in `build.py` record provenance. Change `SITE_CRAWLED` only after a new crawl.

After a new crawl, follow these steps:
1. Save the crawl records.
2. Run `python3 build_dataset.py <crawl-dir>`. It rebuilds `pages.json` and `md/` from the crawl.
3. Run `python3 build_insights.py <crawl-dir> <previous-package>/_source/curated/insights.json` (it needs `<crawl-dir>/html/`; the second argument is optional and guards reading times when Yoast's tag is missing). `build_dataset.py` also reads an optional `<crawl-dir>/sitemap-lastmod.json` ({url: lastmod}) for pages without a modified-date tag.
4. Update the curated files and run `build.py`. `curate_v1_5.py` records this release's curation and is safe to re-run; write a new one for the next release rather than editing it.
5. Run `./run-tests.sh`.

`_source/live-v1.4-snapshot/` holds the discovery files that were live before this release (fetched 2026-12-14; they are the v1.4.0 files as regenerated by the plugin's last "Sync now"). It is reference only and is not deployed.
