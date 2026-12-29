<?php
// Settings of the whole website: career page, shared picture, Google and Bing codes.
require __DIR__ . '/require_login.php';
require __DIR__ . '/../php/seo.php';
require __DIR__ . '/../php/career.php';
require __DIR__ . '/layout.php';

try {
    $saved = seo_read($conn);
} catch (mysqli_sql_exception $e) {
    error_log('Settings: ' . $e->getMessage());
    admin_header('Settings', 'settings', 'The database tables for settings are missing. Import the file db/idsacz.sql in phpMyAdmin and reload this page.');
    admin_footer();
    exit;
}

$h = fn(string $text) => htmlspecialchars($text);
$careerVisible = career_visible($saved);
$settings = [];
foreach (SEO_SETTINGS as $key => $default) {
    $settings[$key] = seo_setting($saved, $key);
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $careerVisible = isset($_POST['career_visible']);
    foreach ($settings as $key => $value) {
        $settings[$key] = clean_line($_POST[$key] ?? '') ?? '';
    }
    // People often paste the whole tag: take the code out of it
    foreach (['google_verification', 'bing_verification'] as $key) {
        if (preg_match('/content=["\']([^"\']+)["\']/', $settings[$key], $match)) {
            $settings[$key] = $match[1];
        }
    }
    // The same for Google Analytics and Google Ads
    foreach (['google_analytics_id' => 'G', 'google_ads_id' => 'AW'] as $key => $prefix) {
        if (preg_match("/\\b$prefix-[A-Z0-9]+\\b/i", $settings[$key], $match)) {
            $settings[$key] = $match[0];
        }
        $settings[$key] = strtoupper($settings[$key]);
    }
    $image = $settings['share_image'];
    if (!csrf_valid()) {
        $error = 'The page has expired. Please try again.';
    } elseif ($image !== '' && (!preg_match('~^/images/[A-Za-z0-9_./-]+\.(png|jpe?g|webp)$~i', $image) || str_contains($image, '..') || !is_file(__DIR__ . '/..' . $image))) {
        $error = 'The image was not found. Enter a PNG, JPG or WebP file from the images folder, for example /images/idsa_logo.png.';
    } elseif (!preg_match('/^[A-Za-z0-9_-]{0,100}$/', $settings['google_verification']) || !preg_match('/^[A-Za-z0-9_-]{0,100}$/', $settings['bing_verification'])) {
        $error = 'A verification code can contain only letters, digits, - and _.';
    } elseif (!preg_match('/^(G-[A-Z0-9]{4,20})?$/D', $settings['google_analytics_id'])) {
        $error = 'The Google Analytics ID must look like G-XXXXXXXXXX. Old IDs starting with UA- no longer work.';
    } elseif (!preg_match('/^(AW-[0-9]{4,20})?$/D', $settings['google_ads_id'])) {
        $error = 'The Google Ads ID must look like AW-123456789.';
    } else {
        $save = $conn->prepare('REPLACE INTO seo_settings (name, value) VALUES (?, ?)');
        foreach ($settings + ['career_visible' => $careerVisible ? '1' : '0'] as $key => $value) {
            $save->bind_param('ss', $key, $value);
            $save->execute();
        }
        redirect_with('settings.php', 'Settings saved.' . ($careerVisible !== career_visible($saved) ? ' The career page is now ' . ($careerVisible ? 'shown' : 'hidden') . '. Generate the sitemap again.' : ''));
    }
}

admin_header('Settings', 'settings', $error);
?>
<form method="post">
    <?= csrf_field() ?>
    <section class="card">
        <div class="card-header"><h2 class="card-title">Career</h2><?php if (career_visible($saved)): ?><a href="../carrier.php?lang=cs" target="_blank" rel="noopener">View page</a><?php endif; ?></div>
        <div class="card-body">
            <label class="checkbox-label"><input type="checkbox" name="career_visible" value="1" <?= $careerVisible ? 'checked' : '' ?>> Show the career page on the website</label>
            <span class="form-help">It is in the menu under People. When hidden, it is not in the menu and its address leads to the page People.</span>
        </div>
    </section>
    <section class="card">
        <div class="card-header"><h2 class="card-title">Settings for the whole website</h2></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group full-width">
                    <label for="share_image">Image for shared links</label>
                    <input type="text" id="share_image" name="share_image" value="<?= $h($settings['share_image']) ?>" autocapitalize="none">
                    <span class="form-help">Shown when somebody shares a page on LinkedIn or Facebook. Best size 1200 × 630 px.</span>
                </div>
                <div class="form-group">
                    <label for="google_verification">Google Search Console code</label>
                    <input type="text" id="google_verification" name="google_verification" value="<?= $h($settings['google_verification']) ?>" autocapitalize="none" spellcheck="false">
                </div>
                <div class="form-group">
                    <label for="bing_verification">Bing Webmaster Tools code</label>
                    <input type="text" id="bing_verification" name="bing_verification" value="<?= $h($settings['bing_verification']) ?>" autocapitalize="none" spellcheck="false">
                </div>
                <div class="form-group">
                    <label for="google_analytics_id">Google Analytics ID</label>
                    <input type="text" id="google_analytics_id" name="google_analytics_id" value="<?= $h($settings['google_analytics_id']) ?>" placeholder="G-XXXXXXXXXX" autocapitalize="characters" spellcheck="false">
                    <span class="form-help">In Google Analytics: Admin, Data streams, Measurement ID. Empty switches it off.</span>
                </div>
                <div class="form-group">
                    <label for="google_ads_id">Google Ads ID</label>
                    <input type="text" id="google_ads_id" name="google_ads_id" value="<?= $h($settings['google_ads_id']) ?>" placeholder="AW-123456789" autocapitalize="characters" spellcheck="false">
                    <span class="form-help">Measures visits from ads. Empty switches it off.</span>
                </div>
            </div>
        </div>
    </section>
    <div class="form-actions save-bar">
        <button class="btn btn-primary">Save changes</button>
    </div>
</form>
<?php admin_footer(); ?>
