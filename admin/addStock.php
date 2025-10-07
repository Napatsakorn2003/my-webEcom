<?php 
include("condb.php");
session_start();
if(!isset($_SESSION["emp_userid"])) {
    header("location:login.php");
    exit();
}

$ids = $_GET['id'];
$sql = "SELECT * FROM `product` WHERE pro_id='$ids'";
$hand = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($hand);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>เพิ่มสต็อกสินค้า</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="css/styles.css" rel="stylesheet" />
<style>
body {
    font-family: 'Kanit', sans-serif;
    background-color: #f8f9fa;
}
.container {
    margin-top: 50px;
}
.card {
    border-radius: 12px;
    box-shadow: 0 3px 6px rgba(0,0,0,0.1);
}
.btn {
    border-radius: 8px;
}
</style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4">
                <h3 class="text-center mb-4 text-primary">เพิ่มจำนวนสินค้าในสต็อก</h3>
                
                <form name="form1" method="post" action="up_Stock.php">
                    <div class="mb-3">
                        <label class="form-label">รหัสสินค้า:</label>
                        <input type="text" name="pid" class="form-control" readonly value="<?= htmlspecialchars($row['pro_id']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ชื่อสินค้า:</label>
                        <input type="text" name="pname" class="form-control" readonly value="<?= htmlspecialchars($row['pro_name']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">เพิ่มจำนวนสินค้า:</label>
                        <input type="number" min="1" name="pnum" class="form-control" required>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-danger">ยกเลิก</a>
                        <button type="submit" name="submit" class="btn btn-success">เพิ่มสต็อก</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
