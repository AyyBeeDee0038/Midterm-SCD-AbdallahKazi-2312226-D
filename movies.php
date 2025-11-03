<?php
require 'auth.php';
require 'db_connect.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($q === '') {
    $sql = "SELECT * FROM movies ORDER BY id DESC";
} else {
    $q_esc = $conn->real_escape_string($q);
    $sql = "SELECT * FROM movies WHERE title LIKE '%$q_esc%' ORDER BY id DESC";
}

$res = $conn->query($sql);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Movies - Admin</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
  <div class="header">
    <h2>Movie Ticket Booking (Admin)</h2>
    <nav>
      <a href="movies.php">Home</a>
      <a href="create_movie.php">Add Movie</a>
      <a href="bookings.php">Bookings</a>
      <a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['user']); ?>)</a>
    </nav>
  </div>

  <form method="get" action="movies.php" style="margin:12px 0; display:flex; gap:8px;">
    <input type="text" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Search by title..." style="flex:1; padding:8px; border:1px solid #ddd; border-radius:6px;">
    <button class="btn" type="submit">Search</button>
    <a class="btn" href="movies.php" style="background:#999; margin-left:6px;">Clear</a>
  </form>

    <?php if ($res && $res->num_rows > 0): ?>
    <?php while($row = $res->fetch_assoc()): ?>
      <div class="movie">
        <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="">
        <div style="flex:1;">
          <h3><?php echo htmlspecialchars($row['title']); ?></h3>
          <p class="small"><?php echo htmlspecialchars(substr($row['description'],0,120)); ?>...</p>
          <p class="small">
            Date: <?php echo htmlspecialchars($row['movie_date']); ?><br>
            Price: PKR <?php echo number_format($row['price'],2); ?> | Seats: <?php echo (int)$row['seats_available']; ?>
          </p>
          <a class="btn" href="movie_details.php?id=<?php echo $row['id']; ?>">Details / Book</a>
          <a class="btn" href="edit_movie.php?id=<?php echo $row['id']; ?>">Edit</a>
          <a class="btn" href="delete_movie.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this movie?');">Delete</a>
        </div>
      </div>
    <?php endwhile; ?>
  <?php else: ?>

    <p class="small">No movies found<?php echo ($q !== '') ? " for \"" . htmlspecialchars($q) . "\"" : ""; ?>.</p>
  <?php endif; ?>

  <div class="footer">Movie Ticket Booking System — Admin</div>
</div>
</body>
</html>
