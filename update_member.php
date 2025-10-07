<?php
session_start();
include("condb.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $phone = $_POST['telephone'];
    $address = $_POST['address'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // สร้างคำสั่ง SQL เพื่ออัปเดตข้อมูลสมาชิก
    if (!empty($password)) {
        // ถ้ามีการกรอกรหัสผ่านใหม่ ให้แฮชรหัสผ่าน
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE tb_customer SET firstname = '$firstname', lastname = '$lastname', telephone = '$phone', address = '$address', username = '$username', password = '$password' WHERE id = '$id'";
    } else {
        $sql = "UPDATE tb_customer SET firstname = '$firstname', lastname = '$lastname', telephone = '$phone', address = '$address', username = '$username' WHERE id = '$id'";
    }

    $result = mysqli_query($conn, $sql);

    if ($result) {
        $_SESSION['cus_firstname'] = $firstname;
        $_SESSION['cus_lastname'] = $lastname;
        $_SESSION['cus_telephone'] = $phone;
        $_SESSION['cus_address'] = $address;
        $_SESSION['cus_username'] = $username;

        $_SESSION['update'] = 'แก้ไขข้อมูลเรียบร้อย';
        echo "<script>window.location='profile.php';</script>";
        
    } else {
        echo "<script>alert('แก้ไขข้อมูลไม่ได้');</script>";
    }

    mysqli_close($conn);
}
?>
