<?php
// airport/boarding.php - Passenger / Cargo Boarding Operation
require_once __DIR__ . '/../includes/auth.php';
check_auth();
require_once __DIR__ . '/../includes/db.php';

$page_title = "Passenger Boarding Verification";
$active_nav = "airport";

$message = "";
$error = "";

// Auto-fill values if coming from click
$pre_flight = strtoupper(trim($_GET['flightid'] ?? ''));
$pre_pnr = strtoupper(trim($_GET['pnr'] ?? ''));
$pre_station = strtoupper(trim($_GET['station'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $flightid = strtoupper(trim($_POST['flightid'] ?? ''));
    $pnr = strtoupper(trim($_POST['pnr'] ?? ''));
    $station = strtoupper(trim($_POST['station'] ?? ''));

    if (!empty($flightid) && !empty($pnr) && !empty($station)) {
        // Check Passenger
        $stmtP = $conn->prepare("SELECT * FROM passengers WHERE pnr = ?");
        $stmtP->bind_param("s", $pnr);
        $stmtP->execute();
        $pasp = $stmtP->get_result()->fetch_all(MYSQLI_ASSOC);

        // Check Goods
        $stmtG = $conn->prepare("SELECT * FROM goods WHERE pnr = ?");
        $stmtG->bind_param("s", $pnr);
        $stmtG->execute();
        $pasg = $stmtG->get_result()->fetch_all(MYSQLI_ASSOC);

        $matchFound = false;

        if (count($pasp) > 0) {
            if ($pasp[0]['flight_id'] === $flightid && $pasp[0]['source'] === $station) {
                $matchFound = true;
            }
        } elseif (count($pasg) > 0) {
            if ($pasg[0]['flight_id'] === $flightid && $pasg[0]['source'] === $station) {
                $matchFound = true;
            }
        }

        if ($matchFound) {
            $stmtUpd = $conn->prepare("UPDATE statuses SET board_status = 'On Board', description = ? WHERE pnr = ?");
            $stmtUpd->bind_param("ss", $flightid, $pnr);
            $stmtUpd->execute();
            $message = "Boarding Done successfully for PNR '$pnr' on Flight '$flightid' at Station '$station'!";
        } else {
            $error = "Flight / PNR / Station Mismatch! Boarding verification failed.";
        }
    } else {
        $error = "Please fill in all boarding verification fields.";
    }
}

// Fetch list of registered PNRs with passenger/cargo info for quick reference
$pnr_list_query = "
    SELECT s.pnr, s.board_status, s.description as flight_id, 
           COALESCE(p.name, g.item, 'N/A') as holder_name,
           COALESCE(p.source, g.source, 'N/A') as source_station,
           CASE WHEN p.id IS NOT NULL THEN 'Passenger' ELSE 'Cargo' END as type
    FROM statuses s
    LEFT JOIN passengers p ON s.pnr = p.pnr
    LEFT JOIN goods g ON s.pnr = g.pnr
    ORDER BY s.pnr ASC
";
$pnr_list = $conn->query($pnr_list_query);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Passenger & Cargo Boarding</h1>
        <p class="page-description">Verify passenger PNR, Flight ID, and Boarding Station to mark status as 'On Board'.</p>
    </div>
    <div>
        <a href="/airport project diploma/airport/create_pnr.php" class="btn btn-primary" style="margin-right: 0.5rem;">
            <i class="fa-solid fa-plus-circle"></i> Create New Booking (Generate PNR)
        </a>
        <a href="/airport project diploma/airport/index.php" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Back to Office
        </a>
    </div>
</div>

<?php if (!empty($message)): ?>
    <div class="alert alert-success" style="max-width: 600px; margin: 0 auto 1.5rem;">
        <i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger" style="max-width: 600px; margin: 0 auto 1.5rem;">
        <i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="glass-card" style="max-width: 600px; margin: 0 auto 2.5rem;">
    <form action="" method="POST">
        <h3 class="card-title" style="margin-bottom: 1.25rem;">Boarding Details Form</h3>

        <div class="form-group">
            <label class="form-label">* Flight ID</label>
            <input type="text" name="flightid" id="flightid" class="form-control" placeholder="e.g. AI101" value="<?= htmlspecialchars($pre_flight) ?>" required />
        </div>

        <div class="form-group">
            <label class="form-label">* PNR Number</label>
            <input type="text" name="pnr" id="pnr" class="form-control" placeholder="e.g. PNR001" value="<?= htmlspecialchars($pre_pnr) ?>" required />
        </div>

        <div class="form-group" style="margin-bottom: 1.75rem;">
            <label class="form-label">* Boarding Station Code</label>
            <input type="text" name="station" id="station" class="form-control" placeholder="e.g. DEL" value="<?= htmlspecialchars($pre_station) ?>" required />
        </div>

        <button type="submit" class="btn btn-primary btn-block">
            <i class="fa-solid fa-plane-arrival"></i> Submit Boarding Verification
        </button>
    </form>
</div>

<!-- Active PNR Reference & Auto-fill Table -->
<div class="glass-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <div>
            <h3 class="card-title" style="margin-bottom: 4px;">Registered PNR Directory for Boarding</h3>
            <p style="font-size: 0.85rem; color: var(--text-muted);">Select any active PNR to auto-fill the boarding verification form above.</p>
        </div>
        <a href="/airport project diploma/airport/create_pnr.php" class="btn btn-secondary" style="font-size: 0.8rem; padding: 0.4rem 0.8rem;">
            <i class="fa-solid fa-plus"></i> Add New PNR
        </a>
    </div>

    <div class="table-responsive">
        <table class="glass-table">
            <thead>
                <tr>
                    <th>PNR Number</th>
                    <th>Type</th>
                    <th>Name / Cargo Description</th>
                    <th>Assigned Flight</th>
                    <th>Source Station</th>
                    <th>Current Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $pnr_list->fetch_assoc()): ?>
                    <tr>
                        <td><span class="badge badge-info"><?= htmlspecialchars($row['pnr']) ?></span></td>
                        <td>
                            <span class="badge <?= $row['type'] === 'Passenger' ? 'badge-info' : 'badge-warning' ?>" style="font-size: 0.7rem;">
                                <?= $row['type'] ?>
                            </span>
                        </td>
                        <td><b><?= htmlspecialchars($row['holder_name']) ?></b></td>
                        <td><span class="badge badge-primary"><?= htmlspecialchars($row['flight_id']) ?></span></td>
                        <td><b><?= htmlspecialchars($row['source_station']) ?></b></td>
                        <td>
                            <span class="badge <?= $row['board_status'] === 'On Board' ? 'badge-success' : 'badge-warning' ?>">
                                <?= htmlspecialchars($row['board_status']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="?pnr=<?= urlencode($row['pnr']) ?>&flightid=<?= urlencode($row['flight_id']) ?>&station=<?= urlencode($row['source_station']) ?>" class="btn btn-primary" style="padding: 0.3rem 0.65rem; font-size: 0.75rem;">
                                <i class="fa-solid fa-bolt"></i> Auto-Fill
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
