<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

include "db.php";

$user_id = $_SESSION['user_id'];

$sql = "
SELECT cart.cart_id,
       cart.quantity,
       books.book_id,
       books.title,
       books.price,
       books.image
FROM cart
JOIN books ON cart.book_id = books.book_id
WHERE cart.user_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>

    <meta charset="UTF-8">
    <title>Shopping Cart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/cart.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


</head>

<body>


<nav class="navbar">

        <div class="logo">
            <h2>ShelfScape</h2>
        </div>

        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="books.php">Books</a></li>
            <li><a href="notes.php">Notes</a></li>
            <li><a href="aboutus.php">About Us</a></li>
            <li><a href="signup.php">SignUp</a></li>
            <li><a href="signin.php">SignIn</a></li>
        </ul>

        <div class="icons">

            <!-- Shopping Cart -->
            <a href="cart.php" class="icon cart">
                <i class="fa-solid fa-cart-shopping"></i>
            </a>

        </div>

    </nav>
    

    <div class="container">

        <h2 class="mb-4">My Shopping Cart</h2>

        <table class="table table-bordered bg-white">

            <thead class="table-dark">

                <tr>

                    <th>Book</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>

                </tr>

            </thead>

        <tbody>

            <?php while($row = $result->fetch_assoc()){

            $subtotal = $row['price'] * $row['quantity'];

            $total += $subtotal;

            ?>

            <tr>
                <td><?php echo htmlspecialchars($row['title']); ?></td>

                <td>Ksh <?php echo number_format($row['price'],2); ?></td>

                <td>

                    <form action="update_cart.php" method="POST" class="d-flex">

                        <input
                        type="hidden"
                        name="cart_id"
                        value="<?php echo $row['cart_id']; ?>">

                        <input
                        type="number"
                        name="quantity"
                        value="<?php echo $row['quantity']; ?>"
                        min="1"
                        class="form-control me-2"
                        style="width:80px;">

                        <button class="btn btn-primary">

                        Update

                        </button>

                    </form>

                </td>

                <td>

                    Ksh <?php echo number_format($subtotal,2); ?>

                    </td>

                    <td>

                    <a
                    href="remove_cart.php?id=<?php echo $row['cart_id']; ?>"
                    class="btn btn-danger"
                    onclick="return confirm('Remove this item?')">

                    Remove

                    </a>

                </td>

            </tr>

            <?php } ?>

        </tbody>

        </table>

        <div class="total-box">

            <h3>Total: Ksh <?php echo number_format($total,2); ?></h3>

            <a
            href="checkout.php"
            class="btn btn-success btn-lg">

            Proceed to Checkout

            </a>

        </div>

    </div>

</body>
</html>  
