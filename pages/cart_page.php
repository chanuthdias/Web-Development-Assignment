<?php
session_start();
include '../includes/dbconf.php';
require_once '../includes/config.php';

// Initialize the cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add item to the cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_id'])) {
    $book_id = $_POST['book_id'];
    $quantity = 1; // Default quantity

    // Check if the book is already in the cart
    if (isset($_SESSION['cart'][$book_id])) {
        $_SESSION['cart'][$book_id]['quantity'] += 1;
    } else {
        // Fetch book details from the database
        $sql = "SELECT id, title, price, book_cover FROM books WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $book_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $book = $result->fetch_assoc();
            $_SESSION['cart'][$book_id] = [
                'title' => $book['title'],
                'price' => $book['price'],
                'book_cover' => $book['book_cover'],
                'quantity' => $quantity,
            ];
        }
    }
}

// Calculate the total price of items in the cart
$total = 0;
foreach ($_SESSION['cart'] as $book) {
    $total += $book['price'] * $book['quantity'];
}

// Display the cart
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
    <link rel="stylesheet" href="/web242/Assigment/assets/css/cart_styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
</head>
<body>
    <button class="back-button" title="BackButton" onclick="location.href='<?php echo FILEPATH_MAIN_PAGE; ?>'">
        <span class="material-symbols-outlined">arrow_back</span>
    </button><br><br><br><br>

    <h1>Your Cart</h1>
    <div class="cart-container">
        <?php if (!empty($_SESSION['cart'])): ?>
            <table>
                <thead>
                    <tr>
                        <th>Book Cover</th>
                        <th>Title</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION['cart'] as $book_id => $book): ?>
                        <tr>
                            <td><img src="<?php echo $book['book_cover']; ?>" alt="Book Cover"></td>
                            <td><?php echo $book['title']; ?></td>
                            <td>LKR <?php echo number_format($book['price'], 2); ?></td>
                            <td>
                                <form method="POST" action="<?php echo FILEPATH_UPDATE_CART; ?>">
                                    <input type="hidden" name="book_id" value="<?php echo $book_id; ?>">
                                    <input type="number" name="quantity" value="<?php echo $book['quantity']; ?>" min="1">
                                    <button type="submit">Update</button>
                                </form>
                            </td>
                            <td>LKR <?php echo number_format($book['price'] * $book['quantity'], 2); ?></td>
                            <td>
                                <form method="POST" action="<?php echo FILEPATH_REMOVE_FROM_CART; ?>">
                                    <input type="hidden" name="book_id" value="<?php echo $book_id; ?>">
                                    <button type="submit">Remove</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="cart-summary">
                <h3>Total: LKR <?php echo number_format($total, 2); ?></h3>
                <button type="submit" class="purchase-button">Purchase</button>
            </div>

        <?php else: ?>
            <p>Your cart is empty.</p>
        <?php endif; ?>
    </div>
</body>
</html>
