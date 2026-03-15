<?php
// register.php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    if (!$name || !$email || !$pass) {
        $_SESSION['msg'] = "Please fill all fields.";
        header("Location: login.php"); exit;
    }

    // check existing
    $stmt = $conn->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $_SESSION['msg'] = "Email already registered.";
        header("Location: login.php"); exit;
    }

    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $ins = $conn->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
    $ins->bind_param("sss", $name, $email, $hash);
    if ($ins->execute()) {
        $_SESSION['msg'] = "Account created. You can sign in now.";
        header("Location: login.php"); exit;
    } else {
        $_SESSION['msg'] = "DB error.";
        header("Location: login.php"); exit;
    }
}
