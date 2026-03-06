<?php
include 'db.php';

$sql = "SELECT 
Car.PlateNumber,
Package.PackageName,
Package.PackageDescription,
Payment.AmountPaid,
Payment.PaymentDate
FROM Payment
JOIN ServicePackage ON Payment.RecordNumber = ServicePackage.RecordNumber
JOIN Car ON ServicePackage.PlateNumber = Car.PlateNumber
JOIN Package ON ServicePackage.PackageNumber = Package.PackageNumber
WHERE Payment.PaymentDate = CURDATE()";

$result = mysqli_query($conn,$sql);
?>

<h2>Daily Report</h2>

<table border="1">
<tr>
<th>Plate</th>
<th>Package</th>
<th>Description</th>
<th>Amount</th>
<th>Date</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
echo "<tr>
<td>".$row['PlateNumber']."</td>
<td>".$row['PackageName']."</td>
<td>".$row['PackageDescription']."</td>
<td>".$row['AmountPaid']."</td>
<td>".$row['PaymentDate']."</td>
</tr>";
}
?>
</table>
<style>
/* Page background */
/* General page styling */
body {
    font-family: 'Arial', sans-serif;
    background: linear-gradient(135deg, #1f3b4d, #0f1a26);
    display: flex;
    justify-content: center;
    padding: 50px 0;
    color: #fff;
}

/* Container for the report */
h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #fff;
}

table {
    border-collapse: collapse;
    width: 90%;
    max-width: 900px;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
    margin: 0 auto;
}

/* Table header */
th {
    background: rgba(255, 255, 255, 0.1);
    padding: 15px;
    text-align: left;
    color: #fff;
    font-weight: 600;
    font-size: 16px;
}

/* Table rows */
td {
    padding: 12px 15px;
    color: #e0e0e0;
    font-size: 15px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

/* Zebra row effect */
tr:nth-child(even) {
    background: rgba(255, 255, 255, 0.02);
}

/* Hover effect */
tr:hover {
    background: rgba(255, 255, 255, 0.1);
    transition: 0.3s;
}

/* Responsive table */
@media (max-width: 768px) {
    table, th, td {
        font-size: 14px;
    }
}
</style>