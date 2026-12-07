<?php
// =====================================================
// admin/update-status.php — confirm / cancel / restore a booking
// =====================================================
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/db.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
verify_csrf();

$id     = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$status = $_POST['status'] ?? '';
$allowedStatuses = ['pending', 'confirmed', 'cancelled'];

if (!$id || !in_array($status, $allowedStatuses, true)) {
    flash('Invalid request.', 'error');
} else {
    // Prepared statement: safe from SQL injection
    $stmt = $pdo->prepare('UPDATE reservations SET status = ? WHERE id = ?');
    $stmt->execute([$status, $id]);

    if ($stmt->rowCount() > 0) {
        flash("Booking SG-" . str_pad((string) $id, 4, '0', STR_PAD_LEFT) . " is now $status.");
    } else {
        flash('No change was made (the booking may not exist or already has that status).', 'error');
    }
}

header('Location: ' . safe_back());
exit;