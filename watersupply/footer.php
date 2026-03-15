 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <!-- 🔥 Title Added -->
     
    <title>FOOTER</title>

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
?>


</div> 
<footer class="footer"><div class="container">© <?=date('Y')?> Water Business</div></footer>
<script src="assets/js/main.js"></script>
</body>
</html>
