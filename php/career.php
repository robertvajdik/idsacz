<?php
// Career page (carrier.php). Shown or hidden in the admin (Settings), saved in the table seo_settings.
// Loaded by php/common.php.

const CAREER_EMAIL = 'kariera@idsa.cz';
// The page and the older job offers
const CAREER_PAGES = ['carrier', 'kariera', 'kariera_backend', 'kariera_frontend', 'kariera_fullstack'];

/** Visible until it is switched off. $saved: result of seo_read(), by default the one for public pages. */
function career_visible(?array $saved = null): bool
{
    return (($saved ?? seo_saved())['settings']['career_visible'] ?? '1') === '1';
}

/** While the career is hidden, its pages lead to the page People. */
function career_guard(): void
{
    if (!in_array(basename($_SERVER['SCRIPT_NAME'] ?? '', '.php'), CAREER_PAGES, true) || career_visible()) {
        return;
    }
    $lang = ($GLOBALS['lang']['HTML_LANG'] ?? 'cs') === 'en' ? 'en' : 'cs';
    // Temporary (302), because the career can be shown again
    header('Location: ' . (seo_is_live() ? seo_url('people', $lang) : SITE_PATH . "/people.php?lang=$lang"));
    exit;
}
