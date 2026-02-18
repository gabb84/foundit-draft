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
<title>List</title>
<link rel="stylesheet" href="styles.css">
</head>

<body class="list-page">

<header class="list-header">
    <img src="image/logo.png" class="list-logo">
    <div class="list-hamburger" onclick="toggleMenu()">
        <div></div>
        <div></div>
        <div></div>
    </div>
</header>

<div class="list-overlay" id="overlay" onclick="toggleMenu()"></div>

<div class="sidebar" id="sidebar">
    ...
</div>

<div class="list-wrapper">

    <h1 class="list-title">List</h1>

    <div class="list-container">
        <form method="POST" class="list-form">

            <div class="list-section-title">Public Information</div>

            <input type="text" placeholder="Item Name" required>
            <input type="text" placeholder="Category" required>
            <input type="text" placeholder="Location Found" required>
            <input type="date" required>

            <div class="upload-label">Upload Image (Optional)</div>

            <div class="upload-box">
                <p>
                    <strong>Drag & drop images</strong>, or click to upload
                    or <span class="browse-link">browse files</span> on your computer
                </p>
            </div>

            <div class="list-section-title">Hidden Verification</div>

            <input type="text" placeholder="Question 1: What is the color of the wallet?" required>
            <input type="text" placeholder="Question 2: What brand is the wallet?" required>

            <button type="submit" class="list-submit-btn">Post</button>

        </form>
    </div>

</div>

<script>
function toggleMenu(){
    document.getElementById("sidebar").classList.toggle("active");
    document.getElementById("overlay").classList.toggle("active");
}
</script>

</body>

</html>
