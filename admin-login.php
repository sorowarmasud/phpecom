<?php
require_once __DIR__ . '/admin-auth.php';
start_admin_session();

if (!empty($_SESSION['admin_user_id'])) {
    header('Location: dashboard.php');
    exit();
}

if (empty($_SESSION['admin_login_token'])) {
    $_SESSION['admin_login_token'] = bin2hex(random_bytes(32));
}

$message = '';
$email = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $submittedToken = (string) ($_POST['csrf_token'] ?? '');

    if (!hash_equals($_SESSION['admin_login_token'], $submittedToken)) {
        http_response_code(400);
        $message = 'Login form expired. Refresh the page and try again.';
    } elseif ($email === '' || $password === '') {
        $message = 'Enter your admin email and password.';
    } else {
        require_once __DIR__ . '/db/config.php';
        $stmt = $conn->prepare(
            "SELECT id, email, password FROM `user` WHERE email = ? AND usertype = 'admin' LIMIT 1"
        );

        if (!$stmt) {
            error_log('Admin login query prepare failed: ' . $conn->error);
            http_response_code(500);
            $message = 'Login is temporarily unavailable. Please try again.';
        } else {
            $stmt->bind_param('s', $email);
            if (!$stmt->execute()) {
                error_log('Admin login query failed: ' . $stmt->error);
                http_response_code(500);
                $message = 'Login is temporarily unavailable. Please try again.';
            } else {
                $admin = $stmt->get_result()->fetch_assoc();
                if ($admin && password_verify($password, $admin['password'])) {
                    session_regenerate_id(true);
                    $_SESSION['admin_user_id'] = (int) $admin['id'];
                    $_SESSION['admin_email'] = $admin['email'];
                    unset($_SESSION['admin_login_token']);
                    $stmt->close();
                    header('Location: dashboard.php');
                    exit();
                }

                $message = 'Invalid admin email or password.';
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #f3f4f6; font-family: Arial, sans-serif; }
        main { width: min(360px, calc(100% - 40px)); padding: 28px; background: #fff; border-radius: 8px; box-shadow: 0 8px 30px #0001; }
        label { display: block; margin: 16px 0 6px; }
        input { box-sizing: border-box; width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        button { width: 100%; margin-top: 20px; padding: 11px; border: 0; border-radius: 4px; background: #8b57cf; color: #fff; cursor: pointer; }
        .error { padding: 10px; color: #842029; background: #f8d7da; border-radius: 4px; }
    </style>
</head>
<body>
    <main>
        <h1>Admin Login</h1>
        <?php if ($message !== ''): ?>
            <p class="error" role="alert"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
        <form method="post" action="admin-login.php">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['admin_login_token'], ENT_QUOTES, 'UTF-8'); ?>">
            <label for="email">Admin email</label>
            <input id="email" name="email" type="email" autocomplete="username" required value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            <button type="submit">Sign in</button>
        </form>
    </main>
</body>
</html>
