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
