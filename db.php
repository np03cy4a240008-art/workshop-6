<?php 
$servername= "localhost";
$username= "root";
$password="";
$db_name= "school_db";

$conn= new mysqli($servername,$username,$password,$db_name,);

if ($conn ->connect_error){
	die("Connetion error". $conn->connect_error);
 }

?>