<?php
// =====================================================
// admin/api/update-status.php — Confirm / Cancel / Restore
// =====================================================
declare(strict_types=1);
require __DIR__ . '/../includes/api.php';

api_require_post();
api_require_login();
api_check_csrf();

$input  = read_json_body();
$id     = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$status = $input['status'] ?? '';

if ($id === false || !in_array($status, ['pending', 'confirmed', 'cancelled'], true)) {
    send_json(['success' => false, 'message' => 'Invalid request.'], 400);
}

// Check the booking exists
$check = $pdo->prepare('SELECT id FROM reservations WHERE id = ?');
$check->execute([$id]);
if (!$check->fetch()) {
    send_json(['success' => false, 'message' => "Booking #$id was not found."], 404);
}

$stmt = $pdo->prepare('UPDATE reservations SET status = ? WHERE id = ?');
$stmt->execute([$status, $id]);

send_json(['success' => true, 'message' => "Booking #$id is now $status."]);