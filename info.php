<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            <img src="image/user.png" class="profile-pic">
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
    <img src="image/menulogo.png">
</div>

<div class="bottom-section">

    <div class="info-image">
        <img src="image/info.png">
    </div>

    <div class="bottom-text">
        FoundIt is a campus-exclusive lost and found web application developed for Holy Angel University. 
        It was created to provide a centralized and secure platform where students and staff can report lost items, 
        post found belongings, and reconnect with their rightful owners efficiently. 
        By requiring HAU email authentication, the system ensures that only legitimate members of the university 
        community can access and use the platform.
    </div>

    <!-- WHY SECTION -->
    <div class="why-section">
        <div class="why-title">Why FoundIt Was Created</div>

        <div class="why-container">
            <div class="why-image">
                <img src="image/why.png" alt="Why FoundIt">
            </div>

            <div class="why-text">
                Losing personal belongings on campus is common, and traditional lost-and-found processes are often unorganized, slow, and difficult to track. FoundIt addresses these challenges by offering a structured digital system that improves accessibility, security, and communication. The platform features a hidden verification mechanism that helps validate ownership before claims are approved, reducing false claims and enhancing trust among users. In addition, a built-in notification system keeps users informed about claim requests and updates in real time.
            </div>
        </div>
    </div>

</div>

<!-- HOW IT WORKS SECTION -->
<div class="how-wrapper">

<br><br><br><br>
    <div class="how-title-box">
        HOW IT WORKS
    </div>

    <div class="how-item">
        <h4>List</h4>
        <p>
            If you find a lost item within Holy Angel University, you can post it in the List tab by providing the item’s public details and setting hidden verification questions. Once submitted, the system automatically generates a unique Item ID (e.g., FI-001), and the item becomes visible in the Browse tab.
        </p>
    </div>

    <div class="how-item">
        <h4>Browse</h4>
        <p>
            Students who have lost an item can explore the Browse tab to view all available found items. Each listing includes a unique ID and a claim button. Users may either click the claim button directly or manually enter the item ID in the Claim tab.
        </p>
    </div>

    <div class="how-item">
        <h4>Claim & Verify</h4>
        <p>
            To claim an item, the user must answer the hidden verification questions created by the finder. All claims are sent to the finder for review. The finder can accept, reject, or notify the claimant that they will reach out through HAU email. Multiple claims are allowed, but only one can be approved at a time. If necessary, the finder may reopen a claim before the item is archived.
        </p>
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
