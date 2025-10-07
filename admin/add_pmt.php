<?php include ("condb.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>ADD Promotion</title>
    <link rel="icon" type="image/x-icon" href="../img/logo2.png">
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<style>
/* ปรับฟอร์มอัปโหลด */
input.form-control, input[type="file"] {
    border-radius: 8px;
    padding: 8px 12px;
    margin-bottom: 10px;
}
label {
    font-weight: 500;
    margin-top: 10px;
    display: block;
}
button.btn-primary {
    border-radius: 8px;
    padding: 8px 18px;
    font-weight: 500;
    transition: all 0.3s ease;
}
button.btn-primary:hover {
    background-color: #0d6efd;
    color: #fff;
}

/* preview รูป */
#file1-preview {
    border-radius: 8px;
    box-shadow: 0 3px 6px rgba(0,0,0,0.15);
    margin-bottom: 10px;
}

/* ตารางรูปภาพ */
#datatablesSimple {
    width: 100%;
    border-collapse: collapse;
}
#datatablesSimple th, #datatablesSimple td {
    text-align: center;
    vertical-align: middle;
    padding: 12px 8px;
}
#datatablesSimple tbody tr:nth-child(even) {
    background-color: #f8f9fa;
}
#datatablesSimple tbody tr:hover {
    background-color: #e9ecef;
    transition: 0.3s;
}

/* รูปภาพในตาราง */
.product-img {
    width: 200px;
    height: 120px;
    object-fit: cover;
    border-radius: 12px;
    box-shadow: 0 3px 6px rgba(0,0,0,0.15);
    transition: transform 0.3s, box-shadow 0.3s;
}
.product-img:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 12px rgba(0,0,0,0.2);
}

/* ปุ่มลบ */
.btn-danger {
    border-radius: 6px;
    padding: 6px 14px;
    font-size: 14px;
    transition: all 0.3s ease;
}
.btn-danger:hover {
    background-color: #dc3545;
}

/* Card header */
.card-header {
    font-weight: 600;
    font-size: 18px;
    background-color: #f1f3f5;
    border-bottom: 1px solid #dee2e6;
}

/* Responsive */
@media (max-width: 768px) {
    .product-img {
        width: 150px;
        height: 90px;
    }
    #datatablesSimple th, #datatablesSimple td {
        padding: 8px 4px;
    }
    button {
        width: 100%;
        margin-bottom: 8px;
    }
}
</style>


<body class="sb-nav-fixed">

<?php include 'menu1.php'; ?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4 mt-4">
            <div class="card mb-4">
                <div class="card-header">
                    เพิ่มรูปสไลด์ 
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <form name="form1" method="post" action="insert_pmt.php" enctype="multipart/form-data">

                                <label>รายละเอียด: </label>
                                <input type="text" name="name_tmp" class="form-control" placeholder="รายละเอียดที่ต้องการโชว์ในสไลด์..."> <br>

                                <label>รูปภาพ: </label>
                                <input type="file" name="file1" id="file1" required> <br> <br>
                                <img id="file1-preview" src="#" alt="Image Preview" style="display:none; max-width: 100px; max-height: 100px;" /> <br>

                                <!-- <a class="btn btn-danger" href="show_product.php" role="button">กลับ</a> -->
                                <button type="submit" class="btn btn-primary">ตกลง</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-header">
                จัดการรูปภาพ
            </div>
            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>รูปภาพ</th>
                            <th>รหัสรูปภาพ</th>
                            <th>รายละเอียด</th>
                            <!-- <th>แก้ไขสินค้า</th> -->
                            <th>ลบ</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $sql = "SELECT * FROM img_promotion";
                    $hand = mysqli_query($conn, $sql);
                    while($row = mysqli_fetch_array($hand)) {
                    ?>
                        <tr>
                            <td><img src="../img/<?=$row['pmt_img']?>" class="product-img mt-5 p-2 my-2 rounded-image" width="400" height="220"></td>
                            <td><?= htmlspecialchars($row['id_pmt']) ?></td>
                            <td><?= htmlspecialchars($row['name_tmp']) ?></td>

                            <!-- <td><a href="edit_product.php?id=<?= htmlspecialchars($row['id_pmt']) ?>" class="btn btn-success">แก้ไข</a></td> -->
                            <td><a href="javascript:void(0);" onclick="deleteProduct('<?= $row['id_pmt'] ?>');" class="btn btn-danger">ลบ</a></td>
                        </tr>
                    <?php
                    }
                    mysqli_close($conn);
                    ?>
                    </tbody>
                </table>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.7/dist/sweetalert2.all.min.js"></script>

<?php  
if (isset($_SESSION['success'])) { ?>
    <script src="../sweetalert2/sweetalert2@11.js"></script>
    <script>
    Swal.fire({
        title: "เพิ่มรูปสำเร็จ",
        text: "Success!",
        icon: "success"
    });
    </script>
    <?php 
    unset($_SESSION['success']);
}

if (isset($_SESSION['delete'])) { ?>
    <script src="../sweetalert2/sweetalert2@11.js"></script>
    <script>
    Swal.fire({
        title: "ลบสำเร็จ",
        text: "Success!",
        icon: "success"
    });
    </script>
    <?php 
    unset($_SESSION['delete']);
}

if (isset($_SESSION['delete_error'])) { ?>
    <script src="../sweetalert2/sweetalert2@11.js"></script>
    <script>
    Swal.fire({
        title: "เกิดข้อผิดพลาดในการลบสินค้า",
        text: "Error!",
        icon: "error"
    });
    </script>
    <?php 
    unset($_SESSION['delete_error']);
}
?>

<script>
document.getElementById('file1').addEventListener('change', function(){
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('file1-preview').setAttribute('src', e.target.result);
            document.getElementById('file1-preview').style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
});

function deleteProduct(id) {
    Swal.fire({
        title: 'ต้องการลบรูปนี้ใช่มั้ย?',
        text: "คุณจะไม่สามารถกู้คืนได้!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Confirm'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "del_pmt.php?id=" + id;
        }
    });
}
</script>
</body>
</html>
