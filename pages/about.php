<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ABOUT</title>
    <link rel="stylesheet" href="/web242/Assigment/assets/css/mainpage_styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="logo">
            <img src="../assets/images/logo.png" alt="Logo">
            <span>Company Name</span>
        </div>
        <div class="search-bar">
            <input type="text" placeholder="Search">
            <button title="Search">
                <span class="material-symbols-outlined">search</span>
            </button>
        </div>
        <div class="icons">
            <div title="Like">
                <span class="material-symbols-outlined">favorite</span>
                <span>0</span>
            </div>
            <div title="Cart">
                <span class="material-symbols-outlined">shopping_cart</span>
                <span>0</span>
            </div>

            <div title="User">
                <span class="material-symbols-outlined">account_circle</span>
            </div>
        </div>
    </div>

    <!-- Include the navigation bar -->
    <?php include 'navigation.php'; ?>

    <!-- Main Content -->
    <div class="content">
        <h1>ABOUT PAGE</h1>
        <p>Welcome to the About Page! This is where you see information about our website or company.</p>
    </div>

    <!-- Footer -->
    <?php include 'footer.php'; ?>
</body>
</html>
