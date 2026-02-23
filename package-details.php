<?php
require_once 'config/database.php';

$id = $_GET['id'] ?? 0;
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT * FROM packages WHERE id = ? AND status='active'");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header('Location: packages.php');
    exit();
}

$package = $result->fetch_assoc();
$pageTitle = $package['title'];
require_once 'includes/header.php';

$stars = floor($package['rating']);
$hasHalf = ($package['rating'] - $stars) >= 0.5;
?>

<section class="packages">
    <div class="box-container" style="max-width: 800px; margin: 0 auto;">
        <div class="box" style="flex: 1 1 100%;">
            <img src="<?php echo htmlspecialchars($package['image']); ?>" alt="<?php echo htmlspecialchars($package['title']); ?>">
            <div class="content">
                <h3><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($package['location']); ?></h3>
                <p><?php echo htmlspecialchars($package['description']); ?></p>
                <?php if($package['duration']): ?>
                    <p><i class="fas fa-clock"></i> Duration: <?php echo htmlspecialchars($package['duration']); ?></p>
                <?php endif; ?>
                <div class="stars">
                    <?php for($i=0; $i<$stars; $i++): ?>
                        <i class="fas fa-star"></i>
                    <?php endfor; ?>
                    <?php if($hasHalf): ?>
                        <i class="fas fa-star-half-alt"></i>
                    <?php endif; ?>
                    <?php for($i=$stars+($hasHalf?1:0); $i<5; $i++): ?>
                        <i class="far fa-star"></i>
                    <?php endfor; ?>
                </div>
                <div class="price">₹<?php echo number_format($package['discount_price']); ?> <span>₹<?php echo number_format($package['price']); ?></span></div>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <form action="book.php" method="POST" style="margin-top: 2rem;">
                        <input type="hidden" name="destination" value="<?php echo htmlspecialchars($package['location']); ?>">
                        <div class="inputBox">
                            <h3><i class="fas fa-user-friends"></i> No of Persons</h3>
                            <input type="number" name="persons" placeholder="Number of Guests" min="1" required>
                        </div>
                        <div class="inputBox">
                            <h3><i class="fas fa-phone-alt"></i> Phone No</h3>
                            <input type="tel" name="phone" placeholder="Contact Number" required>
                        </div>
                        <div class="inputBox">
                            <h3><i class="fas fa-plane-arrival"></i> Arrival Date</h3>
                            <input type="date" name="arrival_date" required>
                        </div>
                        <div class="inputBox">
                            <h3><i class="fas fa-plane-departure"></i> Departure Date</h3>
                            <input type="date" name="departure_date" required>
                        </div>
                        <input type="submit" class="btn" value="Book Now">
                    </form>
                <?php else: ?>
                    <p style="margin-top: 2rem; font-size: 1.5rem; text-align: center;">
                        <a href="login.php" class="btn">Login to Book</a>
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php
$stmt->close();
$conn->close();
require_once 'includes/footer.php';
?>
