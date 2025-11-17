<?php
require 'auth.php';
require 'db_connect.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id) {
    $conn->query("DELETE FROM bookings WHERE id = $id");
}

header("Location: bookings.php");
exit;
?>
