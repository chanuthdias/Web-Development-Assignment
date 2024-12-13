<?php
session_start();
require_once '../includes/config.php';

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
    <?php include FILEPATH_OTHER_PAGES_TOP_BAR; ?>

    <!-- Include the navigation bar -->
    <?php include FILEPATH_NAVIGATION; ?>

    <!-- Main Content -->
    <div class="content">
        <h1>ABOUT PAGE</h1>
        <p>Welcome to the About Page! This is where you see information about our website or company.</p>
    </div>

    <!-- Footer -->
    <?php include FILEPATH_FOOTER; ?>
</body>
</html>
