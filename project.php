<?php
/**
 * One grant project. /project/{slug} rewrites here (.htaccess, dev/router.php).
 * The data is lib/projects.php; the list of all projects is projects.html.
 */

$projects = require __DIR__ . '/lib/projects.php';
$slug     = isset($_GET['slug']) ? (string) $_GET['slug'] : '';

if (!isset($projects[$slug])) {
    http_response_code(404);
    readfile(__DIR__ . '/404.html');
    exit;
}

$p     = $projects[$slug];
$slugs = array_keys($projects);
$i     = array_search($slug, $slugs, true);
$prev  = $i > 0 ? $slugs[$i - 1] : null;
$next  = $i < count($slugs) - 1 ? $slugs[$i + 1] : null;

function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

$url  = 'https://app-works.app/project/' . $slug;
$desc = $p['lead'];
if (mb_strlen($desc) > 155) {
    $desc = rtrim(mb_substr($desc, 0, 154), " ,.;:") . '…';
}
$pageTitle = $p['name'] . ' | Grant Projects | Appworks';

// See the "overview" note in lib/projects.php.
$indexable = !empty($p['overview']);
?>
<!doctype html>
<html class="no-js" lang="en">
    <head>
        <!-- Google Analytics: production-only tag and bot labelling, see the file -->
        <script async src="/js/analytics.js"></script>
        <title><?= e($pageTitle) ?></title>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <meta name="description" content="<?= e($desc) ?>">
<?php if (!$indexable): ?>
        <meta name="robots" content="noindex, follow">
<?php endif; ?>

        <!-- Open Graph -->
        <meta property="og:title" content="<?= e($p['name']) ?> | Appworks">
        <meta property="og:description" content="<?= e($desc) ?>">
        <meta property="og:image" content="https://app-works.app/brand/appworks-logo.png">
        <meta property="og:url" content="<?= e($url) ?>">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Appworks">

        <!-- Twitter Card -->
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="<?= e($p['name']) ?> | Appworks">
        <meta name="twitter:description" content="<?= e($desc) ?>">
        <meta name="twitter:image" content="https://app-works.app/brand/appworks-logo.png">

        <link rel="canonical" href="<?= e($url) ?>">

        <!-- Favicon -->
        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <link rel="preload" href="/fonts/inter-latin-wght.woff2" as="font" type="font/woff2" crossorigin>
        <link rel="stylesheet" href="/css/fonts.css">
        <link rel="stylesheet" href="/css/bootstrap-icons.min.css">

        <style>
            * {
                font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
            }

            html { background: #200A24; }

            body {
                background: linear-gradient(180deg, #241028 0%, #1C0A22 32%, #200A24 64%, #1A0820 100%);
                color: white;
                overflow-x: hidden;
            }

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

            .smooth-transition { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }

            /* --------------------------------------------- page layout --- */

            .pd-back {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                color: rgba(255, 255, 255, 0.6);
                font-size: 0.875rem;
                font-weight: 600;
                text-decoration: none;
                margin-bottom: clamp(1.25rem, 3vh, 2rem);
            }

            .pd-back:hover { color: #FF6B50; }

            /* Two classes: this block sits above product.css, so a single class
               loses to .aw-h1's colour on source order. */
            .pd-hero .pd-name { color: #FF6B50; }

            .pd-layout {
                display: grid;
                grid-template-columns: 1fr;
                gap: clamp(1rem, 2.5vw, 1.75rem);
                align-items: start;
            }

            @media (min-width: 960px) {
                .pd-layout { grid-template-columns: minmax(0, 3fr) minmax(0, 2fr); }
            }

            .pd-panel {
                display: flex;
                flex-direction: column;
                gap: clamp(0.75rem, 2vh, 1rem);
                padding: clamp(1.25rem, 2.5vw, 2rem);
                border-radius: 1.5rem;
                background: rgba(255, 255, 255, 0.04);
                border: 1px solid rgba(255, 255, 255, 0.1);
            }

            .pd-panel p { margin: 0; }

            .pd-label {
                color: rgba(255, 255, 255, 0.5);
                font-size: 0.8125rem;
                font-weight: 700;
                letter-spacing: 0.06em;
                text-transform: uppercase;
                margin: 0;
            }

            .pd-label__aside { text-transform: none; letter-spacing: 0; font-weight: 600; }

            .pd-main {
                display: flex;
                flex-direction: column;
                gap: clamp(1rem, 2.5vw, 1.75rem);
                min-width: 0;
            }

            /* Two classes, as above: .pd-panel alone would set the border back. */
            .pd-panel.pd-panel--role {
                background: rgba(255, 75, 54, 0.06);
                border-color: rgba(255, 107, 80, 0.35);
            }

            @media (min-width: 960px) {
                .pd-panel.pd-aside { position: sticky; top: calc(81px + 1.5rem); }
            }

            .pd-list {
                list-style: none;
                margin: 0;
                padding: 0;
                display: flex;
                flex-direction: column;
                gap: 0.625rem;
            }

            .pd-list li {
                position: relative;
                padding-left: 1.25rem;
                color: rgba(255, 255, 255, 0.78);
                font-size: clamp(0.9375rem, 1.1vw, 1rem);
                line-height: 1.6;
            }

            .pd-list li::before {
                content: "";
                position: absolute;
                left: 0;
                top: 0.65em;
                width: 0.4rem;
                height: 0.4rem;
                border-radius: 50%;
                background: #FF6B50;
            }

            .pd-figures {
                list-style: none;
                margin: 0;
                padding: 0;
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(11rem, 1fr));
                gap: clamp(0.75rem, 2vw, 1.25rem);
            }

            .pd-figures li {
                display: flex;
                flex-direction: column;
                gap: 0.375rem;
                padding: clamp(1rem, 2vw, 1.5rem);
                border-radius: 1.25rem;
                background: rgba(255, 255, 255, 0.04);
                border: 1px solid rgba(255, 255, 255, 0.1);
            }

            .pd-figures__value {
                color: #FF6B50;
                font-size: clamp(1.75rem, 3vw, 2.5rem);
                font-weight: 900;
                letter-spacing: -0.02em;
                line-height: 1.1;
            }

            .pd-figures__label {
                color: rgba(255, 255, 255, 0.72);
                font-size: 0.875rem;
                line-height: 1.45;
            }

            .pd-consortium {
                list-style: none;
                margin: 0;
                padding: 0;
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(15rem, 1fr));
                gap: 0.75rem;
            }

            .pd-consortium li {
                display: flex;
                flex-direction: column;
                gap: 0.25rem;
                padding: 0.875rem 1rem;
                border-radius: 1rem;
                background: rgba(255, 255, 255, 0.03);
                border: 1px solid rgba(255, 255, 255, 0.08);
            }

            .pd-consortium li.is-us {
                background: rgba(255, 75, 54, 0.08);
                border-color: rgba(255, 107, 80, 0.4);
            }

            .pd-consortium__org { color: white; font-weight: 700; font-size: 0.9375rem; line-height: 1.35; }
            .pd-consortium__meta { color: rgba(255, 255, 255, 0.55); font-size: 0.8125rem; }
            .pd-consortium__note { margin: 1rem 0 0; color: rgba(255, 255, 255, 0.68); }

            /* the same definition list and chips as the cards on projects.html */
            .pj-meta {
                display: grid;
                grid-template-columns: 1fr;
                gap: 0.25rem 1rem;
                margin: 0;
            }

            @media (min-width: 480px) {
                .pj-meta { grid-template-columns: auto 1fr; }
            }

            .pj-meta dt {
                color: rgba(255, 255, 255, 0.5);
                font-size: 0.8125rem;
                font-weight: 700;
                letter-spacing: 0.02em;
            }

            .pj-meta dd {
                margin: 0 0 0.375rem;
                color: rgba(255, 255, 255, 0.85);
                font-size: 0.875rem;
                line-height: 1.5;
                overflow-wrap: anywhere;
            }

            @media (min-width: 480px) {
                .pj-meta dd { margin-bottom: 0; }
            }

            .pj-tags {
                display: flex;
                flex-wrap: wrap;
                gap: 0.375rem;
                list-style: none;
                margin: 0;
                padding: 0;
            }

            .pj-tags li {
                padding: 0.125rem 0.5rem;
                border-radius: 0.375rem;
                background: rgba(255, 75, 54, 0.13);
                border: 1px solid rgba(255, 107, 80, 0.38);
                color: rgba(255, 255, 255, 0.82);
                font-size: 0.75rem;
                font-weight: 600;
            }

            .pd-links {
                display: flex;
                flex-wrap: wrap;
                gap: clamp(0.75rem, 2vw, 1.5rem);
                padding-top: clamp(0.5rem, 1.5vh, 0.75rem);
                border-top: 1px solid rgba(255, 255, 255, 0.08);
            }

            /* ------------------------------------------- previous / next --- */

            .pd-pager {
                display: grid;
                grid-template-columns: 1fr;
                gap: clamp(0.75rem, 2vw, 1.25rem);
            }

            @media (min-width: 640px) {
                .pd-pager { grid-template-columns: 1fr 1fr; }
            }

            .pd-pager a {
                display: block;
                padding: clamp(1rem, 2vw, 1.5rem);
                border-radius: 1rem;
                background: rgba(255, 255, 255, 0.03);
                border: 1px solid rgba(255, 255, 255, 0.1);
                text-decoration: none;
                transition: border-color 0.3s ease, transform 0.3s ease;
            }

            .pd-pager a:hover { border-color: rgba(255, 107, 80, 0.4); transform: translateY(-2px); }
            .pd-pager .pd-pager__next { text-align: right; }

            @media (min-width: 640px) {
                .pd-pager .pd-pager__next { grid-column: 2; }
            }

            .pd-pager span { display: block; }

            .pd-pager .pd-pager__dir {
                color: rgba(255, 255, 255, 0.5);
                font-size: 0.75rem;
                font-weight: 700;
                letter-spacing: 0.06em;
                text-transform: uppercase;
            }

            .pd-pager .pd-pager__name {
                color: white;
                font-weight: 700;
                margin-top: 0.25rem;
            }
        </style>
        <link rel="stylesheet" href="/css/nav.css">
        <link rel="stylesheet" href="/css/product.css">
        <link rel="stylesheet" href="/css/tailwind.min.css">

        <script type="application/ld+json">
        <?= json_encode([
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://app-works.app/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Grant Projects', 'item' => 'https://app-works.app/projects.html'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $p['name'], 'item' => $url],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>

        </script>
    </head>
    <body>

<!-- NAV:START — generated by tools/build-nav.mjs. Do not edit here; edit that file and re-run. -->
        <nav class="aw-nav" aria-label="Main">
            <div class="aw-nav__inner">
                <a class="aw-nav__logo" href="/" aria-label="Appworks home">
                    <img src="/brand/appworks-logo-white.png" alt="Appworks" width="749" height="673">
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
                    <a class="aw-nav__link" href="/projects.html" aria-current="page">Grant Projects</a>
                </li>
                <li class="aw-nav__item">
                    <a class="aw-nav__link" href="/insights">Insights</a>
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
                <a href="/" aria-label="Appworks home"><img src="/brand/appworks-logo-white.png" alt="Appworks" width="749" height="673"></a>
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

<main>

    <!-- ============================================== HERO === -->
    <section class="relative pd-hero" style="padding-top: calc(81px + clamp(2rem, 6vh, 4.5rem)); padding-bottom: clamp(2rem, 5vh, 3.5rem); background: transparent;">
        <div class="aw-wrap">
            <a class="pd-back" href="/projects.html#our-projects"><i class="bi bi-arrow-left" aria-hidden="true"></i> All grant projects</a>
            <div><span class="aw-eyebrow"><?= e($p['programme']) ?> &middot; <?= e($p['period']) ?></span></div>
            <h1 class="aw-h1 pd-name" style="margin-top: clamp(1rem, 2.5svh, 1.75rem); margin-bottom: clamp(0.5rem, 1.5svh, 1rem);"><?= e($p['name']) ?></h1>
<?php if ($p['title']): ?>
            <p class="aw-sub" style="margin: 0 0 clamp(1rem, 2.5svh, 1.5rem); max-width: 52rem;"><?= e($p['title']) ?></p>
<?php endif; ?>
            <p class="aw-lede" style="max-width: 52rem; margin: 0;"><?= e($p['lead']) ?></p>
        </div>
    </section>

<?php if ($p['figures']): ?>
    <!-- ========================================= KEY FIGURES === -->
    <section style="padding-bottom: clamp(1.5rem, 4vh, 2.5rem);">
        <div class="aw-wrap">
            <h2 class="pd-label" style="margin-bottom: 0.75rem;">Key figures<?= $p['figures_are_targets'] ? ' <span class="pd-label__aside">(project targets)</span>' : '' ?></h2>
            <ul class="pd-figures">
<?php foreach ($p['figures'] as [$value, $label]): ?>
                <li><span class="pd-figures__value"><?= e($value) ?></span><span class="pd-figures__label"><?= e($label) ?></span></li>
<?php endforeach; ?>
            </ul>
        </div>
    </section>
<?php endif; ?>

    <!-- ============================================ DETAILS === -->
    <section style="padding-bottom: clamp(3rem, 8vh, 6rem);">
        <div class="aw-wrap">
            <div class="pd-layout">

                <div class="pd-main">
<?php if ($p['overview']): ?>
                    <div class="pd-panel">
                        <h2 class="pd-label">About the project</h2>
<?php foreach ($p['overview'] as $para): ?>
                        <p class="aw-body"><?= e($para) ?></p>
<?php endforeach; ?>
                    </div>
<?php endif; ?>

                    <div class="pd-panel pd-panel--role">
                        <h2 class="pd-label">Our role</h2>
                        <p class="aw-h4" style="margin: 0;"><?= e($p['role']) ?></p>
<?php if ($p['contribution']): ?>
                        <p class="aw-body"><?= e($p['contribution']) ?></p>
<?php endif; ?>
                        <ul class="pj-tags" aria-label="Focus areas">
<?php foreach ($p['tags'] as $tag): ?>
                            <li><?= e($tag) ?></li>
<?php endforeach; ?>
                        </ul>
                    </div>

<?php if ($p['deliverables']): ?>
                    <div class="pd-panel">
                        <h2 class="pd-label">What the project delivers</h2>
<?php if (!empty($p['deliverables_intro'])): ?>
                        <p class="aw-body"><?= e($p['deliverables_intro']) ?></p>
<?php endif; ?>
                        <ul class="pd-list">
<?php foreach ($p['deliverables'] as $item): ?>
                            <li><?= e($item) ?></li>
<?php endforeach; ?>
                        </ul>
<?php if (!empty($p['deliverables_outro'])): ?>
                        <p class="aw-body"><?= e($p['deliverables_outro']) ?></p>
<?php endif; ?>
                    </div>
<?php endif; ?>

<?php if ($p['objectives']): ?>
                    <div class="pd-panel">
                        <h2 class="pd-label">Objectives</h2>
                        <ul class="pd-list">
<?php foreach ($p['objectives'] as $item): ?>
                            <li><?= e($item) ?></li>
<?php endforeach; ?>
                        </ul>
                    </div>
<?php endif; ?>

<?php if ($p['audience']): ?>
                    <div class="pd-panel">
                        <h2 class="pd-label">Who it is for</h2>
<?php if (is_array($p['audience'])): ?>
                        <ul class="pd-list">
<?php foreach ($p['audience'] as $item): ?>
                            <li><?= e($item) ?></li>
<?php endforeach; ?>
                        </ul>
<?php else: ?>
                        <p class="aw-body"><?= e($p['audience']) ?></p>
<?php endif; ?>
                    </div>
<?php endif; ?>
                </div>

                <aside class="pd-panel pd-aside" aria-label="Project facts">
                    <h2 class="pd-label">At a glance</h2>
                    <dl class="pj-meta">
                        <dt>Role</dt><dd><?= e($p['role']) ?></dd>
                        <dt>Period</dt><dd><?= e($p['dates'] ?: $p['period']) ?></dd>
                        <dt>Funding body</dt><dd><?= e($p['funding']) ?></dd>
                        <dt>Programme</dt><dd><?= e($p['programme']) ?></dd>
                        <dt>Call</dt><dd><?= e($p['call']) ?></dd>
<?php if ($p['reference']): ?>
                        <dt><?= e($p['ref_label'] ?? 'Project number') ?></dt><dd><?= e($p['reference']) ?></dd>
<?php endif; ?>
                    </dl>
<?php if ($p['links']): ?>
                    <div class="pd-links">
<?php foreach ($p['links'] as $label => $href): ?>
                        <a href="<?= e($href) ?>" target="_blank" rel="noopener" class="aw-link"><?= e($label) ?> <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></a>
<?php endforeach; ?>
                    </div>
<?php endif; ?>
                </aside>

            </div>

<?php if ($p['consortium']): ?>
            <!-- consortium, in the order the partners list it -->
            <div style="margin-top: clamp(2rem, 5vh, 3.5rem);">
                <h2 class="pd-label" style="margin-bottom: 0.75rem;"><?= count($p['consortium']) > 2 ? 'Consortium' : 'Partners' ?></h2>
                <ul class="pd-consortium">
<?php foreach ($p['consortium'] as [$org, $country, $note]): ?>
                    <li<?= stripos($org, 'Appworks') === 0 ? ' class="is-us"' : '' ?>>
                        <span class="pd-consortium__org"><?= e($org) ?></span>
                        <span class="pd-consortium__meta"><?= e($country) ?><?= $note ? ' &middot; ' . e($note) : '' ?></span>
                    </li>
<?php endforeach; ?>
                </ul>
<?php if ($p['consortium_note']): ?>
                <p class="aw-body pd-consortium__note"><?= e($p['consortium_note']) ?></p>
<?php endif; ?>
            </div>
<?php endif; ?>

            <!-- previous / next, in the same chronological order as the list -->
            <nav class="pd-pager" aria-label="More projects" style="margin-top: clamp(2rem, 5vh, 3.5rem);">
<?php if ($prev): ?>
                <a href="/project/<?= e($prev) ?>">
                    <span class="pd-pager__dir"><i class="bi bi-arrow-left" aria-hidden="true"></i> Earlier project</span>
                    <span class="pd-pager__name"><?= e($projects[$prev]['name']) ?></span>
                </a>
<?php endif; ?>
<?php if ($next): ?>
                <a class="pd-pager__next" href="/project/<?= e($next) ?>">
                    <span class="pd-pager__dir">Later project <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
                    <span class="pd-pager__name"><?= e($projects[$next]['name']) ?></span>
                </a>
<?php endif; ?>
            </nav>
        </div>
    </section>

    <!-- =============================================== CTA === -->
    <section class="relative" style="padding-top: clamp(3rem, 8vh, 7rem); padding-bottom: clamp(4rem, 10vh, 8rem); background: transparent;">
        <div class="mx-auto text-center" style="max-width: 900px; padding-left: clamp(1.5rem, 5vw, 6rem); padding-right: clamp(1.5rem, 5vw, 6rem);">
            <h2 class="text-white font-black" style="font-size: clamp(1.875rem, 3.6vw, 3rem); letter-spacing: -0.02em; margin-bottom: clamp(1rem, 2.5vh, 1.5rem);">Building a consortium? Send us the call and the deadline.</h2>
            <p class="mx-auto leading-relaxed" style="font-size: clamp(1rem, 1.3vw, 1.125rem); color: rgba(255, 255, 255, 0.68); max-width: 42rem; margin-bottom: clamp(1.5rem, 4vh, 2.5rem);">We'll tell you quickly whether we're the right technical partner and whether we can commit to the timeline. A fast, honest no is more useful to you than a slow maybe.</p>
            <a href="/contact.html" class="aw-btn"><span>Talk to us</span><i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        </div>
    </section>

</main>

    <!-- Footer -->
    <footer class="relative py-16" style="background: rgba(0, 0, 0, 0.3); border-top: 1px solid rgba(255, 255, 255, 0.1);">
        <div class="mx-auto px-6 lg:px-8" style="max-width: 1600px;">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
                <!-- Column 1: Logo & Tagline -->
                <div>
                    <img loading="lazy" src="/brand/appworks-logo-white.png" alt="Appworks" class="h-16 w-auto mb-4" width="749" height="673">
                    <p class="text-gray-400 text-base leading-relaxed mb-6">Creative solutions for innovative partners.</p>
                    <div class="flex gap-4">
                        <a href="https://www.linkedin.com/company/appworks-d-o-o/" target="_blank" class="w-10 h-10 rounded-lg flex items-center justify-center smooth-transition" style="background: rgba(255, 255, 255, 0.05);" onmouseover="this.style.background='rgba(255, 75, 54, 0.15)';" onmouseout="this.style.background='rgba(255, 255, 255, 0.05)';">
                            <i class="bi bi-linkedin text-xl" style="color: rgba(255, 255, 255, 0.6);"></i>
                        </a>
                        <a href="https://www.instagram.com/weareappworks/" target="_blank" class="w-10 h-10 rounded-lg flex items-center justify-center smooth-transition" style="background: rgba(255, 255, 255, 0.05);" onmouseover="this.style.background='rgba(255, 75, 54, 0.15)';" onmouseout="this.style.background='rgba(255, 255, 255, 0.05)';">
                            <i class="bi bi-instagram text-xl" style="color: rgba(255, 255, 255, 0.6);"></i>
                        </a>
                        <a href="https://www.youtube.com/channel/UCydhgWA6Kg40T9EFmRVDb9A" target="_blank" class="w-10 h-10 rounded-lg flex items-center justify-center smooth-transition" style="background: rgba(255, 255, 255, 0.05);" onmouseover="this.style.background='rgba(255, 75, 54, 0.15)';" onmouseout="this.style.background='rgba(255, 255, 255, 0.05)';">
                            <i class="bi bi-youtube text-xl" style="color: rgba(255, 255, 255, 0.6);"></i>
                        </a>
                    </div>
                </div>

                <!-- Column 2: Company -->
                <div>
                    <h4 class="text-white font-bold text-lg mb-6">Company</h4>
                    <ul class="space-y-3">
                        <li><a href="/about.html" class="text-gray-400 hover:text-orange-500 transition-colors">About us</a></li>
                        <li><a href="/insights" class="text-gray-400 hover:text-orange-500 transition-colors">Insights</a></li>
                        <li><a href="/partners.html" class="text-gray-400 hover:text-orange-500 transition-colors">Partners</a></li>
                        <li><a href="/contact.html" class="text-gray-400 hover:text-orange-500 transition-colors">Contact us</a></li>
                    </ul>
                </div>

                <!-- Column 3: Solutions -->
                <div>
                    <h4 class="text-white font-bold text-lg mb-6">Solutions</h4>
                    <ul class="space-y-3">
                        <li><a href="/cms.html" class="text-gray-400 hover:text-orange-500 transition-colors">CMS</a></li>
                        <li><a href="/media.html" class="text-gray-400 hover:text-orange-500 transition-colors">Media</a></li>
                        <li><a href="/sport.html" class="text-gray-400 hover:text-orange-500 transition-colors">Sports</a></li>
                        <li><a href="https://litteraworks.com" class="text-gray-400 hover:text-orange-500 transition-colors">Litteraworks</a></li>
                        <li><a href="https://pchela.app/" class="text-gray-400 hover:text-orange-500 transition-colors">Pchela</a></li>
                        <li><a href="/consultation.html" class="text-gray-400 hover:text-orange-500 transition-colors">Consultation</a></li>
                        <li><a href="/projects.html" class="text-gray-400 hover:text-orange-500 transition-colors">Grant Projects</a></li>
                    </ul>
                </div>

                <!-- Column 4: Contact -->
                <div>
                    <h4 class="text-white font-bold text-lg mb-6">Contact us</h4>
                    <a href="mailto:info@app-works.app" class="text-gray-400 hover:text-orange-500 transition-colors font-semibold">info@app-works.app</a>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="pt-8 border-t border-white/10 text-center">
                <p class="text-gray-500 text-sm">&copy; 2026 Appworks. All rights reserved.</p>
            </div>
        </div>
    </footer>
<script src="/js/nav.js" defer></script>
</body>
</html>
