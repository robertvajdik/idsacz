<?php
// Company contacts shown on contact.php, in the footer and in the homepage data for Google.
require __DIR__ . '/require_login.php';
require __DIR__ . '/../php/seo.php';
require __DIR__ . '/../php/contact.php';
require __DIR__ . '/layout.php';
require __DIR__ . '/image.php';

// name => [label, help]
const CONTACT_GROUPS = [
    'Phone and e-mail' => [
        'phone' => ['Phone', 'Also in the footer of every page'],
        'email' => ['Main e-mail', 'Also in the footer of every page'],
        'email2' => ['Second e-mail', ''],
    ],
    'Address' => [
        'company' => ['Company name', ''],
        'street' => ['Street and number', ''],
        'district' => ['District', ''],
        'zip' => ['Postal code', ''],
        'city' => ['City', ''],
    ],
    'Company details' => [
        'company_id' => ['Company ID (IČ)', ''],
        'vat_id' => ['VAT number (DIČ)', ''],
        'duns' => ['DUNS number', ''],
        'databox' => ['Data box', ''],
        'register_cs' => ['Commercial register, Czech', ''],
        'register_en' => ['Commercial register, English', ''],
    ],
    'Bank' => [
        'bank' => ['Bank', ''],
        'account' => ['Account number', ''],
        'iban' => ['IBAN', ''],
        'swift' => ['SWIFT', ''],
    ],
];
const CONTACT_REQUIRED = ['company', 'street', 'city', 'phone', 'email'];
const CONTACT_MAX_LENGTH = 255;

function contact_error(array $contacts): string
{
    $labels = array_merge(...array_values(CONTACT_GROUPS));
    foreach ($contacts as $name => $text) {
        $label = $labels[$name][0] ?? 'QR code';
        // The database cannot store characters outside the basic plane (emoji)
        if (!mb_check_encoding($text, 'UTF-8') || preg_match('/[\x{10000}-\x{10FFFF}]/u', $text)) {
            return "Remove emoji and other special symbols from the field $label.";
        }
        if (mb_strlen($text) > CONTACT_MAX_LENGTH) {
            return "The field $label is too long. The limit is " . CONTACT_MAX_LENGTH . ' characters.';
        }
        if ($text === '' && in_array($name, CONTACT_REQUIRED, true)) {
            return "Fill in the field $label.";
        }
    }
    foreach (['email', 'email2'] as $name) {
        if ($contacts[$name] !== '' && !filter_var($contacts[$name], FILTER_VALIDATE_EMAIL)) {
            return "The e-mail address {$contacts[$name]} is not valid.";
        }
    }
    if (!preg_match('~^\+?[0-9 ()/-]{6,}$~D', $contacts['phone'])) {
        return 'The phone number is not valid. Write it like +420 123 456 789.';
    }
    // The check digits reveal a typing mistake
    $iban = strtoupper(str_replace(' ', '', $contacts['iban']));
    if ($iban !== '' && !iban_valid($iban)) {
        return 'The IBAN is not valid. Check it for a typing mistake.';
    }
    if (preg_match('/["\'<>]/', $contacts['qr_image'])) {
        return 'The image path contains characters that are not allowed.';
    }
    return '';
}

function iban_valid(string $iban): bool
{
    if (!preg_match('/^[A-Z]{2}[0-9]{2}[A-Z0-9]{11,30}$/D', $iban)) {
        return false;
    }
    $remainder = 0;
    foreach (str_split(substr($iban, 4) . substr($iban, 0, 4)) as $character) {
        // Letters count as 10 to 35
        foreach (str_split((string)base_convert($character, 36, 10)) as $digit) {
            $remainder = ($remainder * 10 + (int)$digit) % 97;
        }
    }
    return $remainder === 1;
}

try {
    $saved = seo_read($conn);
} catch (mysqli_sql_exception $e) {
    error_log('Contact: ' . $e->getMessage());
    admin_header('Contact', 'contact', 'The database tables for settings are missing. Import the file db/idsacz.sql in phpMyAdmin and reload this page. Until then the website uses the built-in contacts.');
    admin_footer();
    exit;
}

$contacts = [];
foreach (CONTACT_DEFAULTS as $name => $default) {
    $contacts[$name] = contact($name, $saved);
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$_POST && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        // PHP drops the whole form when it is larger than post_max_size
        $error = 'The image is too large for this server, so nothing was saved. Choose a smaller one.';
    } else {
        foreach ($contacts as $name => $old) {
            $value = $_POST[$name === 'qr_image' ? 'image_path' : $name] ?? '';
            $contacts[$name] = is_string($value) ? trim($value) : '';
        }
        $error = csrf_valid() ? contact_error($contacts) : 'The page has expired. Please save again.';
    }

    $file = $_FILES['image_file'] ?? null;
    if (!$error && $file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        $path = store_image($file, 'contact', 'qr', $error);
        $contacts['qr_image'] = $path ?: $contacts['qr_image'];
    }

    if (!$error) {
        $save = $conn->prepare('REPLACE INTO seo_settings (name, value) VALUES (?, ?)');
        foreach ($contacts as $name => $value) {
            $key = "contact_$name";
            $save->bind_param('ss', $key, $value);
            $save->execute();
        }
        redirect_with('contact.php', 'Contacts saved.');
    }
}

$h = fn(string $text) => htmlspecialchars($text);
$types = ['phone' => 'tel', 'email' => 'email', 'email2' => 'email'];
admin_header('Contact', 'contact', $error, '<a class="btn" href="../contact.php?lang=cs" target="_blank" rel="noopener">View page</a>');
?>
<form method="post" enctype="multipart/form-data" id="editor">
    <?= csrf_field() ?>
    <?php foreach (CONTACT_GROUPS as $title => $fields): ?>
        <div class="card">
            <div class="card-header"><h2 class="card-title"><?= $title ?></h2></div>
            <div class="card-body form-grid">
                <?php foreach ($fields as $name => [$label, $help]): ?>
                    <?php $required = in_array($name, CONTACT_REQUIRED, true); ?>
                    <div class="form-group <?= str_starts_with($name, 'register') ? 'full-width' : '' ?>">
                        <label for="<?= $name ?>"><?= $label ?><?= $required ? ' <span class="required">*</span>' : '' ?></label>
                        <input type="<?= $types[$name] ?? 'text' ?>" id="<?= $name ?>" name="<?= $name ?>" value="<?= $h($contacts[$name]) ?>" maxlength="<?= CONTACT_MAX_LENGTH ?>" <?= $required ? 'required' : '' ?>>
                        <?php if ($help): ?><span class="form-help"><?= $help ?></span><?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>

    <div class="card">
        <div class="card-header"><h2 class="card-title">QR code</h2></div>
        <div class="card-body form-grid">
            <div class="form-group">
                <label for="image_file">Upload a new QR code</label>
                <input type="file" id="image_file" name="image_file" accept="image/jpeg,image/png,image/gif,image/webp">
                <span class="form-help">The code is a picture with the contacts inside. After changing the contacts, make a new one and upload it here.</span>
            </div>
            <div class="form-group">
                <label for="image_path">Or use an image already on the website</label>
                <input type="text" id="image_path" name="image_path" value="<?= $h($contacts['qr_image']) ?>" maxlength="<?= CONTACT_MAX_LENGTH ?>" autocapitalize="none">
                <span class="form-help">Empty: no QR code on the page</span>
                <img class="image-preview" id="image-preview" alt="Preview of the QR code" hidden>
            </div>
        </div>
    </div>

    <div class="form-actions save-bar">
        <span class="muted">An empty field is not shown on the website.</span>
        <button class="btn btn-primary">Save changes</button>
    </div>
</form>
<?php admin_footer(); ?>
