<?php 
session_start();
include 'condb.php';

if(!isset($_SESSION["cus_userid"])) {
    header("location:login.php");
    exit();
}

if (isset($_POST['sumPrice'])) {
    $_SESSION['cou'] = $_POST['sumPrice'];
    echo $_SESSION['cou'];
}

// ตรวจสอบโค้ดส่วนลดเมื่อผู้ใช้ส่งแบบฟอร์ม
$discountAmount = 0;
$discountCode = '';
if (isset($_POST['apply_discount'])) {
    $discountCode = $_POST['discount_code'];
    
    $sql = "SELECT discount_type, discount_value FROM discount_code WHERE discount_code = '$discountCode'";
    $result = mysqli_query($conn, $sql);
    $discount = mysqli_fetch_assoc($result);

    if ($discount) {
        if ($discount['discount_type'] == 'Percentage') {
            $discountAmount = $_SESSION['sum_price'] * ($discount['discount_value'] / 100);
        } elseif ($discount['discount_type'] == 'Fixed') {
            $discountAmount = $discount['discount_value'];
        }
    }
}

$finalAmount = $_SESSION['sum_price'] - $discountAmount;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
    <link rel="icon" type="image/x-icon" href="./img/logo2.png">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600,700" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css?family=Rokkitt:100,300,400,700" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/style.css">
<!-- Flaticons  -->
<link rel="stylesheet" href="fonts/flaticon/font/flaticon.css">
	<!-- Icomoon Icon Fonts-->
	<link rel="stylesheet" href="css/icomoon.css">
	<!-- Ion Icon Fonts-->
	<link rel="stylesheet" href="css/ionicons.min.css">
    <style>
        .rounded-image {
             border-radius: 15px;
        }
        .bold-text {
            font-weight: bold;
        }
    </style>
</head>
<body>
<?php include 'menu.php'; ?>
<br><br>
<div class="container">
    <form id="form1" method="POST" action="insert_cart.php">
        <div class="row">
            <div class="col-md-8 card shadow">
                <!-- ตารางสินค้าในตะกร้า -->
                <table class="table table-hover">
                    <!-- ... (ส่วนตารางสินค้า) ... -->
					<table class="table table-hover">
                    <thead>
                        <tr>
                            <th>รายการที่</th>
                            <th>รูปสินค้า</th>
                            <th>ชื่อสินค้า</th>
                            <th>ราคา</th>
                            <th>จำนวน</th>
                            <th>ราคารวม</th>
                            <th>เพิ่ม - ลด</th>
                            <th>ลบ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $Total = 0;
                        $sumPrice = 0;
                        $m = 1;
                        $sumTotal = 0;
                        $stockError = false; // ตัวแปรสำหรับตรวจสอบจำนวนสินค้าคงเหลือ

                        if(isset($_SESSION["intLine"])) {
                            for ($i = 0; $i <= (int)$_SESSION["intLine"]; $i++) {
                                if(($_SESSION["strProductID"][$i]) != "") {
                                    $sql1 = "SELECT * FROM product WHERE pro_id='".($_SESSION["strProductID"][$i])."' ";
                                    $result1 = mysqli_query($conn, $sql1);
                                    $row_pro = mysqli_fetch_array($result1);

                                    $_SESSION["price"] = $row_pro['price'];
                                    $Total = $_SESSION["strQty"][$i];
                                $sum = $Total * $row_pro['price']; 
                                $sumPrice = (float) $sumPrice + $sum;
                                $_SESSION["sum_price"] = $sumPrice;
                                $sumTotal = $sumTotal + $Total;

                                // ตรวจสอบจำนวนสินค้าคงเหลือ
                                if ($row_pro['amount'] < $Total) {
                                    $stockError = true;
                                }
                    ?>

                    <tr>
                        <td><?=$m?></td>
                        <td>
                            <img src="img/<?=$row_pro['image']?>"  width="95px" height="100px" class="rounded-image">
                            
                        </td>
                        <td class="text-center"><?=$row_pro['pro_name']?></td>
                        <td class="text-center"><?= number_format ($row_pro['price'],2)?></td>
                        <td class="text-center"><?=$_SESSION["strQty"][$i]?></td>
                        <td><?= number_format($sum, 2) ?></td>
                        <td class="text-center">
                            <a href="order.php?id=<?=$row_pro['pro_id']?>" class="btn btn-outline-primary">+</a>
                            <?php if($_SESSION["strQty"][$i] > 1) { ?>
                                <a href="order_del.php?id=<?=$row_pro['pro_id']?>" class="btn btn-outline-danger">-</a>
                            <?php } ?>
                        </td>
                        <td><a href="pro_delete.php?Line=<?=$i?>"class="btn btn-outline-danger">x</a></td>
                    </tr>

                    <?php
                            $m++;
                            }
                        }
                    }
                    mysqli_close($conn);
                    ?>
                    <tr>
                        <td class="text-start" colspan="4">รวมเป็นเงิน</td>
                        <td class="text-center"><?= number_format($sumPrice, 2) ?></td>
                        <td>บาท</td>
                    </tr>
                </table>
                <p>จำนวนที่สั่งซื้อ <?=$sumTotal?> ชิ้น</p>
               <?php $_SESSION['cou']=$sumTotal ?>
                <?php if ($stockError): ?>
                    <div class="alert alert-danger mt-2" role="alert">สินค้าบางรายการมีจำนวนไม่พอในสต็อก กรุณาลดจำนวนสินค้าที่สั่งซื้อ</div>
                <?php endif; ?>
            </div>
            <div class="col-md-4">
                <div class="alert alert-success" role="alert">โปรดตรวจสอบข้อมูลที่อยู่สำหรับจัดส่งสินค้า</div>
                <div class="form-group text-left ">
                    <label for="cus_name">ชื่อ-นามสกุล:</label>
                    <input type="text" name="cus_name" id="cus_name" class="form-control" required placeholder="ชื่อ-นามสกุล..." value="<?php echo $_SESSION['cus_firstname'] . ' ' . $_SESSION['cus_lastname']; ?>">
                </div>
                <div class="form-group text-left">
                    <label for="cus_add">ที่อยู่การจัดส่งสินค้า:</label>
                    <textarea class="form-control" required placeholder="ที่อยู่..." name="cus_add" id="cus_add" rows="3"><?php echo $_SESSION['cus_address']; ?></textarea>
                </div>
                <div class="form-group text-left">
                    <label for="cus_tel">เบอร์โทรศัพท์:</label>
                    <input type="text" name="cus_tel" id="cus_tel" class="form-control " required placeholder="เบอร์โทรศัพท์..."  value="<?php echo $_SESSION['cus_telephone']; ?>">
                </div>
                <div class="form-group text-left">
                    <label for="discount_code">โค้ดส่วนลด:</label>
                    <input type="text" name="discount_code" id="discount_code" class="form-control" placeholder="กรอกโค้ดส่วนลด..." value="<?= $discountCode ?>">
                </div>
                <!-- <button type="submit" name="apply_discount" class="btn btn-primary">ใช้โค้ดส่วนลด</button> -->
                <div style="text-align:right">
                    <a href="show_product.php"><button type="button" class="btn btn-secondary">เลือกสินค้า</button></a> |
                    <button type="submit" name="apply_discount" class="btn btn-primary">สั่งซื้อ</button>
                    <!-- <button type="button" class="btn btn-primary" <?php if ($stockError) echo 'disabled'; ?> onclick="confirmOrder()">สั่งซื้อ</button> -->
                </div>
            </div>
        </div>
    </form>

    <!-- Bootstrap Modal สำหรับยืนยันการสั่งซื้อ -->
    <div class="modal fade" id="confirmOrderModal" tabindex="-1" aria-labelledby="confirmOrderModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmOrderModalLabel">ยืนยันการสั่งซื้อ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>รายการสินค้า:</p>
                    <ul id="orderSummary">
                        <!-- รายการสินค้าจะถูกเติมลงที่นี่ -->
                    </ul>
                    <p>ราคารวม: ฿<?= number_format($sumPrice, 2) ?> บาท</p>
                    <p>ส่วนลด: ฿<?= number_format($discountAmount, 2) ?> บาท</p>
                    <p>ยอดที่ต้องชำระ: ฿<?= number_format($finalAmount, 2) ?> บาท</p>
                </div>
                <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="window.location.href='cart.php'">ยกเลิก</button>

                    <button type="button" class="btn btn-primary" onclick="submitOrder()">ยืนยันการสั่งซื้อ</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        <?php if (isset($_POST['apply_discount'])): ?>
            confirmOrder(); // เปิด Popup หลังจากใช้โค้ดส่วนลด
        <?php endif; ?>
    });

    function updateCart(sumTotal) {
        $.ajax({
            type: "POST",
            url: "update_cart.php",
            data: { sumTotal: sumTotal },
            success: function(response) {
                document.querySelector('.cart a').innerHTML = '<i class="icon-shopping-cart"></i> Cart ['+ response +']';
            }
        });
    }

    function confirmOrder() {
        var orderSummary = '';
        <?php if(isset($_SESSION["intLine"])): ?>
            <?php for ($i = 0; $i <= (int)$_SESSION["intLine"]; $i++): ?>
                <?php if(!empty($_SESSION["strProductID"][$i])): ?>
                    orderSummary += '<li><?= htmlspecialchars($row_pro['pro_name']) ?> x <?= $_SESSION["strQty"][$i] ?></li>';
                <?php endif; ?>
            <?php endfor; ?>
        <?php endif; ?>
        
        document.getElementById('orderSummary').innerHTML = orderSummary;

        var confirmOrderModal = new bootstrap.Modal(document.getElementById('confirmOrderModal'));
        confirmOrderModal.show();
    }

    function submitOrder() {
        document.getElementById('form1').submit();
    }
</script>

</body>
</html>
