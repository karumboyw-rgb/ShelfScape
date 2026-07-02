<?php
session_start();
include "db.php";

// User must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: books.php");
    exit();
}

$book_id = intval($_GET['id']);

// Check if the book is already in the cart
$check = $conn->prepare("
SELECT * FROM cart
WHERE user_id=? AND book_id=?
");

$check->bind_param("ii", $user_id, $book_id);
$check->execute();

$result = $check->get_result();

if ($result->num_rows > 0) {

    // Increase quantity
    $conn->query("
    UPDATE cart
    SET quantity = quantity + 1
    WHERE user_id='$user_id'
    AND book_id='$book_id'
    ");

} else {

    // Insert new cart item
    $stmt = $conn->prepare("
    INSERT INTO cart(user_id, book_id, quantity)
    VALUES(?,?,1)
    ");

    $stmt->bind_param("ii", $user_id, $book_id);
    $stmt->execute();
}

header("Location: cart.php");
exit();
?>