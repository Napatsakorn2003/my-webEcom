<?php 
session_start();
if (!isset($_SESSION["emp_userid"])) {
    header("location:login.php");
}
?>

<?php 
include ("condb.php");

$ids = $_GET['id'];

$sql = "update tb_order set order_status =2 where orderID='$ids' ";
$result = mysqli_query($conn, $sql);
if ($result) {
    $_SESSION['success'] = "successfully";
    echo "<script>window.location='report_order_wait.php'</script>";
} else {
    echo "<script>alert('ปรับไม่ได้')</script>";
}
mysqli_close($conn);
?>
