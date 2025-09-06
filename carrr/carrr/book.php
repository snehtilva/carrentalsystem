<?php
session_start();
include 'db.php';
if(!isset($_SESSION['user_id'])){ header('Location: login.php'); exit; }
$user_id=(int)$_SESSION['user_id'];
if(!isset($_POST['book'])){ header('Location: cart.php'); exit; }
$from_date=$_POST['from_date']; $to_date=$_POST['to_date'];
$from_date=$_POST['from_date']; 
$to_date=$_POST['to_date'];

$today = strtotime(date("Y-m-d"));  // current date

// check if from_date is in the past
if(strtotime($from_date) < $today){
    die('Start date cannot be in the past. <a href="cart.php">Go Back</a>');
}

// check if end date is before start date
if(strtotime($from_date) > strtotime($to_date)){ 
    die('End date must be after start date. <a href="cart.php">Go Back</a>'); 
}

if(strtotime($from_date) > strtotime($to_date)){ die('End date must be after start date. <a href="cart.php">Go Back</a>'); }
$res=$conn->query("SELECT ct.id,c.id as car_id,c.price_per_day FROM cart ct JOIN cars c ON ct.car_id=c.id WHERE ct.user_id=$user_id");
while($r=$res->fetch_assoc()){
    $car_id=(int)$r['car_id'];
    $days = (int)((strtotime($to_date)-strtotime($from_date))/(60*60*24))+1;
    $total = $days * (float)$r['price_per_day'];
    $conn->query("INSERT INTO bookings (user_id,car_id,from_date,to_date,total_price) VALUES ($user_id,$car_id,'$from_date','$to_date',$total)") or die($conn->error);
}
$conn->query("DELETE FROM cart WHERE user_id=$user_id");
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Booked</title><link rel="stylesheet" href="style.css"></head><body>
<header><h2>Booking Confirmed</h2></header>
<div class="container"><p class="note">Your booking from <strong><?php echo htmlspecialchars($from_date); ?></strong> to <strong><?php echo htmlspecialchars($to_date); ?></strong> is confirmed.</p><p><a class="link" href="cars.php">Back to Cars</a></p></div></body></html>