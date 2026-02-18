<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="styles.css">

<title>Menu Page</title>

</head>

<body>

<header>
    <div class="hamburger" onclick="toggleMenu()">
        <div></div>
        <div></div>
        <div></div>
    </div>
</header>

<div class="menu-overlay" id="menuOverlay" onclick="toggleMenu()"></div>

<div class="sidebar" id="sidebar">

    <div class="profile-header">
        <div class="profile-content">
            <a href="menu.php">
            <img src="image/user.png" class="profile-pic" alt="Profile Picture">
            <div class="profile-name">Francine Panganiban</div>
            <div class="profile-email">fastdomingo@student.hau.edu.ph</div>
        </div>
    </div>

    <a href="home.php" class="menu-item">
        <img src="image/home.png"> Home
    </a>

    <a href="lost.php" class="menu-item">
        <img src="image/lost.png"> Lost
    </a>

    <a href="list.php" class="menu-item">
        <img src="image/list.png"> List
    </a>

    <a href="found.php" class="menu-item">
        <img src="image/found.png"> Found
    </a>

    <a href="profile.php" class="menu-item">
        <img src="image/profile.png"> Profile
    </a>

</div>

<div class="top-logo">
    <img src="image/menulogo.png" alt="Menu Logo">
</div>

<div class="bottom-section">
    <div class="info-image">
        <img src="image/info.png" alt="Info Graphic">
    </div>

    <div class="bottom-text">
        FoundIt is a campus-exclusive lost and found web application developed for Holy Angel University. 
        It was created to provide a centralized and secure platform where students and staff can report lost items, 
        post found belongings, and reconnect with their rightful owners efficiently. 
        By requiring HAU email authentication, the system ensures that only legitimate members of the university 
        community can access and use the platform.
    </div>
</div>

<script>
function toggleMenu(){
    document.getElementById("sidebar").classList.toggle("active");
    document.getElementById("menuOverlay").classList.toggle("active");
}
</script>

</body>
</html>
