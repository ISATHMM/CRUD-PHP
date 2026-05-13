<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "php_crud";

//create connection
$conn = new mysqli($servername, $username, $password, $dbname);

//check connection
if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}

echo "<script> console.log('Connected successfully');</script>";