<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

require_once __DIR__ . '/vendor/autoload.php';
use Dotenv\Dotenv;

// Načtení .env proměnných
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$recaptchaSecret = getenv('RECAPTCHA_SECRET');
$recaptchaResponse = $_POST['recaptcha_token'] ?? '';

// Ověření reCAPTCHA v3
$verifyResponse = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$recaptchaSecret}&response={$recaptchaResponse}");
$responseData = json_decode($verifyResponse);

if (!$responseData->success || $responseData->score < 0.5 || $responseData->action !== 'submit') {
    echo 'Ověření reCAPTCHA selhalo. Zkuste to prosím znovu.';
    exit;
}

// Validace vstupů
$name = htmlspecialchars(strip_tags(trim($_POST['name'] ?? '')));
$subject = htmlspecialchars(strip_tags(trim($_POST['subject'] ?? 'Bez předmětu')));
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$message = htmlspecialchars(strip_tags(trim($_POST['message'] ?? '')));

$domain = $_SERVER["SERVER_NAME"];

if (!$name || !$email || !$message) {
    echo 'Zpráva nebyla odeslána – neplatné vstupy.';
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $mail = new PHPMailer(true);

    try {
        // SMTP konfigurace
        $mail->isSMTP();
        $mail->Host       =  getenv('SMTP_HOST'); //wes1-smtp.wedos.net
        $mail->SMTPAuth   = true;
        $mail->Username   =  getenv('SMTP_USER');
        $mail->Password   =  getenv('SMTP_PASS');
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';
        //$mail->SMTPDebug  = 2;

        $mail->setFrom('info@idsa.cz', 'Webový formulář');
        $mail->addAddress('info@idsa.cz');
        $mail->addReplyTo($email, $name);

        $mail->isHTML(false);
        $mail->Subject = 'Zpráva z kontaktního formuláře: ' . $subject;
        $mail->Body    = "Jméno: $name\nEmail: $email\n\nZpráva:\n$message";

        $mail->send();
        echo "Zpráva byla úspěšně odeslána / Message was succefuly send.";
    } catch (Exception $e) {
        echo "Zprávu se nepodařilo odeslat. Chyba: {$mail->ErrorInfo}";
    }
}
?>