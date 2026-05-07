<?php
$servername = "localhost";
$username = "vaibhav";
$password = "vaibhav"
$db_name = "logindatabase";
$conn = new mysqli($servername $username ,$password ,$db_name , 3307);
if($conn -> connect_error)
{
    die("connection failed".$conn -> connect_error);
}
echo "connection sucesfully";
?>