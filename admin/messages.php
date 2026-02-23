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
        $stmt = $conn->prepare("UPDATE contact_messages SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $id);
        if ($stmt->execute()) {
            $message = "Message status updated successfully!";
            $messageType = 'success';
        } else {
            $message = "Error updating message.";
            $messageType = 'error';
        }
        $stmt->close();
    }
}

$messages = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
$pageTitle = "Contact Messages";
require_once '../includes/header.php';
?>

<div class="admin-container">
    <div class="admin-header">
        <h1>Contact Messages</h1>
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
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($msg = $messages->fetch_assoc()): ?>
            <tr>
                <td><?php echo $msg['id']; ?></td>
                <td><?php echo htmlspecialchars($msg['name']); ?></td>
                <td><?php echo htmlspecialchars($msg['email']); ?></td>
                <td><?php echo htmlspecialchars($msg['phone'] ?: 'N/A'); ?></td>
                <td><?php echo htmlspecialchars($msg['subject'] ?: 'N/A'); ?></td>
                <td><?php echo htmlspecialchars(substr($msg['message'], 0, 50)) . (strlen($msg['message']) > 50 ? '...' : ''); ?></td>
                <td><span class="status-badge status-<?php echo strtolower($msg['status']); ?>"><?php echo ucfirst($msg['status']); ?></span></td>
                <td><?php echo date('d M Y', strtotime($msg['created_at'])); ?></td>
                <td>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="action" value="update_status">
                        <input type="hidden" name="id" value="<?php echo $msg['id']; ?>">
                        <select name="status" onchange="this.form.submit()" style="padding: 0.5rem; font-size: 1.3rem;">
                            <option value="unread" <?php echo $msg['status']=='unread'?'selected':''; ?>>Unread</option>
                            <option value="read" <?php echo $msg['status']=='read'?'selected':''; ?>>Read</option>
                            <option value="replied" <?php echo $msg['status']=='replied'?'selected':''; ?>>Replied</option>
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
