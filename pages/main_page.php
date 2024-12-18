<?php
session_start();
require_once '../includes/config.php';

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
    <?php include FILEPATH_SEARCH_PAGE_TOP_BAR; ?>
    
    <!-- Include the navigation bar -->
    <?php include FILEPATH_NAVIGATION; ?>

    <!-- Image Slider -->
    <div class="slideshow-container">
        <div class="mySlides fade">
            <img src="<?php echo FILEPATH_IMG1; ?>" style="width:100%">
        </div>
        <div class="mySlides fade">
            <img src="<?php echo FILEPATH_IMG2; ?>" style="width:100%">
        </div>
        <div class="mySlides fade">
            <img src="<?php echo FILEPATH_IMG3; ?>" style="width:100%">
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
                    <button title="Add to Wishlist" class="favorite-button" onclick="toggleFavoriteColor(this)">
                        <span class="material-symbols-outlined">favorite</span>
                    </button>
                    <form method="POST" action="<?php echo FILEPATH_CART; ?>">
                        <input type="hidden" name="book_id" value="<?php echo $row['id']; ?>">
                            <button type="submit" title="Add to Cart">
                                <span class="material-symbols-outlined">shopping_cart</span>
                            </button>
                    </form>
                    <button title="View Details" onclick="location.href='<?php echo FILEPATH_MAIN_PAGE_VIEW . '?id=' . $row['id']; ?>'">
                        <span class="material-symbols-outlined">visibility</span>
                    </button>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <script src="<?php echo FILEPATH_JS_FUNCTION; ?>"></script>
</body>
</html>

<!-- Footer -->
<?php include FILEPATH_FOOTER; ?>

<?php
mysqli_close($conn);
?>
