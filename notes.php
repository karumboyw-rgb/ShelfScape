<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShelfScape</title>

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="./css/notes.css">
</head>
<body>

    <!-- Navigation Bar -->
    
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
    

    <!-- Page Header -->
    <section class="notes-header">
        <h1>Study Notes</h1>
        <p>Browse free study notes and click <strong>View More</strong> to read the complete content.</p>
    </section>

    <!-- Notes Section -->
    <section class="notes-container">

        <div class="note-card">
            <h2>Introduction to HTML</h2>
            <p>
                HTML is the standard markup language used to create web pages.
                It provides the basic structure of a website...
            </p>

            <a href="uploded-notes.php" class="btn">View More</a>
        </div>

        <div class="note-card">
            <h2>CSS Basics</h2>
            <p>
                CSS is used to style HTML pages by changing colors,
                fonts, spacing, layouts and responsiveness...
            </p>

            <a href="uploded-notes.php" class="btn">View More</a>
        </div>

        <div class="note-card">
            <h2>JavaScript Fundamentals</h2>
            <p>
                JavaScript is used to make web pages interactive through
                events, functions and dynamic content...
            </p>

            <a href="uploded-notes.php" class="btn">View More</a>
        </div>

        <div class="note-card">
            <h2>Database Management</h2>
            <p>
                Learn how databases store data in tables and how SQL
                is used to retrieve and manage information...
            </p>

            <a href="uploded-notes.php" class="btn">View More</a>
        </div>

        <div class="note-card">
            <h2>Python Programming</h2>
            <p>
                Python is a beginner-friendly programming language used
                for web development, automation and data analysis...
            </p>

            <a href="uploded-notes.php" class="btn">View More</a>
        </div>

    </section>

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

                    <li><a href="aboutus.html">About Us</a></li>
                    <li><a href="contact.html">Contact Us</a></li>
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

</body>
</html>