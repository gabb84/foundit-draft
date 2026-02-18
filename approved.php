<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Claim Submitted</title>
<link rel="stylesheet" href="styles.css">
</head>

<body class="approved-page">

<header class="approved-header">
    <img src="image/logo.png" class="approved-logo">
    <div class="approved-hamburger" onclick="toggleMenu()">
        <div></div>
        <div></div>
        <div></div>
    </div>
</header>

<div class="overlay" id="overlay" onclick="toggleMenu()"></div>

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

<div class="approved-container">

<h1 class="approved-title">Claim</h1>

<img src="image/approved.png" class="approved-icon" alt="Success">

<div class="approved-big-message">
Your claim has been sent to the finder for review.
</div>

<div class="approved-info-text">
You will receive a notification once the finder makes a decision.<br><br>
If approved, the finder will contact you through your 
<a href="https://outlook.office365.com/mail/?realm=hau.gr&vd=autodiscover">HAU email</a>.
</div>

<a href="browse.php" class="approved-return-btn">Return to Browse</a>

</div>

<script>
function toggleMenu(){
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");

    sidebar.classList.toggle("active");
    overlay.classList.toggle("active");
}

</script>

</body>
</html>
