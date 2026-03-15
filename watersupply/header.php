<?php
// Session start + Login check (yeh bilkul top par hoga)
session_start();

// Agar user login nahi hai to login page par bhej do
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Water Business Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- CSS -->
  <link href="assets/css/style.css" rel="stylesheet">

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="favicon.png">
</head>

<body>
<div class="topbar"><div class="container">
  <h1>Water Business Admin</h1>

  <div class="right">
    <?php if(isset($_SESSION['user_name'])): ?>
      Welcome, <?=htmlspecialchars($_SESSION['user_name'])?> | <a href="logout.php">Logout</a>
    <?php endif; ?>
  </div>

</div></div>

<div class="container main">
