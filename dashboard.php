<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/style.css">
</head>
<style>
    /* Reset some default styles */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, Helvetica, sans-serif;
}

/* Modern dark gradient background */
body{
    background: linear-gradient(
        135deg,
        #0f2027,
        #203a43,
        #2c5364,
        #1c1c1c
    );
    height:100vh;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
}

/* Title */
h2{
    color:#f1f1f1;
    margin-bottom:30px;
    font-size:32px;
    letter-spacing:1px;
}

/* Navigation container */
ul{
    list-style:none;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(10px);
    padding:30px;
    border-radius:12px;
    width:300px;
    box-shadow:0 10px 30px rgba(0,0,0,0.5);
}

/* Each menu item */
ul li{
    margin:12px 0;
}

/* Links */
ul li a{
    display:block;
    text-decoration:none;
    padding:12px;
    background:linear-gradient(90deg,#ff512f,#dd2476);
    color:white;
    border-radius:8px;
    text-align:center;
    font-size:16px;
    transition:0.3s;
}

/* Hover effect */
ul li a:hover{
    transform:scale(1.05);
    background:linear-gradient(90deg,#00c6ff,#0072ff);
}
</style>
<body>

<h2>Welcome to CWSMS</h2>

<ul>
<li><a href="car.php">Car</a></li>
<li><a href="package.php">Package</a></li>
<li><a href="service.php">Service Record</a></li>
<li><a href="payment.php">Payment</a></li>
<li><a href="report.php">Daily Report</a></li>
<li><a href="logout.php">Logout</a></li>
</ul>

</body>
</html>