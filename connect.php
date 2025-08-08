<?php
$server="localhost";
$username="root";
$pasword="";
$database="connect";
$conn=new 
mysqli($server,$username,$password,$database); 
if($conn->connect_error){
die("connection failed:".$conn->connect_error);
}
$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$message=$_POST['message'];
$sql="insert into hotelvalue('$name','$email','$phone','$message')"; if 
(mysqli_query($conn,$sql)){
echo"<script>alert('Booked Successfully');</script>";
}
else{
echo"<script>alert('Try Again');</script>";
}
?>