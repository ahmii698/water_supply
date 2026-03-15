<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <!-- 🔥 Title Added -->
    <title>CUSTOMERS - Water System</title>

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

// Fetch all customers
$sql = "SELECT id, name, phone, address FROM customers ORDER BY created_at DESC";
$customers = mysqli_query($conn, $sql);
?>

<style>
/* Page Title + Back Button Container */
.page-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

/* Page Title */
.page-title h1 {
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

/* Card Styling */
.card {
    background: #fff;
    padding: 20px 25px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    max-width: 900px;
    margin: auto;
    overflow-x: auto;
}

/* Table Styling */
table {
    width: 100%;
    border-collapse: collapse;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

th, td {
    padding: 12px 15px;
    text-align: left;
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

/* Responsive for small screens */
@media(max-width: 600px){
    th, td {
        padding: 10px;
        font-size: 14px;
    }
}
</style>

<div class="content">

    <!-- 🔙 Page Title + Back Button -->
    <div class="page-title">
        <h1>Customers</h1>
        <button id="backBtn" onclick="window.location='dashboard.php'">⬅ Back</button>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Address</th>
                </tr>
            </thead>
            <tbody>
            <?php while($row = mysqli_fetch_assoc($customers)) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['address']); ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
