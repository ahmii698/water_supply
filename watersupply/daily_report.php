<?php
include "conn.php";
include "mail_config.php";

$today = date('Y-m-d');

// Fetch today orders
$q = "
SELECT o.id, c.name, o.total_amount 
FROM orders o
JOIN customers c ON o.customer_id = c.id
WHERE DATE(o.created_at)='$today'
";

$res = mysqli_query($conn, $q);

// Build HTML report
$r = "<h2>Daily Sales Report – $today</h2>";
$r .= "<table border='1' cellpadding='8'>
<tr><th>Order ID</th><th>Customer</th><th>Total</th></tr>";

while($row = mysqli_fetch_assoc($res)){
    $r .= "<tr><td>{$row['id']}</td><td>{$row['name']}</td><td>{$row['total_amount']}</td></tr>";
}

$r .= "</table>";

sendMail("xahmedmalik30@gmail.com", "Daily Report $today", $r);
?>
