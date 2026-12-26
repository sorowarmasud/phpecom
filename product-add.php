<?php
require_once __DIR__ . '/admin-auth.php';
require_admin();

if (isset($_SESSION['admin_user_id'])) {
    require_once("db/config.php");
    require_once("admin-header.php");
    require_once("admin-sidebar.php");
    require_once("admin-topbar.php");

    $categories = $conn->query("SELECT id, name FROM category ORDER BY name ASC");
    $brands = $conn->query("SELECT id, name FROM brand ORDER BY name ASC");
?>
    <div class="content-wrapper flex-1">
        <div class="content p-6">
            <div class="bg-[#f5f6f8] rounded-md shadow-sm border border-gray-200 p-6 max-w-3xl">
                <form action="product-save.php" method="post" enctype="multipart/form-data">
                    <div class="row">
                        <div class="form-group col-md-12 mb-4">
                            <input type="text" class="form-control input-lg block w-full text-sm text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#9e6de0]/50 p-2" name="name" placeholder="Product name" required>
                        </div>

                        <div class="form-group col-md-12 mb-4">
                            <input type="text" class="form-control input-lg block w-full text-sm text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#9e6de0]/50 p-2" name="regular_price" placeholder="Product Regular Price" required>
                        </div>

                        <div class="form-group col-md-12 mb-4">
                            <input type="text" class="form-control input-lg block w-full text-sm text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#9e6de0]/50 p-2" name="sales_price" placeholder="Product Sales Price">
                        </div>

                        <div class="form-group col-md-12 mb-4">
                            <label for="cat_id" class="block text-sm font-medium text-gray-700 mb-1">Select Cat</label>
                            <select name="cat_id" id="cat_id" class="form-control input-lg block w-full text-sm text-gray-700 bg-white border border-gray-300 rounded-md cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#9e6de0]/50 p-2" >
                                <option value="">-- Select Category --</option>
                                <?php if ($categories && $categories->num_rows > 0) { ?>
                                    <?php while ($cat = $categories->fetch_assoc()) { ?>
                                        <option value="<?= (int)$cat['id']; ?>">
                                            <?= htmlspecialchars($cat['name']); ?>
                                        </option>
                                    <?php } ?>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="form-group col-md-12 mb-4">
                            <label for="brand_id" class="block text-sm font-medium text-gray-700 mb-1">Select Brand</label>
                            <select name="brand_id" id="brand_id" class="form-control input-lg block w-full text-sm text-gray-700 bg-white border border-gray-300 rounded-md cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#9e6de0]/50 p-2" >
                                <option value="">-- Select Brand --</option>
                                <?php if ($brands && $brands->num_rows > 0) { ?>
                                    <?php while ($brand = $brands->fetch_assoc()) { ?>
                                        <option value="<?= (int)$brand['id']; ?>">
                                            <?= htmlspecialchars($brand['name']); ?>
                                        </option>
                                    <?php } ?>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="form-group col-md-12 mb-4">
                            <input type="file" class="form-control input-lg block w-full text-sm text-gray-700 bg-white border border-gray-300 rounded-md cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#9e6de0]/50 p-2" name="productimage" required>
                        </div>

                        <button type="submit" class="btn btn-primary btn-pill mb-4 inline-flex items-center justify-center px-6 py-2.5 rounded-full bg-[#9e6de0] hover:bg-[#8b57cf] text-white text-sm font-medium transition cursor-pointer">
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php
    require_once("admin-footer.php");
} else {
    header("Location: admin-login.php");
    exit();
}
?>