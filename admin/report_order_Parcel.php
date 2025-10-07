<?php 
session_start();
if (!isset($_SESSION["emp_userid"])) {
    header("location:login.php");
    exit();
}

include ("condb.php");

$ids = $_GET['id'];

$sql1 = "SELECT * FROM tb_order t, payment m WHERE t.orderID = m.orderID AND t.orderID = ?";
$stmt1 = $conn->prepare($sql1);
$stmt1->bind_param("s", $ids);
$stmt1->execute();
$result1 = $stmt1->get_result();
$row1 = $result1->fetch_assoc();
$image_bill = $row1['pay_image'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>REPORT DETAIL</title>
    <link rel="icon" type="image/x-icon" href="../img/logo2.png">
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <script src="../sweetalert2/sweetalert2@11.js"></script>
</head>
<body class="sb-nav-fixed">

<?php include 'menu1.php'; ?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4 mt-4">
            <form method="POST" action="Parcel_order.php">
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-table me-1"></i>แสดงรายการสินค้า
                        <div class="mt-4">
                        <a href="report_order_yes.php">
                                    <button type="button" class="btn btn-secondary">กลับ</button>
                                </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <h5>เลขที่ใบสั่งซื้อ : <?= htmlspecialchars($ids) ?></h5>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>รหัสสินค้า</th>
                                    <th>สินค้า</th>
                                    <th>ที่อยู่ลูกค้า</th>
                                    <th>ราคา</th>
                                    <th>จำนวน</th>
                                    <th>ราคารวม</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                            $sql = "SELECT * FROM tb_order t, order_detail d, product p WHERE t.orderID = d.orderID AND d.pro_id = p.pro_id AND d.orderID = ? ORDER BY d.pro_id";
                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("s", $ids);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            $sum_total = 0;
                            while ($row = $result->fetch_assoc()) {
                                $sum_total = $row['total_price'];
                            ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['pro_id']) ?></td>
                                    <td><?= htmlspecialchars($row['pro_name']) ?></td>
                                    <td><?= htmlspecialchars($row['address']) ?></td>
                                    <td><?= number_format($row['orderPrice'],2) ?></td>
                                    <td><?= htmlspecialchars($row['orderQty']) ?></td>
                                    <td><?= number_format ($row['Total'],2) ?></td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                        <b>ราคารวมสุทธิ <?= number_format($sum_total, 2) ?> บาท</b>
                        <div class="mb-3">
                            <label for="Parcel" class="form-label">หมายเลขพัสดุ</label>
                            <input type="text" name="Parcel" id="Parcel" class="form-control" required>
                            <input type="hidden" name="orderID" value="<?= htmlspecialchars($ids) ?>">
                        </div>
                        <button type="submit" class="btn btn-success">แจ้งหมายเลขพัสดุ</button>
                    </div>
                </div>
                <div class="text-center">
                    <?php if ($image_bill != "") { ?>
                        <div class="text-center">
                            <h5>หลักฐานการชำระเงิน</h5> <br>
                            <img src="../img/payment/<?= htmlspecialchars($row1['pay_image']) ?>" width="250">
                        </div>
                    <?php } else { ?>
                        <h5>ยังไม่ได้ชำระเงิน</h5>
                    <?php } ?>
                </div>
            </form>
        </div>
    </main>
    <?php include 'footer.php'; ?>
</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="js/scripts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
<script src="assets/demo/chart-area-demo.js"></script>
<script src="assets/demo/chart-bar-demo.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="js/datatables-simple-demo.js"></script>
</body>
</html>
