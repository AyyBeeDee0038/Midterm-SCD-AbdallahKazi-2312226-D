<?php
require 'auth.php';
require 'db_connect.php';

$movie_id = intval($_POST['movie_id']);
$booking_id_raw = trim($_POST['booking_id']);
if ($booking_id_raw === '') { echo "Booking ID required"; exit; }
$booking_id = intval($booking_id_raw);
if ($booking_id <= 0) { echo "Booking ID must be a positive number"; exit; }

$customer_name = $conn->real_escape_string($_POST['customer_name']);
$seats_booked = intval($_POST['seats_booked']);

// check if booking id already exists
$chk = $conn->query("SELECT id FROM bookings WHERE id = $booking_id LIMIT 1");
if ($chk && $chk->num_rows > 0) {
    echo "Booking ID already exists. Choose a different ID."; exit;
}

// get movie and price + available seats
$res = $conn->query("SELECT price, seats_available FROM movies WHERE id = $movie_id");
$movie = $res->fetch_assoc();
if (!$movie) { echo "Movie not found"; exit; }

$available = intval($movie['seats_available']);
$price = floatval($movie['price']);

// simple validation
if ($seats_booked < 1 || $seats_booked > $available) {
    echo "Invalid seats requested. Available: $available"; exit;
}

// calculation: total price = seats_booked * price (PKR)
$total_price = $seats_booked * $price;

// insert booking with manual id
$safeName = $conn->real_escape_string($customer_name);
$sql = "INSERT INTO bookings (id, movie_id, customer_name, seats_booked, total_price) VALUES ($booking_id, $movie_id, '$safeName', $seats_booked, $total_price)";
if ($conn->query($sql) === TRUE) {
    // reduce seats available
    $newSeats = $available - $seats_booked;
    $conn->query("UPDATE movies SET seats_available = $newSeats WHERE id = $movie_id");
    header("Location: bookings.php");
    exit;
} else {
    echo "Error: " . $conn->error;
}
?>
