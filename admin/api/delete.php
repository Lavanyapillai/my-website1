<?php
// =====================================================
// admin/api/delete.php — delete cancelled or past bookings only
// =====================================================
declare(strict_types=1);
require __DIR__ . '/../includes/api.php';

api_require_post();
api_require_login();
api_check_csrf();

$input = read_json_body();
$id    = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($id === false) {
    send_json(['success' => false, 'message' => 'Invalid request.'], 400);
}

$stmt = $pdo->prepare("
    DELETE FROM reservations
    WHERE id = ? AND (status = 'cancelled' OR booking_date < CURDATE())
");
$stmt->execute([$id]);

if ($stmt->rowCount() === 1) {
    send_json(['success' => true, 'message' => "Booking #$id deleted."]);
}

send_json(['success' => false, 'message' => "Booking #$id can't be deleted. Only cancelled or past bookings can be deleted."], 400);