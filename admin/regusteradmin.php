<?php
include "../db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO admins(fullname,email,password) VALUES(?,?,?)");
    $stmt->bind_param("sss",$fullname,$email,$password);

    if($stmt->execute()){
        $message = "Admin account created successfully!";
    }else{
        $message = "Error: ".$stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Registration</title>


    <link rel ="stylesheet" href="admin.css">

</head>
<body class="bg-light">

    <div class="container mt-5">

        <div class="card shadow mx-auto" style="max-width:500px;">

            <div class="card-header bg-dark text-white">
            <h3>Create Admin Account</h3>
            </div>

            <div class="card-body">

                <?php if($message!=""){ ?>

                    <div class="alert alert-info">
                    <?php echo $message; ?>
                    </div>

                <?php } ?>

                <form method="POST">

                    <div class="mb-3">
                        <label>Full Name</label>
                        <input type="text" name="fullname" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button class="btn btn-primary w-100">
                    Create Admin
                    </button>

                </form>

            </div>

        </div>

    </div>

</body>
</html>