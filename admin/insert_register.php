<?php 
session_start();
include ("condb.php");

$name = $_POST['firstname'];
$lastname = $_POST['lastname'];
$phone = $_POST['phone'];
$username = $_POST['username'];
$password = $_POST['password'];

// เข้ารหัสรหัสผ่าน
//$hashed_pass = password_hash($password, PASSWORD_DEFAULT);

// Prepared statement เพื่อป้องกัน SQL injection
$stmt = $conn->prepare("INSERT INTO tb_employee (name, lastname, telephone, username, password) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $name, $lastname, $phone, $username, $password);

if ($stmt->execute()) {
    $_SESSION['ADDEMP'] = "ข้อมูลพนักงานถูกเพิ่มเรียบร้อยแล้ว";
    header("Location: manage_admin.php");
    exit();
} else {
    // เพิ่มการแสดงข้อความแสดงข้อผิดพลาด
    $_SESSION['erroremp'] = "มีข้อผิดพลาดในการเพิ่มข้อมูลพนักงาน: " . $stmt->error;
    header("Location: manage_admin.php");
    exit();
}

$stmt->close();
$conn->close();
?>
