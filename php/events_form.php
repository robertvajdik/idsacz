<?php
$config = require 'config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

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
$company = htmlspecialchars(strip_tags(trim($_POST['company'] ?? '')));
$name    = htmlspecialchars(strip_tags(trim($_POST['name'] ?? '')));
$mobile  = htmlspecialchars(strip_tags(trim($_POST['mobile'] ?? '')));
$amount  = htmlspecialchars(strip_tags(trim($_POST['amount'] ?? '')));
$ARIS    = htmlspecialchars(strip_tags(trim($_POST['ARIS'] ?? '')));
$AI      = htmlspecialchars(strip_tags(trim($_POST['AI'] ?? '')));
$GRC     = htmlspecialchars(strip_tags(trim($_POST['GRC'] ?? '')));

$subject = htmlspecialchars(strip_tags(trim($_POST['subject'] ?? 'Bez předmětu')));
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$message = htmlspecialchars(strip_tags(trim($_POST['message'] ?? '')));

$domain = $_SERVER["SERVER_NAME"];

if (!$name || !$email ) {
    echo 'Zpráva nebyla odeslána – neplatné vstupy.';
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $mail = new PHPMailer(true);

    try {
        // SMTP konfigurace
        $mail->isSMTP();
        $mail->Host       = 'smtp.office365.com '; //wes1-smtp.wedos.net
        $mail->SMTPAuth   = true;
        $mail->Username = $config['smtp_username'];
        $mail->Password = $config['smtp_password'];
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';
        //$mail->SMTPDebug  = 2;

        $mail->setFrom('info@idsa.cz', 'Webový formulář');
        $mail->addAddress('info@idsa.cz');
        $mail->addReplyTo($email, $name);

        $mail->isHTML(true);
        $mail->Subject = 'ARIS Users day (přihláška):' ;
        $mail->Body    =  nl2br("
                        Název firmy: $company\n
                        Jméno: $name\n
                        Email: $email\n
                        Mobil: $mobile\n
                        Počet osob za vaši organizaci: $amount\n
                        Co Vás zajímá: $ARIS $AI $GRC\n
                        Tipy na agendu:\n$message
                        \n\n
                        csv format:\n
                        $company;$name;$email;$mobile;$ARIS;$AI;$GRC;$message
                    ");

        $mail->send();
        echo "Zpráva byla úspěšně odeslána / Message was successfully send.";
    } catch (Exception $e) {
        echo "Zprávu se nepodařilo odeslat. Chyba: {$mail->ErrorInfo}";
    }
}
?>