<?php
    include '../includes/dbconf.php'; // Include database connection configuration

    // Check if an ID is provided
    if (isset($_GET['id'])) {
        $bookId = intval($_GET['id']);

        // Fetch the existing data from the database
        $sql = "SELECT * FROM books WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $bookId);
        $stmt->execute();
        $result = $stmt->get_result();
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
        $bookCover = $_POST['book_cover']; // For simplicity, handling image URL as a text field

        // Update the book details
        $updateSql = "UPDATE books SET title = ?, author = ?, ISBN = ?, publication_year = ?, publisher = ?, category = ?, number_of_copies = ?, price = ?, language = ?, pages = ?, description = ?, book_cover = ? WHERE id = ?";
        $stmt = $conn->prepare($updateSql);
        $stmt->bind_param('ssissssissssi', $title, $author, $isbn, $publicationYear, $publisher, $category, $numberOfCopies, $price, $language, $pages, $description, $bookCover, $bookId);
        
        if ($stmt->execute()) {
            header("Location: editpage.php?id=$bookId&message=Book updated successfully");
        } else {
            header("Location: editbook.php?id=$bookId&error=Error updating book");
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
    <button class="back-button" title="BackButton" onclick="location.href='editpage.php'">
        <span class="material-symbols-outlined">arrow_back</span>
    </button>

    <h2>Edit Book Details</h2>
    <form method="POST" class="edit-form">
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

        <label for="book_cover">Book Cover URL:</label>
        <input type="text" id="book_cover" name="book_cover" value="<?php echo htmlspecialchars($book['book_cover']); ?>"><br>

        <button type="submit">Update Book</button>
    </form>
</body>
</html>

<?php include 'footer.php'; ?>