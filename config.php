<?php
// config.php
session_start();

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = ''; // set your MySQL root password
$DB_NAME = 'newsportal';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    die("DB Connect failed: " . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');

function site_setting($mysqli, $key='logo_path') {
    $sql = "SELECT logo_path, site_name FROM settings WHERE id=1";
    $res = $mysqli->query($sql);
    if ($res && $row = $res->fetch_assoc()) {
        return $row[$key] ?? null;
    }
    return null;
}
?>
