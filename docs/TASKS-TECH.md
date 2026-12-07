# Tech Task List — app-works.app (for the implementing agent)

**Source:** [RECOMMENDATIONS-TECH.md](RECOMMENDATIONS-TECH.md) (audit of 2026-08-11).
**Scope note:** Recommendation **#2 (contact form subject/error-key bugs + gtag event) is
deliberately EXCLUDED for now** — do not touch `contact.html`, `js/contact.js`, or the
Tarkin `/contact` endpoint under this task list.

## Ground rules (read before starting)

- **Repo:** `/home/ops/projects/appworks-website` (DEV). Git-based deploy to WEB2:
  `ssh web2 "cd /var/www/public/appworksapp/public_html && GIT_SSH_COMMAND='ssh -i /var/www/public/appworksapp/.ssh/id_rsa -o StrictHostKeyChecking=no' git pull origin main"`.
  After PHP changes, opcache may need `ssh web2 "systemctl restart php8.2-fpm"`.
- **The domain is fronted by a Hetzner LB round-robining WEB2 + WEB4.** Repo files sync
  via git on WEB2 only? — verify: after deploying, curl the changed URL repeatedly (or
  `--resolve` against 142.132.147.177 and 142.132.147.186) and confirm **both** backends
  serve the new bytes. WEB4 is reachable only via WEB2 jump:
  `ssh web2 "ssh root@142.132.147.186 '<cmd>'"`.
- **Apache config changes (T1, T9) touch production server config → ASK THE USER FIRST**
  (standing policy: confirm before modifying Apache configs on any server). Prepare the
  config, show it, get approval, then apply to BOTH WEB2 and WEB4.
- Apache conf pattern on WEB2/WEB4: the global `security.conf` serves ~100 client sites —
  never edit it for this site. Use a site-scoped `<DirectoryMatch>` snippet in
  `conf-available/` (see memory note: `Header always unset` cannot cancel a `Header set`
  from another context; set/override at the right scope instead).
- File ownership on WEB2 is `appworksapp:appworksapp` — never build or write as root in
  the site directory.
- The CMS token is read from a file **outside the web root but inside open_basedir**
  (must sit under `/var/www/public/appworksapp`) — see `api/articles.php:38` for the
  working pattern before touching token handling (T5).
- Verify each task with the listed check before marking it done. Commit per task
  (imperative subject, ≤72 chars), don't combine unrelated tasks in one commit.

---

## Phase A — small code fixes (no server config, deploy freely)

### T1. Return real 404s on unknown article slugs + harden the fallback canonical
- `article.php`: in the article-not-found path, call `http_response_code(404)` (the
  hidden-category branch already returns 410 at line ~194 — leave it).
- `article.php:78`: the fallback canonical/og:url is built from `$_SERVER['HTTP_HOST']`
  — replace with hardcoded `https://app-works.app` (matching what real articles do at
  line ~242).
- **Verify:** `curl -s -o /dev/null -w "%{http_code}" https://app-works.app/article/this-slug-does-not-exist-xyz`
  → `404`; a real article URL still → `200`; a hidden litteraworks article still → `410`.

### T2. Exclude noindexed pages from the sitemap
- `sitemap.php:13-15`: verbavista.html, fanfuel.html, monitoring.html are listed while
  the live pages carry `noindex`. Exclude them the same way fronisa is excluded
  (`sitemap.php:22`). Leave a comment: re-add each page when its noindex is lifted.
- **Verify:** `curl -s https://app-works.app/sitemap.xml | grep -c 'verbavista\|fanfuel\|monitoring'` → `0`;
  sitemap still valid XML; page count drops by exactly 3.

### T3. ISO 8601 dates in Article JSON-LD + meta cleanup
- `article.php:365-366`: wrap in `date('c', strtotime(...))` so `datePublished`/
  `dateModified` emit `2026-03-25T09:30:05+01:00` form (server TZ is CET — confirm
  `date.timezone`; if unset, set it explicitly in the code, not php.ini).
- Same file: remove `og:logo` (~line 290, not a real OG property) and the obsolete
  `meta keywords` (~line 278).
- **Verify:** fetch `/article/ai-in-the-newsroom-2026-whats-actually-changed`, parse the
  ld+json with `json.loads`, assert dates match `^\d{4}-\d{2}-\d{2}T` and the block
  still validates.

### T4. Kill legacy `/articles.html` links + regenerate 404.html
- `article.php:934` ("Back to Articles") and `404.html:43,62` → point at `/insights`.
- Add `404.html` to `tools/build-nav.mjs` PAGES (`build-nav.mjs:82-99`) and regenerate so
  it gets the shared responsive nav (it currently has the pre-redesign desktop-only nav —
  no mobile navigation at all). Check how ErrorDocument serves it (absolute asset paths
  needed since 404 can fire at any depth).
- **Verify:** grep repo for `articles.html` hrefs → only the .htaccess redirect remains;
  curl a nonexistent URL, confirm 404 body contains the new nav markup and correct
  asset paths.

### T5. Legacy CMS fetchers: enable TLS verification, stop hardcoding the token
- `sitemap.php:36-38`, `article.php:155-158`, `articles.php:951`: remove
  `verify_peer => false` / `verify_peer_name => false` (the proxy `api/articles.php`
  uses default verification against the same host and works — mirror it).
- Replace the hardcoded `kmNTuI8dRmRX` token in those three files with a read of the
  same token file `api/articles.php:38` uses (respect the open_basedir constraint noted
  above). Do NOT rotate the token in this task — flag rotation as a follow-up for the
  user once nothing hardcodes it.
- **Verify:** live `/sitemap.xml`, `/insights` noscript section, and an `/article/{slug}`
  page all still render articles after deploy (these three are the only consumers).
  Test on BOTH backends.

### T6. Repoint the grants CTA
- `projects.html:463`: change `href="/consultation.html"` → `/contact.html` (the EU
  routing card page). One line.
- **Verify:** grep + live click-path check.

## Phase B — article template (coordinate with content doc)

### T7. article.php: related-articles module + category-aware CTA block
- After the article body / share buttons (`article.php:1024-1052`), add:
  1. A related-articles module (3 articles, same primary category, via the existing
     `api/articles.php` proxy server-side — do not add a new client-side CMS call).
  2. A category-aware product CTA: sport → fanfuel.html, media → cms.html/verbavista,
     pchela → Pchela, grant-projects → projects.html; default → /contact.html. CTA copy
     is specified in [RECOMMENDATIONS-CONTENT.md](RECOMMENDATIONS-CONTENT.md) §6 Tier 1
     — keep it short; link target is the point. All CTAs land on `/contact.html` or the
     product page, never `/about.html`.
- Match the existing Tailwind styling of article.php; keep the noscript/SEO behavior
  intact.
- **Verify:** one article per category rendered live shows the right CTA target; page
  still emits valid JSON-LD; no extra client-side API calls in devtools-visible JS.

## Phase C — performance build (bigger, self-contained)

### T8. Compiled Tailwind instead of the CDN JIT script
- All 17 pages load `https://cdn.tailwindcss.com` (a render-blocking JS explicitly not
  for production) with inline `tailwind.config` blocks defining `royal-purple`,
  `vibrant-orange`, `accent-purple`, etc.
- Add a build step (standalone Tailwind CLI is fine — no Node app needed): one shared
  config consolidating the inline configs, content globs over `*.html`/`*.php`/`js/`,
  output a single purged `css/tailwind.min.css`, committed to the repo (no build on the
  server). Replace the CDN script + inline config on every page. Watch for dynamically
  composed class names in JS (articles.php rendering, nav.js) — safelist them.
- While in there: self-host or `preload` the Google Fonts + bootstrap-icons CSS to cut
  the remaining render-blocking third-party requests.
- **Verify:** visual diff of every page (screenshot pass with the playwright skill,
  headless, before/after per page at mobile + desktop widths); grep confirms zero
  `cdn.tailwindcss.com` references; no console errors.
- This is the riskiest task — do it on a branch, verify screenshots, and get user
  sign-off before merging to main.

### T9. Static asset caching (server config — ASK FIRST, see ground rules)
- Add mod_expires/Cache-Control for local css/js/fonts (currently etag-only on
  `/js/nav.js`, `/css/nav.css`) via the site vhost or a site-scoped conf snippet — on
  BOTH WEB2 and WEB4. Long max-age is safe only if T8's CSS filename is versioned
  (hash or query-string bump) — coordinate.
- **Verify:** `curl -sI` on both backends shows `Cache-Control` on css/js; HTML pages
  remain uncached or short-lived.

## Phase D — server config + external checks (ASK FIRST / report-only)

### T10. Security headers + CORS scoping (Apache, both backends)
- Prepare a site-scoped conf snippet: HSTS (`max-age=31536000` — no preload/
  includeSubDomains initially), `X-Content-Type-Options: nosniff`,
  `Referrer-Policy: strict-origin-when-cross-origin`, `X-Frame-Options: SAMEORIGIN`.
- Find where `Access-Control-Allow-Origin: *` / `Access-Control-Allow-Headers: *` are
  set (not in the repo `.htaccess` — inspect the vhost and conf.d on WEB2). Remove for
  this site or scope to `/api/` only. Beware: if it's in a global conf serving other
  client sites, scope the override to this site only — do not change global behavior.
- **Present the exact config diff to the user for approval before applying.** Apply to
  both backends, `apachectl configtest`, graceful reload, then verify headers on both
  via `--resolve` and confirm no other vhost on the box changed behavior (spot-check one
  other site's headers before/after).

### T11. Email deliverability verification (investigate + report, no fixes yet)
- Confirm in Mailgun which domain sends the contact-form notifications and whether it is
  DKIM-aligned; check DKIM + PTR on mailserver.mwtatooine.net (91.98.154.99) for the
  info@app-works.app reply path (DMARC is `p=reject` with strict alignment — a
  misaligned reply bounces).
- Deliverable: a short findings note appended to this file (or a new
  `docs/EMAIL-DELIVERABILITY.md`) with concrete fixes for the user to approve. One live
  internal test submission is allowed **only with explicit user OK** (form is
  production).

### T12. Image pipeline (scoped-down version)
- Replace the 29KB mPanel PNG favicon with a proper local favicon set (.ico + .svg +
  apple-touch) on all pages.
- Add `width`/`height` (or `aspect-ratio` CSS) to the `<img>` tags on the 5 main pages
  (currently 0 of 55 have them) — read the actual rendered dimensions, don't guess.
- The 652KB hero PNG and per-page og:images depend on mPanel renditions/content work —
  investigate whether the CMS exposes resized/WebP variants (check existing API
  responses for size variants) and report; only swap URLs if variants already exist.
- **Verify:** screenshot pass (no layout shifts/distortion), favicon visible, total
  homepage image bytes reported before/after.

---

## Explicitly out of scope
- Recommendation **#2** (contact form fixes + GA event) — deferred by the user.
- All copy/content changes — tracked in [RECOMMENDATIONS-CONTENT.md](RECOMMENDATIONS-CONTENT.md).
- CMS-side work (mPanel seo_title/seo_description backfill, dead `/oneArticle/` links in
  2023 article bodies) — needs CMS access, coordinate separately.
- De-noindexing fanfuel/verbavista/monitoring — gated on content completion, not tech.

## Suggested order
T1 → T2 → T3 → T4 → T5 → T6 (one deploy batch, quick) → T7 → T10 (needs user approval)
→ T8 (branch + sign-off) → T9 (with T8) → T12 → T11 (report).
