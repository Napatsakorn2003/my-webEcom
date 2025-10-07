<?php 
include ("condb.php");
session_start();

$ids = $_GET['id'];

$sql1 = "SELECT * FROM order_detail WHERE orderID='$ids' ";
$hand = mysqli_query($conn, $sql1);
while ($row1 = mysqli_fetch_array($hand)) {
    $proid = $row1['pro_id'];
    $num = $row1['orderQty'];

    $sql2 = "UPDATE product SET amount = amount + $num WHERE pro_id = '$proid' ";
    $result = mysqli_query($conn, $sql2);
}

$sql = "UPDATE tb_order SET order_status = 0 WHERE orderID = '$ids' ";
$result = mysqli_query($conn, $sql);
if ($result) {
    $_SESSION['nosuccess'] = "nosuccess";
    echo "<script>window.location='report_order.php'</script>";
} else {
    echo "<script>alert('ลบไม่ได้')</script>";
}
mysqli_close($conn);
?>
