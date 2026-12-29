<?php
// Database connection of the whole website. The login is in config.php.

/** One connection for the whole page. Throws mysqli_sql_exception when the database does not work. */
function site_db(): mysqli
{
    static $conn;
    if (!$conn) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $config = require __DIR__ . '/config.php';
        $conn = new mysqli($config['db_host'], $config['db_user'], $config['db_password'], $config['db_name']);
        $conn->set_charset('utf8');
    }
    return $conn;
}

/** What to repair, for the administrator. Without names and passwords, because it is shown before the login too. */
function db_error_text(int $code): string
{
    return [
        1049 => 'The database does not exist. Create it, import the file db/idsacz.sql in phpMyAdmin and check db_name in php/config.php.',
        1044 => 'The database does not exist, or its user has no access to it. Check db_name and db_user in php/config.php.',
        1045 => 'The database refused the login. Check db_user and db_password in php/config.php.',
        1146 => 'A table is missing in the database. Import the file db/idsacz.sql in phpMyAdmin.',
        2002 => 'The database server does not answer. Check db_host in php/config.php and that the server is running.',
    ][$code] ?? 'The database reported an error. The details are in the error log of the web server.';
}

/** Database problem that the page did not solve itself: a message in the admin, 500.html on the public website. */
function db_error_page(Throwable $e): void
{
    if (!$e instanceof mysqli_sql_exception) {
        throw $e; // other mistakes are reported by PHP as usual
    }
    error_log('Database error ' . $e->getCode() . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    $text = db_error_text((int)$e->getCode());
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, "$text\n");
        exit(1);
    }
    while (ob_get_level() && ob_end_clean()); // the unfinished page
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/html; charset=utf-8');
        header('Cache-Control: no-store');
    }
    if (basename(dirname($_SERVER['SCRIPT_NAME'] ?? '')) !== 'admin') {
        // The website can be in a folder
        $folder = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
        echo preg_replace('~((?:href|src)=")/(?!/)~', '$1' . $folder . '/', file_get_contents(__DIR__ . '/../500.html'));
        exit;
    }
    require_once __DIR__ . '/../admin/layout.php';
    echo "<!DOCTYPE html>\n<html lang=\"en\">\n";
    admin_head('Database error');
    ?>
<body>
    <main class="main-container login">
        <img class="login-logo" src="../images/logo.svg" alt="IDS Advisory">
        <h1 style="margin-bottom: 1rem;">Database error</h1>
        <div class="alert error" role="alert"><?= htmlspecialchars($text) ?></div>
        <a class="btn" href="">Try again</a>
    </main>
</body>
</html>
    <?php
    exit;
}

set_exception_handler('db_error_page');

// ---------- Functions of PHP 8 that PHP 7.4 does not have ----------

if (!function_exists('str_contains')) {
    function str_contains(string $text, string $part): bool
    {
        return $part === '' || strpos($text, $part) !== false;
    }
}
if (!function_exists('str_starts_with')) {
    function str_starts_with(string $text, string $start): bool
    {
        return strncmp($text, $start, strlen($start)) === 0;
    }
}
if (!function_exists('array_is_list')) {
    function array_is_list(array $array): bool
    {
        return $array === [] || array_keys($array) === range(0, count($array) - 1);
    }
}
