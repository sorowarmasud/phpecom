<?php
require_once __DIR__ . '/admin-auth.php';
require_admin();

if (isset($_SESSION['admin_user_id'])) {

    require_once("admin-header.php");

    require_once("admin-sidebar.php");

    require_once("admin-topbar.php");

    require_once("admin-content.php");

    require_once("admin-footer.php");

} else {
    
    header("Location: admin-login.php");
    exit();
}
?>