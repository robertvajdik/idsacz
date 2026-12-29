<?php
require __DIR__ . '/require_login.php';
require __DIR__ . '/layout.php';

$error = '';
$newUsername = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $password = (string)($_POST['password'] ?? '');
    $done = '';

    if (!csrf_valid()) {
        $error = 'The form has expired. Please try again.';
    } elseif ($action === 'create') {
        $newUsername = trim((string)($_POST['username'] ?? ''));
        $error = username_error($newUsername) ?? password_error($password) ?? '';
        if (!$error) {
            try {
                create_admin($conn, $newUsername, $password);
                $done = "User $newUsername created.";
            } catch (mysqli_sql_exception $e) {
                if ($e->getCode() !== 1062) { // duplicate key
                    throw $e;
                }
                $error = "User $newUsername already exists.";
            }
        }
    } elseif (!($target = find_admin($conn, 'id', $id))) {
        $error = 'This user no longer exists.';
    } elseif ($action === 'password') {
        $error = password_error($password) ?? '';
        if (!$error) {
            set_admin_password($conn, $id, $password);
            if ($id === (int)$currentAdmin['id']) {
                remember_admin(find_admin($conn, 'id', $id)); // stay logged in here
            }
            $done = "Password of {$target['username']} changed.";
        }
    } elseif ($action === 'delete') {
        // Not deleting yourself also guarantees that one admin always remains.
        if ($id === (int)$currentAdmin['id']) {
            $error = 'You cannot delete your own account.';
        } else {
            $stmt = $conn->prepare('DELETE FROM admin_users WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $done = "User {$target['username']} deleted.";
        }
    }

    if ($done) {
        redirect_with('users.php', $done);
    }
}

$users = $conn->query('SELECT id, username, created_at, last_login_at FROM admin_users ORDER BY username')->fetch_all(MYSQLI_ASSOC);
admin_header('Users', 'users', $error);
?>
<div class="card">
    <div class="card-body">
        <ul class="list">
            <?php foreach ($users as $user): ?>
                <?php $isSelf = (int)$user['id'] === (int)$currentAdmin['id']; ?>
                <li class="row">
                    <div class="row-main">
                        <strong><?= htmlspecialchars($user['username']) ?></strong><?= $isSelf ? ' (you)' : '' ?>
                        <div class="row-meta">
                            <span>Added <?= date('j M Y', strtotime($user['created_at'])) ?></span>
                            <span><?= $user['last_login_at'] ? 'Last login ' . date('j M Y H:i', strtotime($user['last_login_at'])) : 'Never logged in' ?></span>
                        </div>
                    </div>
                    <form method="post" class="grow">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="password">
                        <input type="hidden" name="id" value="<?= $user['id'] ?>">
                        <input type="password" name="password" placeholder="New password" aria-label="New password for <?= htmlspecialchars($user['username']) ?>" minlength="<?= PASSWORD_MIN_LENGTH ?>" autocomplete="new-password" required>
                        <button class="btn">Change</button>
                    </form>
                    <?php if (!$isSelf): ?>
                        <form method="post" data-confirm="Delete this user?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $user['id'] ?>">
                            <button class="btn btn-danger">Delete</button>
                        </form>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

<div class="card">
    <div class="card-header"><h2 class="card-title">Add user</h2></div>
    <div class="card-body">
        <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="create">
            <div class="form-grid">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?= htmlspecialchars($newUsername) ?>" maxlength="64" autocomplete="off" autocapitalize="none" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" minlength="<?= PASSWORD_MIN_LENGTH ?>" autocomplete="new-password" required>
                    <span class="form-help">At least <?= PASSWORD_MIN_LENGTH ?> characters</span>
                </div>
            </div>
            <div class="form-actions"><button class="btn btn-primary">Add user</button></div>
        </form>
    </div>
</div>
<?php admin_footer(); ?>
