<?php
// Opened by cron, without login: updates /sitemap.xml when something has changed.
// It only publishes addresses that are public anyway, so it needs no secret key.
require __DIR__ . '/auth.php';
require __DIR__ . '/sitemap_lib.php';

header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

$xml = current_sitemap_xml($conn);
if (is_file(SITEMAP_FILE) && file_get_contents(SITEMAP_FILE) === $xml) {
    echo "OK: sitemap is up to date\n";
} elseif (save_sitemap($xml)) {
    echo 'OK: sitemap updated, ' . substr_count($xml, '<loc>') . " addresses\n";
} else {
    http_response_code(500); // so that cron reports the failure
    echo "ERROR: the web server is not allowed to change sitemap.xml\n";
}
