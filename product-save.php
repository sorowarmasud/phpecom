<?php
require_once __DIR__ . '/admin-auth.php';
require_admin();
require_once __DIR__ . '/db/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name          = trim($_POST['name'] ?? '');
    $price         = trim($_POST['regular_price'] ?? '');
    $sale_price    = trim($_POST['sales_price'] ?? '');
    $cat_id        = (int)($_POST['cat_id'] ?? 0);
    $brand_id      = (int)($_POST['brand_id'] ?? 0);

    $imagePath = '';

    // image handling
    if (!empty($_FILES['productimage']['name']) && $_FILES['productimage']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = "images/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $ext = strtolower(pathinfo($_FILES['productimage']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        if (in_array($ext, $allowed)) {
            $newName = time() . "_" . uniqid() . "." . $ext;
            $targetFile = $uploadDir . $newName;

            if (move_uploaded_file($_FILES['productimage']['tmp_name'], $targetFile)) {
                $imagePath = $targetFile;
            }
        }
    }

    $sale_price_val = ($sale_price === '') ? 0 : $sale_price;

    $stmt = $conn->prepare("INSERT INTO product (name, price, sale_price, cat_id, brand_id, feature_image) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("sddiis", $name, $price, $sale_price_val, $cat_id, $brand_id, $imagePath);
        if ($stmt->execute()) {
            header("Location: all-product.php?msg=Product%20Saved");
            exit();
        } else {
            echo "Insert Error: " . htmlspecialchars($stmt->error);
        }
        $stmt->close();
    } else {
        echo "Prepare Error: " . htmlspecialchars($conn->error);
    }
} else {
    header("Location: add-product.php");
    exit();
}
?>