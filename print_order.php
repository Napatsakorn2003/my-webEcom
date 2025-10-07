<?php
session_start();
include ("condb.php");

if (isset($_SESSION["order_id"])) {
    $sql = "SELECT * FROM tb_order WHERE orderID = '".$_SESSION["order_id"]."'";
    $result = mysqli_query($conn, $sql);
    $sr = mysqli_fetch_array($result);
    $total_price = $sr['total_price'];

    $discountAmount = 0;
    if ($sr['discount_id']) {
        $discountID = $sr['discount_id'];
        $sql2 = "SELECT discount_type, discount_value FROM discount_code WHERE discount_id = '$discountID'";
        $result2 = mysqli_query($conn, $sql2);
        $discountData = mysqli_fetch_array($result2);

        if ($discountData) {
            $discountType = $discountData['discount_type'];
            $discountValue = $discountData['discount_value'];

            if ($discountType == 'Percentage') {
                $discountAmount = $total_price * ($discountValue / 100);
            } elseif ($discountType == 'Fixed') {
                $discountAmount = $discountValue;
            }
        }
    }

    $final_price = $total_price - $discountAmount;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>receipt</title>
    <link rel="icon" type="image/x-icon" href="./img/logo2.png">

    <link rel="stylesheet" href="bootstrap/css/bootstrap.rtl.min.css">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
    
    body, .navbar-nav .nav-link, .navbar-brand, h5, h6, b {
           font-family: 'Kanit', sans-serif;
       }
   .navbar-brand img {
       border-radius: 100%;
   }

   .navbar-nav .nav-link {
   font-size: 1.1rem; /* Adjust the font size as needed */
}

</style>

</head>
<body>
    <div class="container">
        <div class="row">   
            <div class="col-mb-10">
                <div class="alert alert-secondary h4 text-center mb-4 mt-4" role="alert">รายการสั่งซื้อสินค้า</div>
                เลขที่การสั่งซื้อ : <?= htmlspecialchars($sr['orderID']) ?><br>
                ชื่อ - นามสกุล (ลูกค้า): <?= htmlspecialchars($sr['cus_name']) ?><br>
                ที่อยู่การจัดส่ง: <?= htmlspecialchars($sr['address']) ?><br>
                เบอร์โทรศัพท์: <?= htmlspecialchars($sr['telephone']) ?><br>

                <div class="card mb-4 mt-4">
                    <div class="card-body">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>รหัสสินค้า</th>
                                    <th>ชื่อสินค้า</th>
                                    <th>ราคา</th>
                                    <th>จำนวน</th>
                                    <th>ราคารวม</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql1 = "SELECT * FROM order_detail d, product p WHERE d.pro_id = p.pro_id AND orderID = '".$_SESSION["order_id"]."'";
                                $result1 = mysqli_query($conn, $sql1);
                                while ($row = mysqli_fetch_array($result1)) {
                                ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['pro_id']) ?></td>
                                    <td><?= htmlspecialchars($row['pro_name']) ?></td>
                                    <td><?= number_format($row['orderPrice'],2) ?></td>
                                    <td><?= htmlspecialchars($row['orderQty']) ?></td>
                                    <td><?= number_format($row['Total'],2) ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        
                        <h6 class="text-start text-danger">ส่วนลด: -฿<?= number_format($discountAmount, 2) ?> บาท</h6>

                        <h6 class="text-start">ทั้งหมด: ฿<?= number_format($total_price, 2) ?> บาท</h6>
                        <?php if ($discountAmount > 0) { ?>
                        
                        <!-- <h6 class="text-start">ราคาหลังหักส่วนลด: <?= number_format($final_price, 2) ?> บาท</h6> -->
                        <?php } ?>
                    </div>
                </div>
                <div class="text-center">
                    *** กรุณาโอนเงินภายใน 1 วัน หลังทำการสั่งซื้อ โอนผ่านธนาคาร ออมสิน *** <br> หมายเลขบัญชี xxxxxxxxxxxx นาย นภัสกร ร่าเริง 
                </div>
                <br><br>
                <div class="text-center">
                    <a href="check_order.php" class="btn btn-primary">ส่งสลิป</a>
                    <a href="show_product.php" class="btn btn-secondary">กลับ</a>
                    <button onclick="window.print()" class="btn btn-success">บันทึกใบเสร็จ</button>
                </div>
            </div>
        </div>
    </div>

    <?php
    // ตรวจสอบและแสดง SweetAlert หากมีสถานะในเซสชัน
    if (isset($_SESSION['success'])) { 
        echo "<script>
            Swal.fire({
                title: 'สั่งซื้อสินค้าสำเร็จ',
                text: '*** กรุณาโอนเงินภายใน 1 วัน หลังทำการสั่งซื้อ โอนผ่านธนาคาร ออมสิน หมายเลขบัญชี xxxxxxxxxxxx นาย นภัสกร ร่าเริง ***',
                icon: 'success' 
            });
        </script>";
        unset($_SESSION['success']);
    } elseif (isset($_SESSION['error'])) {
        echo "<script>
            Swal.fire({
                title: 'การแจ้งเตือน',
                text: 'เกิดข้อผิดพลาดในการสั่งซื้อ',
                icon: 'error'
            });
        </script>";
        unset($_SESSION['error']);
    }
    ?>

</body>
</html>
