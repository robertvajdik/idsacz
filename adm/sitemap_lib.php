<?php
// Builds and saves /sitemap.xml. Used by sitemap.php (admin page) and sitemap_cron.php.
require_once __DIR__ . '/newsletter.php'; // SITE_URL

const SITEMAP_FILE = __DIR__ . '/../sitemap.xml';

// page => languages it is really written in. Add new public pages here.
// Left out on purpose: duplicates under a second name (certifikace, reseni-na-miru...),
// old pages that nothing links to (kariera, aboutus...) and past events.
const SITEMAP_PAGES = [
    'index' => ['cs', 'en'],
    'news' => ['cs', 'en'],
    'services' => ['cs', 'en'],
    'bpm-implementation' => ['cs', 'en'],
    'process-optimization' => ['cs', 'en'],
    'process-oriented-implementation' => ['cs', 'en'],
    'enterprise-architecture' => ['cs', 'en'],
    'reference-models' => ['cs', 'en'],
    'risk-management' => ['cs', 'en'],
    'cybersecurity' => ['cs'],
    'gdpr' => ['cs', 'en'],
    'iso-certification' => ['cs', 'en'],
    'development' => ['cs', 'en'],
    'training' => ['cs', 'en'],
    'technical-support' => ['cs', 'en'],
    'procesni-rizeni' => ['cs', 'en'],
    'products' => ['cs', 'en'],
    'ARIS' => ['cs', 'en'],
    'ZOTY' => ['cs', 'en'],
    'DATALINK' => ['cs', 'en'],
    'partners' => ['cs', 'en'],
    'people' => ['cs', 'en'],
    'faq' => ['cs'],
    'carrier' => ['cs'],
    'contact' => ['cs', 'en'],
];

/** Pages whose file exists on this server: page => [language => address]. */
function sitemap_pages(): array
{
    $pages = [];
    foreach (SITEMAP_PAGES as $page => $languages) {
        if (!is_file(__DIR__ . "/../$page.php")) {
            continue;
        }
        foreach ($languages as $lang) {
            $pages[$page][$lang] = SITE_URL . "/$lang/" . ($page === 'index' ? '' : $page);
        }
    }
    return $pages;
}

function sitemap_xml(array $pages, ?string $newsDate): string
{
    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
        . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
    foreach ($pages as $page => $urls) {
        foreach ($urls as $url) {
            $xml .= "  <url>\n    <loc>" . htmlspecialchars($url, ENT_XML1) . "</loc>\n";
            // Only these two change with the news; for other pages we do not know a true date
            if ($newsDate && in_array($page, ['index', 'news'], true)) {
                $xml .= "    <lastmod>$newsDate</lastmod>\n";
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
    $newsDate = $conn->query('SELECT MAX(date) FROM news WHERE date <= CURDATE()')->fetch_row()[0];
    return sitemap_xml(sitemap_pages(), $newsDate);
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
