<?php
// drivers.php
include 'connection.php';

$query = "SELECT * FROM drivers";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Drivers</title>
     <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'inc_header.php'; ?>
<main class="site-main">
    <section id="drivers" class="drivers section">
        <div class="container">
            <h3>Drivers List</h3>
            <p>Our trusted drivers ready to take you where you need to go.</p>

            <div class="grid">
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <div class="card">
                        <h4><?php echo htmlspecialchars($row['driver_name']); ?></h4>
                        <p style="color:var(--muted);margin:6px 0;">Phone: <?php echo htmlspecialchars($row['phone'] ?? 'N/A'); ?></p>
                        <?php if (!empty($row['license'])): ?>
                            <p style="margin:6px 0;color:var(--muted);">License: <?php echo htmlspecialchars($row['license']); ?></p>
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

