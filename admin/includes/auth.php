<?php
// =====================================================
// admin/includes/auth.php — sessions, login checks and security helpers
// Every admin page includes this file first.
// =====================================================
declare(strict_types=1);

date_default_timezone_set('Asia/Kolkata');

// Start a secure session (the "logged-in" memory)
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,        // ends when the browser closes
        'path'     => '/',
        'httponly' => true,     // JavaScript cannot read the cookie
        'samesite' => 'Lax',    // blocks most cross-site tricks
    ]);
    session_start();
}

const SESSION_TIMEOUT = 1800;   // 30 minutes of no activity = logged out

// Make any text safe to print on a web page
function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function is_logged_in(): bool
{
    return isset($_SESSION['admin_id']);
}

// Put this at the top of every protected page
function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
    if (time() - ($_SESSION['last_active'] ?? 0) > SESSION_TIMEOUT) {
        $_SESSION = [];
        session_destroy();
        header('Location: login.php?timeout=1');
        exit;
    }
    $_SESSION['last_active'] = time();
}

// CSRF token: a secret code that proves a form came from OUR dashboard
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verify_csrf(): void
{
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals($_SESSION['csrf'] ?? '', $sent)) {
        http_response_code(403);
        exit('Invalid request. Please go back, refresh the page and try again.');
    }
}

// One-time messages ("Booking confirmed", etc.)
function flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function get_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

// Only allow going "back" to the dashboard (stops redirect tricks)
function safe_back(): string
{
    $back = $_POST['back'] ?? 'index.php';
    return (is_string($back) && str_starts_with($back, 'index.php')) ? $back : 'index.php';
}
