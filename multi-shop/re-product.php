<?php
require_once dirname(__DIR__) . '/db/config.php';

$products = $conn->query("SELECT id, name, price, feature_image FROM product ORDER BY id DESC");
?>
<style>
    .recent-products-grid .product-item {
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .recent-products-grid .product-img {
        width: 100%;
        height: 260px;
        background-color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .recent-products-grid .product-img img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center;
    }

    .recent-products-grid .product-body {
        flex: 1 1 auto;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 16px 12px 20px;
        text-align: center;
    }

    .recent-products-grid .product-title {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 42px;
        line-height: 21px;
    }
</style>

<?php
require_once dirname(__DIR__) . '/db/config.php';

$products = $conn->query("SELECT id, name, price, feature_image FROM product ORDER BY id DESC");
?>
<div class="container-fluid pt-5 pb-3 recent-products-grid">
    <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4">
        <span class="bg-secondary pr-3">Recent Products</span>
    </h2>
    <div class="row px-xl-5">
        <?php if ($products && $products->num_rows > 0): ?>
            <?php while ($row = $products->fetch_assoc()): ?>
                <?php
                    $id       = (int) $row['id'];
                    $name     = htmlspecialchars($row['name'] ?? 'Product Name');
                    $price    = (float) ($row['price'] ?? 0);
                    $oldPrice = $price * 1.15;

                    $imgFile = trim((string) ($row['feature_image'] ?? ''));
                    if ($imgFile === '') {
                        $imgSrc = '../images/p1.png';
                    } elseif (preg_match('#^https?://#i', $imgFile) || str_starts_with($imgFile, '../')) {
                        $imgSrc = $imgFile;
                    } elseif (str_starts_with($imgFile, 'images/') || str_starts_with($imgFile, 'img/')) {
                        $imgSrc = '../' . $imgFile;
                    } else {
                        $imgSrc = '../images/' . $imgFile;
                    }
                ?>
                <div class="col-lg-3 col-md-4 col-sm-6 pb-4">
                    <div class="product-item bg-light">
                        <div class="product-img position-relative overflow-hidden">
                            <img src="<?= htmlspecialchars($imgSrc); ?>" alt="<?= $name; ?>">
                            <div class="product-action">
                                <a class="btn btn-outline-dark btn-square" href="cart-add.php?id=<?= $id; ?>"><i class="fa fa-shopping-cart"></i></a>
                                <a class="btn btn-outline-dark btn-square" href="../wishlist-add.php?id=<?= $id; ?>"><i class="far fa-heart"></i></a>
                                <a class="btn btn-outline-dark btn-square" href="../compare-add.php?id=<?= $id; ?>"><i class="fa fa-sync-alt"></i></a>
                                <a class="btn btn-outline-dark btn-square" href="details.php?id=<?= $id; ?>"><i class="fa fa-search"></i></a>
                            </div>
                        </div>
                        <div class="product-body">
                            <a class="h6 text-decoration-none product-title d-block px-2 mb-2" href="details.php?id=<?= $id; ?>"><?= $name; ?></a>
                            <div>
                                <div class="d-flex align-items-center justify-content-center mt-1">
                                    <h5 class="mb-0">$<?= number_format($price, 2); ?></h5>
                                    <h6 class="text-muted ml-2 mb-0"><del>$<?= number_format($oldPrice, 2); ?></del></h6>
                                </div>
                                <div class="d-flex align-items-center justify-content-center mt-2">
                                    <small class="fa fa-star text-primary mr-1"></small>
                                    <small class="fa fa-star text-primary mr-1"></small>
                                    <small class="fa fa-star text-primary mr-1"></small>
                                    <small class="fa fa-star text-primary mr-1"></small>
                                    <small class="fa fa-star-half-alt text-primary mr-1"></small>
                                    <small>(99)</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-4">
                <p>No recent products found.</p>
            </div>
        <?php endif; ?>
    </div>
</div>