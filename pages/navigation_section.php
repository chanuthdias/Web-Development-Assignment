<?php
// Start the session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if the user is an admin
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

// Get the current page name
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!-- Navigation -->
<div class="topnav" id="myTopnav">
    <a href="<?php echo FILEPATH_MAIN_PAGE; ?>" 
       class="<?php echo ($currentPage == basename(FILEPATH_MAIN_PAGE)) ? 'active' : ''; ?>">
       Home
    </a>
    <?php if ($isAdmin): ?>
        <a href="<?php echo FILEPATH_ADD_BOOK; ?>" 
           class="<?php echo ($currentPage == basename(FILEPATH_ADD_BOOK)) ? 'active' : ''; ?>">
           Add a Book
        </a>
        <a href="<?php echo FILEPATH_EDIT_PAGE; ?>" 
           class="<?php echo ($currentPage == basename(FILEPATH_EDIT_PAGE)) ? 'active' : ''; ?>">
           Edit
        </a>
    <?php endif; ?>
    
    <a href="<?php echo FILEPATH_CONTACT_PAGE; ?>" 
       class="<?php echo ($currentPage == basename(FILEPATH_CONTACT_PAGE)) ? 'active' : ''; ?>">
       Contact
    </a>
    <a href="<?php echo FILEPATH_ABOUT_PAGE; ?>" 
       class="<?php echo ($currentPage == basename(FILEPATH_ABOUT_PAGE)) ? 'active' : ''; ?>">
       About
    </a>
</div>
