<?php
require_once __DIR__ . '/admin-auth.php';
require_admin();

if (isset($_SESSION['admin_user_id'])) {

    require_once("admin-header.php");

    require_once("admin-sidebar.php");

    require_once("admin-topbar.php");
 ?>   
    <div class="content-wrapper flex-1">
    <div class="content p-6">
        <div class="bg-[#f5f6f8] rounded-md shadow-sm border border-gray-200 p-6 max-w-3xl">
            <form action="cat-save.php" method="post" enctype="multipart/form-data">
                <div class="row">
                        <div class="form-group col-md-12 mb-4">
                         <input type="text" class="form-control input-lg block w-full text-sm text-gray-700 bg-white border border-gray-300 rounded-md cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#9e6de0]/50 p-2" name="name" placeholder="Cat name">
                        </div>
                    <div class="form-group col-md-12 mb-4">
                        <input type="file" class="form-control input-lg block w-full text-sm text-gray-700 bg-white border border-gray-300 rounded-md cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#9e6de0]/50 p-2" name="catimage" placeholder="Cat image">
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
?>

<?php
} else {
    
    header("Location: admin-login.php");
    exit();
}
?>