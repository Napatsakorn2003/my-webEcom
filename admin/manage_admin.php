<?php 
session_start();
if(!isset($_SESSION["emp_userid"])) {
    header("location:login.php");
    exit();
}
?>

<?php include("condb.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Manage Admin</title>
    <link rel="icon" type="image/x-icon" href="../img/logo2.png">
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<style>
/* ฟอร์มเพิ่มพนักงาน */
.form-label {
    font-weight: 500;
}
input.form-control {
    border-radius: 8px;
    padding: 8px 12px;
}
button.btn-outline-primary, button.btn-outline-danger {
    border-radius: 8px;
    padding: 8px 18px;
    font-weight: 500;
    transition: all 0.3s ease;
}
button.btn-outline-primary:hover {
    background-color: #0d6efd;
    color: #fff;
}
button.btn-outline-danger:hover {
    background-color: #dc3545;
    color: #fff;
}

/* ตารางข้อมูล */
#datatablesSimple {
    width: 100%;
    border-collapse: collapse;
}
#datatablesSimple th, #datatablesSimple td {
    text-align: center;
    vertical-align: middle;
    padding: 12px 8px;
}
#datatablesSimple tbody tr:nth-child(even) {
    background-color: #f8f9fa;
}
#datatablesSimple tbody tr:hover {
    background-color: #e9ecef;
    transition: 0.3s;
}

/* ปุ่มแก้ไข/ลบ */
.btn-success, .btn-danger {
    border-radius: 6px;
    padding: 6px 14px;
    font-size: 14px;
    transition: all 0.3s ease;
}
.btn-success:hover {
    background-color: #198754;
}
.btn-danger:hover {
    background-color: #dc3545;
}

/* Card header */
.card-header {
    font-weight: 600;
    font-size: 18px;
    background-color: #f1f3f5;
    border-bottom: 1px solid #dee2e6;
}

/* Responsive */
@media (max-width: 768px) {
    #datatablesSimple th, #datatablesSimple td {
        padding: 8px 4px;
    }
    button {
        width: 100%;
        margin-bottom: 8px;
    }
}
</style>


<body class="sb-nav-fixed">
    <?php include 'menu1.php'; ?>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4 mt-4">
                <div class="card mb-4">
                    <div class="card-header">
                        เพิ่มข้อมูลพนักงาน 
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <form method="POST" action="insert_register.php">
                                    <div class="mb-3">
                                        <label for="firstname" class="form-label">ชื่อแอดมิน</label>
                                        <input type="text" name="firstname" id="firstname" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="lastname" class="form-label">นามสกุล</label>
                                        <input type="text" name="lastname" id="lastname" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="phone" class="form-label">เบอร์โทรศัพท์</label>
                                        <input type="text" name="phone" id="phone" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="username" class="form-label">USERNAME (สำหรับใช้เข้าสู่ระบบ)</label>
                                        <input type="text" name="username" id="username" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="password" class="form-label">PASSWORD (สำหรับใช้เข้าสู่ระบบ)</label>
                                        <input type="password" name="password" id="password" class="form-control" required>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <button type="reset" name="cancel" class="btn btn-outline-danger">ยกเลิก</button>
                                        <button type="submit" name="submit" class="btn btn-outline-primary">ยืนยัน</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-header">
                        จัดการข้อมูลพนักงาน
                    </div>
                    <div class="card-body">
                        <table id="datatablesSimple">
                            <thead>
                                <tr>
                                    <th>รหัสแอดมิน</th>
                                    <th>ชื่อแอดมิน</th>
                                    <th>นามสกุล</th>
                                    <th>เบอร์โทรศัพท์</th>
                                    <th>USERNAME</th>
                                    <th>PASSWORD</th>
                                    <th>แก้ไข</th>
                                    <th>ลบ</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            $sql = "SELECT * FROM tb_employee";
                            $hand = mysqli_query($conn, $sql);
                            while($row = mysqli_fetch_array($hand)) {
                            ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['id']) ?></td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= htmlspecialchars($row['lastname']) ?></td>
                                    <td><?= htmlspecialchars($row['telephone']) ?></td>
                                    <td><?= htmlspecialchars($row['username']) ?></td>
                                    <td><?= htmlspecialchars($row['password']) ?></td>
                                    <td><a href="update_admin.php?id=<?= htmlspecialchars($row['id']) ?>" class="btn btn-success">แก้ไข</a></td>
                                    <td><a href="del_admin.php?id=<?= htmlspecialchars($row['id']) ?>" class="btn btn-danger" onclick="deleteAdmin(this.href); return false;">ลบ</a></td>
                                </tr>
                            <?php
                            }
                            mysqli_close($conn);
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
            <?php include 'footer.php'; ?>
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

<script>
<?php
if (isset($_SESSION['ADDEMP'])) {
    echo "Swal.fire({
        icon: 'success',
        title: 'สำเร็จ!',
        text: '{$_SESSION['ADDEMP']}',
        confirmButtonText: 'ตกลง'
    });";
    unset($_SESSION['ADDEMP']);
} elseif (isset($_SESSION['erroremp'])) {
    echo "Swal.fire({
        icon: 'error',
        title: 'ผิดพลาด!',
        text: '{$_SESSION['erroremp']}',
        confirmButtonText: 'ตกลง'
    });";
    unset($_SESSION['erroremp']);
}
?>
</script>

<script>
function deleteAdmin(mypage) {
    Swal.fire({
        title: "ต้องการลบพนักงานคนนี้ใช่มั้ย?",
        text: "",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Confirm"
    }).then((result) => {
        if (result.isConfirmed) {
            window.location = mypage;
        }
    });
}
</script>

    </body>
</html>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="js/scripts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
<script src="assets/demo/chart-area-demo.js"></script>
<script src="assets/demo/chart-bar-demo.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="js/datatables-simple-demo.js"></script>
