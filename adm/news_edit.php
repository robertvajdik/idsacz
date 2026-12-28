<?php
require __DIR__ . '/require_login.php';
require __DIR__ . '/layout.php';

const IMAGE_MAX_BYTES = 5 * 1024 * 1024;
const IMAGE_TYPES = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];
const NEWS_FIELDS = [
    'shortcut', 'date', 'image_path',
    'message_title_CZ', 'message_short_CZ', 'message_long_CZ', 'html_link_CZ',
    'message_title_EN', 'message_short_EN', 'message_long_EN', 'html_link_EN',
];

function news_error(array $a): string
{
    if (!preg_match('/^[A-Za-z0-9._-]{1,10}$/D', $a['shortcut'])) {
        return 'Shortcut must have 1-10 characters: letters without accents, digits and . _ -';
    }
    $date = DateTime::createFromFormat('!Y-m-d', $a['date']);
    if (!$date || $date->format('Y-m-d') !== $a['date']) {
        return 'Enter a valid date.';
    }
    foreach (['CZ' => 'Czech', 'EN' => 'English'] as $suffix => $language) {
        if ($a["message_title_$suffix"] === '') {
            return "Enter the $language title.";
        }
        if (mb_strlen($a["message_title_$suffix"]) > 512) {
            return "The $language title is too long (maximum 512 characters).";
        }
        if ($a["html_link_$suffix"] !== '' && !preg_match('~^https?://~i', $a["html_link_$suffix"])) {
            return "The $language link must start with https:// or http://";
        }
    }
    if (preg_match('/["\'<>]/', $a['image_path'])) {
        return 'The image path contains characters that are not allowed.';
    }
    return '';
}

/** Checks and stores the uploaded image. Returns its web path, or sets $error. */
function store_image(array $file, string $shortcut, string &$error): string
{
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['size'] > IMAGE_MAX_BYTES) {
        $error = 'The image is too large. The maximum is 5 MB, or less if the server is set lower.';
        return '';
    }
    $info = $file['error'] === UPLOAD_ERR_OK ? @getimagesize($file['tmp_name']) : false;
    if (!$info || !isset(IMAGE_TYPES[$info[2]])) {
        $error = 'The image could not be used. Choose a JPG, PNG, GIF or WebP file.';
        return '';
    }
    // The name and extension are ours, never the visitor's, so no script can be uploaded
    $name = strtolower($shortcut) . '-' . bin2hex(random_bytes(4)) . '.' . IMAGE_TYPES[$info[2]];
    $folder = __DIR__ . '/../images/news';
    if ((!is_dir($folder) && !@mkdir($folder, 0755)) || !@move_uploaded_file($file['tmp_name'], "$folder/$name")) {
        $error = 'The image could not be saved. The web server needs write access to the images/news folder.';
        return '';
    }
    return "/images/news/$name";
}

$id = (int)($_GET['id'] ?? 0);
$article = array_fill_keys(NEWS_FIELDS, '');
$article['date'] = date('Y-m-d');
if ($id) {
    $stmt = $conn->prepare('SELECT * FROM news WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $saved = $stmt->get_result()->fetch_assoc();
    if (!$saved) {
        redirect_with('news.php', 'That article no longer exists.');
    }
    $article = array_intersect_key($saved, $article);
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$_POST && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        // PHP drops the whole form when it is larger than post_max_size
        $error = 'The image is too large for this server, so nothing was saved. Choose a smaller one.';
    } else {
        foreach (NEWS_FIELDS as $field) {
            $article[$field] = trim((string)($_POST[$field] ?? ''));
        }
        $error = csrf_valid() ? news_error($article) : 'The page has expired. Please save again.';
    }

    if (!$error) {
        $stmt = $conn->prepare('SELECT 1 FROM news WHERE shortcut = ? AND id <> ?');
        $stmt->bind_param('si', $article['shortcut'], $id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows) {
            $error = "Shortcut {$article['shortcut']} is already used by another article.";
        }
    }
    $file = $_FILES['image_file'] ?? null;
    if (!$error && $file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        $path = store_image($file, $article['shortcut'], $error);
        $article['image_path'] = $path ?: $article['image_path'];
    }

    if (!$error) {
        $values = array_map(fn($field) => $article[$field], NEWS_FIELDS);
        if ($id) {
            $set = implode(', ', array_map(fn($field) => "$field = ?", NEWS_FIELDS));
            $stmt = $conn->prepare("UPDATE news SET $set WHERE id = ?");
            $values[] = $id;
        } else {
            $marks = implode(', ', array_fill(0, count(NEWS_FIELDS), '?'));
            $stmt = $conn->prepare('INSERT INTO news (' . implode(', ', NEWS_FIELDS) . ") VALUES ($marks)");
        }
        $stmt->bind_param(str_repeat('s', count($values)), ...$values);
        $stmt->execute();
        if (!$id && isset($_POST['send_email'])) {
            redirect_with('news_send.php?id=' . $conn->insert_id, 'Article published. Check the e-mail below, then send it.');
        }
        redirect_with('news.php', $id ? 'Changes saved.' : 'Article published.');
    }
}

$value = fn(string $field) => htmlspecialchars((string)$article[$field]);
admin_header($id ? 'Edit article' : 'Write article', 'news', $error);
?>
<form method="post" enctype="multipart/form-data" id="editor">
    <?= csrf_field() ?>
    <div class="language-switch" role="group" aria-label="Language">
        <button type="button" class="btn" value="cs" aria-pressed="true">Czech</button>
        <button type="button" class="btn" value="en" aria-pressed="false">English</button>
    </div>
    <div class="languages" data-show="cs">
        <?php foreach (['CZ' => ['cs', 'Czech'], 'EN' => ['en', 'English']] as $suffix => [$lang, $label]): ?>
            <section class="language" data-lang="<?= $lang ?>">
                <h2><?= $label ?></h2>
                <div class="form-group">
                    <label for="title_<?= $lang ?>">Title <span class="required">*</span></label>
                    <input type="text" id="title_<?= $lang ?>" name="message_title_<?= $suffix ?>" lang="<?= $lang ?>" value="<?= $value("message_title_$suffix") ?>" maxlength="512" required>
                </div>
                <div class="form-group">
                    <label for="short_<?= $lang ?>">Short text for the homepage</label>
                    <textarea id="short_<?= $lang ?>" name="message_short_<?= $suffix ?>" lang="<?= $lang ?>"><?= $value("message_short_$suffix") ?></textarea>
                </div>
                <div class="form-group">
                    <label for="long_<?= $lang ?>">Full text</label>
                    <textarea class="long" id="long_<?= $lang ?>" name="message_long_<?= $suffix ?>" lang="<?= $lang ?>"><?= $value("message_long_$suffix") ?></textarea>
                </div>
                <div class="form-group">
                    <label for="link_<?= $lang ?>">Link to more information</label>
                    <input type="url" id="link_<?= $lang ?>" name="html_link_<?= $suffix ?>" value="<?= $value("html_link_$suffix") ?>" maxlength="1024" placeholder="https://">
                </div>
            </section>
        <?php endforeach; ?>
    </div>

    <div class="card">
        <div class="card-header"><h2 class="card-title">Both languages</h2></div>
        <div class="card-body form-grid">
            <div class="form-group">
                <label for="date">Date <span class="required">*</span></label>
                <input type="date" id="date" name="date" value="<?= $value('date') ?>" required>
            </div>
            <div class="form-group">
                <label for="shortcut">Shortcut <span class="required">*</span></label>
                <input type="text" id="shortcut" name="shortcut" value="<?= $value('shortcut') ?>" maxlength="10" pattern="[A-Za-z0-9._\-]+" title="Letters without accents, digits and . _ -" autocapitalize="none" required>
                <span class="form-help">Marks the article on the news page, for example news#EXPO2025</span>
            </div>
            <div class="form-group">
                <label for="image_file">Upload image</label>
                <input type="file" id="image_file" name="image_file" accept="image/jpeg,image/png,image/gif,image/webp">
                <span class="form-help">JPG, PNG, GIF or WebP, up to 5 MB</span>
            </div>
            <div class="form-group">
                <label for="image_path">Or use an image already on the website</label>
                <input type="text" id="image_path" name="image_path" value="<?= $value('image_path') ?>" maxlength="500" placeholder="/images/photo.jpg" autocapitalize="none">
                <img class="image-preview" id="image-preview" alt="Preview of the article image" hidden>
            </div>
        </div>
    </div>

    <div class="form-actions save-bar">
        <?php if (!$id): ?>
            <label class="checkbox-label"><input type="checkbox" name="send_email" value="1" <?= isset($_POST['send_email']) ? 'checked' : '' ?>> E-mail it to subscribers (preview first)</label>
        <?php endif; ?>
        <a class="btn" href="news.php">Cancel</a>
        <button class="btn btn-primary"><?= $id ? 'Save changes' : 'Publish article' ?></button>
    </div>
</form>
<?php admin_footer(); ?>
