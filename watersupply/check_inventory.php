<?php
include "conn.php";
include "functions.php";

$threshold = 10;

$products = mysqli_query($conn, "SELECT id, name FROM products");

while($row = mysqli_fetch_assoc($products)){
    $stock = get_stock($conn, $row['id']);
    if($stock <= $threshold){
        send_low_stock_email($row['name'], $stock);
    }
}
?>
