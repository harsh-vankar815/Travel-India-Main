<?php
require_once __DIR__ . '/../config/database.php';

if (!isset($pageTitle)) {
    $pageTitle = 'Sabarkantha Tours & Travels';
}

if (!isset($loadSwiper)) {
    $loadSwiper = false;
}

$basePath = getBasePath();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($pageTitle); ?> | Sabarkantha Tours & Travels</title>
  <?php if ($loadSwiper): ?>
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
  <?php endif; ?>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <!-- Google Fonts for better look -->
  <link href="https://fonts.googleapis.com" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo $basePath; ?>/assets/css/style.css">
  <link rel="icon" type="image/png" sizes="32x32" href="<?php echo $basePath; ?>/images/travelIndia.png">
</head>
<body style="margin:0; font-family: 'Poppins', sans-serif;">

<header style="position: sticky; top: 0; left: 0; right: 0; background: #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.1); display: flex; align-items: center; justify-content: space-between; padding: 15px 7%; z-index: 1000;">
  
  <div class="navbar-brand">
    <a href="<?php echo $basePath; ?>/index.php" class="site-title" style="font-size: 24px; font-weight: 700; color: #333; text-decoration: none; text-transform: uppercase;">
      Tours <span style="color: #27ae60;">& Travels</span>
    </a>
  </div>

  <nav class="navbar" style="display: flex; gap: 20px;">
    <a href="<?php echo $basePath; ?>/index.php#home" style="font-size: 16px; color: #666; text-decoration: none; font-weight: 500; transition: 0.3s;">Home</a>
    <a href="<?php echo $basePath; ?>/packages.php" style="font-size: 16px; color: #666; text-decoration: none; font-weight: 500;">Packages</a>
    <a href="<?php echo $basePath; ?>/gallery.php" style="font-size: 16px; color: #666; text-decoration: none; font-weight: 500;">Gallery</a>
    <a href="<?php echo $basePath; ?>/about.php" style="font-size: 16px; color: #666; text-decoration: none; font-weight: 500;">About</a>
    <a href="<?php echo $basePath; ?>/contact.php" style="font-size: 16px; color: #666; text-decoration: none; font-weight: 500;">Contact</a>
  </nav>

  <div class="icons" style="display: flex; align-items: center; gap: 15px;">
    <?php if (isset($_SESSION['user_id'])): ?>
      <span class="user-greeting" style="font-size: 14px; color: #333; font-weight: 600;">Hi, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Guest'); ?></span>
      <a href="<?php echo $basePath; ?>/my-bookings.php" class="btn" style="padding: 8px 15px; border: 1px solid #27ae60; color: white; text-decoration: none; border-radius: 5px; font-size: 14px;">My Bookings</a>
      <a href="<?php echo $basePath; ?>/logout.php" class="btn" style="padding: 8px 15px; background: #ee5253; color: #fff; text-decoration: none; border-radius: 5px; font-size: 14px;">Logout</a>
    <?php else: ?>
      <a href="<?php echo $basePath; ?>/login.php" class="btn" style="padding: 8px 20px; border: 1px solid #27ae60; color: white; text-decoration: none; border-radius: 5px; font-size: 14px; font-weight: 500;">Login</a>
      <a href="<?php echo $basePath; ?>/register.php" class="btn" style="padding: 8px 20px; background: #27ae60; color: #fff; text-decoration: none; border-radius: 5px; font-size: 14px; font-weight: 500;">Register</a>
    <?php endif; ?>
    <i class="fas fa-bars" id="menu-bar" style="display: none; font-size: 25px; color: #333; cursor: pointer;"></i>
  </div>
</header>
