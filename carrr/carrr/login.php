<?php
include 'db.php';
session_start();
$msg='';
if(isset($_POST['login'])){
    $email = $conn->real_escape_string($_POST['email']);
    $pass = $_POST['password'];
    $stmt = $conn->prepare('SELECT id,password,role FROM users WHERE email=?');
    $stmt->bind_param('s',$email);
    $stmt->execute();
    $res = $stmt->get_result();
    if($res->num_rows===1){
        $row = $res->fetch_assoc();
        $ok = false;
        if(password_verify($pass, $row['password'])) $ok=true;
        
        if(!$ok && $pass === $row['password']){ $ok=true; $h=password_hash($pass,PASSWORD_BCRYPT); $u=$conn->prepare('UPDATE users SET password=? WHERE id=?'); $u->bind_param('si',$h,$row['id']); $u->execute(); $u->close(); }
        if($ok){ $_SESSION['user_id']=(int)$row['id']; $_SESSION['role']=$row['role']; if($row['role']==='admin') header('Location: admin/dashboard.php'); else header('Location: cars.php'); exit; }
        else $msg='Invalid password';
    } else $msg='User not found';
    $stmt->close();
}
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Login</title><link rel="stylesheet" href="style.css"></head><body>
<header><h2>Car Rental - Login</h2></header>
<div class="container">
<div class="form-box">
<h3>Login</h3>
<?php if($msg) echo '<p class="note" style="color:red">'. $msg .'</p>'; ?>
<form method="post">
<input name="email" type="email" placeholder="Email" required>
<input name="password" type="password" placeholder="Password" required>
<button name="login" type="submit">Login</button>
</form>
<p class="small">New? <a class="link" href="register.php">Create account</a></p>
</div></div></body></html>