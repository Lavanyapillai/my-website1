<?php
// =====================================================
// admin/includes/api.php — shared helpers for all admin APIs
// =====================================================
declare(strict_types=1);
require __DIR__ . '/auth.php';
require __DIR__ . '/db.php';

// Every API answers in JSON
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

// Send JSON and stop
function send_json(array $data, int $code = 200): never
{
    http_response_code($code);
    echo json_encode($data);
    exit;
}

// Only logged-in admins can use the API
function api_require_login(): void
{
    if (!is_logged_in()) {
        send_json(['success' => false, 'message' => 'Please log in again.'], 401);
    }
}

// Only allow POST (for actions that change data)
function api_require_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        send_json(['success' => false, 'message' => 'Method not allowed.'], 405);
    }
}

// Check the secret security code sent by JavaScript
function api_check_csrf(): void
{
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        send_json(['success' => false, 'message' => 'Security check failed. Please refresh the page.'], 403);
    }
}

// Read the JSON that JavaScript sent
function read_json_body(): array
{
    $data = json_decode(file_get_contents('php://input') ?: '', true);
    return is_array($data) ? $data : [];
}