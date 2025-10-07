<?php session_start();
include 'condb.php';
if(!isset($_SESSION["emp_userid"]))
{
$show=header("location:login.php");
}


$sql="select COUNT(orderID) as order_no from tb_order where order_status='1' ";
$hand=mysqli_query($conn,$sql);
$row=mysqli_fetch_array($hand);

$sql2="select COUNT(orderID) as order_yes from tb_order where order_status='2' ";
$hand2=mysqli_query($conn,$sql2);
$row2=mysqli_fetch_array($hand2);

$sql3="select COUNT(orderID) as order_cancel from tb_order where order_status='0' ";
$hand3=mysqli_query($conn,$sql3);
$row3=mysqli_fetch_array($hand3);

$sql4="select COUNT(orderID) as order_wait from tb_order where order_status ='3' ";
$hand4=mysqli_query($conn,$sql4);
$row4=mysqli_fetch_array($hand4);

// $sql5="select COUNT(orderID) as order_Parcel from tb_order where order_status ='4' ";
// $hand5=mysqli_query($conn,$sql5);
// $row5=mysqli_fetch_array($hand5);

?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>HOME</title>
        <link rel="icon" type="image/x-icon" href="../img/logo2.png">
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">

    <?php include 'menu1.php'; ?>



            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">หน้าหลัก</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">รายงานการขาย</li>
                        </ol>
                        <div class="row">
                        

                        <!-- <div class="col-xl-3 col-md-6">
                                <div class="card bg-success text-white mb-4">
                                    <div class="card-body">จัดส่งแล้ว <h4>[<?=$row5['order_Parcel']?>]</h4></div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="report_order_Parcel2.php">ดูรายละเอียด</a>
                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                    </div>
                                </div>
                            </div> -->
                            
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-success text-white mb-4">
                                    <div class="card-body">รายการสั่งซื้อสินค้า(ที่ชำระเงินแล้ว) <h4>[<?=$row2['order_yes']?>]</h4></div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="report_order_yes.php">ดูรายละเอียด</a>
                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-primary text-white mb-4">
                                    <div class="card-body">รายการสั่งซื้อสินค้า(ที่รอตรวจสอบ) <h4>[<?=$row4['order_wait']?>]</h4></div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="report_order_wait.php">ดูรายละเอียด</a>
                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-warning text-white mb-4">
                                    <div class="card-body">รายการสั่งซื้อสินค้า(ที่ยังไม่ได้ชำระเงิน) <h4>[<?=$row['order_no']?>]</h4></div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="report_order.php">ดูรายละเอียด</a>
                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                    </div>
                                </div>
                            </div>



                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-danger text-white mb-4">
                                    <div class="card-body">รายการสั่งซื้อสินค้า(ที่ยกเลิกใบสั่งซื้อ) <h4>[<?=$row3['order_cancel']?>]</h4></div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="report_order_no.php">ดูรายละเอียด</a>
                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                    </div>
                                </div>
                            </div>

                        </div>



                        <!--<div class="row">
                            <div class="col-xl-6">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-chart-area me-1"></i>
                                        Area Chart Example
                                    </div>
                                    <div class="card-body"><canvas id="myAreaChart" width="100%" height="40"></canvas></div>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-chart-bar me-1"></i>
                                        Bar Chart Example
                                    </div>
                                    <div class="card-body"><canvas id="myBarChart" width="100%" height="40"></canvas></div>
                                </div>
                            </div>
                        </div>-->

                        
                        <div class="card mb-4">
                            <div class="card-header">
                            
                                แสดงยอดขาย
                            </div>
                            <div class="card-body">
                            <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>เลขที่ใบสั่งซื้อ</th>
                                <th>วัน-เวลาที่สั่งซื้อ</th>
                                <th>ลูกค้า</th>
                                <th>ที่อยู่จัดส่งสินค้า</th>
                                <th>เบอร์โทรศัพท์</th>
                                <th>ราคารวมสุทธิ</th>

                            
                                
                            </tr>
                        </thead>
                    
                        <tbody>

                        <?php 
                        $ddt1=@$_POST['dt1'];
                        $ddt2=@$_POST['dt2'];
                        $add_date= date('y/m/d',strtotime($ddt2 . "+1days"));

                        if(($ddt1 != "") && ($ddt2 != "")){
                            echo "ค้นหาจากวันที่ $ddt1 ถึง $ddt2";
                            $sql ="select * from tb_order where order_status='2' AND reg_dete BETWEEN '$ddt1' AND '$add_date' ORDER BY reg_dete DESC";
                        }else{
                            $sql ="select * from tb_order where order_status='2' order by reg_dete DESC";
                        }

                        $total_sum=0;
                        
                        $result=mysqli_query($conn,$sql);
                        while($row=mysqli_fetch_array($result)){
                            $total_sum = $total_sum + $row["total_price"];
                        ?>
                            <tr>
                                <td><?=$row['orderID']?></td>
                                <td>
                                    <?php
                                    $date = new DateTime($row['reg_dete']);
                                    $year_thai = $date->format('Y') + 543; // เพิ่ม 543 ปี
                                    echo $date->format('H:i:s | d/m/') . $year_thai;
                                    ?>
                                </td>
                                <td><?=$row['cus_name']?></td>
                                <td><?=$row['address']?></td>
                                <td><?=$row['telephone']?></td>
                                <td><?= number_format ($row['total_price'],2)?></td>
                            </tr>
                        <?php }
                        mysqli_close($conn);
                         ?>
                        </tbody>
                    </table>
                    <div class="text-end">รวมเป็นเงินทั้งหมด   <b><?=number_format($total_sum,2)?> </b> บาท</div>
                            </div>
                        </div>
                    </div>
                </main>

                <?php include 'footer.php'; ?>
                
            </div>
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
