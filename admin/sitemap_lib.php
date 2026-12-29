<?php
// Builds and saves /sitemap.xml. Used by sitemap.php (admin page) and sitemap_cron.php.
require_once __DIR__ . '/../php/seo.php';
require_once __DIR__ . '/../php/career.php';

const SITEMAP_FILE = __DIR__ . '/../sitemap.xml';

/**
 * Pages whose file exists on this server: page => [language => address].
 * The list of pages is in php/seo_defaults.php. Pages hidden in the admin (SEO, Settings) are left out,
 * and so are old pages that nothing links to and second addresses of the same content.
 */
function sitemap_pages(): array
{
    $pages = [];
    foreach (seo_defaults() as $page => $languages) {
        if (!is_file(__DIR__ . "/../$page.php") || ($page === 'carrier' && !career_visible())) {
            continue;
        }
        foreach (array_keys($languages) as $lang) {
            if (!seo_texts(seo_saved(), $page, $lang)['hidden']) {
                $pages[$page][$lang] = seo_url($page, $lang);
            }
        }
    }
    return $pages;
}

/** Every article is a page too: 'article 19' => [language => address]. */
function sitemap_articles(array $articles): array
{
    $pages = [];
    foreach ($articles as $article) {
        $pages['article ' . $article['id']] = news_urls($article);
    }
    return $pages;
}

/** $dates: page => date of the last change */
function sitemap_xml(array $pages, array $dates): string
{
    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
        . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
    foreach ($pages as $page => $urls) {
        foreach ($urls as $url) {
            $xml .= "  <url>\n    <loc>" . htmlspecialchars($url, ENT_XML1) . "</loc>\n";
            if (!empty($dates[$page])) {
                $xml .= "    <lastmod>{$dates[$page]}</lastmod>\n";
            }
            if (count($urls) > 1) {
                foreach ($urls + ['x-default' => $urls['cs']] as $lang => $alternate) {
                    $xml .= "    <xhtml:link rel=\"alternate\" hreflang=\"$lang\" href=\"" . htmlspecialchars($alternate, ENT_XML1) . "\"/>\n";
                }
            }
            $xml .= "  </url>\n";
        }
    }
    return $xml . "</urlset>\n";
}

function current_sitemap_xml(mysqli $conn): string
{
    $articles = $conn->query('SELECT * FROM news WHERE date <= CURDATE() ORDER BY date DESC, id DESC')->fetch_all(MYSQLI_ASSOC);
    // Only these change with the news; for other pages we do not know a true date
    $dates = ['index' => $articles[0]['date'] ?? '', 'news' => $articles[0]['date'] ?? ''];
    foreach ($articles as $article) {
        $dates['article ' . $article['id']] = $article['date'];
    }
    return sitemap_xml(sitemap_pages() + sitemap_articles($articles), $dates);
}

function save_sitemap(string $xml): bool
{
    if (@file_put_contents(SITEMAP_FILE, $xml, LOCK_EX) === false) {
        return false;
    }
    // Keep the compressed copy in step, if the website has one
    if (is_file(SITEMAP_FILE . '.gz') && function_exists('gzencode')) {
        @file_put_contents(SITEMAP_FILE . '.gz', gzencode($xml), LOCK_EX);
    }
    return true;
}
