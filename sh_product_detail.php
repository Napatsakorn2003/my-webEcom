<?php 
session_start();
include("condb.php"); // Ensure this file contains the correct connection setup using MySQLi
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRODUCT DETAIL</title>
    <link rel="icon" type="image/x-icon" href="./img/logo2.png">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            background-color: #e3e3e3;
        }
        .product-img {
            width: 100%;
            height: auto;
            object-fit: cover;
            cursor: pointer;
        }
        .product-detail {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .rounded-image {
            border-radius: 15px;
        }
        .carousel-inner img {
            max-height: 320px;
            object-fit: cover;
            margin: 0 auto;
        }
        .zoom-container {
            overflow: hidden;
            position: relative;
            width: 100%;
            height: 100%;
        }
        .zoom-img {
            transition: transform 0.3s;
            width: 100%;
        }
        .zoom-container:hover .zoom-img {
            transform: scale(2.5);
            cursor: zoom-in;
        }
    </style>
</head>
<body>
<?php include 'menu.php'; ?>

<div class="container mt-5 card shadow">
    <div class="row">
        <?php 
        $ids = $_GET['id'];
        $sql = "SELECT * FROM product, type WHERE product.type_id = type.type_id AND product.pro_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $ids);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        if ($row) {
            $image_names = explode(',', $row['image_detail']);
        ?>

        <div class="col-md-6">
            <!-- Carousel -->
            <div id="productImageCarousel" class="carousel slide mt-5 p-2 my-2" data-ride="carousel">
                <div class="carousel-inner">
                    <?php foreach ($image_names as $index => $image): ?>
                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                            <img src="img/<?= htmlspecialchars($image) ?>" class="d-block w-100 rounded-image" alt="<?= htmlspecialchars($row['pro_name']) ?>" data-toggle="modal" data-target="#imageModal-<?= htmlspecialchars($index) ?>">
                        </div>
                    <?php endforeach; ?>
                </div>
                <a class="carousel-control-prev" href="#productImageCarousel" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                </a>

                <a  class="carousel-control-next" href="#productImageCarousel" role="button" data-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                </a>
            </div>
        </div>

    

        <div class="col-md-6 product-card">
            <div class="product-detail">
                <h5 class="text"><?= htmlspecialchars($row['pro_name']) ?></h5>
                <p><?= htmlspecialchars($row['detail']) ?></p>
                <p>Brand: <b><?= htmlspecialchars($row['type_name']) ?></b>  |  Size: <b><?= htmlspecialchars($row['size']) ?></b></p>
                <h6 class="text-success">฿ <b><?= number_format($row['price']) ?></b></h6>
                <div class="form-group text-left">
                    <a class="btn btn-outline-secondary" href="show_product.php">BACK</a>
                    <!-- <a class="btn btn-outline-success" href="order.php?id=<?= htmlspecialchars($row['pro_id']) ?>">BUY</a> -->
                    <a class="btn btn-outline-success" href="order.php?id=<?= htmlspecialchars($row['pro_id']) ?>">BUY</a>

                </div>
            </div>
        </div>

        <?php 
        } else {
            echo "<p>ไม่พบข้อมูลเมนู</p>";
        }
        ?>
    </div>
</div>

<!-- Image Modals -->
<?php if ($row): ?>
    <?php foreach ($image_names as $index => $image): ?>
        <div class="modal fade" id="imageModal-<?= htmlspecialchars($index) ?>" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel-<?= htmlspecialchars($index) ?>" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="card">
                            <div class="zoom-container">
                                <img src="img/<?= htmlspecialchars($image) ?>" class="card-img-top zoom-img" alt="<?= htmlspecialchars($row['pro_name']) ?>">
                            </div>
                            <div class="card-body">
                                <!-- <h5 class="card-title"><?= htmlspecialchars($row['pro_name']) ?></h5> -->
                                <!-- <p class="card-text"><?= htmlspecialchars($row['detail']) ?></p>
                                <p class="card-text"><strong>Brand:</strong> <?= htmlspecialchars($row['type_name']) ?></p>
                                <p class="card-text"><strong>Size:</strong> <?= htmlspecialchars($row['size']) ?></p>
                                <p class="card-text text-success">฿ <strong><?= number_format($row['price']) ?></strong></p> -->
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php include 'footer.php'; ?>
<?php $conn->close(); ?>

<script>
document.querySelectorAll('.zoom-container').forEach(container => {
    const img = container.querySelector('.zoom-img');
    
    container.addEventListener('mousemove', e => {
        const rect = container.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        
        img.style.transformOrigin = `${x}px ${y}px`;
    });
});
</script>
</body>
</html>
