<?php
// logout.php - Destroy Session
session_start();
session_unset();
session_destroy();

header("Location: /airport project diploma/index.php");
exit();
