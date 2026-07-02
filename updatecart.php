<?php
session_start();

include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

if(isset($_POST['cart_id']) && isset($_POST['quantity'])){

    $cart_id = intval($_POST['cart_id']);
    $quantity = intval($_POST['quantity']);

    if($quantity < 1){
        $quantity = 1;
    }

    $stmt = $conn->prepare("
    UPDATE cart
    SET quantity = ?
    WHERE cart_id = ?
    ");

    $stmt->bind_param("ii", $quantity, $cart_id);
    $stmt->execute();

}

header("Location: cart.php");
exit();
?>