<?php
session_start();
include("condb.php");


// ดึงค่า id จากเซสชัน
$user_id = $_SESSION['cus_userid'];

// ดึงข้อมูลผู้ใช้จากฐานข้อมูล
$query = "SELECT * FROM tb_customer WHERE id = $user_id";
$result = mysqli_query($conn, $query);

// ตรวจสอบว่าคำสั่ง SQL ถูกต้อง
if (!$result) {
    die('Error: ' . mysqli_error($conn));
}

$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit personal information</title>
    <link rel="icon" type="image/x-icon" href="./img/logo2.png">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.rtl.min.css">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .card-body {
            transition: transform 0.2s, opacity 0.2s;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.5s forwards;
        }
         @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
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
        .bold-text {
            font-weight: bold;
        }

    </style>
</head>
<body>

<div class="card-body">
    <div class="container register-container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="form-container">
                    <!-- <div class="alert alert-secondary text-center h4" role="alert">
                    แก้ไขข้อมูลส่วนตัว
                    </div> -->
                    <form method="POST" action="update_member.php">
                        <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                        <div class="mb-3">
                            <label for="firstname" class="form-label">ชื่อ</label>
                            <input type="text" name="firstname" id="firstname" class="form-control bold-text" value="<?php echo $user['firstname']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="lastname" class="form-label">นามสกุล</label>
                            <input type="text" name="lastname" id="lastname" class="form-control bold-text" value="<?php echo $user['lastname']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">เบอร์โทรศัพท์ (สำหรับติดต่อ)</label>
                            <input type="text" name="telephone" id="phone" class="form-control bold-text" value="<?php echo $user['telephone']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">ที่อยู่ (สำหรับการจัดส่งสินค้า)</label>
                            <input type="text" name="address" id="address" class="form-control bold-text" value="<?php echo $user['address']; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label">ชื่อผู้ใช้ (สำหรับเข้าสู่ระบบ)</label>
                            <input type="text" name="username" id="username" class="form-control bold-text " value="<?php echo $user['username']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">รหัสผ่าน (สำหรับใช้เข้าสู่ระบบ)</label>
                            <input type="text" name="password" id="password" class="form-control bold-text" value="<?php echo $user['password']; ?>" required>
                            <!-- <small class="form-text text-muted">กรุณากรอกรหัสผ่านใหม่หากต้องการเปลี่ยนรหัสผ่าน</small> -->
                        </div>
                        <div class="d-flex justify-content-between">
                            <a type="button" class="btn btn-outline-secondary" href="index.php">ย้อนกลับ</a>
                            <input type="submit" name="submit" value="บันทึก" class="btn btn-outline-primary">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
    // ตรวจสอบและแสดง SweetAlert หากมีสถานะในเซสชัน
    if (isset($_SESSION['update'])) { 
        echo "<script>
            Swal.fire({
                title: 'สำเร็จ',
                text: 'แก้ไขข้อมูลเรียบร้อยแล้ว',
                icon: 'success'
            });
        </script>";
        // หลังจากแสดง SweetAlert แล้วให้ลบค่า $_SESSION['update'] เพื่อไม่ให้แสดงอีกครั้ง
        unset($_SESSION['update']);
    } elseif (isset($_SESSION['error'])) {
        echo "<script>
            Swal.fire({
                title: 'การแจ้งเตือน',
                text: 'เกิดข้อผิดพลาดในการแก้ไขข้อมูล',
                icon: 'error'
            });
        </script>";
        // หลังจากแสดง SweetAlert แล้วให้ลบค่า $_SESSION['error'] เพื่อไม่ให้แสดงอีกครั้ง
        unset($_SESSION['error']);
    }
    ?>

</body>
</html>
