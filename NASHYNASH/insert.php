<?php
include "db_connect.php";
$user = $_POST['user_name'];
$date = $_POST['booking_date'];
$driver = $_POST['drivers-id'];

$sql = "INSERT INTO BookingTable" (user_name, booking_date, drivers_id);
        VALUES ('$user', '$date', 'drivers')";
        if ($conn->query($sql) == TRUE){
            header("location: sucess.html");
        }
        else{
            echo "error: " . $conn->error;
        }
        $conn->close();
        ?>


