<?php 
session_start();
include ("condb.php");

$name = $_POST['firstname'];
$lastname = $_POST['lastname'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$username = $_POST['username'];
$password = $_POST['password'];

// Check if username already exists
$check_username_query = "SELECT * FROM tb_customer WHERE username='$username'";
$check_username_result = mysqli_query($conn, $check_username_query);

if (mysqli_num_rows($check_username_result) > 0) {
    $_SESSION['registration_status'] = 'username_taken';
} else {
    $sql = "INSERT INTO tb_customer(firstname,lastname,address,telephone,username,password) VALUES('$name','$lastname','$address','$phone','$username','$password')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $_SESSION['registration_status'] = 'success';
    } else {
        $_SESSION['registration_status'] = 'error';
    }
}

mysqli_close($conn);

header("Location: login.php");
exit();
?>
