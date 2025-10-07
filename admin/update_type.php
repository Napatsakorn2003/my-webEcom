<?php
session_start();
include("condb.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['type_id'];
    $tname = $_POST['tname'];

    // ตรวจสอบให้แน่ใจว่า ID และชื่อประเภทสินค้าไม่ว่างเปล่า
    if (!empty($id) && !empty($tname)) {
        // ใช้ prepared statements เพื่อป้องกัน SQL injection
        $stmt = $conn->prepare("UPDATE type SET type_name = ? WHERE type_id = ?");
        $stmt->bind_param("si", $tname, $id);

        if ($stmt->execute()) {
            $_SESSION['update'] = 'แก้ไขข้อมูลเรียบร้อย';
        } else {
            $_SESSION['error'] = 'แก้ไขข้อมูลไม่ได้';
        }

        $stmt->close();
    } else {
        $_SESSION['error'] = 'กรุณากรอกข้อมูลให้ครบถ้วน';
    }

    $conn->close();
    echo "<script>window.location='edit_type.php?id=" . $id . "';</script>";
}
?>
