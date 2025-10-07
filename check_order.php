<?php 
session_start();
include ("condb.php");

if (!isset($_SESSION["cus_userid"])) {
    header("location:login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order status</title>
    <link rel="icon" type="image/x-icon" href="./img/logo2.png">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            margin-bottom: 100px; /* เพิ่มระยะห่างด้านล่างของหน้าจอ */
            background-color: #e1e1e1;
        }
        .card-body {
            font-size: 1.0rem; /* Adjust the font size as needed */
        }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>
    <div class="container mt-4 ">
        <div class="card shadow">
            <div class="card-header">
                <h4>สถานะการคำสั่งซื้อ</h4>
            </div>
            <div class="card-body">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>เลขที่ใบสั่งซื้อ</th>
                            <th>ชื่อนามสกุล</th>
                            <th>ราคารวม</th>
                            <th>วันที่สั่งซื้อ</th>
                            <th>สถานะคำสั่งซื้อ</th>
                            <th>ส่งหลักฐานการชำระเงิน</th>
                            <th></th>
                            <!-- <th>ยกเลิกคำสั่งซื้อ</th> -->
                           
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $sql = "SELECT * FROM tb_order WHERE cus_id='" . $_SESSION["cus_userid"] . "' ORDER BY orderID DESC LIMIT 10";
                        $result = mysqli_query($conn, $sql);
                        while ($row = mysqli_fetch_array($result)) {
                            $Status = $row['order_status'];
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($row['orderID']) ?></td>
                            <td><?= htmlspecialchars($row['cus_name']) ?></td>
                            <td><?= number_format($row['total_price'], 2) ?></td>
                            <td>
                                    <?php
                                    $date = new DateTime($row['reg_dete']);
                                    $year_thai = $date->format('Y') + 543; // เพิ่ม 543 ปี
                                    echo $date->format('H:i | d/m/') . $year_thai;
                                    ?>
                                </td>
                            <td>
                                <?php if ($Status == '1'): ?>
                                    <span class="badge bg-secondary">รอชำระเงิน</span>
                                <?php elseif ($Status == '2'): ?>
                                    <span class="badge bg-success">ชำระเงินแล้ว รอจัดส่ง</span>
                                <?php elseif ($Status == '3'): ?>
                                    <span class="badge bg-warning">รอตรวจสอบ</span>
                                <?php elseif ($Status == '0'): ?>
                                    <span class="badge bg-danger">ยกเลิกใบสั่งซื้อนี้แล้ว</span>
                                <?php elseif ($Status == '4'): ?>
                                    <span class="badge bg-success">จัดส่งแล้ว</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($Status == '1'): ?>
                                    <a class="btn btn-outline-success btn-sm" href="pay_ment.php?id=<?= htmlspecialchars($row['orderID']) ?>">ส่งหลักฐานการชำระเงิน</a>
                                    <?php elseif ($Status == '2'):?>
                                        <span class="text-success">ตรวจสอบแล้ว รอจัดส่ง</span>
                                <?php elseif ($Status == '3'):?>
                                    <span class="text-secondary">ส่งหลักฐานการชำระเงินแล้ว รอตรวจสอบ </span>
                                <?php elseif ($Status == '0'):?>
                                    <span class="text-danger">คำสั่งซื้อถูกยกเลิกแล้ว </span>
                                <?php elseif ($Status == '4'):?>
                                    <span class="text-success">หมายเลขพัสดุ | <?= htmlspecialchars($row['Parcel']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                            <?php if ($Status == '1'): ?>
                                <a href="cancel_order.php?id=<?=$row['orderID']?>" class="btn btn-outline-danger" onclick="del(this.href); return false;">ยกเลิกคำสั่งซื้อ</a></td>
                                <?php endif; ?>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php 
if (isset($_SESSION['nosuccess'])) { ?>
    <script>
        Swal.fire({
            title: "ยกเลิกคำสั่งซื้อสำเร็จ",
            text: "Success!",
            icon: "success"
        });
    </script>
    <?php 
    unset($_SESSION['nosuccess']);
}
?>

<script>
function del(mypage) {
    Swal.fire({
        title: "ต้องการลบคำสั่งซื้อนี้ใช่มั้ย?",
        text: "",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "confirm"
    }).then((result) => {
        if (result.isConfirmed) {
            window.location = mypage;
        }
    });
}

function del1(mypage1) {
    Swal.fire({
        title: "ต้องการปรับสถาณะคำซื้อใช่มั้ย?",
        text: "",
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "confirm"
    }).then((result) => {
        if (result.isConfirmed) {
            window.location = mypage1;
        }
    });
}
</script>

    <?php 
    // ตรวจสอบและแสดง SweetAlert หากมีสถานะในเซสชัน
    if (isset($_SESSION['success'])) { 
        echo "<script>
            Swal.fire({
                title: 'ส่งหลักฐานการชำระเงินสินค้าสำเร็จ',
                text: '*** ทางเราจะตรวจสอบและจะทำการจัดส่งสินค้าให้ท่าน ภายใน 24 ชั่วโมง ***',
                icon: 'success'
            });
        </script>";
        unset($_SESSION['success']);
    } elseif (isset($_SESSION['error'])) {
        echo "<script>
            Swal.fire({
                title: 'การแจ้งเตือน',
                text: 'เกิดข้อผิดพลาดในการส่งหลักฐานระชำระเงิน',
                icon: 'error'
            });
        </script>";
        unset($_SESSION['error']);
    }
    ?>

    <?php mysqli_close($conn); ?>
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>