<?php
$hostname="localhost";
$username="root";
$password="";
$dbname="crod";
$conn =mysqli_connect($hostname,$username,$password,$dbname);
if($conn->connect_error)
{
    die("connection failed" . $conn->connect_error);
}



?>