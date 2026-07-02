<?php
session_start();
include 'db.php';

// User must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['book_id'])) {

    $book_id = intval($_GET['book_id']);

    // Check if book is already in cart
    $check = $conn->prepare("SELECT cart_id, quantity FROM cart WHERE user_id = ? AND book_id = ?");
    $check->bind_param("ii", $user_id, $book_id);
    $check->execute();

    $result = $check->get_result();

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        $newQty = $row['quantity'] + 1;

        $update = $conn->prepare("UPDATE cart SET quantity=? WHERE cart_id=?");
        $update->bind_param("ii", $newQty, $row['cart_id']);
        $update->execute();

    } else {

        $insert = $conn->prepare("INSERT INTO cart(user_id, book_id, quantity) VALUES(?,?,1)");
        $insert->bind_param("ii", $user_id, $book_id);
        $insert->execute();
    }

    header("Location: cart.php");
    exit();
}
?>