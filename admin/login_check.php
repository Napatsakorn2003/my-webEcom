<?php 
include("condb.php");
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

//$password = hash('sha512', $password);

$sql = "SELECT * FROM tb_employee WHERE username='$username' and password='$password'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($result);

if($row > 0) {
    $_SESSION["emp_username"] = $row['username'];
    $_SESSION["emp_password"] = $row['password'];
    $_SESSION["emp_userid"] = $row['id'];
    $_SESSION["emp_lastname"] = $row['lastname'];
    $_SESSION["Error"] = "<p>  </p>";
    $show = header("location:../admin/index.php");
} else {
    $_SESSION["Error"] = "<p> รหัสผิด </p>";
    $show = header("location:login.php");
}
echo $show;
?>
