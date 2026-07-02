<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Find user by email
    $stmt = $conn->prepare("SELECT user_id, fullname, username, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['username'] = $user['username'];

            header("Location: index.php");
            exit();

        } else {
            $error = "Incorrect password!";
        }

    } else {
        $error = "Email not found!";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShelfScape</title>

    <link rel="stylesheet" href="login.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="./css/signin.css">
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
            <li><a href="signin.php" aria-current="page">SignIn</a></li>
        </ul>

        <div class="icons">

            <!-- Shopping Cart -->
            <a href="cart.php" class="icon cart">
                <i class="fa-solid fa-cart-shopping"></i>
  
            </a>

        </div>

    </nav>
    
    
    <hr>
    <br>
    <div class="login-container">

        <div class="login-card">

            <h1>ShelfScape</h1>
            <p class="welcome">Welcome Back!</p>
            <?php
            if (isset($error)) {
                echo "<p style='color:red; text-align:center;'>$error</p>";
            }
            ?>
            <form action="signin.php" method="POST">

                <div class="input-box">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email Address" required>
                </div>

                <div class="input-box">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required>
                </div>

                <div class="options">
                    <label>
                        <input type="checkbox">
                        Remember Me
                    </label>

                    <a href="#">Forgot Password?</a>
                </div>

                <button type="submit">Login</button>

                <p class="register">
                    Don't have an account?
                    <a href="signup.php">Create one</a>
                </p>

            </form>

        </div>

    </div>

</body>
</html>