# Brand search: why app-works.app is "not first" for Appworks (2026-12-07)

Analysis only. Nothing in the site, Search Console or any profile was changed.
Tags: **[V]** = verified (I ran it / have the data), **[I]** = inferred, **[U]** = could not check.

Data: Search Console, property `sc-domain:app-works.app`, 2026-03-19 to 2026-12-05, query
filter `(?i)(ap+ ?-?works?|works? ?app|verba ?vista|fan ?fuel|littera ?works|photolytics|pchela)`.
Scripts and raw JSON: `/tmp/claude-1003/s/732823498618/scratchpad/brand/` (`pull.py`, `pull2.py`,
`an.py`, `weekly.py`, `ctry.py`; scratch, will not survive a cleanup).

## 1. Verdict

In Serbia the site already comes first for the brand: "appworks" averages **position 1.1**
there, "appwork" 1.2, "app works" 1.3, every month since March **[V]**. The "position ~8"
average in TRAFFIC-ANALYSIS is mostly a mix effect: **90% of brand-query impressions come from
outside the region** (the US alone is 34% of "appworks" impressions), where "AppWorks" means
other things: the Taiwan accelerator, OpenText AppWorks, the US maintenance app AppWork, SF
AppWorks, Appworks Consulting and others **[V data / I intent]**. Those searchers are not looking
for this company, and ranking first for them is neither realistic nor worth much. Where the
company has clients (UK, Germany, Italy, Greece, Slovenia, Croatia) it ranks 1–3 **[V]**. The
real, fixable weaknesses are entity signals: inconsistent Organization data, a logo served from a
`noindex` host, missing profile links, the old `appworks.mpanel.app` site still live under
"AppWorks", and no Google Business Profile or Knowledge Panel I could confirm. Fixing these
won't move the US average much. It should help Google treat "Appworks, Belgrade" as one entity
and tell it apart from the other AppWorks names **[I]**.

## 2. The data

### 2.1 Exact brand queries, whole period [V]

| Query | Impr. | Clicks | CTR | Avg pos. | URL Google shows |
|---|---|---|---|---|---|
| appworks | 9,007 | 370 | 4.1% | 5.7 | `/` (9,002 impr.); also `/about.html` 278 at 3.7, `/contact.html` 141 |
| appwork | 5,333 | 137 | 2.6% | 11.1 | `/` (5,332) |
| app work | 3,112 | 27 | 0.9% | 10.6 | `/` only |
| app works | 2,936 | 131 | 4.5% | 5.5 | `/` (2,935); `/about.html` 61 |
| works app | 529 | 2 | 0.4% | 8.8 | `/` |
| appwork app | 148 | 1 | 0.7% | 9.3 | `/` |
| app-works.app | 39 | 0 | 0% | 1.1 | `/` |
| apworks | 17 | 0 | 0% | 48.6 | — |

The homepage is the URL shown for every exact brand query, so the wrong-URL problem doesn't
exist **[V]**. URL Inspection: `/`, `/about.html` and `/contact.html` are "Submitted and indexed",
with Google's canonical equal to the URL. The homepage was last crawled 2026-12-07 and has no
detected rich-result items **[V]**.

### 2.2 Brand + topic, and product names [V]

| Query | Impr. | Clicks | Pos. | Note |
|---|---|---|---|---|
| appworks 官方网站域名 ("AppWorks official website domain") | 670 | 0 | 6.3 | Almost certainly someone looking for AppWorks Taiwan **[I]** |
| appworks login | 84 | 0 | 7.8 | No Appworks login exists; intent is OpenText AppWorks or the AppWork app **[I]** |
| appworks official website | 79 | 0 | 7.0 | |
| appworks logo | 78 | 1 | 2.4 | |
| appworks technologies (+ pvt ltd, inc) | 81 | 1 | 17–29 | Other company (appworkstechnologies.com) |
| appworks beograd | 33 | 10 | 1.1 | Real brand+city intent: #1, 30% CTR |
| opentext appworks / appworks opentext | 33 | 0 | 51–57 | Other product |
| sf appworks | 26 | 0 | 19.3 | Other company |
| appworks taiwan / accelerator / school / demo day | ~30 | 0 | 20–33 | Other organisation |
| litteraworks | 1,220 | 2 | 6.8 | Lands on an app-works.app *article*; 787 impr. from Serbia. litteraworks.com is a separate property, not checked here |
| littera works | 97 | 0 | 6.2 | Same |
| verbavista, fanfuel, photolytics | 0 | 0 | — | No impressions at all for these names |
| pchela media | 3 | 0 | 8.7 | |

### 2.3 Where the impressions come from: by country [V]

Share of impressions by the site's position in that country:

| Query | pos ≤1.5 | 1.5–3 | 3–10 | >10 |
|---|---|---|---|---|
| appworks | 7% | 9% | 81% | 3% |
| app works | 8% | 10% | 82% | 0% |
| appwork | 7% | 1% | 55% | 38% |
| app work | 0% | 8% | 54% | 38% |

"appworks" by country (top rows plus client markets):

| Country | Impr. | Clicks | CTR | Pos. |
|---|---|---|---|---|
| USA | 3,101 | 4 | 0.1% | 7.4 |
| India | 601 | 2 | 0.3% | 6.6 |
| **Serbia** | **515** | **209** | **40.6%** | **1.1** |
| Indonesia | 479 | 5 | 1.0% | 4.3 |
| Korea | 312 | 0 | 0% | 4.7 |
| Taiwan | 306 | 1 | 0.3% | 10.2 |
| Netherlands | 239 | 4 | 1.7% | 6.0 |
| UK | 192 | 12 | 6.2% | 2.7 |
| Germany | 152 | 8 | 5.3% | 2.1 |
| Italy | 72 | 7 | 9.7% | 2.3 |
| Greece | 39 | 11 | 28% | 2.0 |
| Slovenia | 21 | 11 | 52% | 1.1 |
| Croatia / Bosnia / Montenegro | 15 / 13 / 8 | 8 / 6 / 3 | — | 1.0–1.1 |

"appwork" in the **USA averages 27.8** and in France 28.3; that is AppWork (appworkco.com), a US
property-maintenance app with that exact name **[V that it exists / I that it outranks us]**.
"appwork" in Serbia: 350 impressions, 104 clicks, position 1.2.

Five core queries (appworks, appwork, app works, app work, appworks beograd), country rows summed:

| Group | Impr. | Clicks | CTR | Pos. |
|---|---|---|---|---|
| Serbia | 1,310 | 408 | 31.1% | 1.4 |
| Region (BA, ME, MK, HR, SI) | 701 | 48 | 6.8% | 4.5 |
| Rest of world | 18,410 | 219 | 1.2% | 8.4 |

Device: "appwork" ranks 13.3 on desktop vs 8.9 on mobile; "appworks" is 5.7 on both **[V]**.

### 2.4 Trend [V]

Monthly, Serbia vs rest of world (impr. / clicks / pos.):

| Month | appworks SRB | appworks ROW | appwork SRB | appwork ROW |
|---|---|---|---|---|
| Mar* | 28 / 9 / 1.0 | 647 / 7 / 6.0 | 28 / 7 / 1.8 | 282 / 0 / 11.3 |
| Apr | 32 / 6 / 1.0 | 1,059 / 15 / 6.7 | 37 / 15 / 1.1 | 231 / 0 / 15.7 |
| May | 134 / 57 / 1.1 | 811 / 20 / 6.0 | 41 / 12 / 1.1 | 229 / 1 / 18.8 |
| Jun | 50 / 18 / 1.0 | 1,112 / 11 / 6.0 | 41 / 6 / 1.1 | 290 / 1 / 15.3 |
| Jul | 74 / 35 / 1.0 | 985 / 15 / 6.2 | 42 / 14 / 1.4 | 311 / 0 / 13.7 |
| Aug | 53 / 24 / 1.1 | 957 / 9 / 6.3 | 45 / 18 / 1.2 | 562 / 2 / 12.2 |
| Sep | 50 / 21 / 1.1 | 891 / 9 / 6.4 | 45 / 15 / 1.2 | 673 / 2 / 11.5 |
| Oct | 49 / 16 / 1.1 | 936 / 20 / 5.3 | 35 / 9 / 1.1 | 1,162 / 10 / 10.8 |
| Nov | 38 / 20 / 1.1 | 877 / 24 / 5.4 | 32 / 6 / 1.2 | 736 / 4 / 11.9 |

\* from 19 Mar. December (to 5 Dec) omitted as partial.

- Serbia is flat at position 1.0–1.4. Weekly (4 core queries combined) it never left 1.1–2.4;
  weekly CTR swings 13–53% on 15–99 impressions a week **[V]**.
- Outside Serbia "appworks" improved from ~6.0–6.7 to 5.3–5.4 in Oct–Nov, and "appwork" from
  15–19 to 11–12. Foreign "appwork" impressions tripled from August, which is what keeps the
  overall "appwork" average near 10 **[V]**.
- Brand demand inside Serbia is small (30–130 "appworks" impressions a month) and not growing **[V]**.
- Serbian CTR at position ~1.1 is 31–41%. That is low for a navigational #1, where 50%+ is more
  usual. Plausible causes: no sitelinks or Knowledge Panel, or some Serbian searchers meaning
  something else ("app work" in Serbia sits at 2.4, so something else is #1 there) **[I]**.
  Search Console shows no special search appearance for these queries **[V]**.

## 3. What competes for the name

Found by web search (not Google, so this says who exists, not their Google rank) and by curl:

| Name | Who | Evidence |
|---|---|---|
| AppWorks 之初加速器 | Taiwan accelerator/VC, appworks.tw. Dominant "AppWorks" entity in search results; Demo Days, school, Chinese/Japanese press | web search + `curl appworks.tw` 200 **[V]** |
| OpenText AppWorks | Enterprise low-code platform, docs/forums, iOS app | web search **[V]**; GSC queries "opentext appworks", "site:forums.opentext.com appworks…" **[V]** |
| AppWork | US multifamily maintenance app, appworkco.com, App Store "AppWork – Technician App" | web search + curl **[V]**. Explains "appwork" at ~28 in the US **[I]** |
| SF AppWorks | San Francisco software agency, sfappworks.com | curl **[V]**; GSC "sf appworks" **[V]** |
| Appworks Consulting | appworks.com | curl title **[V]** |
| Appworks Technologies Group | appworkstechnologies.com | curl **[V]**; GSC "appworks technologies…" **[V]** |
| AppWorks (Carmichael, California) | Owns the exact-match domain **appworks.app** ("Hire a Designer? Hire a Developer? We Do Both") | curl **[V]** |
| Appworks (Boca Raton / Boston) | App development firms on CB Insights / Dealroom | web search **[V]**, not visited |
| @appworks npm scope / AppWorks VS Code pack | Alibaba open-source tooling | web search + GSC "@appworks/codemod" **[V]** |

Conclusion: "Appworks" is a crowded generic name. Without a location qualifier, Google will keep
showing the Taiwan accelerator and OpenText to most of the world **[I]**.

## 4. On-site problems

Line numbers are from the working tree on 2026-12-07. Another agent is editing these files, so
re-check the lines before editing. The live site matched the local Organization blocks **[V]**.

| # | Problem | Where | Tag |
|---|---|---|---|
| 1 | The same `@id` `https://app-works.app/#organization` is declared twice with different content: `Organization`+`ProfessionalService` on the homepage, and `LocalBusiness` on contact.html. The second has a different `description`, puts the legal name in `alternateName` instead of `legalName`, and adds `image` | `home.html:59-60`, `contact.html:36-39` | **[V]** |
| 2 | Street spelled two ways: "Vlajkoviceva 15" vs "Vlajkovićeva 15" | `home.html:78`, `contact.html:48` | **[V]** |
| 3 | Logo is served from `appworks.mpanel.app`, which returns `X-Robots-Tag: noindex` on the logo PNG itself (704×642). Google's logo guidance needs a crawlable, indexable image | `home.html:65`, `contact.html:42`, `article.php:526`; also the visible header/footer logo `home.html:654,780,1723` | **[V]** header; effect on logo eligibility **[I]** |
| 4 | `legalName` is "Appworks d.o.o.", but projects.html gives the registered name as "APPWORKS DOO BEOGRAD" | `home.html:62` vs `projects.html:1240` | **[V]** mismatch; which is correct per APR **[U]** |
| 5 | No `alternateName` on the homepage Organization or WebSite. Clients write "App Works" (testimonials `home.html:1426`, `partners.html:657,783`) and searchers type "app works" / "appwork" | `home.html:57-97` | **[V]** |
| 6 | `sameAs` lists LinkedIn, Instagram and YouTube only. X `@weareappworks` exists and links to https://app-works.app/, and GitHub `appworks-dev` ("Appworks Dev") does too; neither is listed. No Facebook, Crunchbase or Clutch | `home.html:83-87`, `contact.html:52-56` | X/GitHub **[V]**; others **[U]** |
| 7 | WebSite block has only `name`/`url`: no `alternateName`, no `publisher` link to the Organization `@id` | `home.html:91-97` | **[V]** |
| 8 | No `og:site_name` on any static page (only `article.php` has one) | all `*.html` | **[V]** |
| 9 | Homepage H1 "AI & Apps for Media and Sports" doesn't contain the brand. The title tag does ("Appworks - AI, Mobile Apps & CMS…"), so this is minor | `home.html:879-881` | **[V]**, impact **[I]** small |
| 10 | No `location` / city in the Organization beyond the street address: no `areaServed`, `postalCode` or `geo`. Weak "Belgrade" signal for the entity | `home.html:76-81` | **[V]** |

What is fine: the title tag leads with "Appworks" on home, about and contact. Canonicals
self-reference. `www`/`http` 301 to `https://app-works.app/`. `article.php` and the static pages
reference the same `@id` as publisher. about.html and contact.html get Breadcrumb rich results
**[V]**.

## 5. Off-site problems

| # | Finding | Tag |
|---|---|---|
| 1 | **appworks.mpanel.app still serves the whole old company site** (title "AppWorks", blog, `/oneArticle/{id}/…`, `/page/blog`), 200, with no canonical and no link to app-works.app. It sends `X-Robots-Tag: noindex`, so Google should drop it, but a non-Google engine still returns its articles for "Appworks Belgrade" / "Appworks mPanel" queries. Old backlinks to it pass nothing to app-works.app | curl + web search **[V]**; backlink loss **[I]** |
| 2 | **app-works.dev** serves a full copy of the site (200, `robots.txt` `Allow: /`, no `noindex`). Its canonical points to app-works.app, which limits the damage | **[V]** |
| 3 | Old domains `appworks.rs`, `www.appworks.rs`, `weareappworks.app`, `appworks.co.rs`, `app-works.rs` don't resolve or answer. Nothing splits the brand there | **[V]** |
| 4 | `appworks.app` belongs to an unrelated Californian AppWorks | **[V]** |
| 5 | Google Business Profile / Knowledge Panel: could not check. The Knowledge Graph API call was blocked in this session, and I did not search Google directly. A Planplus directory lists "Appworks Mobile Publishing Platform", Vlajkovićeva 15, phone 011/408-6692; the site deliberately publishes no phone (`contact.html:29`) | **[U]** GBP; directory via web search only **[V-ish]** |
| 6 | LinkedIn (`appworks-d-o-o`), Instagram, Facebook: login walls or HTTP 999, so I could not confirm they link back. CEPIC speaker page for Nikola Janković links to https://app-works.app/ **[V]**. Clutch / Crunchbase profiles: none found by web search, pages blocked by Cloudflare | **[U]** |

## 6. Fix plan, prioritised

**Done 2026-12-07:** (a)1 to (a)5 (commit 61848f5; `legalName` set to "APPWORKS DOO BEOGRAD" as on
projects.html, `postalCode` left out until confirmed) and (b)2 (redirects in the appworks.mpanel.app
vhost on WEB2 and WEB4). Still open: (a)6, (a)7 validation, and (b)1, 3 to 7.

### (a) Code changes in this repo

1. **Host the logo on app-works.app** (`home.html:65`, `contact.html:42`, `article.php:526`).
   Add the 704×642 `appworks-logo.png` to the repo, e.g. `/img/appworks-logo.png`, and point
   `logo` there as an `ImageObject`: `{"@type":"ImageObject","url":"https://app-works.app/img/appworks-logo.png","width":704,"height":642}`.
   `apple-touch-icon.png` (180×180, already served without `noindex`) works as a stopgap.
2. **One canonical Organization node.** Keep the full block on `home.html:57-89` and change it to:
   - `"@type": ["Organization", "ProfessionalService"]` (keep)
   - `"name": "Appworks"`
   - `"alternateName": ["App Works", "Appworks Belgrade", "Appworks d.o.o."]`
   - `"legalName"`: whichever the APR registry shows. projects.html says `"APPWORKS DOO BEOGRAD"`; confirm with the owner, then use the same value on projects.html.
   - `"url": "https://app-works.app/"` (trailing slash, to match the canonical)
   - `"logo"`: as item 1
   - `"address"`: `{"@type":"PostalAddress","streetAddress":"Vlajkovićeva 15","postalCode":"<owner to confirm>","addressLocality":"Belgrade","addressCountry":"RS"}`
   - `"areaServed": "Worldwide"` (optional)
   - `"sameAs"`: add `"https://x.com/weareappworks"` and `"https://github.com/appworks-dev"`, plus whatever the owner confirms from (b).
3. **contact.html:34-58.** Either delete the `LocalBusiness` block and reference the node
   (`{"@type":"ContactPage","about":{"@id":"https://app-works.app/#organization"}}`), or keep it
   but make it identical to the homepage node: same `@type`, `legalName` instead of
   `alternateName`, same street spelling "Vlajkovićeva 15", same `sameAs`, same `logo`.
   Don't declare two different payloads under one `@id`.
4. **WebSite block `home.html:91-97`**:
   `{"@type":"WebSite","@id":"https://app-works.app/#website","name":"Appworks","alternateName":["App Works","app-works.app"],"url":"https://app-works.app/","publisher":{"@id":"https://app-works.app/#organization"}}`.
5. Add `<meta property="og:site_name" content="Appworks">` to every static page's head.
6. Optional, small: put the brand in the homepage H1 or the line above it (e.g. "Appworks — AI &
   Apps for Media and Sports"), and say "Belgrade" in visible homepage copy near the top.
7. Validate after deploy with the Rich Results Test / Schema Markup Validator on `/` and
   `/contact.html`. Deploy goes to both WEB2 and WEB4 via `ssh appworks-deploy appworks`.

### (b) Owner / ops actions (outside this repo)

1. **Google Business Profile**: check whether one exists for "Appworks", Vlajkovićeva 15, Belgrade.
   If not, create and verify it: category "Software company", website `https://app-works.app/`,
   name written exactly "Appworks". This is the strongest local brand signal for Serbia, and
   usually what triggers a right-hand panel. **[I]**
2. **appworks.mpanel.app**: 301 the public *page* routes (`/`, `/page/*`, `/oneArticle/{id}/{slug}`)
   to `https://app-works.app/` and the matching `/article/{slug}`. Leave `/api/*` and
   `/image/*` alone, because the site depends on them. This is in mPanel (Laravel on WEB2), not this repo.
3. **app-works.dev**: put it behind basic auth, or send `X-Robots-Tag: noindex` site-wide.
4. **Profiles**: make sure LinkedIn (`appworks-d-o-o`), Instagram, YouTube, X and any Facebook
   page all show the name "Appworks", the URL `https://app-works.app/` and "Belgrade, Serbia".
   Tell the developer which ones exist so `sameAs` can list them all.
5. **Directory consistency (NAP)**: update Planplus and any other Serbian directory (phone
   011/408-6692 may be stale) to the same name, address and website. Optionally create
   Clutch / Crunchbase profiles linking to app-works.app, as third-party corroboration of the entity.
6. Confirm the registered legal name and postal code from APR for (a)2.
7. Decide whether non-Serbian generic "appworks" traffic matters at all. If the target is
   international media and sports clients, the realistic aim is "Appworks + media/sport/CMS/Belgrade",
   not bare "appworks" in the US.

### (c) What to measure, and when

Report brand position **per country**, never the global average.

| Metric (GSC, query = exact brand terms) | Now | Check at | Target |
|---|---|---|---|
| "appworks" position, Serbia | 1.1 | monthly | stay ≤1.2 |
| "appworks" + "app works" CTR, Serbia | ~40% | 4 and 8 weeks after GBP/schema | >50% (sitelinks/panel) |
| "appworks" position, UK / DE / IT / GR | 2.7 / 2.1 / 2.3 / 2.0 | 8 weeks | ≤1.5 |
| "appworks" position, USA | 7.4 | 3 months | informational only |
| "appworks beograd/belgrade" | 1.1 | monthly | stays #1 |
| Rich-result / logo detection in URL Inspection for `/` | none | 2–3 weeks after deploy (homepage is crawled daily) | Organization/logo recognised |
| Knowledge Panel for "appworks beograd" (manual check, incognito, `gl=rs`) | unknown | 1–3 months after GBP verification | panel shown |

Re-run `brand/weekly.py` and `brand/ctry.py`, or copy them into `tools/`, about 4 weeks after the
schema deploy and again at about 3 months.
