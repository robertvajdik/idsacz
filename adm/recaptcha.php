<?php
// Google reCAPTCHA v3 for the login page. Settings are in php/config.php.

const RECAPTCHA_SCRIPT_URL = 'https://www.google.com/recaptcha/api.js';
const RECAPTCHA_VERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';
const RECAPTCHA_ACTION = 'login';
// 0 is surely a robot, 1 surely a person. Lower than in the contact form (0.5),
// so that an administrator on a VPN or a new device is not locked out.
const RECAPTCHA_MIN_SCORE = 0.3;

/** Site key and secret, or null when the protection is switched off. */
function recaptcha_config(): ?array
{
    $file = __DIR__ . '/../php/config.php';
    $config = is_file($file) ? require $file : [];
    if (empty($config['recaptcha_login']) || empty($config['recaptcha_site_key']) || empty($config['recaptcha_secret'])) {
        return null;
    }
    return ['site_key' => $config['recaptcha_site_key'], 'secret' => $config['recaptcha_secret']];
}

/** Checks the token from the login form. Returns an error message, or an empty string if all is well. */
function recaptcha_error(string $secret, string $token): string
{
    if ($token === '') {
        return 'The robot check did not run. Turn on JavaScript, allow google.com and try again.';
    }
    $response = @file_get_contents(RECAPTCHA_VERIFY_URL, false, stream_context_create(['http' => [
        'method' => 'POST',
        'header' => 'Content-Type: application/x-www-form-urlencoded',
        'content' => http_build_query(['secret' => $secret, 'response' => $token]),
        'timeout' => 10,
    ]]));
    $result = json_decode((string)$response, true);
    if (!is_array($result)) {
        // An outage at Google must not lock administrators out. The password is still checked,
        // and a visitor cannot cause this from outside.
        error_log('reCAPTCHA: Google could not be reached, login allowed without the check.');
        return '';
    }
    if (empty($result['success'])) {
        $codes = $result['error-codes'] ?? [];
        error_log('reCAPTCHA refused: ' . implode(', ', $codes));
        return array_intersect($codes, ['invalid-input-secret', 'missing-input-secret'])
            ? 'The reCAPTCHA secret in php/config.php is wrong.'
            : 'The robot check has expired. Please log in again.';
    }
    if (($result['action'] ?? '') !== RECAPTCHA_ACTION || ($result['score'] ?? 0) < RECAPTCHA_MIN_SCORE) {
        error_log('reCAPTCHA: login refused, score ' . ($result['score'] ?? '-'));
        return 'Google thinks this could be a robot. Wait a moment and try again, or use another browser or network.';
    }
    return '';
}
