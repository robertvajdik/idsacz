<?php
require_once __DIR__ . '/auth.php';
start_admin_session();

if (current_admin($conn)) {
    header('Location: news.php');
    exit;
}

$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    if (login_admin($conn, $username, (string)($_POST['password'] ?? ''))) {
        header('Location: news.php');
        exit;
    }
    $error = 'Incorrect username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>IDSA Admin Login</title>
    <link rel="stylesheet" href="idsa-styles.css">
    <link href="../images/favicon.ico" rel="icon" type="image/x-icon">
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="header-logo">IDSA</div>
            <div class="header-divider"></div>
            <div class="header-title">Administration</div>
        </div>
    </header>

    <main class="main-container" style="max-width: 480px;">
        <?php if ($error): ?>
            <div class="alert error" role="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <div class="card">
            <div class="card-header">
                <h1 class="card-title">Log in</h1>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>" autocomplete="username" required autofocus>
                        </div>
                        <div class="form-group full-width">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" autocomplete="current-password" required>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Log in</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
