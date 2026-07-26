<?php
// logout.php - Destroy Session
require_once __DIR__ . '/includes/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

session_unset();
session_destroy();

header("Location: " . BASE_URL . "/index.php");
exit();
