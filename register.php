<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิก</title>
    <link rel="icon" type="image/x-icon" href="../img/logo2.png">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.rtl.min.css">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
         body, .navbar-nav .nav-link, .navbar-brand, h5, h6, b {
            font-family: 'Kanit', sans-serif;
        }
        body {
            background-color: #c0c0c0;
        }
        .register-container {
            margin-top: 50px;
        }
        .form-container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

<div class="card-body">

<div class="container register-container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="form-container">
                <div class="h4 text-center" role="alert">
                    สมัครสมาชิก
                </div>
                <?php
                session_start();
                if (isset($_SESSION['registration_status']) && $_SESSION['registration_status'] == 'username_taken') {
                    echo '<div class="alert alert-danger" role="alert">ชื่อผู้ใช้นี้มีอยู่แล้ว กรุณาใช้ชื่อผู้ใช้อื่น</div>';
                    unset($_SESSION['registration_status']);
                }
                ?>
                <link rel="icon" type="image/x-icon" href="./img/logo2.png">
                <form method="POST" action="insert_register.php">
                    <div class="mb-3">
                        <label for="firstname" class="form-label">ชื่อ</label>
                        <input type="text" name="firstname" id="firstname" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="lastname" class="form-label">นามสกุล</label>
                        <input type="text" name="lastname" id="lastname" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">เบอร์โทรศัพท์ (สำหรับติดต่อ)</label>
                        <input type="number" name="phone" id="phone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">ที่อยู่ (สำหรับการจัดส่งสินค้า)</label>
                        <input type="text" name="address" id="address" class="form-control" required placeholder="ตัวอย่างเช่น 123/12 ต.เมือง อ.เมือง จ.เพชรบูรณ์ 12345">
                    </div>
                    <div class="mb-3">
                        <label for="username" class="form-label">ชื่อผู้ใช้ (สำหรับเข้าสู่ระบบ)</label>
                        <input type="text" name="username" id="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">รหัสผ่าน (สำหรับใช้เข้าสู่ระบบ)</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <b>มีบัญชีอยู่แล้วใช่หรือไม่? |<a href="login.php" class="text-decoration-none">เข้าสู่ระบบ</a></b> 
                    </div>
                    <br>
                    <div class="d-flex justify-content-between">
                        <a type="button" class="btn btn-outline-secondary" href="login.php">Back</a>
                        <input type="submit" name="submit" value="บันทึก" class="btn btn-outline-primary">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</div>

</body>
</html>
