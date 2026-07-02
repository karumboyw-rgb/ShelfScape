<?php
session_start();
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
            <li><a href="index.php" aria-current="page">Home</a></li>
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
    
    
    <hr>
    <div id="shelfCarousel" class="carousel slide" data-bs-ride="carousel">

    <!-- Dots -->
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#shelfCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>

        <button type="button" data-bs-target="#shelfCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>

        <button type="button" data-bs-target="#shelfCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>

        <button type="button" data-bs-target="#shelfCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>

        <button type="button" data-bs-target="#shelfCarousel" data-bs-slide-to="4" aria-label="Slide 5"></button>
    </div>

    <div class="carousel-inner">

        <div class="carousel-item active">
            <img src="image/carousel1.jpg" class="d-block w-100" alt="Books">
            <div class="carousel-caption">
                <h1>Welcome to ShelfScape</h1>
                <p>Your home for books and study notes.</p>
            </div>
        </div>

        <div class="carousel-item">
            <img src="image/carousel2.jpg" class="d-block w-100" alt="Educational">
            <div class="carousel-caption">
                <h1>Educational Books</h1>
                <p>Study smarter with quality learning resources.</p>
            </div>
        </div>

        <div class="carousel-item">
            <img src="image/carousel3.jpg" class="d-block w-100" alt="Library">
            <div class="carousel-caption">
                <h1>Discover New Worlds</h1>
                <p>Thousands of books waiting for you.</p>
            </div>
        </div>

        <div class="carousel-item">
            <img src="image/carousel4.jpg" class="d-block w-100" alt="History">
            <div class="carousel-caption">
                <h1>History & Geography</h1>
                <p>Travel through time and across continents.</p>
            </div>
        </div>

        <div class="carousel-item">
            <img src="image/carousel5.jpg" class="d-block w-100" alt="Stories">
            <div class="carousel-caption">
                <h1>Read. Learn. Grow.</h1>
                <p>Every page is a new adventure.</p>
            </div>
        </div>

    </div>

    </div>
    <hr>
    <br>
    <section class="cards-section">
        <div class="card">
            <div class="card-icon">📚</div>
            <h2>Book Genres</h2>
            <p>
                Books come in many different genres, each offering a unique reading
                experience and serving different purposes. Educational books help
                readers gain knowledge, while geography and history books explore
                civilizations and the world. Children's storybooks inspire young
                minds with imagination and life lessons. Romance novels focus on
                love and relationships, whereas horror novels create suspense and
                excitement. Whatever your interest, ShelfScape has something for
                every reader.
            </p>

            <button class="card-btn" href="books.html">Explore Books</button>
        </div>

        <div class="card">
            <div class="card-icon">📝</div>
            <h2>Notes for Users</h2>
            <p>
                Welcome to ShelfScape! Browse our collection of books and study
                notes with ease. Search by category, discover new titles, and find
                learning resources that suit your needs. Create an account to save
                favourites, manage your cart, and enjoy a personalized reading
                experience. Our collection is updated regularly to provide fresh
                educational materials and exciting reads.
            </p>

            <button class="card-btn" href="notes.php">View Notes</button>
        </div>
    </section>
    <div style="text-align:center; margin:40px 0;">
        <button
            onclick="window.location.href='logout.php'"
            style="
                background:#583312;
                color:white;
                padding:12px 35px;
                border:none;
                border-radius:8px;
                font-size:18px;
                font-weight:bold;
                cursor:pointer;
                transition:0.3s;
            "
            onmouseover="this.style.background='#7b4b22'"
            onmouseout="this.style.background='#583312'">
            Logout
        </button>
    </div>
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