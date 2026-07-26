<?php
// includes/db.php - Database connection helper
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'airport_system';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database Connection Error: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Dynamic Base URL detection
if (!defined('BASE_URL')) {
    $script_name = $_SERVER['SCRIPT_NAME'] ?? '';
    $path_parts = explode('/', trim($script_name, '/'));
    $base_folder = (!empty($path_parts[0]) && strpos($path_parts[0], '.php') === false) ? $path_parts[0] : '';
    define('BASE_URL', $base_folder ? '/' . $base_folder : '');
}
