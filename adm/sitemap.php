<?php
// Admin page for /sitemap.xml. The list of pages is in sitemap_lib.php.
require __DIR__ . '/require_login.php';
require __DIR__ . '/sitemap_lib.php';
require __DIR__ . '/layout.php';

$pages = sitemap_pages();
$xml = current_sitemap_xml($conn);
$count = substr_count($xml, '<loc>');

if (isset($_GET['download'])) {
    header('Content-Type: application/xml; charset=utf-8');
    header('Content-Disposition: attachment; filename="sitemap.xml"');
    echo $xml;
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $error = 'The page has expired. Please try again.';
    } elseif (!save_sitemap($xml)) {
        $error = 'The web server is not allowed to change sitemap.xml. Download the file below and upload it to the main folder of the website.';
    } else {
        redirect_with('sitemap.php', "Sitemap generated with $count addresses.");
    }
}

clearstatcache();
$current = is_file(SITEMAP_FILE) ? file_get_contents(SITEMAP_FILE) : null;
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
$cronUrl = ($https ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']) . '/sitemap_cron.php';
admin_header('Sitemap', 'sitemap', $error);
?>
<div class="card">
    <div class="card-header"><h2 class="card-title">sitemap.xml</h2></div>
    <div class="card-body">
        <?php if ($current === null): ?>
            <p>The website has no sitemap yet.</p>
        <?php elseif ($current === $xml): ?>
            <p class="is-ok">The sitemap is up to date. Generated <?= date('j M Y H:i', filemtime(SITEMAP_FILE)) ?>.</p>
        <?php else: ?>
            <p>The sitemap on the website is out of date. It has <?= substr_count($current, '<loc>') ?> addresses; the new one will have <?= $count ?>.</p>
        <?php endif; ?>
        <p class="form-help">It tells Google and other search engines which pages exist and which Czech and English pages belong together. Generate it again after publishing news, or let cron do it.</p>
        <form method="post" class="form-actions">
            <?= csrf_field() ?>
            <a class="btn" href="?download=1">Download</a>
            <button class="btn btn-primary">Generate sitemap</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h2 class="card-title">Automatic update</h2></div>
    <div class="card-body">
        <div class="form-group">
            <label for="cron">Cron link</label>
            <div class="copy-field">
                <input type="text" id="cron" value="<?= htmlspecialchars($cronUrl) ?>" readonly>
                <button type="button" class="btn" data-copy="cron">Copy</button>
            </div>
            <span class="form-help">Have your hosting's cron open this link once a day. It needs no login and changes the sitemap only when something is new.</span>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h2 class="card-title">Pages included</h2><span class="muted">and all news articles</span></div>
    <div class="card-body">
        <ul class="list">
            <?php foreach ($pages as $page => $urls): ?>
                <li class="row">
                    <div class="row-main"><strong><?= $page === 'index' ? 'Homepage' : htmlspecialchars($page) ?></strong></div>
                    <div class="row-actions">
                        <?php foreach ($urls as $lang => $url): ?>
                            <a class="btn" href="<?= htmlspecialchars($url) ?>" target="_blank" rel="noopener"><?= $lang === 'en' ? 'English' : 'Czech' ?></a>
                        <?php endforeach; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
<?php admin_footer(); ?>
