<?php
require 'auth.php';
require 'db_connect.php';
$res = $conn->query("SELECT b.*, m.title FROM bookings b LEFT JOIN movies m ON b.movie_id = m.id ORDER BY b.booking_time DESC");
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Bookings</title><link rel="stylesheet" href="styles.css"></head>
<body>
<div class="container">
  <a href="movies.php">← Back</a>
  <h2>All Bookings</h2>

   <table class="table">
    <thead><tr><th>ID</th><th>Movie</th><th>Date</th><th>Customer</th><th>Seats</th><th>Total (PKR)</th><th>Booking Date</th><th>Action</th></tr></thead>
    <tbody>
    <?php
    $totalRevenue = 0.0;
    while($b = $res->fetch_assoc()):
        $totalRevenue += floatval($b['total_price']);
        $dateOnly = date('Y-m-d', strtotime($b['booking_time']));
        $movieDate = '';
        if (!empty($b['movie_id'])) {
            $mres = $conn->query("SELECT movie_date FROM movies WHERE id = " . intval($b['movie_id']));
            if ($mres && $mrow = $mres->fetch_assoc()) $movieDate = $mrow['movie_date'];
        }
    ?>
      <tr>
        <td><?php echo $b['id']; ?></td>
        <td><?php echo htmlspecialchars($b['title']); ?></td>
        <td><?php echo htmlspecialchars($movieDate); ?></td>
        <td><?php echo htmlspecialchars($b['customer_name']); ?></td>
        <td><?php echo (int)$b['seats_booked']; ?></td>
        <td>PKR <?php echo number_format($b['total_price'],2); ?></td>
        <td><?php echo $dateOnly; ?></td>
        <td>
          <a href="delete_booking.php?id=<?php echo $b['id']; ?>"
             onclick="return confirm('Delete this booking?');" class="btn">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>


  <h3>Total Revenue: PKR <?php echo number_format($totalRevenue,2); ?></h3>

</div>
</body>
</html>
