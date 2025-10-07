<?php 
include("condb.php");
session_start();

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

//$password = hash('sha512', $password);

$sql = "SELECT * FROM tb_customer WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($result);

if ($row) {
    $_SESSION["cus_username"] = $row['username'];
    $_SESSION["cus_password"] = $row['password'];
    $_SESSION["cus_userid"] = $row['id'];
    $_SESSION["cus_firstname"] = $row['firstname'];
    $_SESSION["cus_lastname"] = $row['lastname'];
    $_SESSION["cus_address"] = $row['address'];
    $_SESSION["cus_telephone"] = $row['telephone'];

    $_SESSION["Error"] = "";
    header("location:index.php");
    exit();
} else {
    $_SESSION["Error"] = "<p>รหัสผ่านไม่ถูกต้อง </p>";
    header("location:login.php");
    exit();
}
?>
