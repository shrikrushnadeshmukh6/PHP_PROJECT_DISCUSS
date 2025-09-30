<?php 
$servername="localhost";
$username="root";
$password="password";
$database="disscus";

//creating connection
 $conn = new mysqli($servername,$username,$password,$database);


 if($conn->connect_error){
    die("connection faield".$conn->connect_error);
 }
//  echo"connect Succssfully";




 


?>