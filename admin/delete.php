<?php
// =====================================================
// admin/delete.php — permanently delete a booking
// Rule: only CANCELLED or PAST bookings can be deleted.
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

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    flash('Invalid request.', 'error');
} else {
    // The rule is checked inside the SQL too, so it can't be skipped
    $stmt = $pdo->prepare(
        "DELETE FROM reservations
         WHERE id = ? AND (status = 'cancelled' OR booking_date < CURDATE())"
    );
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        flash("Booking SG-" . str_pad((string) $id, 4, '0', STR_PAD_LEFT) . " was deleted.");
    } else {
        flash('Only cancelled or past bookings can be deleted.', 'error');
    }
}

header('Location: ' . safe_back());
exit;