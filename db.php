<?php
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'divar';

mysqli_report(MYSQLI_REPORT_OFF);
$db = @mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
$DB_OK = false;

if ($db) {
    mysqli_set_charset($db, 'utf8mb4');
    $DB_OK = true;
} else {
    $db = null;
    $DB_OK = false;
}

date_default_timezone_set('Asia/Tehran');

function db_ready() {
    global $DB_OK, $db;
    return $DB_OK && $db;
}
?>
