 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <!-- 🔥 Title Added -->
     
    <title>Water Business Admin</title>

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

// Total bottles in inventory
$stock_sql = "SELECT IFNULL(SUM(stock),0) AS total_stock FROM products";
$stock_result = mysqli_query($conn, $stock_sql);
$total_stock = mysqli_fetch_assoc($stock_result)['total_stock'];

// Total orders today
$today = date('Y-m-d');
$orders_sql = "SELECT COUNT(*) AS total_orders FROM orders WHERE DATE(created_at) = '$today'";
$orders_result = mysqli_query($conn, $orders_sql);
$total_orders = mysqli_fetch_assoc($orders_result)['total_orders'];

// Total customers
$customers_sql = "SELECT COUNT(*) AS total_customers FROM customers";
$customers_result = mysqli_query($conn, $customers_sql);
$total_customers = mysqli_fetch_assoc($customers_result)['total_customers'];
?>




<style>
/* MAIN CONTENT AREA SPACING */
.content {
    padding: 30px 40px;
}

/* Page Title + Back Button Container */
.page-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 35px;
}

/* Page Title */
.page-title h1 {
    font-size: 34px;
    font-weight: 700;
    color: #2c3e50;
    letter-spacing: 1px;
    margin: 0;
}

/* Back Button */
.back-btn {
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

.back-btn:hover {
    background: linear-gradient(135deg, #ff6347, #ff4500);
    transform: translateY(-2px);
}

/* Dashboard Cards Container */
.dashboard {
    display: flex;
    gap: 30px;
    flex-wrap: wrap;
    margin-top: 20px;
}

/* VIP Cards */
.card {
    flex: 1;
    min-width: 270px;
    padding: 28px;
    border-radius: 18px;
    background: linear-gradient(to bottom right, #ffffff, #f1f4f9);
    box-shadow: 0px 6px 25px rgba(0,0,0,0.10);
    transition: 0.3s;
    border-left: 6px solid #4a90e2;
}

.card:nth-child(2) {
    border-left: 6px solid #28a745;
}

.card:nth-child(3) {
    border-left: 6px solid #ff9800;
}

.card:hover {
    transform: translateY(-7px);
    box-shadow: 0px 15px 30px rgba(0,0,0,0.15);
}

/* Card Title */
.card h3 {
    margin: 0;
    font-size: 22px;
    font-weight: 600;
    color: #141414;
}

/* Card Number / Data */
.card p {
    margin-top: 14px;
    font-size: 32px;
    font-weight: 700;
    color: #333;
}
</style>

<body>

<div class="content">
    <!-- Page Title + Back Button -->
    <div class="page-title">
        <h1>Dashboard</h1>
        <button class="back-btn" onclick="window.location='index.php'">⬅ Back</button>
    </div>

    <div class="dashboard">
        <div class="card">
            <h3>Total Bottles in Inventory</h3>
            <p><?php echo $total_stock; ?> Bottles</p>
        </div>

        <div class="card">
            <h3>Total Orders Today</h3>
            <p><?php echo $total_orders; ?> Orders</p>
        </div>

        <div class="card">
            <h3>Total Customers</h3>
            <p><?php echo $total_customers; ?></p>
        </div>
    </div>
</div>

</body>
</html>
