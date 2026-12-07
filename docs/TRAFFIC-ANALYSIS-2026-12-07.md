# Traffic analysis: app-works.app, 20 Mar – 6 Dec 2026

Sources: GA4 property 397815344 (Data API) and Search Console `sc-domain:app-works.app`
(Search Analytics + URL Inspection APIs), both read with the `tarkin-seo` service account.
Article dates come from the mPanel `getArticles` API. All numbers are from 2026-12-07.

GA data before 20 Mar 2026 is not usable: the site tag was added that day (`549b440`).
Search Console data starts 19 Mar 2026. So there is no "before" for the March SEO work.

## Summary

1. **Real visitors are flat.** With bots removed, the site has had 280–480 sessions a month
   since April, with no trend. Raw GA shows 513 → 1,015, but the growth is bots.
2. **Google clicks are flat at ~120–145 a month, and ~90% are brand searches.** These are people
   who already know Appworks (or a product name) and look it up.
3. **The August work moved one thing: generic visibility.** Google now shows the site for about
   twice as many non-brand searches (impressions 2.0k → 4.4k a month, average position 22 → 15),
   mostly fan-engagement queries, through `/sport.html`. But at position 12–15 (page 2) they bring
   almost no clicks: 5 generic clicks in November.
4. **The pages built for those searches are invisible to Google.** FanFuel, VerbaVista and
   Monitoring were last crawled on 18 Aug while they still had `noindex` (removed 21 Aug).
   Google has not come back, so for 3.5 months it has treated them as "do not index".
5. **Articles bring few search visitors.** Since March, article pages got 22% of impressions but
   7% of clicks. The 16 articles published in 2026 earned about 18 Google clicks between them.
   Articles get read when they are shared (LinkedIn, direct links), not found.
6. **The two newest articles (3 Nov, 1 Dec) are unknown to Google.**
7. **The 30 Oct speed/SEO deploy shows no measurable effect yet**, and the audit recorded that
   homepage LCP was not fixed by it. Five weeks of data at ~130 clicks/month cannot show a small
   effect either way.
8. **GA records no conversions.** Only `page_view`, `user_engagement`, `session_start` and
   `first_visit` exist, so contact-form leads cannot be measured.

## 1. Bots in GA4

GA4 already drops bots on its "known bots" list; there is no setting to make that stricter. Its
data filters only handle internal or developer traffic by IP, so they cannot express the patterns
below. What remains is a large amount of automated traffic:

| Signature | Sessions since 20 Mar | Engaged | Notes |
|---|---|---|---|
| Singapore, screen 1280×1200 | ~1,700 | ~4% | 0.6 s average, 1 page |
| Amsterdam + Dublin, Chrome 1920×1080, Direct | ~1,000 | ~50% | ~11 s, 1.0 page. Passes the 10 s "engaged" bar, so engagement alone does not catch it. Fits email link scanners. |
| US data-centre cities (Council Bluffs, Boardman, Glenview, Ashburn, Manassas), screen 800×600 | ~600 | ~0% | 800×600 is the headless-browser default |
| China | ~270 | ~4% | |
| Other hostnames: `app-works.dev`, `appworks.mpanel.app`, `localhost` | ~660 | low | The tag fires off the production site |

**Filter used in this analysis** (API `dimensionFilter`): hostname is `app-works.app` or
`www.app-works.app`; country is not China or Singapore; city is not Singapore, Amsterdam, Dublin,
Council Bluffs, Manassas, Ashburn, Glenview, Boardman, Shanghai, Beijing, Lanzhou, The Dalles,
Moses Lake, Columbus, San Jose, Santa Clara; screen is not 1280x1200, 800x600, 1024x2160,
1366x900, 1800x1125, 1366x1366. It keeps 3,384 of ~7,500 sessions. What remains behaves like
people: organic search 55% engaged, 173 s average.

It costs the few real visitors from those cities, which is a small loss next to the noise.

## 2. Monthly traffic (bots removed)

| Month | Direct | Organic search | Referral | Social | AI assistants | Total (real) | Raw GA |
|---|---|---|---|---|---|---|---|
| Apr | 299 | 138 | 26 | 15 | 0 | 481 | 962 |
| May | 151 | 238 | 30 | 11 | 0 | 433 | 669 |
| Jun | 121 | 138 | 14 | 5 | 2 | 280 | 513 |
| Jul | 143 | 187 | 12 | 3 | 2 | 350 | 601 |
| Aug | 119 | 142 | 26 | 17 | 4 | 309 | 881 |
| Sep | 251 | 152 | 18 | 14 | 6 | 442 | 938 |
| Oct | 172 | 157 | 11 | 9 | 1 | 352 | 776 |
| Nov | 237 | 183 | 7 | 8 | 6 | 444 | 1,015 |

AI assistants (ChatGPT, Gemini) are new since June but small: 21 sessions in total.

## 3. Google Search

| Month | Brand/product clicks | Brand impr. | Brand pos. | Generic clicks | Generic impr. | Generic pos. |
|---|---|---|---|---|---|---|
| Apr | 63 | 3,074 | 7.6 | 2 | 1,479 | 17.0 |
| May | 123 | 2,508 | 8.1 | 4 | 2,453 | 23.0 |
| Jun | 62 | 2,582 | 8.1 | 0 | 1,938 | 24.0 |
| Jul | 86 | 2,601 | 8.0 | 2 | 2,017 | 21.6 |
| Aug | 71 | 2,728 | 8.4 | 9 | 2,910 | 18.5 |
| Sep | 77 | 2,709 | 8.5 | 4 | 3,258 | 15.2 |
| Oct | 79 | 3,188 | 8.2 | 1 | 3,098 | 15.9 |
| Nov | 81 | 2,716 | 8.3 | 5 | 4,377 | 15.3 |

"Brand/product" covers appworks and its misspellings (appwork, app work, works app), plus
litteraworks, verbavista, fanfuel, photolytics, pchela, sat hub and puls. Query rows exclude
anonymised queries, so they total less than the page rows.

**Brand searches average position ~8, and "appwork" (the most common form) averages 10.4.**
Someone searching for the company should find it near position 1, though these averages mix in
product names and longer queries, so check the exact SERP before acting. Brand impressions have
not grown.

**Generic growth is the fan-engagement cluster.** Mid-Oct to Nov compared with mid-Jun to Jul:

| Query | Impr. | Pos. now | Pos. before |
|---|---|---|---|
| top apps for sports fan interaction | 759 | 9.2 | 7.2 (16 impr.) |
| fan engagement platform | 631 | 17.1 | 36.5 |
| fan engagement app | 331 | 14.5 | 11.3 |
| fan engagement software | 253 | 14.1 | 38.3 |
| sports fan engagement platform | 244 | 14.0 | – |
| best digital engagement platforms for football clubs | 213 | 7.8 | – |

None of them got a click. `/sport.html` carries them: impressions rose from ~500 to ~1,180 a week
in the week of 24 Aug, after the Sport hub rebuild (5 Aug) and the 21 Aug SEO commit, and its
position went from 14–18 to 10–13. It got 11 clicks from 13,293 impressions since August.
A 2024 article, "Fan-Driven Content", also climbed from late October (position ~55 → ~28).

## 4. The noindexed product pages

URL Inspection, 7 Dec:

| Page | Google's state | Last crawl |
|---|---|---|
| /fanfuel.html | Excluded by 'noindex' tag | 18 Aug |
| /verbavista.html | Excluded by 'noindex' tag | 18 Aug |
| /monitoring.html | Excluded by 'noindex' tag | 18 Aug |
| /sport.html | Submitted and indexed | 16 Nov |

The live pages no longer send `noindex`, and all three are in `sitemap.xml` (downloaded by Google
4 Dec). Google has no reason to come back soon: the sitemap gives static pages no `<lastmod>`,
and the site is small, so Google crawls it rarely. FanFuel is the page written for the
fan-engagement searches that are growing, so this is the largest single opportunity found.

## 5. Articles

64 articles are visible on the site (3 more are hidden as LitteraWorks). Publishing in 2026:
2 Feb, 3 Mar, 5 Apr, none May–Jul, 2 Aug, 1 a month Sep–Dec.

| Published | Article | Google impr. | Clicks | Pos. | First seen by Google | Real visits (engaged) |
|---|---|---|---|---|---|---|
| 21 Feb | Publishers turning written content into audio | 161 | 3 | 8.5 | 3 Apr | 6 (3) |
| 21 Feb | Matchday spikes into year-round fan engagement | 283 | 0 | 6.7 | 11 Apr | 3 (1) |
| 23 Mar | Post-match engagement: gamification | 301 | 0 | 6.4 | 12 Apr | 8 (4) |
| 26 Mar | Your archive doesn't know you | 123 | 0 | 6.7 | 9 Apr | 0 |
| 26 Mar | AI in the Newsroom 2026 | 3,659 | 7 | 7.3 | 9 Apr | 46 (17) |
| 6 Apr | Hidden cost of untagged archives [infographic] | 28 | 0 | 5.6 | 17 Apr | 0 |
| 8 Apr | Your media archive is costing you more | 238 | 1 | 8.6 | 17 Apr | 3 (1) |
| 9 Apr | DAM search speed doesn't degrade | 1,161 | 0 | 4.4 | 10 Apr | 1 (0) |
| 17 Apr | AI assistant architecture for media | 131 | 0 | 10.2 | 26 Apr | 1 (0) |
| 22 Apr | AI processes unstructured evidence | 138 | 0 | 6.4 | 26 May | 13 (4) |
| 4 Aug | Official Super Liga Srbije app | 141 | 2 | 6.5 | 14 Aug | 4 (3) |
| 14 Aug | Fraktura loyalty app | 56 | 1 | 7.6 | 19 Aug | 25 (8) |
| 15 Sep | ZmAI: black panther on the polling station | 48 | 3 | 11.2 | 4 Nov | 38 (19) |
| 8 Oct | 700 points in 30 days: SAT HUB | 82 | 1 | 8.6 | 12 Oct | 7 (3) |
| 3 Nov | How ZmAI breathed fire on election weekend | 0 | 0 | – | never (unknown to Google) | 27 (13) |
| 1 Dec | How Photolytics names, captions and tags a photo | 0 | 0 | – | never (unknown to Google) | 5 (1) |

Article visits by channel since March: direct 165, Google 85, LinkedIn 38, AI assistants 8.
The articles that were read (ZmAI, Fraktura, AI in the Newsroom) were read because they were
shared. Search impressions mostly come from long-tail queries at position 5–10 with almost no
clicks; "DAM search speed" ranks #2–4 for a query nobody clicks on.

So far the articles work as a distribution and credibility channel, not as an SEO channel.

## 6. Technical changes and what they did

| When | Change | Measurable effect |
|---|---|---|
| 20–27 Mar | GA, sitemap, robots, meta, JSON-LD, redirects, titles | No baseline (data starts 19 Mar). GSC 404 report: 46 → 27 affected pages by 6 Apr. |
| 8–22 Apr | 404 fixes, Insights page, nav, SEO overrides for top articles | Not separable from the April article burst. |
| 27 Jul – 21 Aug | Redesign, Sport/Media hubs, product pages, compiled Tailwind, CMS proxy, `noindex` removed | `/sport.html` impressions ×2 and position 14–18 → 10–13 from late Aug. Generic impressions up ~2×. Product pages stuck as noindexed (section 4). |
| 30 Oct | Self-hosted fonts, smaller article heroes, snippet-length descriptions, sitemap lastmod, every article on /insights | Nothing measurable in clicks, CTR or position after five weeks. Homepage LCP not fixed, per the audit. |

## 7. Recommended next steps

**Status, 7 Dec:** indexing of the three product pages was requested in Search Console. Steps 2–5
are done in code (`js/analytics.js`, `generate_lead` in `js/contact.js`, sitemap `lastmod`,
"fan engagement app" on the Sport page's FanFuel card), but are not deployed yet. Two GA Admin
steps remain: mark `generate_lead` as a key event, and register the user-scoped custom dimension
`suspected_bot`.

In order of expected return:

1. **Request indexing** in Search Console (URL Inspection → Request indexing) for
   `/fanfuel.html`, `/verbavista.html`, `/monitoring.html` and the two unknown articles. The API
   cannot do this for ordinary pages; it takes a few minutes in the UI.
2. **Add `<lastmod>` for static pages in `sitemap.php`**, so Google sees when a page changes.
3. **Link from `/sport.html` to FanFuel** using the phrasing people search for ("fan engagement
   platform/app"). Make FanFuel the page for that cluster instead of `/sport.html`.
4. **Track contact-form submissions** as a GA4 key event, so traffic can be judged by leads.
5. **Stop the tag on non-production hosts and in automated browsers**: load GA only when the
   hostname is `app-works.app` and `navigator.webdriver` is not set. This applies from then on
   only; the reporting filter above is still needed for past data.
6. **Fix the brand result.** Find out why the homepage sits at position 8–10 for "appworks":
   check what ranks above it, and the Organization schema and Google Business profile.
7. **For articles, plan each piece around one searchable query and share every one on LinkedIn.**
   Sharing is what brought readers so far.
