<?php 
session_start();
if (!isset($_SESSION["emp_userid"])) {
    header("location:login.php");
    exit();
}

include ("condb.php");

$ids = $_POST['orderID'];
$parcel_number = $_POST['Parcel'];

$sql = "UPDATE tb_order SET order_status = 4, parcel = ? WHERE orderID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $parcel_number, $ids);
$result = $stmt->execute();

if ($result) {
    $_SESSION['Parcel'] = "Parcel";
    echo "<script>window.location='report_order_Parcel2.php'</script>";
} else {
    echo "<script>alert('ปรับไม่ได้')</script>";
}

mysqli_close($conn);
?>
