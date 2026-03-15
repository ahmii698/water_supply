<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <!-- 🔥 Title Added -->
    <title>ORDERS - Water System</title>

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

// Update payment status
if (isset($_GET['update_payment'])) {
    $oid = $_GET['update_payment'];

    $status_res = mysqli_query($conn, "SELECT payment_status FROM orders WHERE id='$oid'");
    $current_status = mysqli_fetch_assoc($status_res)['payment_status'];

    $new_status = ($current_status == 'Pending') ? 'Paid' : 'Pending';
    $pending_amount = ($new_status == 'Paid') ? 0 : mysqli_fetch_assoc(mysqli_query($conn, "SELECT pending_amount FROM orders WHERE id='$oid'"))['pending_amount'];
    
    mysqli_query($conn, "UPDATE orders SET payment_status='$new_status', pending_amount='$pending_amount' WHERE id='$oid'");

    header("Location: orders.php?page=" . ($_GET['page'] ?? 1));
    exit;
}

// Pagination
$limit = 10; 
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Count total orders
$count_res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders");
$total_rows = mysqli_fetch_assoc($count_res)['total'];
$total_pages = ceil($total_rows / $limit);

// Fetch orders
$sql = "
SELECT 
    o.id AS order_id,
    o.customer_id,
    c.name AS customer_name,
    c.phone,
    c.address,
    o.total_amount,
    o.payment_method,
    o.payment_status,
    o.pending_amount,
    o.created_at,
    o.delivery_date
FROM orders o
JOIN customers c ON o.customer_id = c.id
ORDER BY o.id DESC
LIMIT $start, $limit
";
$orders = mysqli_query($conn, $sql);

// Fetch customers for filter
$customers_res = mysqli_query($conn, "SELECT id, name FROM customers ORDER BY name ASC");
$customers = [];
while($c = mysqli_fetch_assoc($customers_res)){
    $customers[] = $c;
}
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
    margin-bottom: 20px;
}

/* Page Title */
.page-title h1 {
    font-size: 32px;
    font-weight: 700;
    color: #333;
    margin: 0;
}

/* Back Button using ID */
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

/* VIP Table Styling */
.card table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    overflow: hidden;
    border-radius: 12px;
    box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
}

.card th {
    background: #4a90e2;
    color: white;
    padding: 12px;
    font-size: 15px;
}

.card td {
    padding: 10px;
    border-bottom: 1px solid #eee;
    font-size: 14px;
}

.card tr:hover {
    background: #f7faff;
}

/* Fancy Pagination */
.pagination {
    text-align: center;
    margin-top: 20px;
}

.pagination a {
    display: inline-block;
    margin: 4px;
    padding: 8px 14px;
    background: #ffffff;
    border: 1px solid #dcdcdc;
    border-radius: 8px;
    text-decoration: none;
    color: #333;
    font-weight: 600;
    transition: 0.3s;
    box-shadow: 0px 2px 5px rgba(0,0,0,0.06);
}

.pagination a:hover {
    background: #4a90e2;
    color: white;
    border-color: #4a90e2;
}

.pagination .active {
    background: #4a90e2 !important;
    color: white !important;
    border-color: #4a90e2 !important;
    box-shadow: 0px 3px 8px rgba(74,144,226,0.4);
}

/* Small buttons */
.small-btn { 
    padding:5px 8px; 
    font-size:14px; 
    border-radius:4px; 
    color:white; 
    text-decoration:none; 
    display:inline-block; 
}
</style>

<div class="content">
    <div class="page-title">
        <h1>Orders</h1>
        <button id="backBtn" onclick="window.location='dashboard.php'">⬅ Back</button>
    </div>

    <!-- Customer Filter -->
    <div style="margin-bottom:15px;">
        <label><b>Filter by Customer:</b></label>
        <select id="customerFilter" onchange="filterOrders()" style="padding:6px; border-radius:6px;">
            <option value="">All Customers</option>
            <?php foreach($customers as $c){ ?>
                <option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
            <?php } ?>
        </select>
    </div>

    <div class="card">
        <table id="ordersTable">
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Products</th>
                <th>Total</th>
                <th>Method</th>
                <th>Status</th>
                <th>Action</th>
                <th>Order Date</th>
                <th>Delivery Date</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($orders)) { 
                $order_id = $row['order_id'];

                $items_sql = "
                    SELECT p.name AS product_name, cat.name AS category_name, oi.quantity
                    FROM order_items oi
                    JOIN products p ON oi.product_id = p.id
                    JOIN categories cat ON p.category_id = cat.id
                    WHERE oi.order_id = $order_id
                ";
                $items = mysqli_query($conn, $items_sql);

                $products_list = "";
                while ($item = mysqli_fetch_assoc($items)) {
                    $products_list .= $item['product_name'] . 
                                      " (" . $item['category_name'] . 
                                      ") × " . $item['quantity'] . "<br>";
                }

                $btn_color = ($row['payment_status'] == "Pending") ? "background:#e74c3c;" : "background:#2ecc71;";
                $symbol = ($row['payment_status'] == "Pending") ? "✗" : "✓";
            ?>

            <tr data-customer="<?= $row['customer_id'] ?>">
                <td><?= $row['order_id']; ?></td>
                <td><?= $row['customer_name']; ?></td>
                <td><?= $row['phone']; ?></td>
                <td><?= $row['address']; ?></td>
                <td><?= $products_list; ?></td>
                <td><?= $row['total_amount']; ?> Rs</td>
                <td><?= $row['payment_method']; ?></td>
                <td>
                    <?= $row['payment_status']; ?>
                    <?php if($row['payment_status'] == "Pending") { ?>
                        <br><small><b>Pending:</b> <?= $row['pending_amount']; ?> Rs</small>
                    <?php } ?>
                </td>
                <td>
                    <a class="small-btn" style="<?= $btn_color ?>" 
                       href="orders.php?update_payment=<?= $row['order_id']; ?>&page=<?= $page ?>">
                        <?= $symbol ?>
                    </a>
                </td>
                <td><?= $row['created_at']; ?></td>
                <td><?= $row['delivery_date']; ?></td>
            </tr>

            <?php } ?>
        </table>
    </div>

    <!-- Centered Fancy Pagination -->
    <div class="pagination">
        <?php
        for ($i = 1; $i <= $total_pages; $i++) {
            $active = ($i == $page) ? "active" : "";
            echo "<a class='$active' href='orders.php?page=$i'>$i</a>";
        }
        ?>
    </div>

</div>

<script>
// Filter table by customer
function filterOrders(){
    let customerId = document.getElementById("customerFilter").value;
    let rows = document.querySelectorAll("#ordersTable tr[data-customer]");
    rows.forEach(row => {
        row.style.display = (customerId === "" || row.dataset.customer === customerId)
            ? "" 
            : "none";
    });
}
</script>
</body>
</html>
