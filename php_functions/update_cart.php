<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_id'], $_POST['quantity'])) {
    $book_id = $_POST['book_id'];
    $quantity = intval($_POST['quantity']);

    if ($quantity > 0) {
        $_SESSION['cart'][$book_id]['quantity'] = $quantity;
    } else {
        unset($_SESSION['cart'][$book_id]); // Remove item if quantity is zero
    }
}

header("Location: ../pages/cart.php");
exit();
?>