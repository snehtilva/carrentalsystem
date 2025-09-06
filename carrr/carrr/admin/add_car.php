<?php
session_start();
include '../db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role']!=='admin'){ header('Location: ../login.php'); exit; }
$msg='';
if(isset($_POST['add'])){
    $name=$conn->real_escape_string($_POST['name']);
    $price=(float)$_POST['price'];
    $image=$_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'],'../uploads/'.$image);
    $stmt=$conn->prepare('INSERT INTO cars (name,price_per_day,image) VALUES (?,?,?)');
    $stmt->bind_param('sds',$name,$price,$image);
    if($stmt->execute()) $msg='Car added.'; else $msg='Error: '.$conn->error;
    $stmt->close();
}
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Add Car</title><link rel="stylesheet" href="../style.css"></head><body>
<header><h2>Add Car</h2></header>
<div class="container">
<?php if($msg) echo '<p class="note">'.$msg.'</p>'; ?>
<form method="post" enctype="multipart/form-data">
<input name="name" placeholder="Car name" required>
<input name="price" type="number" step="0.01" placeholder="Price per day" required>
<input name="image" type="file" required>
<button name="add" type="submit">Add Car</button>
</form>
<p><a class="link" href="dashboard.php">Back</a></p>
</div></body></html>