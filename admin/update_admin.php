

<?php 
session_start();
include("condb.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM tb_employee WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $ad_id = $row['id'];
        $ad_name = $row['name'];
        $ad_lastname = $row['lastname'];
        $ad_tel = $row['telephone'];
        $ad_user = $row['username'];
        $ad_pass = $row['password'];
    } else {
        $_SESSION['error'] = "ไม่พบข้อมูลที่ต้องการแก้ไข";
        header("Location: manage_admin.php");
        exit();
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลแอดมิน</title>
    <link rel="icon" type="image/x-icon" href="../img/logo2.png">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.7/dist/sweetalert2.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
         body, .navbar-nav .nav-link, .navbar-brand, h5, h6, b {
            font-family: 'Kanit', sans-serif;
        }
        body {
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 50px;
        }
        .form-container {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .form-header {
            margin-bottom: 20px;
        }
        .btn {
            border-radius: 20px;
        }
        .btn-cancel {
            background-color: #ff6b6b;
            color: white;
        }
        .btn-cancel:hover {
            background-color: #ff4c4c;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 form-container">
            <div class="h4 text-center alert alert-success form-header" role="alert"> แก้ไขข้อมูลแอดมิน </div>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger" role="alert">
                    <?= $_SESSION['error'] ?>
                    <?php unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="update_admin_process.php">
                <div class="mb-3">
                    <label for="ad_id" class="form-label">รหัสแอดมิน</label>
                    <input type="text" name="ad_id" id="ad_id" class="form-control" readonly value="<?= htmlspecialchars($ad_id) ?>"> 
                </div>
                <div class="mb-3">
                    <label for="ad_name" class="form-label">ชื่อ</label>
                    <input type="text" name="ad_name" id="ad_name" class="form-control" value="<?= htmlspecialchars($ad_name) ?>"> 
                </div>
                <div class="mb-3">
                    <label for="ad_lastname" class="form-label">นามสกุล</label>
                    <input type="text" name="ad_lastname" id="ad_lastname" class="form-control" value="<?= htmlspecialchars($ad_lastname) ?>"> 
                </div>
                <div class="mb-3">
                    <label for="ad_tel" class="form-label">เบอร์โทรศัพท์</label>
                    <input type="text" name="ad_tel" id="ad_tel" class="form-control" value="<?= htmlspecialchars($ad_tel) ?>"> 
                </div>
                <div class="mb-3">
                    <label for="ad_user" class="form-label">Username</label>
                    <input type="text" name="ad_user" id="ad_user" class="form-control" value="<?= htmlspecialchars($ad_user) ?>"> 
                </div>
                <div class="mb-3">
                    <label for="ad_pass" class="form-label">Password</label>
                    <input type="text" name="ad_pass" id="ad_pass" class="form-control" value="<?= htmlspecialchars($ad_pass) ?>"> 
                </div>
                <div class="d-flex justify-content-between">
                    
                    <a href="manage_admin.php" class="btn btn-cancel">ยกเลิก</a>
                    <button type="submit" name="update" class="btn btn-success">อัพเดต</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.7/dist/sweetalert2.all.min.js"></script>
<script>
<?php
if (isset($_SESSION['update'])) {
    echo "Swal.fire({
        icon: 'success',
        title: 'สำเร็จ!',
        text: '{$_SESSION['update']}',
        confirmButtonText: 'ตกลง'
    });";
    unset($_SESSION['update']);
} elseif (isset($_SESSION['error'])) {
    echo "Swal.fire({
        icon: 'error',
        title: 'ผิดพลาด!',
        text: '{$_SESSION['error']}',
        confirmButtonText: 'ตกลง'
    });";
    unset($_SESSION['error']);
}
?>
</script>

</body>
</html>
