<?php
// Company contacts: page contact.php, footer and the homepage data for Google.
// Edited in the admin (Contact), saved in the table seo_settings. Loaded by php/common.php.

/** Used until something is saved in the admin, and when the database is down. */
const CONTACT_DEFAULTS = [
    'company' => 'IDS Advisory s.r.o.',
    'street' => 'Otiskova 2823/30',
    'district' => 'Líšeň',
    'zip' => '628 00',
    'city' => 'Brno',
    'company_id' => '01428861',
    'vat_id' => 'CZ01428861',
    'duns' => '361297035',
    'databox' => 'mr8rw2y',
    'register_cs' => 'Společnost IDS Advisory je zapsaná v obchodním rejstříku vedeném Krajským soudem v Brně, oddíl C, vložka 78081',
    'register_en' => 'IDS Advisory company is registered in the Commercial Register maintained by the Municipal Court in Brno, Section C, Insert 78081',
    'bank' => 'Raiffeisenbank a.s.',
    'account' => '7451254001/5500',
    'iban' => 'CZ25 5500 0000 0074 5125 4001',
    'swift' => 'RZBCCZPP',
    'phone' => '+420 774 175 446',
    'email' => 'info@idsa.cz',
    'email2' => 'support@idsa.cz',
    'qr_image' => '/images/qr.png',
];

/** One contact as plain text. $saved: result of seo_read(), by default the one for public pages. */
function contact(string $name, ?array $saved = null): string
{
    return ($saved ?? seo_saved())['settings']["contact_$name"] ?? CONTACT_DEFAULTS[$name];
}

/** The parts that are filled in, for example "Otiskova 2823/30, Brno". */
function contact_join(string $separator, string ...$parts): string
{
    return implode($separator, array_filter($parts, fn($part) => $part !== ''));
}

/** One line of contact.php, or nothing when the text is empty. */
function contact_line(string $label, string $text): string
{
    return $text === '' ? '' : '<p><span class="text_subtitle_2">' . $label . ':</span> ' . htmlspecialchars($text) . "</p>\n";
}

/** An e-mail link written by JavaScript (php/footer.php), so robots collecting addresses do not find it. */
function email_html(string $email): string
{
    return '<span data-email="' . base64_encode($email) . '">[javascript protected email address]</span>';
}
