<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Add Order - Water Business</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Your CSS -->
  <link href="assets/css/style.css" rel="stylesheet">

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="favicon.png">

  <style>
    /* BACK BUTTON STYLE */
    .page-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .page-title h2 {
        font-size: 28px;
        font-weight: 700;
        margin: 0;
    }

    .back-btn {
        padding: 8px 18px;
        background: linear-gradient(135deg, #ff7f50, #ff6347);
        color: white;
        border-radius: 10px;
        border: none;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
        box-shadow: 0 5px 15px rgba(255,99,71,0.4);
    }

    .back-btn:hover {
        background: linear-gradient(135deg, #ff6347, #ff4500);
        transform: translateY(-2px);
    }

    /* --- Center Form Container --- */
    .order-container {
        width: 70%;
        margin: auto;
        padding: 25px;
        background: #ffffff;
        border-radius: 14px;
        box-shadow: 0px 6px 20px rgba(0,0,0,0.10);
    }

    .order-container input, 
    .order-container select {
        width: 100%;
        padding: 10px;
        margin: 6px 0 15px 0;
        border-radius: 8px;
        border: 1px solid #bbb;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
        margin-top: 15px;
    }

    .product-card {
        border: 1px solid #e3e3e3;
        padding: 12px;
        border-radius: 10px;
        background: #fafafa;
        box-shadow: 0px 3px 10px rgba(0,0,0,0.05);
    }

    button[name="add_order"] {
        width: 100%;
        padding: 12px;
        background: #007bff;
        border-radius: 8px;
        border: none;
        color: white;
        font-size: 18px;
        cursor: pointer;
    }

    button[name="add_order"]:hover {
        background: #0056b3;
    }
  </style>
</head>


<?php 

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "sidebar.php";
include "conn.php";
include "function.php";   // For sending email


if(isset($_POST['add_order'])){

    if(!isset($_POST['products'])){
        echo "<script>alert('Please select at least one product'); window.history.back();</script>";
        exit;
    }

    $customer_id = $_POST['customer_id'];
    $payment_method = "Cash"; 
    $payment_status = $_POST['payment_status'];
    $delivery_date = $_POST['delivery_date'];

    $today = date('Y-m-d');
    if($delivery_date < $today){
        echo "<script>alert('Past date is not allowed!'); window.history.back();</script>";
        exit;
    }

    $products = $_POST['products'];
    $qty = $_POST['qty'];
    $price_input = $_POST['price'];

    $total_amount = 0;
    foreach($products as $pid){
        $total_amount += $price_input[$pid] * $qty[$pid];
    }

    $pending_amount = 0;
    if ($payment_status == "Pending") {
        if ($_POST['pending_type'] == "full") {
            $pending_amount = $total_amount;
        } 
        else if ($_POST['pending_type'] == "partial") {
            $pending_amount = $_POST['pending_amount'];
            if ($pending_amount > $total_amount) {
                echo "<script>alert('Pending amount cannot be more than total!'); window.history.back();</script>";
                exit;
            }
        }
    }

    $sql_order = "INSERT INTO orders 
    (customer_id, total_amount, payment_method, payment_status, pending_amount, created_at, delivery_date)
    VALUES 
    ('$customer_id', '$total_amount', '$payment_method', '$payment_status', '$pending_amount', NOW(), '$delivery_date')";
    mysqli_query($conn, $sql_order);
    $order_id = mysqli_insert_id($conn);

    foreach($products as $pid){
        $quantity = $qty[$pid];
        $price_now = $price_input[$pid];
        $subtotal = $price_now * $quantity;

        mysqli_query($conn, "
            INSERT INTO order_items (order_id, product_id, quantity, price, subtotal)
            VALUES ('$order_id', '$pid', '$quantity', '$price_now', '$subtotal')
        ");

        mysqli_query($conn, "UPDATE products SET stock = stock - $quantity WHERE id = $pid");

        $p = mysqli_fetch_assoc(mysqli_query($conn, 
            "SELECT name, stock, minimum_stock FROM products WHERE id=$pid"
        ));

        if ($p['stock'] <= $p['minimum_stock']) {
            send_low_stock_email($p['name'], $p['stock']);
        }
    }

    echo "<script>alert('Order added successfully'); window.location='orders.php';</script>";
}
?>

<body>

<div class="content">

    <!-- 🔥 BACK BUTTON + TITLE -->
    <div class="page-title">
        <h2>Add New Order</h2>
        <button class="back-btn" onclick="window.location='orders.php'">⬅ Back</button>
    </div>

    <div class="order-container">

        <form method="POST">

            <label><b>Select Customer</b></label>
            <select name="customer_id" required>
                <option value="">Select Customer</option>
                <?php
                $cust_res = mysqli_query($conn, "SELECT id, name FROM customers ORDER BY name ASC");
                while($cust = mysqli_fetch_assoc($cust_res)){
                    echo "<option value='{$cust['id']}'>{$cust['name']}</option>";
                }
                ?>
            </select>

            <label><b>Select Products</b></label>

            <div class="product-grid">
            <?php
            $prod_res = mysqli_query($conn, "SELECT id, name, stock, minimum_stock FROM products ORDER BY name ASC");
            while($prod = mysqli_fetch_assoc($prod_res)){
                echo "
                <div class='product-card'>
                    <input type='checkbox' name='products[{$prod['id']}]' value='{$prod['id']}'> 
                    <b>{$prod['name']}</b>
                    <br>
                    Stock: <b>{$prod['stock']}</b> | Min: <b>{$prod['minimum_stock']}</b>
                    <br><br>
                    Price: <input type='number' name='price[{$prod['id']}]' placeholder='Enter Price' min='1'>
                    Qty: <input type='number' name='qty[{$prod['id']}]' value='1' min='1'>
                </div>";
            }
            ?>
            </div>

            <br>

            <label><b>Payment Status</b></label>
            <select name="payment_status" id="payment_status" required>
                <option value="Paid">Paid</option>
                <option value="Pending">Pending</option>
            </select>

            <div id="pending_box" style="display:none; border:1px solid #ccc; padding:10px; border-radius:8px;">
                <label><b>Pending Type</b></label><br>
                <input type="radio" name="pending_type" value="full" checked> Full Pending<br>
                <input type="radio" name="pending_type" value="partial"> Partial Amount<br>
                <input type="number" id="pending_amount" name="pending_amount" placeholder="Enter amount" min="1">
            </div>

            <script>
            document.getElementById('payment_status').addEventListener('change', function(){
                document.getElementById('pending_box').style.display = 
                    (this.value === 'Pending') ? 'block' : 'none';
            });
            </script>

            <label><b>Delivery Date</b></label>
            <input type="date" name="delivery_date" min="<?php echo date('Y-m-d'); ?>" required>

            <button type="submit" name="add_order">Add Order</button>
        </form>
    </div>
</div>

</body>
</html>
