<?php
session_start();

$username = $password = "";
$usernameErr = $passwordErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (empty($_POST["username"])) {
        $usernameErr = "Please enter your username";
    } else {
        $username = trim($_POST["username"]);
        if (!preg_match("/^[A-Za-z0-9_]{5,10}$/", $username)) {
            $usernameErr = "Invalid username format";
        }
    }

    if (empty($_POST["password"])) {
        $passwordErr = "Please enter your password";
    } else {
        $password = $_POST["password"];
        if (!preg_match("/^[A-Za-z0-9!@#$%^&*]{7,15}$/", $password)) {
            $passwordErr = "Invalid password format";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Login Page</title>
</head>

<body>
    <div class="login">
        <h2>Login</h2>
        <form method="POST" action="login.php" novalidate>
            <input type="text" name="username" placeholder="Username" value="<?php echo htmlspecialchars($username); ?>">
            <span class="error"><?php echo $usernameErr; ?></span>

            <input type="password" name="password" placeholder="Password">
            <span class="error"><?php echo $passwordErr; ?></span>

            <div class="check">
                <label><input type="checkbox" name="remember">Remember me</label>
                <a href="#" class="forgot">Forgot Password?</a>
            </div>

            <button type="submit">Login</button>

            <div class="register">
                <p>Don't have an account? <a href="register.php" class="register-link">Register here</a></p>
            </div>
        </form>
    </div>
</body>

</html>