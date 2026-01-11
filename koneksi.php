<?php
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'taskhub_db';

mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    http_response_code(500);
    exit('Koneksi database gagal.');
}

$mysqli->set_charset('utf8mb4');
?>
