<?php
session_start();
include("condb.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOME</title>
    <link rel="icon" type="image/x-icon" href="./img/logo2.png">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="css/style.css">
    

    <style>
        body {
            background-color: #f8f9fa;
        }
        .product-card {
            transition: transform 0.2s;
        }
        .product-card:hover {
            transform: scale(1.05);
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
    <?php include 'header.php'; ?>

    <div class="container mt-5">
        <!-- <div class="alert alert-secondary text-center h4 mb-4" role="alert"></div> -->
        <div class="row">
            <?php
            $sql = "SELECT * FROM product WHERE amount > 0 ORDER BY pro_id LIMIT 8";
            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_array($result)) {
            ?>
            <div class="col-md-3 mb-4">
                <div class="card product-card shadow-sm">
                    <a href="sh_product_detail.php?id=<?= $row['pro_id'] ?>">
                        <img src="img/<?= $row['image'] ?>" alt="<?= $row['pro_name'] ?>" class="card-img-top product-img">
                    </a>
                    <div class="card-body text-left">
                        <h5 class="card-title text"><?= $row['pro_name'] ?></h5>
                        <p class="card-text">สินค้าเหลือ <?= $row['amount'] ?> ชิ้น</p>
                        <h6 class="card-subtitle mb-2 text">฿<?= number_format($row['price']) ?></h6>

                        <a href="sh_product_detail.php?id=<?= $row['pro_id'] ?>" class="btn btn-outline-secondary">DETAIL</a>
                        <a href="order.php?id=<?= $row['pro_id'] ?>" class="btn btn-outline-success">BUY</a>
                    </div>
                </div>
            </div>
            <?php
            }
            ?>
        </div>
        <!-- <div class="alert alert-secondary text-center h4 mb-4" role="alert"></div> -->
        <?php include 'footer.php'; ?>
    
        <br>
        <!-- <div class="alert alert-secondary text-center h4 mb-4" role="alert"></div> -->
    </div>
    <?php mysqli_close($conn); // Move this to the end ?>
</body>
</html>
