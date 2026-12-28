<?php
$config = require 'config.php';

use PHPMailer\PHPMailer\Exception;

require 'mailer.php';

$recaptchaSecret = $config['recaptcha_secret'];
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
    try {
        $mail = create_mailer(); // nastavení je v config.php
        $mail->setFrom($mail->From, 'Webový formulář');
        $mail->addAddress('info@idsa.cz');
        $mail->addReplyTo($email, $name);

        $mail->isHTML(false);
        $mail->Subject = 'Zpráva z kontaktního formuláře: ' . $subject;
        $mail->Body    = "Jméno: $name\nEmail: $email\n\nZpráva:\n$message";

        $mail->send();
        echo "Zpráva byla úspěšně odeslána / Message was succefuly send.";
    } catch (Exception $e) {
        error_log('Formulář: ' . $e->getMessage()); // podrobnosti nepatří návštěvníkům
        echo 'Zprávu se nepodařilo odeslat. Zkuste to prosím později / Message could not be sent, please try again later.';
    }
}
?>