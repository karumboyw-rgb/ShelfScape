<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include "../db.php";

// Count books
$books = $conn->query("SELECT COUNT(*) AS total FROM books");
$totalBooks = $books->fetch_assoc()['total'];

// Count users
$users = $conn->query("SELECT COUNT(*) AS total FROM users");
$totalUsers = $users->fetch_assoc()['total'];

// Count orders
$orders = $conn->query("SELECT COUNT(*) AS total FROM orders");
$totalOrders = $orders->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

    body{
        background:#f5f5f5;
    }

    .sidebar{
        width:250px;
        height:100vh;
        position:fixed;
        background:#583312;
        color:white;
    }

    .sidebar h2{
        text-align:center;
        padding:20px;
    }

    .sidebar a{
        display:block;
        color:white;
        text-decoration:none;
        padding:15px 25px;
    }

    .sidebar a:hover{
        background:#7b4b22;
    }

    .content{
        margin-left:250px;
        padding:30px;
    }

    .card{
        border:none;
        border-radius:15px;
    }

    </style>

</head>

<body>

    <div class="sidebar">

        <h2>ShelfScape</h2>

        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="add_book.php">📚 Add Book</a>
        <a href="viewbooks.php">📖 View Books</a>
        <a href="#">👥 Users</a>
        <a href="#">🛒 Orders</a>
        <a href="adlogout.php">🚪 Logout</a>

    </div>

    <div class="content">

        <h2>Welcome, <?php echo $_SESSION['admin_name']; ?></h2>

        <div class="row mt-4">

            <div class="col-md-4">

                <div class="card shadow p-4 text-center">

                    <h3><?php echo $totalBooks; ?></h3>

                    <p>Total Books</p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card shadow p-4 text-center">

                    <h3><?php echo $totalUsers; ?></h3>

                    <p>Registered Users</p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card shadow p-4 text-center">

                    <h3><?php echo $totalOrders; ?></h3>

                    <p>Total Orders</p>

                </div>

            </div>

        </div>

    </div>

</body>
</html>