<?php
// forgot.php
session_start();
require 'conn.php';
require 'function.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $stmt = $conn->prepare("SELECT id,name FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!$user) {
        $_SESSION['msg'] = "If email exists, reset link sent.";
        header("Location: forgot.php"); exit;
    }

    $token = bin2hex(random_bytes(32));
    $expires = date('Y-m-d H:i:s', time() + 3600); // 1 hour

    $ins = $conn->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (?,?,?)");
    $ins->bind_param("iss", $user['id'], $token, $expires);
    $ins->execute();

    $resetLink = (isset($_SERVER['HTTPS']) ? "https://" : "http://") . $_SERVER['HTTP_HOST']
                 . dirname($_SERVER['REQUEST_URI']) . "/reset.php?token=" . $token;

    $body = "<h3>Password reset request</h3>
             <p>Hello {$user['name']},</p>
             <p>Click link to reset (valid 1 hour):</p>
             <p><a href='$resetLink'>$resetLink</a></p>";

    sendMail($email, "Password reset", $body);

    $_SESSION['msg'] = "If email exists, reset link sent.";
    header("Location: forgot.php"); exit;
}
?>
<!-- minimal forgot form -->
<!doctype html><html><head><meta charset="utf-8"><title>Forgot</title></head><body>
<?php if(!empty($_SESSION['msg'])) { echo "<p>".$_SESSION['msg']."</p>"; unset($_SESSION['msg']); } ?>
<form method="post">
  <label>Email</label><br>
  <input type="email" name="email" required><br><br>
  <button type="submit">Send Reset Link</button>
</form>
</body></html>
