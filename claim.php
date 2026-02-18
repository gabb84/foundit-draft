<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
    header("Location: approved.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Claim Item</title>
<link rel="stylesheet" href="styles.css">
</head>

<body class="claim-page-wrapper">

<!-- HEADER -->
<div class="claim-page-header">
    <img src="image/logo.png" class="claim-page-logo">
    <div class="claim-page-hamburger" onclick="toggleMenu()">
        <div></div>
        <div></div>
        <div></div>
    </div>
</div>

<div class="overlay" id="overlay" onclick="toggleMenu()"></div>

<!-- SIDEBAR (UNCHANGED) -->
<div class="sidebar" id="sidebar">

    <div class="profile-header">
        <div class="profile-content">
            <a href="menu.php">
                <img src="image/user.png" class="profile-pic">
                <div class="profile-name">Francine Panganiban</div>
                <div class="profile-email">fastodomingo@student.hau.edu.ph</div>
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

<!-- MAIN CONTENT -->
<div class="claim-page-container">

<h1 class="claim-page-title">Claim</h1>

<div class="claim-page-search-box">
    <input type="text" placeholder="Enter Item ID here..." class="claim-page-search-input">
</div>

<div class="claim-page-summary">
    <h3>Item Summary</h3>
    <p><strong>Item Name:</strong> Tumbler</p>
    <p><strong>Location Found:</strong> SJH 2nd Floor</p>
    <p><strong>Date Found:</strong> February 17, 2026 – 9:05 AM</p>
</div>

<div class="claim-page-instructions">
    To claim this item, please answer the verification questions below accurately.<br><br>
    Your responses will be reviewed by the finder.<br><br>
    Submitting this form <strong>does not automatically approve</strong> your claim.
</div>

<form method="POST" class="claim-page-form">

<div class="claim-page-question">
    <label>Question 1: What is the color of the tumbler?</label>
    <textarea rows="3" required class="claim-page-textarea"></textarea>
</div>

<div class="claim-page-question">
    <label>Question 2: What size is the tumbler (in oz)?</label>
    <textarea rows="3" required class="claim-page-textarea"></textarea>
</div>

<div class="claim-page-question">
    <label>Question 3: Does it have stickers (specify)?</label>
    <textarea rows="3" required class="claim-page-textarea"></textarea>
</div>

<button type="submit" class="claim-page-submit-btn">Send Answers</button>

</form>

</div>

<script>
function toggleMenu(){
    document.getElementById("sidebar").classList.toggle("active");
    document.getElementById("overlay").classList.toggle("active");
}
</script>

</body>
</html>
