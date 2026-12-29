<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/recaptcha.php';
start_admin_session();

if (current_admin($conn)) {
    header('Location: index.php');
    exit;
}

// Lower than in the public forms, so that an administrator on a VPN is not locked out
const LOGIN_MIN_SCORE = 0.3;
const LOGIN_CHECK_ERRORS = [
    '' => '',
    'missing' => 'The robot check did not run. Turn on JavaScript, allow google.com and try again.',
    'expired' => 'The robot check has expired. Please log in again.',
    'robot' => 'Google thinks this could be a robot. Wait a moment and try again, or use another browser or network.',
    'config' => 'The reCAPTCHA secret in php/config.php is wrong.',
];

$recaptcha = recaptcha_config('recaptcha_login');
$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    if ($recaptcha) {
        $error = LOGIN_CHECK_ERRORS[recaptcha_check($recaptcha['secret'], $_POST['recaptcha_token'] ?? '', 'login', LOGIN_MIN_SCORE)];
    }
    if (!$error && login_admin($conn, $username, (string)($_POST['password'] ?? ''))) {
        header('Location: index.php');
        exit;
    }
    $error = $error ?: 'Incorrect username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<?php admin_head('Log in'); ?>
<body>
    <main class="main-container login">
        <img class="login-logo" src="../images/logo.svg" alt="IDS Advisory">
        <div class="alert error" id="error" role="alert" <?= $error ? '' : 'hidden' ?>><?= htmlspecialchars($error) ?></div>
        <form method="post" id="login">
            <input type="hidden" name="recaptcha_token">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>" autocomplete="username" autocapitalize="none" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required>
            </div>
            <button class="btn btn-primary">Log in</button>
        </form>
    </main>
    <?php if ($recaptcha): ?>
        <script src="<?= RECAPTCHA_SCRIPT_URL ?>?render=<?= urlencode($recaptcha['site_key']) ?>"></script>
        <script>
            // The token is valid for two minutes only, so ask for it when the form is sent
            const form = document.getElementById('login');
            const button = form.querySelector('button');
            const fail = message => {
                const box = document.getElementById('error');
                box.textContent = message;
                box.hidden = false;
                button.disabled = false;
            };
            form.addEventListener('submit', event => {
                event.preventDefault();
                if (!window.grecaptcha) {
                    fail('The robot check could not be loaded. Allow google.com in your browser and reload the page.');
                    return;
                }
                button.disabled = true;
                const refused = () => fail(
                    'Google does not accept the reCAPTCHA key on ' + location.hostname + '. Add this domain to the key at '
                    + 'google.com/recaptcha/admin, or set recaptcha_login to false in php/config.php.'
                );
                grecaptcha.ready(() => {
                    try {
                        grecaptcha.execute(<?= json_encode($recaptcha['site_key']) ?>, { action: 'login' })
                            .then(token => {
                                form.elements.recaptcha_token.value = token;
                                form.submit();
                            }, refused);
                    } catch {
                        refused();
                    }
                });
            });
        </script>
    <?php endif; ?>
</body>
</html>
