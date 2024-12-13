<?php
// Database connection
include '../includes/dbconf.php';
require_once '../includes/config.php';

// Get the search query
$query = isset($_GET['query']) ? $conn->real_escape_string($_GET['query']) : '';

// Fetch results from the database
$sql = "SELECT * FROM books WHERE title LIKE '%$query%'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/web242/Assigment/assets/css/search_styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    <title>Search Results</title>
    <button class="back-button" title="BackButton" onclick="location.href='<?php echo FILEPATH_MAIN_PAGE; ?>'">
        <span class="material-symbols-outlined">arrow_back</span>
    </button>
</head>
<body>
    <div class="container">
        <h1>Search Results</h1>
        <div class="books-container">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="book-card">
                        <img src="<?php echo htmlspecialchars($row['book_cover']); ?>" alt="Book Cover">
                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                        <div class="price">
                            <span>LKR <?php echo number_format($row['price'], 2); ?></span>
                        </div>
                        <div class="book-actions">
                            <button title="Add to Wishlist">
                                <span class="material-symbols-outlined">favorite</span>
                            </button>
                            <form method="POST" action="<?php echo FILEPATH_CART; ?>">
                                <input type="hidden" name="book_id" value="<?php echo htmlspecialchars($row['id']); ?>">
                                <button type="submit" title="Add to Cart">
                                    <span class="material-symbols-outlined">shopping_cart</span>
                                </button>
                            </form>
                            <button title="View Details" onclick="location.href='<?php echo FILEPATH_SEARCH_PAGE_VIEW . '?id=' . htmlspecialchars($row['id']); ?>'">
                                <span class="material-symbols-outlined">visibility</span>
                            </button>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No results found for "<?php echo htmlspecialchars($query); ?>"</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
