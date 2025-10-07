<?php 
session_start();
include ("condb.php");


$p_id = $_POST['pid'];
$p_name = $_POST['pname'];
$detail = $_POST['detail'];
$size = $_POST['psize'];
$typeID = $_POST['typeID'];
$price = $_POST['price'];
$num = $_POST['num'];

//อัพโหลดรูปภาพ
if (is_uploaded_file($_FILES['file1']['tmp_name'])) {
    $new_image_name = 'pr_'.uniqid().".".pathinfo(basename($_FILES['file1']['name']), PATHINFO_EXTENSION);
    $image_upload_path = "../img/".$new_image_name;
    move_uploaded_file($_FILES['file1']['tmp_name'],$image_upload_path);
    } else {
    $new_image_name = "";
    }


    $image_names = [];

if (isset($_FILES['file2']) && count($_FILES['file2']['name']) > 0) {
    foreach ($_FILES['file2']['name'] as $key => $val) {
        if (is_uploaded_file($_FILES['file2']['tmp_name'][$key])) {
            $new_image_name2 = 'pr_'.uniqid().".".pathinfo(basename($_FILES['file2']['name'][$key]), PATHINFO_EXTENSION);
            $image_upload_path = "../img/".$new_image_name2;
            move_uploaded_file($_FILES['file2']['tmp_name'][$key], $image_upload_path);
            $image_names[] = $new_image_name2;
        }
    }
    $image_names_string = implode(',', $image_names); // Combine all image names into a single string
} else {
    $image_names_string = "";
}
 
$sql="INSERT INTO product(pro_id,pro_name,detail,size,type_id,price,amount,image,image_detail) 
VALUES('$p_id','$p_name','$detail','$size','$typeID','$price','$num','$new_image_name','$image_names_string')";
$result=mysqli_query($conn,$sql);
if($result){
echo"<script> window.location='add_product.php'; </script>";
$_SESSION['success']="succesfully";

}else{
$_SESSION['error']="not insert";
}

mysqli_close($conn);

?> add_product.php <?php 
session_start();
if(!isset($_SESSION["emp_userid"])) {
    header("location:login.php");
    exit();
}
?>