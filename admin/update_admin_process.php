<?php
session_start();
include("condb.php");

if (isset($_POST['update'])) {
    $ad_id = $_POST['ad_id'];
    $ad_name = $_POST['ad_name'];
    $ad_lastname = $_POST['ad_lastname'];
    $ad_tel = $_POST['ad_tel'];
    $ad_user = $_POST['ad_user'];
    $ad_pass = $_POST['ad_pass'];



    // เข้ารหัสรหัสผ่าน
   // $hashed_pass = password_hash($ad_pass, PASSWORD_DEFAULT);

    // Prepared statement เพื่อป้องกัน SQL injection
    $stmt = $conn->prepare("UPDATE tb_employee SET name = ?, lastname = ?, telephone = ?, username = ?, password = ? WHERE id = ?");
    $stmt->bind_param("sssssi", $ad_name, $ad_lastname, $ad_tel, $ad_user, $ad_pass, $ad_id);


    if ($stmt->execute()) {
        $_SESSION['update'] = "ข้อมูลพนักงานถูกอัพเดทเรียบร้อยแล้ว";
        header("Location: manage_admin.php");
        exit();
    } else {
        // เพิ่มการแสดงข้อความแสดงข้อผิดพลาด
        $_SESSION['error'] = "มีข้อผิดพลาดในการอัพเดทข้อมูลพนักงาน: " . $stmt->error;
        header("Location: update_admin.php?id=$ad_id");
        exit();
    }

    $stmt->close();
}

mysqli_close($conn);
?>
