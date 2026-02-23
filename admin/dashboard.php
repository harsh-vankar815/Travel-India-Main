<?php
require_once 'auth-check.php';
require_once '../config/database.php';

$conn = getDBConnection();

// Get statistics
$total_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings")->fetch_assoc()['count'];
$total_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='user'")->fetch_assoc()['count'];
$total_packages = $conn->query("SELECT COUNT(*) as count FROM packages")->fetch_assoc()['count'];
$pending_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status='pending'")->fetch_assoc()['count'];
$total_revenue = $conn->query("SELECT SUM(total_amount) as total FROM bookings WHERE status='confirmed'")->fetch_assoc()['total'] ?? 0;

$pageTitle = "Admin Dashboard";
require_once '../includes/header.php';
?>

<div class="admin-container">
    <div class="admin-header">
        <h1>Admin Dashboard</h1>
        <p>Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
    </div>

    <div class="admin-nav">
        <a href="dashboard.php">Dashboard</a>
        <a href="packages.php">Manage Packages</a>
        <a href="bookings.php">Manage Bookings</a>
        <a href="users.php">Manage Users</a>
        <a href="reviews.php">Manage Reviews</a>
        <a href="messages.php">Contact Messages</a>
        <a href="gallery.php">Manage Gallery</a>
        <a href="../index.php">Back to Website</a>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-bottom: 3rem;">
        <div style="background: #fff; padding: 2rem; border-radius: 10px; box-shadow: 0 1rem 2rem rgba(0,0,0,.1); text-align: center;">
            <i class="fas fa-book" style="font-size: 4rem; color: var(--anycolor); margin-bottom: 1rem;"></i>
            <h3 style="font-size: 2.5rem; margin-bottom: 0.5rem;"><?php echo $total_bookings; ?></h3>
            <p style="font-size: 1.5rem; color: #666;">Total Bookings</p>
        </div>
        <div style="background: #fff; padding: 2rem; border-radius: 10px; box-shadow: 0 1rem 2rem rgba(0,0,0,.1); text-align: center;">
            <i class="fas fa-users" style="font-size: 4rem; color: var(--anycolor); margin-bottom: 1rem;"></i>
            <h3 style="font-size: 2.5rem; margin-bottom: 0.5rem;"><?php echo $total_users; ?></h3>
            <p style="font-size: 1.5rem; color: #666;">Total Users</p>
        </div>
        <div style="background: #fff; padding: 2rem; border-radius: 10px; box-shadow: 0 1rem 2rem rgba(0,0,0,.1); text-align: center;">
            <i class="fas fa-box" style="font-size: 4rem; color: var(--anycolor); margin-bottom: 1rem;"></i>
            <h3 style="font-size: 2.5rem; margin-bottom: 0.5rem;"><?php echo $total_packages; ?></h3>
            <p style="font-size: 1.5rem; color: #666;">Total Packages</p>
        </div>
        <div style="background: #fff; padding: 2rem; border-radius: 10px; box-shadow: 0 1rem 2rem rgba(0,0,0,.1); text-align: center;">
            <i class="fas fa-clock" style="font-size: 4rem; color: #ffc107; margin-bottom: 1rem;"></i>
            <h3 style="font-size: 2.5rem; margin-bottom: 0.5rem;"><?php echo $pending_bookings; ?></h3>
            <p style="font-size: 1.5rem; color: #666;">Pending Bookings</p>
        </div>
        <div style="background: #fff; padding: 2rem; border-radius: 10px; box-shadow: 0 1rem 2rem rgba(0,0,0,.1); text-align: center;">
            <i class="fas fa-rupee-sign" style="font-size: 4rem; color: #28a745; margin-bottom: 1rem;"></i>
            <h3 style="font-size: 2.5rem; margin-bottom: 0.5rem;">₹<?php echo number_format($total_revenue); ?></h3>
            <p style="font-size: 1.5rem; color: #666;">Total Revenue</p>
        </div>
    </div>

    <h2 style="font-family: var(--heading-font); margin-bottom: 2rem;">Recent Bookings</h2>
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Destination</th>
                <th>Persons</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT b.*, u.name as user_name FROM bookings b 
                    LEFT JOIN users u ON b.user_id = u.id 
                    ORDER BY b.created_at DESC LIMIT 10";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
            ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                <td><?php echo htmlspecialchars($row['destination']); ?></td>
                <td><?php echo $row['no_of_persons']; ?></td>
                <td>₹<?php echo number_format($row['total_amount']); ?></td>
                <td><span class="status-badge status-<?php echo strtolower($row['status']); ?>"><?php echo ucfirst($row['status']); ?></span></td>
                <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
            </tr>
            <?php
                }
            } else {
                echo '<tr><td colspan="7" style="text-align: center;">No bookings found</td></tr>';
            }
            ?>
        </tbody>
    </table>
</div>

<?php
$conn->close();
require_once '../includes/footer.php';
?>
