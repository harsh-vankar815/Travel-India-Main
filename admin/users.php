<?php
require_once 'auth-check.php';
require_once '../config/database.php';

$conn = getDBConnection();
$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
$pageTitle = "Manage Users";
require_once '../includes/header.php';
?>

<div class="admin-container">
    <div class="admin-header">
        <h1>Manage Users</h1>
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

    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Registered</th>
            </tr>
        </thead>
        <tbody>
            <?php while($user = $users->fetch_assoc()): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo htmlspecialchars($user['name']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><?php echo htmlspecialchars($user['phone'] ?: 'N/A'); ?></td>
                <td><span class="status-badge status-<?php echo $user['role']; ?>"><?php echo ucfirst($user['role']); ?></span></td>
                <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php
$conn->close();
require_once '../includes/footer.php';
?>
