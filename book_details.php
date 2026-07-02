<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Details | ShelfScape</title>

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:Arial, Helvetica, sans-serif;
    }

    body{
        background:#f5f5f5;
    }

    /* Navbar */

    .navbar{
        display:flex;
        justify-content:space-between;
        align-items:center;
        background:#583312;
        padding:15px 50px;
    }

    .logo h2{
        color:white;
    }

    .nav-links{
        display:flex;
        list-style:none;
        gap:35px;
    }

    .nav-links a{
        color:white;
        text-decoration:none;
        font-size:17px;
    }

    .icons{
        display:flex;
        align-items:center;
    }

    .icon{
        position:relative;
        color:white;
        font-size:24px;
        text-decoration:none;
    }

    .badge{
        position:absolute;
        top:-6px;
        right:-8px;
        background:red;
        color:white;
        width:16px;
        height:16px;
        border-radius:50%;
        display:flex;
        justify-content:center;
        align-items:center;
        font-size:10px;
    }

    /* Page */

    .heading{
        text-align:center;
        margin:35px 0;
        color:#583312;
    }

    .book-card{
        width:85%;
        max-width:1000px;
        margin:30px auto;
        background:white;
        border-radius:12px;
        box-shadow:0 5px 15px rgba(0,0,0,.1);
        display:flex;
        gap:30px;
        padding:30px;
    }

    .book-cover img{
        width:250px;
        height:360px;
        object-fit:cover;
        border-radius:10px;
    }

    .book-info{
        flex:1;
    }

    .user{
        display:flex;
        align-items:center;
        margin-bottom:20px;
    }

    .user img{
        width:60px;
        height:60px;
        border-radius:50%;
        object-fit:cover;
        margin-right:15px;
    }

    .user-info h3{
        color:#333;
    }

    .stars{
        color:gold;
        margin-top:5px;
    }

    .book-info h2{
        color:#583312;
        margin-bottom:15px;
    }

    .book-info p{
        margin:10px 0;
        line-height:1.7;
        color:#555;
    }

    .buttons{
        margin-top:25px;
    }

    .btn{
        display:inline-block;
        padding:12px 20px;
        text-decoration:none;
        color:white;
        background:#583312;
        border-radius:6px;
        margin-right:10px;
        transition:.3s;
    }

    .btn:hover{
        background:#7a4717;
    }

    </style>
</head>

<body>
    <nav class="navbar">

        <div class="logo">
            <h2>ShelfScape</h2>
        </div>

        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="books.php">Books</a></li>
            <li><a href="notes.php">Notes</a></li>
            <li><a href="aboutus.php" >About Us</a></li>
           <?php if(isset($_SESSION['user_id'])){ ?>

                <li><a href="logout.php">Logout</a></li>

            <?php } else { ?>

                <li><a href="signup.php">Sign Up</a></li>
                <li><a href="signin.php">Sign In</a></li>

            <?php } ?>
        </ul>

        <div class="icons">

            <!-- Shopping Cart -->
            <a href="cart.php" class="icon cart">
                <i class="fa-solid fa-cart-shopping"></i>
                <span class="badge">2</span>
            </a>

        </div>

    </nav>
    
    <h1 class="heading">Book Details</h1>

    <div class="book-card">

        <div class="book-cover">
            <img src="./images/h1.jpg" alt="Database Book">
        </div>

        <div class="book-info">

            <div class="user">

                <img src="./images/erick.jpeg" alt="Erick">

                <div class="user-info">

                    <h3>Erick Kuria</h3>

                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                    </div>

                </div>

            </div>

            <h2>Introduction to Database Systems</h2>

            <p><strong>Author:</strong> C. J. Date</p>

            <p><strong>Category:</strong> Database Management</p>

            <p><strong>Language:</strong> English</p>

            <p><strong>Pages:</strong> 520</p>

            <p><strong>Uploaded:</strong> 1 July 2026</p>

            <p>
            This book introduces database concepts, ER modelling,
            normalization, SQL, transactions, indexing, and database
            design. It is suitable for beginners and university students
            studying Information Technology and Computer Science.
            </p>

            <div class="buttons">

            <a href="#" class="btn">
            <i class="fas fa-eye"></i> Read Online
            </a>

            <a href="#" class="btn">
            <i class="fas fa-download"></i> Download
            </a>

            </div>

        </div>

    </div>

</body>
</html>