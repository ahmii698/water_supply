<?php
// reset.php
session_start();
require 'conn.php';

$token = $_GET['token'] ?? '';
if (!$token) exit('Invalid token');

$stmt = $conn->prepare("SELECT pr.id, pr.user_id, pr.expires_at, pr.used, u.email FROM password_resets pr JOIN users u ON pr.user_id=u.id WHERE pr.token=? LIMIT 1");
$stmt->bind_param("s", $token);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if (!$row) exit('Invalid token');
if ($row['used']) exit('Token already used');
if (new DateTime() > new DateTime($row['expires_at'])) exit('Token expired');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $p1 = $_POST['password'];
    $p2 = $_POST['password2'];
    if ($p1 !== $p2) $err = "Passwords do not match.";
    else {
        $hash = password_hash($p1, PASSWORD_DEFAULT);
        $u = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $u->bind_param("si", $hash, $row['user_id']);
        $u->execute();

        $mark = $conn->prepare("UPDATE password_resets SET used=1 WHERE id=?");
        $mark->bind_param("i", $row['id']);
        $mark->execute();

        $_SESSION['msg'] = "Password updated, you can login now.";
        header("Location: login.php"); exit;
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Reset</title></head><body>
<?php if(!empty($err)) echo "<p style='color:red;'>$err</p>"; ?>
<form method="post">
  <label>New Password</label><br><input type="password" name="password" required><br>
  <label>Confirm Password</label><br><input type="password" name="password2" required><br><br>
  <button type="submit">Set New Password</button>
</form>
</body></html>
