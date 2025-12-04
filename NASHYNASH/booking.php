<?php
// booking.php
include 'connection.php';

$message = "";
$vehicles = [];
$res = mysqli_query($conn, "SELECT id, vehicle_name FROM vehicles ORDER BY vehicle_name");
if ($res) {
    while ($r = mysqli_fetch_assoc($res)) $vehicles[] = $r;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['user'] ?? '');
    $vehicle = $_POST['vehicle'] ?? '';
    $destination = trim($_POST['destination'] ?? '');
    $date = $_POST['date'] ?? '';

    $stmt = mysqli_prepare($conn, "INSERT INTO booking (user_name, vehicles_id, destination, booking_date) VALUES (?, ?, ?, ?)");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssss", $user, $vehicle, $destination, $date);
        if (mysqli_stmt_execute($stmt)) {
            $message = "✅ Booking successful! Thank you, " . htmlspecialchars($user);
        } else {
            $message = "❌ Booking failed: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    } else {
        $message = "❌ Booking failed (db error): " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Booking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'inc_header.php'; ?>
<main class="site-main">

<section id="booking" class="section">
    <h3>Book A Vehicle</h3>
    <div class="container">

        <!-- Feedback message -->
        <?php if (!empty($message)) { echo "<div class=\"alert\">" . $message . "</div>"; } ?>

        <form class="Booking-form" action="booking.php" method="post">
            <label for="user">Full Name:</label>
            <input type="text" id="user" name="user" placeholder="Enter your full name" required>

            <label for="vehicle">Select Vehicle:</label>
            <select id="vehicle" name="vehicle" required>
                <option value="">Select...</option>
                <?php foreach ($vehicles as $v): ?>
                    <option value="<?php echo htmlspecialchars($v['id']); ?>"><?php echo htmlspecialchars($v['vehicle_name']); ?></option>
                <?php endforeach; ?>
            </select>

            <label for="destination">Destination:</label>
            <input type="text" id="destination" name="destination" placeholder="Enter your destination" required>

            <label for="date">Booking Date:</label>
            <input type="date" id="date" name="date" required>

            <button type="submit" name="submit">Submit Booking</button>
        </form>
    </di v>
    </section>
</main>
<footer>
    <p>2025 online vehicle booking system</p>
    <ul>
        <li>contact: +237 650 60 41 79</li>
        <li>email: eweibookig@gmail.com</li>
    </ul>
</footer>

</body>
</html>
