<?php
// schedule/create.php - Create Flight Schedule
require_once __DIR__ . '/../includes/auth.php';
check_auth();
require_once __DIR__ . '/../includes/db.php';

$page_title = "Create Flight Schedule";
$active_nav = "schedule";

$message = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $flightid = strtoupper(trim($_POST['flightid'] ?? ''));
    $source = strtoupper(trim($_POST['source'] ?? ''));
    $destination = strtoupper(trim($_POST['destination'] ?? ''));
    $departures = trim($_POST['departures'] ?? '');
    $arrivald = trim($_POST['arrivald'] ?? '');
    
    $monday = isset($_POST['monday']) ? 1 : 0;
    $tuesday = isset($_POST['tuesday']) ? 1 : 0;
    $wednesday = isset($_POST['wednesday']) ? 1 : 0;
    $thursday = isset($_POST['thursday']) ? 1 : 0;
    $friday = isset($_POST['friday']) ? 1 : 0;
    $saturday = isset($_POST['saturday']) ? 1 : 0;
    $sunday = isset($_POST['sunday']) ? 1 : 0;

    $stopCount = intval($_POST['count'] ?? 0);

    if (!empty($flightid) && !empty($source) && !empty($destination) && !empty($departures) && !empty($arrivald)) {
        // Check if flight already exists
        $check = $conn->prepare("SELECT flight_id FROM flights WHERE flight_id = ?");
        $check->bind_param("s", $flightid);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $error = "Flight ID '$flightid' already exists! Use Update / Reschedule instead.";
        } else {
            $conn->begin_transaction();
            try {
                // 1. Insert Flight
                $stmt = $conn->prepare("INSERT INTO flights (flight_id, source, destination, monday, tuesday, wednesday, thursday, friday, saturday, sunday, passenger_cap) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 100)");
                $stmt->bind_param("sssiiiiiii", $flightid, $source, $destination, $monday, $tuesday, $wednesday, $thursday, $friday, $saturday, $sunday);
                $stmt->execute();

                // 2. Insert LiveFlight status
                $stmtLf = $conn->prepare("INSERT INTO live_flights (flight_id, status) VALUES (?, 'At Source')");
                $stmtLf->bind_param("s", $flightid);
                $stmtLf->execute();

                // 3. Build Stations & Schedules
                $stations = [$source];
                $arrivals = [$departures]; // First departure used as placeholder
                $departuresList = [$departures];

                for ($i = 1; $i <= $stopCount; $i++) {
                    if (isset($_POST["s$i"]) && !empty($_POST["s$i"])) {
                        $stations[] = strtoupper(trim($_POST["s$i"]));
                        $arrivals[] = trim($_POST["a$i"]);
                        $departuresList[] = trim($_POST["d$i"]);
                    }
                }

                $stations[] = $destination;
                $arrivals[] = $arrivald;
                $departuresList[] = $arrivald;

                // Save schedule legs
                $stmtSch = $conn->prepare("INSERT INTO schedules (flight_id, source, destination, arrival, departure) VALUES (?, ?, ?, ?, ?)");
                
                $n = count($stations);
                for ($i = 0; $i < $n - 1; $i++) {
                    $legSource = $stations[$i];
                    $legDest = $stations[$i + 1];
                    $legArr = ($i === 0) ? $departuresList[0] : $arrivals[$i];
                    $legDep = $departuresList[$i];

                    $stmtSch->bind_param("sssss", $flightid, $legSource, $legDest, $legArr, $legDep);
                    $stmtSch->execute();
                }

                $conn->commit();
                $message = "Flight Schedule for '$flightid' ($source -> $destination) created successfully!";
            } catch (Exception $e) {
                $conn->rollback();
                $error = "Error creating schedule: " . $e->getMessage();
            }
        }
    } else {
        $error = "Please fill in all required fields.";
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Create Flight Schedule</h1>
        <p class="page-description">Add a new flight route, departure/arrival timings, and intermediate station legs.</p>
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

<div class="glass-card" style="max-width: 800px; margin: 0 auto;">
    <form action="" method="POST">
        <input type="hidden" name="count" id="stop-count" value="0">

        <h3 class="card-title" style="margin-bottom: 1.25rem;">Flight Information</h3>

        <div class="grid-3" style="margin-bottom: 1.5rem;">
            <div class="form-group">
                <label class="form-label">* Flight ID</label>
                <input type="text" name="flightid" class="form-control" placeholder="e.g. AI101" required />
            </div>

            <div class="form-group">
                <label class="form-label">* Source City Code</label>
                <input type="text" name="source" class="form-control" placeholder="e.g. DEL" required />
            </div>

            <div class="form-group">
                <label class="form-label">* Destination City Code</label>
                <input type="text" name="destination" class="form-control" placeholder="e.g. BOM" required />
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label class="form-label">Operating Days</label>
            <div class="checkbox-group">
                <label class="checkbox-chip"><input type="checkbox" name="monday" value="1"> Monday</label>
                <label class="checkbox-chip"><input type="checkbox" name="tuesday" value="1"> Tuesday</label>
                <label class="checkbox-chip"><input type="checkbox" name="wednesday" value="1"> Wednesday</label>
                <label class="checkbox-chip"><input type="checkbox" name="thursday" value="1"> Thursday</label>
                <label class="checkbox-chip"><input type="checkbox" name="friday" value="1"> Friday</label>
                <label class="checkbox-chip"><input type="checkbox" name="saturday" value="1"> Saturday</label>
                <label class="checkbox-chip"><input type="checkbox" name="sunday" value="1"> Sunday</label>
            </div>
        </div>

        <div class="grid-2" style="margin-bottom: 1.5rem;">
            <div class="form-group">
                <label class="form-label">* Departure Time (at Source)</label>
                <input type="time" name="departures" class="form-control" required />
            </div>
            <div class="form-group">
                <label class="form-label">* Final Arrival Time (at Destination)</label>
                <input type="time" name="arrivald" class="form-control" required />
            </div>
        </div>

        <!-- Dynamic Intermediate Stops Container -->
        <div id="intermediate-stops-container"></div>

        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <button type="button" class="btn btn-secondary" onclick="addIntermediateStop()">
                <i class="fa-solid fa-location-plus"></i> Add Intermediate Station
            </button>
            <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center;">
                <i class="fa-solid fa-check"></i> Create Flight Schedule
            </button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
