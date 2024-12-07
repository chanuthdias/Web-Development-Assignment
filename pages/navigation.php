<?php
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin'; // Check if logged-in user is an admin
?>

<!-- Navigation -->
<div class="topnav" id="myTopnav">
    <a href="mainpage.php">Home</a>
    <?php if ($isAdmin): ?>
        <a href="addbook.php">Add a Book</a>
        <a href="editpage.php">Edit</a>
    <?php endif; ?>
    <a href="contact.php">Contact</a>
    <a href="about.php">About</a>
</div>
