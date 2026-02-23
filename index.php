<?php
$pageTitle = "Home";
$loadSwiper = true; // Only index has review slider
require_once 'includes/header.php';
require_once 'config/database.php';
?>

<section class="home" id="home">
    <div class="content">
        <h3>Sabarkantha Tours & Travels</h3>
        <p>Explore Gujarat with us — Polo Forest, Hills & Heritage.</p>
        <p>Your trusted travel partner in Sabarkantha.</p>
        <a href="packages.php" class="btnmain">Explore Packages>>></a>
    </div>
    <div class="controls">
        <span class="img-btn active" data-src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1200"></span>
        <span class="img-btn" data-src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=1200"></span>
        <span class="img-btn" data-src="https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=1200"></span>
        <span class="img-btn" data-src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=1200"></span>
        <span class="img-btn" data-src="https://images.unsplash.com/photo-1519681393784-d120267933ba?w=1200"></span>
    </div>
    <div class="img-container">
        <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1200" id="img-slider" fetchpriority="high" alt="Sabarkantha Tours">
    </div>
</section>

<br />

<section class="book" id="book">
    <h1 class="heading"><span>BOOK NOW</span></h1>
    <br />
    <div class="row">
        <div class="image">
            <img src="images/book-img.png" alt="Book travel" loading="lazy">
        </div>
        <form action="book.php" method="POST">
            <?php if (!isset($_SESSION['user_id'])): ?>
                <div class="alert alert-error">Please <a href="login.php" style="color: var(--anycolor); font-weight: 600;">login</a> to book a package.</div>
            <?php endif; ?>
            <div class="inputBox">
                <h3><i class="fas fa-map-marker-alt"></i> Location </h3>
                <input type="text" name="destination" placeholder="Destination Name" required>
            </div>
            <div class="inputBox">
                <h3><i class="fas fa-user-friends"></i> No of Persons </h3>
                <input type="number" name="persons" placeholder="Number of Guests" min="1" required>
            </div>
            <div class="inputBox">
                <h3><i class="fas fa-phone-alt"></i> Phone No </h3>
                <input type="tel" name="phone" placeholder="Contact Number" required>
            </div>
            <div class="inputBox">
                <h3><i class="fas fa-plane-arrival"></i> Arrival Date </h3>
                <input type="date" name="arrival_date" required>
            </div>
            <div class="inputBox">
                <h3><i class="fas fa-plane-departure"></i> Departure Date </h3>
                <input type="date" name="departure_date" required>
            </div>
            <input type="submit" class="btn" value="Book Now" <?php echo !isset($_SESSION['user_id']) ? 'disabled' : ''; ?>>
        </form>
    </div>
</section>

<br />

<section class="services" id="services">
    <h1 class="heading"><span>SERVICES</span></h1>
    <br />
    <div class="box-container">
        <div class="box">
            <i class="fas fa-wifi"></i>
            <h3>Wifi</h3>
            <p>Wifi available during travel. Connectivity may vary by transport and route in Sabarkantha.</p>
        </div>
        <div class="box">
            <i class="fas fa-hotel"></i>
            <h3>Comfortable Stay</h3>
            <p>Affordable hotels and nature camps. Specify your preference while booking — we cover Polo Forest, Idar, Himmatnagar & more.</p>
        </div>
        <div class="box">
            <i class="fas fa-utensils"></i>
            <h3>Food & Beverages</h3>
            <p>Meals included in packages. Local Gujarati and North Indian options available on request.</p>
        </div>
        <div class="box">
            <i class="fas fa-bullhorn"></i>
            <h3>Safety First</h3>
            <p>Your safety is our priority. Trained guides and well-maintained vehicles for all Sabarkantha tours.</p>
        </div>
        <div class="box">
            <i class="fas fa-money-bill-wave"></i>
            <h3>Easy Payment</h3>
            <p>PhonePe, Paytm, UPI, Cash & Card accepted. Flexible payment options for all packages.</p>
        </div>
        <div class="box">
            <i class="fas fa-car"></i>
            <h3>Comfortable Travel</h3>
            <p>AC/Non-AC cabs and buses. We arrange pick-up from Himmatnagar, Ahmedabad or your location.</p>
        </div>
        <div class="box">
            <i class="fas fa-hiking"></i>
            <h3>Polo Forest & Treks</h3>
            <p>Guided treks and camping in Polo Forest. Perfect for nature lovers and weekend getaways.</p>
        </div>
        <div class="box">
            <i class="fas fa-leaf"></i>
            <h3>Eco-Friendly</h3>
            <p>We promote responsible tourism and keep our destinations clean for future travellers.</p>
        </div>
    </div>
</section>

<br />

<section class="packages" id="packages">
    <h1 class="heading"><span>FEATURED PACKAGES</span></h1>
    <br />
    <div class="box-container">
        <?php
        $conn = getDBConnection();
        $sql = "SELECT * FROM packages WHERE status='active' ORDER BY created_at DESC LIMIT 6";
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
        }
        ?>
    </div>
    <div style="text-align: center; margin-top: 3rem;">
        <a href="packages.php" class="btn">View All Packages</a>
    </div>
</section>

<br />

<section class="review" id="review">
    <h1 class="heading"><span>REVIEWS</span></h1>
    <br />
    <div class="swiper-container review-slider">
        <div class="swiper-wrapper">
            <?php
            $sql = "SELECT r.*, u.name as user_name FROM reviews r 
                    LEFT JOIN users u ON r.user_id = u.id 
                    WHERE r.status='approved' ORDER BY r.created_at DESC LIMIT 4";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $stars = $row['rating'];
            ?>
            <div class="swiper-slide">
                <div class="box">
                    <img src="<?php echo $row['image'] ? htmlspecialchars($row['image']) : 'images/pic1.jpg'; ?>" alt="" loading="lazy">
                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p><?php echo htmlspecialchars($row['comment']); ?></p>
                    <div class="stars">
                        <?php for($i=0; $i<$stars; $i++): ?>
                            <i class="fas fa-star"></i>
                        <?php endfor; ?>
                        <?php for($i=$stars; $i<5; $i++): ?>
                            <i class="far fa-star"></i>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
            <?php
                }
            }
            $conn->close();
            ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
