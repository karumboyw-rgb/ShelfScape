<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: signin.php");
    exit();
}

include "db.php";

$user_id = $_SESSION['user_id'];

$sql = "
SELECT books.title,
       books.price,
       cart.quantity
FROM cart
JOIN books
ON cart.book_id = books.book_id
WHERE cart.user_id=?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i",$user_id);
$stmt->execute();

$result = $stmt->get_result();

$total = 0;
?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">
    <title>Checkout</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="card shadow">

            <div class="card-header bg-dark text-white">

            <h2>Checkout</h2>

            </div>

            <div class="card-body">

                <table class="table">

                <thead>

                    <tr>

                        <th>Book</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Subtotal</th>

                    </tr>

                </thead>

                <tbody>

                <?php while($row=$result->fetch_assoc()){

                $subtotal=$row['price']*$row['quantity'];

                $total+=$subtotal;

                ?>

                <tr>

                    <td><?php echo $row['title']; ?></td>

                    <td>Ksh <?php echo number_format($row['price'],2); ?></td>

                    <td><?php echo $row['quantity']; ?></td>

                    <td>Ksh <?php echo number_format($subtotal,2); ?></td>

                </tr>

                <?php } ?>

                </tbody>

                </table>

                <hr>

                <h3>Total : Ksh <?php echo number_format($total,2); ?></h3>

                <form action="place_order.php" method="POST">

                <button class="btn btn-success btn-lg">

                Place Order

                </button>

                </form>

            </div>

        </div>

    </div>

</body>

</html>