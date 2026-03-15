<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <!-- 🔥 Title Added -->
    <title>BOTTOLE RETURN - Water System</title>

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

/* ------------------------------------
   FIND 19 LITRE PRODUCT ID
------------------------------------ */
$pid_res = mysqli_query($conn, "SELECT id FROM products WHERE name LIKE '%19 Litre%' LIMIT 1");
$pid_row = mysqli_fetch_assoc($pid_res);
$pid = $pid_row ? $pid_row['id'] : 0;

/* ------------------------------------
   HANDLE RETURN UPDATE (INSERT)
------------------------------------ */
$message = "";

if(isset($_POST['update_return'])){
    $customer_id = $_POST['customer_id'];
    $returned = $_POST['returned'];

    // Insert new return record
    $insert = mysqli_query($conn, "
        INSERT INTO bottle_returns (customer_id, bottles_returned, returned_at)
        VALUES ('$customer_id', '$returned', NOW())
    ");

    if($insert){
        $message = "<p style='color:green;'>Return record updated successfully!</p>";
    } else {
        $message = "<p style='color:red;'>Error updating return record.</p>";
    }
}

/* ------------------------------------
   GET CUSTOMER BOTTLE TRACKING DATA
------------------------------------ */
$sql = "
SELECT 
    c.id AS customer_id,
    c.name,
    c.phone,
    c.address,

    /* Delivered 19L */
    IFNULL((SELECT SUM(oi.quantity)
            FROM order_items oi
            JOIN orders o ON oi.order_id = o.id
            WHERE o.customer_id = c.id AND oi.product_id = '$pid'),0) AS delivered,

    /* Returned */
    IFNULL((SELECT SUM(br.bottles_returned)
            FROM bottle_returns br
            WHERE br.customer_id = c.id),0) AS returned

FROM customers c
ORDER BY c.name
";

$result = mysqli_query($conn, $sql);

/* ------------------------------------
   STOCK
------------------------------------ */
$stock_q = mysqli_query($conn, "SELECT stock FROM products WHERE id='$pid'");
$stock = mysqli_fetch_assoc($stock_q)['stock'];
?>

<style>
/* Page Title + Back Button Container */
.page-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.content h1 {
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

.card {
    background: #fff;
    padding: 20px 25px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    max-width: 1000px;
    margin: auto;
    overflow-x: auto;
}

.card h3 {
    margin-bottom: 15px;
    color: #34495e;
}

table {
    width: 100%;
    border-collapse: collapse;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

th, td {
    padding: 12px 15px;
    text-align: center;
}

th {
    background-color: #4a90e2;
    color: white;
    font-weight: 600;
    text-transform: uppercase;
}

tr {
    border-bottom: 1px solid #ddd;
    transition: background 0.3s;
}

tr:hover {
    background-color: #f1f7ff;
}

input[type="number"] {
    width: 80px;
    padding: 5px;
    border-radius: 5px;
    border: 1px solid #ccc;
    text-align: center;
}

button {
    padding: 6px 12px;
    background-color: #4a90e2;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background-color: #357ab8;
}

form {
    display: flex;
    justify-content: center;
    gap: 10px;
}

@media(max-width: 700px){
    th, td {
        font-size: 14px;
        padding: 8px 10px;
    }

    input[type="number"] {
        width: 60px;
    }

    button {
        padding: 5px 10px;
        font-size: 14px;
    }
}
</style>

<div class="content">
    <!-- 🔙 Page Title + Back Button -->
    <div class="page-title">
        <h1>19 Litre Bottle Tracking (Return System)</h1>
        <button id="backBtn" onclick="window.location='dashboard.php'">⬅ Back</button>
    </div>

    <?= $message; ?>

    <div class="card">
        <h3>Total 19L Bottles in Stock: <b><?= $stock; ?></b></h3>

        <table>
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Delivered (19L)</th>
                    <th>Returned</th>
                    <th>Pending</th>
                    <th>Update Return</th>
                </tr>
            </thead>
            <tbody>
            <?php while($row = mysqli_fetch_assoc($result)) { 
                $pending = $row['delivered'] - $row['returned'];
            ?>
                <tr>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['phone']) ?></td>
                    <td><?= htmlspecialchars($row['address']) ?></td>
                    <td><?= $row['delivered'] ?></td>
                    <td><?= $row['returned'] ?></td>
                    <td><b><?= $pending ?></b></td>
                    <td>
                        <form method="POST">
                            <input type="hidden" name="customer_id" value="<?= $row['customer_id'] ?>">
                            <input type="number" name="returned" placeholder="Enter returned" required>
                            <button type="submit" name="update_return">Save</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
