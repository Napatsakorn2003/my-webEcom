<?php 
session_start();
include 'condb.php';

$order_id = "";
$cusname = "";
$total = "0.00";
$orderStatus = "0";
$error_message = "";



// รับค่า orderID จากพารามิเตอร์ใน URL ถ้ามี
if (isset($_GET['id'])) {
    $order_id = htmlspecialchars($_GET['id']);

    // ดึงข้อมูลใบสั่งซื้อโดยอัตโนมัติ
    $stmt = $conn->prepare("SELECT * FROM tb_order WHERE orderID = ?");
    $stmt->bind_param("s", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $cusname = htmlspecialchars($row['cus_name']);
        $total = number_format($row['total_price'], 2, '.', '');
        $orderStatus = htmlspecialchars($row['order_status']);
    } else {
        $error_message = "ไม่พบใบสั่งซื้อ";
    }

    $stmt->close();
}

if (isset($_POST['btn1'])) {
    $key_word = trim($_POST['keyword']);
    if ($key_word !== "") {
        $stmt = $conn->prepare("SELECT * FROM tb_order WHERE orderID = ?");
        $stmt->bind_param("s", $key_word);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $order_id = htmlspecialchars($row['orderID']);
            $cusname = htmlspecialchars($row['cus_name']);
            $total = number_format($row['total_price'], 2, '.', '');
            $orderStatus = htmlspecialchars($row['order_status']);
        } else {
            $error_message = "ไม่พบใบสั่งซื้อ";
        }

        $stmt->close();
    } else {
        $error_message = "กรุณาใส่เลขที่ใบสั่งซื้อ";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แจ้งหลักฐานการชำระเงิน</title>
    <link rel="icon" type="image/x-icon" href="./img/logo2.png">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            margin-bottom: 100px; /* เพิ่มระยะห่างด้านล่างของหน้าจอ */
        }

        body {
            background-color: #e1e1e1;
        }
    </style>
</head>
<body>
<?php include 'menu.php'; ?>
    <div class="container">

        
        <?php if ($order_id && !$error_message): ?>
        <div class="row">
            <div class="col-md-4 card shadow">
                <form method="POST" action="insertPayment.php" enctype="multipart/form-data">
                    <label class="mt-4">เลขที่ใบสั่งซื้อ</label>
                    <input type="text" name="order_id" required readonly class="form-control" value="<?= $order_id ?>">
                    <div class="mt-2">
                        <?php if ($orderStatus == '1'): ?>
                            <span class="text-danger">รอชำระเงิน</span>
                        <?php elseif ($orderStatus == '2'): ?>
                            <span class="text-success">ชำระเงินแล้ว</span>
                        <?php elseif ($orderStatus == '3'): ?>
                            <span class="text-warning">กำลังตรวจสอบ</span>
                        <?php elseif ($orderStatus == '0'): ?>
                            <span class="text-danger">ยกเลิกใบสั่งซื้อนี้แล้ว</span>
                        <?php endif; ?>
                    </div>

                    <label class="mt-4">ชื่อ-นามสกุล (ลูกค้า)</label>
                    <textarea class="form-control" name="cusName" readonly required rows="1"><?= $cusname ?></textarea>
                    <div class="container mt-5 card shadow text-center">
                    <h5 class="mt-4 text-danger">*หมายเหตุ*</h5>
                    <label>กรุณาโอนเงินตามจำนวน หากโอนผิด ทางเราจะไม่รับผิดชอบทุกกรณี</label>

                    <h5 class="mt-4 text-danger">*ธนาคาร ออมสิน หมายเลขบัญชี *</h5>
                    <label>123456789123</label><br>
                </div>

                    <label class="mt-4">จำนวนเงิน</label>
                    <input type="text" class="form-control" name="total_price" readonly value="<?= $total ?>">

                    <label class="mt-4">แนบหลักฐานการชำระเงิน</label>
                    <input type="file" class="form-control" name="file1" required>



                    <br>
                    <a class="btn btn-outline-secondary" href="check_order.php">กลับ</a>
                    <?php if ($orderStatus == '2' || $orderStatus == '3'): ?>
                        <button type="submit" name="btn2" class="btn btn-primary" disabled>แนบหลักฐาน</button>
                    <?php else: ?>
                        <button type="submit" name="btn2" class="btn btn-primary">แนบหลักฐาน</button>
                        
                    <?php endif; ?>
                </form>
                <br>
            </div>
        </div>
        <?php endif; ?>
    </div>




</body>
</html>
