<?php 
session_start();
include("condb.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM `type` WHERE type_id ='$id'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $row = mysqli_fetch_array($result);
        if ($row) {
            // พบข้อมูล
            $type_id = $row['type_id'];
            $type_name = $row['type_name'];
        } else {
            // ไม่พบข้อมูลที่ตรงกับ ID ที่ระบุ
            $type_id = '';
            $type_name = '';
            $error_message = "ไม่พบข้อมูลที่ตรงกับ ID: $id";
        }
    } else {
        // คิวรีล้มเหลว
        $type_id = '';
        $type_name = '';
        $error_message = "คิวรีล้มเหลว: " . mysqli_error($conn);
    }
} else {
    // ไม่มีการตั้งค่า ID
    $type_id = '';
    $type_name = '';
    $error_message = "พารามิเตอร์ ID หายไป.";
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลประเภท</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.7/dist/sweetalert2.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
         body, .navbar-nav .nav-link, .navbar-brand, h5, h6, b {
            font-family: 'Kanit', sans-serif;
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
            <div class="h4 text-center alert alert-success form-header" role="alert"> แก้ไขข้อมูลประเภท </div>
            
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger" role="alert">
                    <?= $error_message ?>
                </div>
            <?php else: ?>
                <form method="POST" action="update_type.php">
                    <div class="mb-3">
                        <label for="type_id" class="form-label">รหัสประเภท</label>
                        <input type="text" name="type_id" id="type_id" class="form-control" readonly value="<?= htmlspecialchars($type_id) ?>"> 
                    </div>
                    <div class="mb-3">
                        <label for="tname" class="form-label">ชื่อประเภทสินค้า</label>
                        <input type="text" name="tname" id="tname" class="form-control" value="<?= htmlspecialchars($type_name) ?>"> 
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
