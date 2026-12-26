<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['id']) && ctype_digit((string) $_GET['id'])) {
    $proid = (int) $_GET['id'];

    if (!empty($_SESSION['cart']) && isset($_SESSION['cart'][$proid])) {
        unset($_SESSION['cart'][$proid]);
    }

    if (empty($_SESSION['cart'])) {
        unset($_SESSION['cart']);
    }
}

header("Location: index.php");
exit();