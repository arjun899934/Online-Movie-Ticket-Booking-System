<?php
session_start();

if(!isset($_SESSION['uname'])){
    header("location:index.php");
    exit();
}

if(!isset($_SESSION['custemer_id'])){
    echo "<h3 style='text-align:center;color:red;'>Ticket Not Found</h3>";
    exit();
}

include "Database.php";

$custemer_id = $_SESSION['custemer_id'];

/* FETCH BOOKING DATA */
$query = "
SELECT 
c.movie,
c.booking_date,
c.show_time,
c.seat,
c.totalseat,
c.price,
c.payment_date,
c.custemer_id,
u.username,
u.email,
u.mobile,
u.city,
t.theater

FROM customers c
INNER JOIN user u ON c.uid=u.id
INNER JOIN theater_show t ON c.show_time=t.show
WHERE c.custemer_id='$custemer_id'
";

$result = mysqli_query($conn,$query);
$row = mysqli_fetch_assoc($result);

if(!$row){
    echo "<h3 style='text-align:center;color:red;'>Ticket Not Found</h3>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Booking Summary</title>

<link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container py-5">

<div class="row mb-4">
<div class="col-lg-8 mx-auto text-center">
<h1 class="display-6">BOOKING SUMMARY</h1>
</div>
</div>

<div class="row">
<div class="col-lg-6 mx-auto">

<div class="card">
<div class="card-header">

<center>
<img src="img/logo.png" width="40%">
<h6>Near Upansna Circle, Surendranagar</h6>
</center>

<table width="100%">
<tr>
<td>+91 846050 2720</td>
<td align="right">
Customer Id: <?= $row['custemer_id']; ?>
</td>
</tr>

<tr>
<td></td>
<td align="right">
Date: <?= $row['payment_date']; ?>
</td>
</tr>
</table>

<hr>

<center>
<h3>Movie Name: <?= $row['movie']; ?></h3>
</center>

<table width="100%">

<tr>
<th>Name</th>
<th align="right">City</th>
</tr>

<tr>
<td><?= $row['username']; ?></td>
<td align="right"><?= $row['city']; ?></td>
</tr>

<tr>
<th>Email</th>
<th align="right">Phone</th>
</tr>

<tr>
<td><?= $row['email']; ?></td>
<td align="right"><?= $row['mobile']; ?></td>
</tr>

<tr>
<th>Payment Date</th>
<th align="right">Payment Amount</th>
</tr>

<tr>
<td><?= $row['payment_date']; ?></td>
<td align="right">RS. <?= $row['price']; ?>/-</td>
</tr>

</table>

<hr>

<h4>BOOKING DETAILS:</h4>

<table width="100%">

<tr>
<th>Theater</th>
<th>Date</th>
<th>Time</th>
</tr>

<tr>
<td><?= $row['theater']; ?></td>
<td><?= $row['booking_date']; ?></td>
<td><?= $row['show_time']; ?></td>
</tr>

<tr>
<th>Seats</th>
<th>Total Seats</th>
<th></th>
</tr>

<tr>
<td><?= $row['seat']; ?></td>
<td><?= $row['totalseat']; ?></td>
<td></td>
</tr>

</table>

</div>
</div>

</div>
</div>

</div>

</body>
</html>