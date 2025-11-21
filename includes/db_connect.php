<?php
$servername = "localhost"; // or "127.0.0.1"
$username = "root";        // default XAMPP MySQL username
$password = "";            // default XAMPP MySQL password is empty
$dbname = "college_website";    // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


?>
