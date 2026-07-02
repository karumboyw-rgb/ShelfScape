<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include "../db.php";

$message = "";

if(isset($_POST['add_book'])){

    $title = $_POST['title'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    // Upload Image
    $image = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];

   move_uploaded_file($image_tmp,"../image/".$image);


    // Upload PDF
    $pdf = $_FILES['pdf']['name'];
    $pdf_tmp = $_FILES['pdf']['tmp_name'];

    move_uploaded_file($pdf_tmp,"../books/".$pdf);

    $stmt = $conn->prepare("INSERT INTO books(category_id,title,author,description,price,stock,image,pdf)
    VALUES(?,?,?,?,?,?,?,?)");

    $stmt->bind_param(
        "isssdiss",
        $category,
        $title,
        $author,
        $description,
        $price,
        $stock,
        $image,
        $pdf
    );

    if($stmt->execute()){
        $message="Book Added Successfully!";
    }else{
        $message="Error: ".$stmt->error;
    }

}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Add Book</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#f4f4f4;
}

.container{
    max-width:900px;
    margin:40px auto;
}

.card{
    background:#fff;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
}

.card-header{
    background:#583312;
    color:white;
    padding:20px;
}

.card-header h3{
    margin:0;
    text-align:center;
    font-size:28px;
}

.card-body{
    padding:30px;
}

label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
    color:#444;
}

.form-control{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:8px;
    margin-bottom:20px;
    font-size:16px;
    transition:0.3s;
}

.form-control:focus{
    border-color:#583312;
    outline:none;
    box-shadow:0 0 8px rgba(88,51,18,0.3);
}

textarea.form-control{
    min-height:120px;
    resize:vertical;
}

.row{
    display:flex;
    gap:20px;
    margin-bottom:20px;
}

.col-md-6{
    flex:1;
}

.btn-success{
    width:100%;
    background:#583312;
    color:white;
    border:none;
    padding:14px;
    border-radius:8px;
    font-size:18px;
    cursor:pointer;
    transition:0.3s;
}

.btn-success:hover{
    background:#7b4b22;
}

.alert{
    background:#d4edda;
    color:#155724;
    border:1px solid #c3e6cb;
    padding:15px;
    border-radius:8px;
    margin-bottom:20px;
    text-align:center;
}

input[type="file"]{
    background:white;
    cursor:pointer;
    padding:10px;
}

select.form-control{
    cursor:pointer;
}

.card-footer{
    background:#f8f9fa;
    padding:15px;
    text-align:center;
    color:#666;
    font-size:14px;
    border-top:1px solid #ddd;
}

h3{
    font-weight:bold;
}

@media(max-width:768px){

    .container{
        margin:20px;
    }

    .row{
        flex-direction:column;
        gap:0;
    }

    .card-body{
        padding:20px;
    }

    .card-header h3{
        font-size:24px;
    }

    .btn-success{
        font-size:16px;
        padding:12px;
    }

}
.sidebar{
    position:fixed;
    left:0;
    top:0;
    width:250px;
    height:100vh;
    background:#583312;
    color:white;
    box-shadow:2px 0 15px rgba(0,0,0,.2);
}

.logo{
    text-align:center;
    padding:30px 20px;
    border-bottom:1px solid rgba(255,255,255,.2);
}

.logo h2{
    color:white;
    margin-bottom:5px;
}

.logo p{
    color:#ddd;
    font-size:14px;
}

.sidebar ul{
    list-style:none;
    padding:20px 0;
}

.sidebar ul li{
    margin:8px 0;
}

.sidebar ul li a{
    display:block;
    color:white;
    text-decoration:none;
    padding:15px 25px;
    transition:.3s;
    font-size:17px;
}

.sidebar ul li a:hover{
    background:#7b4b22;
    padding-left:35px;
}

.sidebar ul li a.active{
    background:#7b4b22;
    border-left:5px solid #ffc107;
}

.container{
    margin-left:280px;
    max-width:900px;
    padding:20px;
}

@media(max-width:768px){

.sidebar{
    width:220px;
}

.container{
    margin-left:230px;
}

}

@media(max-width:600px){

.sidebar{
    position:relative;
    width:100%;
    height:auto;
}

.container{
    margin-left:0;
    margin-top:20px;
}

}
</style>
</head>

<body class="bg-light">
    <div class="sidebar">

        <div class="logo">
            <h2>ShelfScape</h2>
            <p>Admin Panel</p>
        </div>

        <ul>
            <li><a href="dashboard.php">🏠 Dashboard</a></li>
            <li><a href="add_book.php" class="active">📚 Add Book</a></li>
            <li><a href="viewbooks.php" >📖 View Books</a></li>
            <li><a href="users.php">👥 Users</a></li>
            <li><a href="orders.php">🛒 Orders</a></li>
            <li><a href="adlogout.php">🚪 Logout</a></li>
        </ul>

    </div>

    <div class="container mt-5">

        <div class="card shadow">

            <div class="card-header text-white">

                <h3>Add New Book</h3>

            </div>

            <div class="card-body">

                <?php

                if($message!=""){

                echo "<div class='alert alert-success'>$message</div>";

                }

                ?>

                <form method="POST" enctype="multipart/form-data">

                    <div class="row">

                        <div class="col-md-6">

                            <label>Book Title</label>

                            <input
                            type="text"
                            name="title"
                            class="form-control"
                            required>

                        </div>

                        <div class="col-md-6">

                            <label>Author</label>

                            <input
                            type="text"
                            name="author"
                            class="form-control"
                            required>

                        </div>

                    </div>

                    <br>

                    <label>Category</label>

                    <select
                        name="category"
                        class="form-control">

                        <option value="1">Programming</option>

                        <option value="2">Fiction</option>

                        <option value="3">Romance</option>

                        <option value="4">Horror</option>

                        <option value="5">Educational</option>

                        <option value="6">Geographical</option>

                        <option value="7">Historical</option>

                    </select>

                    <br>

                    <label>Description</label>

                    <textarea
                    name="description"
                    class="form-control"></textarea>

                    <br>

                    <div class="row">

                        <div class="col-md-6">

                            <label>Price</label>

                            <input
                            type="number"
                            step="0.01"
                            name="price"
                            class="form-control"
                            required>

                        </div>

                        <div class="col-md-6">

                            <label>Stock</label>

                            <input
                            type="number"
                            name="stock"
                            class="form-control"
                            required>

                        </div>

                    </div>

                    <br>

                    <label>Book Cover</label>

                    <input
                    type="file"
                    name="image"
                    class="form-control"
                    accept="image/*"
                    required>

                    <br>

                    <label>Book PDF</label>

                    <input
                    type="file"
                    name="pdf"
                    class="form-control"
                    accept=".pdf"
                    required>

                    <br>

                    <button
                        name="add_book"
                        class="btn btn-success">

                        Add Book

                    </button>

                </form>

            </div>

        </div>

    </div>

</body>

</html>