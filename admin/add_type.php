<?php 
session_start();
if(!isset($_SESSION["emp_userid"])) {
    header("location:login.php");
    exit();
}
?>

<?php include ("condb.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>ADD TYPE</title>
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
                    เพิ่มแบรนด์สินค้า 
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <form name="form1" method="post" action="insert_type.php" enctype="multipart/form-data">

                                <label>แบรนด์สินค้า: </label>
                                <input type="text" name="tname" class="form-control" placeholder="ชื่อแบรนด์สินค้า..." required> <br>
                               
                                <a class="btn btn-danger" href="show_product.php" role="button">กลับ</a>
                                <button type="submit" class="btn btn-primary">ยืนยัน</button>
                                
                            </form>
                        </div>
                    </div>
                </div>
            </div>


            <div class="card mb-4">
                            <div class="card-header">
                            
                                จัดการแบรนด์สินค้า
                            </div>
                            <div class="card-body">
                            <table id="datatablesSimple">
                                    
                                    <thead>
                                        <tr>
                                            
                                            <th>รหัสแบรนด์สินค้า</th>
                                            <th>ชื่อแบรนด์สินค้า</th>
                                        
                                            <th>แก้ไขแบรนด์</th>
                                            <th>ลบ</th>
                                        </tr>
                                    </thead>
                                   
                                    <tbody>
                                    <?php
    $sql = "SELECT * FROM type WHERE type_id";
    $hand = mysqli_query($conn, $sql);
    while($row = mysqli_fetch_array($hand)) {
?>
        <tr>
            <td><?= $row['type_id'] ?></td>
            <td><?= $row['type_name'] ?></td>
        
            <td><a href="edit_type.php?id=<?= $row['type_id'] ?>"class="btn btn-success">แก้ไข</a></td>
            <!-- <td><a href="del_type.php?id=<?= $row['type_id'] ?>"class="btn btn-danger">ลบ</a></td> -->
            <td><a href="del_type.php?id=<?= htmlspecialchars($row['type_id']) ?>" class="btn btn-danger" onclick="deleteBr(this.href); return false;">ลบ</a></td>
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="js/scripts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
<script src="assets/demo/chart-area-demo.js"></script>
<script src="assets/demo/chart-bar-demo.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="js/datatables-simple-demo.js"></script>

<?php  
if (isset($_SESSION['success'])) { ?>
<script src="../sweetalert2/sweetalert2@11.js"></script>
<script>
Swal.fire({
  title: "เพิ่มประเภทสินค้าสำเร็จ",
  text: "Success!",
  icon: "success"
});
</script>
<?php 
unset($_SESSION['success']);
}
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
function deleteBr(url) {
    Swal.fire({
        title: "ต้องการลบแบรนด์นี้ใช่มั้ย?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Confirm"
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: url,
                method: 'GET',
                success: function(response) {
                    Swal.fire({
                        title: "ลบสำเร็จ",
                        text: "แบรนด์สินค้าถูกลบเรียบร้อย",
                        icon: "success"
                    }).then(() => {
                        window.location.reload();
                    });
                },
                error: function() {
                    Swal.fire({
                        title: "เกิดข้อผิดพลาด",
                        text: "ไม่สามารถลบแบรนด์ได้",
                        icon: "error"
                    });
                }
            });
        }
    });
}
</script>
</body>
</html>
