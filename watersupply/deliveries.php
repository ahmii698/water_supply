<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <!-- 🔥 Title Added -->
    <title>DELIVERIES - Water System</title>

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

/* ---------------------------------------------------------
   AJAX UPDATE (Deliver / Pending)
--------------------------------------------------------- */
if(isset($_POST['ajax_update'])){
    $order_id = $_POST['order_id'];
    $status   = $_POST['status'];

    $check = mysqli_query($conn, "SELECT * FROM deliveries WHERE order_id='$order_id'");

    if(mysqli_num_rows($check) > 0){
        mysqli_query($conn, "
            UPDATE deliveries 
            SET status='$status', 
                delivered_at = IF('$status'='Delivered', NOW(), NULL)
            WHERE order_id='$order_id'
        ");
    } else {
        mysqli_query($conn, "
            INSERT INTO deliveries (order_id, status, delivered_at)
            VALUES ('$order_id', '$status', IF('$status'='Delivered', NOW(), NULL))
        ");
    }

    echo "success";
    exit();
}

/* ---------------------------------------------------------
   PAGINATION
--------------------------------------------------------- */
$limit = 10;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

$count_sql = "
SELECT COUNT(*) AS total
FROM orders o
LEFT JOIN deliveries d ON o.id = d.order_id
WHERE d.status IS NULL OR d.status='Pending'
";
$count_res = mysqli_query($conn, $count_sql);
$total_records = mysqli_fetch_assoc($count_res)['total'];
$total_pages = ceil($total_records / $limit);

/* ---------------------------------------------------------
   FETCH PENDING ORDERS
--------------------------------------------------------- */
$sql = "
SELECT 
    o.id,
    o.customer_id,
    o.total_amount,
    o.payment_status,
    o.pending_amount,
    o.delivery_date,
    c.name AS customer_name,
    c.phone,
    c.address
FROM orders o
JOIN customers c ON o.customer_id = c.id
LEFT JOIN deliveries d ON o.id = d.order_id
WHERE d.status IS NULL OR d.status='Pending'
ORDER BY o.delivery_date ASC
LIMIT $start, $limit
";
$orders = mysqli_query($conn, $sql);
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
    margin-bottom: 30px;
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

/* CARD */
.card{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 4px 18px rgba(0,0,0,0.1);
}

/* TABLE */
table{
    border-collapse:collapse;
    width:100%;
    font-size:15px;
}
table th{
    background:#24292F;
    color:white;
    padding:12px;
    text-align:left;
    font-size:15px;
}
table td{
    padding:12px;
    border-bottom:1px solid #e5e5e5;
}
table tr:hover{
    background:#f5f7ff;
}

/* SELECT DROPDOWN */
select{
    padding:6px 8px;
    border-radius:6px;
    border:1px solid #ccc;
    outline:none;
    transition:0.3s;
}
select:focus{
    border-color:#4A90E2;
}

/* UPDATE BUTTON (remains same) */
.updateBtn{
    background:#4A90E2;
    color:white;
    border:none;
    padding:6px 14px;
    font-size:13px;
    border-radius:6px;
    cursor:pointer;
    transition:0.3s;
}
.updateBtn:hover{
    background:#357ABD;
}

/* PAGINATION */
.pagination{
    text-align:center;
    margin-top:25px;
}
.pagination a{
    padding:8px 14px;
    margin:0 4px;
    background:#E5E5E5;
    text-decoration:none;
    color:#333;
    border-radius:6px;
    font-weight:600;
    transition:0.3s;
}
.pagination a:hover{
    background:#4A90E2;
    color:white;
}
.pagination span{
    padding:8px 14px;
    font-weight:bold;
    color:#444;
}
</style>

<div class="content">

    <!-- 🔙 Page Title + Back Button -->
    <div class="page-title">
        <h1>Delivery Dashboard</h1>
        <button id="backBtn" onclick="window.location='dashboard.php'">⬅ Back</button>
    </div>

    <div class="card">
        <table>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Amount To Collect</th>
                <th>Status</th>
                <th>Delivery Date</th>
                <th>Action</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($orders)) { 

                if($row['payment_status'] == "Paid"){
                    $show_amount = 0;
                } 
                else if($row['pending_amount'] > 0){
                    $show_amount = $row['pending_amount'];
                } 
                else {
                    $show_amount = $row['total_amount'];
                }
            ?>
            <tr id="row_<?php echo $row['id']; ?>">
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['customer_name']; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td><?php echo $row['address']; ?></td>
                <td><b><?php echo $show_amount; ?></b></td>

                <td>
                    <select class="status" data-id="<?= $row['id']; ?>">
                        <option value="Pending">Pending</option>
                        <option value="Delivered">Delivered</option>
                    </select>
                </td>

                <td><?= $row['delivery_date']; ?></td>

                <td>
                    <button class="updateBtn" data-id="<?= $row['id']; ?>">Update</button>
                </td>
            </tr>
            <?php } ?>
        </table>

        <!-- PAGINATION -->
        <div class="pagination">

            <?php if($page > 1){ ?>
                <a href="deliveries.php?page=<?= $page-1 ?>">⬅ Prev</a>
            <?php } ?>

            <span>Page <?= $page ?> of <?= $total_pages ?></span>

            <?php if($page < $total_pages){ ?>
                <a href="deliveries.php?page=<?= $page+1 ?>">Next ➡</a>
            <?php } ?>

        </div>

    </div>
</div>

<script>
document.querySelectorAll(".updateBtn").forEach(btn => {
    btn.addEventListener("click", function() {

        let id = this.getAttribute("data-id");
        let status = document.querySelector('#row_' + id + ' .status').value;

        let formData = new FormData();
        formData.append("ajax_update", "1");
        formData.append("order_id", id);
        formData.append("status", status);

        fetch("deliveries.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.text())
        .then(data => {
            if (status === "Delivered") {
                document.getElementById("row_" + id).remove();
            }
        });
    });
});
</script>
</body>
</html>
