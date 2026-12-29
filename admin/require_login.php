<?php
// Include at the very top of every protected admin page.
// Provides $conn and $currentAdmin.
require_once __DIR__ . '/auth.php';
start_admin_session();
header('Cache-Control: no-store');

$currentAdmin = current_admin($conn);
if (!$currentAdmin) {
    header('Location: login.php');
    exit;
}
