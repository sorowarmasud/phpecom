<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (empty($_SESSION['cart_csrf_token'])) {
    $_SESSION['cart_csrf_token'] = bin2hex(random_bytes(32));
}

$cartError = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $submittedToken = (string) ($_POST['csrf_token'] ?? '');
    if (!hash_equals($_SESSION['cart_csrf_token'], $submittedToken)) {
        http_response_code(400);
        $cartError = 'Your cart could not be updated. Please refresh the page and try again.';
    } else {
        $action = (string) ($_POST['action'] ?? '');
        $id = (string) ($_POST['id'] ?? '');

        if (!ctype_digit($id) || !isset($_SESSION['cart'][(int) $id])) {
            http_response_code(400);
            $cartError = 'The selected cart item could not be found.';
        } elseif ($action === 'remove') {
            unset($_SESSION['cart'][(int) $id]);
            header('Location: cart.php');
            exit();
        } elseif ($action === 'update') {
            $quantity = filter_var($_POST['qty'] ?? null, FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1, 'max_range' => 99],
            ]);

            if ($quantity === false) {
                http_response_code(400);
                $cartError = 'Quantity must be between 1 and 99.';
            } else {
                $_SESSION['cart'][(int) $id]['qty'] = $quantity;
                header('Location: cart.php');
                exit();
            }
        } else {
            http_response_code(400);
            $cartError = 'The requested cart action is not valid.';
        }
    }
}

$subtotal = 0;
foreach ($_SESSION['cart'] as $item) {
    if (is_array($item)) {
        $subtotal += max(0, (float) ($item['price'] ?? 0)) * max(1, (int) ($item['qty'] ?? 1));
    }
}
$shipping = $subtotal > 0 ? 10 : 0;
?>
<?php require_once 'head.php'; ?>

<body>
    <?php require_once 'topbar.php'; ?>
    <?php require_once 'navbar.php'; ?>

    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="index.php">Home</a>
                    <span class="breadcrumb-item active">Shopping Cart</span>
                </nav>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-lg-8 table-responsive mb-5">
                <?php if ($cartError !== ''): ?>
                    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($cartError, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                <table class="table table-light table-borderless table-hover text-center mb-0">
                    <thead class="thead-dark">
                        <tr>
                            <th>Products</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Remove</th>
                        </tr>
                    </thead>
                    <tbody class="align-middle">
                        <?php if ($_SESSION['cart']): ?>
                            <?php foreach ($_SESSION['cart'] as $key => $item): ?>
                                <?php
                                    if (!is_array($item)) {
                                        continue;
                                    }
                                    $id = (int) ($item['pro_id'] ?? $key);
                                    $name = (string) ($item['product_name'] ?? 'Product');
                                    $price = max(0, (float) ($item['price'] ?? 0));
                                    $quantity = max(1, (int) ($item['qty'] ?? 1));
                                    $image = trim((string) ($item['feature_image'] ?? ''));
                                    if ($image === '') {
                                        $image = '../images/p1.png';
                                    } elseif (preg_match('#^https?://#i', $image) || strpos($image, '../') === 0) {
                                        // Keep absolute and already-relative image URLs unchanged.
                                    } elseif (strpos($image, 'images/') === 0 || strpos($image, 'img/') === 0) {
                                        $image = '../' . $image;
                                    } else {
                                        $image = '../images/' . $image;
                                    }
                                ?>
                                <tr>
                                    <td class="align-middle text-left">
                                        <img src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>" style="width: 50px; height: 50px; object-fit: contain;">
                                        <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>
                                    </td>
                                    <td class="align-middle">$<?= number_format($price, 2); ?></td>
                                    <td class="align-middle">
                                        <form method="post" action="cart.php" class="d-flex justify-content-center align-items-center">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['cart_csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                                            <input type="hidden" name="action" value="update">
                                            <input type="hidden" name="id" value="<?= $id; ?>">
                                            <input type="number" name="qty" min="1" max="99" value="<?= $quantity; ?>" class="form-control form-control-sm bg-secondary border-0 text-center mr-2" style="width: 65px;" aria-label="Quantity for <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>">
                                            <button type="submit" class="btn btn-sm btn-primary" aria-label="Update <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>">Update</button>
                                        </form>
                                    </td>
                                    <td class="align-middle">$<?= number_format($price * $quantity, 2); ?></td>
                                    <td class="align-middle">
                                        <form method="post" action="cart.php">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['cart_csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                                            <input type="hidden" name="action" value="remove">
                                            <input type="hidden" name="id" value="<?= $id; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger" aria-label="Remove <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>"><i class="fa fa-times"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="py-5">Your shopping cart is empty. <a href="index.php">Continue shopping</a>.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="col-lg-4">
                <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Cart Summary</span></h5>
                <div class="bg-light p-30 mb-5">
                    <div class="border-bottom pb-2">
                        <div class="d-flex justify-content-between mb-3">
                            <h6>Subtotal</h6>
                            <h6>$<?= number_format($subtotal, 2); ?></h6>
                        </div>
                        <div class="d-flex justify-content-between">
                            <h6 class="font-weight-medium">Shipping</h6>
                            <h6 class="font-weight-medium">$<?= number_format($shipping, 2); ?></h6>
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="d-flex justify-content-between mt-2">
                            <h5>Total</h5>
                            <h5>$<?= number_format($subtotal + $shipping, 2); ?></h5>
                        </div>
                        <?php if ($subtotal > 0): ?>
                            <a href="checkout.php" class="btn btn-block btn-primary font-weight-bold my-3 py-3">Proceed To Checkout</a>
                        <?php else: ?>
                            <button type="button" class="btn btn-block btn-primary font-weight-bold my-3 py-3" disabled>Proceed To Checkout</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require_once 'footer.php'; ?>
    <?php require_once 'footer-script.php'; ?>
</body>

</html>
