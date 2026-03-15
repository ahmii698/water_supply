<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <!-- 🔥 Title Added -->
    <title>ADD CUSTOMER - Water System</title>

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

$message = "";

// Form submit
if(isset($_POST['submit'])){
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);  // optional
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $email_value = ($email == '') ? "NULL" : "'$email'";

    $sql = "INSERT INTO customers (name, phone, email, address, created_at) 
            VALUES ('$name', '$phone', $email_value, '$address', NOW())";

    if(mysqli_query($conn, $sql)){
        $message = "Customer added successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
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
    padding: 25px 30px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    max-width: 600px;
    margin: auto;
}

/* Label Styling */
label {
    font-weight: 600;
    display: block;
    margin-bottom: 5px;
    color: #34495e;
}

/* Input & Textarea Styling */
input[type="text"], input[type="email"], textarea {
    width: 100%;
    padding: 10px 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
    margin-bottom: 15px;
    box-sizing: border-box;
    transition: 0.3s;
}
input[type="text"]:focus, input[type="email"]:focus, textarea:focus {
    border-color: #4a90e2;
    box-shadow: 0 0 5px rgba(74,144,226,0.3);
    outline: none;
}

/* Textarea Height */
textarea {
    min-height: 100px;
    resize: vertical;
}

/* Submit Button Styling */
button.submit-btn {
    background: linear-gradient(135deg, #28a745, #3bd17f);
    color: white;
    font-weight: bold;
    border: none;
    border-radius: 8px;
    padding: 10px 25px;
    cursor: pointer;
    transition: 0.3s;
}
button.submit-btn:hover {
    background: linear-gradient(135deg, #3bd17f, #28a745);
}

/* Success Message */
.success-msg {
    color: #27ae60;
    background: #eafaf1;
    border-left: 4px solid #27ae60;
    padding: 10px 15px;
    border-radius: 6px;
    margin-bottom: 20px;
    font-weight: 500;
    max-width: 600px;
    margin: 10px auto 20px auto;
    text-align: center;
}
</style>

<div class="content">

    <!-- 🔙 Page Title + Back Button -->
    <div class="page-title">
        <h1>Add New Customer</h1>
        <button id="backBtn" onclick="window.location='dashboard.php'">⬅ Back</button>
    </div>

    <?php if($message != "") { echo "<div class='success-msg'>$message</div>"; } ?>

    <div class="card">
        <form method="post" action="">
            <label>Name</label>
            <input type="text" name="name" placeholder="Enter customer name" required>

            <label>Phone</label>
            <input type="text" name="phone" placeholder="Enter phone number" required>

            <label>Email (Optional)</label>
            <input type="email" name="email" placeholder="Enter email address">

            <label>Address</label>
            <textarea name="address" placeholder="Enter customer address" required></textarea>

            <button type="submit" name="submit" class="submit-btn">Add Customer</button>
        </form>
    </div>
</div>
</body>
</html>
