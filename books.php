<?php
include "db.php";

$result = mysqli_query($conn, "
SELECT books.*, categories.category_name
FROM books
LEFT JOIN categories
ON books.category_id = categories.category_id
ORDER BY books.book_id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShelfScape</title>

    <!-- Font Awesome Icons -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="./css/index.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <nav class="navbar">

        <div class="logo">
            <h2>ShelfScape</h2>
        </div>

        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="books.php" aria-current="page">Books</a></li>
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
        
        
        <hr>
            <?php

    $categories = mysqli_query($conn,"SELECT * FROM categories ORDER BY category_name");

    while($category = mysqli_fetch_assoc($categories)){

    ?>

    <section class="genre">

        <h2 class="genre-title">

        <?php echo htmlspecialchars($category['category_name']); ?>

        </h2>

        <div class="book-row">

        <?php

        $category_id = $category['category_id'];

        $books = mysqli_query($conn,"
        SELECT *
        FROM books
        WHERE category_id = $category_id
        ORDER BY book_id DESC
        ");

        while($book = mysqli_fetch_assoc($books)){

        ?>

            <div class="book-card">

                <img src="./image/<?php echo $book['image']; ?>" alt="Book Cover">

                <h4><?php echo htmlspecialchars($book['title']); ?></h4>

                <p><strong>Author:</strong> <?php echo htmlspecialchars($book['author']); ?></p>

                <p><strong>Ksh <?php echo number_format($book['price'],2); ?></strong></p>

               <a href="add_to_cart.php?id=<?php echo $book['book_id']; ?>" class="btn btn-success">
                    Add to Cart
                </a>
            </div>

        <?php } ?>

        </div>

    </section>

<?php } ?>
    <hr>
    <br>
    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">

            <div class="footer-section">
                <h2>📚 ShelfScape</h2>
                <p>
                    Discover a world of knowledge, adventure, and imagination.
                    Browse educational books, novels, children's stories,
                    history, geography, horror, romance, and much more.
                </p>
            </div>

            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>

                    <li><a href="aboutus.php">About Us</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Book Categories Available</h3>
                <ul>
                    <li>📖 Educational</li>
                    <li>🌍 Geography & History</li>
                    <li>🧸 Children's Stories</li>
                    <li>❤️ Romance</li>
                    <li>👻 Horror</li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Contact</h3>
                <p>📍 Nairobi, Kenya</p>
                <p>📧 info@ShelfScape.com</p>
                <p>📞 +254 700 123 456</p>

                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f" aria-label="facebook"></i></a>
                    <a href="#"><i class="fab fa-instagram" aria-label="instagram"></i></a>
                    <a href="#"><i class="fab fa-x-twitter" aria-label="twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in" aria-label="linked-in"></i></a>
                </div>
            </div>

        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 Book Haven. All Rights Reserved. | Designed by Yvonne Karumbo</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>