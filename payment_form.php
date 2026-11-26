<?php
session_start();
include "Database.php";

if(isset($_POST['movie'])){

$movie=$_POST['movie'];
$time=$_POST['time'];
$seat=$_POST['seat'];
$totalseat=$_POST['totalseat'];
$price=$_POST['price'];

$card_name=$_POST['card_name'];
$card_number=$_POST['card_number'];
$ex_date=$_POST['ex_date'];
$cvv=$_POST['cvv'];

$username=$_SESSION['uname'];

$q=mysqli_query($conn,"SELECT id FROM user WHERE username='$username'");
$row=mysqli_fetch_assoc($q);

$uid=$row['id'];

$custemer_id=rand(10000,99999);
$_SESSION['custemer_id']=$custemer_id;

$payment_date=date("Y-m-d");
$booking_date=date("Y-m-d");

$insert=mysqli_query($conn,"
INSERT INTO customers
(uid,movie,show_time,seat,totalseat,price,
payment_date,booking_date,
card_name,card_number,ex_date,cvv,custemer_id)

VALUES
('$uid','$movie','$time','$seat','$totalseat','$price',
'$payment_date','$booking_date',
'$card_name','$card_number','$ex_date','$cvv','$custemer_id')
");

if($insert)
echo 1;
else
echo 2;

}
?>