<?php
// =====================================================
// admin/logout.php — ends the admin session
// =====================================================
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $_SESSION = [];
    session_destroy();
}

header('Location: login.php');
exit;