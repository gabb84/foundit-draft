<?php
$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $subject = trim($_POST["subject"]);
    $message = trim($_POST["message"]);

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = "All fields are required.";
    } 
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    }
    elseif (!str_contains($email, "@hau.edu.ph")) {
        $error = "Please use your HAU email.";
    } 
    else {
        $success = "Message sent successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us</title>
<link rel="stylesheet" href="styles.css">
</head>

<body class="contact-wrapper">

<!-- HEADER -->
<div class="contact-header">
    <img src="image/logo.png" class="contact-logo">
    <div class="contact-hamburger" onclick="toggleMenu()">
        <div></div>
        <div></div>
        <div></div>
    </div>
</div>

<!-- SIDEBAR -->
<div class="menu-overlay" id="menuOverlay" onclick="toggleMenu()"></div>

<div class="sidebar" id="sidebar">
    <div class="profile-header">
        <div class="bell">🔔</div>
        <div class="profile-content">
            <a href="menu.php">
                <img src="image/user.png" class="profile-pic">
                <div class="profile-name">Francine Panganiban</div>
                <div class="profile-email">fastdomingo@student.hau.edu.ph</div>
            </a>
        </div>
    </div>

    <a href="home.php" class="menu-item"><img src="image/home.png"> Home</a>
    <a href="browse.php" class="menu-item"><img src="image/lost.png"> Browse</a>
    <a href="list.php" class="menu-item"><img src="image/list.png"> List</a>
    <a href="claim.php" class="menu-item"><img src="image/found.png"> Claim</a>
    <a href="profile.php" class="menu-item"><img src="image/profile.png"> Profile</a>
    <a href="contactus.php" class="menu-item"><img src="image/contact.png"> Contact Us</a>
</div>

<!-- CONTENT -->
<div class="contact-container">

    <h1 class="contact-title">Contact Us</h1>

    <p class="contact-description">
        FoundIt is a web-based system developed by BSIT students of Holy Angel University 
        as part of an academic project. The team collaborated in system planning, 
        development, database design, and user interface implementation to create a 
        functional and secure campus lost-and-found platform.
    </p>

    <div class="contact-info-box">
        📧 foundit@hau.edu.ph
    </div>

    <div class="contact-info-box">
        📍 Holy Angel University, Angeles City
    </div>

    <h2 class="contact-subtitle">Contact Form</h2>

    <?php if($success): ?>
        <div class="contact-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <?php if($error): ?>
        <div class="contact-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" class="contact-form">
        <input type="text" name="name" placeholder="Name" class="contact-input" required>
        <input type="email" name="email" placeholder="HAU Email *" class="contact-input" required>
        <input type="text" name="subject" placeholder="Subject" class="contact-input" required>
        <textarea name="message" rows="5" placeholder="Message" class="contact-textarea" required></textarea>
        <button type="submit" class="contact-button">Send</button>
    </form>

</div>

<script>
function toggleMenu(){
    document.getElementById("sidebar").classList.toggle("active");
    document.getElementById("menuOverlay").classList.toggle("active");
}
</script>

</body>
</html>
