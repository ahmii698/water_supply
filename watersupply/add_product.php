<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <!-- 🔥 Title Added -->
     
     <title>Add New Product - Water Business</title>
   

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

// --- Add Product with Category ---
if(isset($_POST['add_product'])){
    $product_name = trim($_POST['product_name']);
    $category_name = trim($_POST['category_name']);
    $stock = intval($_POST['stock']);
    $minimum_stock = intval($_POST['minimum_stock']);

    if($product_name != "" && $category_name != ""){
        // Check if category exists
        $cat_res = mysqli_query($conn, "SELECT id FROM categories WHERE name='$category_name'");
        if(mysqli_num_rows($cat_res) > 0){
            $category_id = mysqli_fetch_assoc($cat_res)['id'];
        } else {
            // Insert new category
            mysqli_query($conn, "INSERT INTO categories (name) VALUES ('$category_name')");
            $category_id = mysqli_insert_id($conn);
        }

        // Insert product
        mysqli_query($conn, "
            INSERT INTO products (category_id, name, stock, minimum_stock)
            VALUES ('$category_id', '$product_name', '$stock', '$minimum_stock')
        ");

        echo "<script>alert('Product added successfully'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Please fill all fields');</script>";
    }
}
?>



<!-- VIP GLASS UI CSS -->
<style>
/* Glass Card */
.vip-card {
    max-width: 600px;
    margin: 50px auto;
    padding: 30px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(12px);
    border-radius: 20px;
    border: 1px solid rgba(255,255,255,0.4);
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    animation: fadeIn 0.6s ease;
}

/* Title + Back Button Container */
.title-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.vip-card h2 {
    font-size: 28px;
    color: #222;
    font-weight: 700;
    margin: 0;
}

.back-btn {
    padding: 8px 18px;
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

label {
    font-weight: 600;
    color: #333;
}

input[type="text"],
input[type="number"] {
    width: 100%;
    padding: 12px 15px;
    border-radius: 10px;
    border: 1px solid #bbb;
    margin-top: 5px;
    margin-bottom: 18px;
    font-size: 16px;
    transition: 0.3s;
}

input:focus {
    border-color: #28a745;
    box-shadow: 0 0 8px rgba(40, 167, 69, 0.4);
    outline: none;
}

.vip-btn {
    width: 100%;
    padding: 12px;
    background: linear-gradient(135deg, #28a745, #32d169);
    color: white;
    font-size: 18px;
    font-weight: bold;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
}

.vip-btn:hover {
    background: linear-gradient(135deg, #218838, #28a745);
    transform: translateY(-2px);
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<div class="content">
    <div class="vip-card">

        <!-- Title + Back Button Inline -->
        <div class="title-container">
            <h2>Add New Product</h2>
            <button class="back-btn" onclick="window.location='index.php'">⬅ Back</button>
        </div>

        <form method="POST">
            <label>Product Name</label>
            <input type="text" name="product_name" placeholder="e.g., 1.5 Litre Bottle" required>

            <label>Category Name</label>
            <input type="text" name="category_name" placeholder="e.g., 1.5 Litre" required>

            <label>Stock</label>
            <input type="number" name="stock" min="0" value="0" required>

            <label>Minimum Stock</label>
            <input type="number" name="minimum_stock" min="0" value="0" required>

            <button type="submit" name="add_product" class="vip-btn">
                Add Product
            </button>
        </form>
    </div>
</div>

</body>
</html>
