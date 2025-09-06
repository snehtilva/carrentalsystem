<?php
include 'db.php';
session_start();
$msg='';
if(isset($_POST['register'])){
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $stmt = $conn->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,"user")');
    $stmt->bind_param('sss',$name,$email,$password);
    if($stmt->execute()) $msg='Registered. <a href="login.php">Login</a>';
    else $msg='Error: '.$conn->error;
    $stmt->close();
}
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Register</title><link rel="stylesheet" href="style.css"></head><body>
<header><h2>Car Rental - Register</h2></header>
<div class="container">
<div class="form-box">
<h3>Create account</h3>
<?php if($msg) echo '<p class="note">'. $msg .'</p>'; ?>
<form method="post">
<input name="name" placeholder="Full name" required>
<input name="email" type="email" placeholder="Email" required>
<input name="password" type="password" placeholder="Password" required>
<button name="register" type="submit">Register</button>
</form>
<p class="small">Already have account? <a class="link" href="login.php">Login</a></p>
</div></div></body></html>