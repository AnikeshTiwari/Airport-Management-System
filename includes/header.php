<?php
// includes/header.php - Shared Navigation Sidebar and Header
if (!isset($page_title)) $page_title = "Airport Management System";
if (!isset($active_nav)) $active_nav = "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?> | AIRPORT MANAGEMENT SYSTEM ON DIPLOMA PROJECT</title>
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/airport project diploma/css/style.css">
</head>
<body>
<div class="app-container">
    <!-- Sidebar Navigation -->
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">
                <i class="fa-solid fa-plane-departure"></i>
            </div>
            <div>
                <div class="brand-text">AIRPORT MANAGEMENT</div>
                <div class="brand-subtitle">SYSTEM ON DIPLOMA PROJECT</div>
            </div>
        </div>

        <ul class="nav-menu">
            <li class="nav-item <?= $active_nav === 'dashboard' ? 'active' : '' ?>">
                <a href="/airport project diploma/dashboard.php">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item <?= $active_nav === 'schedule' ? 'active' : '' ?>">
                <a href="/airport project diploma/schedule/index.php">
                    <i class="fa-solid fa-calendar-days"></i>
                    <span>Flight Schedule</span>
                </a>
            </li>
            <li class="nav-item <?= $active_nav === 'live' ? 'active' : '' ?>">
                <a href="/airport project diploma/live/index.php">
                    <i class="fa-solid fa-tower-observation"></i>
                    <span>Live Status</span>
                </a>
            </li>
            <li class="nav-item <?= $active_nav === 'airport' ? 'active' : '' ?>">
                <a href="/airport project diploma/airport/index.php">
                    <i class="fa-solid fa-building-user"></i>
                    <span>Airport Office</span>
                </a>
            </li>
        </ul>

        <div class="user-profile">
            <div class="user-info">
                <div class="avatar">
                    <?= strtoupper(substr($_SESSION['username'] ?? 'A', 0, 1)) ?>
                </div>
                <div>
                    <div class="username"><?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></div>
                    <div class="user-role">Administrator</div>
                </div>
            </div>
            <a href="/airport project diploma/logout.php" class="logout-btn" title="Logout">
                <i class="fa-solid fa-power-off"></i>
            </a>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="main-content">
