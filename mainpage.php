<?php
    include 'dbconf.php'; // Include database connection configuration

    // Fetch book data from the database
    $sql = "SELECT id, title, price, book_cover FROM books";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Error fetching books: " . mysqli_error($conn));
    }
?>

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
        <a href="mainpage.php">Home</a>
        <a href="addbook.php">Add a Book</a>
        <a href="contact.php">Contact</a>
        <a href="about.php">About</a>
        </a>
    </div>

    <!-- Image Slider -->

    <div class="slideshow-container">

        <div class="mySlides fade">
            <img src="images/images1.jpg" style="width:100%">
            <div class="text">Caption One</div>
        </div>

        <div class="mySlides fade">
            <img src="images/images2.jpg" style="width:100%">
            <div class="text">Caption Two</div>
        </div>

        <div class="mySlides fade">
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

    <!-- Books Display -->
    <div class="books-container">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="book-card">
                <img src="<?php echo $row['book_cover']; ?>" alt="Book Cover">
                <h3><?php echo $row['title']; ?></h3>
                <div class="price">
                    <span>LKR <?php echo number_format($row['price'], 2); ?></span>
                </div>
                <div class="book-actions">
                    <button title="Add to Wishlist">
                        <span class="material-symbols-outlined">favorite</span>
                    </button>
                    <button title="Add to Cart">
                        <span class="material-symbols-outlined">shopping_cart</span>
                    </button>
                    <button title="View Details" onclick="location.href='view.php?id=<?php echo $row['id']; ?>'">
                        <span class="material-symbols-outlined">visibility</span>
                    </button>

                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <script src="function.js"></script>
</body>
</html>

<?php
mysqli_close($conn);
?>
