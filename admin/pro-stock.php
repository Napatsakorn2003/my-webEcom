<?php session_start();
include 'condb.php';
if(!isset($_SESSION["emp_userid"]))
{
$show=header("location:login.php");
}


?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Increase stock</title>
        <link rel="icon" type="image/x-icon" href="../img/logo2.png">
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>

<style>
body, .navbar-nav .nav-link, .navbar-brand, h1, h6 {
    font-family: 'Kanit', sans-serif;
}

.card {
    border-radius: 12px;
    box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}

table img {
    border-radius: 8px;
    object-fit: cover;
}

.table-hover tbody tr:nth-child(even) {
    background-color: #f8f9fa;
}

.table-hover tbody tr:hover {
    background-color: #e9ecef;
    transition: 0.3s;
}

.btn-success {
    border-radius: 8px;
    transition: all 0.3s ease;
}
.btn-success:hover {
    background-color: #198754;
    color: #fff;
}

@media (max-width: 768px) {
    table img {
        width: 80px;
        height: 80px;
    }
    .btn {
        width: 100%;
        margin-bottom: 8px;
    }
}
</style>


    <body class="sb-nav-fixed">

    <?php include 'menu1.php'; ?>



            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">เพิ่มสต็อก</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">เพิ่ม สต็อก</li>
                        </ol>
                        
                    
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                สต็อกสินค้าที่เหลือน้อย
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                            <th>รูปภาพ</th>
                                            <th>รหัสสินค้า</th>
                                            <th>ชื่อสินค้า</th>
                                            <!-- <th>รายละเอียด</th> -->
                                            <th>แบรนด์สินค้า</th>
                                            <th>ราคา</th>
                                            <th>จำนวนคงเหลือ</th>
                                            <th>เพิ่มสินค้า</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>pro_id</th>
                                            <th>pro_name</th>
                                            <!-- <th>detail</th> -->
                                            <th>type_name</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                    <?php
    $sql = "SELECT * FROM product p, type t WHERE p.type_id = t.type_id and amount <= 10";
    $hand = mysqli_query($conn, $sql);
    while($row = mysqli_fetch_array($hand)) {
?>
        <tr>
            <td><img src="../img/<?=$row['image']?>" width="100" height="100"></td>
            <td><?= $row['pro_id'] ?></td>
            <td><?= $row['pro_name'] ?></td>
            <!-- <td><?= $row['detail'] ?></td> -->
            <td><?= $row['type_name'] ?></td>
            <td><?= $row['price'] ?></td>
            <td><?= $row['amount'] ?></td>
            <td><a href="addStock.php?id=<?= $row['pro_id'] ?>"class="btn btn-success">เพิ่ม</a></td>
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

        <?php  
if (isset($_SESSION['upsuccess'])) { ?>
<script src="../sweetalert2/sweetalert2@11.js"></script>
<script>
Swal.fire({
  title: "เพิ่มสต็อกสินค้าสำเร็จ",
  text: "Success!",
  icon: "success"
});
</script>
<?php 
unset($_SESSION['upsuccess']);
}
?>

    </body>
</html>
