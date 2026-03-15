<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <!-- 🔥 Title Added -->
    <title>login - Water System</title>

    <!-- 🔥 Favicon Added -->
    <link rel="icon" type="image/png" href="favicon.png">
</head>
<body>


<?php
session_start();
include "conn.php";

$error = "";
$success = "";

/* ==============================
   SIGNUP LOGIC
   ============================== */
if (isset($_POST['signup'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Email exists?
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Email already registered!";
    } else {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users (name, email, password) 
                  VALUES ('$name', '$email', '$hashed_password')";
        if (mysqli_query($conn, $query)) {
            $success = "Account created successfully!";
        } else {
            $error = "Signup failed!";
        }
    }
}

/* ==============================
   LOGIN LOGIC
   ============================== */
if (isset($_POST['signin'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($check) == 1) {
        $row = mysqli_fetch_assoc($check);

        if (password_verify($password, $row['password'])) {
            
            // CORRECT SESSION
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_email'] = $row['email'];
            $_SESSION['user_name'] = $row['name'];

            header("Location: index.php");
            exit();

        } else {
            $error = "Invalid email or password!";
        }
    } else {
        $error = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- SHOW ERROR & SUCCESS MESSAGES -->
<?php if ($error != "") { ?>
    <p style="color:red; text-align:center;"><?php echo $error; ?></p>
<?php } ?>
<?php if ($success != "") { ?>
    <p style="color:green; text-align:center;"><?php echo $success; ?></p>
<?php } ?>

<div class="container" id="container">

    <!-- SIGNUP -->
    <div class="form-container sign-up-container">
        <form method="POST">
            <h1>Create Account</h1>
            <span>Register using your details</span>

            <input type="text" name="name" placeholder="Name" required />
            <input type="email" name="email" placeholder="Email" required />
            <input type="password" name="password" placeholder="Password" required />

            <button type="submit" name="signup">Sign Up</button>
        </form>
    </div>

    <!-- SIGNIN -->
    <div class="form-container sign-in-container">
        <form method="POST">
            <h1>Sign in</h1>
            <span>Login to continue</span>

            <input type="email" name="email" placeholder="Email" required />
            <input type="password" name="password" placeholder="Password" required />

            <a href="forgot.php">Forgot your password?</a>
            <button type="submit" name="signin">Sign In</button>
        </form>
    </div>

    <div class="overlay-container">
        <div class="overlay">
            <div class="overlay-panel overlay-left">
                <h1>Welcome Back!</h1>
                <p>To keep connected with us please login with your info</p>
                <button class="ghost" id="signIn">Sign In</button>
            </div>
            <div class="overlay-panel overlay-right">
                <h1>Hello, Friend!</h1>
                <p>Enter your details and start your journey with us</p>
                <button class="ghost" id="signUp">Sign Up</button>
            </div>
        </div>
    </div>
</div>

<footer></footer>
<script src="file.js"></script>

</body>
</html>
