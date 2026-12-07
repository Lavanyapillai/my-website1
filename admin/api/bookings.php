<?php
// =====================================================
// admin/api/bookings.php — sends bookings + card numbers as JSON
// =====================================================
declare(strict_types=1);
require __DIR__ . '/../includes/api.php';

api_require_login();

// ---------- 1. Read and clean the filters ----------
$allowedStatuses = ['pending', 'confirmed', 'cancelled'];

$status = $_GET['status'] ?? 'all';
if (!in_array($status, $allowedStatuses, true)) {
    $status = 'all';
}

$from = $_GET['from'] ?? '';
$to   = $_GET['to'] ?? '';
$q    = trim((string) ($_GET['q'] ?? ''));

$isValidDate = fn($d) => is_string($d) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) === 1;
if (!$isValidDate($from)) { $from = ''; }
if (!$isValidDate($to))   { $to = ''; }

// ---------- 2. Numbers for the summary cards ----------
$stats = $pdo->query("
    SELECT
        COUNT(*)                      AS total,
        SUM(status = 'pending')       AS pending,
        SUM(status = 'confirmed')     AS confirmed,
        SUM(status = 'cancelled')     AS cancelled,
        SUM(booking_date = CURDATE()) AS today
    FROM reservations
")->fetch();

foreach ($stats as $key => $value) {
    $stats[$key] = (int) $value;
}

// ---------- 3. Build the search query safely ----------
$where  = [];
$params = [];

if ($status !== 'all') {
    $where[] = 'status = :status';
    $params[':status'] = $status;
}
if ($from !== '') {
    $where[] = 'booking_date >= :from';
    $params[':from'] = $from;
}
if ($to !== '') {
    $where[] = 'booking_date <= :to';
    $params[':to'] = $to;
}
if ($q !== '') {
    $where[] = '(full_name LIKE :q1 OR phone LIKE :q2 OR email LIKE :q3)';
    $like = '%' . $q . '%';
    $params[':q1'] = $like;
    $params[':q2'] = $like;
    $params[':q3'] = $like;
}

$sql = 'SELECT * FROM reservations';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY booking_date DESC, booking_time DESC, id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

// ---------- 4. Make dates and times look nice ----------
function nice_date($value): string
{
    $t = strtotime((string) $value);
    return $t ? date('d M Y', $t) : (string) $value;
}

function nice_time($value): string
{
    $t = strtotime((string) $value);
    return $t ? date('h:i A', $t) : (string) $value;
}

$today    = date('Y-m-d');
$bookings = [];

foreach ($rows as $r) {
    $id      = (int) $r['id'];
    $created = strtotime((string) $r['created_at']);

    $bookings[] = [
        'id'        => $id,
        'code'      => 'SG-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT),
        'name'      => $r['full_name'],
        'email'     => $r['email'],
        'phone'     => $r['phone'],
        'date'      => nice_date($r['booking_date']),
        'is_past'   => (string) $r['booking_date'] < $today,
        'time'      => nice_time($r['booking_time']),
        'guests'    => $r['guests'],
        'request'   => $r['special_request'] ?? '',
        'status'    => strtolower((string) $r['status']),
        'booked_on' => $created ? date('d M Y, h:i A', $created) : '',
    ];
}

// ---------- 5. Send everything as JSON ----------
send_json([
    'success'  => true,
    'admin'    => $_SESSION['admin_name'] ?? 'Admin',
    'csrf'     => csrf_token(),
    'stats'    => $stats,
    'bookings' => $bookings,
]);