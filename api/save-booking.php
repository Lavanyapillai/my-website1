
<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

require_once __DIR__ . "/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Invalid request method.");
}

// Get booking details
$full_name = trim($_POST["full_name"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$email = trim($_POST["email"] ?? "");
$booking_date = $_POST["booking_date"] ?? "";
$booking_time = $_POST["booking_time"] ?? "";
$guests = filter_var($_POST["guests"] ?? null, FILTER_VALIDATE_INT);
$special_request = trim($_POST["special_request"] ?? "");

// Validate required fields
if (
    $full_name === "" ||
    $phone === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $booking_date === "" ||
    $booking_time === "" ||
    $guests === false ||
    $guests === null ||
    $guests < 1
) {
    http_response_code(400);
    exit("Please enter valid booking details.");
}

// Save reservation using a prepared statement
$sql = "INSERT INTO reservations
        (full_name, phone, email, booking_date,
         booking_time, guests, special_request)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    http_response_code(500);
    exit("Could not prepare booking.");
}

$stmt->bind_param(
    "sssssis",
    $full_name,
    $phone,
    $email,
    $booking_date,
    $booking_time,
    $guests,
    $special_request
);

if ($stmt->execute()) {
    echo "Your Spice Garden reservation has been saved successfully!";
} else {
    http_response_code(500);
    echo "Sorry, your booking could not be saved.";
}

$stmt->close();
$conn->close();

?>
