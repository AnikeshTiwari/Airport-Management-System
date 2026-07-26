<?php
// live/pnr.php - Live Passenger & Goods PNR Status
require_once __DIR__ . '/../includes/auth.php';
check_auth();
require_once __DIR__ . '/../includes/db.php';

$page_title = "Live PNR Status";
$active_nav = "live";

$pnr = strtoupper(trim($_GET['pnr'] ?? ''));
$pnr_result = null;
$passenger_details = null;
$goods_details = [];
$error = "";

if (!empty($pnr)) {
    // 1. Fetch PNR Status
    $stmt = $conn->prepare("SELECT pnr, board_status, description FROM statuses WHERE pnr = ?");
    $stmt->bind_param("s", $pnr);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        $pnr_result = $row;

        // 2. Fetch Passenger
        $stmtP = $conn->prepare("SELECT name, flight_id, source, destination FROM passengers WHERE pnr = ?");
        $stmtP->bind_param("s", $pnr);
        $stmtP->execute();
        $passenger_details = $stmtP->get_result()->fetch_assoc();

        // 3. Fetch Goods
        $stmtG = $conn->prepare("SELECT item, flight_id, source, destination FROM goods WHERE pnr = ?");
        $stmtG->bind_param("s", $pnr);
        $stmtG->execute();
        $goods_details = $stmtG->get_result()->fetch_all(MYSQLI_ASSOC);

    } else {
        $error = "No status record found for PNR '$pnr'.";
    }
}

// Fetch list of sample PNRs
$sample_pnrs = $conn->query("SELECT pnr, board_status, description FROM statuses ORDER BY pnr ASC LIMIT 10");

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Live PNR Status Tracker</h1>
        <p class="page-description">Enter a PNR number to view boarding status, flight assignment, passenger, or cargo details.</p>
    </div>
    <a href="/airport project diploma/live/index.php" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Back to Live Home
    </a>
</div>

<!-- Search Form -->
<div class="glass-card" style="max-width: 600px; margin: 0 auto 2rem;">
    <form action="" method="GET" style="display: flex; gap: 10px;">
        <input type="text" name="pnr" class="form-control" placeholder="Enter PNR Number (e.g. PNR001)" value="<?= htmlspecialchars($pnr) ?>" required>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Check PNR</button>
    </form>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger" style="max-width: 600px; margin: 0 auto 2rem;">
        <i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<?php if ($pnr_result): ?>
    <div class="glass-card" style="max-width: 600px; margin: 0 auto 2rem; border-color: var(--accent-emerald);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
            <h3 class="card-title" style="margin-bottom: 0;">
                <i class="fa-solid fa-ticket" style="color: var(--accent-emerald);"></i> PNR: <?= htmlspecialchars($pnr_result['pnr']) ?>
            </h3>
            <span class="badge badge-success">
                <?= htmlspecialchars($pnr_result['board_status']) ?>
            </span>
        </div>

        <div class="grid-2" style="margin-bottom: 1rem;">
            <div style="background: rgba(15, 23, 42, 0.5); padding: 1rem; border-radius: var(--radius-sm);">
                <div style="font-size: 0.8rem; color: var(--text-muted);">Assigned Flight / Description</div>
                <div style="font-size: 1.1rem; font-weight: 700; color: var(--primary);">
                    <?= htmlspecialchars($pnr_result['description']) ?>
                </div>
            </div>

            <div style="background: rgba(15, 23, 42, 0.5); padding: 1rem; border-radius: var(--radius-sm);">
                <div style="font-size: 0.8rem; color: var(--text-muted);">Boarding Status</div>
                <div style="font-size: 1.1rem; font-weight: 700; color: var(--accent-cyan);">
                    <?= htmlspecialchars($pnr_result['board_status']) ?>
                </div>
            </div>
        </div>

        <?php if ($passenger_details): ?>
            <div style="background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.2); padding: 1rem; border-radius: var(--radius-md); margin-top: 1rem;">
                <h4 style="font-size: 0.95rem; font-weight: 700; color: var(--primary); margin-bottom: 0.5rem;">
                    <i class="fa-solid fa-user-check"></i> Passenger Information
                </h4>
                <div style="font-size: 0.9rem; line-height: 1.6;">
                    <b>Name:</b> <?= htmlspecialchars($passenger_details['name']) ?><br>
                    <b>Flight:</b> <?= htmlspecialchars($passenger_details['flight_id']) ?><br>
                    <b>Route:</b> <?= htmlspecialchars($passenger_details['source']) ?> &rarr; <?= htmlspecialchars($passenger_details['destination']) ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($goods_details)): ?>
            <div style="background: rgba(168, 85, 247, 0.1); border: 1px solid rgba(168, 85, 247, 0.2); padding: 1rem; border-radius: var(--radius-md); margin-top: 1rem;">
                <h4 style="font-size: 0.95rem; font-weight: 700; color: var(--accent-purple); margin-bottom: 0.5rem;">
                    <i class="fa-solid fa-box-open"></i> Cargo / Goods Information
                </h4>
                <?php foreach ($goods_details as $g): ?>
                    <div style="font-size: 0.9rem; line-height: 1.6; border-bottom: 1px dashed rgba(255,255,255,0.1); padding-bottom: 0.4rem; margin-bottom: 0.4rem;">
                        <b>Item:</b> <?= htmlspecialchars($g['item']) ?> | 
                        <b>Route:</b> <?= htmlspecialchars($g['source']) ?> &rarr; <?= htmlspecialchars($g['destination']) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<!-- Sample PNR List Table -->
<div class="glass-card">
    <h3 class="card-title" style="margin-bottom: 1rem;">Registered PNR Sample List</h3>
    <div class="table-responsive">
        <table class="glass-table">
            <thead>
                <tr>
                    <th>PNR Number</th>
                    <th>Boarding Status</th>
                    <th>Flight / Description</th>
                    <th>Quick Check</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $sample_pnrs->fetch_assoc()): ?>
                    <tr>
                        <td><span class="badge badge-info"><?= htmlspecialchars($row['pnr']) ?></span></td>
                        <td>
                            <span class="badge <?= $row['board_status'] === 'On Board' ? 'badge-success' : 'badge-warning' ?>">
                                <?= htmlspecialchars($row['board_status']) ?>
                            </span>
                        </td>
                        <td><b><?= htmlspecialchars($row['description']) ?></b></td>
                        <td>
                            <a href="?pnr=<?= urlencode($row['pnr']) ?>" class="btn btn-secondary" style="padding: 0.3rem 0.6rem; font-size: 0.75rem;">
                                <i class="fa-solid fa-eye"></i> View PNR
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
