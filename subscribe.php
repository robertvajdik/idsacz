<?php
// News subscription from the website footer, in two steps:
// 1. The form sends the address here and we e-mail a confirmation link to it.
// 2. The link shows a button and only pressing it subscribes the person. Opening the link
//    is not enough, because mail scanners open links automatically.
require __DIR__ . '/admin/auth.php';
require __DIR__ . '/admin/newsletter.php';
require_once __DIR__ . '/admin/recaptcha.php';

const REQUEST_VALID_DAYS = 7;
const REQUESTS_PER_HOUR_FROM_IP = 5;
const SUBSCRIBE_MIN_SCORE = 0.5; // reCAPTCHA: 0 is surely a robot, 1 surely a person
const REQUESTS_PER_HOUR_TOTAL = 60; // protects the mailbox if somebody abuses the form

/** Finds typing errors and made-up addresses before we send anything to them. */
function domain_receives_mail(string $email): bool
{
    $domain = substr(strrchr($email, '@'), 1) . '.';
    return checkdnsrr($domain, 'MX') || checkdnsrr($domain, 'A') || checkdnsrr($domain, 'AAAA');
}

function is_active_subscriber(mysqli $conn, string $email): bool
{
    $stmt = $conn->prepare('SELECT 1 FROM subscribers WHERE email = ? AND unsubscribed_at IS NULL');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    return (bool)$stmt->get_result()->num_rows;
}

/** Stores the request and e-mails the confirmation link. Returns false if it could not be sent. */
function request_subscription(mysqli $conn, string $email, string $lang, string $ip): bool
{
    $token = bin2hex(random_bytes(16));
    $stmt = $conn->prepare(
        'INSERT INTO subscription_requests (email, lang, token, ip) VALUES (?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE lang = VALUES(lang), token = VALUES(token), ip = VALUES(ip), created_at = NOW(), confirmed_at = NULL'
    );
    $stmt->bind_param('ssss', $email, $lang, $token, $ip);
    $stmt->execute();

    $url = site_url() . '/subscribe.php?token=' . $token;
    $privacy = site_url() . '/privacy.php?lang=' . $lang;
    try {
        $mail = newsletter_mailer();
        $mail->addAddress($email);
        if ($lang === 'en') {
            $subject = 'Confirm your subscription to IDS Advisory news';
            $text = "Hello,\n\nplease confirm that you want to receive news from IDS Advisory at this address:\n\n$url\n\n"
                . "The link is valid for " . REQUEST_VALID_DAYS . " days. If you did not ask for this, ignore this e-mail and we will not write again.\n\nHow we protect your personal data: $privacy\n\nIDS Advisory s.r.o.\n";
        } else {
            $subject = 'Potvrďte odběr novinek IDS Advisory';
            $text = "Dobrý den,\n\npotvrďte prosím, že chcete na tuto adresu dostávat novinky IDS Advisory:\n\n$url\n\n"
                . "Odkaz platí " . REQUEST_VALID_DAYS . " dní. Pokud jste o odběr nežádali, e-mail ignorujte a nic dalšího vám nepošleme.\n\nJak chráníme vaše osobní údaje: $privacy\n\nIDS Advisory s.r.o.\n";
        }
        // The same text as HTML, with the logo and links that can be clicked
        $html = preg_replace('~https?://[^\s<]+~', '<a href="$0" style="color:#1e3a8a;">$0</a>', nl2br(htmlspecialchars(trim($text))));
        fill_mail($mail, ['subject' => $subject, 'text' => $text, 'html' => email_html_page($lang === 'en' ? 'en' : 'cs', "<p style=\"margin:0;overflow-wrap:break-word;\">$html</p>")]);
        $mail->send();
        $mail->smtpClose();
        return true;
    } catch (PHPMailer\PHPMailer\Exception $e) {
        error_log('Subscription e-mail not sent: ' . $e->getMessage());
        // Forget the request, so that the person can try again at once
        $stmt = $conn->prepare('DELETE FROM subscription_requests WHERE token = ?');
        $stmt->bind_param('s', $token);
        $stmt->execute();
        return false;
    }
}

function confirm_subscription(mysqli $conn, array $request): void
{
    $conn->begin_transaction();
    $stmt = $conn->prepare('UPDATE subscription_requests SET confirmed_at = NOW() WHERE token = ?');
    $stmt->bind_param('s', $request['token']);
    $stmt->execute();
    $token = bin2hex(random_bytes(16)); // for the unsubscribe link
    $stmt = $conn->prepare(
        'INSERT INTO subscribers (email, lang, token) VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE lang = VALUES(lang), unsubscribed_at = NULL'
    );
    $stmt->bind_param('sss', $request['email'], $request['lang'], $token);
    $stmt->execute();
    $conn->commit();
}

$en = ($_POST['lang'] ?? '') === 'en';
$showButton = false;
$status = 200;

if (isset($_GET['token'])) {
    // Step 2: the link from the e-mail
    $token = is_string($_GET['token']) ? $_GET['token'] : '';
    $days = REQUEST_VALID_DAYS;
    $stmt = $conn->prepare('SELECT email, lang, token, confirmed_at FROM subscription_requests WHERE token = ? AND (confirmed_at IS NOT NULL OR created_at > NOW() - INTERVAL ? DAY)');
    $stmt->bind_param('si', $token, $days);
    $stmt->execute();
    $request = $stmt->get_result()->fetch_assoc();
    $en = $request && $request['lang'] === 'en';

    if ($request && !$request['confirmed_at'] && $_SERVER['REQUEST_METHOD'] === 'POST') {
        confirm_subscription($conn, $request);
        $request['confirmed_at'] = 'now';
    }
    if (!$request || ($request['confirmed_at'] && !is_active_subscriber($conn, $request['email']))) {
        $status = 404;
        $en = false;
        $message = 'Odkaz už neplatí. Zadejte prosím svůj e-mail znovu v patičce webu. / This link is no longer valid. Please enter your e-mail in the website footer again.';
    } elseif ($request['confirmed_at']) {
        $message = $en ? "Done. We will send our news to {$request['email']}." : "Hotovo. Novinky budeme posílat na {$request['email']}.";
    } else {
        $showButton = true;
        $message = $en ? "Do you want to receive our news at {$request['email']}?" : "Chcete dostávat naše novinky na adresu {$request['email']}?";
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Step 1: the form in the footer
    $email = trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : '');
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $recaptcha = recaptcha_config('recaptcha_newsletter');
    // The same answer for every valid address, so nobody can find out who subscribes
    $message = $en
        ? "Check your inbox. If $email is not subscribed yet, we have sent it a confirmation link. Nothing there? Look in the spam folder."
        : "Podívejte se do e-mailu. Pokud adresa $email ještě novinky neodebírá, poslali jsme na ni potvrzovací odkaz. Nic nepřišlo? Zkontrolujte složku spam.";

    if (!empty($_POST['website'])) {
        // Field hidden from people, so only a robot filled it in. Do nothing.
    } elseif (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $status = 422;
        $message = $en ? 'This is not a valid e-mail address. Go back and check it.' : 'Tohle není platná e-mailová adresa. Vraťte se zpět a zkontrolujte ji.';
    } elseif ($recaptcha && ($problem = recaptcha_check($recaptcha['secret'], $_POST['recaptcha_token'] ?? '', 'newsletter', SUBSCRIBE_MIN_SCORE))) {
        $status = 403;
        $message = $problem === 'missing'
            ? ($en ? 'The robot check did not run. Turn on JavaScript in your browser, go back and try again.' : 'Kontrola proti robotům neproběhla. Zapněte v prohlížeči JavaScript, vraťte se zpět a zkuste to znovu.')
            : ($en ? 'The robot check failed. Go back and try again, or write to info@idsa.cz.' : 'Kontrola proti robotům se nezdařila. Vraťte se zpět a zkuste to znovu, nebo napište na info@idsa.cz.');
    } elseif (!domain_receives_mail($email)) {
        $status = 422;
        $message = $en ? 'This e-mail domain does not exist. Go back and check the address.' : 'Doména tohoto e-mailu neexistuje. Vraťte se zpět a zkontrolujte adresu.';
    } else {
        $conn->query('DELETE FROM subscription_requests WHERE confirmed_at IS NULL AND created_at < NOW() - INTERVAL ' . REQUEST_VALID_DAYS . ' DAY');
        $stmt = $conn->prepare(
            'SELECT COUNT(*) AS total, COALESCE(SUM(ip = ?), 0) AS from_ip, COALESCE(SUM(email = ?), 0) AS same
             FROM subscription_requests WHERE created_at > NOW() - INTERVAL 1 HOUR'
        );
        $stmt->bind_param('ss', $ip, $email);
        $stmt->execute();
        $recent = $stmt->get_result()->fetch_assoc();

        if ($recent['same'] || is_active_subscriber($conn, $email)) {
            // Already asked within an hour, or already subscribed: no second e-mail
        } elseif ($recent['from_ip'] >= REQUESTS_PER_HOUR_FROM_IP || $recent['total'] >= REQUESTS_PER_HOUR_TOTAL) {
            $status = 429;
            $message = $en ? 'Too many requests. Please try again in an hour.' : 'Příliš mnoho žádostí. Zkuste to prosím za hodinu.';
        } elseif (!request_subscription($conn, $email, $en ? 'en' : 'cs', $ip)) {
            $status = 503;
            $message = $en ? 'The confirmation e-mail could not be sent. Please try again later.' : 'Potvrzovací e-mail se nepodařilo odeslat. Zkuste to prosím později.';
        }
    }
} else {
    header('Location: ' . SITE_PATH . '/');
    exit;
}

$home = SHORT_URLS ? ($en ? '/en/' : '/cs/') : seo_url('index', $en ? 'en' : 'cs');
http_response_code($status);
header('Cache-Control: no-store');
?>
<!DOCTYPE html>
<html lang="<?= $en ? 'en' : 'cs' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <meta name="referrer" content="no-referrer">
    <title><?= $en ? 'News subscription' : 'Odběr novinek' ?> | IDS Advisory</title>
    <link rel="stylesheet" href="admin/idsa-styles.css">
</head>
<body>
    <main class="main-container" style="max-width: 560px;">
        <a href="<?= $home ?>"><img class="login-logo" src="images/logo.svg" alt="IDS Advisory"></a>
        <div class="card">
            <div class="card-header"><h1 class="card-title"><?= $en ? 'News from IDS Advisory' : 'Novinky IDS Advisory' ?></h1></div>
            <div class="card-body">
                <p role="status" style="overflow-wrap: anywhere;"><?= htmlspecialchars($message) ?></p>
                <?php if ($showButton): ?>
                    <p class="form-help"><?= $en
                        ? 'By pressing the button you agree that IDS Advisory s.r.o. will send news to this address. You can withdraw your consent at any time with the link in every e-mail.'
                        : 'Stisknutím tlačítka souhlasíte, aby vám IDS Advisory s.r.o. na tuto adresu posílala novinky. Souhlas můžete kdykoli odvolat odkazem v každém e-mailu.' ?>
                        <a href="<?= privacy_link($en ? 'en' : 'cs') ?>" target="_blank" rel="noopener"><?= $en ? 'Personal data protection' : 'Ochrana osobních údajů' ?></a></p>
                    <form method="post" class="form-actions">
                        <button type="submit" class="btn btn-primary"><?= $en ? 'Yes, subscribe' : 'Ano, odebírat' ?></button>
                    </form>
                <?php else: ?>
                    <p class="form-actions"><a class="btn" href="<?= $home ?>"><?= $en ? 'Back to the website' : 'Zpět na web' ?></a></p>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>
