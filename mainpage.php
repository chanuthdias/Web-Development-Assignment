<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Bar Example</title>
    <link rel="stylesheet" href="mainpage_styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <!-- Logo Section -->
        <div class="logo">
            <img src="https://via.placeholder.com/40" alt="Logo">
            <span>Company Name</span>
        </div>

        <!-- Search Bar -->
        <div class="search-bar">
            <input type="text" placeholder="Search">
            <button title="Search">
                <span class="material-symbols-outlined">search</span>
            </button>
        </div>

        <!-- Icons -->
        <div class="icons">
            <div title="Like">
                <span class="material-symbols-outlined">favorite</span>
                <span>0</span>
            </div>
            <div title="Cart">
                <span class="material-symbols-outlined">shopping_cart</span>
                <span>0</span>
            </div>
            <div class="dropdown" title="Menu">
                <span class="material-symbols-outlined">expand_more</span>
            </div>
        </div>
    </div>
</body>
</html>
