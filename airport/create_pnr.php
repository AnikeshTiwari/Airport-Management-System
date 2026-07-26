<?php
// airport/create_pnr.php - Create Passenger or Goods Booking (Generate PNR)
require_once __DIR__ . '/../includes/auth.php';
check_auth();
require_once __DIR__ . '/../includes/db.php';

$page_title = "Create New Booking / PNR";
$active_nav = "airport";

$message = "";
$error = "";

// Auto-generate next PNR ID
$maxPnr = $conn->query("SELECT MAX(CAST(SUBSTRING(pnr, 4) AS UNSIGNED)) as max_id FROM statuses WHERE pnr LIKE 'PNR%'")->fetch_assoc()['max_id'] ?? 15;
$nextPnr = "PNR" . str_pad($maxPnr + 1, 3, '0', STR_PAD_LEFT);

// Fetch all registered flights for dropdown
$flights = $conn->query("SELECT flight_id, source, destination FROM flights ORDER BY flight_id ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_type = trim($_POST['booking_type'] ?? 'passenger'); // passenger or goods
    $pnr = strtoupper(trim($_POST['pnr'] ?? ''));
    $flightid = strtoupper(trim($_POST['flightid'] ?? ''));
    $name_or_item = trim($_POST['name_or_item'] ?? '');
    
    // Get source & destination for the selected flight
    $stmtF = $conn->prepare("SELECT source, destination FROM flights WHERE flight_id = ?");
    $stmtF->bind_param("s", $flightid);
    $stmtF->execute();
    $fltData = $stmtF->get_result()->fetch_assoc();

    if (!$fltData) {
        $error = "Flight ID '$flightid' does not exist. Please select a valid flight.";
    } elseif (empty($pnr) || empty($name_or_item)) {
        $error = "Please fill in all required fields.";
    } else {
        // Check if PNR already exists
        $chkPnr = $conn->prepare("SELECT pnr FROM statuses WHERE pnr = ?");
        $chkPnr->bind_param("s", $pnr);
        $chkPnr->execute();
        if ($chkPnr->get_result()->num_rows > 0) {
            $error = "PNR '$pnr' already exists! Please use a different PNR number.";
        } else {
            $conn->begin_transaction();
            try {
                // 1. Insert into statuses table
                $stmtS = $conn->prepare("INSERT INTO statuses (pnr, board_status, description) VALUES (?, 'At Source', ?)");
                $stmtS->bind_param("ss", $pnr, $flightid);
                $stmtS->execute();

                // 2. Insert into passengers or goods
                if ($booking_type === 'passenger') {
                    $stmtP = $conn->prepare("INSERT INTO passengers (name, pnr, flight_id, source, destination) VALUES (?, ?, ?, ?, ?)");
                    $stmtP->bind_param("sssss", $name_or_item, $pnr, $flightid, $fltData['source'], $fltData['destination']);
                    $stmtP->execute();
                    $msgDetail = "Passenger '$name_or_item'";
                } else {
                    $stmtG = $conn->prepare("INSERT INTO goods (item, pnr, flight_id, source, destination) VALUES (?, ?, ?, ?, ?)");
                    $stmtG->bind_param("sssss", $name_or_item, $pnr, $flightid, $fltData['source'], $fltData['destination']);
                    $stmtG->execute();
                    $msgDetail = "Cargo/Item '$name_or_item'";
                }

                $conn->commit();
                $message = "Booking Created Successfully! Generated $msgDetail with <b>PNR: $pnr</b> for Flight <b>$flightid</b> ($fltData[source] &rarr; $fltData[destination]).";
                
                // Recalculate next PNR
                $maxPnr++;
                $nextPnr = "PNR" . str_pad($maxPnr + 1, 3, '0', STR_PAD_LEFT);
            } catch (Exception $e) {
                $conn->rollback();
                $error = "Error creating booking: " . $e->getMessage();
            }
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">New Passenger / Cargo Booking</h1>
        <p class="page-description">Generate a new PNR record for a flight to enable boarding operations.</p>
    </div>
    <div>
        <a href="/airport project diploma/airport/boarding.php" class="btn btn-primary" style="margin-right: 0.5rem;">
            <i class="fa-solid fa-plane-arrival"></i> Go to Boarding
        </a>
        <a href="/airport project diploma/airport/index.php" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Back to Office
        </a>
    </div>
</div>

<?php if (!empty($message)): ?>
    <div class="alert alert-success" style="max-width: 650px; margin: 0 auto 1.5rem;">
        <i class="fa-solid fa-circle-check"></i> <?= $message ?>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger" style="max-width: 650px; margin: 0 auto 1.5rem;">
        <i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="glass-card" style="max-width: 650px; margin: 0 auto;">
    <form action="" method="POST">
        <h3 class="card-title" style="margin-bottom: 1.25rem;">
            <i class="fa-solid fa-ticket" style="color: var(--accent-cyan);"></i> Booking Information
        </h3>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label class="form-label">* Select Booking Type</label>
            <div style="display: flex; gap: 1rem;">
                <label class="checkbox-chip active" id="chip-passenger" style="flex: 1; justify-content: center; padding: 0.75rem;" onclick="setBookingType('passenger')">
                    <input type="radio" name="booking_type" value="passenger" checked> <i class="fa-solid fa-user"></i> Passenger
                </label>
                <label class="checkbox-chip" id="chip-goods" style="flex: 1; justify-content: center; padding: 0.75rem;" onclick="setBookingType('goods')">
                    <input type="radio" name="booking_type" value="goods"> <i class="fa-solid fa-box"></i> Cargo / Goods
                </label>
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">* PNR Number (Auto-Generated)</label>
                <input type="text" name="pnr" class="form-control" value="<?= htmlspecialchars($nextPnr) ?>" required />
            </div>

            <div class="form-group">
                <label class="form-label">* Select Flight ID</label>
                <select name="flightid" class="form-control" required style="background: rgba(15, 23, 42, 0.9);">
                    <option value="">-- Choose Flight --</option>
                    <?php while ($f = $flights->fetch_assoc()): ?>
                        <option value="<?= htmlspecialchars($f['flight_id']) ?>">
                            <?= htmlspecialchars($f['flight_id']) ?> (<?= htmlspecialchars($f['source']) ?> &rarr; <?= htmlspecialchars($f['destination']) ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 1.75rem;">
            <label class="form-label" id="label-name-item">* Passenger Full Name</label>
            <input type="text" name="name_or_item" id="input-name-item" class="form-control" placeholder="e.g. Ankesh Kumar" required />
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary btn-block">
                <i class="fa-solid fa-plus-circle"></i> Create Booking & Generate PNR
            </button>
        </div>
    </form>
</div>

<script>
function setBookingType(type) {
    const chipPass = document.getElementById('chip-passenger');
    const chipGoods = document.getElementById('chip-goods');
    const label = document.getElementById('label-name-item');
    const input = document.getElementById('input-name-item');

    if (type === 'passenger') {
        chipPass.classList.add('active');
        chipGoods.classList.remove('active');
        label.innerHTML = '* Passenger Full Name';
        input.placeholder = 'e.g. Ankesh Kumar';
    } else {
        chipGoods.classList.add('active');
        chipPass.classList.remove('active');
        label.innerHTML = '* Cargo Item Description';
        input.placeholder = 'e.g. Medical Supplies / Electronics';
    }
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
