<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $password = $_POST['password'];

    if (strlen($password) >= 6) {
        header("Location: menu.php"); 
        exit();
    } else {
        echo "<script>alert('Password must be at least 6 characters');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="styles.css">
<title>Sign Up - Foundit</title>



</head>
<body class = signup>

<div class="wrapper">

    <img src="image/logo.png" class="logo" alt="Foundit Logo">

    <div class="card">

        <h1>Create an Account</h1>
        <p>Already have an account? <a href="index.php">Log in</a></p><br>

        <form method="POST">

            <div class="name-row">
                <input type="text" name="fname" placeholder="First Name" required>
                <input type="text" name="lname" placeholder="Last Name" required>
            </div>

            <input type="email" name="email" placeholder="HAU Email" required>

            <div class="password-wrapper">
                <input type="password" name="password" id="password" placeholder="Enter your password" required>
                <span class="toggle-password" onclick="togglePassword()">👁</span>
            </div>

            <div class="terms">
                <input type="checkbox" name="terms" required>
                <label>I agree to the <a href="https://www.hau.edu.ph/services/newstudent-guide">Terms & Conditions</a></label>
            </div>

            <button type="submit" class="signup-btn">SIGN UP</button>

        </form>

        <div class="divider">
            <span>or register with</span>
        </div>

        <div class="social">
            <a href="https://myaccount.google.com" target="_blank" class="social-btn">Google</a>
            <a href="https://account.apple.com/" target="_blank" class="social-btn">Apple</a>
        </div>

    </div>

</div>

<script>
function togglePassword() {
    const password = document.getElementById("password");
    password.type = password.type === "password" ? "text" : "password";
}
</script>

</body>
</html>
