<?php
$pageTitle = "Gallery";
require_once 'includes/header.php';
require_once 'config/database.php';
?>

<section class="gallery" id="gallery">
    <h1 class="heading"><span>GALLERY</span></h1>
    <br />
    <div class="box-container">
        <?php
        $conn = getDBConnection();
        $sql = "SELECT * FROM gallery WHERE status='active' ORDER BY created_at DESC";
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
        ?>
        <div class="box">
            <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" loading="lazy">
            <div class="content">
                <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                <p><?php echo htmlspecialchars($row['description']); ?></p>
                <?php if($row['location']): ?>
                    <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($row['location']); ?></p>
                <?php endif; ?>
                <a href="#" class="btn">See More</a>
            </div>
        </div>
        <?php
            }
        } else {
            // Fallback to static images if database is empty
            $staticImages = [
                ['image' => 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?w=800', 'title' => 'Polo Forest', 'desc' => 'Lush green Polo Forest — trekking and camping in Sabarkantha.'],
                ['image' => 'https://images.unsplash.com/photo-1548013146-72439968b0b7?w=800', 'title' => 'Khedbrahma Temple', 'desc' => 'Ancient Sun Temple and heritage at Khedbrahma.'],
                ['image' => 'https://images.unsplash.com/photo-1566507592333-c8c3280e2ecd?w=800', 'title' => 'Idar Fort', 'desc' => 'Historical Idar Fort and heritage sites.'],
                ['image' => 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=800', 'title' => 'Himmatnagar', 'desc' => 'Himmatnagar — headquarters of Sabarkantha district.'],
                ['image' => 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=800', 'title' => 'Forest Trail', 'desc' => 'Scenic trails and nature in Sabarkantha.'],
                ['image' => 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?w=800', 'title' => 'Camping', 'desc' => 'Camping under the stars at Polo Forest.'],
                ['image' => 'https://images.unsplash.com/photo-1519681393784-d120267933ba?w=800', 'title' => 'Gujarat Hills', 'desc' => 'Hills and landscapes of Gujarat.'],
                ['image' => 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=800', 'title' => 'Travel with us', 'desc' => 'Comfortable travel across Sabarkantha.']
            ];
            foreach($staticImages as $img) {
        ?>
        <div class="box">
            <img src="<?php echo $img['image']; ?>" alt="<?php echo $img['title']; ?>" loading="lazy">
            <div class="content">
                <h3><?php echo $img['title']; ?></h3>
                <p><?php echo $img['desc']; ?></p>
                <a href="#" class="btn">See More</a>
            </div>
        </div>
        <?php
            }
        }
        if(isset($conn)) $conn->close();
        ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
