<?php
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$pageTitle = "My Bookings";
require_once 'includes/header.php';

$conn = getDBConnection();
$user_id = $_SESSION['user_id'];
$sql = "SELECT b.*, p.title as package_title, p.image as package_image 
        FROM bookings b 
        LEFT JOIN packages p ON b.package_id = p.id 
        WHERE b.user_id = ? 
        ORDER BY b.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<section class="packages">
    <h1 class="heading"><span>MY BOOKINGS</span></h1>
    <br />
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success" style="max-width: 800px; margin: 0 auto 2rem;">
            <?php echo htmlspecialchars($_GET['success']); ?>
        </div>
    <?php endif; ?>
    
    <?php if ($result->num_rows > 0): ?>
        <div class="box-container">
            <?php while($booking = $result->fetch_assoc()): ?>
                <div class="box">
                    <?php if($booking['package_image']): ?>
                        <img src="<?php echo htmlspecialchars($booking['package_image']); ?>" alt="Package">
                    <?php else: ?>
                        <img src="images/book-img.png" alt="Booking">
                    <?php endif; ?>
                    <div class="content">
                        <h3><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($booking['destination']); ?></h3>
                        <?php if($booking['package_title']): ?>
                            <p><strong>Package:</strong> <?php echo htmlspecialchars($booking['package_title']); ?></p>
                        <?php endif; ?>
                        <p><i class="fas fa-user-friends"></i> Persons: <?php echo $booking['no_of_persons']; ?></p>
                        <p><i class="fas fa-phone-alt"></i> <?php echo htmlspecialchars($booking['phone']); ?></p>
                        <p><i class="fas fa-calendar-alt"></i> Arrival: <?php echo date('d M Y', strtotime($booking['arrival_date'])); ?></p>
                        <p><i class="fas fa-calendar-alt"></i> Departure: <?php echo date('d M Y', strtotime($booking['departure_date'])); ?></p>
                        <p><i class="fas fa-rupee-sign"></i> Total: ₹<?php echo number_format($booking['total_amount']); ?></p>
                        <p>
                            <span class="status-badge status-<?php echo strtolower($booking['status']); ?>">
                                <?php echo ucfirst($booking['status']); ?>
                            </span>
                        </p>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: 4rem;">
            <p style="font-size: 2rem; color: #666;">You have no bookings yet.</p>
            <a href="packages.php" class="btn" style="margin-top: 2rem;">Browse Packages</a>
        </div>
    <?php endif; ?>
</section>

<?php
$stmt->close();
$conn->close();
require_once 'includes/footer.php';
?>
