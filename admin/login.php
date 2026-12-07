<?php
// =====================================================
// admin/login.php — admin sign-in page
// =====================================================
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/db.php';

if (is_logged_in()) {
    header('Location: index.html');
    exit;
}

$error = '';
const MAX_ATTEMPTS = 5;
const LOCK_SECONDS = 300;   // 5 minutes

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $attempts    = $_SESSION['login_attempts'] ?? 0;
    $lastAttempt = $_SESSION['last_attempt'] ?? 0;

    if ($attempts >= MAX_ATTEMPTS && time() - $lastAttempt < LOCK_SECONDS) {
        $error = 'Too many failed attempts. Please wait 5 minutes and try again.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        // Prepared statement: safe from SQL injection
        $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admins WHERE username = ?');
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);               // new session ID after login
            $_SESSION['admin_id']    = (int) $admin['id'];
            $_SESSION['admin_name']  = $admin['username'];
            $_SESSION['last_active'] = time();
            unset($_SESSION['login_attempts'], $_SESSION['last_attempt']);

            header('Location: index.html');
            exit;
        }

        $_SESSION['login_attempts'] = ($attempts >= MAX_ATTEMPTS) ? 1 : $attempts + 1;
        $_SESSION['last_attempt']   = time();
        $error = 'Wrong username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Spice Garden</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/admin.css">
</head>
<body class="login-page">

    <form class="login-box" method="POST" action="login.php">
        <h1>Spice Garden</h1>
        <p class="sub">Admin Dashboard Login</p>

        <?php if (isset($_GET['timeout'])): ?>
            <div class="flash error">You were logged out after 30 minutes of inactivity.</div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div class="flash error"><?= e($error) ?></div>
        <?php endif; ?>

        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

        <label for="username">Username</label>
        <input type="text" id="username" name="username" required autofocus autocomplete="username">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required autocomplete="current-password">

        <button type="submit" class="btn">Log In</button>
        <a class="back" href="../index.html">← Back to website</a>
    </form>

</body>
</html>