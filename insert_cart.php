<?php 
session_start();
include 'condb.php';

if (!isset($_SESSION["cus_userid"])) {
    header("location:login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $cusName = $_POST['cus_name'];
    $cusAddress = $_POST['cus_add'];
    $cusTel = $_POST['cus_tel'];
    $cusID = $_SESSION["cus_userid"];
    $sumPrice = $_SESSION["sum_price"];
    $discountCode = $_POST['discount_code'] ?? '';
    $discountID = null;

    // ตรวจสอบส่วนลด
    if (!empty($discountCode)) {
        $sql = "SELECT discount_id, discount_type, discount_value 
                FROM discount_code 
                WHERE discount_code = '$discountCode' 
                AND is_active = TRUE 
                AND NOW() BETWEEN start_date AND end_date";
        $result = mysqli_query($conn, $sql);
        if ($row = mysqli_fetch_assoc($result)) {
            $discountID = $row['discount_id'];
            $discountType = $row['discount_type'];
            $discountValue = $row['discount_value'];

            if ($discountType == 'Percentage') {
                $finalPrice = $sumPrice * (1 - $discountValue / 100);
            } elseif ($discountType == 'Fixed') {
                $finalPrice = $sumPrice - $discountValue;
            }

            $_SESSION['final_price'] = $finalPrice;
            $_SESSION['discount_code'] = $discountCode;
        } else {
            $_SESSION['error'] = "โค้ดส่วนลดไม่ถูกต้องหรือหมดอายุแล้ว";
            header("Location: cart.php");
            exit();
        }
    } else {
        $finalPrice = $sumPrice;
    }

    // แทรกข้อมูลคำสั่งซื้อ
    if (!empty($discountID)) {
        $sql = "INSERT INTO tb_order (cus_id, cus_name, address, telephone, total_price, order_status, discount_id)
                VALUES ('$cusID', '$cusName', '$cusAddress', '$cusTel', '$finalPrice', '1', '$discountID')";
    } else {
        $sql = "INSERT INTO tb_order (cus_id, cus_name, address, telephone, total_price, order_status)
                VALUES ('$cusID', '$cusName', '$cusAddress', '$cusTel', '$finalPrice', '1')";
    }

    if (mysqli_query($conn, $sql)) {
        $orderID = mysqli_insert_id($conn);
        $_SESSION["order_id"] = $orderID;

        // แทรกรายละเอียดคำสั่งซื้อ
        for ($i = 0; $i <= (int)$_SESSION["intLine"]; $i++) {
            if (!empty($_SESSION["strProductID"][$i])) {
                $productID = $_SESSION["strProductID"][$i];
                $quantity = $_SESSION["strQty"][$i];

                $sql1 = "SELECT price FROM product WHERE pro_id = '$productID'";
                $result1 = mysqli_query($conn, $sql1);
                $row1 = mysqli_fetch_array($result1);
                $price = $row1['price'];
                $total = $quantity * $price;

                $sql2 = "INSERT INTO order_detail (orderID, pro_id, orderPrice, orderQty, Total)
                         VALUES ('$orderID', '$productID', '$price', '$quantity', '$total')";
                mysqli_query($conn, $sql2);

                // อัปเดตสต็อกสินค้า
                $sql3 = "UPDATE product SET amount = amount - '$quantity' WHERE pro_id = '$productID'";
                mysqli_query($conn, $sql3);
            }
        }

        //--------------------------------------
        // ✅ LINE Messaging API
        //--------------------------------------
        $access_token = "HqS3M9o/CRyImjYcKahl/GrDQjKj/8r+kncCK4ObU2zhzNHhAHmzKfHuI/cDS2nzMQhoz22gt5i0tY2kk/ezhuTrwJh2U1/1aGZz1I8K64pliryzwmXPExdXGD4RvgMkRmBrQFNL2o/E3zsek62TOwdB04t89/1O/w1cDnyilFU="; 
        $userId = "Ce358d70807574f5752db3d66170d76a1"; // 👈 ใส่ userId จริงของผู้รับ (ไม่ใช่ Channel ID)

        $date = date("d/m/Y");
        $sMessage  = "📦 แจ้งเตือนคำสั่งซื้อใหม่\n";
        $sMessage .= "วันที่: " . $date . "\n";
        $sMessage .= "เลขที่ใบสั่งซื้อ: " . $_SESSION["order_id"] . "\n";
        $sMessage .= "ชื่อลูกค้า: " . $cusName . "\n";
        $sMessage .= "เบอร์โทรศัพท์: " . $cusTel . "\n";
        $sMessage .= "ดูรายละเอียด: http://localhost/webdb/admin/report_order_detail_line.php?order_id=" . $_SESSION["order_id"];

        $data = [
            'to' => $userId,
            'messages' => [[
                'type' => 'text',
                'text' => $sMessage
            ]]
        ];

        $ch = curl_init('https://api.line.me/v2/bot/message/push');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $access_token
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        $result = curl_exec($ch);
        curl_close($ch);

        //--------------------------------------
        // ✅ จัดการหลังส่งข้อความ
        //--------------------------------------
        unset($_SESSION["intLine"], $_SESSION["strProductID"], $_SESSION["strQty"], $_SESSION["sum_price"]);

        $resultData = json_decode($result, true);
        if ($resultData && empty($resultData['message'])) {
            $_SESSION['success'] = "yes";
            header("Location: print_order.php");
        } else {
            $_SESSION['error'] = "❌ ไม่สามารถส่งการแจ้งเตือนได้";
            header("Location: cart.php");
        }

        mysqli_close($conn);
        exit();
    } else {
        $_SESSION['error'] = "ไม่สามารถแทรกคำสั่งซื้อได้";
        header("Location: cart.php");
        exit();
    }
}
?>
