<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "shelfscape";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Uncomment the line below only if you want to test the connection.
// echo "Database connected successfully!";
?>