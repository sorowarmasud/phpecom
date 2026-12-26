<?php
require_once __DIR__ . '/admin-auth.php';
start_admin_session();

unset(
    $_SESSION['admin_user_id'],
    $_SESSION['admin_email'],
    $_SESSION['admin_login_token']
);
session_regenerate_id(true);

header('Location: admin-login.php');
exit();
