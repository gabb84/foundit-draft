<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="styles.css">
<title>FoundIt - Home</title>
<link rel="stylesheet" href="styles.css">

</head>

<body class="menu-page">


<div class="overlay"></div>

<header>
    
    <img src="image/menulogo.png" class="logo">
    <div class="hamburger" onclick="toggleMenu()">
        <div></div>
        <div></div>
        <div></div>
    </div>
</header>

<div class="menu-overlay" id="menuOverlay" onclick="toggleMenu()"></div>

<div class="sidebar" id="sidebar">

    <div class="profile-header">
        <div class="bell">🔔</div>

        <div class="profile-content">
            <a href="menu.php">
                <img src="image/user.png" class="profile-pic" alt="Profile Picture">
                <div class="profile-name">Francine Panganiban</div>
                <div class="profile-email">fastdomingo@student.hau.edu.ph</div>
            </a>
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

<div class="content">
    <div>
        <img src="image/menufoundit.png" class="hero-image" alt="Lost Something Banner">
        <p>Post lost items, browse found belongings, and get back what’s yours—fast and easy!</p>
    </div>
</div>

<script>
function toggleMenu(){
    document.getElementById("sidebar").classList.toggle("active");
}
</script>

</body>
</html>
