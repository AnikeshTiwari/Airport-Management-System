<?php
// live/index.php - Live Status Module Landing Page
require_once __DIR__ . '/../includes/auth.php';
check_auth();

$page_title = "Live Status Center";
$active_nav = "live";

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Live Operation Status</h1>
        <p class="page-description">Real-time status tracking for active flights, passenger boarding, and cargo goods.</p>
    </div>
</div>

<div class="grid-2">
    <div class="glass-card">
        <div class="card-header-icon cyan">
            <i class="fa-solid fa-plane-up"></i>
        </div>
        <h3 class="card-title">Live Flight Status</h3>
        <p class="card-desc">Check real-time location and flight status (At Source, Departed, Arrived, Reached Destination).</p>
        <a href="/airport project diploma/live/flight.php" class="btn btn-primary btn-block">
            <i class="fa-solid fa-plane-circle-check"></i> Check Flight Status
        </a>
    </div>

    <div class="glass-card">
        <div class="card-header-icon emerald">
            <i class="fa-solid fa-id-card-clip"></i>
        </div>
        <h3 class="card-title">Live Passenger & Cargo Status</h3>
        <p class="card-desc">Search by PNR number to check passenger boarding status or cargo package status.</p>
        <a href="/airport project diploma/live/pnr.php" class="btn btn-primary btn-block">
            <i class="fa-solid fa-passport"></i> Check PNR Status
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
