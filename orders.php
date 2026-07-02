<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: signin.php");
    exit();
}

include "db.php";

$user_id=$_SESSION['user_id'];

/* Calculate Total */

$total=0;

$get=$conn->prepare("
SELECT books.price,
       cart.quantity
FROM cart
JOIN books
ON cart.book_id=books.book_id
WHERE cart.user_id=?
");

$get->bind_param("i",$user_id);
$get->execute();

$result=$get->get_result();

while($row=$result->fetch_assoc()){

$total += $row['price']*$row['quantity'];

}

/* Create Order */

$status="Pending";

$order=$conn->prepare("
INSERT INTO orders(user_id,total_amount,status)
VALUES(?,?,?)
");

$order->bind_param("ids",$user_id,$total,$status);
$order->execute();

$order_id=$conn->insert_id;

/* Insert Order Items */

$getItems=$conn->prepare("
SELECT *
FROM cart
WHERE user_id=?
");

$getItems->bind_param("i",$user_id);
$getItems->execute();

$items=$getItems->get_result();

while($cart=$items->fetch_assoc()){

$item=$conn->prepare("
INSERT INTO order_items(order_id,book_id,quantity)
VALUES(?,?,?)
");

$item->bind_param(
"iii",
$order_id,
$cart['book_id'],
$cart['quantity']
);

$item->execute();

/* Reduce Stock */

$conn->query("
UPDATE books
SET stock=stock-".$cart['quantity']."
WHERE book_id=".$cart['book_id']."
");

}

/* Empty Cart */

$conn->query("
DELETE FROM cart
WHERE user_id=$user_id
");

?>

<!DOCTYPE html>

<html>

<head>

<title>Order Success</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="alert alert-success text-center">

            <h2>🎉 Order Placed Successfully!</h2>

            <p>Your Order Number is</p>

            <h3>#<?php echo $order_id; ?></h3>

            <a href="books.php" class="btn btn-primary">

            Continue Shopping

            </a>

        </div>

    </div>

</body>

</html>