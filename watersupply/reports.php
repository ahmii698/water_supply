<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <!-- 🔥 Title Added -->
    <title>REPORTS - Water System</title>

    <!-- 🔥 Favicon Added -->
    <link rel="icon" type="image/png" href="favicon.png">
</head>
<body>

<?php 

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "sidebar.php";
include "conn.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$today = date('Y-m-d');

/* ============================================================
   0) CATEGORY-WISE STOCK (NEW)
============================================================ */
$category_stock_res = mysqli_query($conn,"SELECT name, stock FROM products ORDER BY name ASC");

/* ============================================================
   1) TODAY SALES WITH PRODUCTS
============================================================ */
$sales_sql = "
    SELECT 
        o.id,
        c.id AS cid,
        c.name AS customer,
        o.total_amount,
        GROUP_CONCAT(CONCAT(p.name, ' (', oi.quantity, ')') SEPARATOR '<br>') AS items
    FROM orders o
    JOIN customers c ON o.customer_id = c.id
    JOIN order_items oi ON oi.order_id = o.id
    JOIN products p ON oi.product_id = p.id
    WHERE (DATE(o.created_at) = '$today' OR DATE(o.delivery_date) = '$today')
    GROUP BY o.id
    ORDER BY o.id DESC
";
$sales_res = mysqli_query($conn, $sales_sql);

/* ============================================================
   2) TOTAL RETURNED (LIFETIME)
============================================================ */
$total_returns_sql = "SELECT customer_id, SUM(bottles_returned) AS returned FROM bottle_returns GROUP BY customer_id";
$total_returns_res = mysqli_query($conn, $total_returns_sql);

$return_data = [];
while($r = mysqli_fetch_assoc($total_returns_res)){
    $return_data[$r['customer_id']] = $r['returned'];
}

/* ============================================================
   3) TOTAL 19L DELIVERED (LIFETIME)
============================================================ */
$delivered_sql = "
    SELECT c.id AS cid, SUM(oi.quantity) AS delivered
    FROM orders o
    JOIN order_items oi ON oi.order_id = o.id
    JOIN products p ON p.id = oi.product_id
    JOIN customers c ON c.id = o.customer_id
    WHERE p.name = '19 Litre Bottle'
    GROUP BY c.id
";
$delivered_res = mysqli_query($conn, $delivered_sql);

$delivered_19 = [];
while($d = mysqli_fetch_assoc($delivered_res)){
    $delivered_19[$d['cid']] = $d['delivered'];
}

/* ============================================================
   4) SUMMARY NUMBERS
============================================================ */
$total_19_delivered = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT SUM(oi.quantity) AS qty
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    JOIN products p ON p.id = oi.product_id
    WHERE (DATE(o.created_at) = '$today' OR DATE(o.delivery_date) = '$today')
      AND p.name = '19 Litre Bottle'
"))['qty'] ?? 0;

$total_19_returned_today = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT SUM(bottles_returned) AS returned
    FROM bottle_returns
    WHERE DATE(returned_at) = '$today'
"))['returned'] ?? 0;

$total_19_delivered_all = array_sum($delivered_19);
$total_19_returned_all = array_sum($return_data);

$pending_19 = $total_19_delivered_all - $total_19_returned_all;

/* ============================================================
   5) STOCK + LOW STOCK
============================================================ */
$stock_total = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT SUM(stock) AS total_stock FROM products
"))['total_stock'] ?? 0;

$low_stock_res = mysqli_query($conn,"SELECT name, stock FROM products WHERE stock < minimum_stock");

/* ============================================================
   6) TODAY DELIVERIES
============================================================ */
$deliveries_sql = "
    SELECT 
        o.id AS order_id,
        c.name AS customer,
        c.phone,
        c.address,
        o.total_amount,
        o.payment_status,
        o.pending_amount,
        o.delivery_date,
        d.status AS delivery_status,
        GROUP_CONCAT(CONCAT(p.name, ' × ', oi.quantity) SEPARATOR '<br>') AS items
    FROM orders o
    JOIN customers c ON o.customer_id = c.id
    JOIN order_items oi ON oi.order_id = o.id
    JOIN products p ON oi.product_id = p.id
    LEFT JOIN deliveries d ON d.order_id = o.id
    WHERE DATE(o.delivery_date) = '$today'
    GROUP BY o.id
    ORDER BY o.delivery_date ASC, o.id DESC
";
$deliveries_res = mysqli_query($conn, $deliveries_sql);

/* ============================================================
   7) FULL TODAY REPORT
============================================================ */
$full_sql = "
    SELECT 
        o.id AS order_id,
        c.name AS customer,
        c.phone,
        c.address,
        o.total_amount,
        o.payment_status,
        o.pending_amount,
        o.created_at,
        o.delivery_date,
        d.status AS delivery_status,
        GROUP_CONCAT(CONCAT(p.name, ' (', oi.quantity, ')') SEPARATOR '<br>') AS items
    FROM orders o
    JOIN customers c ON o.customer_id = c.id
    JOIN order_items oi ON oi.order_id = o.id
    JOIN products p ON oi.product_id = p.id
    LEFT JOIN deliveries d ON d.order_id = o.id
    WHERE (DATE(o.created_at) = '$today' OR DATE(o.delivery_date) = '$today')
    GROUP BY o.id
    ORDER BY o.id DESC
";
$full_res = mysqli_query($conn, $full_sql);

/* ============================================================
   8) BUILD REPORT HTML
============================================================ */
$report = "<h2>Daily Water Supply Report ($today)</h2>";

$report .= "
<h3>🔵 Today's Summary</h3>
<table border='1' cellpadding='10' style='border-collapse:collapse;width:100%'>
<tr><th>Total 19L Delivered (Lifetime)</th><td>$total_19_delivered_all</td></tr>
<tr><th>Total 19L Returned (Lifetime)</th><td>$total_19_returned_all</td></tr>
<tr><th>Pending 19L Bottles</th><td><b>$pending_19</b></td></tr>
<tr><th>Total Rolling Stock</th><td><b>$stock_total Bottles</b></td></tr>
</table><br>
";

$report .= "
<h3>📦 Category-wise Stock</h3>
<table border='1' cellpadding='8' style='border-collapse:collapse;width:100%'>
<tr><th>Product</th><th>Stock</th></tr>
";

while($cat = mysqli_fetch_assoc($category_stock_res)){
    $report .= "<tr>
        <td>{$cat['name']}</td>
        <td><b>{$cat['stock']}</b></td>
    </tr>";
}

$report .= "</table><br>";

$report .= "
<h3>🔴 Low Stock Alerts</h3>
<table border='1' cellpadding='8' style='border-collapse:collapse;width:100%'>
<tr><th>Product</th><th>Stock</th></tr>";

while($ls = mysqli_fetch_assoc($low_stock_res)){
    $report .= "<tr><td>{$ls['name']}</td><td>{$ls['stock']}</td></tr>";
}

$report .= "</table><br>";

$report .= "
<h3>🛒 Today's Sales (Products + Bottle Return)</h3>
<table border='1' cellpadding='8' style='border-collapse:collapse;width:100%'>
<tr>
    <th>Order ID</th>
    <th>Customer</th>
    <th>Products (Qty)</th>
    <th>Total Returned</th>
    <th>Total Delivered</th>
    <th>Pending Bottles</th>
    <th>Total Amount</th>
</tr>
";

while($row = mysqli_fetch_assoc($sales_res)){
    $cid = $row['cid'];
    $total_del = $delivered_19[$cid] ?? 0;
    $total_ret = $return_data[$cid] ?? 0;
    $pend = $total_del - $total_ret;

    $report .= "
    <tr>
        <td>{$row['id']}</td>
        <td>{$row['customer']}</td>
        <td>{$row['items']}</td>
        <td>$total_ret</td>
        <td>$total_del</td>
        <td><b>$pend</b></td>
        <td>{$row['total_amount']}</td>
    </tr>";
}

$report .= "</table><br>";

$report .= "
<h3>🚚 Today's Deliveries</h3>
<table border='1' cellpadding='8' style='border-collapse:collapse;width:100%'>
<tr>
    <th>Order ID</th>
    <th>Customer</th>
    <th>Phone</th>
    <th>Address</th>
    <th>Products</th>
    <th>Amount To Collect</th>
    <th>Payment Status</th>
    <th>Delivery Status</th>
    <th>Delivery Date</th>
</tr>
";

while($d = mysqli_fetch_assoc($deliveries_res)){
    if($d['payment_status'] == "Paid"){
        $amount_collect = 0;
    }
    else if($d['pending_amount'] > 0){
        $amount_collect = $d['pending_amount'];
    }
    else {
        $amount_collect = $d['total_amount'];
    }

    $delivery_status = $d['delivery_status'] ?? "Pending";
    $items_html = $d['items'] ?? '';

    $report .= "
    <tr>
        <td>{$d['order_id']}</td>
        <td>{$d['customer']}</td>
        <td>{$d['phone']}</td>
        <td>{$d['address']}</td>
        <td>{$items_html}</td>
        <td><b>$amount_collect</b></td>
        <td>{$d['payment_status']}</td>
        <td>$delivery_status</td>
        <td>{$d['delivery_date']}</td>
    </tr>
    ";
}

$report .= "</table><br>";

$report .= "
<h3>📌 Complete Today Full Report (Orders + Delivery + Payments)</h3>
<table border='1' cellpadding='10' style='border-collapse:collapse;width:100%;font-size:14px;'>
<tr style='background:#f3f3f3;'>
    <th>Order ID</th>
    <th>Customer</th>
    <th>Phone</th>
    <th>Address</th>
    <th>Products (Qty)</th>
    <th>Total Amount</th>
    <th>Payment</th>
    <th>Pending Amount</th>
    <th>Delivery Status</th>
    <th>Order Time</th>
    <th>Delivery Date</th>
</tr>
";

while($r = mysqli_fetch_assoc($full_res)){
    $delivery_status = $r['delivery_status'] ?: "Pending";
    $pay_color = ($r['payment_status'] == "Paid") ? "green" : "red";

    if($r['payment_status'] == "Paid"){
        $amount_collect = 0;
    }
    else if($r['pending_amount'] > 0){
        $amount_collect = $r['pending_amount'];
    } else {
        $amount_collect = $r['total_amount'];
    }

    $items_html = $r['items'] ?? '';

    $report .= "
    <tr>
        <td>{$r['order_id']}</td>
        <td>{$r['customer']}</td>
        <td>{$r['phone']}</td>
        <td>{$r['address']}</td>
        <td>{$items_html}</td>
        <td><b>{$r['total_amount']}</b></td>
        <td style='color:$pay_color;'><b>{$r['payment_status']}</b></td>
        <td><b>$amount_collect</b></td>
        <td>$delivery_status</td>
        <td>{$r['created_at']}</td>
        <td>{$r['delivery_date']}</td>
    </tr>
    ";
}

$report .= "</table><br>";

/* SEND EMAIL */
if(isset($_GET['send'])){
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'xahmedmalik30@gmail.com';
        $mail->Password = 'lkpt epjc tjec cksd';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('xahmedmalik30@gmail.com', 'Water Supply System');
        $mail->addAddress('xahmedmalik30@gmail.com');

        $mail->isHTML(true);
        $mail->Subject = "Daily Report - $today";
        $mail->Body = $report;

        $mail->send();
        echo "<script>alert('Email Sent Successfully!'); window.location='reports.php';</script>";
    } catch (Exception $e) {
        echo "<p>Error: ".$mail->ErrorInfo."</p>";
    }
}
?>

<style>
/* Page Title + Back Button Container */
.page-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.page-title h1 {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-size: 32px;
    color: #2c3e50;
    margin: 0;
}

/* Back Button */
#backBtn {
    padding: 8px 20px;
    background: linear-gradient(135deg, #ff7f50, #ff6347);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-weight: bold;
    cursor: pointer;
    box-shadow: 0 5px 15px rgba(255,99,71,0.4);
    transition: 0.3s;
}

#backBtn:hover {
    background: linear-gradient(135deg, #ff6347, #ff4500);
    transform: translateY(-2px);
}

/* Send Email Button */
#sendEmailBtn {
    padding: 10px 20px;
    background: green;
    color: white;
    border: none;
    cursor: pointer;
    border-radius: 8px;
    font-weight: bold;
    transition: 0.3s;
}

#sendEmailBtn:hover {
    background: darkgreen;
}
</style>

<div class="content">
    <div class="page-title">
        <h1>Daily Report</h1>
        <button id="backBtn" onclick="window.location='dashboard.php'">⬅ Back</button>
    </div>

    <?php echo $report; ?>

    <br><br>
    <a href="reports.php?send=1">
        <button id="sendEmailBtn">Send Email Now</button>
    </a>
</div>
</body>
</html>
