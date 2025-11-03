<?php
require 'auth.php';
require 'db_connect.php';

// fetch and sanitize
$id_raw = trim($_POST['id']);
if ($id_raw === '') { echo "ID required"; exit; }
$id = intval($id_raw);
if ($id <= 0) { echo "ID must be a positive number"; exit; }

$title = $conn->real_escape_string($_POST['title']);
$description = $conn->real_escape_string($_POST['description']);
$price = floatval($_POST['price']);
$seats = intval($_POST['seats_available']);
$movie_date = $conn->real_escape_string($_POST['movie_date']);

// check ID uniqueness
$chk = $conn->query("SELECT id FROM movies WHERE id = $id LIMIT 1");
if ($chk && $chk->num_rows > 0) {
    echo "Movie ID already exists. Choose a different ID."; exit;
}

// handle image upload
$imageName = 'placeholder.png';
if (!empty($_FILES['image']['name'])) {
    $tmp = $_FILES['image']['tmp_name'];
    $imageName = time() . '_' . basename($_FILES['image']['name']);
    move_uploaded_file($tmp, "uploads/" . $imageName);
}

$sql = "INSERT INTO movies (id, title, description, price, seats_available, movie_date, image) 
        VALUES ($id, '$title', '$description', $price, $seats, '$movie_date', '$imageName')";
if ($conn->query($sql) === TRUE) {
    header("Location: movies.php");
    exit;
} else {
    echo "Error: " . $conn->error;
}
?>
