<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <!-- 🔥 Title Added -->
    <title>LOGOUT- Water System</title>

    <!-- 🔥 Favicon Added -->
    <link rel="icon" type="image/png" href="favicon.png">
</head>
<body>


<?php
session_start();
session_destroy();
header("Location: login.php");
exit();
?>
</body>
</html>