<?php
// Google reCAPTCHA v3 for the admin login and the news subscription. Settings are in php/config.php.

const RECAPTCHA_SCRIPT_URL = 'https://www.google.com/recaptcha/api.js';
const RECAPTCHA_VERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

/** Site key and secret, or null when $switch (e.g. recaptcha_login) is off or the keys are missing. */
function recaptcha_config(string $switch): ?array
{
    $file = __DIR__ . '/../php/config.php';
    $config = is_file($file) ? require $file : [];
    if (!($config[$switch] ?? true) || empty($config['recaptcha_site_key']) || empty($config['recaptcha_secret'])) {
        return null;
    }
    return ['site_key' => $config['recaptcha_site_key'], 'secret' => $config['recaptcha_secret']];
}

/**
 * Checks the token sent with a form. $minScore: 0 is surely a robot, 1 surely a person.
 * Returns '' if all is well, otherwise 'missing', 'expired', 'robot' or 'config'.
 */
function recaptcha_check(string $secret, $token, string $action, float $minScore): string
{
    if (!is_string($token) || $token === '') {
        return 'missing';
    }
    $response = @file_get_contents(RECAPTCHA_VERIFY_URL, false, stream_context_create(['http' => [
        'method' => 'POST',
        'header' => 'Content-Type: application/x-www-form-urlencoded',
        'content' => http_build_query(['secret' => $secret, 'response' => $token]),
        'timeout' => 10,
    ]]));
    $result = json_decode((string)$response, true);
    if (!is_array($result)) {
        // An outage at Google must not block people. The other protections still apply,
        // and a visitor cannot cause this from outside.
        error_log("reCAPTCHA: Google could not be reached, $action allowed without the check.");
        return '';
    }
    if (empty($result['success'])) {
        $codes = $result['error-codes'] ?? [];
        error_log("reCAPTCHA refused $action: " . implode(', ', $codes));
        return array_intersect($codes, ['invalid-input-secret', 'missing-input-secret']) ? 'config' : 'expired';
    }
    if (($result['action'] ?? '') !== $action || ($result['score'] ?? 0) < $minScore) {
        error_log("reCAPTCHA: $action refused, score " . ($result['score'] ?? '-'));
        return 'robot';
    }
    return '';
}
