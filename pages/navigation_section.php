<?php
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin'; // Check if logged-in user is an admin
?>

<!-- Navigation -->
<div class="topnav" id="myTopnav">
    <a href="<?php echo FILEPATH_MAIN_PAGE; ?>">Home</a>
    <?php if ($isAdmin): ?>
        <a href="<?php echo FILEPATH_ADD_BOOK; ?>">Add a Book</a>
        <a href="<?php echo FILEPATH_EDIT_PAGE; ?>">Edit</a>
    <?php endif; ?>
    <a href="<?php echo FILEPATH_CONTACT_PAGE; ?>">Contact</a>
    <a href="<?php echo FILEPATH_ABOUT_PAGE; ?>">About</a>
</div>



