<?php
// =====================================================
// admin/create-admin.php — creates an admin login.
// Run from Terminal:   php admin/create-admin.php
// =====================================================
declare(strict_types=1);

// Block this file from being opened in a browser
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('This script can only be run from the Terminal.');
}

require __DIR__ . '/includes/db.php';

echo "New admin username: ";
$username = trim((string) fgets(STDIN));

echo "Password (min 8 characters, hidden while typing): ";
system('stty -echo');                       // hide the password as you type
$password = trim((string) fgets(STDIN));
system('stty echo');
echo PHP_EOL;

if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
    exit("Username must be 3-50 letters, numbers or underscores.\n");
}
if (strlen($password) < 8) {
    exit("Password must be at least 8 characters.\n");
}

// Turn the password into a secure one-way hash
$hash = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)');
    $stmt->execute([$username, $hash]);
    echo "Admin '$username' created successfully.\n";
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        exit("That username already exists. Choose another.\n");
    }
    throw $e;
}
