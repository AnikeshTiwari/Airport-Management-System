<?php
// schedule/view.php - View and Search Flight Schedule
require_once __DIR__ . '/../includes/auth.php';
check_auth();
require_once __DIR__ . '/../includes/db.php';

$page_title = "View Flight Schedule";
$active_nav = "schedule";

$search_type = $_GET['type'] ?? 'all';
$search_id = strtoupper(trim($_GET['flight_id'] ?? ''));
$source = strtoupper(trim($_GET['source'] ?? ''));
$dest = strtoupper(trim($_GET['destination'] ?? ''));

$results = [];
$searched = false;

if ($search_type === 'id' && !empty($search_id)) {
    $searched = true;
    $stmt = $conn->prepare("SELECT s.*, f.monday, f.tuesday, f.wednesday, f.thursday, f.friday, f.saturday, f.sunday FROM schedules s JOIN flights f ON s.flight_id = f.flight_id WHERE s.flight_id = ? ORDER BY s.id ASC");
    $stmt->bind_param("s", $search_id);
    $stmt->execute();
    $results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} elseif ($search_type === 'city' && !empty($source) && !empty($dest)) {
    $searched = true;
    $stmt = $conn->prepare("SELECT s.*, f.monday, f.tuesday, f.wednesday, f.thursday, f.friday, f.saturday, f.sunday FROM schedules s JOIN flights f ON s.flight_id = f.flight_id WHERE s.source = ? AND s.destination = ? ORDER BY s.flight_id ASC");
    $stmt->bind_param("ss", $source, $dest);
    $stmt->execute();
    $results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    // Show all schedules by default
    $res = $conn->query("SELECT s.*, f.monday, f.tuesday, f.wednesday, f.thursday, f.friday, f.saturday, f.sunday FROM schedules s JOIN flights f ON s.flight_id = f.flight_id ORDER BY s.flight_id, s.id ASC LIMIT 50");
    $results = $res->fetch_all(MYSQLI_ASSOC);
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Flight Schedule Explorer</h1>
        <p class="page-description">Search and filter active flight routes, intermediate stops, and operating days.</p>
    </div>
    <a href="/airport project diploma/schedule/index.php" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Back to Schedule Home
    </a>
</div>

<!-- Search Filters -->
<div class="grid-2" style="margin-bottom: 2rem;">
    <!-- Search by Flight ID -->
    <div class="glass-card">
        <h3 class="card-title"><i class="fa-solid fa-plane-departure" style="color: var(--primary);"></i> Search by Flight ID</h3>
        <form action="" method="GET" style="display: flex; gap: 10px; margin-top: 1rem;">
            <input type="hidden" name="type" value="id">
            <input type="text" name="flight_id" class="form-control" placeholder="e.g. AI101" value="<?= htmlspecialchars($search_id) ?>" required>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
        </form>
    </div>

    <!-- Search by City -->
    <div class="glass-card">
        <h3 class="card-title"><i class="fa-solid fa-map-location-dot" style="color: var(--accent-cyan);"></i> Search by Route Cities</h3>
        <form action="" method="GET" style="display: flex; gap: 10px; margin-top: 1rem;">
            <input type="hidden" name="type" value="city">
            <input type="text" name="source" class="form-control" placeholder="Source (e.g. DEL)" value="<?= htmlspecialchars($source) ?>" required>
            <input type="text" name="destination" class="form-control" placeholder="Dest (e.g. BOM)" value="<?= htmlspecialchars($dest) ?>" required>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
        </form>
    </div>
</div>

<!-- Results Table -->
<div class="glass-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h3 class="card-title" style="margin-bottom: 0;">Schedule Results</h3>
        <a href="/airport project diploma/schedule/view.php" class="btn btn-secondary" style="font-size: 0.8rem; padding: 0.4rem 0.8rem;">
            Reset Filters
        </a>
    </div>

    <?php if (empty($results)): ?>
        <div style="text-align: center; padding: 3rem 1rem; color: var(--text-muted);">
            <i class="fa-solid fa-plane-slash" style="font-size: 2.5rem; margin-bottom: 1rem; color: var(--accent-amber);"></i>
            <p style="font-size: 1.1rem; font-weight: 600;">No Flight Schedules Found</p>
            <p style="font-size: 0.88rem;">Try searching with different city codes or flight IDs.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="glass-table">
                <thead>
                    <tr>
                        <th>Flight ID</th>
                        <th>Source</th>
                        <th>Destination</th>
                        <th>Departure</th>
                        <th>Arrival</th>
                        <th>Operating Days</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $row): ?>
                        <tr>
                            <td><span class="badge badge-info"><?= htmlspecialchars($row['flight_id']) ?></span></td>
                            <td><b><?= htmlspecialchars($row['source']) ?></b></td>
                            <td><b><?= htmlspecialchars($row['destination']) ?></b></td>
                            <td><i class="fa-regular fa-clock"></i> <?= htmlspecialchars($row['departure']) ?></td>
                            <td><i class="fa-regular fa-clock"></i> <?= htmlspecialchars($row['arrival']) ?></td>
                            <td>
                                <div style="display: flex; gap: 4px; flex-wrap: wrap;">
                                    <span class="badge <?= $row['monday'] ? 'badge-success' : 'badge-danger' ?>" style="font-size: 0.65rem;">M</span>
                                    <span class="badge <?= $row['tuesday'] ? 'badge-success' : 'badge-danger' ?>" style="font-size: 0.65rem;">T</span>
                                    <span class="badge <?= $row['wednesday'] ? 'badge-success' : 'badge-danger' ?>" style="font-size: 0.65rem;">W</span>
                                    <span class="badge <?= $row['thursday'] ? 'badge-success' : 'badge-danger' ?>" style="font-size: 0.65rem;">T</span>
                                    <span class="badge <?= $row['friday'] ? 'badge-success' : 'badge-danger' ?>" style="font-size: 0.65rem;">F</span>
                                    <span class="badge <?= $row['saturday'] ? 'badge-success' : 'badge-danger' ?>" style="font-size: 0.65rem;">S</span>
                                    <span class="badge <?= $row['sunday'] ? 'badge-success' : 'badge-danger' ?>" style="font-size: 0.65rem;">S</span>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
