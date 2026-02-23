<?php
require_once 'auth-check.php';
require_once '../config/database.php';

$conn = getDBConnection();
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $title = $_POST['title'];
        $description = $_POST['description'];
        $image = $_POST['image'];
        $location = $_POST['location'] ?? '';
        
        $stmt = $conn->prepare("INSERT INTO gallery (title, description, image, location) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $title, $description, $image, $location);
        if ($stmt->execute()) {
            $message = "Gallery item added successfully!";
            $messageType = 'success';
        } else {
            $message = "Error adding gallery item.";
            $messageType = 'error';
        }
        $stmt->close();
    } elseif ($_POST['action'] == 'update') {
        $id = $_POST['id'];
        $title = $_POST['title'];
        $description = $_POST['description'];
        $image = $_POST['image'];
        $location = $_POST['location'];
        $status = $_POST['status'];
        
        $stmt = $conn->prepare("UPDATE gallery SET title=?, description=?, image=?, location=?, status=? WHERE id=?");
        $stmt->bind_param("sssssi", $title, $description, $image, $location, $status, $id);
        if ($stmt->execute()) {
            $message = "Gallery item updated successfully!";
            $messageType = 'success';
        } else {
            $message = "Error updating gallery item.";
            $messageType = 'error';
        }
        $stmt->close();
    } elseif ($_POST['action'] == 'delete') {
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM gallery WHERE id=?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $message = "Gallery item deleted successfully!";
            $messageType = 'success';
        } else {
            $message = "Error deleting gallery item.";
            $messageType = 'error';
        }
        $stmt->close();
    }
}

$gallery = $conn->query("SELECT * FROM gallery ORDER BY created_at DESC");
$pageTitle = "Manage Gallery";
require_once '../includes/header.php';
?>

<div class="admin-container">
    <div class="admin-header">
        <h1>Manage Gallery</h1>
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
        <button onclick="showAddForm()" class="btn">Add New Gallery Item</button>
    </div>

    <div id="add-form" style="display: none; background: #fff; padding: 2rem; border-radius: 10px; margin-bottom: 2rem; box-shadow: 0 1rem 2rem rgba(0,0,0,.1);">
        <h2 style="font-family: var(--heading-font); margin-bottom: 2rem;">Add New Gallery Item</h2>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" required></textarea>
            </div>
            <div class="form-group">
                <label>Image Path</label>
                <input type="text" name="image" placeholder="images/g-1.jpg" required>
            </div>
            <div class="form-group">
                <label>Location</label>
                <input type="text" name="location">
            </div>
            <button type="submit" class="btn">Add Item</button>
            <button type="button" onclick="hideAddForm()" class="btn" style="background: #dc3545;">Cancel</button>
        </form>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Location</th>
                <th>Image</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($item = $gallery->fetch_assoc()): ?>
            <tr>
                <td><?php echo $item['id']; ?></td>
                <td><?php echo htmlspecialchars($item['title']); ?></td>
                <td><?php echo htmlspecialchars(substr($item['description'], 0, 50)) . (strlen($item['description']) > 50 ? '...' : ''); ?></td>
                <td><?php echo htmlspecialchars($item['location'] ?: 'N/A'); ?></td>
                <td><img src="<?php echo htmlspecialchars($item['image']); ?>" style="width: 80px; height: 60px; object-fit: cover; border-radius: 5px;"></td>
                <td><span class="status-badge status-<?php echo $item['status']; ?>"><?php echo ucfirst($item['status']); ?></span></td>
                <td>
                    <button onclick="editGallery(<?php echo htmlspecialchars(json_encode($item)); ?>)" class="btn" style="padding: 0.5rem 1rem; font-size: 1.3rem;">Edit</button>
                    <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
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
        <h2 style="font-family: var(--heading-font); margin-bottom: 2rem;">Edit Gallery Item</h2>
        <form method="POST" id="edit-form">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit-id">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" id="edit-title" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" id="edit-description" required></textarea>
            </div>
            <div class="form-group">
                <label>Image Path</label>
                <input type="text" name="image" id="edit-image" required>
            </div>
            <div class="form-group">
                <label>Location</label>
                <input type="text" name="location" id="edit-location">
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" id="edit-status">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <button type="submit" class="btn">Update Item</button>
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

function editGallery(item) {
    document.getElementById('edit-id').value = item.id;
    document.getElementById('edit-title').value = item.title;
    document.getElementById('edit-description').value = item.description;
    document.getElementById('edit-image').value = item.image;
    document.getElementById('edit-location').value = item.location || '';
    document.getElementById('edit-status').value = item.status;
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
