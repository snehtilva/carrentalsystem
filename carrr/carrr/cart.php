<?php
session_start();
include 'db.php';
if(!isset($_SESSION['user_id'])){ header('Location: login.php'); exit; }
$user_id=(int)$_SESSION['user_id'];
if(isset($_POST['add'])){
    $car_id=(int)$_POST['car_id'];
    $conn->query("INSERT INTO cart (user_id,car_id) VALUES ($user_id,$car_id)") or die('ERR:'.$conn->error);
    header('Location: cart.php'); exit;
}
$res=$conn->query("SELECT ct.id,c.name,c.price_per_day,c.image FROM cart ct JOIN cars c ON ct.car_id=c.id WHERE ct.user_id=$user_id");
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Cart</title><link rel="stylesheet" href="style.css"></head><body>
<header><h2>Your Cart</h2></header>
<div class="container">
<a class="link" href="cars.php">Back to Cars</a> | <a class="link" href="logout.php">Logout</a>
<table class="table">
<tr><th>Car</th><th>Image</th><th>Price/day</th></tr>
<?php while($row=$res->fetch_assoc()): ?>
<tr>
<td><?php echo htmlspecialchars($row['name']); ?></td>
<td><img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" width="120"></td>
<td>₹<?php echo htmlspecialchars($row['price_per_day']); ?></td>
</tr>
<?php endwhile; ?>
</table>
<hr>
<form method="post" action="book.php">
<label>Start date:</label>
<input name="from_date" type="date" required>
<label>End date:</label>
<input name="to_date" type="date" required>
<button name="book" type="submit">Book Now</button>
</form>
</div></body></html>