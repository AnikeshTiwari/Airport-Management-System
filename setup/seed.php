<?php
// setup/seed.php - Database initialization and seeding script
$host = 'localhost';
$user = 'root';
$pass = '';

echo "=== Airport Management System Database Setup ===\n";

// Connect to MySQL server
$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error . "\n");
}

// Read and execute schema
$sql = file_get_contents(__DIR__ . '/database.sql');
if ($conn->multi_query($sql)) {
    do {
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->next_result());
}
echo "✓ Schema created successfully.\n";

$conn->select_db('airport_diploma');

// 1. Create Default Admin User (username: admin, password: admin123)
$conn->query("DELETE FROM users WHERE username = 'admin'");
$passwordHash = password_hash('admin123', PASSWORD_BCRYPT);
$stmt = $conn->prepare("INSERT INTO users (username, password_hash, email) VALUES (?, ?, ?)");
$adminUser = 'admin';
$adminEmail = 'admin@airport.com';
$stmt->bind_param("sss", $adminUser, $passwordHash, $adminEmail);
$stmt->execute();
echo "✓ Default Admin created (admin / admin123).\n";

// 2. Seed Flights
$conn->query("SET FOREIGN_KEY_CHECKS = 0");
$conn->query("TRUNCATE TABLE schedules");
$conn->query("TRUNCATE TABLE live_flights");
$conn->query("TRUNCATE TABLE passengers");
$conn->query("TRUNCATE TABLE goods");
$conn->query("TRUNCATE TABLE statuses");
$conn->query("TRUNCATE TABLE flights");
$conn->query("TRUNCATE TABLE aeroplanes");
$conn->query("SET FOREIGN_KEY_CHECKS = 1");

$flights = [
    ["AI101", "DEL", "BOM", 1, 1, 1, 1, 1, 0, 0, 180],
    ["AI202", "BOM", "BLR", 1, 0, 1, 0, 1, 1, 0, 150],
    ["AI303", "DEL", "CCU", 0, 1, 0, 1, 0, 1, 1, 200],
    ["AI404", "BLR", "HYD", 1, 1, 1, 1, 1, 1, 1, 120],
    ["AI505", "CCU", "DEL", 1, 0, 1, 0, 1, 0, 1, 160],
    ["AI606", "HYD", "BOM", 0, 1, 1, 0, 1, 1, 0, 140],
    ["AI707", "DEL", "GOI", 1, 1, 0, 1, 0, 1, 1, 170],
    ["AI808", "BOM", "CCU", 0, 0, 1, 1, 1, 0, 1, 190],
    ["AI909", "BLR", "DEL", 1, 1, 1, 0, 1, 1, 0, 210],
    ["AI010", "GOI", "HYD", 0, 1, 0, 1, 1, 1, 1, 130],
];

$stmt = $conn->prepare("INSERT INTO flights (flight_id, source, destination, monday, tuesday, wednesday, thursday, friday, saturday, sunday, passenger_cap) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
foreach ($flights as $f) {
    $stmt->bind_param("sssiiiiiiii", $f[0], $f[1], $f[2], $f[3], $f[4], $f[5], $f[6], $f[7], $f[8], $f[9], $f[10]);
    $stmt->execute();
}
echo "✓ 10 Flights seeded.\n";

// 3. Seed Aeroplanes
$planes = [
    ["VT-ANB", "Boeing", "737-800", 189],
    ["VT-ANC", "Airbus", "A320neo", 180],
    ["VT-AND", "Boeing", "777-300ER", 342],
    ["VT-ANE", "Airbus", "A321neo", 220],
    ["VT-ANF", "Boeing", "787-8", 256],
    ["VT-ANG", "ATR", "ATR 72-600", 70],
    ["VT-ANH", "Embraer", "E190-E2", 114],
    ["VT-ANI", "Airbus", "A350-900", 300],
];

$stmt = $conn->prepare("INSERT INTO aeroplanes (aeroplane_id, manufacturer, model_no, passenger_cap) VALUES (?, ?, ?, ?)");
foreach ($planes as $p) {
    $stmt->bind_param("sssi", $p[0], $p[1], $p[2], $p[3]);
    $stmt->execute();
}
echo "✓ 8 Aeroplanes seeded.\n";

// 4. Seed Schedules
$schedules = [
    ["AI101", "DEL", "BOM", "06:00:00", "05:00:00"],
    ["AI202", "BOM", "PNQ", "09:30:00", "08:00:00"],
    ["AI202", "PNQ", "BLR", "11:45:00", "10:00:00"],
    ["AI303", "DEL", "CCU", "14:30:00", "12:00:00"],
    ["AI404", "BLR", "HYD", "16:00:00", "15:00:00"],
    ["AI505", "CCU", "LKO", "10:30:00", "08:30:00"],
    ["AI505", "LKO", "DEL", "12:30:00", "11:00:00"],
    ["AI606", "HYD", "BOM", "19:00:00", "17:30:00"],
    ["AI707", "DEL", "BOM", "09:00:00", "07:00:00"],
    ["AI707", "BOM", "GOI", "11:30:00", "09:30:00"],
    ["AI808", "BOM", "NAG", "14:00:00", "12:30:00"],
    ["AI808", "NAG", "CCU", "17:00:00", "14:30:00"],
    ["AI909", "BLR", "DEL", "22:00:00", "19:30:00"],
    ["AI010", "GOI", "HYD", "18:00:00", "16:30:00"],
];

$stmt = $conn->prepare("INSERT INTO schedules (flight_id, source, destination, arrival, departure) VALUES (?, ?, ?, ?, ?)");
foreach ($schedules as $s) {
    $stmt->bind_param("sssss", $s[0], $s[1], $s[2], $s[3], $s[4]);
    $stmt->execute();
}
echo "✓ 14 Schedules seeded.\n";

// 5. Seed Live Flights
$liveFlights = [
    ["AI101", "Departed from DEL"],
    ["AI202", "At Source"],
    ["AI303", "Arrived at CCU"],
    ["AI404", "Departed from BLR"],
    ["AI505", "At Source"],
    ["AI606", "Arrived at BOM"],
    ["AI707", "Departed from DEL"],
    ["AI808", "At Source"],
    ["AI909", "Reached Destination DEL"],
    ["AI010", "Departed from GOI"],
];

$stmt = $conn->prepare("INSERT INTO live_flights (flight_id, status) VALUES (?, ?)");
foreach ($liveFlights as $lf) {
    $stmt->bind_param("ss", $lf[0], $lf[1]);
    $stmt->execute();
}
echo "✓ 10 Live Flights seeded.\n";

// 6. Seed Statuses (PNRs)
$statuses = [
    ["PNR001", "On Board", "AI101"],
    ["PNR002", "On Board", "AI101"],
    ["PNR003", "At Source", "AI202"],
    ["PNR004", "At Source", "AI303"],
    ["PNR005", "On Board", "AI404"],
    ["PNR006", "At Source", "AI505"],
    ["PNR007", "On Board", "AI606"],
    ["PNR008", "At Source", "AI707"],
    ["PNR009", "On Board", "AI808"],
    ["PNR010", "At Source", "AI909"],
    ["PNR011", "On Board", "AI010"],
    ["PNR012", "At Source", "AI101"],
    ["PNR013", "On Board", "AI303"],
    ["PNR014", "At Source", "AI404"],
    ["PNR015", "On Board", "AI707"],
];

$stmt = $conn->prepare("INSERT INTO statuses (pnr, board_status, description) VALUES (?, ?, ?)");
foreach ($statuses as $st) {
    $stmt->bind_param("sss", $st[0], $st[1], $st[2]);
    $stmt->execute();
}
echo "✓ 15 PNR Statuses seeded.\n";

// 7. Seed Passengers
$passengers = [
    ["Rahul Sharma",    "PNR001", "AI101", "DEL", "BOM"],
    ["Priya Patel",     "PNR002", "AI101", "DEL", "BOM"],
    ["Amit Kumar",      "PNR003", "AI202", "BOM", "BLR"],
    ["Sneha Reddy",     "PNR004", "AI303", "DEL", "CCU"],
    ["Vikram Singh",    "PNR005", "AI404", "BLR", "HYD"],
    ["Anita Desai",     "PNR006", "AI505", "CCU", "DEL"],
    ["Raj Malhotra",    "PNR007", "AI606", "HYD", "BOM"],
    ["Kavita Nair",     "PNR008", "AI707", "DEL", "GOI"],
    ["Suresh Iyer",     "PNR010", "AI909", "BLR", "DEL"],
    ["Deepa Gupta",     "PNR011", "AI010", "GOI", "HYD"],
    ["Manoj Tiwari",    "PNR012", "AI101", "DEL", "BOM"],
    ["Ritu Agarwal",    "PNR013", "AI303", "DEL", "CCU"],
    ["Sanjay Joshi",    "PNR014", "AI404", "BLR", "HYD"],
    ["Meera Kapoor",    "PNR015", "AI707", "DEL", "GOI"],
];

$stmt = $conn->prepare("INSERT INTO passengers (name, pnr, flight_id, source, destination) VALUES (?, ?, ?, ?, ?)");
foreach ($passengers as $p) {
    $stmt->bind_param("sssss", $p[0], $p[1], $p[2], $p[3], $p[4]);
    $stmt->execute();
}
echo "✓ 14 Passengers seeded.\n";

// 8. Seed Goods
$goods = [
    ["Electronics",     "PNR009", "AI808", "BOM", "CCU"],
    ["Medical Supplies","PNR009", "AI808", "BOM", "CCU"],
    ["Textiles",        "PNR003", "AI202", "BOM", "BLR"],
    ["Auto Parts",      "PNR006", "AI505", "CCU", "DEL"],
    ["Pharmaceuticals", "PNR004", "AI303", "DEL", "CCU"],
    ["Food Items",      "PNR012", "AI101", "DEL", "BOM"],
];

$stmt = $conn->prepare("INSERT INTO goods (item, pnr, flight_id, source, destination) VALUES (?, ?, ?, ?, ?)");
foreach ($goods as $g) {
    $stmt->bind_param("sssss", $g[0], $g[1], $g[2], $g[3], $g[4]);
    $stmt->execute();
}
echo "✓ 6 Goods seeded.\n";

echo "=== Seeding Complete Successfully! ===\n";
