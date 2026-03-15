<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <!-- 🔥 Title Added -->
    <title>VIEW BILL - Water System</title>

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

$customers = mysqli_query($conn, "SELECT id, name FROM customers ORDER BY name ASC");
?>

<style>
/* PAGE HEADING */
.page-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.page-title h1 {
    font-size: 32px;
    font-weight: 700;
    color: #1a237e;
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

/* TABLE WRAPPER */
.table-container {
    background: #ffffff;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

/* TABLE */
.vip-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 16px;
}

.vip-table th {
    background: #3949ab;
    color: #fff;
    padding: 14px;
    text-align: left;
    font-weight: 600;
    font-size: 17px;
}

.vip-table td {
    padding: 12px;
    background: #fafafa;
    border-bottom: 1px solid #ddd;
    font-size: 16px;
}

/* Hover Row */
.vip-table tr:hover td {
    background: #e8eaf6;
    cursor: pointer;
}

/* Link Button */
.view-btn {
    background: #5c6bc0;
    color: #fff;
    padding: 8px 14px;
    border-radius: 6px;
    text-decoration: none;
    transition: 0.3s;
    font-weight: 600;
}

.view-btn:hover {
    background: #3f51b5;
    color: #fff;
}

/* Responsive */
@media (max-width: 768px) {
    .vip-table th, .vip-table td {
        font-size: 14px;
        padding: 10px;
    }

    .page-title h1 {
        font-size: 26px;
    }
}
</style>

<div class="content">

    <!-- 🔙 Page Title + Back Button -->
    <div class="page-title">
        <h1>Monthly Billing</h1>
        <button id="backBtn" onclick="window.location='dashboard.php'">⬅ Back</button>
    </div>

    <div class="table-container">
        <table class="vip-table">
            <tr>
                <th>Customer</th>
                <th>View Bill</th>
            </tr>

            <?php while($c = mysqli_fetch_assoc($customers)) { ?>
            <tr>
                <td><?= $c['name'] ?></td>
                <td>
                    <a class="view-btn" href="customer_month_bill.php?id=<?= $c['id'] ?>&month=2024-12">
                        View Bills
                    </a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>
</body>
</html>
