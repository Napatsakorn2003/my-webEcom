<?php 
session_start();
include ("condb.php");


$pmt_id = $_POST['id_pmt '];
$pmt_name = $_POST['name_tmp'];
$pmt_detail = $_POST['pmt_img'];

//อัพโหลดรูปภาพ
if (is_uploaded_file($_FILES['file1']['tmp_name'])) {
    $new_image_name = 'pr_'.uniqid().".".pathinfo(basename($_FILES['file1']['name']), PATHINFO_EXTENSION);
    $image_upload_path = "../img/".$new_image_name;
    move_uploaded_file($_FILES['file1']['tmp_name'],$image_upload_path);
    } else {
    $new_image_name = "";
    }


 
$sql="INSERT INTO img_promotion(id_pmt,name_tmp,pmt_img) 
VALUES('$pmt_id','$pmt_name','$new_image_name')";
$result=mysqli_query($conn,$sql);
if($result){
echo"<script> window.location='add_pmt.php'; </script>";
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