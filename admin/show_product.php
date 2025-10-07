<?php 
include 'condb.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage products</title>
    <link rel="icon" type="image/x-icon" href="../img/logo2.png">

    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

   <style>
/* ปรับปุ่มด้านบน */
.btn-outline-primary, .btn-outline-success {
    border-radius: 8px;
    padding: 8px 18px;
    font-weight: 500;
    transition: all 0.3s ease;
}
.btn-outline-primary:hover {
    background-color: #0d6efd;
    color: #fff;
}
.btn-outline-success:hover {
    background-color: #198754;
    color: #fff;
}

/* ตารางสินค้า */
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

/* รูปภาพสินค้า */
.product-img {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border-radius: 12px;
    box-shadow: 0 3px 6px rgba(0,0,0,0.15);
    transition: transform 0.3s, box-shadow 0.3s;
}
.product-img:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 12px rgba(0,0,0,0.2);
}

/* ปุ่มแก้ไข / ลบ */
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
    .product-img {
        width: 80px;
        height: 80px;
    }
    #datatablesSimple th, #datatablesSimple td {
        padding: 8px 4px;
    }
}
</style>


</head>
<body>

<?php include 'menu1.php'; ?>
<div class="container-fluid px-4">

<a class="btn btn-outline-primary mt-4 mb-4" href="add_product.php" role="button">เพิ่มสินค้า</a>
<a class="btn btn-outline-success mt-4 mb-4" href="add_type.php" role="button">จัดการแบรนด์สินค้า</a>

<div class="card mb-4">
    <div class="card-header">
        จัดการสินค้า
    </div>
    <div class="card-body">
        <table id="datatablesSimple">
            <thead>
                <tr>
                    <th>รูปภาพ</th>
                    <th>รหัสสินค้า</th>
                    <th>ชื่อสินค้า</th>
                    <!-- <th>รายละเอียด</th> -->
                    <th>ไซต์</th>
                    <th>แบรนด์สินค้า</th>
                    <th>ราคา</th>
                    <th>สินค้าคงเหลือ</th>
                    <th>แก้ไขสินค้า</th>
                    <th>ลบ</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $sql = "SELECT * FROM product p, type t WHERE p.type_id = t.type_id";
            $hand = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_array($hand)) {
            ?>
                <tr>
                    <td><img src="../img/<?=$row['image']?>" class="product-img mt-5 p-2 my-2 rounded-image"  width="125" height="125"></td>
                    <td><?= htmlspecialchars($row['pro_id']) ?></td>
                    <td><?= htmlspecialchars($row['pro_name']) ?></td>
                    <!-- <td><?= htmlspecialchars($row['detail']) ?></td> -->
                    <td><?= htmlspecialchars($row['size']) ?></td>
                    <td><?= htmlspecialchars($row['type_name']) ?></td>
                    <td><?= number_format($row['price'],2) ?></td>
                    <td><?= htmlspecialchars($row['amount']) ?></td>
                    <td><a href="edit_product.php?id=<?= htmlspecialchars($row['pro_id']) ?>" class="btn btn-success">แก้ไข</a></td>
                    <td><a href="javascript:void(0);" onclick="deleteProduct('<?= $row['pro_id'] ?>');" class="btn btn-danger">ลบ</a></td>
                </tr>
            <?php
            }
            mysqli_close($conn);
            ?>
            </tbody>
        </table>
    </div>
</div>
</div>

<?php
// ตรวจสอบและแสดง SweetAlert หากมีสถานะในเซสชัน
if (isset($_SESSION['success'])) { 
    echo "<script>
        Swal.fire({
            title: 'แก้ไขข้อมูลสินค้าสำเร็จ',
            icon: 'success'
        });
    </script>";
    unset($_SESSION['success']);
} elseif (isset($_SESSION['error'])) {
    echo "<script>
        Swal.fire({
            title: 'การแจ้งเตือน',
            text: 'เกิดข้อผิดพลาดในการแก้ไขข้อมูลสินค้า',
            icon: 'error'
        });
    </script>";
    unset($_SESSION['error']);
}
if (isset($_SESSION['delete'])) { 
    echo "<script>
        Swal.fire({
            title: 'ลบสินค้าสำเร็จ',
            icon: 'success'
        });
    </script>";
    unset($_SESSION['delete']);
} elseif (isset($_SESSION['delete_error'])) {
    echo "<script>
        Swal.fire({
            title: 'การแจ้งเตือน',
            text: 'เกิดข้อผิดพลาดในการลบสินค้า',
            icon: 'error'
        });
    </script>";
    unset($_SESSION['delete_error']);
}
?>

<script>
function deleteProduct(id) {
    Swal.fire({
        title: 'ต้องการลบสินค้านี้ใช่มั้ย?',
        text: "คุณจะไม่สามารถกู้คืนได้!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Confirm'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "del_product.php?id=" + id;
        }
    });
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="js/scripts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
<script src="assets/demo/chart-area-demo.js"></script>
<script src="assets/demo/chart-bar-demo.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="js/datatables-simple-demo.js"></script>

</body>
</html>
