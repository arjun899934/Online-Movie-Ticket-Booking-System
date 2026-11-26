<?php 
session_start();  
if (!isset($_SESSION['uname'])) {
  header("location:index.php");
}
include "Database.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment</title>

<link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>

<body>

<div class="container mt-5">

<h3 class="text-center">BOOKING SUMMARY</h3>

<?php

$username=$_SESSION['uname'];

$show=$_POST['show'];
$movie=$_POST['movie'];
$seat=$_POST['seat'];
$totalseat=$_POST['totalseat'];

$seats=implode(",",$seat);

/* PRICE CALCULATION */
$price=0;

foreach($seat as $s){

$row=substr($s,0,1);

if(in_array($row,['I','H','G']))
$price+=100;

else if(in_array($row,['F','E','D','C','B']))
$price+=150;

else if($row=='A')
$price+=300;
}

?>

<hr>

<h5>Movie : <?php echo $movie; ?></h5>
<h5>Show : <?php echo $show; ?></h5>
<h5>Seats : <?php echo $seats; ?></h5>
<h5>Total Amount : ₹<?php echo $price; ?></h5>

<hr>

<!-- PAYMENT FORM -->
<form id="paymentForm">

<input type="hidden" id="movie" value="<?php echo $movie;?>">
<input type="hidden" id="time" value="<?php echo $show;?>">
<input type="hidden" id="seat" value="<?php echo $seats;?>">
<input type="hidden" id="totalseat" value="<?php echo $totalseat;?>">
<input type="hidden" id="price" value="<?php echo $price;?>">

<div class="form-group">
<label>Card Owner</label>
<input type="text" id="card_name" class="form-control">
</div>

<div class="form-group">
<label>Card Number</label>
<input type="text" id="card_number" class="form-control">
</div>

<div class="form-group">
<label>Expiry Date</label>
<input type="date" id="ex_date" class="form-control">
</div>

<div class="form-group">
<label>CVV</label>
<input type="number" id="cvv" class="form-control">
</div>

<button type="button" id="payment" class="btn btn-success">
Confirm Payment
</button>

<div id="msg"></div>

</form>

</div>

<script>

$("#payment").click(function(){

var movie=$("#movie").val();
var time=$("#time").val();
var seat=$("#seat").val();
var totalseat=$("#totalseat").val();
var price=$("#price").val();

var card_name=$("#card_name").val();
var card_number=$("#card_number").val();
var ex_date=$("#ex_date").val();
var cvv=$("#cvv").val();

if(card_name==''||card_number==''||ex_date==''||cvv==''){
$("#msg").html("<span style='color:red'>Fill all fields</span>");
return;
}

$.ajax({

url:"payment_form.php",
type:"POST",

data:{
movie:movie,
time:time,
seat:seat,
totalseat:totalseat,
price:price,
card_name:card_name,
card_number:card_number,
ex_date:ex_date,
cvv:cvv
},

success:function(res){

if(res==1){
window.location="tickes.php";
}else{
$("#msg").html("<span style='color:red'>Payment Failed</span>");
}

}

});

});

</script>

</body>
</html>