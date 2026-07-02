<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin.php");
    exit();
}

include "../db.php";

if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    // Get image and pdf names
    $result = mysqli_query($conn,"SELECT image,pdf FROM books WHERE book_id=$id");

    if(mysqli_num_rows($result)>0){

        $book = mysqli_fetch_assoc($result);

        if(file_exists("../image/".$book['image'])){
            unlink("../image/".$book['image']);
        }

        if(file_exists("../books/".$book['pdf'])){
            unlink("../books/".$book['pdf']);
        }

    }

    mysqli_query($conn,"DELETE FROM books WHERE book_id=$id");

}

header("Location: viewbooks.php");
exit();
?>