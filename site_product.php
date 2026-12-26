<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db/config.php';

$products = $conn->query("SELECT id, name, price, feature_image FROM product ORDER BY id DESC");
?>

<section class="product_section layout_padding">
   <div class="container">
      <div class="heading_container heading_center">
         <h2>
            Our <span>products</span>
         </h2>
      </div>
      <div class="row">
         <?php if ($products && $products->num_rows > 0): ?>
            <?php while ($row = $products->fetch_assoc()): ?>
               <?php
                  $imgFile = trim((string)($row['feature_image'] ?? ''));
                  $imgSrc  = $imgFile !== ''
                      ? (str_starts_with($imgFile, 'images/') ? $imgFile : 'images/' . $imgFile)
                      : 'images/p1.png';
               ?>
               <div class="col-sm-6 col-md-4 col-lg-4">
                  <div class="box">
                     <div class="option_container">
                        <div class="options">
                           <a href="cart-add.php?id=<?= (int) $row['id']; ?>" class="option1">
                              Add To Cart
                           </a>
                           <a href="" class="option2">
                              Buy Now
                           </a>
                        </div>
                     </div>
                     <div class="img-box">
                        <img src="<?= htmlspecialchars($imgSrc); ?>" alt="<?= htmlspecialchars($row['name']); ?>">
                     </div>
                     <div class="detail-box">
                        <h5>
                           <?= htmlspecialchars($row['name']); ?>
                        </h5>
                        <h6>
                           $<?= htmlspecialchars($row['price']); ?>
                        </h6>
                     </div>
                  </div>
               </div>
            <?php endwhile; ?>
         <?php else: ?>
            <div class="col-12 text-center">
               <p>No products found.</p>
            </div>
         <?php endif; ?>
      </div>
      <div class="btn-box">
         <a href="product.html">
            View All products
         </a>
      </div>
   </div>
</section>