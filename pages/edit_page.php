<?php
session_start();
include '../includes/dbconf.php';
require_once '../includes/config.php';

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
    <title>Edit</title>
    <link rel="stylesheet" href="/web242/Assigment/assets/css/editpage_styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
</head>
<body>
    <!-- Top Bar -->
    <?php include FILEPATH_OTHER_PAGES_TOP_BAR; ?>

    <!-- Include the navigation bar -->
    <?php include FILEPATH_NAVIGATION; ?>

    <!-- Main Content -->
    <div class="content">
        <!-- Books Display -->
        <div class="books-container">
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="book-card">
                    <!-- Check if book cover exists -->
                    <img src="<?php echo htmlspecialchars($row['book_cover'], ENT_QUOTES, 'UTF-8'); ?>" alt="Book Cover">
                    <h3><?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <div class="book-actions">
                        <button title="Edit" onclick="location.href='<?php echo FILEPATH_EDIT_BOOK . '?id=' . $row['id']; ?>'">
                            <span class="material-symbols-outlined">edit</span>
                        </button>
                        <button title="Delete" onclick="confirmDelete(<?php echo $row['id']; ?>)">
                            <span class="material-symbols-outlined">delete</span>
                        </button>
                        <script>
                            function confirmDelete(bookId) {
                                if (confirm('Are you sure you want to delete this book?')) {
                                    // Redirect to the delete PHP script if confirmed
                                    location.href = `<?php echo FILEPATH_DELETE_BOOK; ?>?id=${bookId}`;

                                }
                            }
                        </script>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Footer -->
    <?php include FILEPATH_FOOTER; ?>
</body>
</html>

<?php if (isset($_GET['message'])): ?>
    <script>
        alert('<?php echo htmlspecialchars($_GET['message'], ENT_QUOTES, 'UTF-8'); ?>');
    </script>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <script>
        alert('<?php echo htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8'); ?>');
    </script>
<?php endif; ?>
