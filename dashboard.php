<?php
// dashboard.php - Main Dashboard
require_once __DIR__ . '/includes/auth.php';
check_auth();
require_once __DIR__ . '/includes/db.php';

$page_title = "Dashboard";
$active_nav = "dashboard";

// Fetch Stats
$total_flights = $conn->query("SELECT COUNT(*) as count FROM flights")->fetch_assoc()['count'] ?? 0;
$total_passengers = $conn->query("SELECT COUNT(*) as count FROM passengers")->fetch_assoc()['count'] ?? 0;
$total_schedules = $conn->query("SELECT COUNT(*) as count FROM schedules")->fetch_assoc()['count'] ?? 0;
$total_live = $conn->query("SELECT COUNT(*) as count FROM live_flights")->fetch_assoc()['count'] ?? 0;

// Fetch Recent Live Flights
$recent_live = $conn->query("SELECT lf.flight_id, f.source, f.destination, lf.status FROM live_flights lf JOIN flights f ON lf.flight_id = f.flight_id LIMIT 5");

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">System Dashboard</h1>
        <p class="page-description">Welcome back, <?= htmlspecialchars($_SESSION['username']) ?>! Here is your airport operations overview.</p>
    </div>
</div>

<!-- Stat Cards Grid -->
<div class="grid-3" style="margin-bottom: 2rem;">
    <div class="glass-card stat-card">
        <div class="stat-icon" style="background: rgba(59, 130, 246, 0.15); color: var(--primary);">
            <i class="fa-solid fa-plane"></i>
        </div>
        <div>
            <div class="stat-number"><?= $total_flights ?></div>
            <div class="stat-label">Total Registered Flights</div>
        </div>
    </div>

    <div class="glass-card stat-card">
        <div class="stat-icon" style="background: rgba(16, 185, 129, 0.15); color: var(--accent-emerald);">
            <i class="fa-solid fa-users"></i>
        </div>
        <div>
            <div class="stat-number"><?= $total_passengers ?></div>
            <div class="stat-label">Active Passengers</div>
        </div>
    </div>

    <div class="glass-card stat-card">
        <div class="stat-icon" style="background: rgba(168, 85, 247, 0.15); color: var(--accent-purple);">
            <i class="fa-solid fa-clock"></i>
        </div>
        <div>
            <div class="stat-number"><?= $total_schedules ?></div>
            <div class="stat-label">Scheduled Legs</div>
        </div>
    </div>
</div>

<!-- Main Module Cards Grid -->
<h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.25rem;">System Modules</h2>
<div class="grid-3" style="margin-bottom: 2.5rem;">
    <div class="glass-card">
        <div class="card-header-icon blue">
            <i class="fa-solid fa-calendar-plus"></i>
        </div>
        <h3 class="card-title">Flight Schedule</h3>
        <p class="card-desc">Create, view, update, and manage flight schedules and operating days across cities.</p>
        <a href="/airport project diploma/schedule/index.php" class="btn btn-primary btn-block">
            <i class="fa-solid fa-arrow-right"></i> Open Schedule Module
        </a>
    </div>

    <div class="glass-card">
        <div class="card-header-icon cyan">
            <i class="fa-solid fa-tower-observation"></i>
        </div>
        <h3 class="card-title">Live Status</h3>
        <p class="card-desc">Real-time status tracking for flights, passenger boarding status, and cargo goods.</p>
        <a href="/airport project diploma/live/index.php" class="btn btn-primary btn-block">
            <i class="fa-solid fa-arrow-right"></i> Open Live Status
        </a>
    </div>

    <div class="glass-card">
        <div class="card-header-icon emerald">
            <i class="fa-solid fa-building-user"></i>
        </div>
        <h3 class="card-title">Airport Office</h3>
        <p class="card-desc">Passenger boarding operations, station arrival/departure status updates, and system reset.</p>
        <a href="/airport project diploma/airport/index.php" class="btn btn-primary btn-block">
            <i class="fa-solid fa-arrow-right"></i> Open Airport Office
        </a>
    </div>
</div>

<!-- Recent Live Activity Table -->
<div class="glass-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h3 class="card-title" style="margin-bottom: 0;">Live Flight Activity Snapshot</h3>
        <a href="/airport project diploma/live/flight.php" class="btn btn-secondary" style="padding: 0.4rem 0.85rem; font-size: 0.8rem;">
            View All Live Status
        </a>
    </div>
    <div class="table-responsive">
        <table class="glass-table">
            <thead>
                <tr>
                    <th>Flight ID</th>
                    <th>Source</th>
                    <th>Destination</th>
                    <th>Current Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $recent_live->fetch_assoc()): ?>
                <tr>
                    <td><span class="badge badge-info"><?= htmlspecialchars($row['flight_id']) ?></span></td>
                    <td><b><?= htmlspecialchars($row['source']) ?></b></td>
                    <td><b><?= htmlspecialchars($row['destination']) ?></b></td>
                    <td>
                        <span class="badge badge-success">
                            <i class="fa-solid fa-plane-up"></i> <?= htmlspecialchars($row['status']) ?>
                        </span>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
