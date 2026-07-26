<?php
// airport/flight_update.php - Update Flight Operational Movement
require_once __DIR__ . '/../includes/auth.php';
check_auth();
require_once __DIR__ . '/../includes/db.php';

$page_title = "Flight Operational Update";
$active_nav = "airport";

$message = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $flightid = strtoupper(trim($_POST['flightid'] ?? ''));
    $station = strtoupper(trim($_POST['station'] ?? ''));
    $ardep = trim($_POST['ardep'] ?? '');

    if (!empty($flightid) && !empty($station) && !empty($ardep)) {
        if ($ardep === 'arrived') {
            // Fetch PNRs for this flight
            $stmt = $conn->prepare("SELECT pnr FROM statuses WHERE description = ?");
            $stmt->bind_param("s", $flightid);
            $stmt->execute();
            $stats = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

            if (count($stats) === 0) {
                $error = "No active flight status or PNR records found for Flight '$flightid'.";
            } else {
                foreach ($stats as $st) {
                    $pnrVal = $st['pnr'];
                    // Update Passenger if destination matches current station
                    $stmtP = $conn->prepare("SELECT destination FROM passengers WHERE pnr = ?");
                    $stmtP->bind_param("s", $pnrVal);
                    $stmtP->execute();
                    $pas = $stmtP->get_result()->fetch_assoc();
                    if ($pas && $pas['destination'] === $station) {
                        $upd = $conn->prepare("UPDATE statuses SET board_status = 'At Destination', description = ? WHERE pnr = ?");
                        $upd->bind_param("ss", $station, $pnrVal);
                        $upd->execute();
                    }

                    // Update Goods if destination matches current station
                    $stmtG = $conn->prepare("SELECT destination FROM goods WHERE pnr = ?");
                    $stmtG->bind_param("s", $pnrVal);
                    $stmtG->execute();
                    $gds = $stmtG->get_result()->fetch_assoc();
                    if ($gds && $gds['destination'] === $station) {
                        $upd = $conn->prepare("UPDATE statuses SET board_status = 'At Destination', description = ? WHERE pnr = ?");
                        $upd->bind_param("ss", $station, $pnrVal);
                        $upd->execute();
                    }
                }

                // Update LiveFlight status
                $newStatus = "Arrived at " . $station;
                $stmtLf = $conn->prepare("UPDATE live_flights SET status = ? WHERE flight_id = ?");
                $stmtLf->bind_param("ss", $newStatus, $flightid);
                $stmtLf->execute();

                $message = "Flight & Passenger Status Updated: Arrived at $station!";
            }
        } else {
            // Departed case
            $stmtF = $conn->prepare("SELECT destination FROM flights WHERE flight_id = ?");
            $stmtF->bind_param("s", $flightid);
            $stmtF->execute();
            $flgtData = $stmtF->get_result()->fetch_assoc();

            if (!$flgtData) {
                $error = "Flight ID '$flightid' not found.";
            } else {
                if ($station === $flgtData['destination']) {
                    $newStatus = "Reached Destination " . $station;
                } else {
                    $newStatus = "Departed from " . $station;
                }

                $stmtLf = $conn->prepare("UPDATE live_flights SET status = ? WHERE flight_id = ?");
                $stmtLf->bind_param("ss", $newStatus, $flightid);
                $stmtLf->execute();

                $message = "Flight Movement Updated: $newStatus!";
            }
        }
    } else {
        $error = "Please fill in all status update fields.";
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Flight Status & Movement Update</h1>
        <p class="page-description">Record station arrival or departure events for real-time flight tracking.</p>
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

<?php if (!empty($error)): ?>
    <div class="alert alert-danger" style="max-width: 600px; margin: 0 auto 1.5rem;">
        <i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="glass-card" style="max-width: 600px; margin: 0 auto;">
    <form action="" method="POST">
        <h3 class="card-title" style="margin-bottom: 1.25rem;">Flight Movement Details</h3>

        <div class="form-group">
            <label class="form-label">* Flight ID</label>
            <input type="text" name="flightid" class="form-control" placeholder="e.g. AI101" required />
        </div>

        <div class="form-group">
            <label class="form-label">* Current Station City Code</label>
            <input type="text" name="station" class="form-control" placeholder="e.g. BOM" required />
        </div>

        <div class="form-group" style="margin-bottom: 1.75rem;">
            <label class="form-label">* Movement Event Type</label>
            <div style="display: flex; gap: 1rem; margin-top: 0.5rem;">
                <label class="checkbox-chip" style="flex: 1; justify-content: center; padding: 0.75rem;">
                    <input type="radio" name="ardep" value="arrived" required> <i class="fa-solid fa-plane-arrival"></i> Arrived
                </label>
                <label class="checkbox-chip" style="flex: 1; justify-content: center; padding: 0.75rem;">
                    <input type="radio" name="ardep" value="departed" required> <i class="fa-solid fa-plane-departure"></i> Departed
                </label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">
            <i class="fa-solid fa-tower-cell"></i> Update Flight Movement Status
        </button>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
