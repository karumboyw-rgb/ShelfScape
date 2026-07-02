<?php
session_start();

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

include "../db.php";

$id = intval($_GET['id']);

$result = mysqli_query($conn,"SELECT * FROM books WHERE book_id=$id");

$book = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $title=$_POST['title'];
    $author=$_POST['author'];
    $price=$_POST['price'];
    $stock=$_POST['stock'];
    $description=$_POST['description'];

    $image=$book['image'];
    $pdf=$book['pdf'];

    // New image
    if($_FILES['image']['name']!=""){

        if(file_exists("../image/".$image)){
            unlink("../image/".$image);
        }

        $image=$_FILES['image']['name'];

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../image/".$image
        );

    }

    // New PDF
    if($_FILES['pdf']['name']!=""){

        if(file_exists("../books/".$pdf)){
            unlink("../books/".$pdf);
        }

        $pdf=$_FILES['pdf']['name'];

        move_uploaded_file(
            $_FILES['pdf']['tmp_name'],
            "../books/".$pdf
        );

    }

    $stmt=$conn->prepare("UPDATE books
    SET
    title=?,
    author=?,
    description=?,
    price=?,
    stock=?,
    image=?,
    pdf=?
    WHERE book_id=?");

    $stmt->bind_param(
        "sssdissi",
        $title,
        $author,
        $description,
        $price,
        $stock,
        $image,
        $pdf,
        $id
    );

    if($stmt->execute()){

        header("Location:view_books.php");
        exit();

    }

}
?>

<!DOCTYPE html>

<html>

<head>

    <title>Edit Book</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

    body{
        background:#f4f4f4;
    }

    .container{
        max-width:800px;
        margin:40px auto;
    }

    .card{
        border-radius:15px;
    }

    img{
        width:120px;
        border-radius:10px;
    }

    </style>

</head>

<body>

    <div class="container">

        <div class="card shadow">

            <div class="card-header bg-dark text-white">

            <h3>Edit Book</h3>

            </div>

            <div class="card-body">

                <form method="POST" enctype="multipart/form-data">

                    <label>Book Title</label>

                    <input
                    type="text"
                    name="title"
                    class="form-control"
                    value="<?php echo htmlspecialchars($book['title']); ?>"
                    required>

                    <br>

                    <label>Author</label>

                    <input
                    type="text"
                    name="author"
                    class="form-control"
                    value="<?php echo htmlspecialchars($book['author']); ?>"
                    required>

                    <br>

                    <label>Description</label>

                    <textarea
                    name="description"
                    class="form-control"><?php echo htmlspecialchars($book['description']); ?></textarea>

                    <br>

                    <label>Price</label>

                    <input
                    type="number"
                    step="0.01"
                    name="price"
                    class="form-control"
                    value="<?php echo $book['price']; ?>"
                    required>

                    <br>

                    <label>Stock</label>

                    <input
                    type="number"
                    name="stock"
                    class="form-control"
                    value="<?php echo $book['stock']; ?>"
                    required>

                    <br>

                    <label>Current Cover</label><br>

                    <img src="../image/<?php echo $book['image']; ?>">

                    <br><br>

                    <label>Change Cover</label>

                    <input
                    type="file"
                    name="image"
                    class="form-control">

                    <br>

                    <label>Current PDF</label>

                    <p><?php echo htmlspecialchars($book['pdf']); ?></p>

                    <label>Change PDF</label>

                    <input
                    type="file"
                    name="pdf"
                    class="form-control">

                    <br>

                    <button
                        name="update"
                        class="btn btn-success">

                        Update Book

                    </button>

                    <a
                    href="view_books.php"
                    class="btn btn-secondary">

                    Cancel

                    </a>

                </form>

            </div>

        </div>

    </div>

</body>

</html>