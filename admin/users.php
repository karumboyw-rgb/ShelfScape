<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include "../db.php";

$result = mysqli_query($conn, "SELECT * FROM users ORDER BY user_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Registered Users</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f5f5;
    font-family:Arial, Helvetica, sans-serif;
}

.sidebar{
    position:fixed;
    width:250px;
    height:100vh;
    background:#583312;
}

.sidebar h2{
    color:white;
    text-align:center;
    padding:25px;
}

.sidebar ul{
    list-style:none;
    padding:0;
}

.sidebar ul li a{
    display:block;
    padding:15px 25px;
    color:white;
    text-decoration:none;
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

        <h2>ShelfScape</h2>

        <ul>

            <li><a href="dashboard.php">🏠 Dashboard</a></li>

            <li><a href="add_book.php">📚 Add Book</a></li>

            <li><a href="viewbooks.php">📖 View Books</a></li>

            <li><a href="users.php" class="active">👥 Users</a></li>

            <li><a href="orders.php">🛒 Orders</a></li>

            <li><a href="adlogout.php">🚪 Logout</a></li>

        </ul>

    </div>

    <div class="content">

        <h2>Registered Users</h2>

        <table class="table table-bordered table-hover bg-white">

            <thead class="table">

                <tr>

                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Username</th>

                </tr>

            </thead>

        <tbody>

            <?php

            if(mysqli_num_rows($result)>0){

            while($row=mysqli_fetch_assoc($result)){

            ?>

            <tr>

                <td><?php echo $row['user_id']; ?></td>

                <td><?php echo htmlspecialchars($row['fullname']); ?></td>

                <td><?php echo htmlspecialchars($row['email']); ?></td>

                <td><?php echo htmlspecialchars($row['phone']); ?></td>

                <td><?php echo htmlspecialchars($row['username']); ?></td>

            </tr>

            <?php

            }

            }else{

            ?>

            <tr>

                <td colspan="5" class="text-center">

                No users found.

                </td>

            </tr>

            <?php } ?>

        </tbody>

        </table>

    </div>

</body>

</html>