<?php 
session_start();
include("condb.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM `tb_employee` WHERE id ='$id'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $row = mysqli_fetch_array($result);
        if ($row) {
            // พบข้อมูล
            $ad_id = $row['id'];
            $ad_name = $row['name'];
            $ad_lastname = $row['lastname'];
            $ad_tel = $row['telephone'];
            $ad_user = $row['username'];
            $ad_pass = $row['password'];

        } 
    
    }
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
    <style>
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
            
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger" role="alert">
                    <?= $error_message ?>
                </div>
            <?php else: ?>
                <form method="POST" action="update_admin.php">
                    <!--<div class="mb-3">
                        <label for="type_id" class="form-label">รหัส</label>
                        <input type="text" name="ad_id" id="ad_id" class="form-control" readonly value="<?= htmlspecialchars($ad_id) ?>"> 
                    </div>-->
                    <div class="mb-3">
                        <label for="firstname" class="form-label">ชื่อ</label>
                        <input type="text" name="firstname" id="firstname" class="form-control" value="<?= htmlspecialchars($ad_name) ?>"> 
                    </div>
                    <div class="mb-3">
                        <label for="lastname" class="form-label">lastname</label>
                        <input type="text" name="lastname" id="lastname" class="form-control" value="<?= htmlspecialchars($ad_lastname) ?>"> 
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">tel</label>
                        <input type="text" name="phone" id="phone" class="form-control" value="<?= htmlspecialchars($ad_tel) ?>"> 
                    </div>
                    <div class="mb-3">
                        <label for="username" class="form-label">user</label>
                        <input type="text" name="username" id="username" class="form-control" value="<?= htmlspecialchars($ad_user) ?>"> 
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">password</label>
                        <input type="text" name="password" id="password" class="form-control" value="<?= htmlspecialchars($ad_pass) ?>"> 
                    </div>
                    <div class="d-grid gap-2">
                        <input type="submit" value="Update" class="btn btn-success">
                        <a href="add_type.php" class="btn btn-cancel">Cancel</a>
                    </div>
                </form>
            <?php endif; ?>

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
