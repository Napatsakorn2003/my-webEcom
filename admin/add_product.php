<?php include ("condb.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>ADD PRODUCT</title>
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
                    เพิ่มข้อมูลสินค้า 
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <form name="form1" method="post" action="insert_product.php" enctype="multipart/form-data">

                                <label>ชื่อสินค้า: </label>
                                <input type="text" name="pname" class="form-control" placeholder="ชื่อสินค้า..." required> <br>
                                <label>รายละเอียดสินค้า: </label>
                                <textarea class="form-control" name="detail" placeholder="รายละเอียดสินค้า..."></textarea> <br>
                                <label>ขนาด: </label>
                                <input type="text" name="psize" class="form-control" placeholder="ไซส์รองเท้า..." required> <br>
                                <label>ประเภทสินค้า: </label>
                                <select class="form-select" name="typeID">
                                    <?php 
                                    $sql="SELECT * FROM type ORDER BY type_name";
                                    $hand=mysqli_query($conn,$sql);
                                    while($row=mysqli_fetch_array($hand)){
                                    ?>
                                    <option value="<?=$row['type_id']?>"><?=$row['type_name']?></option>
                                    <?php
                                    }
                                    mysqli_close($conn);
                                    ?>
                                </select>
                                <label>ราคา: </label>
                                <input type="number" name="price" class="form-control" placeholder="ราคาสินค้า..." required> <br>
                                <label>จำนวน: </label>
                                <input type="number" name="num" class="form-control" placeholder="จำนวนสินค้า..." required> <br>
                                <label>รูปภาพ: </label>
                                <input type="file" name="file1" id="file1" required> <br> <br>
                                <img id="file1-preview" src="#" alt="Image Preview" style="display:none; max-width: 100px; max-height: 100px;" /> <br>
                                <label>รูปภาพเพิ่มเติม: </label>
                                <input type="file" name="file2[]" id="file2" multiple required> <br> <br>
                                <div id="file2-preview"></div> <br>
                                
                                <a class="btn btn-danger" href="show_product.php" role="button">กลับ</a>
                                <button type="submit" class="btn btn-primary">ตกลง</button>
                            </form>
                        </div>
                    </div>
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
            title: "เพิ่มสินค้าสำเร็จ",
            text: "Success!",
            icon: "success"
            });
            </script>
            <?php 
            unset($_SESSION['success']);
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

            document.getElementById('file2').addEventListener('change', function(){
                const files = this.files;
                document.getElementById('file2-preview').innerHTML = '';
                Array.from(files).forEach(file => {
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const img = document.createElement('img');
                            img.setAttribute('src', e.target.result);
                            img.style.maxWidth = '100px';
                            img.style.maxHeight = '100px';
                            img.style.marginRight = '10px';
                            document.getElementById('file2-preview').appendChild(img);
                        }
                        reader.readAsDataURL(file);
                    }
                });
            });
            </script>
</body>
</html>
