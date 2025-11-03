<?php
// db_connect.php - single place to connect to MySQL
$servername = "localhost";
$username = "root";
$password = ""; // change if you set a root password
$dbname = "movie_system";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
