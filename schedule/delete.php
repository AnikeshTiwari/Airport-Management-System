<?php
// schedule/delete.php - Remove Flight Schedule
require_once __DIR__ . '/../includes/auth.php';
check_auth();
require_once __DIR__ . '/../includes/db.php';

$page_title = "Remove Flight Schedule";
$active_nav = "schedule";

$message = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $flightid = strtoupper(trim($_POST['flightid'] ?? ''));

    if (!empty($flightid)) {
        $check = $conn->prepare("SELECT flight_id FROM flights WHERE flight_id = ?");
        $check->bind_param("s", $flightid);
        $check->execute();
        
        if ($check->get_result()->num_rows === 0) {
            $error = "Flight ID '$flightid' does not exist in database.";
        } else {
            $stmt = $conn->prepare("DELETE FROM flights WHERE flight_id = ?");
            $stmt->bind_param("s", $flightid);
            if ($stmt->execute()) {
                $message = "Flight '$flightid' and all associated schedules were deleted successfully.";
            } else {
                $error = "Failed to delete flight: " . $conn->error;
            }
        }
    } else {
        $error = "Please enter a Flight ID to remove.";
    }
}

// Fetch all existing flights for select dropdown
$all_flights = $conn->query("SELECT flight_id, source, destination FROM flights ORDER BY flight_id ASC");

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Remove Flight Schedule</h1>
        <p class="page-description">Delete a registered flight schedule from the system database.</p>
    </div>
    <a href="/airport project diploma/schedule/index.php" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Back to Schedule Home
    </a>
</div>

<?php if (!empty($message)): ?>
    <div class="alert alert-success">
        <i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="glass-card" style="max-width: 500px; margin: 0 auto;">
    <form action="" method="POST">
        <h3 class="card-title" style="margin-bottom: 1.25rem; color: var(--accent-rose);">
            <i class="fa-solid fa-triangle-exclamation"></i> Delete Flight Record
        </h3>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label class="form-label">* Select or Enter Flight ID</label>
            <input type="text" name="flightid" class="form-control" placeholder="e.g. AI101" required list="flight-list">
            <datalist id="flight-list">
                <?php while ($f = $all_flights->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($f['flight_id']) ?>"><?= htmlspecialchars($f['flight_id']) ?> (<?= htmlspecialchars($f['source']) ?> -> <?= htmlspecialchars($f['destination']) ?>)</option>
                <?php endwhile; ?>
            </datalist>
        </div>

        <button type="submit" class="btn btn-danger btn-block" onclick="return confirm('Are you sure you want to delete this flight? This action cannot be undone.');">
            <i class="fa-solid fa-trash-can"></i> Confirm & Delete Flight
        </button>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
