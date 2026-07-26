<?php
// includes/db.php - Database connection helper
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'airport_diploma';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database Connection Error: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
