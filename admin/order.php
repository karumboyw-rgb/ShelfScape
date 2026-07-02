<?php
session_start();

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

include "../db.php";

$result = $conn->query("
SELECT orders.*, users.fullname
FROM orders
JOIN users ON orders.user_id = users.user_id
ORDER BY orders.order_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>

    <meta charset="UTF-8">
    <title>Orders</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

    body{
        background:#f5f5f5;
    }

    .sidebar{
        position:fixed;
        left:0;
        top:0;
        width:250px;
        height:100vh;
        background:#583312;
    }

    .logo{
        text-align:center;
        padding:25px;
        color:white;
        border-bottom:1px solid rgba(255,255,255,.2);
    }

    .sidebar ul{
        list-style:none;
        padding:0;
    }

    .sidebar ul li a{
        display:block;
        color:white;
        text-decoration:none;
        padding:15px 25px;
    }

    .sidebar ul li a:hover,
    .sidebar ul li a.active{
        background:#7b4b22;
    }

    .content{
        margin-left:270px;
        padding:30px;
    }

    </style>

</head>

<body>

    <div class="sidebar">

        <div class="logo">
            <h2>ShelfScape</h2>
            <p>Admin Panel</p>
            </div>

        <ul>

            <li><a href="dashboard.php">🏠 Dashboard</a></li>
            <li><a href="add_book.php">📚 Add Book</a></li>
            <li><a href="view_books.php">📖 View Books</a></li>
            <li><a href="users.php">👥 Users</a></li>
            <li><a href="orders.php" class="active">🛒 Orders</a></li>
            <li><a href="adlogout.php">🚪 Logout</a></li>

        </ul>

    </div>

    <div class="content">

        <h2 class="mb-4">Customer Orders</h2>

        <table class="table table-bordered table-hover bg-white">

                <thead class="table-dark">

                    <tr>

                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>

                    </tr>

                </thead>

            <tbody>

            <?php while($order=$result->fetch_assoc()){ ?>

            <tr>

                <td>#<?php echo $order['order_id']; ?></td>

                <td><?php echo htmlspecialchars($order['fullname']); ?></td>

                <td><?php echo $order['order_date']; ?></td>

                <td>

                    <span class="badge bg-warning text-dark">

                    <?php echo $order['status']; ?>

                    </span>

                </td>

                <td>

                    <a
                    href="vieworder.php?id=<?php echo $order['order_id']; ?>"
                    class="btn btn-primary btn-sm">

                    View

                    </a>

                </td>

            </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</body>
</html>