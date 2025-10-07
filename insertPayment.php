<?php  
session_start();
include 'condb.php';

// รับข้อมูลจากฟอร์มและทำความสะอาด
$orderID = mysqli_real_escape_string($conn, $_POST['order_id']);
$totalprice = mysqli_real_escape_string($conn, $_POST['total_price']);


// อัพโหลดรูปภาพ
$new_image_name = "";
if (is_uploaded_file($_FILES['file1']['tmp_name'])) {
    $new_image_name = 'pay_' . uniqid() . "." . pathinfo(basename($_FILES['file1']['name']), PATHINFO_EXTENSION);
    $image_upload_path = "./img/payment/" . $new_image_name;
    if (!move_uploaded_file($_FILES['file1']['tmp_name'], $image_upload_path)) {
        $new_image_name = ""; // ตั้งค่าเป็นค่าว่างหากอัพโหลดไม่สำเร็จ
    }
}

// ตรวจสอบว่ามีข้อมูลซ้ำหรือไม่
$check_sql = "SELECT * FROM payment WHERE orderID = '$orderID'";
$result = mysqli_query($conn, $check_sql);

if (mysqli_num_rows($result) > 0) {
    // อัปเดตข้อมูลแทนการแทรกใหม่
    if ($new_image_name != "") {
        $update_sql = "UPDATE payment SET pay_money = '$totalprice', pay_image = '$new_image_name' WHERE orderID = '$orderID'";
    } else {
        $update_sql = "UPDATE payment SET pay_money = '$totalprice',WHERE orderID = '$orderID'";
    }
    $hand = mysqli_query($conn, $update_sql);

    if ($hand) {
        // อัปเดตสถานะของคำสั่งซื้อ
        $update_order_status_sql = "UPDATE tb_order SET order_status = '3' WHERE orderID = '$orderID'";
        $update_order_status_result = mysqli_query($conn, $update_order_status_sql);
        if ($update_order_status_result) {

            $_SESSION['success'] = "yes";
echo "<script>window.location='check_order.php';</script>";
} else {
    $_SESSION['error'] = "no";
    echo "<script>alert('อัปเดตสถานะคำสั่งซื้อไม่สำเร็จ'); window.location='pay_ment.php';</script>";
}
} else {
    echo "<script>alert('ไม่สามารถอัปเดตหลักฐานการชำระเงินได้'); window.location='pay_ment.php';</script>";
}

} else {
    // แทรกข้อมูลใหม่
    $sql = "INSERT INTO payment (orderID, pay_money,pay_image) 
            VALUES ('$orderID', '$totalprice','$new_image_name')";
    $hand = mysqli_query($conn, $sql);

    if ($hand) {
        // อัปเดตสถานะของคำสั่งซื้อ
        $update_order_status_sql = "UPDATE tb_order SET order_status = '3' WHERE orderID = '$orderID'";
        $update_order_status_result = mysqli_query($conn, $update_order_status_sql);
        if ($update_order_status_result) {
            
            $_SESSION['success'] = "yes";
echo "<script>window.location='check_order.php';</script>";
} else {
    $_SESSION['error'] = "no";
    echo "<script>alert('อัปเดตสถานะคำสั่งซื้อไม่สำเร็จ'); window.location='pay_ment.php';</script>";
}
} else {
    echo "<script>alert('ไม่สามารถอัปเดตหลักฐานการชำระเงินได้'); window.location='pay_ment.php';</script>";
}

}

?>