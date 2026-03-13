<?php
session_start();
require '../config/connection.php';

if(isset($_POST['login'])){
$username = $_POST['username'];
$password = $_POST['password'];

$stmt = $pdo->prepare("SELECT * FROM admin WHERE username=? AND password=?");
$stmt->execute([$username,$password]);
$user = $stmt->fetch();

if($user){
$_SESSION['admin'] = $user['username'];
header("Location: dashboard.php");
}else{
$error = "Username atau Password salah!";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login Admin</title>
<link rel="stylesheet" href="../assets/style.css">

<style>
body{
display:flex !important;
justify-content:center;
align-items:center;
height:100vh;
background:linear-gradient(135deg,#0f172a,#1e293b);
margin:0;
}

/* CARD */
.login-card{
background:#1e293b;
padding:40px;
width:350px;
border-radius:15px;
box-shadow:0 15px 40px rgba(0,0,0,0.5);
text-align:center;
animation:fadeIn 0.7s ease-in-out;
}

.login-card h2{
margin-bottom:25px;
background:linear-gradient(to right,#38bdf8,#3b82f6);
-webkit-background-clip:text;
color:transparent;
}

/* INPUT */
input{
width:100%;
padding:12px;
margin-bottom:15px;
border-radius:8px;
border:none;
background:#0f172a;
color:white;
}

/* BUTTON */
.btn-login{
width:100%;
padding:12px;
background:#3b82f6;
color:white;
border:none;
border-radius:10px;
font-weight:600;
cursor:pointer;
transition:0.3s;
}

.btn-login:hover{
transform:scale(1.05);
box-shadow:0 0 20px #3b82f6;
}

/* ERROR */
.error{
background:#ef4444;
padding:10px;
border-radius:8px;
margin-bottom:15px;
font-size:14px;
}

/* BACK BUTTON */
.back-floating{
position:fixed;
top:20px;
left:20px;
background:#1e293b;
color:#e2e8f0;
padding:8px 15px;
border-radius:8px;
text-decoration:none;
font-weight:600;
box-shadow:0 5px 15px rgba(0,0,0,0.4);
transition:0.3s;
}

.back-floating:hover{
background:#334155;
transform:translateX(-5px);
}
</style>

</head>

<body>

<a href="../index.php" class="back-floating">⬅ Kembali</a>

<div class="login-card">

<h2>Login Admin</h2>

<?php if(isset($error)): ?>
<div class="error"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="login" class="btn-login">Login</button>
</form>

</div>

</body>
</html>