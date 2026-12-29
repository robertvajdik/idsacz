<?php
// Builds and sends news e-mails to subscribers. Included by subscribers.php and news_send.php.
use PHPMailer\PHPMailer\Exception as MailException;
use PHPMailer\PHPMailer\PHPMailer;

require_once __DIR__ . '/../php/mailer.php';

require_once __DIR__ . '/../php/seo.php'; // SITE_URL, news_url()
// Websites running this code. Each has its own database, so links that confirm or cancel
// a subscription must lead back to the same one.
const SITE_HOSTS = ['www.idsa.cz', 'idsa.cz', 'www.idsa.eu', 'idsa.eu', 'idsa.basketub.cz'];
// Office 365 accepts about 30 messages per minute from one mailbox.
const SEND_BATCH_SIZE = 10;
const EMAIL_LOGO = 'images/logo-email.png'; // PNG, mail programs do not show SVG
// With the PHP function mail() Český hosting recommends at most 200 messages per hour.
define('SEND_BATCH_PAUSE_SECONDS', mail_config()['smtp_auth'] === 'php' ? 180 : 20);

/** Address of the website in use. Unknown host names are ignored, visitors can forge them. */
function site_url(): string
{
    $host = strtolower($_SERVER['HTTP_HOST'] ?? '');
    return in_array($host, SITE_HOSTS, true) ? "https://$host" : SITE_URL;
}

function newsletter_mailer(): PHPMailer
{
    $mail = create_mailer();
    $mail->SMTPKeepAlive = true; // one connection for the whole batch
    return $mail;
}

/** The common look of our e-mails, with the logo. $content is HTML. */
function email_html_page(string $lang, string $content): string
{
    return '<!DOCTYPE html><html lang="' . $lang . '"><body style="margin:0;padding:24px;background:#f8fafc;font-family:Arial,sans-serif;color:#1e293b;line-height:1.6;">'
        . '<div style="max-width:600px;margin:0 auto;background:#ffffff;padding:32px;border:1px solid #e2e8f0;">'
        . '<p style="margin:0 0 24px;"><img src="cid:logo" width="100" height="79" alt="IDS Advisory" style="display:block;border:0;"></p>'
        . $content . '</div></body></html>';
}

/** Puts the e-mail (subject, html, text) into $mail. The logo travels inside, because many programs block pictures from the web. */
function fill_mail(PHPMailer $mail, array $email): void
{
    if (is_file(__DIR__ . '/../' . EMAIL_LOGO) && !$mail->inlineImageExists()) {
        $mail->addEmbeddedImage(__DIR__ . '/../' . EMAIL_LOGO, 'logo', 'ids-advisory.png');
    }
    $mail->isHTML(true);
    $mail->Subject = $email['subject'];
    $mail->Body = $email['html'];
    $mail->AltBody = $email['text'];
}

/** Returns subject, html and text of the e-mail in the subscriber's language. */
function news_email(array $news, string $lang, string $unsubscribeUrl): array
{
    $en = $lang === 'en';
    $suffix = $en ? '_EN' : '_CZ';
    $title = $news['message_title' . $suffix];
    $body = $news['message_long' . $suffix] ?: $news['message_short' . $suffix];
    $url = news_url($news, $en ? 'en' : 'cs');
    $more = $en ? 'Read on our website' : 'Přečíst na našem webu';
    $why = $en
        ? 'You are receiving this e-mail because you subscribed to news from IDS Advisory s.r.o.'
        : 'Tento e-mail dostáváte, protože odebíráte novinky společnosti IDS Advisory s.r.o.';
    $unsubscribe = $en ? 'Unsubscribe' : 'Odhlásit odběr';
    $privacy = $en ? 'Personal data protection' : 'Ochrana osobních údajů';
    $privacyUrl = site_url() . '/privacy.php?lang=' . ($en ? 'en' : 'cs');

    $h = 'htmlspecialchars';
    $html = email_html_page($en ? 'en' : 'cs', '<h1 style="font-size:22px;line-height:1.3;margin:0 0 16px;color:#1e3a8a;">' . $h($title) . '</h1>'
        . '<p style="margin:0 0 24px;">' . nl2br($h($body)) . '</p>'
        . '<p style="margin:0 0 32px;"><a href="' . $h($url) . '" style="color:#1e3a8a;font-weight:bold;">' . $more . '</a></p>'
        . '<p style="margin:0;padding-top:16px;border-top:1px solid #e2e8f0;font-size:12px;color:#64748b;">' . $why
        . '<br><a href="' . $h($unsubscribeUrl) . '" style="color:#64748b;">' . $unsubscribe . '</a> | <a href="' . $h($privacyUrl) . '" style="color:#64748b;">' . $privacy . '</a></p>');
    $text = "$title\n\n$body\n\n$more: $url\n\n--\n$why\n$unsubscribe: $unsubscribeUrl\n$privacy: $privacyUrl\n";

    return ['subject' => $title, 'html' => $html, 'text' => $text];
}

/** Counts of active subscribers for one article: waiting, sent, failed. */
function delivery_counts(mysqli $conn, int $newsId): array
{
    $stmt = $conn->prepare(
        'SELECT COALESCE(SUM(s.unsubscribed_at IS NULL AND d.news_id IS NULL), 0) AS waiting,
                COALESCE(SUM(d.news_id IS NOT NULL AND d.error IS NULL), 0) AS sent,
                COALESCE(SUM(s.unsubscribed_at IS NULL AND d.error IS NOT NULL), 0) AS failed
         FROM subscribers s
         LEFT JOIN news_deliveries d ON d.subscriber_id = s.id AND d.news_id = ?'
    );
    $stmt->bind_param('i', $newsId);
    $stmt->execute();
    return array_map('intval', $stmt->get_result()->fetch_assoc());
}

/**
 * Sends the article to the next few subscribers who have not received it yet.
 * Every result is stored immediately, so sending can be interrupted and resumed.
 * Throws if the mail server cannot be reached; nobody is marked as failed then.
 */
function send_news_batch(mysqli $conn, array $news): void
{
    $newsId = (int)$news['id'];
    $limit = SEND_BATCH_SIZE;
    $stmt = $conn->prepare(
        'SELECT s.id, s.email, s.lang, s.token FROM subscribers s
         LEFT JOIN news_deliveries d ON d.subscriber_id = s.id AND d.news_id = ?
         WHERE s.unsubscribed_at IS NULL AND d.news_id IS NULL
         ORDER BY s.id LIMIT ?'
    );
    $stmt->bind_param('ii', $newsId, $limit);
    $stmt->execute();
    $recipients = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    if (!$recipients) {
        return;
    }

    $mail = newsletter_mailer();
    if ($mail->Mailer === 'smtp') {
        $mail->smtpConnect();
    }
    $log = $conn->prepare('INSERT INTO news_deliveries (news_id, subscriber_id, error) VALUES (?, ?, ?)');

    foreach ($recipients as $recipient) {
        $error = null;
        try {
            $unsubscribeUrl = site_url() . '/unsubscribe.php?token=' . $recipient['token'];
            $email = news_email($news, $recipient['lang'], $unsubscribeUrl);
            $mail->clearAddresses();
            $mail->clearCustomHeaders();
            $mail->addAddress($recipient['email']);
            $mail->addCustomHeader('List-Unsubscribe', "<$unsubscribeUrl>");
            $mail->addCustomHeader('List-Unsubscribe-Post', 'List-Unsubscribe=One-Click');
            fill_mail($mail, $email);
            $mail->send();
        } catch (MailException $e) {
            $error = mb_substr($e->getMessage(), 0, 500);
        }
        $log->bind_param('iis', $newsId, $recipient['id'], $error);
        $log->execute();
    }
    $mail->smtpClose();
}
