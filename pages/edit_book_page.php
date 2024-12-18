<?php
include '../includes/dbconf.php';
require_once '../includes/config.php';

// Check if an ID is provided
if (isset($_GET['id'])) {
    $bookId = intval($_GET['id']);

    // Fetch the existing data from the database
    $sql = "SELECT * FROM books WHERE id = $bookId";
    $result = $conn->query($sql);
    $book = $result->fetch_assoc();

    if (!$book) {
        die("Book not found.");
    }
} else {
    die("Invalid request.");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $isbn = $_POST['isbn'];
    $publicationYear = $_POST['publication_year'];
    $publisher = $_POST['publisher'];
    $category = $_POST['category'];
    $numberOfCopies = $_POST['number_of_copies'];
    $price = $_POST['price'];
    $language = $_POST['language'];
    $pages = $_POST['pages'];
    $description = $_POST['description'];
    $bookCover = $book['book_cover']; // Initialize with current value

    // Check if any field has changed
    $hasChanges = (
        $title !== $book['title'] ||
        $author !== $book['author'] ||
        $isbn !== $book['ISBN'] ||
        $publicationYear !== $book['publication_year'] ||
        $publisher !== $book['publisher'] ||
        $category !== $book['category'] ||
        $numberOfCopies !== $book['number_of_copies'] ||
        $price !== $book['price'] ||
        $language !== $book['language'] ||
        $pages !== $book['pages'] ||
        $description !== $book['description'] ||
        (isset($_FILES['book_cover']) && $_FILES['book_cover']['error'] == UPLOAD_ERR_OK)
    );

    if (!$hasChanges) {
        echo "<script>
            alert('No changes were made.');
            window.location.href = '" . FILEPATH_EDIT_BOOK . "?id=$bookId';
        </script>";
        exit();
    }

    // Handle image upload
    if (isset($_FILES['book_cover']) && $_FILES['book_cover']['error'] == UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/'; // Directory for uploaded files
        $newFileName = basename($_FILES['book_cover']['name']);
        $uploadFile = $uploadDir . $newFileName;

        // Check if upload was successful
        if (move_uploaded_file($_FILES['book_cover']['tmp_name'], $uploadFile)) {
            // Remove old image if it exists and is different from the new one
            if (!empty($book['book_cover']) && file_exists($book['book_cover'])) {
                unlink($book['book_cover']);
            }
            $bookCover = $uploadFile; // Update the path of the uploaded image
        } else {
            echo "Error uploading the file.";
        }
    }

    // Update the book details in the database
    $updateSql = "UPDATE books SET 
        title = '$title', 
        author = '$author', 
        ISBN = '$isbn', 
        publication_year = '$publicationYear', 
        publisher = '$publisher', 
        category = '$category', 
        number_of_copies = '$numberOfCopies', 
        price = '$price', 
        language = '$language', 
        pages = '$pages', 
        description = '$description', 
        book_cover = '$bookCover' 
        WHERE id = $bookId";

    if ($conn->query($updateSql)) {
        header("Location: " . FILEPATH_EDIT_PAGE . "?id=$bookId&message=Book updated successfully");
        exit();
    } else {
        header("Location: " . FILEPATH_EDIT_BOOK . "?id=$bookId&error=Error updating book");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDIT DETAILS</title>
    <link rel="stylesheet" href="/web242/Assigment/assets/css/editpage_styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
</head>
<body>
    <button class="back-button" title="BackButton" onclick="location.href='<?php echo FILEPATH_EDIT_PAGE; ?>'">
        <span class="material-symbols-outlined">arrow_back</span>
    </button>


    <h1>Edit Book Details</h1>
    <form method="POST" class="edit-form" enctype="multipart/form-data">
        <label for="title">Title:</label>
        <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($book['title']); ?>" required><br>

        <label for="author">Author:</label>
        <input type="text" id="author" name="author" value="<?php echo htmlspecialchars($book['author']); ?>" required><br>

        <label for="isbn">ISBN:</label>
        <input type="text" id="isbn" name="isbn" value="<?php echo htmlspecialchars($book['ISBN']); ?>" required><br>

        <label for="publication_year">Publication Year:</label>
        <input type="number" id="publication_year" name="publication_year" value="<?php echo htmlspecialchars($book['publication_year']); ?>" required><br>

        <label for="publisher">Publisher:</label>
        <input type="text" id="publisher" name="publisher" value="<?php echo htmlspecialchars($book['publisher']); ?>" required><br>

        <label for="category">Category:</label>
        <input type="text" id="category" name="category" value="<?php echo htmlspecialchars($book['category']); ?>" required><br>

        <label for="number_of_copies">Number of Copies:</label>
        <input type="number" id="number_of_copies" name="number_of_copies" value="<?php echo htmlspecialchars($book['number_of_copies']); ?>" required><br>

        <label for="price">Price:</label>
        <input type="text" id="price" name="price" value="<?php echo htmlspecialchars($book['price']); ?>" required><br>

        <label for="language">Language:</label>
        <input type="text" id="language" name="language" value="<?php echo htmlspecialchars($book['language']); ?>" required><br>

        <label for="pages">Pages:</label>
        <input type="number" id="pages" name="pages" value="<?php echo htmlspecialchars($book['pages']); ?>" required><br>

        <label for="description">Description:</label>
        <textarea id="description" name="description" required><?php echo htmlspecialchars($book['description']); ?></textarea><br>

        <label for="book_cover">Upload Book Cover:</label>
        <input type="file" id="book_cover" name="book_cover" value="<?php echo htmlspecialchars($book['book_cover']); ?>"> <br><br>

        <button type="submit">Update Book</button>
    </form>
</body>
</html>

<!-- Footer -->
<?php include FILEPATH_FOOTER; ?>