<?php
// Titles, descriptions and other information for search engines. Loaded by php/common.php.
// The texts come from the database (admin page SEO); without it the built-in ones are used.

require_once __DIR__ . '/db.php';

// Any other address, such as the test website, asks search engines to stay away
const SEO_LIVE_HOSTS = ['www.idsa.cz', 'idsa.cz', 'www.idsa.eu', 'idsa.eu'];

define('SITE_URL', site_address((string)((require __DIR__ . '/config.php')['site_url'] ?? '')));
// Folder of the website, for example /novy, or empty. Put it before links such as /people.php
define('SITE_PATH', rtrim((string)parse_url(SITE_URL, PHP_URL_PATH), '/'));
// Only the live website has the short addresses such as /cs/services
define('SHORT_URLS', SITE_URL === 'https://www.idsa.cz');

// Second addresses of the same content: old page => the page search engines should show
const SEO_DUPLICATES = [
    'procesni-rizeni' => 'bpm-implementation',
    'optimalizace-procesu' => 'process-optimization',
    'procesni-implementace' => 'process-oriented-implementation',
    'podnikova-architektura' => 'enterprise-architecture',
    'referenci-modely' => 'reference-models',
    'certifikace' => 'iso-certification',
    'reseni-na-miru' => 'development',
    'skoleni' => 'training',
    'technicka-podpora' => 'technical-support',
];

const SEO_SETTINGS = [
    'share_image' => '/images/idsa_logo.png',
    'google_verification' => '7tv9Fl7uGDHG6WZdu3twPsQGq9sFeby9JRJ7QZ9Cyjo',
    'bing_verification' => '9CC95E1FCCD47D2A48204AE5CE443003',
    'google_analytics_id' => 'G-HDV6SNMBWJ',
    'google_ads_id' => 'AW-969277407',
];

/**
 * Address of the website without / at the end: site_url from config.php. The live website itself always uses
 * https://www.idsa.cz, but a copy in a folder of it (https://idsa.cz/novy) uses its own address.
 */
function site_address(string $configured): string
{
    $configured = rtrim(trim($configured), '/');
    $configuredHost = strtolower((string)parse_url($configured, PHP_URL_HOST));
    $folder = (string)parse_url($configured, PHP_URL_PATH);
    // Without a host name (cron) it is the live website too
    $onLiveHost = seo_live_host() || empty($_SERVER['HTTP_HOST']);
    if ($configured === '' || ($onLiveHost && !(in_array($configuredHost, SEO_LIVE_HOSTS, true) && $folder !== ''))) {
        return 'https://www.idsa.cz';
    }
    return $configured;
}

/** page => language => [title, description] */
function seo_defaults(): array
{
    static $defaults;
    return $defaults ??= require __DIR__ . '/seo_defaults.php';
}

/** What was saved in the admin. Throws mysqli_sql_exception when the tables are missing. */
function seo_read(mysqli $conn): array
{
    $saved = ['pages' => [], 'settings' => []];
    foreach ($conn->query('SELECT page, lang, title, description, hidden FROM seo_pages') as $row) {
        $saved['pages'][$row['page']][$row['lang']] = $row;
    }
    foreach ($conn->query('SELECT name, value FROM seo_settings') as $row) {
        $saved['settings'][$row['name']] = $row['value'];
    }
    return $saved;
}

/** Same as seo_read(), but a database problem never breaks a public page. */
function seo_saved(): array
{
    static $saved;
    if ($saved === null) {
        try {
            $saved = seo_read(site_db());
        } catch (Throwable $e) {
            error_log('SEO texts not loaded, using the built-in ones: ' . $e->getMessage());
            $saved = ['pages' => [], 'settings' => []];
        }
    }
    return $saved;
}

/** Texts of one page in one language, or null when the page does not exist in it. */
function seo_texts(array $saved, string $page, string $lang): ?array
{
    $default = seo_defaults()[$page][$lang] ?? null;
    if (!$default) {
        return null;
    }
    $row = $saved['pages'][$page][$lang] ?? [];
    return [
        'title' => ($row['title'] ?? '') !== '' ? $row['title'] : $default[0],
        'description' => ($row['description'] ?? '') !== '' ? $row['description'] : $default[1],
        'hidden' => !empty($row['hidden']),
    ];
}

function seo_setting(array $saved, string $name): string
{
    return $saved['settings'][$name] ?? SEO_SETTINGS[$name];
}

/** Google Analytics and Google Ads for <head>. An empty ID in the admin switches that one off. */
function analytics_head(): string
{
    $saved = seo_saved();
    $ids = array_values(array_filter([seo_setting($saved, 'google_analytics_id'), seo_setting($saved, 'google_ads_id')]));
    // gtag() is always defined, because buttons on the pages call it
    $lines = ['<script>', 'window.dataLayer = window.dataLayer || [];', 'function gtag(){dataLayer.push(arguments);}'];
    if ($ids) {
        array_unshift($lines, '<script async src="https://www.googletagmanager.com/gtag/js?id=' . rawurlencode($ids[0]) . '"></script>');
        $lines[] = "gtag('js', new Date());";
        foreach ($ids as $id) {
            $lines[] = "gtag('config', " . json_encode($id, JSON_HEX_TAG) . ');';
        }
    }
    $lines[] = '</script>';
    return '    ' . implode("\n    ", $lines) . "\n";
}

function seo_url(string $page, string $lang): string
{
    return SITE_URL . (SHORT_URLS ? "/$lang/" . ($page === 'index' ? '' : $page) : '/' . (page_file($page) ?: "$page.php") . "?lang=$lang");
}

/** File of a page, or an empty string. Some upload programs change file names to lower case. */
function page_file(string $page): string
{
    foreach ([$page, strtolower($page)] as $name) {
        if (is_file(__DIR__ . "/../$name.php")) {
            return "$name.php";
        }
    }
    return '';
}

/** Makes the links to www.idsa.cz written in the pages, texts and news lead to SITE_URL. Used outside the live website. */
function site_links(string $html): string
{
    $current = ($GLOBALS['lang']['HTML_LANG'] ?? 'cs') === 'en' ? 'en' : 'cs';
    $address = function (string $path, string $lang) {
        if (preg_match('~^/?(?:(cs|en)(?:/|$))?([\w-]*)(?:\.php|\.html)?(?:\?([^#]*))?(#.*)?$~', $path, $m)
            && ($file = page_file($m[2] ?: 'index'))) {
            $query = $m[3] ?? '';
            $query = str_contains($query, 'lang=') ? $query : 'lang=' . ($m[1] ?: $lang) . ($query !== '' ? "&amp;$query" : '');
            return SITE_URL . "/$file?$query" . ($m[4] ?? '');
        }
        return is_file(__DIR__ . '/..' . rawurldecode($path)) ? SITE_URL . $path : '';
    };
    // The filter buttons (faq_filter, filter) are skipped, their href is the name of a group and not an address
    return preg_replace_callback('~<div id="(?:faq_)?filter".*?</ul>(*SKIP)(*FAIL)|<[a-z][^>]*>~is', function ($tag) use ($address, $current) {
        $tag = preg_replace_callback(
            '~https?://(?:www\.)?idsa\.(cz|eu)(?![\w.-])(/[^\s"\'<>&]*)?~i',
            fn($m) => strpos($m[0] . '/', SITE_URL . '/') === 0 ? $m[0] : ($address($m[2] ?? '/', $m[1] === 'eu' ? 'en' : 'cs') ?: $m[0]), // files that are not here, such as /download, stay on www.idsa.cz
            $tag[0]
        );
        if (SITE_PATH !== '') {
            // Links such as src="/images/photo.jpg" start in the folder of the website
            $tag = preg_replace('~(\s(?:href|src|action)=["\'])/(?!/|' . preg_quote(ltrim(SITE_PATH, '/'), '~') . '(?:/|["\']))~i', '$1' . SITE_PATH . '/', $tag);
        }
        // Links such as href="cybersecurity", which need the short addresses too
        return preg_replace_callback(
            '~(\shref=")([a-z][\w-]*(?:\.html)?(?:#[^"]*)?)(?=")~i',
            fn($m) => $m[1] . ($address('/' . $m[2], $current) ?: $m[2]),
            $tag
        );
    }, $html) ?? $html;
}

// ---------- News articles: /cs/article?id=19-title-of-the-article ----------

const NEWS_COLUMNS = ['cs' => '_CZ', 'en' => '_EN'];

/** Text for an address: lower case, no accents, words joined with "-". */
function seo_slug(string $text): string
{
    $text = strtr(mb_strtolower($text, 'UTF-8'), [
        'á' => 'a', 'ä' => 'a', 'č' => 'c', 'ď' => 'd', 'é' => 'e', 'ě' => 'e', 'ë' => 'e', 'í' => 'i',
        'ĺ' => 'l', 'ľ' => 'l', 'ň' => 'n', 'ó' => 'o', 'ô' => 'o', 'ö' => 'o', 'ř' => 'r', 'ŕ' => 'r',
        'š' => 's', 'ť' => 't', 'ú' => 'u', 'ů' => 'u', 'ü' => 'u', 'ý' => 'y', 'ž' => 'z', '’' => '', "'" => '',
    ]);
    return trim(preg_replace('/[^a-z0-9]+/', '-', $text), '-');
}

/** Address part of an article. Only the number matters, so old links work after the title changes. */
function news_slug(array $article, string $lang): string
{
    $slug = seo_slug($article['message_title' . NEWS_COLUMNS[$lang]]);
    if (strlen($slug) > 70) {
        $slug = preg_replace('/-[^-]*$/', '', substr($slug, 0, 71));
    }
    return rtrim((int)$article['id'] . '-' . $slug, '-');
}

/** Address for search engines, e-mails and the sitemap. */
function news_url(array $article, string $lang): string
{
    return SITE_URL . (SHORT_URLS ? "/$lang/article?" : "/article.php?lang=$lang&") . 'id=' . news_slug($article, $lang);
}

/** Link on the page itself. The test website does not have the short /cs/ and /en/ addresses. */
function news_link(array $article, string $lang): string
{
    return seo_is_live() ? news_url($article, $lang) : SITE_PATH . "/article.php?lang=$lang&id=" . news_slug($article, $lang);
}

/** Languages the article is written in: language => address. */
function news_urls(array $article): array
{
    $urls = [];
    foreach (NEWS_COLUMNS as $lang => $suffix) {
        if (trim((string)$article["message_title$suffix"]) !== '') {
            $urls[$lang] = news_url($article, $lang);
        }
    }
    return $urls;
}

/** The short text without formatting, or the beginning of the long one. */
function news_summary(array $article, string $lang, int $length = 300): string
{
    $suffix = NEWS_COLUMNS[$lang];
    $text = trim((string)$article["message_short$suffix"]) ?: (string)$article["message_long$suffix"];
    $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($text), ENT_QUOTES, 'UTF-8')));
    if (mb_strlen($text) > $length) {
        $text = preg_replace('/[\s,.;:–-]+\S*$/u', '', mb_substr($text, 0, $length)) . '…';
    }
    return $text;
}

/** Description of the shown article for seo_head(). Set by article.php. */
function seo_article(?array $article = null): ?array
{
    static $current;
    return $current = $article ?? $current;
}

/** Link to the page about personal data. */
function privacy_link(string $lang): string
{
    return seo_is_live() ? seo_url('privacy', $lang) : SITE_PATH . "/privacy.php?lang=$lang";
}

/** The real website, not a test address or a copy in a folder. Others are hidden from search engines. */
function seo_is_live(): bool
{
    return SHORT_URLS && seo_live_host();
}

function seo_live_host(): bool
{
    return in_array(strtolower(explode(':', $_SERVER['HTTP_HOST'] ?? '')[0]), SEO_LIVE_HOSTS, true);
}

function news_image(array $article): string
{
    $path = trim((string)$article['image_path']);
    return $path === '' || preg_match('~^https?://~i', $path) ? $path : SITE_URL . '/' . ltrim($path, '/');
}

/** [page, language] being shown, with old addresses and missing translations resolved. */
function seo_current(): array
{
    $page = basename($_SERVER['SCRIPT_NAME'] ?? '', '.php');
    $page = SEO_DUPLICATES[$page] ?? $page;
    $lang = $GLOBALS['lang']['HTML_LANG'] ?? 'cs';
    return [$page, isset(seo_defaults()[$page][$lang]) ? $lang : 'cs'];
}

/** Text for <title>, already escaped. $fallback is used on pages without SEO texts. */
function seo_title(string $fallback): string
{
    $texts = seo_article() ?? seo_texts(seo_saved(), ...seo_current());
    return htmlspecialchars($texts['title'] ?? $fallback, ENT_QUOTES, 'UTF-8', false);
}

/** Languages in which search engines may show a page: language => address. */
function seo_urls(array $saved, string $page): array
{
    $urls = [];
    foreach (array_keys(seo_defaults()[$page] ?? []) as $lang) {
        if (!seo_texts($saved, $page, $lang)['hidden']) {
            $urls[$lang] = seo_url($page, $lang);
        }
    }
    return $urls;
}

/** Tags for <head>. */
function seo_head(string $fallbackDescription): string
{
    $e = fn(string $text) => htmlspecialchars($text, ENT_QUOTES, 'UTF-8', false);
    $saved = seo_saved();
    $article = seo_article();
    [$page, $lang] = seo_current();
    $texts = $article ?? seo_texts($saved, $page, $lang);
    $hidden = !seo_is_live() || !empty($texts['hidden']);

    $meta = [
        'description' => $texts['description'] ?? $fallbackDescription,
        'robots' => $hidden ? 'noindex,follow' : 'index,follow,max-image-preview:large',
        'google-site-verification' => seo_setting($saved, 'google_verification'),
        'msvalidate.01' => seo_setting($saved, 'bing_verification'),
    ];
    $links = '';

    // Not for a missing article and pages without SEO texts
    if ($texts && (!$article || isset($article['urls']))) {
        $lang = $article['lang'] ?? $lang;
        $urls = $article['urls'] ?? seo_urls($saved, $page);
        $url = $urls[$lang] ?? seo_url($page, $lang);
        if (!$hidden) {
            $links .= "    <link rel=\"canonical\" href=\"$url\">\n";
            if (count($urls) > 1) {
                foreach ($urls + ['x-default' => $urls['cs']] as $language => $alternate) {
                    $links .= "    <link rel=\"alternate\" hreflang=\"$language\" href=\"$alternate\">\n";
                }
            }
        }
        $image = seo_setting($saved, 'share_image');
        $meta += [
            'og:type' => $article ? 'article' : 'website',
            'og:site_name' => 'IDS Advisory',
            'og:locale' => $lang === 'en' ? 'en_US' : 'cs_CZ',
            'og:title' => $texts['title'],
            'og:description' => $texts['description'],
            'og:url' => $url,
            'og:image' => ($article['image'] ?? '') ?: ($image !== '' ? SITE_URL . $image : ''),
            'twitter:card' => 'summary',
        ];
    }

    $html = '';
    foreach (array_filter($meta, fn($content) => $content !== '') as $name => $content) {
        $attribute = str_starts_with($name, 'og:') ? 'property' : 'name';
        $html .= "    <meta $attribute=\"$name\" content=\"" . $e($content) . "\">\n";
    }
    return $html . $links;
}
