<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db/config.php';

if (isset($_GET['id']) && ctype_digit((string) $_GET['id'])) {
    $proid = (int) $_GET['id'];

    if (!empty($_SESSION['cart']) && isset($_SESSION['cart'][$proid])) {
        $_SESSION['cart'][$proid]['qty'] += 1;
    } else {
        $stmt = $conn->prepare("SELECT id, name, price FROM product WHERE id = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param("i", $proid);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($row = $result->fetch_assoc()) {
                $_SESSION['cart'][$proid] = [
                    'pro_id'       => (int) $row['id'],
                    'product_name' => $row['name'],
                    'price'        => $row['price'],
                    'qty'          => 1
                ];
            }
            $stmt->close();
        }
    }
}

header("Location: index.php");
exit();