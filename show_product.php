<?php 
session_start();
include("condb.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALL PRODUCT</title>
    <link rel="icon" type="image/x-icon" href="./img/logo2.png">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background-color: #e1e1e1bc;
        }
        .product-card {
            transition: transform 0.2s, opacity 0.2s;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.5s forwards;
        }
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .product-img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }
        .card-text {
            color: gray;
        }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="container mt-5">
        <div class="alert alert-secondary text-center h4 mb-4" role="alert"></div>
        <div class="row mb-4 fix">
            <form class="form-inline" method="get" action="" id="brandForm">
                <label for="typeID" class="mr-2">แบรนด์สินค้า: </label>
                <select class="form-select" name="typeID" id="typeID" onchange="document.getElementById('brandForm').submit();">
                    <option value="">-- แสดงทั้งหมด --</option>
                    <?php 
                    $sql="SELECT * FROM type ORDER BY type_name";
                    $hand=mysqli_query($conn,$sql);
                    while($row=mysqli_fetch_array($hand)){
                    ?>
                    <option value="<?=$row['type_id']?>" <?php if(isset($_GET['typeID']) && $_GET['typeID'] == $row['type_id']) echo "selected"; ?>><?=$row['type_name']?></option>
                    <?php
                    }
                    ?>
                </select>
                <label for="sizeID" class="ml-4 mr-2">ไซต์รองเท้า: </label>
                <select class="form-select" name="sizeID" id="sizeID" onchange="document.getElementById('brandForm').submit();">
                    <option value="">-- แสดงทั้งหมด --</option>
                    <?php 
                    $sql="SELECT DISTINCT size FROM product ORDER BY size";
                    $hand=mysqli_query($conn,$sql);
                    while($row=mysqli_fetch_array($hand)){
                    ?>
                    <option value="<?=$row['size']?>" <?php if(isset($_GET['sizeID']) && $_GET['sizeID'] == $row['size']) echo "selected"; ?>><?=$row['size']?></option>
                    <?php
                    }
                    ?>
                </select>
            </form>
        </div>
        <div class="row">
            <?php
            $typeID = isset($_GET['typeID']) ? $_GET['typeID'] : '';
            $sizeID = isset($_GET['sizeID']) ? $_GET['sizeID'] : '';
            $sql = "SELECT * FROM product WHERE amount > 0";
            if ($typeID) {
                $sql .= " AND type_id = '$typeID'";
            }
            if ($sizeID) {
                $sql .= " AND size = '$sizeID'";
            }
            $sql .= " ORDER BY pro_id";
            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_array($result)) {
            ?>
            <div class="col-md-3 mb-4">
                <div class="card product-card shadow-sm">
                    <a href="sh_product_detail.php?id=<?= $row['pro_id'] ?>">
                        <img src="img/<?= $row['image'] ?>" alt="<?= $row['pro_name'] ?>" class="card-img-top product-img">
                    </a>
                    <div class="card-body text-left">
                        <h5 class="card-title"><?= $row['pro_name'] ?></h5>
                        <p class="card-text">สินค้าเหลือ <?= $row['amount'] ?> ชิ้น</p>
                        <h6 class="card-subtitle mb-2">฿<?= number_format($row['price']) ?></h6>
                        <a href="sh_product_detail.php?id=<?= $row['pro_id'] ?>" class="btn btn-outline-secondary">DETAIL</a>
                        <a href="order.php?id=<?= $row['pro_id'] ?>" class="btn btn-outline-success">BUY</a>
                    </div>
                </div>
            </div>
            <?php
            }
            mysqli_close($conn);
            ?>
        </div>
        <?php include 'footer.php'; ?>
        <br>
    </div>
</body>
</html>
