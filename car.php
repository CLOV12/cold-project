<?php
include 'db.php';

if(isset($_POST['submit'])){
    $plate = $_POST['plate'];
    $type = $_POST['type'];
    $size = $_POST['size'];
    $driver = $_POST['driver'];
    $phone = $_POST['phone'];

    mysqli_query($conn,"INSERT INTO Car 
    VALUES('$plate','$type','$size','$driver','$phone')");
}
?>
<style>
/* PAGE BACKGROUND */

body{
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg,#2c3e50,#3498db);
    margin:0;
    padding:0;
}

/* FORM CONTAINER */

form{
    width:400px;
    margin:80px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 8px 20px rgba(0,0,0,0.2);
}

/* PAGE TITLE */

h2{
    text-align:center;
    margin-top:40px;
    color:white;
    font-size:28px;
}

/* INPUT FIELDS */

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:6px;
    font-size:14px;
}

/* INPUT FOCUS EFFECT */

input:focus{
    border-color:#3498db;
    outline:none;
}

/* SAVE BUTTON */

button{
    width:100%;
    padding:12px;
    background:#3498db;
    color:white;
    border:none;
    border-radius:6px;
    font-size:16px;
    cursor:pointer;
    margin-top:10px;
}

/* BUTTON HOVER */

button:hover{
    background:#2980b9;
}

</style>

<h2>Add Car</h2>
<form method="POST">
<input type="text" name="plate" placeholder="Plate Number" required>
<input type="text" name="type" placeholder="Car Type" required>
<input type="text" name="size" placeholder="Car Size" required>
<input type="text" name="driver" placeholder="Driver Name" required>
<input type="text" name="phone" placeholder="Phone Number" required>
<button type="submit" name="submit">Save</button>
</form>