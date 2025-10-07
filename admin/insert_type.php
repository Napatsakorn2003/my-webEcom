<?php 
session_start();
include ("condb.php");


$t_id = $_POST['pid'];
$t_name = $_POST['tname'];


 
$sql="INSERT INTO type(type_id,type_name) 
VALUES('$t_id','$t_name')";
$result=mysqli_query($conn,$sql);
if($result){
echo"<script> window.location='add_type.php'; </script>";
$_SESSION['success']="succesfully";

}else{
$_SESSION['error']="not insert";
}

mysqli_close($conn);

?>