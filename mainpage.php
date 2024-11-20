<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Bar with Slider</title>
    <link rel="stylesheet" href="mainpage_styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="logo">
            <img src="https://via.placeholder.com/40" alt="Logo">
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

            <!-- <div class="dropdown" title="Menu">
                <span class="material-symbols-outlined">expand_more</span>
            </div> -->

            <div title="User">
                <span class="material-symbols-outlined">account_circle</span>
            </div>
        </div>
    </div>

    <div class="topnav" id="myTopnav">
        <a href="#home">Home</a>
        <a href="#contact">Contact</a>
        <a href="#about">About</a>
        <a href="javascript:void(0);" class="icon" onclick="myFunction()">
        <i class="fa fa-bars"></i>
        </a>
    </div>

    <!-- Image Slider -->

    <div class="slideshow-container">

        <div class="mySlides fade">
            <div class="numbertext">1 / 3</div>
            <img src="images/images1.jpg" style="width:100%">
            <div class="text">Caption One</div>
        </div>

        <div class="mySlides fade">
            <div class="numbertext">2 / 3</div>
            <img src="images/images2.jpg" style="width:100%">
            <div class="text">Caption Two</div>
        </div>

        <div class="mySlides fade">
            <div class="numbertext">3 / 3</div>
            <img src="images/images3.jpg" style="width:100%">
            <div class="text">Caption Three</div>
        </div>

    </div>
    <br>

    <div style="text-align:center">
    <span class="dot"></span> 
    <span class="dot"></span> 
    <span class="dot"></span> 
    </div>

    <script src="function.js"></script>
</body>
</html>
