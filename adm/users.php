<?php
require __DIR__ . '/require_login.php';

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
        $_SESSION['flash'] = $done;
        header('Location: users.php');
        exit;
    }
}

$success = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
$users = $conn->query('SELECT id, username, created_at, last_login_at FROM admin_users ORDER BY username')->fetch_all(MYSQLI_ASSOC);
$csrfField = '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IDSA Admin Users</title>
    <link rel="stylesheet" href="idsa-styles.css">
    <link href="../images/favicon.ico" rel="icon" type="image/x-icon">
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="header-logo">IDSA</div>
            <div class="header-divider"></div>
            <div class="header-title">Admin Users</div>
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
            <div class="card-header">
                <h2 class="card-title">Add User</h2>
            </div>
            <div class="card-body">
                <form method="post">
                    <?= $csrfField ?>
                    <input type="hidden" name="action" value="create">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="username">Username <span class="required">*</span></label>
                            <input type="text" id="username" name="username" value="<?= htmlspecialchars($newUsername) ?>" maxlength="64" autocomplete="off" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password <span class="required">*</span></label>
                            <input type="password" id="password" name="password" minlength="<?= PASSWORD_MIN_LENGTH ?>" autocomplete="new-password" required>
                            <span class="form-help">At least <?= PASSWORD_MIN_LENGTH ?> characters</span>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Add User</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Users</h2>
            </div>
            <div class="card-body">
                <?php foreach ($users as $user): ?>
                    <?php $isSelf = (int)$user['id'] === (int)$currentAdmin['id']; ?>
                    <div class="user-row">
                        <div class="user-info">
                            <strong><?= htmlspecialchars($user['username']) ?></strong><?= $isSelf ? ' (you)' : '' ?><br>
                            <small>Created <?= date('M j, Y', strtotime($user['created_at'])) ?>,
                                <?= $user['last_login_at'] ? 'last login ' . date('M j, Y H:i', strtotime($user['last_login_at'])) : 'never logged in' ?></small>
                        </div>
                        <form method="post">
                            <?= $csrfField ?>
                            <input type="hidden" name="action" value="password">
                            <input type="hidden" name="id" value="<?= $user['id'] ?>">
                            <input type="password" name="password" placeholder="New password" aria-label="New password for <?= htmlspecialchars($user['username']) ?>" minlength="<?= PASSWORD_MIN_LENGTH ?>" autocomplete="new-password" required>
                            <button type="submit" class="btn btn-secondary">Change</button>
                        </form>
                        <?php if (!$isSelf): ?>
                            <form method="post" onsubmit="return confirm('Delete this user?');">
                                <?= $csrfField ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>
</body>
</html>
