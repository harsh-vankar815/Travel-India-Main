<?php
$pageTitle = "Packages";
require_once 'includes/header.php';
require_once 'config/database.php';
?>

<section class="packages" id="packages">
    <h1 class="heading"><span>ALL PACKAGES</span></h1>
    <br />
    <div class="box-container">
        <?php
        $conn = getDBConnection();
        $sql = "SELECT * FROM packages WHERE status='active' ORDER BY created_at DESC";
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $stars = floor($row['rating']);
                $hasHalf = ($row['rating'] - $stars) >= 0.5;
        ?>
        <div class="box">
            <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" loading="lazy">
            <div class="content">
                <h3><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($row['location']); ?></h3>
                <p><?php echo htmlspecialchars($row['description']); ?></p>
                <?php if($row['duration']): ?>
                    <p><i class="fas fa-clock"></i> Duration: <?php echo htmlspecialchars($row['duration']); ?></p>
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
                <div class="price">₹<?php echo number_format($row['discount_price']); ?> <span>₹<?php echo number_format($row['price']); ?></span></div>
                <a href="package-details.php?id=<?php echo $row['id']; ?>" class="btn">Book Now</a>
            </div>
        </div>
        <?php
            }
        } else {
            echo '<p style="text-align: center; font-size: 2rem; width: 100%;">No packages available at the moment.</p>';
        }
        $conn->close();
        ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
