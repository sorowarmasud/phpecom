<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Please submit your billing details through checkout.');
}

$billingFields = [
    'first_name',
    'last_name',
    'email',
    'cell',
    'address_one',
    'address_two',
    'country_id',
    'city_id',
    'state',
    'zip_code',
];

$billing = [];
foreach ($billingFields as $field) {
    $billing[$field] = trim((string) ($_POST[$field] ?? ''));
}
$paymentType = (string) ($_POST['payment'] ?? '');
$paymentStatus = 'pending';
$createAccount = (($_POST['account'] ?? '') === 'yes');
$generatedPassword = null;
$accountPasswordHash = null;
$accountCreated = false;
$orderSaved = false;
$orderNumber = '';
$errors = [];
$orderItems = [];

if (!in_array($paymentType, ['cashon', 'sslcommerce'], true)) {
    $errors[] = 'Please choose a valid payment method.';
}

foreach (['first_name', 'last_name', 'email', 'cell', 'address_one'] as $requiredField) {
    if ($billing[$requiredField] === '') {
        $errors[] = 'Please complete all required billing fields.';
        break;
    }
}

if ($billing['email'] !== '' && !filter_var($billing['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid e-mail address.';
}

foreach (['country_id', 'city_id', 'state'] as $integerField) {
    if ($billing[$integerField] !== '' &&
        (filter_var($billing[$integerField], FILTER_VALIDATE_INT) === false ||
            (int) $billing[$integerField] < 1)) {
        $errors[] = 'Country, city, and state must be selected using valid IDs.';
        break;
    }
}

$fieldLengths = [
    'first_name' => 100,
    'last_name' => 100,
    'email' => 100,
    'cell' => 50,
    'zip_code' => 20,
];
foreach ($fieldLengths as $field => $maxLength) {
    if (strlen($billing[$field]) > $maxLength) {
        $errors[] = 'One or more billing fields exceed the allowed length.';
        break;
    }
}

$cart = $_SESSION['cart'] ?? [];
if (!is_array($cart) || !$cart) {
    $errors[] = 'Your cart is empty. Add products before placing an order.';
    $cart = [];
}

$validatedCart = [];
foreach ($cart as $key => $cartItem) {
    if (!is_array($cartItem)) {
        $errors[] = 'A cart item is invalid. Please review your cart and try again.';
        break;
    }

    $productId = filter_var($cartItem['pro_id'] ?? $key, FILTER_VALIDATE_INT);
    $quantity = filter_var($cartItem['qty'] ?? null, FILTER_VALIDATE_INT);
    if ($productId === false || $productId < 1 || $quantity === false || $quantity < 1 || $quantity > 99) {
        $errors[] = 'A product or quantity in your cart is invalid. Please review your cart and try again.';
        break;
    }

    $validatedCart[] = [
        'product_id' => $productId,
        'quantity' => $quantity,
    ];
}

if ($errors) {
    http_response_code(400);
    $message = implode(' ', array_unique($errors));
} else {
    require_once dirname(__DIR__) . '/db/config.php';

    $productLookup = $conn->prepare('SELECT id, name, price FROM product WHERE id = ? LIMIT 1');
    if (!$productLookup) {
        error_log('Checkout product lookup prepare failed: ' . $conn->error);
        http_response_code(500);
        $message = 'We could not load your cart products. Please try again.';
    } else {
        foreach ($validatedCart as $cartItem) {
            $productId = $cartItem['product_id'];
            $productLookup->bind_param('i', $productId);
            if (!$productLookup->execute()) {
                error_log('Checkout product lookup failed: ' . $productLookup->error);
                $errors[] = 'We could not load your cart products. Please try again.';
                break;
            }

            $product = $productLookup->get_result()->fetch_assoc();
            if (!$product || !is_numeric($product['price']) || (float) $product['price'] < 0) {
                $errors[] = 'A product in your cart is no longer available. Please review your cart.';
                break;
            }

            $price = round((float) $product['price'], 2);
            $itemTotal = round($price * $cartItem['quantity'], 2);
            $orderItems[] = [
                'product_id' => (int) $product['id'],
                'name' => (string) $product['name'],
                'price' => number_format($price, 2, '.', ''),
                'quantity' => $cartItem['quantity'],
                'total' => number_format($itemTotal, 2, '.', ''),
            ];
        }
        $productLookup->close();

        if ($errors) {
            http_response_code(400);
            $message = implode(' ', array_unique($errors));
        } else {
            if ($createAccount) {
                $generatedPassword = bin2hex(random_bytes(12));
                $accountPasswordHash = password_hash($generatedPassword, PASSWORD_DEFAULT);
            }

            $countryId = $billing['country_id'] === '' ? null : (int) $billing['country_id'];
            $cityId = $billing['city_id'] === '' ? null : (int) $billing['city_id'];
            $stateId = $billing['state'] === '' ? null : (int) $billing['state'];
            $subtotal = 0;
            foreach ($orderItems as $item) {
                $subtotal += (float) $item['total'];
            }
            $shipping = 10.00;
            $conn->begin_transaction();

            $customerStmt = $conn->prepare(
                'INSERT INTO `user` (`frist_name`, `last_name`, `email`, `password`, `cell`, `address_one`, `address_two`, `country_id`, `city_id`, `state`, `zip_code`)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            if (!$customerStmt) {
                error_log('Checkout billing insert prepare failed: ' . $conn->error);
                $conn->rollback();
                http_response_code(500);
                $message = 'We could not save your billing details. Please try again.';
            } else {
                $customerStmt->bind_param(
                    'sssssssiiis',
                    $billing['first_name'],
                    $billing['last_name'],
                    $billing['email'],
                    $accountPasswordHash,
                    $billing['cell'],
                    $billing['address_one'],
                    $billing['address_two'],
                    $countryId,
                    $cityId,
                    $stateId,
                    $billing['zip_code']
                );

                if (!$customerStmt->execute()) {
                    error_log('Checkout billing insert failed: ' . $customerStmt->error);
                    $customerStmt->close();
                    $conn->rollback();
                    http_response_code(500);
                    $message = 'We could not save your billing details. Please try again.';
                } else {
                    $customerId = (int) $conn->insert_id;
                    $customerStmt->close();
                    $orderNumber = 'ORD-' . date('YmdHis') . '-' . bin2hex(random_bytes(6));
                    $productOrderStmt = $conn->prepare(
                        'INSERT INTO `product_order` (`order_number`, `product_name`, `product_id`, `product_price`, `product_qty`, `product_total`, `product_dis`, `product_ship_ch`, `product_grand_total`, `customer_id`, `payment_type`, `payment_status`)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                    );

                    if (!$productOrderStmt) {
                        error_log('Product order insert prepare failed: ' . $conn->error);
                        $conn->rollback();
                        http_response_code(500);
                        $message = 'We could not save your order. Please try again.';
                    } else {
                        $discount = '0.00';
                        $orderSaved = true;
                        foreach ($orderItems as $index => $item) {
                            $shippingCharge = $index === 0 ? number_format($shipping, 2, '.', '') : '0.00';
                            $lineGrandTotal = number_format(
                                (float) $item['total'] + (float) $shippingCharge,
                                2,
                                '.',
                                ''
                            );
                            $productOrderStmt->bind_param(
                                'ssisissssiss',
                                $orderNumber,
                                $item['name'],
                                $item['product_id'],
                                $item['price'],
                                $item['quantity'],
                                $item['total'],
                                $discount,
                                $shippingCharge,
                                $lineGrandTotal,
                                $customerId,
                                $paymentType,
                                $paymentStatus
                            );

                            if (!$productOrderStmt->execute()) {
                                error_log('Product order insert failed: ' . $productOrderStmt->error);
                                $orderSaved = false;
                                break;
                            }
                        }
                        $productOrderStmt->close();

                        if ($orderSaved && $conn->commit()) {
                            $_SESSION['cart'] = [];
                            $accountCreated = $createAccount;
                            $message = 'Your order ' . $orderNumber . ' was placed successfully.';
                        } else {
                            $conn->rollback();
                            http_response_code(500);
                            $message = 'We could not save your order. Please try again.';
                        }
                    }
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order status</title>
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <main class="container py-5">
        <div class="alert <?= http_response_code() >= 400 ? 'alert-danger' : 'alert-success'; ?>" role="alert">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
        </div>
        <?php if ($accountCreated): ?>
            <p><strong>Generated password:</strong> <code><?= htmlspecialchars($generatedPassword, ENT_QUOTES, 'UTF-8'); ?></code></p>
        <?php endif; ?>
        <a class="btn btn-primary" href="index.php">Continue shopping</a>
    </main>
</body>
</html>
