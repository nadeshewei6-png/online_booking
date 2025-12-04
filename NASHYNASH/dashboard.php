

<?php
session_start();
if ($_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <section id="mean" class="dashboard">


<h2>Admin Dashboard</h2>
<ul>
    <li><a href="vehicles.php">Vehicles</a></li>
    <li><a href="drivers.php">Drivers</a></li>
    <li><a href="bookings.php"> Bookings</a></li>
</ul>
</section>

    
</body>
</html>