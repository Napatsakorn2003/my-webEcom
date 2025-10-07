<?php session_start();
if(!isset($_SESSION["emp_userid"]))
{
$show=header("location:login.php");
}
?>

<?php include ("condb.php");?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Product sales report</title>
        <link rel="icon" type="image/x-icon" href="../img/logo2.png">
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">

    <?php include 'menu1.php'; ?>



            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4 mt-4">
                        
                        <div class="card mb-4">
                            <div class="card-header">
                            <div class="alert alert-primary h4 text-center" role="alert">รายงานยอดการขายสินค้า</div>
                                <div><br>
                            

                                </div>
                                <br>
                                <div><form name="form1" method="POST" action="report_sale.php">

                                <div class="row">
                                    <div class="col-sm-2">
                                    <input type="date" name="dt1" class="form-control">
                                    </div>
                                    <div class="col-sm-2">
                                    <input type="date" name="dt2" class="form-control">
                                    </div>
                                    <div class="col-1">
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
                                    </div>
                                </div>

                                </form></div>
                            </div>
                            <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>เลขที่ใบสั่งซื้อ</th>
                                <th>วันที่สั่งซื้อ</th>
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
                            echo "ยอดขายสินค้า $ddt1 ถึง $ddt2";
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
                    <button onclick="window.print()" class="btn btn-success">บันทึกยอดขาย</button>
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
<script>
function del(mypage){
    var agree=confirm('คุณต้องการยกเลิกใบสั่งศื้อสินค้าหรือไม่');
    if(agree){
        window.location=mypage;
    }
}
function del1(mypage1){
    var agree=confirm('คุณต้องการปรับสถานะชำระเเงินหรือไม่');
    if(agree){
        window.location=mypage1;
    }
}

</script>
