<?php
require 'auth.php';
require 'db_connect.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$res = $conn->query("SELECT * FROM movies WHERE id = $id");
$movie = $res->fetch_assoc();

if (!$movie) {
    echo "Movie not found";
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Details - <?php echo htmlspecialchars($movie['title']); ?></title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
  <a href="movies.php">← Back</a>
  
  <h2><?php echo htmlspecialchars($movie['title']); ?></h2>
  <p class="small">Date: <?php echo htmlspecialchars($movie['movie_date']); ?></p>
  
  <img src="uploads/<?php echo htmlspecialchars($movie['image']); ?>" 
       style="width:300px;height:170px;object-fit:cover;border-radius:6px;">
  
  <p><?php echo nl2br(htmlspecialchars($movie['description'])); ?></p>
  <p class="small">Price per seat: PKR <?php echo number_format($movie['price'], 2); ?></p>
  <p class="small">Seats available: <?php echo (int)$movie['seats_available']; ?></p>

  <h3>Book Tickets (Admin)</h3>
  <form action="book.php" method="post">
    <input type="hidden" name="movie_id" value="<?php echo $movie['id']; ?>">

    <div class="form-group">
      <label>Booking ID</label>
      <input type="text" name="booking_id" required>
    </div>

    <div class="form-group">
      <label>Customer Name</label>
      <input type="text" name="customer_name" required>
    </div>

    <div class="form-group">
      <label>Seats to book</label>
      <input type="text" name="seats_booked" value="1" required>
    </div>

    <button class="btn" type="submit">Book Now</button>
  </form>
</div>
</body>
</html>
