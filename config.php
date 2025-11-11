<?php
// config.php - database connection
$DB_HOST = 'localhost';
$DB_NAME = 'pakar';
$DB_USER = 'root';
$DB_PASS = ''; // set your MySQL password

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    die('Failed to connect to MySQL: ' . $mysqli->connect_error);
}
session_start();
?>