<?php
$host = '127.0.0.1';
$user = 'basketubcz010';
$pass = 'V8TRG2CV';
$db = 'basketubcz09';

/*
$host = 'localhost';
$user = 'idsacz';
$pass = 'p57b_kYvebg.87Diwt';
$db = 'idsacz';
*/ 

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8");
?>
