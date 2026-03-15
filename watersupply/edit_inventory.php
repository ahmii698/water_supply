<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <!-- 🔥 Title Added -->
    <title>Edit Inventory - Water System</title>

    <!-- 🔥 Favicon Added -->
    <link rel="icon" type="image/png" href="favicon.png">
</head>
<body>

<?php
include "conn.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$id = $_GET['id'];

$sql = "SELECT * FROM products WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])) {

    $new_stock = $_POST['stock'];

    // Update stock in DB
    $update_sql = "UPDATE products SET stock = $new_stock WHERE id = $id";
    mysqli_query($conn, $update_sql);

    // LOW STOCK CHECK
    if($new_stock < 10) {

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'xahmedmalik30@gmail.com';  // your gmail
            $mail->Password = 'lkpt epjc tjec cksd';       // app password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('xahmedmalik30@gmail.com', 'Water System');
            $mail->addAddress('xahmedmalik30@gmail.com'); // admin email

            $mail->isHTML(true);
            $mail->Subject = "LOW STOCK ALERT!";
            $mail->Body =
                "<h2>Low Inventory Alert</h2>
                 <p>Product: <b>{$row['name']}</b></p>
                 <p>Current Stock: <b>$new_stock</b></p>";

            $mail->send();

        } catch (Exception $e) {
            error_log("Mailer Error: " . $mail->ErrorInfo);
        }
    }

    echo "<script>alert('Stock Updated'); window.location='inventory.php';</script>";
}
?>

<style>
.content {
    max-width: 500px;
    margin: 40px auto;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.card {
    background: #fff;
    padding: 25px 30px;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

h2 {
    color: #2c3e50;
    margin-bottom: 20px;
    text-align: center;
}

label, b {
    font-weight: 600;
    margin-bottom: 5px;
    display: block;
}

input[type="number"] {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    margin-bottom: 20px;
    font-size: 16px;
}

button {
    width: 100%;
    padding: 10px;
    background-color: #4a90e2;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background-color: #357ab8;
}

/* --- BACK BUTTON --- */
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
    margin-bottom: 20px;
}

.back-btn:hover {
    background: linear-gradient(135deg, #ff6347, #ff4500);
    transform: translateY(-2px);
}
</style>

<div class="content">

    <!-- ⭐ BACK BUTTON ADDED HERE -->
    <button class="back-btn" onclick="window.location='inventory.php'">⬅ Back</button>

    <div class="card">
        <h2>Edit Inventory</h2>

        <p><b>Product:</b> <?php echo $row['name']; ?></p>
        <p><b>Current Stock:</b> <?php echo $row['stock']; ?></p>

        <form method="POST">
            <label>New Stock:</label>
            <input type="number" name="stock" value="<?php echo $row['stock']; ?>" required>

            <button type="submit" name="update">Update Stock</button>
        </form>
    </div>
</div>

</body>
</html>
