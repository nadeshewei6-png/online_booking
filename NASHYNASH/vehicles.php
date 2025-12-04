<?php
// vehicles.php
include 'connection.php';

$query = "SELECT * FROM vehicles";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Vehicles</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
<?php include 'inc_header.php'; ?>
<main class="site-main">
    <!--vehicle list section-->
    <section id="vehicles" class="section">
        <div class="container">
            <h3>Available vehicles</h3>
            <p>Browse our fleet and pick the vehicle that fits your trip.</p>

            <div class="grid">
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <div class="card">
                        <h4><?php echo htmlspecialchars($row['vehicle_name']); ?></h4>
                        <p style="color:var(--muted);margin:6px 0;">Status: <?php echo htmlspecialchars($row['status'] ?? 'N/A'); ?></p>
                        <?php if (!empty($row['plate_number'])): ?>
                            <p style="margin:6px 0;color:var(--muted);">Plate: <?php echo htmlspecialchars($row['plate_number']); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
</main>
<footer>
        <p>2025 online vehicle booking sytem</p>
        <ul>
            <li>contact: +237 650 60 41 79</li>
            <li>email: eweibookig@gmail.com</li>
        </ul>
    </footer>
    

</body>
</html>

