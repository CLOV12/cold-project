<?php
include 'db.php';

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $desc = $_POST['desc'];
    $price = $_POST['price'];

    mysqli_query($conn,"INSERT INTO Package
    (PackageName,PackageDescription,PackagePrice)
    VALUES('$name','$desc','$price')");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/style.css">
<title>Add Package</title>
</head>
<style>
    /* Form container (used for car, package, payment, etc.) */
.form-container{
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(10px);
    padding:40px;
    border-radius:12px;
    width:350px;
    box-shadow:0 10px 30px rgba(0,0,0,0.6);
    text-align:center;
}

/* Form title */
.form-container h2{
    color:white;
    margin-bottom:25px;
}

/* Inputs */
.form-container input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:none;
    border-radius:6px;
    outline:none;
    background:#f1f1f1;
}

/* Button */
.form-container button{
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

/* Hover effect */
.form-container button:hover{
    background:linear-gradient(90deg,#00c6ff,#0072ff);
    transform:scale(1.05);
}
</style>
<body>

<div class="form-container">

<h2>Add Package</h2>

<form method="POST">

<input type="text" name="name" placeholder="Package Name" required>

<input type="text" name="desc" placeholder="Description" required>

<input type="number" name="price" placeholder="Price" required>

<button type="submit" name="submit">Save Package</button>

</form>

</div>

</body>
</html>