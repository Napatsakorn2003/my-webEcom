<?php 
session_start();
if (!isset($_SESSION["emp_userid"])) {
    header("location:login.php");
    exit;
}

include("condb.php");
$proID = $_GET['id'];
$sql = "SELECT * FROM product WHERE pro_id = '$proID'";
$hand = mysqli_query($conn, $sql);
$row1 = mysqli_fetch_array($hand);
$ptype_id = $row1['type_id'];

// Split the image names into an array
$image_names = explode(',', $row1['image_detail']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>EDIT PRODUCT</title>
    <link rel="icon" type="image/x-icon" href="../img/logo2.png">
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        .rounded-image {
            border-radius: 15px;
        }
    </style>
</head>
<body class="sb-nav-fixed">
    <?php include 'menu1.php'; ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4 mt-4">
                <div class="card mb-4">
                    <div class="card-header">
                        แก้ไขข้อมูลสินค้า
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <form name="form1" method="post" action="update_product.php" enctype="multipart/form-data">
                                    <label>รหัสสินค้า: </label>
                                    <input type="text" name="pid" class="form-control" readonly value="<?=$row1['pro_id']?>"> <br>
                                    <label>ชื่อสินค้า: </label>
                                    <textarea class="form-control" name="pname"><?=$row1['pro_name']?></textarea> <br>
                                    <label>รายละเอียดสินค้า: </label>
                                    <textarea class="form-control" name="detail" id="detail"><?=$row1['detail']?></textarea><br>
                                    <label>ขนาด: </label>
                                    <textarea class="form-control" name="psize"><?=$row1['size']?></textarea> <br>
                                    <label>ประเภทสินค้า: </label>
                                    <select class="form-select" name="typeID">
                                        <?php 
                                        $sql = "SELECT * FROM type ORDER BY type_name";
                                        $hand = mysqli_query($conn, $sql);
                                        while ($row = mysqli_fetch_array($hand)) {
                                            $Ttype_id = $row['type_id'];
                                        ?>
                                        <option value="<?=$row['type_id']?>" <?php if ($Ttype_id == $ptype_id) {echo "selected=selected";} ?>>
                                            <?=$row['type_name']?>
                                        </option>
                                        <?php } ?>
                                    </select>
                                    <label>ราคา: </label>
                                    <input type="number" name="price" class="form-control" value="<?=$row1['price']?>"> <br>
                                    <label>จำนวน: </label>
                                    <input type="number" name="num" class="form-control" value="<?=$row1['amount']?>"> <br>

                                    <div class="form-group">
                                        <label>รูปภาพ: </label> 
                                        <!-- Hidden field to store existing image name -->
                                        <input type="hidden" name="txtimg" value="<?= htmlspecialchars($row1['image'], ENT_QUOTES, 'UTF-8'); ?>">
                                        <!-- Display existing image -->
                                        <?php if (!empty($row1['image'])) { ?>
                                            <div id="existing-image-container">
                                                <img id="existing-image" src="../img/<?= htmlspecialchars($row1['image'], ENT_QUOTES, 'UTF-8'); ?>" class="rounded-image" alt="Existing Image" style="max-width: 25%; height: auto;">
                                            </div>
                                        <?php } else { ?>
                                            <p>No image available</p>
                                        <?php } ?>
                                        <br>
                                        <!-- Input field for new image upload -->
                                        <input type="file" id="file1" name="file1" onchange="previewImage(event)">
                                        <!-- Container to display the new image preview -->
                                        <div id="image-preview-container" style="margin-top: 10px;">
                                            <img id="image-preview" src="#" alt="New Image Preview" style="max-width: 36%; height: auto; display: none;">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>รูปภาพเพิ่มเติม: </label> <br>
                                        <!-- Hidden field to store existing image names -->
                                        <input type="hidden" name="txtimg2" value="<?= htmlspecialchars($row1['image_detail'], ENT_QUOTES, 'UTF-8'); ?>">
                                        <!-- Display existing images -->
                                        <div id="existing-images-container">
                                            <?php foreach ($image_names as $image_name): ?>
                                                <img id="existing-image" src="../img/<?= htmlspecialchars($image_name, ENT_QUOTES, 'UTF-8'); ?>" class="rounded-image" alt="Existing Image" style="max-width: 25%; height: auto; margin-bottom: 10px;">
                                            <?php endforeach; ?>
                                        </div>
                                        <!-- Input field for new image uploads -->
                                        <input type="file" name="file2[]" multiple onchange="previewImages(event)">
                                        <!-- Container to display new image previews -->
                                        <div id="image-previews-container" style="margin-top: 10px;">
                                            <!-- New image previews will be displayed here -->
                                        </div>
                                    </div>

                                    <a class="btn btn-danger" href="show_product.php" role="button">ยกเลิก</a> 
                                    <button type="submit" class="btn btn-primary">ตดลง</button>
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

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var textarea = document.getElementById('detail');
        textarea.style.height = "auto";
        textarea.style.height = (textarea.scrollHeight) + "px";

        textarea.addEventListener('input', function() {
            this.style.height = "auto";
            this.style.height = (this.scrollHeight) + "px";
        });
    });

    function previewImage(event) {
        var file = event.target.files[0];
        var reader = new FileReader();
        
        reader.onload = function(e) {
            var existingImageContainer = document.getElementById('existing-image-container');
            var existingImage = document.getElementById('existing-image');
            if (existingImage) {
                existingImage.src = e.target.result;
            } else {
                var img = document.createElement('img');
                img.id = 'existing-image';
                img.src = e.target.result;
                img.className = 'rounded-image';
                img.style.maxWidth = '25%';
                img.style.height = 'auto';
                existingImageContainer.appendChild(img);
            }
        };
        
        reader.readAsDataURL(file);
    }

    function previewImages(event) {
        var imageContainer = document.getElementById('image-previews-container');
        imageContainer.innerHTML = ''; // Clear any existing previews

        Array.from(event.target.files).forEach(file => {
            var reader = new FileReader();
            reader.onload = function(e) {
                var img = document.createElement('img');
                img.src = e.target.result;
                img.style.maxWidth = '25%';
                img.style.height = 'auto';
                img.style.marginBottom = '10px';
                imageContainer.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    }
    </script>
    
</body>
</html>

<?php 
mysqli_close($conn);
?>
