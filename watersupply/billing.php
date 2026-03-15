<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>BILLING - Water System</title>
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

// Fetch customers
$customers_sql = "SELECT id, name FROM customers ORDER BY name ASC";
$customers_result = mysqli_query($conn, $customers_sql);
?>

<style>
/* ===== VIP FORM STYLING ===== */
.content {
    padding: 40px;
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

/* Back Button like Reports page */
#backBtn {
    padding: 6px 16px; /* smaller padding */
    background: linear-gradient(135deg, #ff7f50, #ff6347);
    color: #fff;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(255,99,71,0.4);
    transition: 0.3s;
    font-size: 14px;
    width: auto; /* auto width to avoid full line */
}

#backBtn:hover {
    background: linear-gradient(135deg, #ff6347, #ff4500);
    transform: translateY(-2px);
}

.card {
    max-width: 700px;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.card label {
    font-weight: bold;
    font-size: 15px;
}

.card input, .card select {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    margin-top: 5px;
}

table {
    margin-top: 20px;
    border-collapse: collapse;
    width: 100%;
    background: white;
    border-radius: 10px;
    overflow: hidden;
}

table th {
    background: #007bff;
    color: white;
    padding: 12px;
}

table td {
    padding: 12px;
    border-bottom: 1px solid #eee;
}

/* Print Bill button only */
#printBtn {
    background: #007bff;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 8px;
    cursor: pointer;
    width: 100%;
    font-size: 16px;
}

#printBtn:hover {
    background: #0056b3;
}

/* SPACE BETWEEN PRODUCT TABLE & TOTAL FIELDS */
.section-space {
    margin-top: 25px;
}
</style>

<div class="content">

    <!-- 🔙 Page Title + Back Button -->
    <div class="page-title">
        <h1>Billing</h1>
        <button id="backBtn" onclick="window.location='dashboard.php'">⬅ Back</button>
    </div>

    <div class="card">
        <form id="billingForm">

            <!-- Customer Selection -->
            <label>Customer</label>
            <select id="customer" required onchange="fetchOrders(this.value)">
                <option value="">Select Customer</option>
                <?php while($c = mysqli_fetch_assoc($customers_result)) { ?>
                    <option value="<?php echo $c['id']; ?>"><?php echo $c['name']; ?></option>
                <?php } ?>
            </select>
            <br><br>

            <!-- Order ID ONLY -->
            <label>Order ID</label>
            <input type="text" id="orderInput" placeholder="Type Order ID" oninput="fetchOrderDetails(this.value)">
            <br><br>

            <!-- Products Table -->
            <table id="productsTable">
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Quantity</th>
                </tr>
            </table>

            <div class="section-space"></div>

            <label>Total Amount (PKR)</label>
            <input type="text" id="total" readonly style="background:#eee;">
            <br><br>

            <label>Paid Amount (PKR)</label>
            <input type="text" id="paid" readonly style="background:#eee;">
            <br><br>

            <label>Pending Amount (PKR)</label>
            <input type="text" id="pending" readonly style="background:#eee;">
            <br><br>

            <label>Returned Bottles (19L)</label>
            <input type="text" id="returned" readonly style="background:#eee;">
            <br><br>

            <button type="button" id="printBtn" onclick="printBill()">Print Bill</button>
        </form>
    </div>
</div>

<script>
// Fetch orders for selected customer
function fetchOrders(customerId){
    if(!customerId){
        clearTable();
        return;
    }
    clearTable();
}

// Fetch order details by ID
function fetchOrderDetails(orderId){
    if(!orderId){
        clearTable();
        return;
    }

    fetch('ajax_order_details.php?order_id='+orderId)
    .then(res => res.json())
    .then(data => {

        const table = document.getElementById("productsTable");
        table.innerHTML = `<tr>
            <th>Product</th><th>Category</th><th>Quantity</th>
        </tr>`;

        data.products.forEach(p => {
            table.innerHTML += `<tr>
                <td>${p.name}</td>
                <td>${p.category}</td>
                <td>${p.quantity}</td>
            </tr>`;
        });

        document.getElementById("total").value = data.total_amount;
        document.getElementById("paid").value = data.paid_amount;
        document.getElementById("pending").value = data.pending_amount;
        document.getElementById("returned").value = data.returned_bottles;
    });
}

// Clear table + fields
function clearTable(){
    document.getElementById("productsTable").innerHTML = `
    <tr>
        <th>Product</th><th>Category</th><th>Quantity</th>
    </tr>`;
    document.getElementById("total").value = "";
    document.getElementById("paid").value = "";
    document.getElementById("pending").value = "";
    document.getElementById("returned").value = "";
}

// PRINT BILL WITH WATERMARK
function printBill(){
    const customerName = document.getElementById("customer").selectedOptions[0].text;
    const orderId = document.getElementById("orderInput").value;
    const table = document.getElementById("productsTable").innerHTML;

    const total = document.getElementById("total").value;
    const paid = document.getElementById("paid").value;
    const pending = document.getElementById("pending").value;
    const returned = document.getElementById("returned").value;

    let content = `
    <html>
    <head>
        <style>
            body { font-family: Arial; position: relative; }
            .watermark {
                position: fixed;
                top: 35%;
                left: 50%;
                transform: translate(-50%, -50%);
                font-size: 90px;
                color: rgba(0,0,255,0.08);
                font-weight: bold;
                pointer-events: none;
                z-index: -1;
            }
            table { width:100%; border-collapse: collapse; margin-top:20px; }
            td, th { border:1px solid #333; padding:8px; }
        </style>
    </head>
    <body>
        <div class="watermark">WATER</div>
        <h2>Water Supply Bill</h2>
        <p><b>Customer:</b> ${customerName}</p>
        <p><b>Order #:</b> ${orderId}</p>
        <hr>
        <table>${table}</table>
        <hr>
        <p><b>Total Amount:</b> PKR ${total}</p>
        <p><b>Paid Amount:</b> PKR ${paid}</p>
        <p><b>Pending Amount:</b> PKR ${pending}</p>
        <p><b>Returned Bottles (19L):</b> ${returned}</p>
    </body>
    </html>
    `;

    const w = window.open("", "Print", "width=600,height=600");
    w.document.write(content);
    w.document.close();
    w.print();
}
</script>
</body>
</html>
