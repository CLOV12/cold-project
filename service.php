<?php
include 'db.php';

/* INSERT */
if(isset($_POST['add'])){
    $date = $_POST['date'];
    $plate = $_POST['plate'];
    $package = $_POST['package'];

    mysqli_query($conn,"INSERT INTO ServicePackage
    (ServiceDate,PlateNumber,PackageNumber)
    VALUES('$date','$plate','$package')");
}

/* DELETE */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM ServicePackage WHERE RecordNumber=$id");
}

/* UPDATE */
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $date = $_POST['date'];
    mysqli_query($conn,"UPDATE ServicePackage 
    SET ServiceDate='$date'
    WHERE RecordNumber=$id");
}
?>

<h2>Service Record</h2>

<form method="POST">
<input type="date" name="date" required>

<select name="plate">
<?php
$cars = mysqli_query($conn,"SELECT * FROM Car");
while($c = mysqli_fetch_assoc($cars)){
    echo "<option value='".$c['PlateNumber']."'>".$c['PlateNumber']."</option>";
}
?>
</select>

<select name="package">
<?php
$packages = mysqli_query($conn,"SELECT * FROM Package");
while($p = mysqli_fetch_assoc($packages)){
    echo "<option value='".$p['PackageNumber']."'>".$p['PackageName']."</option>";
}
?>
</select>

<button type="submit" name="add">Add</button>
</form>

<hr>

<h3>All Service Records</h3>
<table border="1">
<tr>
<th>ID</th>
<th>Date</th>
<th>Plate</th>
<th>Package</th>
<th>Action</th>
</tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM ServicePackage");
while($row = mysqli_fetch_assoc($result)){
    echo "<tr>";
    echo "<td>".$row['RecordNumber']."</td>";
    echo "<td>".$row['ServiceDate']."</td>";
    echo "<td>".$row['PlateNumber']."</td>";
    echo "<td>".$row['PackageNumber']."</td>";
    echo "<td>
    <a href='?delete=".$row['RecordNumber']."'>Delete</a>
    </td>";
    echo "</tr>";
}
?>
</table>

<style>
    /* --- General Page Styling --- */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #1b2a38, #0f1a26);
    margin: 0;
    padding: 50px 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    color: #fff;
}

/* --- Headings --- */
h2, h3 {
    text-align: center;
    font-weight: 600;
    color: #fff;
}

h2 {
    font-size: 28px;
    margin-bottom: 20px;
}

h3 {
    font-size: 22px;
    margin-top: 40px;
    margin-bottom: 20px;
}

/* --- Form Styling --- */
form {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
    background: rgba(255, 255, 255, 0.05);
    padding: 25px;
    border-radius: 12px;
    backdrop-filter: blur(10px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
    width: 90%;
    max-width: 500px;
    margin-bottom: 30px;
}

form input, form select {
    padding: 12px 15px;
    width: 100%;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    outline: none;
    background: rgba(255, 255, 255, 0.1);
    color: #fff;
}

form button {
    padding: 12px 20px;
    width: 100%;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    color: #fff;
    background: linear-gradient(90deg, #ff5f6d, #ff2c6d);
    cursor: pointer;
    transition: 0.3s;
}

form button:hover {
    opacity: 0.9;
}

/* --- Table Styling --- */
table {
    border-collapse: collapse;
    width: 90%;
    max-width: 900px;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
    margin-bottom: 50px;
}

th {
    background: rgba(255, 255, 255, 0.1);
    padding: 15px;
    text-align: left;
    font-weight: 600;
    font-size: 16px;
    color: #fff;
}

td {
    padding: 12px 15px;
    font-size: 15px;
    color: #e0e0e0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

/* Zebra rows */
tr:nth-child(even) {
    background: rgba(255, 255, 255, 0.02);
}

/* Hover effect */
tr:hover {
    background: rgba(255, 255, 255, 0.15);
    transition: 0.3s;
}

/* Action link styling */
td a {
    color: #ff5f6d;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
}

td a:hover {
    text-decoration: underline;
}

/* Responsive */
@media (max-width: 768px) {
    table, th, td, form input, form select, form button {
        font-size: 14px;
    }
}
</style>