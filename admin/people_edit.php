<?php
require __DIR__ . '/require_login.php';
require __DIR__ . '/layout.php';
require __DIR__ . '/image.php';
require __DIR__ . '/../php/seo.php';

const PERSON_FIELDS = ['name', 'nametag', 'job', 'phone', 'email', 'web', 'image_path', 'text_CZ', 'text_EN', 'visible'];

function person_error(array $p): string
{
    foreach ($p as $text) {
        // The database cannot store characters outside the basic plane (emoji)
        if (!mb_check_encoding($text, 'UTF-8') || preg_match('/[\x{10000}-\x{10FFFF}]/u', $text)) {
            return 'Remove emoji and other special symbols from the texts.';
        }
    }
    if ($p['name'] === '' || seo_slug($p['name']) === '') {
        return 'Enter the name.';
    }
    if (!preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/D', $p['nametag'])) {
        return 'The name tag can contain only small letters without accents, digits and single dashes, for example jan-novak.';
    }
    foreach (['name' => 100, 'nametag' => 100, 'job' => 150, 'phone' => 40, 'email' => 254, 'web' => 255, 'image_path' => 255] as $field => $length) {
        if (mb_strlen($p[$field]) > $length) {
            return "One of the fields is too long ($field, maximum $length characters).";
        }
    }
    if ($p['email'] !== '' && !filter_var($p['email'], FILTER_VALIDATE_EMAIL)) {
        return 'The e-mail address is not valid.';
    }
    if ($p['web'] !== '' && !preg_match('~^https?://~i', $p['web'])) {
        return 'The web address must start with https:// or http://';
    }
    if (preg_match('/["\'<>]/', $p['image_path'])) {
        return 'The image path contains characters that are not allowed.';
    }
    foreach (['CZ' => 'Czech', 'EN' => 'English'] as $suffix => $language) {
        if ($p["text_$suffix"] === '') {
            return "Enter the $language text.";
        }
    }
    return '';
}

$id = (int)($_GET['id'] ?? 0);
$person = array_fill_keys(PERSON_FIELDS, '');
$person['visible'] = '1';
if ($id) {
    $stmt = $conn->prepare('SELECT * FROM people WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $saved = $stmt->get_result()->fetch_assoc();
    if (!$saved) {
        redirect_with('people.php', 'That person no longer exists.');
    }
    $person = array_intersect_key($saved, $person);
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$_POST && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        // PHP drops the whole form when it is larger than post_max_size
        $error = 'The image is too large for this server, so nothing was saved. Choose a smaller one.';
    } else {
        foreach (PERSON_FIELDS as $field) {
            $value = $_POST[$field] ?? '';
            $person[$field] = is_string($value) ? trim($value) : '';
        }
        if ($person['nametag'] === '') {
            $person['nametag'] = seo_slug($person['name']);
        }
        $person['visible'] = isset($_POST['visible']) ? '1' : '0';
        $error = csrf_valid() ? person_error($person) : 'The page has expired. Please save again.';
    }

    if (!$error) {
        $stmt = $conn->prepare('SELECT name FROM people WHERE nametag = ? AND id <> ?');
        $stmt->bind_param('si', $person['nametag'], $id);
        $stmt->execute();
        if ($other = $stmt->get_result()->fetch_row()) {
            $error = "The name tag {$person['nametag']} is already used by {$other[0]}. Enter another one.";
        }
    }

    $file = $_FILES['image_file'] ?? null;
    if (!$error && $file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        $path = store_image($file, 'people', $person['nametag'], $error);
        $person['image_path'] = $path ?: $person['image_path'];
    }

    if (!$error) {
        $values = array_map(fn($field) => $person[$field], PERSON_FIELDS);
        if ($id) {
            $set = implode(', ', array_map(fn($field) => "$field = ?", PERSON_FIELDS));
            $stmt = $conn->prepare("UPDATE people SET $set WHERE id = ?");
            $values[] = $id;
        } else {
            $position = $conn->query('SELECT COALESCE(MAX(position), 0) + 1 FROM people')->fetch_row()[0];
            $marks = implode(', ', array_fill(0, count(PERSON_FIELDS) + 1, '?'));
            $stmt = $conn->prepare('INSERT INTO people (' . implode(', ', PERSON_FIELDS) . ", position) VALUES ($marks)");
            $values[] = $position;
        }
        $stmt->bind_param(str_repeat('s', count($values)), ...$values);
        $stmt->execute();
        redirect_with('people.php', $id ? 'Changes saved.' : 'Person added.');
    }
}

$value = fn(string $field) => htmlspecialchars((string)$person[$field]);
admin_header($id ? 'Edit person' : 'Add person', 'people', $error);
?>
<form method="post" enctype="multipart/form-data" id="editor">
    <?= csrf_field() ?>
    <div class="card">
        <div class="card-header"><h2 class="card-title">Both languages</h2></div>
        <div class="card-body form-grid">
            <div class="form-group">
                <label for="name">Name <span class="required">*</span></label>
                <input type="text" id="name" name="name" value="<?= $value('name') ?>" maxlength="100" required>
            </div>
            <div class="form-group">
                <label for="nametag">Name tag</label>
                <input type="text" id="nametag" name="nametag" value="<?= $value('nametag') ?>" maxlength="100" pattern="[a-z0-9]+(-[a-z0-9]+)*" title="Small letters without accents, digits and single dashes" placeholder="jan-novak" autocapitalize="none" spellcheck="false">
                <span class="form-help">Link to the person, for example people#jan-novak. Empty: made from the name.</span>
            </div>
            <div class="form-group">
                <label for="job">Position</label>
                <input type="text" id="job" name="job" value="<?= $value('job') ?>" maxlength="150" placeholder="BPM Consultant">
            </div>
            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="tel" id="phone" name="phone" value="<?= $value('phone') ?>" maxlength="40" placeholder="+420 123 456 789">
            </div>
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" value="<?= $value('email') ?>" maxlength="254">
            </div>
            <div class="form-group">
                <label for="web">LinkedIn or other web page</label>
                <input type="url" id="web" name="web" value="<?= $value('web') ?>" maxlength="255" placeholder="https://">
            </div>
            <div class="form-group">
                <label for="image_file">Upload photo</label>
                <input type="file" id="image_file" name="image_file" accept="image/jpeg,image/png,image/gif,image/webp">
                <span class="form-help">JPG, PNG, GIF or WebP, up to 5 MB</span>
            </div>
            <div class="form-group">
                <label for="image_path">Or use a photo already on the website</label>
                <input type="text" id="image_path" name="image_path" value="<?= $value('image_path') ?>" maxlength="255" placeholder="/images/photo.jpg" autocapitalize="none">
                <img class="image-preview" id="image-preview" alt="Preview of the photo" hidden>
            </div>
        </div>
    </div>

    <div class="language-switch" role="group" aria-label="Language">
        <button type="button" class="btn" value="cs" aria-pressed="true">Czech</button>
        <button type="button" class="btn" value="en" aria-pressed="false">English</button>
    </div>
    <div class="languages" data-show="cs">
        <?php foreach (['CZ' => ['cs', 'Czech'], 'EN' => ['en', 'English']] as $suffix => [$lang, $label]): ?>
            <section class="language" data-lang="<?= $lang ?>">
                <h2><?= $label ?></h2>
                <div class="form-group">
                    <label for="text_<?= $lang ?>">About the person <span class="required">*</span></label>
                    <textarea class="long" id="text_<?= $lang ?>" name="text_<?= $suffix ?>" lang="<?= $lang ?>" required><?= $value("text_$suffix") ?></textarea>
                    <span class="form-help">Put each paragraph between &lt;p&gt; and &lt;/p&gt;</span>
                </div>
            </section>
        <?php endforeach; ?>
    </div>

    <div class="form-actions save-bar">
        <label class="checkbox-label"><input type="checkbox" name="visible" value="1" <?= $person['visible'] ? 'checked' : '' ?>> Show on the website</label>
        <a class="btn" href="people.php">Cancel</a>
        <button class="btn btn-primary"><?= $id ? 'Save changes' : 'Add person' ?></button>
    </div>
</form>
<?php admin_footer(); ?>
