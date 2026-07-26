<?php
// schedule/index.php - Schedule Module Home
require_once __DIR__ . '/../includes/auth.php';
check_auth();

$page_title = "Flight Schedule Module";
$active_nav = "schedule";

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Flight Schedule Management</h1>
        <p class="page-description">Manage flight creation, view schedules by city/ID, and reschedule flights.</p>
    </div>
</div>

<div class="grid-3">
    <div class="glass-card">
        <div class="card-header-icon blue">
            <i class="fa-solid fa-square-plus"></i>
        </div>
        <h3 class="card-title">Create Schedule</h3>
        <p class="card-desc">Add a new flight with operating days, source/destination, departure/arrival times, and intermediate stops.</p>
        <a href="/airport project diploma/schedule/create.php" class="btn btn-primary btn-block">
            <i class="fa-solid fa-plus"></i> Create New Schedule
        </a>
    </div>

    <div class="glass-card">
        <div class="card-header-icon cyan">
            <i class="fa-solid fa-magnifying-glass"></i>
        </div>
        <h3 class="card-title">View Schedule</h3>
        <p class="card-desc">Search flight schedules by Flight ID or filter flights between Source and Destination cities.</p>
        <a href="/airport project diploma/schedule/view.php" class="btn btn-secondary btn-block">
            <i class="fa-solid fa-list-check"></i> View Schedules
        </a>
    </div>

    <div class="glass-card">
        <div class="card-header-icon amber">
            <i class="fa-solid fa-pen-to-square"></i>
        </div>
        <h3 class="card-title">Update / Reschedule</h3>
        <p class="card-desc">Modify existing flight timing, operating days, and route schedules.</p>
        <a href="/airport project diploma/schedule/update.php" class="btn btn-warning btn-block">
            <i class="fa-solid fa-arrows-rotate"></i> Reschedule Flight
        </a>
    </div>

    <div class="glass-card">
        <div class="card-header-icon purple" style="background: rgba(244, 63, 94, 0.15); color: var(--accent-rose);">
            <i class="fa-solid fa-trash-can"></i>
        </div>
        <h3 class="card-title">Remove Flight</h3>
        <p class="card-desc">Delete a flight schedule from the database permanently.</p>
        <a href="/airport project diploma/schedule/delete.php" class="btn btn-danger btn-block">
            <i class="fa-solid fa-trash"></i> Delete Schedule
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
