<?php
// Debug mode - set to false in production
$debug = false;

// date.timezone is unset in the FPM pool, so PHP defaults to UTC while the CMS
// hands back naive "Y-m-d H:i:s" timestamps that are CET wall-clock. Setting it
// here is what makes date('c') emit the correct +01:00/+02:00 offset in the
// Article schema. Formatted output elsewhere is unaffected: strtotime() and
// date() both use this same zone, so a naive string round-trips unchanged.
date_default_timezone_set('Europe/Belgrade');

require_once __DIR__ . '/lib/cms.php';

// SEO overrides keyed by slug.
// Use these when the CMS intro field doesn't make a good search snippet
// (too long, narrative, cliffhanger). Titles should be 50-60 chars,
// descriptions 140-155 chars, both keyword-focused and click-worthy.
$seoOverrides = [
    'ai-in-the-newsroom-2026-whats-actually-changed' => [
        'title' => "AI in the Newsroom 2026: What's Actually Working",
        'description' => "AI in newsrooms in 2026: what's actually working. Small editorial teams are saving hours on transcription, tagging, and formatting, not writing.",
    ],
    'digital-asset-management-for-media-companies-in-2026-the-retrieval-crisis-no-one-is-talking-about' => [
        'title' => "DAM Software for Media Companies 2026: The Retrieval Crisis",
        'description' => "Media companies lose hours daily searching for their own assets. What to look for in DAM software in 2026: AI tagging, hybrid search, metadata strategy.",
    ],
    'fan-driven-content-boosting-engagement-in-sports-media-apps' => [
        'title' => "Fan-Driven Content: How to Boost Engagement in Sports Apps",
        'description' => "How user-generated content, polls, and fan submissions boost engagement in sports and media mobile apps. Real examples from pro clubs and leagues.",
    ],
    'turn-matchday-spikes-into-year-round-fan-engagement' => [
        'title' => "Turn Matchday Spikes Into Year-Round Fan Engagement",
        'description' => "80% of fan engagement happens on matchday. Here's how clubs use mobile apps to keep fans engaged all week: specific tactics and examples.",
    ],
    'fix-post-match-engagement-gamification-strategy-for-sports-apps' => [
        'title' => "Fix Post-Match Engagement: Gamification for Sports Apps",
        'description' => "Post-match engagement drops 70% within hours. How gamification (streaks, predictions, leaderboards) keeps sports fans active after the final whistle.",
    ],
    '5-ways-push-notifications-can-improve-fan-engagement-for-sport-leagues-and-clubs' => [
        'title' => "Push Notifications: 5 Ways to Boost Sports Fan Engagement",
        'description' => "5 push notification strategies sports clubs use to boost fan engagement: match alerts, exclusive content, polls, and smart timing for mobile apps.",
    ],
    'mobile-transcription-simplified-the-litteraworks-mobile-app' => [
        'title' => "LitteraWorks Mobile App: Transcribe Audio on the Go",
        'description' => "Record, transcribe, and edit audio from your phone. LitteraWorks mobile app delivers AI transcription in 40+ languages for journalists and creators.",
    ],
    'your-archive-doesnt-know-you-the-hidden-cost-of-untagged-media-assets' => [
        'title' => "The Hidden Cost of Untagged Media Assets",
        'description' => "Untagged video and audio assets cost media companies 6+ hours weekly in lost retrieval time. How to fix media archive chaos with AI tagging in 2026.",
    ],
    'panathinaikos-fc-innovative-mobile-app-features-for-fan-engagement' => [
        'title' => "Panathinaikos FC Mobile App: Fan Engagement Case Study",
        'description' => "How Panathinaikos FC uses their mobile app to drive fan engagement: live match updates, loyalty rewards, exclusive content, and social features.",
    ],
    'creating-subtitles-on-the-fly-extend-your-media-reach' => [
        'title' => "How to Create Subtitles on the Fly for Video Content",
        'description' => "AI subtitle generation for video content: extend reach with automatic captions in 40+ languages. Quick workflow for news, sports, and media teams.",
    ],
    // Second batch (added after reviewing GSC weekly pages report)
    'newlocal-a-laboratory-where-small-newsrooms-learn-big-city-tricks' => [
        'title' => "NEWLOCAL: AI Tools for Small Local Newsrooms",
        'description' => "How small local newsrooms use AI and shared tech to compete with big-city media. NEWLOCAL is an EU project helping regional journalism scale in 2026.",
    ],
    'the-hidden-cost-of-untagged-media-archives-infographic' => [
        'title' => "The Hidden Cost of Untagged Media Archives [Infographic]",
        'description' => "Media companies waste 6+ hours weekly searching untagged archives. This infographic shows the true cost, and how AI tagging fixes it in 2026.",
    ],
    'your-media-archive-is-costing-you-more-than-you-think' => [
        'title' => "Your Media Archive Is Costing More Than You Think",
        'description' => "Most media archives lose 30%+ of their value to bad metadata and untagged files. Why IMG_2023.jpg is costing you money, and how to fix it.",
    ],
    // The CMS seo_title for this one is cut off mid-phrase ("...Evidence for
    // Civic."), and it wins over the article title now that it is read. Remove this
    // entry once the field is corrected in mPanel.
    'unstructured-evidence-how-ai-makes-civic-accountability-readable' => [
        'title' => "How AI Processes Unstructured Evidence for Civic Accountability",
    ],    // Search titles for articles whose CMS title runs past 65 characters, where
    // Google cuts it off (added 2026-12-07). The page's H1 keeps the CMS title.
    // Better long-term: put these in mPanel's SEO title field and drop them here.
    'black-panther-on-the-polling-station-how-we-built-zmai-crtas-election-chatbot' => [
        'title' => "How We Built ZmAI, CRTA's Election Chatbot",
    ],
    'ai-architecture-that-actually-fits-your-business' => [
        'title' => "AI Assistants for Media: How to Avoid Vendor Lock-In",
    ],
    'why-publishers-are-turning-written-content-into-audio-and-how-to-do-it-right' => [
        'title' => "Why Publishers Turn Articles Into Audio, and How to Do It",
    ],
    'why-sport-clubs-leagues-must-keep-pace-with-evolving-fans-expectation-for-instant-access-interactivity' => [
        'title' => "Why Sports Fans Expect Instant Access, and How Clubs Keep Up",
    ],
    'how-automated-transcriptions-enhance-efficiency-for-media-companies' => [
        'title' => "How Automated Transcription Saves Media Companies Time",
    ],
    'how-cedevita-olimpija-is-getting-smaller-sponsors-involved-more-through-their-mobile-app' => [
        'title' => "Cedevita Olimpija: Smaller Sponsors Through the Club App",
    ],
    'how-fk-partizans-mobile-app-is-driving-fan-interaction-and-social-responsibility' => [
        'title' => "FK Partizan's Mobile App: Fan Interaction and Social Causes",
    ],
    'cedevita-olimpijas-loyalty-app-is-revolutionizing-the-connection-between-sports-clubs-and-fans' => [
        'title' => "Cedevita Olimpija's Loyalty App: How It Connects Fans",
    ],
    'driving-fan-interaction-and-social-responsibility-fk-partizan-belgrades-mobile-app' => [
        'title' => "FK Partizan Belgrade App: Fan Engagement With a Cause",
    ],
    'ghanasoccernet-the-ultimate-football-news-app-for-ghana-football' => [
        'title' => "Ghanasoccernet: The Football News App for Ghana Football",
    ],
    'krik-unveiling-crime-and-corruption-in-serbia-and-staying-ahead-of-the-competition-with-their-mobile-app' => [
        'title' => "KRIK: Reaching Readers First When Others Copy Your Scoop",
    ],
    'breaking-the-print-barrier-how-dan-adapted-to-digital-media-trends' => [
        'title' => "How DAN Built a Digital Business Without Abandoning Print",
    ],
    'premium-content-exclusive-sponsorship-the-cork-city-fc-mobile-app' => [
        'title' => "Cork City FC App: Premium Content and Exclusive Sponsorship",
    ],
    'staying-up-to-date-with-european-integration-the-european-western-balkans-mobile-app' => [
        'title' => "European Western Balkans App: EU Integration News on Mobile",
    ],
    'sport-1-the-ultimate-app-for-sports-fans-in-bosnia-and-herzegovina' => [
        'title' => "Sport 1: The Sports Fan App for Bosnia and Herzegovina",
    ],
    'discover-the-best-of-croatian-handball-with-the-hrs-official-mobile-app' => [
        'title' => "Croatian Handball Federation (HRS) Official Mobile App",
    ],
    'seha-league-mobile-app-exclusive-handball-content-through-fan-engagement-activities' => [
        'title' => "SEHA League App: Handball Content and Fan Engagement",
    ],
    'get-personalized-news-and-stay-up-to-date-with-the-oslobodenje-app' => [
        'title' => "Oslobođenje App: Personalised News, Always Up to Date",
    ],
    'politika-webshop-bringing-the-oldest-serbian-newspaper-to-your-fingertips' => [
        'title' => "Politika Webshop: Serbia's Oldest Newspaper on Your Phone",
    ],
    'why-quizzes-trivia-and-polls-are-a-must-have-for-media-mobile-apps' => [
        'title' => "Why Quizzes, Trivia and Polls Belong in Media Apps",
    ],
    'breaking-free-from-the-amazon-monopoly-how-publishers-are-finding-success-with-e-books-outside-the-ecosystem' => [
        'title' => "E-Books Beyond Amazon: How Publishers Sell Directly",
    ],
    'croatian-basketball-association-app-for-croatian-basketball-fans' => [
        'title' => "Croatian Basketball Federation App: Every League, One App",
    ],
    'live-notifications-boxscores-and-everything-a-greek-basketball-fan-needs' => [
        'title' => "Greek Basketball App: Live Notifications and Box Scores",
    ],
    'we-have-added-custom-commercial-support-to-our-it-services-what-has-it-shown-after-6-months' => [
        'title' => "Custom Commercial Support for IT Services: 6 Months In",
    ],
    '700-points-in-30-days-how-sat-hub-readers-earn-their-subscription' => [
        'title' => "700 Points in 30 Days: SAT HUB Readers Earn a Subscription",
    ],
];

// Get article ID or slug from URL
$articleId = isset($_GET['id']) ? $_GET['id'] : null;
$articleSlug = isset($_GET['slug']) ? $_GET['slug'] : null;

if ($debug) {
    echo "<!-- DEBUG: Article ID: " . ($articleId ?: 'none') . " -->\n";
    echo "<!-- DEBUG: Article Slug: " . ($articleSlug ?: 'none') . " -->\n";
}

// Default meta values
$pageTitle = "Article - Appworks";
$pageDescription = "Appworks article view";
$pageImage = "https://appworks.mpanel.app/image/cache/original/files/images/appworks-logo.png";
// Hardcoded rather than built from HTTP_HOST: the fallback canonical is what the
// not-found page emits, and HTTP_HOST is attacker-controlled. Real articles set
// this to the clean /article/{slug} URL further down.
$pageUrl = "https://app-works.app";
$articleData = null;

// Function to create slug from title
function createSlug($title) {
    $slug = strtolower($title);
    $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
    $slug = preg_replace('/\s+/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    $slug = trim($slug, '-');
    return $slug;
}

// Function to get category name
function getCategoryName($categoryId) {
    $categories = [
        '3' => 'Sports',
        '4' => 'Media',
        '9' => 'AI',
        '10' => 'Grant Projects'
    ];
    return isset($categories[$categoryId]) ? $categories[$categoryId] : 'General';
}

/**
 * The article body without what mPanel's editor saved around it by mistake.
 *
 * 40 of 64 bodies (checked 2026-12-07) are a whole HTML page: a doctype, <html>,
 * a <head> holding mPanel's debug toolbar (a stylesheet and script that 404 on
 * every view, plus its styles) and a notification script from a CDN, then the
 * article inside <body>. Only what is inside <body> is the article. The page
 * already has its H1 (the title), so any H1 in the body becomes an H2.
 */
function cleanArticleBody(string $html): string
{
    if (preg_match('#<body\b[^>]*>(.*)</body>#is', $html, $m)) {
        $html = $m[1];
    }
    $html = preg_replace('#<!DOCTYPE[^>]*>|</?html\b[^>]*>|<head\b[^>]*>.*?</head>|</?body\b[^>]*>#is', '', $html);
    return preg_replace('#<(/?)h1\b#i', '<$1h2', $html);
}

/**
 * The meta description for an article with no entry in $seoOverrides.
 *
 * The CMS intro is written for readers, not for a search snippet: 29 of 62 ran past
 * 160 characters (one reached 700) and articles without one repeated their title.
 * So: the CMS SEO field if someone filled it in, then a usable intro, then the first
 * real paragraph of the body, all cut to what a results page will actually show.
 */
function articleMetaDescription(array $article): string
{
    $clean = function ($html) {
        $text = html_entity_decode(strip_tags((string) $html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim(preg_replace('/[\s\x{00A0}]+/u', ' ', $text));
    };
    $minLength = 70; // shorter than this is a label, not a description

    $title = $clean($article['title'] ?? '');
    $intro = $clean($article['intro'] ?? '');
    $text  = $clean($article['seo_description'] ?? '');

    if ($text === '' && mb_strlen($intro) >= $minLength && mb_strtolower($intro) !== mb_strtolower($title)) {
        $text = $intro;
    }
    if ($text === '') {
        preg_match_all('#<p\b[^>]*>(.*?)</p>#is', (string) ($article['contents'] ?? ''), $paragraphs);
        foreach ($paragraphs[1] as $paragraph) {
            if (mb_strlen($clean($paragraph)) >= $minLength) {
                $text = $clean($paragraph);
                break;
            }
        }
    }
    if ($text === '') {
        $text = $intro !== '' ? $intro : $title;
    }

    $limit = 155;
    if (mb_strlen($text) <= $limit) {
        return $text;
    }
    $cut = mb_substr($text, 0, $limit);

    // A whole sentence reads better than a trailing ellipsis, if one fits.
    $sentenceEnd = mb_strrpos($cut, '. ');
    if ($sentenceEnd !== false && $sentenceEnd >= 100) {
        return mb_substr($cut, 0, $sentenceEnd + 1);
    }
    $wordEnd = mb_strrpos($cut, ' ');
    return rtrim(mb_substr($cut, 0, $wordEnd !== false ? $wordEnd : $limit), " ,;:-\u{2013}\u{2014}") . "\u{2026}";
}

// 301 redirect old ?id= and ?slug= query string URLs to clean /article/slug URLs
if (($articleId || $articleSlug) && !isset($_GET['_internal'])) {
    $redirectSlug = null;

    if ($articleId) {
        // Fetch article by ID to get its slug
        $lookupUrl = 'https://appworks.mpanel.app/api/webV2/getOneArticle/' . urlencode($articleId);
        $lookupResp = @file_get_contents($lookupUrl, false, appworks_cms_context(10));
        if ($lookupResp) {
            $lookupData = json_decode($lookupResp, true);
            if ($lookupData && $lookupData['success']) {
                $art = $lookupData['result']['article'] ?? $lookupData['article'] ?? null;
                if ($art && isset($art['slug'])) {
                    $redirectSlug = $art['slug'];
                } elseif ($art && isset($art['title'])) {
                    $redirectSlug = createSlug($art['title']);
                }
            }
        }
    } elseif ($articleSlug && !preg_match('#^/article/[a-z0-9-]+#', $_SERVER['REQUEST_URI'])) {
        // Query string or direct article.php access — redirect to clean URL
        $redirectSlug = $articleSlug;
    }

    if ($redirectSlug) {
        header('HTTP/1.1 301 Moved Permanently');
        header('Location: https://app-works.app/article/' . $redirectSlug);
        exit;
    }
}

// Fetch article data from API
if ($articleId || $articleSlug) {
    if ($articleId) {
        $apiUrl = 'https://appworks.mpanel.app/api/webV2/getOneArticle/' . urlencode($articleId);
    } else {
        $apiUrl = 'https://appworks.mpanel.app/api/webV2/getArticlesBySlug/' . urlencode($articleSlug);
    }

    if ($debug) {
        echo "<!-- DEBUG: API URL: " . $apiUrl . " -->\n";
    }

    $response = @file_get_contents($apiUrl, false, appworks_cms_context(30));

    if ($debug) {
        echo "<!-- DEBUG: Response received: " . ($response ? 'YES' : 'NO') . " -->\n";
    }

    if ($response) {
        $data = json_decode($response, true);

        if ($data && $data['success']) {
            // getArticlesBySlug returns article directly, getOneArticle returns in result.article
            if (isset($data['article']) && !empty($data['article'])) {
                $articleData = $data['article'];
            } elseif (isset($data['result']['article']) && !empty($data['result']['article'])) {
                $articleData = $data['result']['article'];
            } elseif (isset($data['result']['articles'][0]) && !empty($data['result']['articles'][0])) {
                $articleData = $data['result']['articles'][0];
            } elseif (isset($data['result'][0]) && !empty($data['result'][0])) {
                $articleData = $data['result'][0];
            }
        }
    }
}

// Hide articles from specific categories (they live on other domains)
$hiddenSlugs = ['litteraworks-com'];
$isHiddenCategory = false;
if ($articleData) {
    $cats = $articleData['categories'] ?? [];
    foreach ($cats as $cat) {
        if (in_array($cat['slug'] ?? '', $hiddenSlugs)) {
            $articleData = null;
            $isHiddenCategory = true;
            http_response_code(410); // Gone — tells Google to deindex
            break;
        }
    }
}

// An unknown slug used to render the "Article Not Found" body with a 200, so
// Google indexed every typo and dead link as a real page. Anything that is not a
// live article and not the 410 case above is a genuine 404.
if (!$articleData && !$isHiddenCategory) {
    http_response_code(404);
}

// Update meta values if article found
if ($articleData) {
    $slugForOverride = $articleData['slug'] ?? '';
    $override = $seoOverrides[$slugForOverride] ?? null;

    // Hand-written overrides first, then the fields editors fill in inside mPanel.
    $seoTitle = !empty($override['title']) ? $override['title'] : trim((string) ($articleData['seo_title'] ?? ''));
    // The brand suffix only when it still fits in the ~60 characters Google
    // shows; on a long title it would only push the words that matter out.
    $baseTitle = $seoTitle !== '' ? $seoTitle : trim((string) $articleData['title']);
    $suffix = $seoTitle !== '' ? ' | Appworks' : ' - Appworks';
    $pageTitle = htmlspecialchars($baseTitle) . (mb_strlen($baseTitle . $suffix) <= 60 ? $suffix : '');

    $metaDescription = !empty($override['description']) ? $override['description'] : articleMetaDescription($articleData);
    $pageDescription = htmlspecialchars($metaDescription);

    // Handle image URL - prefer original for best quality
    if (isset($articleData['images']['original']['url'])) {
        $pageImage = $articleData['images']['original']['url'];
    } elseif (isset($articleData['images']['large-full']['url'])) {
        $pageImage = $articleData['images']['large-full']['url'];
    } elseif (isset($articleData['images']['medium-full']['url'])) {
        $pageImage = $articleData['images']['medium-full']['url'];
    } elseif (isset($articleData['media']['original'])) {
        $pageImage = $articleData['media']['original'];
    } elseif (isset($articleData['media']['large-full'])) {
        $pageImage = $articleData['media']['large-full'];
    } elseif (isset($articleData['media']['medium-full'])) {
        $pageImage = $articleData['media']['medium-full'];
    }

    // Clean up image URL
    if ($pageImage && !filter_var($pageImage, FILTER_VALIDATE_URL)) {
        $pageImage = 'https://appworks.mpanel.app' . $pageImage;
    }

    // Strip ?crop=true to prevent server-side cropping
    $pageImage = str_replace('?crop=true', '', $pageImage);

    // Phones get the 640px rendition, because the original is usually over 1 MB
    // and it is the largest thing on the page. Only the original's dimensions are
    // trustworthy: large-full reports 640x720 for a file that is really 640x316.
    $heroSmall  = str_replace('?crop=true', '', $articleData['images']['large-full']['url'] ?? '');
    $heroWidth  = (int) ($articleData['images']['original']['metadata']['width'] ?? 0);
    $heroHeight = (int) ($articleData['images']['original']['metadata']['height'] ?? 0);

    // Create clean slug URL — prefer CMS slug over generated slug
    $cleanSlug = $articleData['slug'] ?? createSlug($articleData['title']);
    $pageUrl = "https://app-works.app/article/" . $cleanSlug;
}

/*
 * ----------------------------------------------------------- what comes next ---
 * Two blocks rendered under every article, both server-side so crawlers see
 * them: three related articles, and one product CTA chosen from the article's
 * categories.
 *
 * Before this, every 2026 article ended on /about.html, and only 14 of 63
 * articles carried an internal link of any kind.
 */

// Which product a category argues for. Order is priority, not preference: an
// article tagged both `pchela` and `media` is a Pchela article that happens to
// be about media, so the narrow tags are tested first and `sport` / `media` act
// as the audience-level fallback.
$ctaByCategory = [
    'pchela' => [
        'title' => 'Drowning in untagged assets?',
        'body'  => 'Pchela tags, indexes and actually finds things in your media archive.',
        'label' => 'See Pchela',
        'href'  => 'https://pchela.app/',
    ],
    'grant-projects' => [
        'title' => 'Building a consortium?',
        'body'  => "Send us the call and the deadline. We'll tell you quickly whether we're the right technical partner.",
        'label' => 'See our grant projects',
        'href'  => '/projects.html',
    ],
    'litteraworks' => [
        'title' => 'Need transcription and subtitles?',
        'body'  => 'LitteraWorks transcribes and subtitles audio and video in 40+ languages.',
        'label' => 'See LitteraWorks',
        'href'  => 'https://litteraworks.com/',
    ],
    'sport' => [
        'title' => 'Running a club or league app?',
        'body'  => 'FanFuel is our fan engagement platform for clubs, leagues and federations.',
        'label' => 'See FanFuel',
        'href'  => '/fanfuel.html',
    ],
    'media' => [
        'title' => 'Publishing at scale?',
        'body'  => 'mPanel is the CMS behind newsrooms and publishers across the region.',
        'label' => 'See mPanel CMS',
        'href'  => '/cms.html',
    ],
];

$articleCta = [
    'title' => 'Have a project in mind?',
    'body'  => "Tell us what you're building. We'll tell you quickly whether we're the right fit.",
    'label' => 'Get in touch',
    'href'  => '/contact.html',
];

$relatedArticles = [];

if ($articleData) {
    $articleCatSlugs = array_column($articleData['categories'] ?? [], 'slug');
    foreach ($ctaByCategory as $slug => $cta) {
        if (in_array($slug, $articleCatSlugs, true)) {
            $articleCta = $cta;
            break;
        }
    }

    // Same category as the badge the reader just saw, so "related" means what it
    // looks like. Falls back to the latest articles when a category is too thin
    // to fill three slots.
    //
    // The pool starts just after this article and wraps around, rather than always
    // starting at the newest. Picking the newest meant every article linked to the
    // same few recent ones, and 32 of 62 had no link from any other article. This
    // way each one is linked from the articles just before it in its category, and
    // the links stay put between crawls.
    $primaryCategoryId = (int) ($articleData['categories'][0]['id'] ?? 0);
    $currentSlug       = $articleData['slug'] ?? '';

    $pickRelated = function (array $candidates) use (&$relatedArticles, $currentSlug, $hiddenSlugs) {
        foreach ($candidates as $candidate) {
            if (count($relatedArticles) >= 3) {
                return;
            }
            $slug = $candidate['slug'] ?? '';
            if ($slug === '' || $slug === $currentSlug) {
                continue;
            }
            if (array_column($relatedArticles, 'slug') && in_array($slug, array_column($relatedArticles, 'slug'), true)) {
                continue;
            }
            // The litteraworks-com articles live on the other domain; linking
            // them here would send readers to a URL this site answers with 410.
            foreach ($candidate['categories'] ?? [] as $cat) {
                if (in_array($cat['slug'] ?? '', $hiddenSlugs, true)) {
                    continue 2;
                }
            }
            $relatedArticles[] = $candidate;
        }
    };

    if ($primaryCategoryId > 0) {
        $pool = appworks_cms_articles($primaryCategoryId, 100);
        $here = array_search($currentSlug, array_column($pool, 'slug'), true);
        if ($here !== false) {
            $pool = array_merge(array_slice($pool, $here + 1), array_slice($pool, 0, $here));
        }
        $pickRelated($pool);
    }
    if (count($relatedArticles) < 3) {
        $pickRelated(appworks_cms_articles(0, 12));
    }
}

/** Smallest rendition that still looks right in a card, with its real size. */
function relatedCardImage(array $article): ?array
{
    foreach (['medium-full', 'large-full', 'small-full'] as $size) {
        if (!empty($article['images'][$size]['url'])) {
            $meta = $article['images'][$size]['metadata'] ?? [];
            return [
                'url'    => $article['images'][$size]['url'],
                'width'  => (int) ($meta['width'] ?? 0),
                'height' => (int) ($meta['height'] ?? 0),
            ];
        }
    }
    return null;
}

?>
<!doctype html>
<html class="no-js" lang="en">
<head>
    <!-- Google Analytics: production-only tag and bot labelling, see the file -->
    <script async src="/js/analytics.js"></script>
    <title><?php echo $pageTitle; ?></title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="author" content="Appworks">
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <meta name="description" content="<?php echo $pageDescription; ?>">
<?php if ($isHiddenCategory || !$articleData): ?>
    <meta name="robots" content="noindex, nofollow">
<?php endif; ?>

    <!-- Open Graph meta tags for social sharing -->
    <meta property="og:title" content="<?php echo $pageTitle; ?>">
    <meta property="og:description" content="<?php echo $pageDescription; ?>">
    <meta property="og:image" content="<?php echo $pageImage; ?>">
    <meta property="og:url" content="<?php echo $pageUrl; ?>">
    <meta property="og:type" content="article">
    <meta property="og:site_name" content="Appworks">

    <!-- Twitter Card meta tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $pageTitle; ?>">
    <meta name="twitter:description" content="<?php echo $pageDescription; ?>">
    <meta name="twitter:image" content="<?php echo $pageImage; ?>">

    <!-- Canonical URL -->
    <link rel="canonical" href="<?php echo $pageUrl; ?>">

    <!-- Favicon -->
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    <!-- Google Fonts: Inter Variable -->
    <link rel="preload" href="/fonts/inter-latin-wght.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="/css/fonts.css">


    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="/css/bootstrap-icons.min.css">

    <!-- Structured data for SEO -->
    <?php if ($articleData): ?>
    <?php
    /*
     * Built as an array and handed to json_encode rather than interpolated into
     * a JSON-shaped template.
     *
     * The template escaped with addslashes(), which turns an apostrophe into \'
     * — not a valid JSON escape. Google rejected the entire Article block for
     * any title containing one. Eight of the fifty newest articles did,
     * "AI in the Newsroom 2026: What's Actually Changed" among them.
     *
     * json_encode also covers the fields the template never escaped at all:
     * $pageUrl is assembled from HTTP_HOST and REQUEST_URI, so a request could
     * otherwise have put a raw quote straight into the document.
     */
    $articleSchema = [
        '@context'    => 'https://schema.org',
        '@type'       => 'Article',
        'headline'    => $articleData['title'],
        'description' => $metaDescription,
        'image'       => $pageImage,
        // schema.org wants ISO 8601; the CMS gives "2026-03-25 09:30:05".
        'datePublished' => date('c', strtotime($articleData['created_at'])),
        'dateModified'  => date('c', strtotime($articleData['updated_at'] ?? $articleData['created_at'])),
        // Same @id the rest of the site uses for the company, so Google reads
        // every article as published by one entity rather than by a fresh
        // "Appworks" per URL. See the Organization block on home.html.
        'author' => [
            '@type' => 'Organization',
            '@id'   => 'https://app-works.app/#organization',
            'name'  => 'Appworks',
        ],
        'publisher' => [
            '@type' => 'Organization',
            '@id'   => 'https://app-works.app/#organization',
            'name'  => 'Appworks',
            'logo'  => [
                '@type' => 'ImageObject',
                'url'   => 'https://appworks.mpanel.app/image/cache/original/files/images/appworks-logo.png',
            ],
        ],
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id'   => $pageUrl,
        ],
    ];

    /*
     * Breadcrumbs. Articles are the bulk of the site's indexed URLs and they all
     * sat at the top level as far as Google could tell, because nothing stated
     * that /article/{slug} belongs under /insights. The trail also replaces the
     * bare URL in the search result. The article's own title is the last item
     * and carries no url, which is what schema.org expects of the current page.
     */
    $breadcrumbSchema = [
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home',     'item' => 'https://app-works.app/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Insights', 'item' => 'https://app-works.app/insights'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $articleData['title']],
        ],
    ];

    /*
     * JSON_HEX_TAG and the default slash escaping both matter here: this sits
     * inside a <script> block, so a "</script>" arriving in a title would
     * otherwise close it early. Neither affects how the schema parses.
     */
    ?>
    <script type="application/ld+json">
<?php echo json_encode($articleSchema, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
    </script>
    <script type="application/ld+json">
<?php echo json_encode($breadcrumbSchema, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
    </script>
    <?php endif; ?>

    <style>
        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', system-ui, sans-serif;
        }

        body {
            background: #200A24;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            position: relative;
        }

        /* SVG Noise Texture Overlay */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.03;
            z-index: 1;
            pointer-events: none;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 400 400' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E");
        }

        /* Animated Gradient Mesh Background */
        body::after {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            z-index: 0;
            pointer-events: none;
            background:
                radial-gradient(circle at 20% 50%, rgba(255, 75, 54, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(139, 92, 246, 0.12) 0%, transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(255, 107, 80, 0.1) 0%, transparent 50%);
            animation: gradientMesh 20s ease-in-out infinite;
        }

        @keyframes gradientMesh {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(10%, -10%) scale(1.1); }
            66% { transform: translate(-10%, 10%) scale(0.9); }
        }

        body > * {
            position: relative;
            z-index: 2;
        }

        /* Glassmorphism Base */
        .glass-light {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .glass-medium {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(32px);
            -webkit-backdrop-filter: blur(32px);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        /* Smooth Animations */
        .smooth-transition {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* The .header-nav rules were here. Nothing on this page has that class —
           the nav is .aw-nav from css/nav.css — so they styled nothing, and the
           scroll handler that added .scrolled to them threw on every scroll event.
           Both removed. */

        /* Mega Dropdown */
        .mega-dropdown {
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%) translateY(-10px);
            width: 900px;
            max-width: 90vw;
            background: rgba(32, 10, 36, 0.98);
            backdrop-filter: blur(32px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1rem;
            padding: 2rem;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 20px 48px rgba(0, 0, 0, 0.4);
        }

        .nav-item:hover .mega-dropdown {
            opacity: 1;
            visibility: visible;
            transform: translateX(-50%) translateY(0);
        }

        .mega-dropdown-item {
            padding: 1.25rem;
            border-radius: 0.75rem;
            transition: background 0.3s ease;
        }

        .mega-dropdown-item:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        /* Category Badge */
        .category-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            background: linear-gradient(135deg, #FF4B36 0%, #FF6B50 100%);
            color: white;
        }

        /* Back Button */
        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.25rem;
            border-radius: 9999px;
            font-weight: 600;
            font-size: 0.875rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.8);
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .back-button:hover {
            background: rgba(255, 75, 54, 0.1);
            border-color: rgba(255, 75, 54, 0.3);
            color: #FF6B50;
            transform: translateX(-4px);
        }

        /* Article Content Styles */
        .article-content {
            font-size: 1.125rem;
            line-height: 1.9;
            color: rgba(255, 255, 255, 0.85);
        }

        .article-content h2 {
            font-size: 1.75rem;
            font-weight: 700;
            color: white;
            margin: 2.5rem 0 1rem;
            letter-spacing: -0.01em;
        }

        .article-content h3 {
            font-size: 1.375rem;
            font-weight: 700;
            color: white;
            margin: 2rem 0 0.75rem;
            letter-spacing: -0.01em;
        }

        .article-content h4 {
            font-size: 1.125rem;
            font-weight: 700;
            color: white;
            margin: 1.5rem 0 0.5rem;
        }

        .article-content p {
            margin-bottom: 1.5rem;
        }

        .article-content img {
            max-width: 100%;
            height: auto;
            border-radius: 1rem;
            margin: 2rem 0;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .article-content a {
            color: #FF6B50;
            text-decoration: underline;
            text-underline-offset: 2px;
            transition: color 0.3s ease;
        }

        .article-content a:hover {
            color: #FF4B36;
        }

        .article-content ul {
            margin: 1.5rem 0 !important;
            padding-left: 2rem !important;
            list-style-type: disc !important;
            list-style-position: outside !important;
        }

        .article-content ol {
            margin: 1.5rem 0 !important;
            padding-left: 2rem !important;
            list-style-type: decimal !important;
            list-style-position: outside !important;
        }

        .article-content li {
            margin-bottom: 0.75rem !important;
            display: list-item !important;
            list-style: inherit !important;
        }

        .article-content blockquote {
            margin: 2rem 0;
            padding: 1.5rem 2rem;
            border-left: 4px solid #FF4B36;
            background: rgba(255, 75, 54, 0.1);
            border-radius: 0 1rem 1rem 0;
            font-style: italic;
            color: rgba(255, 255, 255, 0.9);
        }

        /*
         * Tables pasted into a CMS article.
         *
         * Nothing here is cosmetic - without the border-width the borders do not
         * render at all, however carefully the editor set them. Tailwind's
         * Preflight opens the compiled stylesheet with
         *
         *     *,:after,:before { box-sizing: border-box; border: 0 solid #e5e7eb }
         *
         * so every element starts at zero width. TinyMCE writes border="1" on the
         * table, but that is a presentational attribute and it loses to any author
         * stylesheet rule, Preflight included. The inline style it writes alongside
         * sets border-style and border-color and never border-width - so the border
         * ends up fully specified, correctly coloured, and nought pixels wide.
         * Confirmed on /article/black-panther-on-the-polling-station: computed
         * border-top-width was 0px on the table and on all 21 cells.
         *
         * Restoring the width on the cells is what makes a collapsed table visible.
         * The colour stays a soft white rather than the editor's #ffffff, which is
         * harsh against #200A24; an article that sets its own colour inline still
         * wins on the table element. !important matches the other .article-content
         * rules, which all have to outrank editor markup.
         */
        .article-content table {
            width: 100% !important;
            margin: 2rem 0 !important;
            border-collapse: collapse !important;
            /* the editor also emits a fixed pixel height, which stops rows from
               growing to fit their text once the padding below applies */
            height: auto !important;
            font-size: 0.9375rem;
        }

        .article-content table th,
        .article-content table td {
            border-width: 1px !important;
            border-style: solid !important;
            border-color: rgba(255, 255, 255, 0.22) !important;
            padding: 0.625rem 0.875rem !important;
            height: auto !important;
            vertical-align: top;
        }

        .article-content table th {
            background: rgba(255, 255, 255, 0.05);
            font-weight: 700;
            color: #fff;
        }

        /* The editor wraps some cell text in <p>, which then collects the 1.5rem
           margin-bottom from .article-content p and leaves a gap under whichever
           cell is tallest in the row - six of them in the CRTA chatbot table
           alone. Cell padding above does that spacing job instead. */
        .article-content table p {
            margin: 0 !important;
        }

        /* A three-column table does not fit a phone. Squeezing it is worse than
           letting it scroll, so the wrapper scrolls and the table keeps a floor. */
        .article-content .aw-table-scroll {
            overflow-x: auto;
            margin: 2rem 0;
            -webkit-overflow-scrolling: touch;
        }

        .article-content .aw-table-scroll table {
            margin: 0 !important;
            min-width: 34rem;
        }

        /* Featured Image */
        .featured-image {
            position: relative;
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.4);
            background: rgba(0, 0, 0, 0.25);
        }

        .featured-image img {
            display: block;
            width: 100%;
            height: auto;
            max-height: 600px;
            object-fit: contain;
        }

        /* --------------------------------------- related articles + CTA --- */

        .related-card {
            display: flex;
            flex-direction: column;
            border-radius: 1rem;
            overflow: hidden;
            text-decoration: none;
        }

        .related-card:hover {
            transform: translateY(-4px);
            border-color: rgba(255, 107, 80, 0.35);
        }

        /* width/height are on the tag for the aspect ratio; the box is fixed so
           three cards of different renditions still line up. */
        .related-card img {
            display: block;
            width: 100%;
            height: 150px;
            object-fit: cover;
        }

        .related-card__body {
            padding: 1.125rem 1.25rem 1.375rem;
        }

        .related-card__cat {
            display: inline-block;
            margin-bottom: 0.5rem;
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #FF6B50;
        }

        .related-card h3 {
            margin: 0;
            color: #FFFFFF;
            font-size: 1rem;
            font-weight: 700;
            line-height: 1.4;
        }

        .article-cta {
            border-radius: 1.5rem;
            padding: clamp(1.75rem, 4vw, 3rem);
        }

        .article-cta__btn {
            display: inline-flex;
            align-items: center;
            gap: 0.625rem;
            padding: 0.875rem 1.75rem;
            border-radius: 0.75rem;
            font-weight: 700;
            color: #FFFFFF;
            text-decoration: none;
            background: linear-gradient(135deg, #FF4B36 0%, #FF6B50 100%);
            box-shadow: 0 4px 12px rgba(255, 75, 54, 0.3);
        }

        .article-cta__btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 75, 54, 0.4);
        }

        /* Mobile Responsive Styles */
        @media (max-width: 768px) {
            .featured-image img {
                max-height: 420px;
            }

            .article-content {
                font-size: 1rem;
                line-height: 1.8;
            }

            .article-content h2 {
                font-size: 1.5rem;
                margin: 2rem 0 0.75rem;
            }

            .article-content h3 {
                font-size: 1.25rem;
                margin: 1.5rem 0 0.5rem;
            }

            .article-content ul, .article-content ol {
                padding-left: 1.5rem !important;
            }

            .article-content blockquote {
                padding: 1rem 1.25rem;
                margin: 1.5rem 0;
            }

            .article-content img {
                margin: 1.5rem 0;
            }
        }

        @media (max-width: 480px) {
            .featured-image img {
                max-height: 320px;
            }

            .article-content {
                font-size: 0.9375rem;
            }

            .article-content h2 {
                font-size: 1.375rem;
            }

            .article-content h3 {
                font-size: 1.125rem;
            }

            .category-badge {
                padding: 0.375rem 0.75rem;
                font-size: 0.65rem;
            }
        }

        /* Reduced Motion */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
    <link rel="stylesheet" href="/css/nav.css">
    <link rel="stylesheet" href="/css/tailwind.min.css">
</head>
<body>

<!-- NAV:START — generated by tools/build-nav.mjs. Do not edit here; edit that file and re-run. -->
        <nav class="aw-nav" aria-label="Main">
            <div class="aw-nav__inner">
                <a class="aw-nav__logo" href="/" aria-label="Appworks home">
                    <img src="https://appworks.mpanel.app/image/cache/original/files/images/appworks-beli-logo.png?crop=true" alt="Appworks" width="749" height="673">
                </a>
                <ul class="aw-nav__list">
                <li class="aw-nav__item">
                    <a class="aw-nav__link" href="/">Home</a>
                </li>
                <li class="aw-nav__item">
                    <a class="aw-nav__link" href="/media.html" aria-expanded="false" aria-controls="aw-dd-media">Media <i class="bi bi-chevron-down aw-nav__caret" aria-hidden="true"></i></a>
                    <div class="aw-dd aw-dd--two-col" id="aw-dd-media" role="group" aria-label="Media">
                        <a class="aw-dd__link" href="/verbavista.html">
                            <span class="aw-dd__label">Mobile apps</span>
                            <span class="aw-dd__note">VerbaVista for publishers</span>
                        </a>
                        <a class="aw-dd__link" href="/cms.html">
                            <span class="aw-dd__label">mPanel CMS</span>
                            <span class="aw-dd__note">Publishing platform</span>
                        </a>
                        <a class="aw-dd__link" href="https://litteraworks.com/" target="_blank" rel="noopener">
                            <span class="aw-dd__label">Litteraworks <i class="bi bi-box-arrow-up-right aw-dd__ext" aria-hidden="true"></i></span>
                            <span class="aw-dd__note">Transcription &amp; subtitles</span>
                        </a>
                        <a class="aw-dd__link" href="https://pchela.app/" target="_blank" rel="noopener">
                            <span class="aw-dd__label">Pchela <i class="bi bi-box-arrow-up-right aw-dd__ext" aria-hidden="true"></i></span>
                            <span class="aw-dd__note">AI asset management</span>
                        </a>
                        <a class="aw-dd__link" href="/monitoring.html#media-puls">
                            <span class="aw-dd__label">Media Puls</span>
                            <span class="aw-dd__note">Media monitoring</span>
                        </a>
                        <span class="aw-dd__soon" aria-disabled="true">
                            <span class="aw-dd__label">Fronisa</span>
                            <span class="aw-dd__note">AI chatbot &amp; SEO</span>
                        </span>
                    </div>
                </li>
                <li class="aw-nav__item">
                    <a class="aw-nav__link" href="/sport.html" aria-expanded="false" aria-controls="aw-dd-sport">Sport <i class="bi bi-chevron-down aw-nav__caret" aria-hidden="true"></i></a>
                    <div class="aw-dd aw-dd--two-col" id="aw-dd-sport" role="group" aria-label="Sport">
                        <a class="aw-dd__link" href="/fanfuel.html">
                            <span class="aw-dd__label">Mobile apps</span>
                            <span class="aw-dd__note">FanFuel for clubs &amp; leagues</span>
                        </a>
                        <a class="aw-dd__link" href="/cms.html">
                            <span class="aw-dd__label">mPanel CMS</span>
                            <span class="aw-dd__note">Publishing platform</span>
                        </a>
                        <a class="aw-dd__link" href="https://litteraworks.com/" target="_blank" rel="noopener">
                            <span class="aw-dd__label">Litteraworks <i class="bi bi-box-arrow-up-right aw-dd__ext" aria-hidden="true"></i></span>
                            <span class="aw-dd__note">Transcription &amp; subtitles</span>
                        </a>
                        <a class="aw-dd__link" href="https://pchela.app/" target="_blank" rel="noopener">
                            <span class="aw-dd__label">Pchela <i class="bi bi-box-arrow-up-right aw-dd__ext" aria-hidden="true"></i></span>
                            <span class="aw-dd__note">AI asset management</span>
                        </a>
                        <a class="aw-dd__link" href="/monitoring.html#sport-puls">
                            <span class="aw-dd__label">Sport Puls</span>
                            <span class="aw-dd__note">Sport monitoring</span>
                        </a>
                        <span class="aw-dd__soon" aria-disabled="true">
                            <span class="aw-dd__label">Fronisa</span>
                            <span class="aw-dd__note">AI chatbot &amp; SEO</span>
                        </span>
                    </div>
                </li>
                <li class="aw-nav__item">
                    <button type="button" class="aw-nav__trigger" aria-expanded="false" aria-controls="aw-dd-products">Products <i class="bi bi-chevron-down aw-nav__caret" aria-hidden="true"></i></button>
                    <div class="aw-dd aw-dd--two-col" id="aw-dd-products" role="group" aria-label="Products">
                        <a class="aw-dd__link" href="/cms.html">
                            <span class="aw-dd__label">mPanel CMS</span>
                            <span class="aw-dd__note">Publishing platform</span>
                        </a>
                        <a class="aw-dd__link" href="/verbavista.html">
                            <span class="aw-dd__label">VerbaVista</span>
                            <span class="aw-dd__note">Publisher apps</span>
                        </a>
                        <a class="aw-dd__link" href="/fanfuel.html">
                            <span class="aw-dd__label">FanFuel</span>
                            <span class="aw-dd__note">Fan engagement apps</span>
                        </a>
                        <a class="aw-dd__link" href="https://litteraworks.com/" target="_blank" rel="noopener">
                            <span class="aw-dd__label">Litteraworks <i class="bi bi-box-arrow-up-right aw-dd__ext" aria-hidden="true"></i></span>
                            <span class="aw-dd__note">Transcription &amp; subtitles</span>
                        </a>
                        <a class="aw-dd__link" href="https://pchela.app/" target="_blank" rel="noopener">
                            <span class="aw-dd__label">Pchela <i class="bi bi-box-arrow-up-right aw-dd__ext" aria-hidden="true"></i></span>
                            <span class="aw-dd__note">AI asset management</span>
                        </a>
                        <a class="aw-dd__link" href="/monitoring.html">
                            <span class="aw-dd__label">Media monitoring</span>
                            <span class="aw-dd__note">Media Puls / Sport Puls</span>
                        </a>
                        <span class="aw-dd__soon" aria-disabled="true">
                            <span class="aw-dd__label">Fronisa</span>
                            <span class="aw-dd__note">AI chatbot &amp; SEO</span>
                        </span>
                    </div>
                </li>
                <li class="aw-nav__item">
                    <a class="aw-nav__link" href="/projects.html">Grant Projects</a>
                </li>
                <li class="aw-nav__item">
                    <a class="aw-nav__link" href="/insights" aria-current="page">Insights</a>
                </li>
                <li class="aw-nav__item aw-nav__item--end">
                    <button type="button" class="aw-nav__trigger" aria-expanded="false" aria-controls="aw-dd-company">Company <i class="bi bi-chevron-down aw-nav__caret" aria-hidden="true"></i></button>
                    <div class="aw-dd" id="aw-dd-company" role="group" aria-label="Company">
                        <a class="aw-dd__link" href="/about.html">
                            <span class="aw-dd__label">About us</span>
                        </a>
                        <a class="aw-dd__link" href="/partners.html">
                            <span class="aw-dd__label">Partners</span>
                        </a>
                        <a class="aw-dd__link" href="/contact.html">
                            <span class="aw-dd__label">Contact</span>
                        </a>
                    </div>
                </li>
                </ul>
                <button type="button" class="aw-nav__burger" aria-expanded="false" aria-controls="aw-panel" aria-label="Open menu">
                    <i class="bi bi-list" aria-hidden="true"></i>
                </button>
            </div>
        </nav>
        <div class="aw-scrim" hidden-until-open></div>
        <div class="aw-panel" id="aw-panel" role="dialog" aria-modal="true" aria-label="Site menu">
            <div class="aw-panel__head">
                <a href="/" aria-label="Appworks home"><img src="https://appworks.mpanel.app/image/cache/original/files/images/appworks-beli-logo.png?crop=true" alt="Appworks" width="749" height="673"></a>
                <button type="button" class="aw-panel__close" aria-label="Close menu">
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </button>
            </div>
            <div class="aw-panel__body">
                <div class="aw-acc">
                    <a class="aw-acc__top" href="/">Home</a>
                </div>
                <div class="aw-acc">
                    <button type="button" class="aw-acc__top" data-acc aria-expanded="false">
                        Media <i class="bi bi-chevron-down aw-nav__caret" aria-hidden="true"></i>
                    </button>
                    <div class="aw-acc__inner">
                        <ul class="aw-acc__list">
                            <li><a href="/media.html">Media overview</a></li>
                            <li><a href="/verbavista.html">Mobile apps</a></li>
                            <li><a href="/cms.html">mPanel CMS</a></li>
                            <li><a href="https://litteraworks.com/" target="_blank" rel="noopener">Litteraworks <i class="bi bi-box-arrow-up-right aw-dd__ext" aria-hidden="true"></i></a></li>
                            <li><a href="https://pchela.app/" target="_blank" rel="noopener">Pchela <i class="bi bi-box-arrow-up-right aw-dd__ext" aria-hidden="true"></i></a></li>
                            <li><a href="/monitoring.html#media-puls">Media Puls</a></li>
                            <li><span class="aw-acc__soon" aria-disabled="true">Fronisa</span></li>
                        </ul>
                    </div>
                </div>
                <div class="aw-acc">
                    <button type="button" class="aw-acc__top" data-acc aria-expanded="false">
                        Sport <i class="bi bi-chevron-down aw-nav__caret" aria-hidden="true"></i>
                    </button>
                    <div class="aw-acc__inner">
                        <ul class="aw-acc__list">
                            <li><a href="/sport.html">Sport overview</a></li>
                            <li><a href="/fanfuel.html">Mobile apps</a></li>
                            <li><a href="/cms.html">mPanel CMS</a></li>
                            <li><a href="https://litteraworks.com/" target="_blank" rel="noopener">Litteraworks <i class="bi bi-box-arrow-up-right aw-dd__ext" aria-hidden="true"></i></a></li>
                            <li><a href="https://pchela.app/" target="_blank" rel="noopener">Pchela <i class="bi bi-box-arrow-up-right aw-dd__ext" aria-hidden="true"></i></a></li>
                            <li><a href="/monitoring.html#sport-puls">Sport Puls</a></li>
                            <li><span class="aw-acc__soon" aria-disabled="true">Fronisa</span></li>
                        </ul>
                    </div>
                </div>
                <div class="aw-acc">
                    <button type="button" class="aw-acc__top" data-acc aria-expanded="false">
                        Products <i class="bi bi-chevron-down aw-nav__caret" aria-hidden="true"></i>
                    </button>
                    <div class="aw-acc__inner">
                        <ul class="aw-acc__list">
                            <li><a href="/cms.html">mPanel CMS</a></li>
                            <li><a href="/verbavista.html">VerbaVista</a></li>
                            <li><a href="/fanfuel.html">FanFuel</a></li>
                            <li><a href="https://litteraworks.com/" target="_blank" rel="noopener">Litteraworks <i class="bi bi-box-arrow-up-right aw-dd__ext" aria-hidden="true"></i></a></li>
                            <li><a href="https://pchela.app/" target="_blank" rel="noopener">Pchela <i class="bi bi-box-arrow-up-right aw-dd__ext" aria-hidden="true"></i></a></li>
                            <li><a href="/monitoring.html">Media monitoring</a></li>
                            <li><span class="aw-acc__soon" aria-disabled="true">Fronisa</span></li>
                        </ul>
                    </div>
                </div>
                <div class="aw-acc">
                    <a class="aw-acc__top" href="/projects.html">Grant Projects</a>
                </div>
                <div class="aw-acc">
                    <a class="aw-acc__top" href="/insights">Insights</a>
                </div>
                <div class="aw-acc">
                    <button type="button" class="aw-acc__top" data-acc aria-expanded="false">
                        Company <i class="bi bi-chevron-down aw-nav__caret" aria-hidden="true"></i>
                    </button>
                    <div class="aw-acc__inner">
                        <ul class="aw-acc__list">
                            <li><a href="/about.html">About us</a></li>
                            <li><a href="/partners.html">Partners</a></li>
                            <li><a href="/contact.html">Contact</a></li>
                        </ul>
                    </div>
                </div>
                <div class="aw-panel__cta">
                    <a href="/contact.html">Let's Talk <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
<!-- NAV:END -->

<!-- Article Header -->
<section class="pt-32 pb-8" style="background: #200A24;">
    <div class="mx-auto px-6 lg:px-8" style="max-width: 900px;">
        <!-- Back Button -->
        <a href="/insights" class="back-button mb-8 inline-flex">
            <i class="bi bi-arrow-left"></i>
            <span>Back to Insights</span>
        </a>

        <?php if ($articleData): ?>
            <!-- Article Meta -->
            <div class="flex flex-wrap items-center gap-4 mb-6">
                <?php
                $displayCategory = '';
                if (isset($articleData['categories'][0]['name'])) {
                    $displayCategory = $articleData['categories'][0]['name'];
                } elseif (isset($articleData['categories'][0]['id'])) {
                    $displayCategory = getCategoryName($articleData['categories'][0]['id']);
                } elseif (isset($articleData['category_id'])) {
                    $displayCategory = getCategoryName($articleData['category_id']);
                }
                ?>
                <?php if ($displayCategory): ?>
                    <span class="category-badge"><?php echo htmlspecialchars($displayCategory); ?></span>
                <?php endif; ?>
                <span class="text-gray-400 text-sm">
                    <?php echo date('F j, Y', strtotime($articleData['created_at'])); ?>
                </span>
            </div>

            <!-- Article Title -->
            <h1 class="text-white font-black text-4xl lg:text-5xl mb-6" style="letter-spacing: -0.02em; line-height: 1.1;">
                <?php echo htmlspecialchars($articleData['title']); ?>
            </h1>

            <!-- Article Intro -->
            <?php if (!empty($articleData['intro'])): ?>
                <p class="text-gray-300 text-xl leading-relaxed" style="opacity: 0.85;">
                    <?php echo htmlspecialchars($articleData['intro']); ?>
                </p>
            <?php endif; ?>
        <?php else: ?>
            <h1 class="text-white font-black text-4xl lg:text-5xl mb-6" style="letter-spacing: -0.02em;">
                Article Not Found
            </h1>
            <p class="text-gray-400 text-xl">
                The requested article could not be found.
            </p>
        <?php endif; ?>
    </div>
</section>

<!-- Featured Image -->
<?php if ($articleData && $pageImage !== 'https://appworks.mpanel.app/image/cache/original/files/images/appworks-logo.png'): ?>
<section class="py-8" style="background: #200A24;">
    <div class="mx-auto px-6 lg:px-8" style="max-width: 1100px;">
        <div class="featured-image">
            <picture>
                <?php if ($heroSmall !== ''): ?>
                <source media="(max-width: 640px)" srcset="<?php echo htmlspecialchars($heroSmall); ?>">
                <?php endif; ?>
                <img src="<?php echo $pageImage; ?>"
                     fetchpriority="high"
                     <?php if ($heroWidth && $heroHeight): ?>width="<?php echo $heroWidth; ?>" height="<?php echo $heroHeight; ?>"<?php endif; ?>
                     alt="<?php echo htmlspecialchars($articleData['title']); ?>"
                     onerror="this.style.display='none'">
            </picture>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Article Content -->
<section class="py-12" style="background: #200A24;">
    <div class="mx-auto px-6 lg:px-8" style="max-width: 900px;">
        <div class="article-content">
            <?php
            if ($articleData) {
                $content = $articleData['body'] ?? $articleData['text'] ?? $articleData['contents'] ?? '';

                if ($content) {
                    // Decode HTML entities (mPanel stores content as HTML-encoded text)
                    $content = html_entity_decode($content, ENT_QUOTES | ENT_HTML5, 'UTF-8');

                    $content = cleanArticleBody($content);

                    // Fix image paths - use original to prevent cropping
                    $content = str_replace('/storage', 'https://appworks.mpanel.app/image/cache/original', $content);

                    echo $content;
                } else {
                    echo '<p class="text-gray-400">Article content is not available.</p>';
                }
            } else {
                echo '<p class="text-gray-400">Sorry, the article you are looking for does not exist or has been removed.</p>';
                echo '<a href="/insights" class="inline-flex items-center gap-2 mt-6 text-vibrant-orange-500 hover:text-vibrant-orange-600 font-semibold smooth-transition">';
                echo '<i class="bi bi-arrow-left"></i>';
                echo '<span>Browse all insights</span>';
                echo '</a>';
            }
            ?>
        </div>

        <?php if ($articleData): ?>
        <!-- Share Section -->
        <div class="mt-16 pt-8 border-t border-white/10">
            <h3 class="text-white font-bold text-lg mb-4">Share this article</h3>
            <div class="flex gap-3">
                <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode($pageUrl); ?>&text=<?php echo urlencode($articleData['title']); ?>"
                   target="_blank"
                   class="flex items-center justify-center w-12 h-12 rounded-xl glass-light hover:bg-vibrant-orange-600/20 text-gray-400 hover:text-vibrant-orange-600 smooth-transition">
                    <i class="bi bi-twitter-x text-xl"></i>
                </a>
                <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode($pageUrl); ?>&title=<?php echo urlencode($articleData['title']); ?>"
                   target="_blank"
                   class="flex items-center justify-center w-12 h-12 rounded-xl glass-light hover:bg-vibrant-orange-600/20 text-gray-400 hover:text-vibrant-orange-600 smooth-transition">
                    <i class="bi bi-linkedin text-xl"></i>
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($pageUrl); ?>"
                   target="_blank"
                   class="flex items-center justify-center w-12 h-12 rounded-xl glass-light hover:bg-vibrant-orange-600/20 text-gray-400 hover:text-vibrant-orange-600 smooth-transition">
                    <i class="bi bi-facebook text-xl"></i>
                </a>
                <button onclick="navigator.clipboard.writeText('<?php echo $pageUrl; ?>'); this.innerHTML='<i class=\'bi bi-check text-xl\'></i>'; setTimeout(() => this.innerHTML='<i class=\'bi bi-link-45deg text-xl\'></i>', 2000);"
                        class="flex items-center justify-center w-12 h-12 rounded-xl glass-light hover:bg-vibrant-orange-600/20 text-gray-400 hover:text-vibrant-orange-600 smooth-transition">
                    <i class="bi bi-link-45deg text-xl"></i>
                </button>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php if ($articleData): ?>
<!-- What to read next / what to do next -->
<section class="pb-20" style="background: #200A24;">
    <div class="mx-auto px-6 lg:px-8" style="max-width: 900px;">

        <?php if ($relatedArticles): ?>
        <div class="mb-16">
            <h2 class="text-white font-black text-2xl lg:text-3xl mb-8" style="letter-spacing: -0.02em;">Keep reading</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <?php foreach ($relatedArticles as $related): ?>
                <?php $thumb = relatedCardImage($related); ?>
                <a href="/article/<?php echo htmlspecialchars($related['slug']); ?>" class="related-card glass-light smooth-transition">
                    <?php if ($thumb): ?>
                    <img src="<?php echo htmlspecialchars($thumb['url']); ?>"
                         alt=""
                         loading="lazy"
                         <?php if ($thumb['width'] && $thumb['height']): ?>width="<?php echo $thumb['width']; ?>" height="<?php echo $thumb['height']; ?>"<?php endif; ?>
                         onerror="this.style.display='none'">
                    <?php endif; ?>
                    <div class="related-card__body">
                        <?php if (!empty($related['categories'][0]['name'])): ?>
                        <span class="related-card__cat"><?php echo htmlspecialchars($related['categories'][0]['name']); ?></span>
                        <?php endif; ?>
                        <h3><?php echo htmlspecialchars($related['title']); ?></h3>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="article-cta glass-light">
            <h2 class="text-white font-black text-2xl lg:text-3xl mb-3" style="letter-spacing: -0.02em;"><?php echo htmlspecialchars($articleCta['title']); ?></h2>
            <p class="text-gray-300 leading-relaxed mb-8" style="opacity: 0.85; max-width: 34rem;"><?php echo htmlspecialchars($articleCta['body']); ?></p>
            <a href="<?php echo htmlspecialchars($articleCta['href']); ?>"
               class="article-cta__btn smooth-transition"
               <?php if (strpos($articleCta['href'], 'http') === 0): ?>target="_blank" rel="noopener"<?php endif; ?>>
                <span><?php echo htmlspecialchars($articleCta['label']); ?></span>
                <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
        </div>

    </div>
</section>
<?php endif; ?>

<!-- Footer -->
<footer class="relative py-20" style="background: rgba(0, 0, 0, 0.3); border-top: 1px solid rgba(255, 255, 255, 0.1);">
    <div class="mx-auto px-6 lg:px-8 mb-12" style="max-width: 1600px;">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
            <!-- Column 1: Logo & Social -->
            <div>
                <img loading="lazy" src="https://appworks.mpanel.app/image/cache/original/files/images/appworks-beli-logo.png?crop=true" alt="Appworks" class="h-16 w-auto mb-4" width="749" height="673">
                <p class="text-gray-400 text-base leading-relaxed mb-6">Creative solutions for innovative partners.</p>
                <div class="flex gap-3">
                    <a href="https://www.linkedin.com/company/appworks-d-o-o/" target="_blank" class="flex items-center justify-center w-10 h-10 rounded-lg smooth-transition glass-light hover:bg-vibrant-orange-600/20 text-gray-400 hover:text-vibrant-orange-600">
                        <i class="bi bi-linkedin text-xl"></i>
                    </a>
                    <a href="https://www.instagram.com/weareappworks/" target="_blank" class="flex items-center justify-center w-10 h-10 rounded-lg smooth-transition glass-light hover:bg-vibrant-orange-600/20 text-gray-400 hover:text-vibrant-orange-600">
                        <i class="bi bi-instagram text-xl"></i>
                    </a>
                    <a href="https://www.youtube.com/channel/UCydhgWA6Kg40T9EFmRVDb9A" target="_blank" class="flex items-center justify-center w-10 h-10 rounded-lg smooth-transition glass-light hover:bg-vibrant-orange-600/20 text-gray-400 hover:text-vibrant-orange-600">
                        <i class="bi bi-youtube text-xl"></i>
                    </a>
                </div>
            </div>

            <!-- Column 2: Company -->
            <div>
                <h4 class="text-white font-bold text-base mb-6" style="letter-spacing: -0.01em;">Company</h4>
                <ul class="space-y-3">
                    <li><a href="/about.html" class="text-gray-400 hover:text-vibrant-orange-600 smooth-transition text-sm">About us</a></li>
                    <li><a href="/insights" class="text-gray-400 hover:text-vibrant-orange-600 smooth-transition text-sm">Insights</a></li>
                    <li><a href="/partners.html" class="text-gray-400 hover:text-vibrant-orange-600 smooth-transition text-sm">Partners</a></li>
                    <li><a href="/contact.html" class="text-gray-400 hover:text-vibrant-orange-600 smooth-transition text-sm">Contact us</a></li>
                </ul>
            </div>

            <!-- Column 3: Solutions -->
            <div>
                <h4 class="text-white font-bold text-base mb-6" style="letter-spacing: -0.01em;">Solutions</h4>
                <ul class="space-y-3">
                    <li><a href="/cms.html" class="text-gray-400 hover:text-vibrant-orange-600 smooth-transition text-sm">CMS</a></li>
                    <li><a href="/media.html" class="text-gray-400 hover:text-vibrant-orange-600 smooth-transition text-sm">Media</a></li>
                    <li><a href="/sport.html" class="text-gray-400 hover:text-vibrant-orange-600 smooth-transition text-sm">Sports</a></li>
                    <li><a href="https://litteraworks.com" class="text-gray-400 hover:text-vibrant-orange-600 smooth-transition text-sm">Litteraworks</a></li>
                    <li><a href="/consultation.html" class="text-gray-400 hover:text-vibrant-orange-600 smooth-transition text-sm">Consultation</a></li>
                    <li><a href="/projects.html" class="text-gray-400 hover:text-vibrant-orange-600 smooth-transition text-sm">Grant Projects</a></li>
                </ul>
            </div>

            <!-- Column 4: Contact -->
            <div>
                <h4 class="text-white font-bold text-base mb-6 flex items-center gap-2" style="letter-spacing: -0.01em;">
                    Contact us
                    <i class="bi bi-arrow-right text-vibrant-orange-600 text-sm"></i>
                </h4>
                <a href="mailto:info@app-works.app" class="text-white font-semibold text-sm hover:text-vibrant-orange-600 smooth-transition">info@app-works.app</a>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="pt-8 border-t border-white/10 text-center">
        <p class="text-gray-500 text-sm">&copy; 2026 Appworks. All rights reserved.</p>
    </div>
</footer>

<!-- Scroll to Top Button -->
<button id="scroll-to-top" class="fixed bottom-8 right-8 w-12 h-12 rounded-full items-center justify-center smooth-transition opacity-0 pointer-events-none" style="background: linear-gradient(135deg, #FF4B36 0%, #FF6B50 100%); box-shadow: 0 4px 12px rgba(255, 75, 54, 0.4); z-index: 999;">
    <i class="bi bi-arrow-up text-white text-xl"></i>
</button>

<script>
/*
 * Give every CMS table a scrollable wrapper.
 *
 * The stylesheet has rules for .aw-table-scroll but the CMS emits a bare
 * <table>, so without this they would never apply. A three-column table cannot
 * fit a phone, and squeezing it until each cell is two words wide is worse than
 * letting it scroll sideways inside its own box.
 *
 * Guarded on parentElement so a re-run cannot double-wrap.
 */
document.querySelectorAll('.article-content table').forEach(function (table) {
    if (table.parentElement && table.parentElement.classList.contains('aw-table-scroll')) return;
    var wrap = document.createElement('div');
    wrap.className = 'aw-table-scroll';
    // tabindex makes the scroll box reachable by keyboard, since it scrolls
    wrap.tabIndex = 0;
    wrap.setAttribute('role', 'region');
    wrap.setAttribute('aria-label', 'Table, scrollable');
    table.parentNode.insertBefore(wrap, table);
    wrap.appendChild(table);
});

// Scroll to top button
const scrollBtn = document.getElementById('scroll-to-top');
window.addEventListener('scroll', function() {
    if (window.scrollY > 500) {
        scrollBtn.style.opacity = '1';
        scrollBtn.style.pointerEvents = 'auto';
        scrollBtn.classList.add('flex');
    } else {
        scrollBtn.style.opacity = '0';
        scrollBtn.style.pointerEvents = 'none';
    }
});

scrollBtn.addEventListener('click', function() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
});
</script>

<script src="/js/nav.js" defer></script>
</body>
</html>
