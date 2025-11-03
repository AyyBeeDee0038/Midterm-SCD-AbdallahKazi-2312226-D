<?php
require 'auth.php';
require 'db_connect.php';
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Add Movie</title><link rel="stylesheet" href="styles.css"></head>
<body>
<div class="container">
  <a href="movies.php">← Back</a>
  <h2>Add Movie</h2>
  <form action="insert_movie.php" method="post" enctype="multipart/form-data">
    <div class="form-group"><label>Movie ID</label><input type="text" name="id" required></div>
    <div class="form-group"><label>Title</label><input type="text" name="title" required></div>
    <div class="form-group"><label>Description</label><textarea name="description" rows="4"></textarea></div>
    <div class="form-group"><label>Price (PKR)</label><input type="number" name="price" step="0.01" required></div>
    <div class="form-group"><label>Seats Available</label><input type="text" name="seats_available" value="100" required></div>
    <div class="form-group"><label>Movie Date</label><input type="date" name="movie_date" required></div>
    <div class="form-group"><label>Image (jpg/png)</label><input type="file" name="image"></div>
    <button class="btn" type="submit">Add Movie</button>
  </form>
</div>
</body>
</html>

