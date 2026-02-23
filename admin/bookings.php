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
        $stmt = $conn->prepare("UPDATE bookings SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $id);
        if ($stmt->execute()) {
            $message = "Booking status updated successfully!";
            $messageType = 'success';
        } else {
            $message = "Error updating booking.";
            $messageType = 'error';
        }
        $stmt->close();
    }
}

$bookings = $conn->query("SELECT b.*, u.name as user_name, u.email as user_email, p.title as package_title 
                          FROM bookings b 
                          LEFT JOIN users u ON b.user_id = u.id 
                          LEFT JOIN packages p ON b.package_id = p.id 
                          ORDER BY b.created_at DESC");
$pageTitle = "Manage Bookings";
require_once '../includes/header.php';
?>

<div class="admin-container">
    <div class="admin-header">
        <h1>Manage Bookings</h1>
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
                <th>Package</th>
                <th>Destination</th>
                <th>Persons</th>
                <th>Phone</th>
                <th>Arrival</th>
                <th>Departure</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($booking = $bookings->fetch_assoc()): ?>
            <tr>
                <td><?php echo $booking['id']; ?></td>
                <td><?php echo htmlspecialchars($booking['user_name']); ?><br><small><?php echo htmlspecialchars($booking['user_email']); ?></small></td>
                <td><?php echo htmlspecialchars($booking['package_title'] ?: 'N/A'); ?></td>
                <td><?php echo htmlspecialchars($booking['destination']); ?></td>
                <td><?php echo $booking['no_of_persons']; ?></td>
                <td><?php echo htmlspecialchars($booking['phone']); ?></td>
                <td><?php echo date('d M Y', strtotime($booking['arrival_date'])); ?></td>
                <td><?php echo date('d M Y', strtotime($booking['departure_date'])); ?></td>
                <td>₹<?php echo number_format($booking['total_amount']); ?></td>
                <td><span class="status-badge status-<?php echo strtolower($booking['status']); ?>"><?php echo ucfirst($booking['status']); ?></span></td>
                <td>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="action" value="update_status">
                        <input type="hidden" name="id" value="<?php echo $booking['id']; ?>">
                        <select name="status" onchange="this.form.submit()" style="padding: 0.5rem; font-size: 1.3rem;">
                            <option value="pending" <?php echo $booking['status']=='pending'?'selected':''; ?>>Pending</option>
                            <option value="confirmed" <?php echo $booking['status']=='confirmed'?'selected':''; ?>>Confirmed</option>
                            <option value="cancelled" <?php echo $booking['status']=='cancelled'?'selected':''; ?>>Cancelled</option>
                            <option value="completed" <?php echo $booking['status']=='completed'?'selected':''; ?>>Completed</option>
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
