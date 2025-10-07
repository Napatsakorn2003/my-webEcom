<?php
include ("condb.php");

$id = $_GET['id'];
$sqldel = "DELETE FROM tb_employee WHERE id = '$id'";

session_start();

if ($conn->query($sqldel) === TRUE) {
    $_SESSION['delete'] = "ลบพนักงานสำเร็จ!";
} else {
    $_SESSION['delete_error'] = "เกิดข้อผิดพลาดในการลบพนักงาน";
}

$conn->close();

header("Location: manage_admin.php");
exit();
?>
