<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

/* ----------------------------------------------------
    1) GET STOCK FUNCTION (NO CHANGES)
---------------------------------------------------- */
function get_stock($conn, $product_id){
    $p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(quantity),0) AS total FROM vendor_purchases WHERE product_id=$product_id"))['total'];
    $s = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(quantity),0) AS total FROM order_items WHERE product_id=$product_id"))['total'];
    $plus = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(quantity),0) AS total FROM inventory_logs WHERE product_id=$product_id AND change_type='+'"))['total'];
    $minus = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(quantity),0) AS total FROM inventory_logs WHERE product_id=$product_id AND change_type='-'"))['total'];
    $r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(quantity),0) AS total FROM bottle_returns WHERE product_id=$product_id"))['total'];

    return ($p - $s + $plus - $minus + $r);
}

/* ----------------------------------------------------
    2) LOW STOCK EMAIL (OLD FEATURE)
---------------------------------------------------- */
function send_low_stock_email($product_name, $stock){
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        // CHANGE THIS TO YOUR NEW EMAIL
        $mail->Username = 'xahmedmalik30@gmail.com';
        $mail->Password = 'lkpt epjc tjec cksd'; // <-- App password yahan

        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('xahmedmalik30@gmail.com', 'Water Supply System');
        $mail->addAddress('xahmedmalik30@gmail.com');

        $mail->isHTML(true);
        $mail->Subject = 'Low Stock Alert';
        $mail->Body = "
            <h3>Low Stock Alert!</h3>
            <p>Product: $product_name</p>
            <p>Current Stock: $stock bottles</p>
        ";

        $mail->send();
    } catch (Exception $e){
        error_log("Email error: ".$mail->ErrorInfo);
    }
}

/* ----------------------------------------------------
    3) GENERIC EMAIL FUNCTION FOR FORGOT PASSWORD
---------------------------------------------------- */
function sendMail($to, $subject, $body){
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        // CHANGE THIS TOO
        $mail->Username = 'xahmedmalik30@gmail.com';
        $mail->Password = 'lkpt epjc tjec cksd'; // <-- App password

        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('xahmedmalik30@gmail.com', 'Water Supply System');
        $mail->addAddress($to);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;

        $mail->send();
    } catch (Exception $e){
        error_log("Email error: ".$mail->ErrorInfo);
    }
}
?>
