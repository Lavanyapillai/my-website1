<?php
// =====================================================
// admin/includes/db.php — database connection for the admin dashboard
// Uses the same settings as api/db.php
// =====================================================
declare(strict_types=1);

$DB_HOST = 'localhost';
$DB_NAME = 'my_website';
$DB_USER = 'root';
$DB_PASS = '';               // your MySQL password (empty)

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // show clear errors
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // rows as named arrays
            PDO::ATTR_EMULATE_PREPARES   => false,                   // real prepared statements
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database connection failed: ' . $e->getMessage());
}