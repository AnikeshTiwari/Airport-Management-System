<?php
// logout.php - Destroy Session
session_start();
session_unset();
session_destroy();

header("Location: /airport_system/index.php");
exit();
