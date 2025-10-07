
<link rel="stylesheet" href="css/style.css">
<!-- Flaticons  -->
<link rel="stylesheet" href="fonts/flaticon/font/flaticon.css">
	<!-- Icomoon Icon Fonts-->
	<link rel="stylesheet" href="css/icomoon.css">
	<!-- Ion Icon Fonts-->
	<link rel="stylesheet" href="css/ionicons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  

<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
  <style>

    
        /* .product-card:hover {
            transform: scale(1.05);
        } */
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

    
     body, .navbar-nav .nav-link, .navbar-brand, h5, h6, b {
            font-family: 'Kanit', sans-serif;
        }
    .navbar-brand img {
        border-radius: 100%;
    }

    .navbar-nav .nav-link {
    font-size: 1.1rem; /* Adjust the font size as needed */
}


</style>
  <a class="navbar-brand" href="admin/index.php"><img src="img/logo2.png" alt="Logo" style="width:50%"></a>
 <!--<?php 
  if(isset($_SESSION["cus_firstname"])){
?><b class="nav-link">สวัดดีคุณ :<h5><?=$_SESSION["cus_firstname"]?></h5></b>
<?php } ?>-->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>


    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link " aria-current="page" href="index.php">หน้าหลัก</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="show_product.php">สินค้าทั้งหมด</a>
        </li>

        <?php 
        if(isset($_SESSION["cus_firstname"])){
?>


        <li class="nav-item">
          <a class="nav-link" href="check_order.php">ชำระเงิน</a>
        </li>
        <!-- <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          การชำระเงิน
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="pay_ment.php">ส่งหลักฐานการชำระเงิน</a></li>
            <li><a class="dropdown-item" href="check_order.php">เช็คคำสั่งซื้อสินค้า</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="cart.php">สินค้าในตะกร้า</a></li>
          </ul>
        </li> -->



        <?php } ?> 
        <!--<li class="nav-item">
          <a href="admin/index.php" class="nav-link ">admin</a>
        </li>-->
        <?php 
 if(!isset($_SESSION["cus_firstname"])){
?>
        <li class="nav-item">
          <a href="login.php" class="nav-link ">|  เข้าสู่ระบบ  </a>

        </li>
        <!-- <li class="nav-item">
<a href="register.php" class="nav-link ">สมัครสมาชิก</a>

        </li> -->
        <?php } ?>

        

        
<?php 
 if(isset($_SESSION["cus_firstname"])){
?>
        <li class="nav-item">
        
          <a href="logout.php?id=<?= htmlspecialchars($_SESSION['cus_userid']) ?>" class="nav-link ">|  ออกจากระบบ</a>
        </li>
       <!-- <li class="nav-item">
         <b class="nav-link text-left">USER:  <?=$_SESSION["cus_firstname"]?> <?=$_SESSION["cus_lastname"]?></b>
        </li>-->
<?php } ?>
      </ul>



      

      <!--<form class="d-flex">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>-->
    </div>
    <?php 
 if(isset($_SESSION["cus_firstname"])){
?>
   <h6> 
   
<b class="nav-link text-right"><a class="navbar-brand" href="profile.php?id=<?=$_SESSION["cus_userid"]?>"><img src="img/profile.png" alt="Logo" style="width:10%"></a> <?=$_SESSION["cus_firstname"]?> </b>
    <ul>
      <li class="cart nav-link text-right">
          <a href="cart.php"><i class="icon-shopping-cart"></i> Cart [<?php echo isset($_SESSION['cou']) ? $_SESSION['cou']:0;?>]</a>
      </li>
    </ul>

    <script>
        // เรียกฟังก์ชันนี้เมื่อ sumPrice เปลี่ยนแปลง
        var sumTotal = <?= $sumTotal ?>;
        updateCart(sumTotal);
    </script>


   <?php } ?>
  </div>
</nav>
