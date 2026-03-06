<?php
include 'db.php';

if(isset($_POST['register'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO Users (username, email, Password)
            VALUES ('$username', '$email', '$password')";

    if(mysqli_query($conn,$sql)){
        echo "Registration Successful! <a href='index.php'>Login Here</a>";
    } else {
        echo "Error: Username may already exist.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="css/style.css">
</head>
<style>
    /* Page background */
    /* Reset default styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Arial', sans-serif;
}

body {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #1f3b4d, #0f1a26);
}

.container {
    background-color: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
    padding: 40px 30px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
    width: 350px;
    text-align: center;
}

.container h2 {
    margin-bottom: 30px;
    color: #fff;
    font-weight: 600;
}

form input {
    width: 100%;
    padding: 12px 15px;
    margin: 10px 0;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    outline: none;
}

form input::placeholder {
    color: #999;
}

button {
    width: 100%;
    padding: 12px;
    margin-top: 15px;
    background: linear-gradient(90deg, #ff4b2b, #ff416c);
    border: none;
    border-radius: 8px;
    color: #fff;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    filter: brightness(1.1);
}

a {
    text-decoration: none;
    color: #00cfff;
    display: inline-block;
    margin-top: 15px;
    transition: 0.3s;
}

a:hover {
    color: #ff416c;
}
</style>
<body>

<div class="container">

<h2>User Registration</h2>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="register">Register</button>

</form>

<br>

<a href="index.php">Already have an account? Login</a>

</div>

</body>
</html>