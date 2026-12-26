<?php
require_once __DIR__ . '/admin-auth.php';
require_admin();
require_once __DIR__ . '/db/config.php';

if (isset($_SESSION['admin_user_id'])) {

    require_once("admin-header.php");

    require_once("admin-sidebar.php");

    require_once("admin-topbar.php");
    $result = null;
    $sql = "SELECT * FROM category ORDER BY id DESC";
    $result = $conn->query($sql);
 ?>   
   <div class="content-wrapper flex-1">
    <div class="content p-6">
        <div class="bg-[#f5f6f8] rounded-md shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-lg font-semibold text-gray-700">All Categories</h2>
                <a                                                                                                                                                                                                                                                                                                                                                                                                                                                                               
                    href="add-cat.php"
                    class="inline-flex items-center justify-center px-5 py-2 rounded-full bg-[#9e6de0] hover:bg-[#8b57cf] text-white text-sm font-medium transition"
                >
                    + Add Category
                </a>
            </div>

            <?php if (!$conn) { ?>
                <div class="mb-4 p-3 rounded-md bg-red-100 text-red-700 text-sm">
                    Database connection ($conn) found nahi! db/config.php check korun.
                </div>
            <?php } elseif (!$result) { ?>
                <div class="mb-4 p-3 rounded-md bg-red-100 text-red-700 text-sm">
                    Query Error: <?= htmlspecialchars($conn->error) ?>
                </div>
            <?php } ?>

            <div class="overflow-x-auto bg-white rounded-md border border-gray-200">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 border-b border-gray-200 text-xs font-semibold uppercase text-gray-600">
                            <th class="px-4 py-3">#</th>
                            <th class="px-4 py-3">Image</th>
                            <th class="px-4 py-3">Category Name</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm text-gray-700">
                        <?php if ($result && $result->num_rows > 0) { ?>
                            <?php $i = 1; while ($row = $result->fetch_assoc()) { ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-4 py-3"><?= $i++; ?></td>
                                    <td class="px-4 py-3">
                                        <?php if (!empty($row['image'])) { ?>
                                            <img
                                                src="<?= htmlspecialchars($row['image']) ?>"
                                                alt="<?= htmlspecialchars($row['name']) ?>"
                                                class="w-12 h-12 object-cover rounded-md border border-gray-200"
                                            >
                                        <?php } else { ?>
                                            <span class="inline-block px-2.5 py-1 text-xs rounded bg-gray-100 text-gray-500">
                                                No Image
                                            </span>
                                        <?php } ?>
                                    </td>
                                    <td class="px-4 py-3 font-medium text-gray-800">
                                        <?= htmlspecialchars($row['name']) ?>
                                    </td>
                                    <td class="px-4 py-3 text-right space-x-2">
                                        <a
                                            href="edit-cat.php?id=<?= $row['id'] ?>"
                                            class="inline-block px-3 py-1 text-xs font-medium rounded bg-blue-50 text-blue-600 hover:bg-blue-100 transition"
                                        >
                                            Edit
                                        </a>
                                        <a
                                            href="delete-cat.php?id=<?= $row['id'] ?>"
                                            onclick="return confirm('Are you sure you want to delete this category?')"
                                            class="inline-block px-3 py-1 text-xs font-medium rounded bg-red-50 text-red-600 hover:bg-red-100 transition"
                                        >
                                            Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                    No category found!
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
 <?php  

    require_once("admin-footer.php");
?>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("categorySearchInput");
    const tableRows = document.querySelectorAll("table tbody tr");

    if (searchInput && tableRows.length > 0) {
        searchInput.addEventListener("keyup", function () {
            const query = this.value.toLowerCase().trim();

            tableRows.forEach(function (row) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? "" : "none";
            });
        });
    }
});
</script>
<?php
} else {
    
    header("Location: admin-login.php");
    exit();
}
?>