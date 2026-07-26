<?php
// includes/auth.php - Session guard helper
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function check_auth() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /airport project diploma/index.php");
        exit();
    }
}
