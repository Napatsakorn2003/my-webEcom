<?php 
session_start();
// if (!isset($_SESSION["emp_userid"])) {
//     header("location:login.php");
//     exit();
// }

include 'condb.php';

// Ensure the order ID is passed correctly
$ids = isset($_GET['order_id']) ? $_GET['order_id'] : '';
if (!$ids) {
    echo "No order ID specified.";
    exit();
}

// Fetch order details and payment information
$sql1 = "SELECT * FROM tb_order t 
         LEFT JOIN payment m ON t.orderID = m.orderID 
         WHERE t.orderID = '$ids'";
$result1 = mysqli_query($conn, $sql1);
if (!$result1 || mysqli_num_rows($result1) == 0) {
    echo "Order not found.";
    exit();
}

$row1 = mysqli_fetch_array($result1);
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

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4 mt-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-table me-1"></i> แสดงรายการสินค้า
                        <div>
                            <br>
                            <a href="report_order_wait.php">
                                <button type="button" class="btn btn-secondary">กลับหน้าหลัก</button>
                            </a>
                        </div>
                        <br>
                    </div>
                    <div class="card-body">
                        <h5>เลขที่ใบสั่งซื้อ: <?=$ids?></h5>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>รหัสสินค้า</th>
                                    <th>ชื่อสินค้า</th>
                                    <th>ที่อยู่ลูกค้า</th>
                                    <th>ราคา</th>
                                    <th>จำนวน</th>
                                    <th>ราคารวม</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $sql = "SELECT p.pro_id, p.pro_name, d.orderPrice, d.orderQty, d.Total, t.total_price, t.address 
                                        FROM tb_order t
                                        JOIN order_detail d ON t.orderID = d.orderID
                                        JOIN product p ON d.pro_id = p.pro_id
                                        WHERE d.orderID = '$ids'
                                        ORDER BY d.pro_id";
                                $result = mysqli_query($conn, $sql);
                                if ($result) {
                                    $sum_total = 0;
                                    while ($row = mysqli_fetch_array($result)) {
                                        $sum_total = $row['total_price'];
                                        
                                ?>
                                    <tr>
                                        <td><?=$row['pro_id']?></td>
                                        <td><?=$row['pro_name']?></td>
                                        <td><?=$row['address']?></td>
                                        <td><?= number_format( $row['orderPrice'],2)?></td>
                                        <td><?=$row['orderQty']?></td>
                                        <td><?= number_format($row['Total'],2)?></td>
                                    </tr>
                                            
                                        </tr>
                                <?php 
                                    }
                                } else {
                                    echo "<tr><td colspan='6'>No products found for this order.</td></tr>";
                                }
                                mysqli_close($conn);
                                ?>
                            </tbody>
                        </table>
                        <td>
                    <?php if ($image_bill != "") { ?>
                        <a href="pay_order.php?id=<?=$ids?>" class="btn btn-success" onclick="del1(this.href); return false;">ปรับสถานะ</a>
                    <?php } ?>
                </td>
                <td><a href="cancel_order.php?id=<?=$ids?>" class="btn btn-danger" onclick="del(this.href); return false;">ยกเลิก</a></td>
                </div>
                </div>

                <div class="text-center">
                    <?php if ($image_bill != "") { ?>
                        <div class="text-center">
                            <h5>หลักฐานการชำระเงิน</h5> <br>
                            <img src="../img/payment/<?=$row1['pay_image']?>" width="250">
                        </div>
                    <?php } else { ?>
                        <h5>ยังไม่ได้ชำระเงิน</h5>
                    <?php } ?>
                </div>
            </div>
        </main>
        <?php include 'footer.php'; ?>
    </div>

    <?php 
if (isset($_SESSION['success'])) { ?>
    <script>
        Swal.fire({
            title: "ปรับสถานะสินค้าสำเร็จ",
            text: "Success!",
            icon: "success"
        });
    </script>
    <?php 
    unset($_SESSION['success']);
}
?>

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

</body>
</html>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="js/scripts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
<script src="assets/demo/chart-area-demo.js"></script>
<script src="assets/demo/chart-bar-demo.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="js/datatables-simple-demo.js"></script>
