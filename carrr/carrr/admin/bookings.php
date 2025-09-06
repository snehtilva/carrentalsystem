<?php
session_start();
include '../db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role']!=='admin'){ header('Location: ../login.php'); exit; }
$res=$conn->query("SELECT b.id,u.name as user,c.name as car,b.from_date,b.to_date,b.total_price,b.booking_date FROM bookings b JOIN users u ON b.user_id=u.id JOIN cars c ON b.car_id=c.id ORDER BY b.booking_date DESC");
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>All Bookings</title><link rel="stylesheet" href="../style.css"></head><body>
<header><h2>All Bookings</h2></header>
<div class="container"><a class="link" href="dashboard.php">Dashboard</a> | <a class="link" href="../cars.php">Site</a>
<table class="table"><tr><th>User</th><th>Car</th><th>From</th><th>To</th><th>Total</th><th>Booked On</th></tr>
<?php while($row=$res->fetch_assoc()): ?>
<tr>
<td><?php echo htmlspecialchars($row['user']); ?></td>
<td><?php echo htmlspecialchars($row['car']); ?></td>
<td><?php echo htmlspecialchars($row['from_date']); ?></td>
<td><?php echo htmlspecialchars($row['to_date']); ?></td>
<td class="total">₹<?php echo htmlspecialchars($row['total_price']); ?></td>
<td><?php echo htmlspecialchars($row['booking_date']); ?></td>
</tr>
<?php endwhile; ?>
</table></div></body></html>