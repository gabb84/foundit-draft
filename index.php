<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($email === "fastdomingo@student.hau.edu.ph" && $password === "123456") {
        header("Location: menu.php"); 
        exit();
    } else {
        echo "<script>alert('Invalid Email or Password');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="styles.css">
<title>Foundit - Login</title>

</head>
<body class = login>

<div class="container">

    <img src="image/logo.png" alt="Foundit Logo" class="logo">

    <form method="POST" class="login-form">

        <input type="email" name="email" placeholder="HAU Email" required>

        <div class="password-wrapper">
            <input type="password" name="password" id="password" placeholder="Enter your password" required>
            <span class="toggle-password" onclick="togglePassword()"></span>
        </div>

        <a href="https://support.google.com/mail/?hl=en#topic=7065107" target="_blank" class="forgot">
            FORGOT PASSWORD?
        </a>

        <button type="submit" class="login-btn">LOG IN</button>


    </form>

    <div class="social">
        <a href="https://myaccount.google.com/" target="_blank" class="social-btn">Google</a>
        <a href="https://account.apple.com/" target="_blank" class="social-btn">Apple</a>
    </div>

    <div class="signup">
        <div class="line"></div>
        <p>DON'T HAVE AN ACCOUNT?</p>
        <div class="line"></div>
    </div>

    <p class="create">
        CREATE ONE <a href="signup.php">HERE!</a>
    </p>

</div>

<script>
function togglePassword() {
    const password = document.getElementById("password");
    password.type = password.type === "password" ? "text" : "password";
}
</script>

</body>
</html>
