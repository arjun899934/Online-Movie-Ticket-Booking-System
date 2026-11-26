<?php
include "Database.php";
session_start();

if($_POST['username']=='' || $_POST['password']==''){
    echo "Enter Username & Password";
    exit();
}

$uname = mysqli_real_escape_string($conn,$_POST['username']);
$password = mysqli_real_escape_string($conn,$_POST['password']);

$sql="SELECT * FROM user 
      WHERE username='$uname' 
      AND password='$password'";

$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){

    $row=mysqli_fetch_assoc($result);

    $_SESSION['uname']=$row['username'];
    $_SESSION['user_id']=$row['id'];   // ⭐ IMPORTANT

    echo 1;
}
else{
    echo "Invalid Username or Password";
}
?>