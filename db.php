<?php
$host = "localhost";
$user = "root";   // or your DB username
$pass = "";       // or your DB password
$db   = "book_exchange";
$port = 3306;

$conn = new mysqli($host, $user, $pass, $db, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>



