<?php
if (PHP_SAPI === 'cli-server') {
    // Running php -S locally via SSH tunnel
    $host = '127.0.0.1;port=3307';
} else {
    // Running on the college server
    $host = 'localhost';
}

$db = 'np02cs4s260008';
$user = 'np02cs4s260008';
$pass = 'Md83uytkqb9Ck6'; // from your login email
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
