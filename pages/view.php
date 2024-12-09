<?php
include '../includes/dbconf.php'; // Include database connection configuration

    // Check if 'id' parameter is present in the URL
    if (isset($_GET['id'])) {
        $book_id = $_GET['id'];
        
        // Fetch book details from the database
        $sql = "SELECT * FROM books WHERE id = $book_id";
        $result = mysqli_query($conn, $sql);

        if (!$result) {
            die("Error fetching book details: " . mysqli_error($conn));
        }

        $book = mysqli_fetch_assoc($result);
    } else {
        die("Book ID not specified.");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VIEW DETAILS</title>
    <link rel="stylesheet" href="/web242/Assigment/assets/css/view_styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
</head>
<body>
    <button class="back-button" title="BackButton" onclick="location.href='mainpage.php'">
        <span class="material-symbols-outlined">arrow_back</span>
    </button>

    <!-- Book Details -->
    <div class="book-details-container">
        <img src="<?php echo $book['book_cover']; ?>" alt="Book Cover">
        <h1><?php echo "TITLE: " . htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8'); ?></h1>
        <p><strong>author:</strong> <?php echo htmlspecialchars($book['author'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>ISBN:</strong> <?php echo htmlspecialchars($book['ISBN'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>Publication Year:</strong> <?php echo htmlspecialchars($book['publication_year'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>Publisher:</strong> <?php echo htmlspecialchars($book['publisher'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>Category:</strong> <?php echo htmlspecialchars($book['category'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>Number of Copies:</strong> <?php echo htmlspecialchars($book['number_of_copies'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>Price:</strong> <?php echo htmlspecialchars($book['price'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>Language:</strong> <?php echo htmlspecialchars($book['language'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>Pages:</strong> <?php echo htmlspecialchars($book['pages'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($book['description'], ENT_QUOTES, 'UTF-8')); ?></p>
    </div>

    <script src="../assets/js/function.js"></script>
</body>
</html>

<?php include 'footer.php'; ?>

<?php
mysqli_close($conn);
?>