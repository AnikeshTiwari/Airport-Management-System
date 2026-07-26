<?php
// airport/index.php - Airport Office Landing Page
require_once __DIR__ . '/../includes/auth.php';
check_auth();

$page_title = "Airport Office Control";
$active_nav = "airport";

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Airport Office Operations</h1>
        <p class="page-description">Create bookings (PNR), perform passenger boarding operations, station arrival/departure updates, and system reset.</p>
    </div>
</div>

<div class="grid-2" style="margin-bottom: 1.5rem;">
    <div class="glass-card">
        <div class="card-header-icon cyan">
            <i class="fa-solid fa-ticket"></i>
        </div>
        <h3 class="card-title">New Booking (Generate PNR)</h3>
        <p class="card-desc">Create a new passenger or cargo booking for a flight to generate a valid PNR number for boarding.</p>
        <a href="/airport project diploma/airport/create_pnr.php" class="btn btn-primary btn-block">
            <i class="fa-solid fa-plus-circle"></i> Create Booking & PNR
        </a>
    </div>

    <div class="glass-card">
        <div class="card-header-icon blue">
            <i class="fa-solid fa-plane-arrival"></i>
        </div>
        <h3 class="card-title">Passenger Boarding</h3>
        <p class="card-desc">Verify PNR, Flight ID, and Station to complete passenger & cargo boarding for departure.</p>
        <a href="/airport project diploma/airport/boarding.php" class="btn btn-primary btn-block">
            <i class="fa-solid fa-clipboard-check"></i> Process Boarding
        </a>
    </div>
</div>

<div class="grid-2">
    <div class="glass-card">
        <div class="card-header-icon emerald">
            <i class="fa-solid fa-arrows-turn-to-dots"></i>
        </div>
        <h3 class="card-title">Flight Status Update</h3>
        <p class="card-desc">Update flight status at a station (Arrived at station, Departed from station, Reached Destination).</p>
        <a href="/airport project diploma/airport/flight_update.php" class="btn btn-secondary btn-block">
            <i class="fa-solid fa-tower-cell"></i> Update Flight Movement
        </a>
    </div>

    <div class="glass-card">
        <div class="card-header-icon amber" style="background: rgba(244, 63, 94, 0.15); color: var(--accent-rose);">
            <i class="fa-solid fa-arrow-rotate-left"></i>
        </div>
        <h3 class="card-title">Reset Operational Status</h3>
        <p class="card-desc">Reset all flight and passenger statuses back to 'At Source' for a fresh operational cycle.</p>
        <a href="/airport project diploma/airport/reset.php" class="btn btn-danger btn-block">
            <i class="fa-solid fa-rotate-left"></i> System Reset
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
