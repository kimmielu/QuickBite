<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "quickbite_db";

$conn = new mysqli($host,$user,$pass,$db);
if($conn->connect_error){
 die("Database connection failed");
}
?>
