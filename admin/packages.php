<?php
require_once 'auth-check.php';
require_once '../config/database.php';

$conn = getDBConnection();
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $title = $_POST['title'];
        $location = $_POST['location'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $discount_price = $_POST['discount_price'];
        $duration = $_POST['duration'];
        $image = $_POST['image'];
        $rating = $_POST['rating'] ?? 0;
        
        $stmt = $conn->prepare("INSERT INTO packages (title, location, description, price, discount_price, duration, image, rating) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssddssd", $title, $location, $description, $price, $discount_price, $duration, $image, $rating);
        if ($stmt->execute()) {
            $message = "Package added successfully!";
            $messageType = 'success';
        } else {
            $message = "Error adding package.";
            $messageType = 'error';
        }
        $stmt->close();
    } elseif ($_POST['action'] == 'update') {
        $id = $_POST['id'];
        $title = $_POST['title'];
        $location = $_POST['location'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $discount_price = $_POST['discount_price'];
        $duration = $_POST['duration'];
        $image = $_POST['image'];
        $rating = $_POST['rating'];
        $status = $_POST['status'];
        
        $stmt = $conn->prepare("UPDATE packages SET title=?, location=?, description=?, price=?, discount_price=?, duration=?, image=?, rating=?, status=? WHERE id=?");
        $stmt->bind_param("sssddssdsi", $title, $location, $description, $price, $discount_price, $duration, $image, $rating, $status, $id);
        if ($stmt->execute()) {
            $message = "Package updated successfully!";
            $messageType = 'success';
        } else {
            $message = "Error updating package.";
            $messageType = 'error';
        }
        $stmt->close();
    } elseif ($_POST['action'] == 'delete') {
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM packages WHERE id=?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $message = "Package deleted successfully!";
            $messageType = 'success';
        } else {
            $message = "Error deleting package.";
            $messageType = 'error';
        }
        $stmt->close();
    }
}

$packages = $conn->query("SELECT * FROM packages ORDER BY created_at DESC");
$pageTitle = "Manage Packages";
require_once '../includes/header.php';
?>

<div class="admin-container">
    <div class="admin-header">
        <h1>Manage Packages</h1>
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

    <div style="margin-bottom: 3rem;">
        <button onclick="showAddForm()" class="btn">Add New Package</button>
    </div>

    <div id="add-form" style="display: none; background: #fff; padding: 2rem; border-radius: 10px; margin-bottom: 2rem; box-shadow: 0 1rem 2rem rgba(0,0,0,.1);">
        <h2 style="font-family: var(--heading-font); margin-bottom: 2rem;">Add New Package</h2>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" required>
            </div>
            <div class="form-group">
                <label>Location</label>
                <input type="text" name="location" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" required></textarea>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label>Price</label>
                    <input type="number" name="price" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Discount Price</label>
                    <input type="number" name="discount_price" step="0.01" required>
                </div>
            </div>
            <div class="form-group">
                <label>Duration</label>
                <input type="text" name="duration" placeholder="e.g., 3 Days 2 Nights">
            </div>
            <div class="form-group">
                <label>Image Path</label>
                <input type="text" name="image" placeholder="images/p-1.jpg" required>
            </div>
            <div class="form-group">
                <label>Rating (0-5)</label>
                <input type="number" name="rating" step="0.1" min="0" max="5" value="0">
            </div>
            <button type="submit" class="btn">Add Package</button>
            <button type="button" onclick="hideAddForm()" class="btn" style="background: #dc3545;">Cancel</button>
        </form>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Location</th>
                <th>Price</th>
                <th>Discount</th>
                <th>Rating</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($pkg = $packages->fetch_assoc()): ?>
            <tr>
                <td><?php echo $pkg['id']; ?></td>
                <td><?php echo htmlspecialchars($pkg['title']); ?></td>
                <td><?php echo htmlspecialchars($pkg['location']); ?></td>
                <td>₹<?php echo number_format($pkg['price']); ?></td>
                <td>₹<?php echo number_format($pkg['discount_price']); ?></td>
                <td><?php echo $pkg['rating']; ?></td>
                <td><span class="status-badge status-<?php echo $pkg['status']; ?>"><?php echo ucfirst($pkg['status']); ?></span></td>
                <td>
                    <button onclick="editPackage(<?php echo htmlspecialchars(json_encode($pkg)); ?>)" class="btn" style="padding: 0.5rem 1rem; font-size: 1.3rem;">Edit</button>
                    <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $pkg['id']; ?>">
                        <button type="submit" class="btn" style="background: #dc3545; padding: 0.5rem 1rem; font-size: 1.3rem;">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div id="edit-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 10000; align-items: center; justify-content: center;">
    <div style="background: #fff; padding: 3rem; border-radius: 10px; max-width: 600px; width: 90%; max-height: 90vh; overflow-y: auto;">
        <h2 style="font-family: var(--heading-font); margin-bottom: 2rem;">Edit Package</h2>
        <form method="POST" id="edit-form">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit-id">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" id="edit-title" required>
            </div>
            <div class="form-group">
                <label>Location</label>
                <input type="text" name="location" id="edit-location" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" id="edit-description" required></textarea>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label>Price</label>
                    <input type="number" name="price" id="edit-price" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Discount Price</label>
                    <input type="number" name="discount_price" id="edit-discount-price" step="0.01" required>
                </div>
            </div>
            <div class="form-group">
                <label>Duration</label>
                <input type="text" name="duration" id="edit-duration">
            </div>
            <div class="form-group">
                <label>Image Path</label>
                <input type="text" name="image" id="edit-image" required>
            </div>
            <div class="form-group">
                <label>Rating</label>
                <input type="number" name="rating" id="edit-rating" step="0.1" min="0" max="5">
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" id="edit-status">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <button type="submit" class="btn">Update Package</button>
            <button type="button" onclick="closeEditModal()" class="btn" style="background: #dc3545;">Cancel</button>
        </form>
    </div>
</div>

<script>
function showAddForm() {
    document.getElementById('add-form').style.display = 'block';
}

function hideAddForm() {
    document.getElementById('add-form').style.display = 'none';
}

function editPackage(pkg) {
    document.getElementById('edit-id').value = pkg.id;
    document.getElementById('edit-title').value = pkg.title;
    document.getElementById('edit-location').value = pkg.location;
    document.getElementById('edit-description').value = pkg.description;
    document.getElementById('edit-price').value = pkg.price;
    document.getElementById('edit-discount-price').value = pkg.discount_price;
    document.getElementById('edit-duration').value = pkg.duration || '';
    document.getElementById('edit-image').value = pkg.image;
    document.getElementById('edit-rating').value = pkg.rating;
    document.getElementById('edit-status').value = pkg.status;
    document.getElementById('edit-modal').style.display = 'flex';
}

function closeEditModal() {
    document.getElementById('edit-modal').style.display = 'none';
}
</script>

<?php
$conn->close();
require_once '../includes/footer.php';
?>
