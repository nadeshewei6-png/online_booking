<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "onlinebooking_2";
// create conn
$conn = mysqli_connect($host, $user, $pass, $dbname);
//check conn
if (!$conn) {
    die ("connection failed:" .mysqli_connect_error());
}
else{
}
?>