<?php 
session_start();
include 'condb.php';
$ids=$_POST['pid'];
$nums=$_POST['pnum'];

$sql= "UPDATE product set amount= amount + $nums WHERE pro_id='$ids' ";
$hand=mysqli_query($conn,$sql);
if($hand){
    //echo"<script> alert('อัพเดตจำนวนสินค้าเรียบร้อย') </script>";
    echo "<script> window.location='pro-stock.php';</script>";
    $_SESSION['upsuccess']="succesfully";
}else{
    echo"<script> alert('ไม่สำเร็จ') </script>";
}
mysqli_close($conn);
?>