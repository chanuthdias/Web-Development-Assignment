<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

include '../includes/dbconf.php';

$sql = "SELECT id, title, price, book_cover FROM books";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOME</title>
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
            <div title="Like" class="Like">
                <a href="like.php" style="text-decoration: none; color: inherit;">
                <span class="material-symbols-outlined">favorite</span>
                </a>
                <span>0</span>
            </div>
            <div title="Cart" class="Cart">
                <a href="cart.php" style="text-decoration: none; color: inherit;">
                    <span class="material-symbols-outlined">shopping_cart</span>
                </a>
                <span>0</span>
            </div>
            <div title="User" class="User">
                <a href="user.php" style="text-decoration: none; color: inherit;">
                    <span class="material-symbols-outlined">account_circle</span>
                </a>
            </div>
            <div title="Logout" class="logout">
                <a href="logout.php" style="text-decoration: none; color: inherit;">
                    <span class="material-symbols-outlined">logout</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Include the navigation bar -->
    <?php include 'navigation.php'; ?>

    <!-- Image Slider -->
    <div class="slideshow-container">
        <div class="mySlides fade">
            <img src="../assets/images/img1.jpg" style="width:100%">
        </div>
        <div class="mySlides fade">
            <img src="../assets/images/img2.jpg" style="width:100%">
        </div>
        <div class="mySlides fade">
            <img src="../assets/images/img3.jpg" style="width:100%">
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
                    <form method="POST" action="cart.php">
                        <input type="hidden" name="book_id" value="<?php echo $row['id']; ?>">
                            <button type="submit" title="Add to Cart">
                                <span class="material-symbols-outlined">shopping_cart</span>
                            </button>
                    </form>
                    <button title="View Details" onclick="location.href='view.php?id=<?php echo $row['id']; ?>'">
                        <span class="material-symbols-outlined">visibility</span>
                    </button>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <script src="../assets/js/function.js"></script>
</body>
</html>

<?php include 'footer.php'; ?>

<?php
mysqli_close($conn);
?>
