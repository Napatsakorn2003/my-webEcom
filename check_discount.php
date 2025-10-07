<?php
session_start();
include 'condb.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $discount_code = mysqli_real_escape_string($conn, $_POST['discount_code']);
    $sumPrice = floatval($_POST['sumPrice']); 

    if (!empty($discount_code)) {
        $sql = "SELECT * FROM discount_code WHERE code = '$discount_code' AND is_active = 1";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $discount_amount = $row['amount'];

            $newPrice = $sumPrice - $discount_amount;
            if ($newPrice < 0) $newPrice = 0;

            echo json_encode([
                'discount_amount' => $discount_amount,
                'new_price' => $newPrice
            ]);
        } else {
            echo json_encode([
                'discount_amount' => 0,
                'new_price' => $sumPrice
            ]);
        }
    } else {
        echo json_encode([
            'discount_amount' => 0,
            'new_price' => $sumPrice
        ]);
    }
}

mysqli_close($conn);
?>
