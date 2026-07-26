<?php
// live/flight.php - Live Flight Status Search
require_once __DIR__ . '/../includes/auth.php';
check_auth();
require_once __DIR__ . '/../includes/db.php';

$page_title = "Live Flight Status";
$active_nav = "live";

$flightid = strtoupper(trim($_GET['flightid'] ?? ''));
$status_result = null;
$error = "";

if (!empty($flightid)) {
    $stmt = $conn->prepare("SELECT lf.status, f.source, f.destination, f.passenger_cap FROM live_flights lf JOIN flights f ON lf.flight_id = f.flight_id WHERE lf.flight_id = ?");
    $stmt->bind_param("s", $flightid);
    $stmt->execute();
    $res = $stmt->get_result();
    
    if ($row = $res->fetch_assoc()) {
        $status_result = $row;
    } else {
        $error = "No live status record found for Flight ID '$flightid'.";
    }
}

// Fetch all live flights for quick table overview
$all_live = $conn->query("SELECT lf.flight_id, f.source, f.destination, lf.status FROM live_flights lf JOIN flights f ON lf.flight_id = f.flight_id ORDER BY lf.flight_id ASC");

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Live Flight Tracker</h1>
        <p class="page-description">Search by Flight ID to view real-time flight position and status.</p>
    </div>
    <a href="/airport project diploma/live/index.php" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Back to Live Home
    </a>
</div>

<!-- Search Form -->
<div class="glass-card" style="max-width: 600px; margin: 0 auto 2rem;">
    <form action="" method="GET" style="display: flex; gap: 10px;">
        <input type="text" name="flightid" class="form-control" placeholder="Enter Flight ID (e.g. AI101)" value="<?= htmlspecialchars($flightid) ?>" required>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Check Status</button>
    </form>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger" style="max-width: 600px; margin: 0 auto 2rem;">
        <i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<?php if ($status_result): ?>
    <div class="glass-card" style="max-width: 600px; margin: 0 auto 2rem; border-color: var(--primary);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <h3 class="card-title" style="margin-bottom: 0;">
                <i class="fa-solid fa-plane-up" style="color: var(--accent-cyan);"></i> Flight <?= htmlspecialchars($flightid) ?>
            </h3>
            <span class="badge badge-info"><?= htmlspecialchars($status_result['source']) ?> &rarr; <?= htmlspecialchars($status_result['destination']) ?></span>
        </div>
        
        <div style="background: rgba(15, 23, 42, 0.6); padding: 1.25rem; border-radius: var(--radius-md); text-align: center; margin-top: 1rem;">
            <div style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.5rem;">Current Operational Status</div>
            <div style="font-size: 1.4rem; font-weight: 800; color: var(--accent-emerald);">
                <i class="fa-solid fa-tower-broadcast"></i> <?= htmlspecialchars($status_result['status']) ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- All Live Flights Snapshot Table -->
<div class="glass-card">
    <h3 class="card-title" style="margin-bottom: 1rem;">All Active Flight Statuses</h3>
    <div class="table-responsive">
        <table class="glass-table">
            <thead>
                <tr>
                    <th>Flight ID</th>
                    <th>Source</th>
                    <th>Destination</th>
                    <th>Live Status</th>
                    <th>Quick Search</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $all_live->fetch_assoc()): ?>
                    <tr>
                        <td><span class="badge badge-info"><?= htmlspecialchars($row['flight_id']) ?></span></td>
                        <td><b><?= htmlspecialchars($row['source']) ?></b></td>
                        <td><b><?= htmlspecialchars($row['destination']) ?></b></td>
                        <td>
                            <span class="badge badge-success">
                                <i class="fa-solid fa-signal"></i> <?= htmlspecialchars($row['status']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="?flightid=<?= urlencode($row['flight_id']) ?>" class="btn btn-secondary" style="padding: 0.3rem 0.6rem; font-size: 0.75rem;">
                                <i class="fa-solid fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
