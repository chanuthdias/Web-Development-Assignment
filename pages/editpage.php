<?php
session_start();
include '../includes/dbconf.php'; // Include database connection configuration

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
    <title>EDIT</title>
    <link rel="stylesheet" href="/web242/Assigment/assets/css/editpage_styles.css">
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
            <div title="Like">
                <span class="material-symbols-outlined">favorite</span>
                <span>0</span>
            </div>
            <div title="Cart">
                <span class="material-symbols-outlined">shopping_cart</span>
                <span>0</span>
            </div>

            <div title="User">
                <span class="material-symbols-outlined">account_circle</span>
            </div>
        </div>
    </div>

    <!-- Include the navigation bar -->
    <?php include 'navigation.php'; ?>

    <!-- Main Content -->
    <div class="content">
        <!-- Books Display -->
        <div class="books-container">
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="book-card">
                    <img src="<?php echo $row['book_cover']; ?>" alt="Book Cover">
                    <h3><?php echo $row['title']; ?></h3>
                    <div class="book-actions">
                        <button title="edit" onclick="location.href='editbook.php?id=<?php echo $row['id']; ?>'">
                            <span class="material-symbols-outlined">edit</span>
                        </button>
                        <button 
                            title="delete" 
                            onclick="confirmDelete(<?php echo $row['id']; ?>)">
                            <span class="material-symbols-outlined">delete</span>
                        </button>
                        <script>
                            function confirmDelete(bookId) {
                                if (confirm('Are you sure you want to delete this book?')) {
                                    // Redirect to the delete PHP script if confirmed
                                    location.href = `deletebook.php?id=${bookId}`;
                                }
                                // Do nothing if the user cancels
                            }
                        </script>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'footer.php'; ?>
</body>
</html>

<?php if (isset($_GET['message'])): ?>
    <script>
        alert('<?php echo htmlspecialchars($_GET['message']); ?>');
    </script>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <script>
        alert('<?php echo htmlspecialchars($_GET['error']); ?>');
    </script>
<?php endif; ?>