<?php 
    session_start();

    include '../includes/dbconf.php'; // Include database connection configuration

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Retrieve form data
        $title = mysqli_real_escape_string($conn, $_POST['title']);
        $author = mysqli_real_escape_string($conn, $_POST['author']);
        $isbn = mysqli_real_escape_string($conn, $_POST['ISBN']);
        $publication_year = mysqli_real_escape_string($conn, $_POST['publication_year']);
        $publisher = mysqli_real_escape_string($conn, $_POST['publisher']);
        $category = mysqli_real_escape_string($conn, $_POST['category']);
        $number_of_copies = mysqli_real_escape_string($conn, $_POST['number_of_copies']);
        $price = mysqli_real_escape_string($conn, $_POST['price']);
        $language = mysqli_real_escape_string($conn, $_POST['language']);
        $pages = mysqli_real_escape_string($conn, $_POST['pages']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);

        // File upload handling
        $book_cover = $_FILES['book_cover'];
        $upload_dir = "../assets/uploads/"; // Define the upload directory
        $upload_file = $upload_dir . basename($book_cover['name']);
        $upload_status = move_uploaded_file($book_cover['tmp_name'], $upload_file);

        if ($upload_status) {
            // Prepare SQL query
            $sql = "INSERT INTO books (title, author, ISBN, publication_year, publisher, category, number_of_copies, price, language, pages, description, book_cover)
                    VALUES ('$title', '$author', '$isbn', '$publication_year', '$publisher', '$category', '$number_of_copies', '$price', '$language', '$pages', '$description', '$upload_file')";

            // Execute query
            if (mysqli_query($conn, $sql)) {
                echo "<script>alert('Book added successfully!');</script>";
            } else {
                echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
            }
        } else {
            echo "<script>alert('Failed to upload book cover.');</script>";
        }
    }

    // Close the database connection
    mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADD A BOOK</title>
    <link rel="stylesheet" href="/web242/Assigment/assets/css/addabook_styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="logo">
            <img src="../assets/images/logo.png" alt="Logo">
            <span>Company Name</span>
        </div>>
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

    <div class="addabook-container">
    <h1>ADD A BOOK </h1>
    <form action="" method="POST" enctype="multipart/form-data"> <!-- Updated for file upload -->
        <div class="form-group">
            <label for="book_cover">Book Cover</label>
            <input type="file" id="book_cover" name="book_cover" accept="assets/image/*" required> <!-- Correct input type -->
        </div>
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" placeholder="The name of the book" required>
        </div>
        <div class="form-group">
            <label for="author">Author</label>
            <input type="text" id="author" name="author" placeholder="The author(s) of the book" required> <!-- Correct input type -->
        </div>
        <div class="form-group">
            <label for="ISBN">ISBN No.</label>
            <input type="text" id="ISBN" name="ISBN" placeholder="A unique identifier for the book" required>
        </div>
        <div class="form-group">
            <label for="publication_year">Publication Year</label>
            <input type="number" id="publication_year" name="publication_year" placeholder="The year the book was published" required min="1000" max="9999">
        </div>
        <div class="form-group">
            <label for="publisher">Publisher</label>
            <input type="text" id="publisher" name="publisher" placeholder="The publishing company" required>
        </div>
        <div class="form-group">
            <label for="category">Category</label>
            <input type="text" id="category" name="category" placeholder="The book's category" required>
        </div>
        <div class="form-group">
            <label for="number_of_copies">Number of Copies</label>
            <input type="number" id="number_of_copies" name="number_of_copies" placeholder="The quantity of the book being added" required min="1">
        </div>
        <div class="form-group">
            <label for="price">Price</label>
            <input type="number" id="price" name="price" placeholder="The cost of the book" required step="0.01" min="0">
        </div>
        <div class="form-group">
            <label for="language">Language</label>
            <input type="text" id="language" name="language" placeholder="The language in which the book is written" required>
        </div>
        <div class="form-group">
            <label for="pages">Pages</label>
            <input type="number" id="pages" name="pages" placeholder="The total number of pages in the book" required min="1">
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" placeholder="A brief description or synopsis of the book" required></textarea> <!-- Changed to textarea -->
        </div>
        <br><br>
        <button type="submit" class="submit-btn">ADD</button>
        <br><br>
    </form>
</div>
</body>
</html>

<?php include 'footer.php'; ?>