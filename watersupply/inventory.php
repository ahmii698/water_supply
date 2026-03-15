<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <!-- 🔥 Title Added -->
    <title>INVENTORY - Water System</title>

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

// Get all products with category
$sql = "
SELECT p.id, p.name AS product_name, p.stock, c.name AS category_name
FROM products p
JOIN categories c ON p.category_id = c.id
ORDER BY c.id ASC
";
$products = mysqli_query($conn, $sql);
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

/* Card */
.card {
    background: #fff;
    padding: 25px;
    border-radius: 16px;
    box-shadow: 0px 6px 18px rgba(0,0,0,0.08);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0px 10px 25px rgba(0,0,0,0.12);
}

/* Table Styling */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
    background: #fff;
    border-radius: 14px;
    overflow: hidden;
}

table th {
    background: #4A90E2;
    color: #fff;
    text-align: left;
    padding: 14px;
    font-size: 16px;
}

table td {
    padding: 14px;
    font-size: 15px;
    color: #333;
    border-bottom: 1px solid #eee;
}

table tr:nth-child(even) {
    background: #f9f9f9;
}

/* Edit Button */
button {
    padding: 8px 16px;
    background: #28a745;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: .2s;
    font-size: 14px;
}

button:hover {
    background: #218838;
}
</style>

<div class="content">

    <!-- 🔙 Page Title + Back Button -->
    <div class="page-title">
        <h1>Inventory</h1>
        <button class="back-btn" onclick="window.location='index.php'">⬅ Back</button>
    </div>

    <div class="card">
        <table>
            <tr>
                <th>Category</th>
                <th>Product</th>
                <th>Available Stock</th>
                <th>Update</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($products)) { ?>
                <tr>
                    <td><?php echo $row['category_name']; ?></td>
                    <td><?php echo $row['product_name']; ?></td>
                    <td><?php echo $row['stock']; ?></td>
                    <td>
                        <a href="edit_inventory.php?id=<?php echo $row['id']; ?>">
                            <button>Edit</button>
                        </a>
                    </td>
                </tr>
            <?php } ?>

        </table>
    </div>
</div>

</body>
</html>
