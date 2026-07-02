<?php
session_start();

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

include "../db.php";

$order_id = intval($_GET['id']);

$order = $conn->query("
SELECT orders.*, users.fullname, users.email
FROM orders
JOIN users ON orders.user_id = users.user_id
WHERE order_id = $order_id
")->fetch_assoc();

$items = $conn->query("
SELECT order_items.*, books.title
FROM order_items
JOIN books
ON order_items.book_id = books.book_id
WHERE order_id = $order_id
");
?>

<!DOCTYPE html>
<html>
<head>

    <meta charset="UTF-8">

    <title>View Order</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="card">

            <div class="card-header bg-dark text-white">

                <h3>Order #<?php echo $order_id; ?></h3>

            </div>

            <div class="card-body">

                <h5>Customer Information</h5>

                <p>
                <strong>Name:</strong>

                <?php echo htmlspecialchars($order['fullname']); ?>

                </p>

                <p>

                <strong>Email:</strong>

                <?php echo htmlspecialchars($order['email']); ?>

                </p>

                <p>

                <strong>Date:</strong>

                <?php echo $order['order_date']; ?>

                </p>

                <p>

                <strong>Status:</strong>

                <?php echo $order['status']; ?>

                </p>

                <hr>

                <h4>Books Ordered</h4>

                <table class="table table-bordered">

                    <thead>

                    <tr>

                        <th>Book</th>
                        <th>Quantity</th>

                    </tr>

                    </thead>

                    <tbody>

                        <?php while($item=$items->fetch_assoc()){ ?>

                        <tr>

                            <td><?php echo htmlspecialchars($item['title']); ?></td>

                            <td><?php echo $item['quantity']; ?></td>

                        </tr>

                        <?php } ?>

                    </tbody>

                </table>

                <a href="orders.php" class="btn btn-secondary">

                Back

                </a>

            </div>

        </div>

    </div>

</body>
</html>