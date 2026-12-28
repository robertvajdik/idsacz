<?php
require __DIR__ . '/require_login.php';

$csrfField = '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
$error = '';
$emails = '';
$lang = 'cs';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $done = '';
    if (!csrf_valid()) {
        $error = 'The form has expired. Please try again.';
    } elseif (($_POST['action'] ?? '') === 'add') {
        $emails = (string)($_POST['emails'] ?? '');
        $lang = ($_POST['lang'] ?? '') === 'en' ? 'en' : 'cs';
        $list = preg_split('/[\s,;]+/', $emails, -1, PREG_SPLIT_NO_EMPTY);
        $invalid = array_filter($list, fn($email) => !filter_var($email, FILTER_VALIDATE_EMAIL));
        if (!$list) {
            $error = 'Enter at least one e-mail address.';
        } elseif ($invalid) {
            $error = 'Nothing was added. Invalid addresses: ' . implode(', ', $invalid);
        } else {
            // IGNORE skips known addresses, including people who have unsubscribed.
            $stmt = $conn->prepare('INSERT IGNORE INTO subscribers (email, lang, token) VALUES (?, ?, ?)');
            $added = 0;
            foreach ($list as $email) {
                $token = bin2hex(random_bytes(16));
                $stmt->bind_param('sss', $email, $lang, $token);
                $stmt->execute();
                $added += $stmt->affected_rows;
            }
            $skipped = count($list) - $added;
            $done = "Added: $added." . ($skipped ? " Skipped, already in the list or unsubscribed: $skipped." : '');
        }
    } elseif (($_POST['action'] ?? '') === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare('DELETE FROM subscribers WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $done = 'Subscriber deleted.';
    }

    if ($done) {
        $_SESSION['flash'] = $done;
        header('Location: subscribers.php');
        exit;
    }
}

$success = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
$subscribers = $conn->query('SELECT id, email, lang, created_at, unsubscribed_at FROM subscribers ORDER BY email')->fetch_all(MYSQLI_ASSOC);
$active = count(array_filter($subscribers, fn($s) => !$s['unsubscribed_at']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IDSA Subscribers</title>
    <link rel="stylesheet" href="idsa-styles.css">
    <link href="../images/favicon.ico" rel="icon" type="image/x-icon">
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="header-logo">IDSA</div>
            <div class="header-divider"></div>
            <div class="header-title">Subscribers</div>
            <?php include __DIR__ . '/nav.php'; ?>
        </div>
    </header>

    <main class="main-container">
        <?php if ($error): ?>
            <div class="alert error" role="alert"><?= htmlspecialchars($error) ?></div>
        <?php elseif ($success): ?>
            <div class="alert success" role="status"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header"><h2 class="card-title">Add Subscribers</h2></div>
            <div class="card-body">
                <form method="post">
                    <?= $csrfField ?>
                    <input type="hidden" name="action" value="add">
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label for="emails">E-mail addresses <span class="required">*</span></label>
                            <textarea id="emails" name="emails" required><?= htmlspecialchars($emails) ?></textarea>
                            <span class="form-help">One or more, separated by a new line, space, comma or semicolon. Add only people who agreed to receive news.</span>
                        </div>
                        <div class="form-group">
                            <label for="lang">Language of e-mails</label>
                            <select id="lang" name="lang">
                                <option value="cs">Czech</option>
                                <option value="en" <?= $lang === 'en' ? 'selected' : '' ?>>English</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Add</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2 class="card-title">Subscribers (<?= $active ?> active)</h2></div>
            <div class="card-body">
                <?php if (!$subscribers): ?>
                    <div class="empty-state"><h3>No subscribers yet</h3><p>Add the first addresses using the form above.</p></div>
                <?php endif; ?>
                <?php foreach ($subscribers as $s): ?>
                    <div class="user-row">
                        <div class="user-info">
                            <strong><?= htmlspecialchars($s['email']) ?></strong><br>
                            <small><?= $s['lang'] === 'en' ? 'English' : 'Czech' ?>,
                                <?= $s['unsubscribed_at']
                                    ? 'unsubscribed ' . date('M j, Y', strtotime($s['unsubscribed_at']))
                                    : 'added ' . date('M j, Y', strtotime($s['created_at'])) ?></small>
                        </div>
                        <form method="post" onsubmit="return confirm('Delete this subscriber?');">
                            <?= $csrfField ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $s['id'] ?>">
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>
</body>
</html>
