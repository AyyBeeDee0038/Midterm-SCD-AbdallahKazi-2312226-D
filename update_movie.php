<?php
require 'auth.php';
require 'db_connect.php';

$id = intval($_POST['id']);
$title = $conn->real_escape_string($_POST['title']);
$description = $conn->real_escape_string($_POST['description']);
$price = floatval($_POST['price']);
$seats = intval($_POST['seats_available']);
$movie_date = $conn->real_escape_string($_POST['movie_date']);

// handle image replace
$res = $conn->query("SELECT image FROM movies WHERE id = $id");
$row = $res->fetch_assoc();
$imageName = isset($row['image']) && $row['image'] ? $row['image'] : 'placeholder.png';

if (!empty($_FILES['image']['name'])) {
    $tmp = $_FILES['image']['tmp_name'];
    $imageName = time() . '_' . basename($_FILES['image']['name']);
    move_uploaded_file($tmp, "uploads/" . $imageName);
}

// update including movie_date
$sql = "UPDATE movies 
        SET title='$title', description='$description', price=$price, seats_available=$seats, movie_date='$movie_date', image='$imageName' 
        WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    header("Location: movies.php");
    exit;
} else {
    echo "Error: " . $conn->error;
}
?>
