<?php
session_start();
include 'db.php';
if(!isset($_SESSION['user_id'])){ header('Location: login.php'); exit; }
$user_id=(int)$_SESSION['user_id'];
$res=$conn->query("SELECT b.id,c.name,c.image,b.from_date,b.to_date,b.total_price,b.booking_date FROM bookings b JOIN cars c ON b.car_id=c.id WHERE b.user_id=$user_id ORDER BY b.booking_date DESC");
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>My Bookings</title><link rel="stylesheet" href="style.css"></head><body>
<header><h2>My Bookings</h2></header>
<div class="container"><a class="link" href="cars.php">Back to Cars</a> | <a class="link" href="logout.php">Logout</a>
<table class="table"><tr><th>Car</th><th>Image</th><th>From</th><th>To</th><th>Total (₹)</th><th>Booked On</th></tr>
<?php while($row=$res->fetch_assoc()): ?>
<tr>
<td><?php echo htmlspecialchars($row['name']); ?></td>
<td><img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" width="100"></td>
<td><?php echo htmlspecialchars($row['from_date']); ?></td>
<td><?php echo htmlspecialchars($row['to_date']); ?></td>
<td class="total">₹<?php echo htmlspecialchars($row['total_price']); ?></td>
<td><?php echo htmlspecialchars($row['booking_date']); ?></td>
</tr>
<?php endwhile; ?>
</table></div></body></html>