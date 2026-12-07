<?php
// =====================================================
// admin/index.php — Spice Garden Admin Dashboard
// =====================================================
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/db.php';
require_login();

// ---------- 1. Read and clean the filters from the address bar ----------
$allowedStatuses = ['pending', 'confirmed', 'cancelled'];

$status = $_GET['status'] ?? 'all';
if (!in_array($status, $allowedStatuses, true)) {
    $status = 'all';
}

$from = $_GET['from'] ?? '';
$to   = $_GET['to'] ?? '';
$q    = trim($_GET['q'] ?? '');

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
    $stats[$key] = (int) $value;    // turn NULL into 0 when the table is empty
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
$reservations = $stmt->fetchAll();

// ---------- 4. Small helpers for this page ----------
function tab_url(string $tabStatus): string
{
    $query = $_GET;
    $query['status'] = $tabStatus;
    return 'index.php?' . http_build_query($query);
}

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

// One small button that sends a secure POST request
function action_button(string $page, int $id, string $label, string $class, string $question, ?string $newStatus = null): void
{
    global $back;
    ?>
    <form method="POST" action="<?= e($page) ?>" data-confirm="<?= e($question) ?>">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="id" value="<?= $id ?>">
        <?php if ($newStatus !== null): ?>
            <input type="hidden" name="status" value="<?= e($newStatus) ?>">
        <?php endif; ?>
        <input type="hidden" name="back" value="<?= e($back) ?>">
        <button type="submit" class="btn-sm <?= e($class) ?>"><?= e($label) ?></button>
    </form>
    <?php
}

$back  = 'index.php' . (!empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '');
$today = date('Y-m-d');
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Spice Garden Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/admin.css">
</head>
<body>

    <!-- ===== Top bar ===== -->
    <header class="topbar">
        <div class="brand">Spice Garden <span>Admin</span></div>
        <div class="topbar-right">
            <a href="../index.html" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i> View website</a>
            <span><i class="fa-solid fa-user"></i> <?= e($_SESSION['admin_name']) ?></span>
            <form method="POST" action="logout.php">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <button type="submit" class="btn-outline">Log out</button>
            </form>
        </div>
    </header>

    <main class="container">

        <div class="page-head">
            <h1>Reservations</h1>
            <p>Manage table bookings made through the website.</p>
        </div>

        <?php if ($flash): ?>
            <div class="flash <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <!-- ===== Summary cards ===== -->
        <section class="cards">
            <div class="card">
                <i class="fa-solid fa-book"></i>
                <div><div class="num"><?= $stats['total'] ?></div><div class="label">Total bookings</div></div>
            </div>
            <div class="card pending">
                <i class="fa-solid fa-hourglass-half"></i>
                <div><div class="num"><?= $stats['pending'] ?></div><div class="label">Pending</div></div>
            </div>
            <div class="card confirmed">
                <i class="fa-solid fa-circle-check"></i>
                <div><div class="num"><?= $stats['confirmed'] ?></div><div class="label">Confirmed</div></div>
            </div>
            <div class="card cancelled">
                <i class="fa-solid fa-circle-xmark"></i>
                <div><div class="num"><?= $stats['cancelled'] ?></div><div class="label">Cancelled</div></div>
            </div>
            <div class="card">
                <i class="fa-solid fa-calendar-day"></i>
                <div><div class="num"><?= $stats['today'] ?></div><div class="label">Bookings for today</div></div>
            </div>
        </section>

        <!-- ===== Status tabs ===== -->
        <nav class="tabs">
            <a class="tab <?= $status === 'all' ? 'active' : '' ?>" href="<?= e(tab_url('all')) ?>">All (<?= $stats['total'] ?>)</a>
            <a class="tab <?= $status === 'pending' ? 'active' : '' ?>" href="<?= e(tab_url('pending')) ?>">Pending (<?= $stats['pending'] ?>)</a>
            <a class="tab <?= $status === 'confirmed' ? 'active' : '' ?>" href="<?= e(tab_url('confirmed')) ?>">Confirmed (<?= $stats['confirmed'] ?>)</a>
            <a class="tab <?= $status === 'cancelled' ? 'active' : '' ?>" href="<?= e(tab_url('cancelled')) ?>">Cancelled (<?= $stats['cancelled'] ?>)</a>
        </nav>

        <!-- ===== Search and date filters ===== -->
        <form class="filters" method="GET" action="index.php">
            <input type="hidden" name="status" value="<?= e($status) ?>">

            <div class="search">
                <label for="q">Search name, phone or email</label>
                <input type="text" id="q" name="q" value="<?= e($q) ?>" placeholder="e.g. Rahul or 98765">
            </div>
            <div>
                <label for="from">From date</label>
                <input type="date" id="from" name="from" value="<?= e($from) ?>">
            </div>
            <div>
                <label for="to">To date</label>
                <input type="date" id="to" name="to" value="<?= e($to) ?>" min="<?= e($from) ?>">
            </div>

            <button type="submit" class="btn"><i class="fa-solid fa-filter"></i> Apply</button>
            <a class="link-clear" href="index.php">Clear filters</a>
        </form>

        <p class="result-count">Showing <?= count($reservations) ?> booking(s)</p>

        <!-- ===== Reservations table ===== -->
        <div class="table-wrap">
            <?php if (count($reservations) === 0): ?>
                <p class="empty">No bookings match these filters.</p>
            <?php else: ?>
            <table>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Guests</th>
                    <th>Special request</th>
                    <th>Status</th>
                    <th>Booked on</th>
                    <th>Actions</th>
                </tr>

                <?php foreach ($reservations as $r): ?>
                    <?php
                        $id        = (int) $r['id'];
                        $rowStatus = strtolower((string) $r['status']);
                        $isPast    = (string) $r['booking_date'] < $today;
                    ?>
                    <tr>
                        <td>SG-<?= str_pad((string) $id, 4, '0', STR_PAD_LEFT) ?></td>
                        <td>
                            <div class="cust-name"><?= e($r['full_name']) ?></div>
                            <div class="small"><?= e($r['email']) ?></div>
                        </td>
                        <td><?= e($r['phone']) ?></td>
                        <td>
                            <?= e(nice_date($r['booking_date'])) ?>
                            <?php if ($isPast): ?><div class="small">Past</div><?php endif; ?>
                        </td>
                        <td><?= e(nice_time($r['booking_time'])) ?></td>
                        <td><?= e($r['guests']) ?></td>
                        <td><?= e($r['special_request']) ?></td>
                        <td><span class="badge <?= e($rowStatus) ?>"><?= e($rowStatus) ?></span></td>
                        <td class="small"><?= e(date('d M Y, h:i A', strtotime((string) $r['created_at']))) ?></td>
                        <td>
                            <div class="actions">
                                <?php
                                if ($rowStatus === 'pending') {
                                    action_button('update-status.php', $id, 'Confirm', 'btn-confirm', "Confirm booking #$id?", 'confirmed');
                                    action_button('update-status.php', $id, 'Cancel', 'btn-cancel', "Cancel booking #$id?", 'cancelled');
                                } elseif ($rowStatus === 'confirmed') {
                                    action_button('update-status.php', $id, 'Cancel', 'btn-cancel', "Cancel booking #$id?", 'cancelled');
                                } elseif ($rowStatus === 'cancelled') {
                                    action_button('update-status.php', $id, 'Restore', 'btn-restore', "Move booking #$id back to pending?", 'pending');
                                }

                                // Delete only cancelled or past bookings
                                if ($rowStatus === 'cancelled' || $isPast) {
                                    action_button('delete.php', $id, 'Delete', 'btn-delete', "Permanently delete booking #$id? This cannot be undone.");
                                }
                                ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <?php endif; ?>
        </div>

    </main>

    <script src="assets/admin.js"></script>
</body>
</html>