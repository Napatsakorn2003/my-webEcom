<?php
session_start();

if (isset($_POST['sumTotal'])) {
    $_SESSION['cou'] = $_POST['sumTotal'];
    echo $_SESSION['cou'];
}
?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    function updateCart(sumTotal) {
        $.ajax({
            type: "POST",
            url: "update_cart.php",
            data: { sumTotal: sumTotal },
            success: function(response) {
                document.querySelector('.cart a').innerHTML ='<i class="icon-shopping-cart"></i> Cart['+ response +']';
            }
        });
    }

    // Call this function whenever sumPrice changes
    // Example:
    var sumTotal = <?= $sumTotal ?>;
    updateCart(sumTotal);
</script>

