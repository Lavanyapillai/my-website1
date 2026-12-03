<?php
// Show ALL errors on screen (for testing on your laptop only)
ini_set('display_errors', '1');
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

require __DIR__ . '/db.php';

echo "✅ Connected to database: " . $database . "\n";

$result = $conn->query("SELECT COUNT(*) AS total FROM reservations");
$row = $result->fetch_assoc();
echo "✅ Reservations in table: " . $row['total'] . "\n";