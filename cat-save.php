<?php
require_once __DIR__ . '/admin-auth.php';
require_admin();
require_once __DIR__ . '/db/config.php';

function fileUpload($type = array("jpg", "JPG", "png", "PNG"), $filename) {
    $file_extension = $type;
    $filebase_name = basename($filename['name']);
    $file_array_name = explode(".", $filebase_name);
    $ext = end($file_array_name);

    $file_size = $filename['size'];

    if (in_array($ext, $file_extension)) {
        $file_destination = "images/" . time() . basename($filename['name']);
        $file_tmp_name = $filename['tmp_name'];
        move_uploaded_file($file_tmp_name, $file_destination);
        return $file_destination;
    } else {
        return false;
    }
}

$exten = array("jpg", "JPG", "jpeg", "JPEG", "png", "PNG");
$filename = $_FILES['catimage'];

$filedir = "images";

$url = fileUpload($exten, $filename);
$name = $_POST['name'];

$query = "INSERT INTO category(name,image)
VALUES('$name','$url')";

$sql = $conn->query($query);

if ($sql) {
   header("location: all-cat.php?msg=Save Done");
}
else("location: all-cat.php?msg=Save Not Done");

?>