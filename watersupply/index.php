 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <!-- 🔥 Title Added -->
     
   
    <title>Water Products</title>

    <!-- 🔥 Favicon Added -->
    <link rel="icon" type="image/png" href="favicon.png">
</head>
<body>


<?php
session_start();

// Agar login nahi hai to direct login page par bhej do
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "sidebar.php";
include "conn.php";

// --- Handle category deletion ---
if(isset($_GET['delete_cat'])){
    $cat_id = intval($_GET['delete_cat']);

    mysqli_query($conn, "DELETE FROM products WHERE category_id='$cat_id'");
    mysqli_query($conn, "DELETE FROM categories WHERE id='$cat_id'");

    echo "<script>alert('Category and all its products deleted successfully'); window.location='index.php';</script>";
}

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");

$sql = "
SELECT p.id, p.name, p.stock, p.minimum_stock, c.name AS category_name
FROM products p
JOIN categories c ON p.category_id = c.id
ORDER BY p.id DESC
";
$products = mysqli_query($conn, $sql);
?>
   

<style>
    .vip-container {
        max-width: 900px;
        margin: auto;
        padding: 20px;
    }

    h1, h3 {
        font-family: 'Poppins', sans-serif;
    }

    .vip-btn {
        padding: 10px 20px;
        background: #28a745;
        color: white !important;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        transition: 0.3s;
    }
    .vip-btn:hover {
        background: #218838;
    }

    .cat-list {
        list-style: none;
        padding-left: 0;
    }

    .cat-list li {
        background: #f1f1f1;
        padding: 10px 15px;
        margin-bottom: 7px;
        border-radius: 8px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-family: 'Poppins', sans-serif;
        box-shadow: 0px 2px 5px rgba(0,0,0,0.1);
    }

    .cat-delete {
        color: white !important;
        background: #dc3545;
        padding: 6px 12px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 13px;
        transition: 0.3s;
    }
    .cat-delete:hover {
        background: #b52a36;
    }

    .product-card {
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
        background: white;
        border: 1px solid #e3e3e3;
        box-shadow: 0px 2px 10px rgba(0,0,0,0.08);
        transition: 0.3s;
        font-family: 'Poppins', sans-serif;
    }

    .product-card:hover {
        transform: translateY(-3px);
    }

    .view-link {
        color: #007bff;
        text-decoration: none;
        font-weight: 600;
    }
    .view-link:hover {
        text-decoration: underline;
    }
</style>

<div class="vip-container">
    <h1>Water Products</h1>

    <a href="add_product.php" class="vip-btn">+ Add New Product</a>
    <br><br>

    <h3>Categories</h3>
    <ul class="cat-list">
        <?php while($cat = mysqli_fetch_assoc($categories)) { ?>
            <li>
                <?= htmlspecialchars($cat['name']); ?> 
                <a href="index.php?delete_cat=<?= $cat['id']; ?>" 
                   class="cat-delete"
                   onclick="return confirm('Are you sure? This will delete the category and all its products.')">
                   Delete
                </a>
            </li>
        <?php } ?>
    </ul>

    <hr><br>

    <?php while($row = mysqli_fetch_assoc($products)) { ?>
        <div class="product-card">
            <h3><?= htmlspecialchars($row['name']); ?></h3>
            <p><b>Category:</b> <?= htmlspecialchars($row['category_name']); ?></p>
            <p><b>Stock:</b> <?= intval($row['stock']); ?> bottles</p>
            <p><b>Minimum Stock:</b> <?= intval($row['minimum_stock']); ?></p>

            <a href="inventory.php?id=<?= $row['id']; ?>" class="view-link">
                View Inventory
            </a>
        </div>
    <?php } ?>
</div>

</body>
</html>
