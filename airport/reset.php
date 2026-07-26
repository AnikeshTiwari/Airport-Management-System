<?php
// airport/reset.php - Reset Operational System Statuses
require_once __DIR__ . '/../includes/auth.php';
check_auth();
require_once __DIR__ . '/../includes/db.php';

$page_title = "Reset Operational System Status";
$active_nav = "airport";

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Reset Live Flights to At Source
    $conn->query("UPDATE live_flights SET status = 'At Source'");
    // Reset PNR statuses to At Source
    $conn->query("UPDATE statuses SET board_status = 'At Source', description = ' '");
    
    $message = "System reset completed! All live flights and passenger boarding statuses have been reset to 'At Source'.";
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Reset Operational Status</h1>
        <p class="page-description">Reset all flight movements and passenger boarding statuses for a new operational cycle.</p>
    </div>
    <a href="/airport project diploma/airport/index.php" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Back to Airport Office
    </a>
</div>

<?php if (!empty($message)): ?>
    <div class="alert alert-success" style="max-width: 600px; margin: 0 auto 1.5rem;">
        <i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<div class="glass-card" style="max-width: 500px; margin: 0 auto; border-color: var(--accent-rose);">
    <h3 class="card-title" style="color: var(--accent-rose); margin-bottom: 1rem;">
        <i class="fa-solid fa-triangle-exclamation"></i> System Wide Reset
    </h3>
    <p class="card-desc">
        Clicking the button below will reset all flight positions to <b>'At Source'</b> and set all passenger/goods PNR boarding statuses back to <b>'At Source'</b>.
    </p>

    <form action="" method="POST">
        <button type="submit" class="btn btn-danger btn-block" onclick="return confirm('Are you sure you want to reset all operational statuses?');">
            <i class="fa-solid fa-arrow-rotate-left"></i> Reset All Statuses Now
        </button>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
