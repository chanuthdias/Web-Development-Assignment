<?php
session_start();
require_once '../includes/config.php';

// Example: Fetch user-specific or general data
echo "<h1>Welcome, " . htmlspecialchars($_SESSION['name']) . "!</h1>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/web242/Assigment/assets/css/view_styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
</head>
<body>

<button class="back-button" title="BackButton" onclick="location.href='<?php echo FILEPATH_MAIN_PAGE; ?>'">
    <span class="material-symbols-outlined">arrow_back</span>
</button>

<script src="<?php echo FILEPATH_JS_FUNCTION; ?>"></script>
    
</body>
</html>