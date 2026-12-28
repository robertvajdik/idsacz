<?php
require __DIR__ . '/require_login.php';
require __DIR__ . '/layout.php';

if (isset($_GET['export'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="subscribers-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['email', 'language', 'added', 'unsubscribed'], ';', '"', '');
    foreach ($conn->query('SELECT email, lang, created_at, unsubscribed_at FROM subscribers ORDER BY email') as $row) {
        // Addresses may start with = + - @, which Excel would run as a formula
        $row['email'] = preg_replace('/^(?=[=+\-@])/', "'", $row['email']);
        fputcsv($out, $row, ';', '"', '');
    }
    exit;
}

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
        // Also remove the sign-up record from the website, so nothing about the person stays
        $stmt = $conn->prepare('DELETE r FROM subscription_requests r JOIN subscribers s ON s.email = r.email WHERE s.id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt = $conn->prepare('DELETE FROM subscribers WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $done = 'Subscriber deleted.';
    } elseif (($_POST['action'] ?? '') === 'language') {
        $id = (int)($_POST['id'] ?? 0);
        $newLang = ($_POST['lang'] ?? '') === 'en' ? 'en' : 'cs';
        $stmt = $conn->prepare('UPDATE subscribers SET lang = ? WHERE id = ?');
        $stmt->bind_param('si', $newLang, $id);
        $stmt->execute();
        $done = 'Language changed to ' . ($newLang === 'en' ? 'English.' : 'Czech.');
    }

    if ($done) {
        redirect_with('subscribers.php', $done);
    }
}

$subscribers = $conn->query('SELECT id, email, lang, created_at, unsubscribed_at FROM subscribers ORDER BY email')->fetch_all(MYSQLI_ASSOC);
$active = count(array_filter($subscribers, fn($s) => !$s['unsubscribed_at']));
admin_header('Subscribers', 'subscribers', $error, $subscribers ? '<a class="btn" href="?export=1">Export CSV</a>' : '');
?>
<div class="card">
    <div class="card-header"><h2 class="card-title">Add subscribers</h2></div>
    <div class="card-body">
        <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="add">
            <div class="form-grid">
                <div class="form-group full-width">
                    <label for="emails">E-mail addresses</label>
                    <textarea id="emails" name="emails" inputmode="email" autocapitalize="none" required><?= htmlspecialchars($emails) ?></textarea>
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
            <div class="form-actions"><button class="btn btn-primary">Add subscribers</button></div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h2 class="card-title"><?= $active ?> active<?= count($subscribers) > $active ? ', ' . (count($subscribers) - $active) . ' unsubscribed' : '' ?></h2></div>
    <div class="card-body">
        <?php if ($subscribers): ?>
            <div class="list-tools">
                <input type="search" data-filter="#subscribers" placeholder="Search by address" aria-label="Search subscribers">
            </div>
            <ul class="list" id="subscribers">
                <?php foreach ($subscribers as $s): ?>
                    <li class="row">
                        <div class="row-main">
                            <strong><?= htmlspecialchars($s['email']) ?></strong>
                            <div class="row-meta">
                                <?php if ($s['unsubscribed_at']): ?>
                                    <span class="is-bad">Unsubscribed <?= date('j M Y', strtotime($s['unsubscribed_at'])) ?></span>
                                <?php else: ?>
                                    <span>Added <?= date('j M Y', strtotime($s['created_at'])) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="row-actions">
                            <form method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="language">
                                <input type="hidden" name="id" value="<?= $s['id'] ?>">
                                <select name="lang" data-autosubmit aria-label="Language for <?= htmlspecialchars($s['email']) ?>">
                                    <option value="cs">Czech</option>
                                    <option value="en" <?= $s['lang'] === 'en' ? 'selected' : '' ?>>English</option>
                                </select>
                                <noscript><button class="btn">Save</button></noscript>
                            </form>
                            <form method="post" data-confirm="Delete this subscriber?">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $s['id'] ?>">
                                <button class="btn btn-danger">Delete</button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p class="empty-state" id="no-match" hidden>No address matches.</p>
        <?php else: ?>
            <p class="empty-state">No subscribers yet. Add the first addresses above.</p>
        <?php endif; ?>
    </div>
</div>
<?php admin_footer(); ?>
