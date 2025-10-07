<?php session_start();
if(!isset($_SESSION["emp_userid"]))
{
$show=header("location:login.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.rtl.min.css" >
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<div class="container">
  <div class="row">
    <div class="col-md-6 bg-light text-dark"><br>
        <div class="alert alert-primary h4 text-center" role="alert">
        สมัครสมาชิก
        </div>
        <link rel="icon" type="image/x-icon" href="../img/logo2.png">
        <br>
        <form method="POST" action="insert_register.php">
        ชื่อ <input type="text" name="firstname" class="form-control" required>
        นามสกุล<input type="text" name="lastname" class="form-control" required>
        เบอร์โทรศัพท์<input type="numder" name="phone" class="form-control" required  >
        username<input type="text" name="username" class="form-control" required>
        password<input type="password" name="password" class="form-control" required> <br>
        <input type="submit" name="submit" value="บันทึก" class="btn btn-outline-primary">
        <input type="reset" name="cancel" value="ยกเลิก" class="btn btn-outline-danger">  <br>
        <a href="login.php"> login </a>
        </form>
        </div>
        </div>
    </div>
    
</body>
</html>