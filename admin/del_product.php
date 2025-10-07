<?php
include ("condb.php");
session_start();

$id = $_GET['id'];
$sqldel = "DELETE FROM product WHERE pro_id = '$id'";

if ($conn->query($sqldel) === TRUE) {
    $_SESSION['delete'] = "ลบสินค้าสำเร็จ!";
} else {
    $_SESSION['delete_error'] = "เกิดข้อผิดพลาดในการลบสินค้า";
}

$conn->close();

header("Location: show_product.php");
exit();
?>
