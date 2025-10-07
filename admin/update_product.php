<?php
include 'condb.php';
session_start();

$proid = $_POST['pid'];
$proname = $_POST['pname'];
$detail = $_POST['detail'];
$size = $_POST['psize'];
$typeid = $_POST['typeID'];
$price = $_POST['price'];
$amount = $_POST['num'];
$img = $_POST['txtimg'];
$img2 = $_POST['txtimg2'];

// Check if a new primary image is uploaded
if (is_uploaded_file($_FILES['file1']['tmp_name'])) {
    $new_image_name = 'pr_' . uniqid() . "." . pathinfo(basename($_FILES['file1']['name']), PATHINFO_EXTENSION);
    $image_upload_path = "../img/" . $new_image_name;
    move_uploaded_file($_FILES['file1']['tmp_name'], $image_upload_path);
} else {
    $new_image_name = $img;
}

// Process multiple image uploads
$image_names = [];
if (isset($_FILES['file2']) && count($_FILES['file2']['name']) > 0 && $_FILES['file2']['name'][0] != '') {
    foreach ($_FILES['file2']['name'] as $key => $val) {
        if (is_uploaded_file($_FILES['file2']['tmp_name'][$key])) {
            $new_image_name2 = 'pr_' . uniqid() . "." . pathinfo(basename($_FILES['file2']['name'][$key]), PATHINFO_EXTENSION);
            $image_upload_path2 = "../img/" . $new_image_name2;
            move_uploaded_file($_FILES['file2']['tmp_name'][$key], $image_upload_path2);
            $image_names[] = $new_image_name2;
        }
    }
    // Merge existing images with new images
    if (!empty($img2)) {
        $existing_images = explode(',', $img2);
        $image_names = array_merge($existing_images, $image_names);
    }
    $image_names_string = implode(',', $image_names);
} else {
    $image_names_string = $img2;
}

// Update product details in the database
$sql = "UPDATE product SET 
        pro_name='$proname',
        detail='$detail',
        size='$size',
        type_id='$typeid',
        price='$price',
        amount='$amount',
        image='$new_image_name',
        image_detail='$image_names_string'
        WHERE pro_id='$proid'";

$result = mysqli_query($conn, $sql);
if ($result) {
    $_SESSION['success'] = "successfully";
    echo "<script> window.location='show_product.php'; </script>";
} else {
    echo "<script> alert('ไม่สามารถแก้ไขข้อมูลได้'); </script>";
}
?>
