<?php
include 'connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!--navigation menu-->
    <header>
        <h2>ONLINE VEHICLE BOOKING SYSTEM</h2>
        <nav>
            <ul class="nav-list">
                <li><a href="index.html">Home</a></li>
                <li><a href="drivers.php">Drivers</a></li>
                <li><a href="vehicles.php">Vehicles</a></li>
                <li><a href="booking.php">Book Now</a></li>

            </ul>
        </nav>
    </header>
    <!--home section-->
    <section id="home" class="section">
        <h3>Welcome To The Online Booking Platform</h3>
        <p>Book a Vehicle easily and quickly using our online system.</p>
        
        <ul>
            <li>Fast booking</li>
            <li>Reliable drivers</li>
            <li>Available 24/7</li>

        </ul>
    </section>

    <!--vehicle list section-->
    <section id="vehicles" class="section">
        <h3>Available vehicles</h3>

        <ul>
            <li>JUICY.J - license: 778899</li>
            <li>AKUME - license: 778855</li>
            <li>JAYDEN - license: 888899</li>
        </ul>
    </section>
    <!--booking section-->
    <section id="booking" class="section" action="connection.php" method="post">
        <h3>Book A Vehicle</h3>
        <div class="container">
        
        <form class="Booking-form">
        <label for="user">Full Name:</label>
        <input type="=text" id="user" name="user" placeholder="Enter your full name" required>

        <label for="vehicles">Select Vehicle:</label>
        <select id="vehicle" name="vehicle">
            <option>select...</option>
            <option>toyota corrola</option>
            <option>honda civics</option>
            <option>toyota nash</option>
        </select>

        <label for="destination">Destination</label>
        <input type="=text" id="destination" name="destination" placeholder="Enter your destination" required>
        <label for="date">Booking date</label>
        <input type="=date" id="date" name="date" placeholder="Date" required>
        <button type="submit">Submit Booking</button>
        </form>
        </div>
    </section>
</body>

    <!--footer section-->
    <footer>
        <p>2025 online vehicle booking sytem</p>
        <ul>
            <li>contact: +237 650 60 41 79</li>
            <li>email: eweibookig@gmail.com</li>
        </ul>
    </footer>
    

</html>