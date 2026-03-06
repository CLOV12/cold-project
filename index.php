<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,"SELECT * FROM Users 
    WHERE Username='$username' AND Password='$password'");

    if(mysqli_num_rows($query) > 0){
        $_SESSION['user'] = $username;
        header("Location: dashboard.php");
    } else {
        echo "Invalid Login!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
</head>
<style>
    /* Reset */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, Helvetica, sans-serif;
}

/* Dark gradient background */
body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg,#0f2027,#203a43,#2c5364,#000000);
}

/* Login container */
.container{
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(10px);
    padding:40px;
    border-radius:12px;
    width:350px;
    box-shadow:0 10px 30px rgba(0,0,0,0.6);
    text-align:center;
}

/* Title */
h2{
    color:white;
    margin-bottom:25px;
}

/* Inputs */
input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:none;
    border-radius:6px;
    outline:none;
    background:#f1f1f1;
}

/* Button */
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:6px;
    margin-top:10px;
    background:linear-gradient(90deg,#ff512f,#dd2476);
    color:white;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

/* Hover */
button:hover{
    background:linear-gradient(90deg,#00c6ff,#0072ff);
    transform:scale(1.03);
}

/* Link */
a{
    color:#00c6ff;
    text-decoration:none;
    font-size:14px;
}

a:hover{
    text-decoration:underline;
}
</style>
<body>
<div class="container">
<h2>Login</h2>
<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="login">Login</button>
</form>
<br>
<a href="register.php">Create New Account</a>
</div>
</body>
</html>