<?php
if (!isset($loadSwiper)) {
    $loadSwiper = false;
}

if (!function_exists('getBasePath')) {
    // Note: Make sure this file exists or remove this block
    // require_once __DIR__ . '/../config/database.php';
}

$basePath = isset($basePath) ? $basePath : ''; 
?>

<!-- Footer Styling with Inline CSS -->
<footer class="footer" style="background: #222; color: #fff; padding: 50px 10%; font-family: 'Poppins', sans-serif;">
  <div class="box-container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">
    
    <div class="box">
      <h3 style="font-size: 22px; color: #27ae60; margin-bottom: 20px;">Sabarkantha Tours</h3>
      <p style="font-size: 14px; line-height: 2; color: #bbb;">Local tours and travels agency based in Sabarkantha, Gujarat. Trusted trips to Polo Forest and nearby destinations.</p>
    </div>

    <div class="box">
      <h3 style="font-size: 22px; color: #27ae60; margin-bottom: 20px;">Quick Links</h3>
      <div style="display: flex; flex-direction: column;">
          <a href="<?php echo $basePath; ?>/index.php#home" style="color: #bbb; text-decoration: none; margin-bottom: 10px; font-size: 15px; transition: 0.3s;"><i class="fas fa-angle-right" style="color: #27ae60; padding-right: 10px;"></i> Home</a>
          <a href="<?php echo $basePath; ?>/packages.php" style="color: #bbb; text-decoration: none; margin-bottom: 10px; font-size: 15px;"><i class="fas fa-angle-right" style="color: #27ae60; padding-right: 10px;"></i> Packages</a>
          <a href="<?php echo $basePath; ?>/gallery.php" style="color: #bbb; text-decoration: none; margin-bottom: 10px; font-size: 15px;"><i class="fas fa-angle-right" style="color: #27ae60; padding-right: 10px;"></i> Gallery</a>
          <a href="<?php echo $basePath; ?>/about.php" style="color: #bbb; text-decoration: none; margin-bottom: 10px; font-size: 15px;"><i class="fas fa-angle-right" style="color: #27ae60; padding-right: 10px;"></i> About</a>
          <a href="<?php echo $basePath; ?>/contact.php" style="color: #bbb; text-decoration: none; margin-bottom: 10px; font-size: 15px;"><i class="fas fa-angle-right" style="color: #27ae60; padding-right: 10px;"></i> Contact</a>
      </div>
    </div>

    <div class="box">
      <h3 style="font-size: 22px; color: #27ae60; margin-bottom: 20px;">Contact Info</h3>
      <p style="font-size: 15px; color: #bbb; margin-bottom: 15px;"><i class="fas fa-phone" style="color: #27ae60; padding-right: 10px;"></i> +91-00000 00000</p>
      <p style="font-size: 15px; color: #bbb; margin-bottom: 15px;"><i class="fas fa-envelope" style="color: #27ae60; padding-right: 10px;"></i> Travelindia@agency.com</p>
      <p style="font-size: 15px; color: #bbb; margin-bottom: 15px;"><i class="fas fa-map-marker-alt" style="color: #27ae60; padding-right: 10px;"></i> Sabarkantha, Gujarat, India</p>
    </div>
  </div>

  <div class="credit" style="text-align: center; margin-top: 40px; padding-top: 25px; border-top: 1px solid #444; font-size: 16px; color: #bbb;">
    © <?php echo date('Y'); ?> <span style="color: #27ae60;">Sabarkantha Tours & Travels</span>. All rights reserved.
  </div>
</footer>

<?php if ($loadSwiper): ?>
  <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<?php endif; ?>
<script src="<?php echo $basePath; ?>/assets/js/script.js"></script>
</body>
</html>
