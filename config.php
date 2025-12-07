<?php
// config.php
session_start();

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = ''; // change if necessary
$DB_NAME = 'diu_routine';

// Create connection
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

// a function that escapes or sanitizes a string, often for safe HTML output.
function e($str){ return htmlspecialchars($str, ENT_QUOTES, 'UTF-8'); }
?>
