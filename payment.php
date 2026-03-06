<?php
include 'db.php';

if(isset($_POST['submit'])){
    $amount = $_POST['amount'];
    $date = $_POST['date'];
    $record = $_POST['record'];

    mysqli_query($conn,"INSERT INTO Payment
    (AmountPaid,PaymentDate,RecordNumber)
    VALUES('$amount','$date','$record')");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/style.css">
<title>Add Payment</title>
</head>

<body>

<div class="form-container">

<h2>Add Payment</h2>

<form method="POST">

<input type="number" name="amount" placeholder="Amount Paid" required>

<input type="date" name="date" required>

<select name="record" required>

<option value="">Select Service Record</option>

<?php
$records = mysqli_query($conn,"SELECT * FROM ServicePackage");
while($r = mysqli_fetch_assoc($records)){
    echo "<option value='".$r['RecordNumber']."'>Record ".$r['RecordNumber']."</option>";
}
?>

</select>

<button type="submit" name="submit">Save Payment</button>

</form>

</div>

</body>
</html>
<style>
    /* Form container (used for car, package, payment, etc.) */
/* Page background */
body{
    background:#121212;
    font-family: Arial, Helvetica, sans-serif;
    margin:0;
    padding:0;
}

/* Page title */
h2{
    color:white;
    text-align:center;
    margin-top:40px;
}

/* Form container */
form{
    width:400px;
    margin:40px auto;
    background:#1e1e1e;
    padding:30px;
    border-radius:10px;
    box-shadow:0 8px 20px rgba(0,0,0,0.6);
}

/* Inputs */
input, select{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:none;
    border-radius:6px;
    background:#2c2c2c;
    color:white;
    font-size:14px;
}

/* Input placeholder */
input::placeholder{
    color:#bbb;
}

/* Button */
button{
    width:100%;
    padding:12px;
    margin-top:15px;
    border:none;
    border-radius:6px;
    background:#4CAF50;
    color:white;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

/* Hover effect */
button:hover{
    background:#43a047;
}
</style>