<?php
// Command line only. Creates an admin user, or resets the password of an existing one:
//   php admin/create_admin.php <username>
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/auth.php';

$username = $argv[1] ?? '';
if ($error = username_error($username)) {
    fwrite(STDERR, "Usage: php create_admin.php <username>\n$error\n");
    exit(1);
}

$hideInput = DIRECTORY_SEPARATOR === '/' && stream_isatty(STDIN);
echo "Password for $username: ";
if ($hideInput) {
    shell_exec('stty -echo');
}
$password = rtrim((string)fgets(STDIN), "\r\n");
if ($hideInput) {
    shell_exec('stty echo');
}
echo "\n";

if ($error = password_error($password)) {
    fwrite(STDERR, "$error\n");
    exit(1);
}

$user = find_admin($conn, 'username', $username);
if ($user) {
    set_admin_password($conn, (int)$user['id'], $password);
    echo "Password of '{$user['username']}' changed.\n";
} else {
    create_admin($conn, $username, $password);
    echo "Admin user '$username' created.\n";
}
