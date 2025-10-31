<?php

$username = $email = $password = $confirm_password = "";
$usernameErr = $emailErr = $passwordErr = $confirm_passwordErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (empty($_POST["username"])) {
        $usernameErr = "Please enter a username";
    } else {
        $username = trim($_POST["username"]);
        if (!preg_match("/^[A-Za-z0-9_]{5,10}$/", $username)) {
            $usernameErr = "Username must be 5 characters";
        }
    }

    if (empty($_POST["email"])) {
        $emailErr = "Please enter your email";
    } else {
        $email = trim($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        }
    }

    if (empty($_POST["password"])) {
        $passwordErr = "Please provide a password";
    } else {
        $password = $_POST["password"];
        if (!preg_match("/^[A-Za-z0-9!@#$%^&*]{7,15}$/", $password)) {
            $passwordErr = "Password must be 7 characters long";
        }
    }

    if (empty($_POST["confirm_password"])) {
        $confirm_passwordErr = "Please confirm your password";
    } else {
        $confirm_password = $_POST["confirm_password"];
        if ($password !== $confirm_password) {
            $confirm_passwordErr = "Passwords do not match";
        }
    }

    if (empty($usernameErr) && empty($emailErr) && empty($passwordErr) && empty($confirm_passwordErr)) {
        echo "<script>alert('Registration successful! You can now login.'); window.location.href='login.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Register</title>
</head>

<body>
    <div class="create">
        <h2>Create Account</h2>
        <form method="POST" action="register.php" novalidate>
            <input type="text" name="username" placeholder="Username" value="<?php echo htmlspecialchars($username); ?>">
            <span class="error"><?php echo $usernameErr; ?></span>

            <input type="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($email); ?>">
            <span class="error"><?php echo $emailErr; ?></span>

            <input type="password" name="password" placeholder="Password">
            <span class="error"><?php echo $passwordErr; ?></span>

            <input type="password" name="confirm_password" placeholder="Confirm Password">
            <span class="error"><?php echo $confirm_passwordErr; ?></span>

            <button type="submit">Register</button>

            <div class="Login">
                <p>Already have an account? <a href="login.php" class="login-link">Login Here</a></p>
            </div>
        </form>
    </div>
</body>

</html>