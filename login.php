<?php 
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ</title>
    <link rel="icon" type="image/x-icon" href="./img/logo2.png">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.rtl.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body, .navbar-nav .nav-link, .navbar-brand, h5, h6, b {
            font-family: 'Kanit', sans-serif;
        }
        body {
            background-color: #c0c0c0;
        }
        .login-container {
            margin-top: 100px;
        }
        .form-container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .error-message {
            color: #dc3545;
        }
    </style>
</head>
<body>
<div class="card-body">
<div class="container login-container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="form-container">
                <h5 class="text-center">เข้าสู่ระบบ</h5>
                <br>
                <form method="POST" action="login_check.php">
                    <div class="mb-3">
                        <input type="text" name="username" class="form-control" required placeholder="Username">
                    </div>
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control" required placeholder="Password">
                    </div>
                    <?php 
                    if(isset($_SESSION["Error"]) && $_SESSION["Error"] != "") {
                        echo "<div class='error-message text-center'>";
                        echo $_SESSION["Error"];
                        echo "</div><br>";
                        $_SESSION["Error"] = "";
                    } 
                    ?>
                    <div class="d-flex align-items-center">
                    <b>ยังไม่มีบัญชีใช่หรือไม่? |</b><a href="register.php" class="text-decoration-none">สมัครสมาชิก</a>
                    </div>
                    <br>
                    <div class="d-flex justify-content-between">
                        <a type="button" class="btn btn-outline-secondary" href="index.php">Back</a>
                        <input class="btn btn-outline-success" type="submit" name="submit" value="Login">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php if (isset($_SESSION['registration_status'])) { ?>
        <?php if ($_SESSION['registration_status'] == 'success') { ?>
            Swal.fire({
                title: 'สมัครสมาชิกสำเร็จ',
                text: 'คุณสามารถเข้าสู่ระบบได้ทันที',
                icon: 'success'
            });
        <?php } else if ($_SESSION['registration_status'] == 'error') { ?>
            Swal.fire({
                title: 'เกิดข้อผิดพลาด',
                text: 'ไม่สามารถสมัครสมาชิกได้ กรุณาลองอีกครั้ง',
                icon: 'error'
            });
        <?php } ?>
        <?php unset($_SESSION['registration_status']); ?>
    <?php } ?>
});
</script>
</body>
</html>
