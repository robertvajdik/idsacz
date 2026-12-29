<?php
// Sends one test e-mail with the same settings as the newsletter and shows the server's answer.
require __DIR__ . '/require_login.php';
require __DIR__ . '/newsletter.php';
require __DIR__ . '/layout.php';

use PHPMailer\PHPMailer\Exception as MailException;
use PHPMailer\PHPMailer\SMTP;

$news = $conn->query('SELECT * FROM news ORDER BY date DESC, id DESC')->fetch_all(MYSQLI_ASSOC);
$news = array_column($news, null, 'id');

$to = trim((string)($_POST['to'] ?? ''));
$newsId = (int)($_POST['news'] ?? $_GET['news'] ?? 0);
$lang = ($_POST['lang'] ?? '') === 'en' ? 'en' : 'cs';
$error = '';
$sent = false;
$log = [];

$mail = null;
$config = [];
if (!is_file(__DIR__ . '/../php/config.php')) {
    $error = 'The file php/config.php with the mail login is missing on this server.';
} else {
    $config = mail_config();
    $error = mail_config_error($config);
    $mail = $error ? null : newsletter_mailer();
}

if ($mail && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $error = 'The page has expired. Please try again.';
    } elseif (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid e-mail address.';
    } elseif ($newsId && !isset($news[$newsId])) {
        $error = 'That article no longer exists.';
    } else {
        session_write_close(); // do not block other admin pages while waiting for the server
        set_time_limit(120);
        // At this level PHPMailer hides the login. Lines of the message itself are left out.
        $mail->SMTPDebug = SMTP::DEBUG_CONNECTION;
        $mail->Debugoutput = function (string $line) use (&$log) {
            $line = preg_replace('/(AUTH XOAUTH2) .*/s', '$1 [token hidden]', trim($line));
            if (!str_starts_with($line, 'CLIENT -> SERVER:')
                || preg_match('/^CLIENT -> SERVER: (EHLO|HELO|STARTTLS|AUTH|MAIL FROM|RCPT TO|DATA$|QUIT|RSET|\[?<?credentials)/i', $line)) {
                $log[] = $line;
            }
        };
        $started = microtime(true);
        try {
            $mail->addAddress($to);
            if ($newsId) {
                $email = news_email($news[$newsId], $lang, SITE_URL . '/unsubscribe.php?token=test');
                fill_mail($mail, ['subject' => '[Test] ' . $email['subject']] + $email);
            } else {
                $text = "This is a test e-mail from the IDSA admin.\n\n"
                    . "If you can read it, sending works. Czech accents: příliš žluťoučký kůň úpěl ďábelské ódy.\n\n"
                    . 'Sent ' . date('j M Y H:i:s') . "\n";
                fill_mail($mail, [
                    'subject' => '[Test] IDSA admin: příliš žluťoučký kůň',
                    'text' => $text,
                    'html' => email_html_page('en', '<p style="margin:0;">' . nl2br(htmlspecialchars(trim($text))) . '</p>'),
                ]);
            }
            $mail->send();
            $mail->smtpClose();
            $sent = true;
        } catch (MailException $e) {
            $error = 'Not sent. ' . $e->getMessage();
        }
        $seconds = round(microtime(true) - $started, 1);
    }
}

admin_header('Mail test', 'mail_test', $error);
?>
<?php if ($sent): ?>
    <div class="alert success" role="status">The mail server accepted the e-mail for <?= htmlspecialchars($to) ?> in <?= $seconds ?> s. If it does not arrive in a few minutes, check the spam folder.</div>
<?php endif; ?>

<div class="card">
    <div class="card-header"><h2 class="card-title">Send a test e-mail</h2></div>
    <div class="card-body">
        <form method="post" action="mail_test.php">
            <?= csrf_field() ?>
            <div class="form-grid">
                <div class="form-group">
                    <label for="to">Send to</label>
                    <input type="email" id="to" name="to" value="<?= htmlspecialchars($to) ?>" autocomplete="email" required>
                </div>
                <div class="form-group">
                    <label for="news">Content</label>
                    <select id="news" name="news">
                        <option value="0">Short test message</option>
                        <?php foreach ($news as $row): ?>
                            <option value="<?= (int)$row['id'] ?>" <?= (int)$row['id'] === $newsId ? 'selected' : '' ?>>Article: <?= htmlspecialchars($row['message_title_CZ']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="lang">Article language</label>
                    <select id="lang" name="lang">
                        <option value="cs">Czech</option>
                        <option value="en" <?= $lang === 'en' ? 'selected' : '' ?>>English</option>
                    </select>
                </div>
            </div>
            <p class="form-help">Only this address gets the e-mail. The article is not marked as sent, and its unsubscribe link does nothing.</p>
            <div class="form-actions"><button class="btn btn-primary" <?= $mail ? '' : 'disabled' ?>>Send test</button></div>
        </form>
    </div>
</div>

<?php if ($log): ?>
    <div class="card">
        <div class="card-header"><h2 class="card-title">Conversation with the mail server</h2></div>
        <div class="card-body"><pre class="mail-log" tabindex="0"><?= htmlspecialchars(implode("\n", $log)) ?></pre></div>
    </div>
<?php endif; ?>

<?php if ($config): ?>
    <div class="card">
        <div class="card-header"><h2 class="card-title">Mail settings</h2></div>
        <div class="card-body">
            <?php if ($config['smtp_auth'] === 'php'): ?>
            <p>Sent with the PHP function mail(), without a mail server login</p>
            <?php else: ?>
            <p>Server: <?= htmlspecialchars("{$config['smtp_host']}, port {$config['smtp_port']}") ?></p>
            <p>Login method: <?= htmlspecialchars(['password' => 'password', 'microsoft' => 'Microsoft OAuth', 'none' => 'no login'][$config['smtp_auth']] ?? $config['smtp_auth']) ?></p>
            <p>Mailbox: <?= htmlspecialchars($config['smtp_username']) ?></p>
            <?php endif; ?>
            <p>Sender: <?= htmlspecialchars($config['mail_from']) ?></p>
            <p class="form-help">Change them in the file php/config.php on the server.</p>
        </div>
    </div>
<?php endif; ?>
<?php admin_footer(); ?>
