<?php
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$pageTitle = "My Profile";
require_once 'includes/header.php';

$conn = getDBConnection();
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<section class="book">
    <h1 class="heading"><span>MY PROFILE</span></h1>
    <br />
    <div class="row" style="justify-content: center;">
        <div style="max-width: 600px; padding: 2rem; background: #fff; border-radius: 15px; box-shadow: 0 1rem 2rem rgba(0,0,0,.1);">
            <div style="text-align: center; margin-bottom: 2rem;">
                <i class="fas fa-user-circle" style="font-size: 8rem; color: var(--anycolor);"></i>
                <h2 style="font-size: 2.5rem; margin-top: 1rem; font-family: var(--heading-font);"><?php echo htmlspecialchars($user['name']); ?></h2>
            </div>
            <div style="font-size: 1.6rem; line-height: 2.5;">
                <p><i class="fas fa-envelope"></i> <strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                <p><i class="fas fa-phone-alt"></i> <strong>Phone:</strong> <?php echo htmlspecialchars($user['phone'] ?: 'Not provided'); ?></p>
                <p><i class="fas fa-user-tag"></i> <strong>Role:</strong> <?php echo ucfirst($user['role']); ?></p>
                <p><i class="fas fa-calendar"></i> <strong>Member Since:</strong> <?php echo date('d M Y', strtotime($user['created_at'])); ?></p>
            </div>
            <div style="margin-top: 3rem; text-align: center;">
                <a href="my-bookings.php" class="btn">My Bookings</a>
                <?php if ($user['role'] === 'admin'): ?>
                    <a href="admin/dashboard.php" class="btn" style="margin-left: 1rem;">Admin Panel</a>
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
