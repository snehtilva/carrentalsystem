<?php
session_start();
include '../db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role']!=='admin'){ header('Location: ../login.php'); exit; }
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Admin</title><link rel="stylesheet" href="../style.css"></head><body>
<header><h2>Admin Dashboard</h2></header>
<div class="container">
<div class="admin-nav"><a class="link" href="add_car.php">Add Car</a><a class="link" href="bookings.php">View Bookings</a><a class="link" href="../cars.php">Site</a><a class="link" href="../logout.php">Logout</a></div>
<p class="note">Use "Add Car" to upload images into uploads/ and add price/day.</p>
</div></body></html>