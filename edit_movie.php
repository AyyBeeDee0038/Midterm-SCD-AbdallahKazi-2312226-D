<?php
require 'auth.php';
require 'db_connect.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$res = $conn->query("SELECT * FROM movies WHERE id = $id");
$movie = $res->fetch_assoc();
if (!$movie) { echo "Not found"; exit; }

// prepare movie_date for the date input (YYYY-MM-DD) or empty
$movie_date_value = '';
if (!empty($movie['movie_date'])) {
    $movie_date_value = date('Y-m-d', strtotime($movie['movie_date']));
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
  <a href="movies.php">← Back</a>
  <h2>Edit Movie</h2>
  <form action="update_movie.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo $movie['id']; ?>">

    <div class="form-group">
      <label>Title</label>
      <input type="text" name="title" value="<?php echo htmlspecialchars($movie['title']); ?>" required>
    </div>

    <div class="form-group">
      <label>Description</label>
      <textarea name="description"><?php echo htmlspecialchars($movie['description']); ?></textarea>
    </div>

    <div class="form-group">
      <label>Price (PKR)</label>
      <input type="number" name="price" step="0.01" value="<?php echo $movie['price']; ?>" required>
    </div>

    <div class="form-group">
      <label>Seats Available</label>
      <input type="text" name="seats_available" value="<?php echo $movie['seats_available']; ?>" required>
    </div>

    <div class="form-group">
      <label>Movie Date</label>
      <input type="date" name="movie_date" value="<?php echo htmlspecialchars($movie_date_value); ?>" required>
    </div>

    <div class="form-group">
      <label>Current image</label><br>
      <img src="uploads/<?php echo htmlspecialchars($movie['image']); ?>" style="width:140px;height:80px;object-fit:cover;"><br>
      <label>Replace image</label>
      <input type="file" name="image">
    </div>

    <button class="btn" type="submit">Update Movie</button>
  </form>
</div>
</body>
</html>
