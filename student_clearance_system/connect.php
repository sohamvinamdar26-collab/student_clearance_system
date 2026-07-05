<?php 
//database connection details. 
$server = "127.0.0.1"; 
$user = "root"; 
$password = ""; 
$database = "student_clearance_system"; 
$port = 3307; 
//attempt to connecy mysql. 
$conn = new mysqli($server, $user, $password, $database, $port); 
//check if the connection failed. 
if($conn->connect_error){
    //if it fails, stop the page & print the error. 
    die("connectoin failed:" . $conn->connect_error);
}
//Set character set. 
$conn->set_charset("utf8mb4"); 
// we are done! the connection is stored in $conn variable. 
?>