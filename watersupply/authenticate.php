<?php
// authenticate.php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    $stmt = $conn->prepare("SELECT id,name,password FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $r = $stmt->get_result()->fetch_assoc();
    if ($r && password_verify($pass, $r['password'])) {
        // login ok
        $_SESSION['user_id'] = $r['id'];
        $_SESSION['user_name'] = $r['name'];
        header("Location: dashboard.php"); // change to your dashboard
        exit;
    } else {
        $_SESSION['msg'] = "Invalid credentials.";
        header("Location: login.php"); exit;
    }
}
