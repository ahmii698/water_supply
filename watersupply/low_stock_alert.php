<?php
include "conn.php";  // Database connection

// Low stock threshold
$limit = 10;

// Query to check low stock products
$q = "SELECT name, stock FROM products WHERE stock <= $limit";
$res = mysqli_query($conn, $q);

// Loop all products having stock ≤ 10
while($p = mysqli_fetch_assoc($res)){

    $name  = $p['name'];
    $stock = $p['stock'];

    // Email receiver
    $to = "xahmedmalik30@gmail.com";

    // Email subject
    $subject = "Low Stock Warning: $name";

    // Email body (HTML)
    $message = "
        <html>
        <body>
            <h3 style='color:red;'>Low Stock Alert</h3>
            <p>Product: <b>$name</b></p>
            <p>Remaining Stock: <b>$stock bottles</b></p>
        </body>
        </html>
    ";

    // Headers for HTML email
    $headers  = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: Stock Alert <no-reply@yourdomain.com>" . "\r\n";

    // Send email
    mail($to, $subject, $message, $headers);
}

echo "Low stock check completed.";
?>
