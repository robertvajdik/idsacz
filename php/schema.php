<?php
// Information for search engines (https://schema.org). Things are described once, as arrays,
// and written in three formats: JSON-LD (schema_json), Microdata and RDFa (schema_html).

const SCHEMA_COMPANY_ID = SITE_URL . '/cs/services';

function schema_company(array $details = []): array
{
    return [
        '@type' => 'Organization',
        '@id' => SCHEMA_COMPANY_ID,
        'name' => contact('company'),
        'url' => SITE_URL . '/',
        'logo' => SITE_URL . '/images/logo.svg',
    ] + $details;
}

function schema_article(array $article, string $lang): array
{
    return [
        '@type' => 'NewsArticle',
        'headline' => $article['message_title' . NEWS_COLUMNS[$lang]],
        'description' => news_summary($article, $lang, 160),
        'image' => news_image($article),
        'datePublished' => $article['date'],
        'inLanguage' => $lang,
        'mainEntityOfPage' => news_url($article, $lang),
        'author' => schema_company(),
        'publisher' => schema_company(),
    ];
}

/** The homepage. $lang: texts of the language, $news: the articles it shows. */
function schema_home(array $lang, array $news): array
{
    $language = $lang['HTML_LANG'];
    $url = SHORT_URLS ? SITE_URL . ($language === 'en' ? '/en/' : '/') : seo_url('index', $language);

    $services = [];
    foreach ([1, 2, 3, 4] as $i) {
        $page = $lang["HOMEPAGE_CHOISE{$i}_LINK_MORE"];
        $services[] = [
            '@type' => 'Service',
            'name' => $lang["HOMEPAGE_CHOISE{$i}_HEADER"],
            'description' => $lang["HOMEPAGE_CHOISE{$i}_TEXT"],
            'url' => seo_url(SEO_DUPLICATES[$page] ?? $page, $language),
            'provider' => schema_company(),
        ];
    }

    return [
        '@type' => 'WebPage',
        '@id' => "$url#webpage",
        'url' => $url,
        'name' => $lang['TITLE_HOME'],
        'headline' => $lang['TITLE_SLOGAN'],
        'inLanguage' => $language,
        'isPartOf' => [
            '@type' => 'WebSite',
            '@id' => "$url#website",
            'url' => $url,
            'name' => 'IDS Advisory',
            'inLanguage' => $language,
            'publisher' => schema_company(),
        ],
        'about' => schema_company([
            'telephone' => str_replace(' ', '', contact('phone')),
            'vatID' => contact('vat_id'),
            'taxID' => contact('company_id'),
            'duns' => contact('duns'),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => contact_join(', ', contact('street'), contact('district')),
                'postalCode' => contact('zip'),
                'addressLocality' => contact('city'),
                'addressCountry' => 'CZ',
            ],
            'sameAs' => ['https://www.idsa.eu/', 'https://ariscommunity.com/partners/ids-advisory'],
        ]),
        'mentions' => $services,
        'hasPart' => array_map(fn($article) => schema_article($article, $language), $news),
    ];
}

/** Plain texts without formatting. Empty values are left out. */
function schema_clean(array $thing): array
{
    foreach ($thing as $key => $value) {
        if (is_array($value)) {
            $thing[$key] = schema_clean($value);
        } else {
            // A line break must not join two words
            $value = strip_tags(preg_replace('~<\s*/?\s*(br|p|div|li)\b[^>]*>~i', ' ', $value));
            $thing[$key] = trim(preg_replace('/[\s\x{00A0}]+/u', ' ', html_entity_decode($value, ENT_QUOTES, 'UTF-8')));
        }
    }
    return array_filter($thing, fn($value) => $value !== '' && $value !== []);
}

/** JSON-LD for <head>. */
function schema_json(array $thing): string
{
    // JSON_HEX_TAG: a text with </script> cannot end the script
    return '<script type="application/ld+json">'
        . json_encode(['@context' => 'https://schema.org'] + schema_clean($thing), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG)
        . "</script>\n";
}

/** Microdata (item...) and RDFa (vocab, typeof, property, resource) for <body>. Visitors see nothing. */
function schema_html(array $thing): string
{
    return '<div vocab="https://schema.org/"' . schema_html_thing(schema_clean($thing)) . "</div>\n";
}

/** Attributes and content of one thing, without the beginning and end of its element. */
function schema_html_thing(array $thing): string
{
    $e = fn(string $text) => htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    $html = " itemscope itemtype=\"https://schema.org/{$thing['@type']}\" typeof=\"{$thing['@type']}\"";
    if (isset($thing['@id'])) {
        $html .= ' itemid="' . $e($thing['@id']) . '" resource="' . $e($thing['@id']) . '"';
    }
    $html .= '>';
    unset($thing['@type'], $thing['@id']);

    foreach ($thing as $property => $values) {
        $name = "itemprop=\"$property\" property=\"$property\"";
        foreach (is_array($values) && array_is_list($values) ? $values : [$values] as $value) {
            if (is_array($value)) {
                $html .= "<div $name" . schema_html_thing($value) . '</div>';
            } elseif (preg_match('~^https?://\S+$~i', $value)) {
                $html .= "<link $name href=\"" . $e($value) . '">';
            } else {
                $html .= "<meta $name content=\"" . $e($value) . '">';
            }
        }
    }
    return $html;
}
