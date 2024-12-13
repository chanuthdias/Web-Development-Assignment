<?php
    include '../includes/dbconf.php';
    require_once '../includes/config.php';

    // Check if 'id' parameter is present in the URL
    if (isset($_GET['id'])) {
        $book_id = intval($_GET['id']); // Get the book ID and convert it to an integer for security

        // SQL query to delete the book
        $sql = "DELETE FROM books WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql); // Use prepared statements to prevent SQL injection

        if ($stmt) {
            // Bind the book ID as a parameter
            mysqli_stmt_bind_param($stmt, "i", $book_id);
            $executed = mysqli_stmt_execute($stmt);

            if ($executed) {
                // Redirect to the edit page with a success message
                header("Location: " . FILEPATH_EDIT_PAGE . "?message=Book+deleted+successfully");
                exit();
            } else {
                die("Error deleting book: " . mysqli_stmt_error($stmt));
            }

            mysqli_stmt_close($stmt);
        } else {
            die("Error preparing statement: " . mysqli_error($conn));
        }
    } else {
        // Redirect back if 'id' is not present
        header("Location: " . FILEPATH_EDIT_PAGE . "?error=No+book+ID+provided");
        exit();
    }

    //mysqli_close($conn); // Close the database connection
?>

