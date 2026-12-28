<?php
// Shared admin functions: DB connection ($conn), session and user accounts.
// Protected pages include require_login.php instead of this file.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
require_once __DIR__ . '/configNews.php';

const PASSWORD_MIN_LENGTH = 10;
const PASSWORD_MAX_BYTES = 72; // bcrypt ignores anything beyond this

function start_admin_session(): void
{
    // Own session name, so it is not shared with the public site.
    // SameSite=Strict stops other sites from triggering admin actions.
    session_name('IDSA_ADMIN');
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Strict',
        'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'use_strict_mode' => true,
    ]);
}

function find_admin(mysqli $conn, string $column, $value): ?array
{
    $column = $column === 'id' ? 'id' : 'username';
    $stmt = $conn->prepare("SELECT id, username, password_hash FROM admin_users WHERE $column = ?");
    $stmt->bind_param('s', $value);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc() ?: null;
}

function login_admin(mysqli $conn, string $username, string $password): bool
{
    $user = find_admin($conn, 'username', $username);
    // Always do the hashing work, so timing does not reveal which usernames exist.
    $hash = $user['password_hash'] ?? password_hash('no such user', PASSWORD_BCRYPT);
    if (!password_verify($password, $hash) || !$user) {
        return false;
    }

    session_regenerate_id(true);
    remember_admin($user);

    $stmt = $conn->prepare('UPDATE admin_users SET last_login_at = NOW() WHERE id = ?');
    $stmt->bind_param('i', $user['id']);
    $stmt->execute();
    return true;
}

function remember_admin(array $user): void
{
    $_SESSION['admin_id'] = $user['id'];
    // Changing the password invalidates the user's other sessions.
    $_SESSION['admin_key'] = hash('sha256', $user['password_hash']);
}

function current_admin(mysqli $conn): ?array
{
    if (empty($_SESSION['admin_id'])) {
        return null;
    }
    $user = find_admin($conn, 'id', $_SESSION['admin_id']);
    if (!$user || !hash_equals(hash('sha256', $user['password_hash']), $_SESSION['admin_key'] ?? '')) {
        return null;
    }
    return $user;
}

function csrf_token(): string
{
    return $_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(32));
}

function csrf_valid(): bool
{
    return hash_equals(csrf_token(), (string)($_POST['csrf'] ?? ''));
}

function username_error(string $username): ?string
{
    return preg_match('/^[A-Za-z0-9._@-]{3,64}$/D', $username)
        ? null
        : 'Username must be 3-64 characters: letters, digits and . _ @ -';
}

function password_error(string $password): ?string
{
    if (strlen($password) < PASSWORD_MIN_LENGTH) {
        return 'Password must have at least ' . PASSWORD_MIN_LENGTH . ' characters.';
    }
    if (strlen($password) > PASSWORD_MAX_BYTES) {
        return 'Password is too long (maximum ' . PASSWORD_MAX_BYTES . ' bytes).';
    }
    return null;
}

function create_admin(mysqli $conn, string $username, string $password): void
{
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $conn->prepare('INSERT INTO admin_users (username, password_hash) VALUES (?, ?)');
    $stmt->bind_param('ss', $username, $hash);
    $stmt->execute();
}

function set_admin_password(mysqli $conn, int $id, string $password): void
{
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $conn->prepare('UPDATE admin_users SET password_hash = ? WHERE id = ?');
    $stmt->bind_param('si', $hash, $id);
    $stmt->execute();
}
