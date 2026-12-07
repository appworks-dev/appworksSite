# Technical Recommendations — app-works.app

**Date:** 2026-08-11 · Research-only audit (nothing changed). Consolidates a full technical/SEO
review plus deep dives into conversion infrastructure and Search Console data.
Repo state audited: `main` @ `717376b`, verified in sync with production on both LB backends.

---

## Status: recently resolved (verified live, no action needed)

- **mPanel API key exposure — FIXED.** Zero occurrences of the key on any live page; all
  client JS routes through the server-side proxy (`api/articles.php`), which is well built
  (token outside web root, param clamping, 60s cache, stale-fallback, 405 on non-GET).
- **WEB2/WEB4 desync — NOT PRESENT.** Byte-identical bodies verified on both backends behind
  the Hetzner LB, proxy + CMS token working on both.
- **Article JSON-LD escaping — FIXED** by commit `717376b` (`json_encode` instead of
  `addslashes`). Verified live on three quote-containing articles (archive, AI-newsroom,
  Cedevita): all now emit valid `Article` schema.

---

## P0 — Errors to fix

### 1. Security headers missing site-wide + wildcard CORS (High)
No HSTS, CSP, X-Frame-Options, Referrer-Policy, or X-Content-Type-Options on any page
(only the proxy sets nosniff). Apache additionally sends
`Access-Control-Allow-Origin: *` and `Access-Control-Allow-Headers: *` on **every**
response, including HTML — set in the server config (not in the repo `.htaccess`).
Wildcard CORS on a site with a contact form and an unauthenticated CMS proxy invites
cross-origin scraping/abuse of `/api/articles.php`.

**Action:** in the Apache vhost (WEB2 **and** WEB4 — both backends): add HSTS
(safe, site is already all-HTTPS with 301s), `X-Content-Type-Options: nosniff`,
`Referrer-Policy: strict-origin-when-cross-origin`, `X-Frame-Options: SAMEORIGIN`
(or CSP `frame-ancestors`); remove the CORS wildcard or scope it to `/api/` only.

### 2. Contact form: silent failure path + wrong error key (High — conversion-critical)
- `contact.html:511` — the Subject input has **no `required` attribute**, but the Tarkin
  backend (`tarkin/app.py:1380`) rejects empty subject with HTTP 400. Users who skip the
  optional-looking field fail.
- `js/contact.js:25` reads `data.message`, but the backend returns `{"success": false,
  "error": ...}` — so **every** failure (validation, rate-limit 429) shows the generic
  "Something went wrong" with no reason.

**Action:** add `required` to the subject input (or drop the server-side requirement), and
read `data.error || data.message` in contact.js. Also add a `gtag('event', ...)` on
successful submit — form conversions are currently invisible in GA (`G-LNLW0CSSLT`).

### 3. Email deliverability at the conversion point (High — verify, then fix)
DNS verified: `app-works.app` SPF is `v=spf1 ip4:91.98.154.99 -all` with DMARC
`p=reject; adkim=s; aspf=s` (strict). No Mailgun DKIM selector exists on the domain and
Mailgun IPs are not in SPF — so form notifications are sent from a third
Mailgun domain whose authentication/reputation is unverified, and the human **reply**
from info@app-works.app depends entirely on the DKIM/PTR hygiene of the single
self-hosted mailserver (91.98.154.99). A reply landing in spam is a silent lost deal.

**Action:** confirm the sending domain in the Mailgun dashboard and its DKIM alignment;
send one internal test to confirm the Gmail cc arrives; verify DKIM + PTR on
mailserver.mwtatooine.net.

### 4. Sitemap lists noindexed pages (Medium)
`sitemap.php:13-15` includes verbavista.html, fanfuel.html, monitoring.html at priority
0.8–0.9 while all three carry `noindex, follow` (temporary, per their own HTML comments).
Contradictory signal; GSC will flag it. `sitemap.php:22` correctly excludes fronisa —
apply the same exclusion to the other three **until their copy is finished**, then
de-noindex (see the content recommendations: fanfuel is the only page that can capture
the "fan engagement app" query cluster).

### 5. Soft-404 on unknown article slugs (Medium)
`/article/anything-fake` returns HTTP 200 with an "Article Not Found" body (noindex
mitigates indexing, but crawl budget is wasted and GSC reports soft-404s). `article.php`
only sets a status code in the hidden-category branch (410 at line 194).

**Action:** `http_response_code(404)` in the not-found path. While there: line 78 builds
the fallback canonical from the raw `Host` header (injectable) — hardcode
`https://app-works.app` as real articles already do (line 242).

### 6. TLS verification disabled + hardcoded token in legacy fetchers (Medium)
`sitemap.php:36-38`, `article.php:155-158`, `articles.php:951` set
`verify_peer => false, verify_peer_name => false` on server-side CMS calls. The new proxy
uses default verification and works — the flags are stale risk (MITM-injectable article
HTML). The CMS token is also still hardcoded in these three files (and git history)
despite the `cms-token` file the proxy uses.

**Action:** remove the verify flags; read the token from the shared token file in all
three places. Rotate the token once nothing hardcodes it.

### 7. Dead/legacy links (Low, quick)
- `article.php:934` and `404.html:43,62` link `/articles.html` (extra 301 hop) — point at
  `/insights`.
- Three 2023 articles contain dead-format `/oneArticle/…` links **in CMS content** — fix
  in mPanel, not the repo.
- Footer inconsistency: cms/verbavista/monitoring footers label "Consultation" →
  `/contact.html` while home/about/partners point it → `/consultation.html`. Unify once
  consultation.html's fate is decided (content question).

### 8. 404.html is stale and unnavigable on mobile (Low)
It carries the pre-redesign nav (old labels, `hidden lg:flex` desktop-only header — **no
mobile navigation at all**) because it is not in `tools/build-nav.mjs` PAGES
(`build-nav.mjs:82-99`). Add it to the build so it gets the shared nav.

### 9. JSON-LD dates not ISO 8601 (Low)
`article.php:365-366` emits `created_at` raw (`2026-03-25 09:30:05`, verified live).
Schema.org expects `2026-03-25T09:30:05+01:00`. Convert with `date('c', strtotime(...))`.
Also: `og:logo` (~line 290) is not a real OG property; `meta keywords` is obsolete —
both can go in the same pass.

---

## P1 — Performance & SEO infrastructure

### 10. Replace the Tailwind CDN JIT script with a compiled stylesheet
Every one of the 17 pages loads `https://cdn.tailwindcss.com` — a ~110KB render-blocking
**JS** that generates CSS at runtime and is explicitly "not for production" — plus
render-blocking Google Fonts CSS and jsdelivr bootstrap-icons CSS. A build step producing
one purged CSS file removes ~3 blocking third-party requests and the runtime cost.
Biggest single performance lever on the site.

### 11. Image weight and layout stability
- Homepage hero phone PNG from mPanel is **652KB**; content images are `original/…png` —
  request resized/WebP renditions from the CMS (the local `.htaccess` WebP rules never
  apply because images aren't hosted locally).
- **0 of 55 `<img>` tags** across the main pages have `width`/`height` → CLS risk.
- Favicon is a 29KB full-size PNG from mPanel — replace with a proper .ico/.svg set +
  apple-touch sizes.
- Every page shares the same og:image (the logo); give product pages their own share
  cards.

### 12. Cache-Control for local static assets
`/js/nav.js`, `/css/nav.css` serve with etag only, no `Cache-Control` (verified) —
add mod_expires rules for css/js/fonts. Related: WEB2 parses `.html` through PHP while
WEB4 serves it statically — same bytes, but etag/304 revalidation only works on ~half of
requests, and any PHP added to an `.html` file would execute on one backend only (the
documented incident trap). Consider aligning the two vhosts.

### 13. article.php template: related-articles + CTA block
One template change lifts all 63 articles: post-article related-articles module and a
category-aware product CTA (sport → FanFuel, media → mPanel/VerbaVista, pchela → Pchela),
pointing at `/contact.html` — not `/about.html` where current article CTAs go. (Copy
specifics in the content doc; the template work is listed here.)

### 14. Repoint the grants CTA
`projects.html:463` sends "Building a consortium? Send us the call and the deadline" to
`/consultation.html` (generic consultancy pitch, nav-orphaned) instead of
`/contact.html`, which has a dedicated EU-proposals routing card. One-line href fix with
outsized journey impact.

---

## GSC context (April 2026 export, 7-day window — directional)

~85% brand traffic, desktop-dominant. Top CTR failure: AI-newsroom article (1,045
impressions @ pos 5.9, 0.29% CTR — JSON-LD now fixed; title override live). A chunk of
"brand" impressions belong to AppWorks Taiwan (VC accelerator), not this company. The one
real non-brand cluster: "fan engagement app" (~100 impressions/week at pos 10–14) — with
no indexable landing page (see #4). `seo_title`/`seo_description` are empty CMS-wide
(only one article has one, and it's truncated) — populating them is a CMS-side task that
pairs with the CTR work in the content doc.

## Not verified in this audit
Lighthouse/field performance metrics; the live Apache vhost contents (CORS source
inferred from headers); which Mailgun domain sends notifications (boolean checks only);
end-to-end form delivery (no test submission made — read-only audit).
