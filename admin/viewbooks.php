<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include "../db.php";

$query = "SELECT books.*, categories.category_name
          FROM books
          LEFT JOIN categories
          ON books.category_id = categories.category_id
          ORDER BY books.book_id DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>View Books</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

    body{
        background:#f5f5f5;
        font-family:Arial, Helvetica, sans-serif;
    }

    /* Sidebar */

    .sidebar{
        position:fixed;
        left:0;
        top:0;
        width:250px;
        height:100vh;
        background:#583312;
        color:white;
    }

    .logo{
        text-align:center;
        padding:30px;
        border-bottom:1px solid rgba(255,255,255,.2);
    }

    .logo h2{
        color:white;
    }

    .logo p{
        color:#ddd;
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
        transition:.3s;
    }

    .sidebar ul li a:hover,
    .sidebar ul li a.active{
        background:#7b4b22;
    }

    .content{
        margin-left:270px;
        padding:30px;
    }

    .table{
        background:white;
    }

    img{
        width:70px;
        height:90px;
        object-fit:cover;
        border-radius:5px;
    }

    .btn{
        margin:2px;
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
            <li><a href="viewbooks.php" class="active">📖 View Books</a></li>
            <li><a href="users.php">👥 Users</a></li>
            <li><a href="orders.php">🛒 Orders</a></li>
            <li><a href="adlogout.php">🚪 Logout</a></li>
        </ul>

    </div>

    <div class="content">

        <h2 class="mb-4">Books in Database</h2>

        <table class="table table-bordered table-hover">

            <thead class="table-dark">

                <tr>

                    <th>ID</th>
                    <th>Cover</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Book</th>
                    <th>Actions</th>

                </tr>

            </thead>

            <tbody>

                <?php

                if(mysqli_num_rows($result) > 0){

                while($book = mysqli_fetch_assoc($result)){

                ?>

                <tr>

                    <td><?php echo $book['book_id']; ?></td>

                    <td>

                    <img src="../image/<?php echo $book['image']; ?>" alt="Book Cover">

                    </td>

                    <td><?php echo htmlspecialchars($book['title']); ?></td>

                    <td><?php echo htmlspecialchars($book['author']); ?></td>

                    <td><?php echo htmlspecialchars($book['category_name']); ?></td>

                    <td>Ksh <?php echo number_format($book['price'],2); ?></td>

                    <td><?php echo $book['stock']; ?></td>

                    <td>

                        <a href="../books/<?php echo $book['pdf']; ?>" target="_blank" class="btn btn-primary btn-sm">
                        View PDF
                        </a>

                    </td>

                    <td>

                        <a href="editbook.php?id=<?php echo $book['book_id']; ?>" class="btn btn-warning btn-sm">
                        Edit
                        </a>

                        <a href="deletebook.php?id=<?php echo $book['book_id']; ?>"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Are you sure you want to delete this book?');">
                        Delete
                        </a>

                    </td>

                </tr>

                <?php

                }

                }else{

                ?>

                <tr>

                    <td colspan="9" class="text-center">
                    No books found.
                    </td>

                </tr>

                <?php
                }
                ?>

            </tbody>

        </table>

    </div>

</body>
</html>