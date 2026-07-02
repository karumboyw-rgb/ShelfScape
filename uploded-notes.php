<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uploaded Notes | ShelfScape</title>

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
        background:#583312;
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding:15px 40px;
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
        font-size:18px;
    }

    .cart i{
        color:white;
        font-size:25px;
    }

    /* Page Heading */

    .heading{
        text-align:center;
        margin:40px 0;
    }

    .heading h1{
        color:#583312;
    }

    /* Notes Grid */

    .notes-container{
        width:90%;
        margin:auto;
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
        gap:25px;
        margin-bottom:50px;
    }

    /* Card */

    .note-card{
        background:white;
        border-radius:12px;
        box-shadow:0 5px 15px rgba(0,0,0,.1);
        padding:20px;
    }

    /* User */

    .user{
        display:flex;
        align-items:center;
        margin-bottom:15px;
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

    .subject{
        color:#583312;
        margin:15px 0 10px;
    }

    .description{
        color:#555;
        line-height:1.6;
    }

    .date{
        color:gray;
        margin:15px 0;
    }

    .download-btn{
        display:inline-block;
        background:#583312;
        color:white;
        text-decoration:none;
        padding:10px 18px;
        border-radius:6px;
        transition:.3s;
    }

    .download-btn:hover{
        background:#7a4717;
    }
    .icons{
    display:flex;
    align-items:center;
    gap:25px;
}

.icon{
    color:white;
    font-size:24px;
    text-decoration:none;
    position:relative;
    transition:.3s;
}

.icon:hover{
    color:#00bfff;
}
.cart{
    margin-right: 20px;
}

.badge{
    position:absolute;
    top:-8px;
    right:-10px;
    background:red;
    color:white;
    width:18px;
    height:18px;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:11px;
    font-weight:bold;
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
    <div class="heading">
    <h1>Uploaded Notes</h1>
    </div>

    <div class="notes-container">

        <!-- Card 1 -->

        <div class="note-card">

            <div class="user">

                <img src="./image/erick.jpeg" alt="user">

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

            <h2 class="subject">Introduction to html</h2>

            <p class="description">
            Complete database notes covering ER diagrams,
            normalization, SQL queries and practical examples.
            </p>

            <p class="date">
            Uploaded: 1 July 2026
            </p>

            <a href="#" class="download-btn">
            <i class="fas fa-download"></i> Download
            </a>

        </div>

        <!-- Card 2 -->

        <div class="note-card">

            <div class="user">

                <img src="./image/sister.jpeg" alt="user2">

                <div class="user-info">

                <h3>Britney Njeri</h3>

                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>

                </div>

            </div>

            <h2 class="subject">Introduction to html</h2>

            <p class="description">
            Object Oriented Programming,
            arrays, methods,
            classes and inheritance notes.
            </p>

            <p class="date">
            Uploaded: 28 June 2026
            </p>

            <a href="#" class="download-btn">
            <i class="fas fa-download"></i> Download
            </a>

        </div>

        <!-- Card 3 -->

        <div class="note-card">

            <div class="user">

                <img src="./image/mum.jpeg" alt="user3">

                <div class="user-info">

                <h3>Purity Muthoni</h3>

                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                        <i class="far fa-star"></i>
                    </div>

                </div>

            </div>

            <h2 class="subject">Introduction to html</h2>

            <p class="description">
            HTML, CSS, JavaScript and responsive web design
            with practical coding examples.
            </p>
mming<
            <p class="date">
            Uploaded: 25 June 2026
            </p>

            <a href="#" class="download-btn">
            <i class="fas fa-download"></i> Download
            </a>

        </div>

    </div>

</body>
</html>