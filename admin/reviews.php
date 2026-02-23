<?php
require_once 'auth-check.php';
require_once '../config/database.php';

$conn = getDBConnection();
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'update_status') {
        $id = $_POST['id'];
        $status = $_POST['status'];
        $stmt = $conn->prepare("UPDATE reviews SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $id);
        if ($stmt->execute()) {
            $message = "Review status updated successfully!";
            $messageType = 'success';
        } else {
            $message = "Error updating review.";
            $messageType = 'error';
        }
        $stmt->close();
    }
}

$reviews = $conn->query("SELECT r.*, u.name as user_name FROM reviews r 
                         LEFT JOIN users u ON r.user_id = u.id 
                         ORDER BY r.created_at DESC");
$pageTitle = "Manage Reviews";
require_once '../includes/header.php';
?>

<div class="admin-container">
    <div class="admin-header">
        <h1>Manage Reviews</h1>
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

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Name</th>
                <th>Rating</th>
                <th>Comment</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($review = $reviews->fetch_assoc()): ?>
            <tr>
                <td><?php echo $review['id']; ?></td>
                <td><?php echo htmlspecialchars($review['user_name'] ?: 'Guest'); ?></td>
                <td><?php echo htmlspecialchars($review['name']); ?></td>
                <td><?php echo $review['rating']; ?> <i class="fas fa-star" style="color: rgb(255, 187, 0);"></i></td>
                <td><?php echo htmlspecialchars(substr($review['comment'], 0, 50)) . (strlen($review['comment']) > 50 ? '...' : ''); ?></td>
                <td><span class="status-badge status-<?php echo strtolower($review['status']); ?>"><?php echo ucfirst($review['status']); ?></span></td>
                <td><?php echo date('d M Y', strtotime($review['created_at'])); ?></td>
                <td>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="action" value="update_status">
                        <input type="hidden" name="id" value="<?php echo $review['id']; ?>">
                        <select name="status" onchange="this.form.submit()" style="padding: 0.5rem; font-size: 1.3rem;">
                            <option value="pending" <?php echo $review['status']=='pending'?'selected':''; ?>>Pending</option>
                            <option value="approved" <?php echo $review['status']=='approved'?'selected':''; ?>>Approved</option>
                            <option value="rejected" <?php echo $review['status']=='rejected'?'selected':''; ?>>Rejected</option>
                        </select>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php
$conn->close();
require_once '../includes/footer.php';
?>
