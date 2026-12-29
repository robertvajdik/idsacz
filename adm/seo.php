<?php
// Titles and descriptions of the public pages for search engines. Built-in texts: php/seo_defaults.php.
require __DIR__ . '/require_login.php';
require __DIR__ . '/../php/seo.php';
require __DIR__ . '/layout.php';

// Google cuts longer texts. It is advice, longer texts can be saved.
const TITLE_LENGTH = 60;
const DESCRIPTION_LENGTH = 160;
const LANGUAGE_NAMES = ['cs' => 'Czech', 'en' => 'English'];

$h = fn(string $text) => htmlspecialchars($text);
try {
    $saved = seo_read($conn);
} catch (mysqli_sql_exception $e) {
    error_log('SEO: ' . $e->getMessage());
    admin_header('SEO', 'seo', 'The database tables for SEO are missing. Import the file db/idsacz.sql in phpMyAdmin and reload this page. Until then the website uses the built-in texts.');
    admin_footer();
    exit;
}

/** One line of plain text, or null when it cannot be saved. */
function clean_line($value): ?string
{
    // The database cannot store characters outside the basic plane (emoji)
    if (!is_string($value) || !mb_check_encoding($value, 'UTF-8') || preg_match('/[\x{10000}-\x{10FFFF}]/u', $value)) {
        return null;
    }
    return trim(preg_replace('/\s+/u', ' ', $value));
}

$pages = seo_defaults();
$page = $_GET['page'] ?? null;
if ($page !== null && (!is_string($page) || !isset($pages[$page]))) {
    header('Location: seo.php');
    exit;
}
$name = fn(string $page) => $page === 'index' ? 'Homepage' : $page;
$error = '';

// ---------- One page ----------
if ($page !== null) {
    $form = [];
    foreach ($pages[$page] as $lang => $default) {
        $form[$lang] = seo_texts($saved, $page, $lang);
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        foreach ($form as $lang => $texts) {
            $title = clean_line($_POST["title_$lang"] ?? '');
            $description = clean_line($_POST["description_$lang"] ?? '');
            if ($title === null || $description === null) {
                $error = 'Remove emoji and other special symbols from the ' . LANGUAGE_NAMES[$lang] . ' texts.';
            } elseif (mb_strlen($title) > 255 || mb_strlen($description) > 500) {
                $error = 'The ' . LANGUAGE_NAMES[$lang] . ' texts are too long. The limit is 255 characters for the title and 500 for the description.';
            }
            $form[$lang] = [
                'title' => $title ?? (string)$texts['title'],
                'description' => $description ?? (string)$texts['description'],
                'hidden' => $page !== 'index' && isset($_POST["hidden_$lang"]),
            ];
        }
        if (!csrf_valid()) {
            $error = 'The page has expired. Please try again.';
        }
        if (!$error) {
            $save = $conn->prepare('REPLACE INTO seo_pages (page, lang, title, description, hidden) VALUES (?, ?, ?, ?, ?)');
            foreach ($form as $lang => $texts) {
                // A text equal to the built-in one is stored as empty, so later improvements of it apply
                $title = $texts['title'] === $pages[$page][$lang][0] ? '' : $texts['title'];
                $description = $texts['description'] === $pages[$page][$lang][1] ? '' : $texts['description'];
                $hidden = (int)$texts['hidden'];
                $save->bind_param('ssssi', $page, $lang, $title, $description, $hidden);
                $save->execute();
            }
            redirect_with('seo.php', 'Saved: ' . $name($page) . '. Google usually shows the change after days or weeks.');
        }
    }

    admin_header('SEO: ' . $name($page), 'seo', $error);
    ?>
<form method="post" id="seo-form">
    <?= csrf_field() ?>
    <?php if (count($form) > 1): ?>
        <div class="language-switch" role="group" aria-label="Language">
            <button type="button" class="btn" value="cs" aria-pressed="true">Czech</button>
            <button type="button" class="btn" value="en" aria-pressed="false">English</button>
        </div>
    <?php endif; ?>
    <div class="<?= count($form) > 1 ? 'languages' : '' ?>" data-show="cs">
        <?php foreach ($form as $lang => $texts): ?>
            <section class="language" data-lang="<?= $lang ?>">
                <h2><?= LANGUAGE_NAMES[$lang] ?></h2>
                <div class="form-group">
                    <label for="title_<?= $lang ?>">Title</label>
                    <input type="text" id="title_<?= $lang ?>" name="title_<?= $lang ?>" lang="<?= $lang ?>" value="<?= $h($texts['title']) ?>" placeholder="<?= $h($pages[$page][$lang][0]) ?>" maxlength="255" data-advice="<?= TITLE_LENGTH ?>" data-preview="serp_title_<?= $lang ?>">
                    <span class="form-help">Up to <?= TITLE_LENGTH ?> characters</span>
                </div>
                <div class="form-group">
                    <label for="description_<?= $lang ?>">Description</label>
                    <textarea id="description_<?= $lang ?>" name="description_<?= $lang ?>" lang="<?= $lang ?>" placeholder="<?= $h($pages[$page][$lang][1]) ?>" maxlength="500" data-advice="<?= DESCRIPTION_LENGTH ?>" data-preview="serp_description_<?= $lang ?>"><?= $h($texts['description']) ?></textarea>
                    <span class="form-help">Up to <?= DESCRIPTION_LENGTH ?> characters</span>
                </div>
                <?php if ($page !== 'index'): ?>
                    <label class="checkbox-label"><input type="checkbox" name="hidden_<?= $lang ?>" value="1" <?= $texts['hidden'] ? 'checked' : '' ?>> Hide from search engines</label>
                <?php endif; ?>
                <div class="serp" lang="<?= $lang ?>">
                    <span class="serp-url"><?= $h(seo_url($page, $lang)) ?></span>
                    <span class="serp-title" id="serp_title_<?= $lang ?>"><?= $h($texts['title']) ?></span>
                    <span class="serp-text" id="serp_description_<?= $lang ?>"><?= $h($texts['description']) ?></span>
                </div>
            </section>
        <?php endforeach; ?>
    </div>
    <p class="muted seo-note">The box shows roughly how the page looks in Google. Empty a field to go back to the built-in text.</p>
    <div class="form-actions save-bar">
        <a class="btn" href="seo.php">Cancel</a>
        <button class="btn btn-primary">Save changes</button>
    </div>
</form>
    <?php
    admin_footer();
    exit;
}

// ---------- List and settings ----------
$settings = [];
foreach (SEO_SETTINGS as $key => $default) {
    $settings[$key] = seo_setting($saved, $key);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
        foreach ($settings as $key => $value) {
            $save->bind_param('ss', $key, $value);
            $save->execute();
        }
        redirect_with('seo.php', 'Settings saved.');
    }
}

// Which titles are used more than once
$used = [];
foreach ($pages as $key => $languages) {
    foreach ($languages as $lang => $default) {
        $used[mb_strtolower(seo_texts($saved, $key, $lang)['title'])][] = $key;
    }
}

admin_header('SEO', 'seo', $error);
?>
<?php if (!in_array(strtolower($_SERVER['HTTP_HOST'] ?? ''), SEO_LIVE_HOSTS, true)): ?>
    <div class="alert">This is a test address, so all its pages are hidden from search engines. On www.idsa.cz they are visible.</div>
<?php endif; ?>
<section class="card">
    <div class="card-header"><h2 class="card-title">Pages in search results</h2></div>
    <div class="card-body">
        <ul class="list">
            <?php foreach ($pages as $key => $languages): ?>
                <?php
                $notes = [];
                $changed = false;
                foreach ($languages as $lang => $default) {
                    $texts = seo_texts($saved, $key, $lang);
                    $changed = $changed || $texts['title'] !== $default[0] || $texts['description'] !== $default[1];
                    if ($texts['hidden']) $notes[] = LANGUAGE_NAMES[$lang] . ' hidden';
                    if (mb_strlen($texts['title']) > TITLE_LENGTH) $notes[] = LANGUAGE_NAMES[$lang] . ' title too long';
                    if (mb_strlen($texts['description']) > DESCRIPTION_LENGTH) $notes[] = LANGUAGE_NAMES[$lang] . ' description too long';
                    if (count($used[mb_strtolower($texts['title'])]) > 1) $notes[] = LANGUAGE_NAMES[$lang] . ' title used twice';
                }
                ?>
                <li class="row">
                    <div class="row-main">
                        <div class="titles">
                            <?php foreach ($languages as $lang => $default): ?>
                                <span lang="<?= $lang ?>"><?= $h(seo_texts($saved, $key, $lang)['title']) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <div class="row-meta">
                            <span><?= $h($name($key)) ?></span>
                            <?php if ($changed): ?><span>Own text</span><?php endif; ?>
                            <?php foreach ($notes as $note): ?><span class="is-bad"><?= $note ?></span><?php endforeach; ?>
                        </div>
                    </div>
                    <div class="row-actions"><a class="btn" href="seo.php?page=<?= rawurlencode($key) ?>" aria-label="Edit <?= $h($name($key)) ?>">Edit</a></div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="card">
    <div class="card-header"><h2 class="card-title">Settings for the whole website</h2></div>
    <div class="card-body">
        <form method="post" action="seo.php">
            <?= csrf_field() ?>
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
            <div class="form-actions"><button class="btn btn-primary">Save settings</button></div>
        </form>
    </div>
</section>
<?php admin_footer(); ?>
