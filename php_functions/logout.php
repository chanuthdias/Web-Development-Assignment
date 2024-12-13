<?php
    session_start();
    require_once '../includes/config.php';

    // Destroy all session variables and the session itself
    session_unset();
    session_destroy();

    // Prevent browser caching
    header("Cache-Control: no-cache, no-store, must-revalidate");
    header("Pragma: no-cache");
    header("Expires: 0");

    // Redirect to login page
    header("Location: " . FILEPATH_LOGIN);

    exit();
?>
