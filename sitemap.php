<?php
require_once __DIR__ . '/lib/cms.php';

header('Content-Type: application/xml; charset=utf-8');
header('Cache-Control: public, max-age=3600');

$baseUrl = 'https://app-works.app';

/**
 * When a static page last changed, as Y-m-d, from the files it is built from.
 *
 * git writes a file on pull only when its content changed, so a file's mtime is
 * the deploy that last changed it. A fresh clone resets every mtime to the clone
 * date, which costs nothing worse than Google recrawling everything once.
 *
 * Without a lastmod, Google has no signal that a page changed. The product pages
 * sat in Google's index as "noindex" for 3.5 months after the tag came off,
 * because nothing told it to look again (docs/TRAFFIC-ANALYSIS-2026-12-07.md).
 */
function appworks_lastmod(array $files): string
{
    $newest = 0;
    foreach ($files as $file) {
        $newest = max($newest, (int) @filemtime(__DIR__ . '/' . $file));
    }
    return $newest ? date('Y-m-d', $newest) : '';
}

// Static pages with priorities
$staticPages = [
    ['loc' => '/',                   'files' => ['home.html'], 'changefreq' => 'weekly',  'priority' => '1.0'],
    ['loc' => '/cms.html',           'files' => ['cms.html'], 'changefreq' => 'monthly', 'priority' => '0.9'],
    ['loc' => '/media.html',         'files' => ['media.html'], 'changefreq' => 'monthly', 'priority' => '0.9'],
    ['loc' => '/sport.html',         'files' => ['sport.html'], 'changefreq' => 'monthly', 'priority' => '0.9'],
    // The three product pages. Each carried a noindex while its copy was still
    // provisional; all of those blockers are gone, so they are indexable now and
    // belong here. They are the pages meant to rank for the product-level
    // queries - a fan engagement app, a publisher app platform, media monitoring
    // - which no hub page can win on their behalf.
    ['loc' => '/verbavista.html',    'files' => ['verbavista.html'], 'changefreq' => 'monthly', 'priority' => '0.9'],
    ['loc' => '/fanfuel.html',       'files' => ['fanfuel.html'], 'changefreq' => 'monthly', 'priority' => '0.9'],
    ['loc' => '/monitoring.html',    'files' => ['monitoring.html'], 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['loc' => '/consultation.html',  'files' => ['consultation.html'], 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['loc' => '/insights',            'files' => ['articles.php'], 'changefreq' => 'weekly',  'priority' => '0.8'],
    ['loc' => '/partners.html',      'files' => ['partners.html'], 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/projects.html',      'files' => ['projects.html'], 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/about.html',         'files' => ['about.html'], 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => '/contact.html',       'files' => ['contact.html'], 'changefreq' => 'monthly', 'priority' => '0.6'],
    // Deliberately absent: the live page carries a noindex robots meta, so
    // listing it here asks Google to crawl a URL we then tell it to drop.
    // Re-add it the moment that noindex is lifted.
    //   fronisa.html      - 87 words, a genuine stub; the nav marks it "soon"
    //                       and its links deliberately go nowhere
];

// Fetch articles from CMS API
$hiddenSlugs = ['litteraworks-com'];
$articles = array_filter(appworks_cms_articles(0, 100), function ($article) use ($hiddenSlugs) {
    if (empty($article['slug'])) {
        return false;
    }
    foreach ($article['categories'] ?? [] as $cat) {
        if (in_array($cat['slug'] ?? '', $hiddenSlugs)) {
            return false;
        }
    }
    return true;
});

$modified = appworks_cms_modified_dates(array_column($articles, 'slug'));

// Project pages are listed only once they have their long description; until
// then they carry a noindex (see the "overview" note in lib/projects.php).
foreach (require __DIR__ . '/lib/projects.php' as $projectSlug => $project) {
    if (!empty($project['overview'])) {
        $staticPages[] = ['loc' => '/project/' . $projectSlug, 'files' => ['project.php', 'lib/projects.php'], 'changefreq' => 'monthly', 'priority' => '0.6'];
    }
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php
foreach ($staticPages as $page):
    $lastmod = appworks_lastmod($page['files'] ?? []);
    // /insights lists the articles, so it also changes whenever one does.
    if ($page['loc'] === '/insights' && $modified) {
        $lastmod = max($lastmod, date('Y-m-d', max(array_map('strtotime', $modified))));
    }
?>
  <url>
    <loc><?php echo $baseUrl . $page['loc']; ?></loc>
<?php if ($lastmod): ?>
    <lastmod><?php echo $lastmod; ?></lastmod>
<?php endif; ?>
    <changefreq><?php echo $page['changefreq']; ?></changefreq>
    <priority><?php echo $page['priority']; ?></priority>
  </url>
<?php endforeach; ?>
<?php
foreach ($articles as $article):
    $slug = $article['slug'];
    $lastmod = isset($modified[$slug]) ? date('Y-m-d', strtotime($modified[$slug])) : '';
?>
  <url>
    <loc><?php echo $baseUrl . '/article/' . htmlspecialchars($slug); ?></loc>
<?php if ($lastmod): ?>
    <lastmod><?php echo $lastmod; ?></lastmod>
<?php endif; ?>
    <changefreq>monthly</changefreq>
    <priority>0.6</priority>
  </url>
<?php endforeach; ?>
</urlset>
