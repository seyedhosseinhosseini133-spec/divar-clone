<?php
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'divar';

$db = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if (!$db) {
    die('خطا در اتصال به دیتابیس: ' . mysqli_connect_error());
}

mysqli_set_charset($db, 'utf8mb4');
date_default_timezone_set('Asia/Tehran');
?>
