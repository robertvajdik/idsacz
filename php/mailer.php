<?php
// Creates the PHPMailer used everywhere on the website. All settings are in config.php.
use PHPMailer\PHPMailer\Exception as MailException;
use PHPMailer\PHPMailer\OAuthTokenProvider;
use PHPMailer\PHPMailer\PHPMailer;

// Some upload programs change file names to lower case, so both ways of writing them are accepted
foreach (['Exception', 'OAuthTokenProvider', 'PHPMailer', 'SMTP'] as $class) {
    $found = array_filter([
        __DIR__ . "/phpmailer/src/$class.php",
        __DIR__ . '/phpmailer/src/' . strtolower($class) . '.php',
        __DIR__ . "/PHPMailer/src/$class.php",
    ], 'is_file');
    if (!$found) {
        http_response_code(500);
        exit("E-mail does not work: the file php/phpmailer/src/$class.php is missing on this server.");
    }
    require_once reset($found);
}

const MICROSOFT_LOGIN_URL = 'https://login.microsoftonline.com';

/** Settings from config.php. Values missing in an older config.php get these defaults. */
function mail_config(): array
{
    return (require __DIR__ . '/config.php') + [
        'smtp_host' => 'smtp.office365.com',
        'smtp_port' => 587,
        'smtp_secure' => 'tls',
        'smtp_auth' => 'password',
        'smtp_username' => '',
        'smtp_password' => '',
        'mail_from' => 'info@idsa.cz',
        'mail_from_name' => 'IDS Advisory',
        'microsoft_tenant_id' => '',
        'microsoft_client_id' => '',
        'microsoft_client_secret' => '',
    ];
}

/** Explains what is missing in config.php, or returns an empty string. */
function mail_config_error(array $config): string
{
    $required = [
        'password' => ['smtp_username', 'smtp_password'],
        'microsoft' => ['smtp_username', 'microsoft_tenant_id', 'microsoft_client_id', 'microsoft_client_secret'],
        'none' => [],
        'php' => ['mail_from'],
    ];
    if (!isset($required[$config['smtp_auth']])) {
        return "In php/config.php, smtp_auth must be 'php', 'password', 'microsoft' or 'none'.";
    }
    $missing = array_filter($required[$config['smtp_auth']], fn($key) => trim((string)$config[$key]) === '');
    return $missing ? 'Missing in php/config.php: ' . implode(', ', $missing) . '.' : '';
}

/** @throws MailException if config.php is not complete */
function create_mailer(): PHPMailer
{
    $config = mail_config();
    if ($error = mail_config_error($config)) {
        throw new MailException($error);
    }
    $mail = new PHPMailer(true);
    $mail->CharSet = 'UTF-8';
    $mail->setFrom($config['mail_from'], $config['mail_from_name']);
    if ($config['smtp_auth'] === 'php') {
        $mail->isMail();
        return $mail;
    }
    $mail->isSMTP();
    $mail->Host = $config['smtp_host'];
    $mail->Port = (int)$config['smtp_port'];
    $mail->SMTPSecure = $config['smtp_secure'];
    $mail->SMTPAuth = $config['smtp_auth'] !== 'none';
    $mail->Username = $config['smtp_username'];
    if ($config['smtp_auth'] === 'microsoft') {
        $mail->AuthType = 'XOAUTH2';
        $mail->setOAuth(new MicrosoftToken($config));
    } else {
        $mail->Password = $config['smtp_password'];
    }
    $mail->Timeout = 20;
    return $mail;
}

/** Signs in to Microsoft 365 as an application (OAuth 2.0 client credentials). */
class MicrosoftToken implements OAuthTokenProvider
{
    private array $config;
    private string $token = '';
    private int $expires = 0;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function getOauth64()
    {
        if (time() >= $this->expires) {
            $this->fetchToken();
        }
        return base64_encode("user={$this->config['smtp_username']}\001auth=Bearer {$this->token}\001\001");
    }

    private function fetchToken(): void
    {
        $response = @file_get_contents(
            MICROSOFT_LOGIN_URL . '/' . rawurlencode($this->config['microsoft_tenant_id']) . '/oauth2/v2.0/token',
            false,
            stream_context_create(['http' => [
                'method' => 'POST',
                'header' => 'Content-Type: application/x-www-form-urlencoded',
                'content' => http_build_query([
                    'grant_type' => 'client_credentials',
                    'client_id' => $this->config['microsoft_client_id'],
                    'client_secret' => $this->config['microsoft_client_secret'],
                    'scope' => 'https://outlook.office365.com/.default',
                ]),
                'timeout' => 20,
                'ignore_errors' => true, // read the explanation when Microsoft refuses
            ]])
        );
        if ($response === false) {
            throw new MailException('Could not connect to the Microsoft login server.');
        }
        $data = json_decode($response, true);
        if (empty($data['access_token'])) {
            // The first line says what is wrong, the rest are trace numbers
            $reason = strtok((string)($data['error_description'] ?? 'unexpected answer'), "\r\n");
            throw new MailException("Microsoft refused the login: $reason");
        }
        $this->token = $data['access_token'];
        $this->expires = time() + (int)($data['expires_in'] ?? 0) - 60;
    }
}
