<?php
// Public page linked from news e-mails. Opening the link only shows a button, because
// mail scanners open links automatically. Mail clients' one-click unsubscribe sends a POST.
require __DIR__ . '/php/db.php';
$conn = site_db();

$token = $_GET['token'] ?? '';
$token = is_string($token) ? $token : '';
$stmt = $conn->prepare('SELECT id, email, lang, unsubscribed_at FROM subscribers WHERE token = ?');
$stmt->bind_param('s', $token);
$stmt->execute();
$subscriber = $stmt->get_result()->fetch_assoc();

$done = $subscriber && $subscriber['unsubscribed_at'];
if ($subscriber && !$done && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare('UPDATE subscribers SET unsubscribed_at = NOW() WHERE id = ?');
    $stmt->bind_param('i', $subscriber['id']);
    $stmt->execute();
    $done = true;
}
if (!$subscriber) {
    http_response_code(404);
}

$en = $subscriber && $subscriber['lang'] === 'en';
$email = htmlspecialchars($subscriber['email'] ?? '');
if (!$subscriber) {
    $message = 'Odkaz pro odhlášení není platný. / This unsubscribe link is not valid.';
} elseif ($done) {
    $message = $en ? "$email will no longer receive our news." : "Na adresu $email už novinky posílat nebudeme.";
} else {
    $message = $en ? "Stop sending news to $email?" : "Přestat posílat novinky na adresu $email?";
}
?>
<!DOCTYPE html>
<html lang="<?= $en ? 'en' : 'cs' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <meta name="referrer" content="no-referrer">
    <title><?= $en ? 'Unsubscribe' : 'Odhlášení odběru' ?> | IDS Advisory</title>
    <link rel="stylesheet" href="/admin/idsa-styles.css">
</head>
<body>
    <main class="main-container" style="max-width: 560px;">
        <div class="card">
            <div class="card-header"><h1 class="card-title"><?= $en ? 'News from IDS Advisory' : 'Novinky IDS Advisory' ?></h1></div>
            <div class="card-body">
                <p><?= $message ?></p>
                <?php if ($subscriber && !$done): ?>
                    <form method="post" class="form-actions">
                        <button type="submit" class="btn btn-primary"><?= $en ? 'Unsubscribe' : 'Odhlásit odběr' ?></button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>
