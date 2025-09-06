<?php
session_start();
include 'db.php';
if(!isset($_SESSION['user_id'])){ header('Location: login.php'); exit; }
$res = $conn->query('SELECT * FROM cars');
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Cars</title><link rel="stylesheet" href="style.css"></head><body>
<header><h2>Available Cars</h2></header>
<div class="container">
<div class="topbar">
<div>Welcome! <strong><?php
$stmt=$conn->prepare('SELECT name FROM users WHERE id=?'); $stmt->bind_param('i',$_SESSION['user_id']); $stmt->execute(); $r=$stmt->get_result()->fetch_assoc(); echo htmlspecialchars($r['name']); $stmt->close();
?></strong></div>
<div><a class="link" href="cart.php">View Cart</a> | <a class="link" href="my_bookings.php">My Bookings</a> | <?php if($_SESSION['role']==='admin') echo '<a class="link" href="admin/dashboard.php">Admin</a> | '; ?><a class="link" href="logout.php">Logout</a></div>
</div>
<div class="car-grid">
<?php while($row=$res->fetch_assoc()): ?>
<div class="car-card">
<img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="car">
<div class="info">
<h3><?php echo htmlspecialchars($row['name']); ?></h3>
<p class="small">Price / day: ₹<?php echo htmlspecialchars($row['price_per_day']); ?></p>
<form method="post" action="cart.php">
<input type="hidden" name="car_id" value="<?php echo (int)$row['id']; ?>">
<button type="submit" name="add">Add to Cart</button>
</form>
</div>
</div>
<?php endwhile; ?>
</div></div></body></html>