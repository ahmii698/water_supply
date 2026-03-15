<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <!-- 🔥 Title Added -->
    <title>MONTHLY BILLS - Water System</title>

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

include "conn.php";
include "sidebar.php";

$customer_id = $_GET['id'];
$selected_month = isset($_GET['month']) ? $_GET['month'] : '';

// Customer name
$cust = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT name FROM customers WHERE id='$customer_id'
"));
?>

<style>
/* General content styling */
.content h1, .content h2 {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #2c3e50;
}
.content h1 { font-size: 32px; margin-bottom: 20px; }
.content h2 { font-size: 26px; margin-top: 30px; margin-bottom: 15px; }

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

/* Back Button using ID (like Deliveries page) */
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

/* Table VIP styling */
table {
    border-collapse: collapse;
    width: 100%;
    margin-bottom: 20px;
}
table th, table td {
    border: 1px solid #ddd;
    padding: 12px 15px;
    text-align: left;
}
table th {
    background-color: #4a90e2;
    color: white;
    font-weight: 600;
}
table tr:nth-child(even) { background-color: #f9f9f9; }
table tr:hover { background-color: #f1f7ff; }

/* Input and select styling */
input[type="number"], select {
    padding: 8px 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 14px;
    width: 100%;
    box-sizing: border-box;
    margin-top: 5px;
    margin-bottom: 10px;
}

/* Regular buttons */
button.calcBtn, button.printBtn {
    padding: 8px 18px;
    background: linear-gradient(135deg, #28a745, #3bd17f);
    border: none;
    border-radius: 6px;
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}
button.calcBtn:hover, button.printBtn:hover {
    background: linear-gradient(135deg, #3bd17f, #28a745);
}

/* Highlighted calculated row */
#show_<?= $cat ?> td {
    background-color: #e8f5e9;
}

/* Print styling */
@media print {
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: url('watermark.png') no-repeat center center;
        background-size: 40%;
        opacity: 0.9;
    }
    table { width: 100%; }
    input, button { display: none; }
}

/* VIP spacing for form sections */
label { font-weight: 600; display: block; margin-top: 10px; }
</style>

<div class="content">

    <!-- 🔙 Page Title + Back Button -->
    <div class="page-title">
        <h1>Monthly Bottle Details</h1>
        <button id="backBtn" onclick="window.location='dashboard.php'">⬅ Back</button>
    </div>

    <p><b>Customer:</b> <?= $cust['name']; ?></p>

    <form method="GET" style="max-width:600px;">
        <input type="hidden" name="id" value="<?= $customer_id ?>">
        <label>Select Month:</label>
        <select name="month" required>
            <option value="">Select Month</option>
            <?php
            $start = strtotime("2025-10");
            $now = strtotime("+1 year");
            while ($start <= $now) {
                $m = date("Y-m", $start);
                ?>
                <option value="<?= $m ?>" <?= $selected_month == $m ? "selected" : "" ?>>
                    <?= date("F Y", $start) ?>
                </option>
            <?php $start = strtotime("+1 month", $start); } ?>
        </select>
        <button type="submit">Load Bill</button>
    </form>

    <hr><br>

    <?php
    if (!$selected_month) exit("<h3>Please select a month to view the bill.</h3>");
    
    // → Find 19-litre product ID
    $pid19 = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT id FROM products WHERE name='19 Litre Bottle' LIMIT 1
    "))['id'];

    // → DELIVERED count for month
    $delivered_res = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT SUM(oi.quantity) AS delivered
        FROM orders o
        JOIN order_items oi ON oi.order_id = o.id
        WHERE o.customer_id='$customer_id'
          AND DATE_FORMAT(o.delivery_date,'%Y-%m')='$selected_month'
          AND oi.product_id='$pid19'
    "));
    $delivered = $delivered_res['delivered'] ? $delivered_res['delivered'] : 0;

    // → RETURNED bottles
    $returned_res = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT SUM(bottles_returned) AS returned
        FROM bottle_returns
        WHERE customer_id='$customer_id'
          AND DATE_FORMAT(returned_at,'%Y-%m')='$selected_month'
    "));
    $returned = $returned_res['returned'] ? $returned_res['returned'] : 0;

    // → PENDING bottles
    $pending = $delivered - $returned;
    ?>

    <table>
        <tr><th>Delivered Bottles (19L)</th><td><?= $delivered ?></td></tr>
        <tr><th>Returned Bottles (19L)</th><td><?= $returned ?></td></tr>
        <tr><th>Pending Empty Bottles</th><td><b><?= $pending ?></b></td></tr>
    </table>

    <label>Enter Price Per 19L Bottle:</label>
    <input type="number" id="price19" placeholder="Rs per 19L Bottle">

    <label><input type="checkbox" id="includeReturned"> Include Returned Bottles in Print</label>

    <?php
    // CATEGORY-WISE SQL
    $cat_sql = "
    SELECT 
        c.name AS category,
        SUM(oi.quantity) AS total_qty
    FROM orders o
    JOIN order_items oi ON oi.order_id = o.id
    JOIN products p ON p.id = oi.product_id
    JOIN categories c ON c.id = p.category_id
    WHERE 
        o.customer_id = '$customer_id'
        AND DATE_FORMAT(o.delivery_date, '%Y-%m') = '$selected_month'
    GROUP BY c.id
    ORDER BY c.id ASC
    ";
    $cat_result = mysqli_query($conn, $cat_sql);
    ?>

    <h2>Category Wise Monthly Bill</h2>
    <table>
        <tr>
            <th>Category</th>
            <th>Total Bottles</th>
            <th>Enter Price</th>
            <th>Calculate</th>
            <th>Print</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($cat_result)) {
            $cat = $row['category']; $qty = $row['total_qty'];
        ?>
        <tr>
            <td><?= $cat ?></td>
            <td><?= $qty ?></td>
            <td><input type="number" id="price_<?= $cat ?>" placeholder="Enter Price"></td>
            <td><button type="button" class="calcBtn" onclick="calcBill('<?= $cat ?>', <?= $qty ?>)">Calculate</button></td>
            <td><button type="button" class="printBtn" onclick="printBill('<?= $cat ?>', <?= $delivered ?>, <?= $returned ?>)">Print</button></td>
        </tr>
        <tr id="show_<?= $cat ?>"><td colspan="5"></td></tr>
        <?php } ?>
    </table>
</div>

<script>
function calcBill(cat, qty){
    let price = document.getElementById("price_" + cat).value;
    if(price === "") { alert("Please enter price first!"); return; }
    let total = qty * price;
    document.getElementById("show_" + cat).innerHTML = `
        <td colspan="5">
            <h3>${cat} Bill</h3>
            <p><b>Total Bottles:</b> ${qty}</p>
            <p><b>Price Per Bottle:</b> Rs ${price}</p>
            <p><b>Total Amount:</b> <b>Rs ${total}</b></p>
        </td>
    `;
}

function printBill(cat, delivered19, returned19){
    let data = document.getElementById("show_" + cat).innerHTML;
    if(data.trim() === "") { alert("Please calculate bill first!"); return; }

    let includeReturned = document.getElementById("includeReturned").checked;
    let price19 = parseFloat(document.getElementById("price19").value) || 0;
    let pending = delivered19 - returned19;
    let pendingChargeHtml = '';

    if(pending > 0 && price19 > 0){
        pendingChargeHtml = `
            <p><b>Pending 19L Bottles:</b> ${pending}</p>
            <p><b>Charge for Pending Bottles:</b> Rs ${pending * price19}</p>
            <hr>
        `;
    }

    let returnedHtml = '';
    if(includeReturned){
        returnedHtml = `
            <p><b>Delivered 19L Bottles:</b> ${delivered19}</p>
            <p><b>Returned 19L Bottles:</b> ${returned19}</p>
            ${pendingChargeHtml}
        `;
    }

    let w = window.open('', 'Print');
    w.document.write(`
        <html>
        <head><title>${cat} Bill</title></head>
        <body style="font-family:Segoe UI; background:url('watermark.png') no-repeat center center; background-size:40%; opacity:0.9;">
            <h2>Water Supply Monthly Bill</h2>
            ${returnedHtml}
            ${data}
            <br><br>
    `);
    w.document.close();
    w.print();
    w.close();
}
</script>
</body>
</html>
