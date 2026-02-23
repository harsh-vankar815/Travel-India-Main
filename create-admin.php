<?php
require_once 'config/database.php';

$conn = getDBConnection();

// Check if admin user exists
$check = $conn->prepare("SELECT id FROM users WHERE email = 'admin@travelindia.com'");
$check->execute();
$result = $check->get_result();

if ($result->num_rows == 0) {
    // Admin user doesn't exist, create it
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $name = 'Admin';
    $email = 'admin@travelindia.com';
    $role = 'admin';
    $stmt->bind_param("ssss", $name, $email, $admin_password, $role);
    
    if ($stmt->execute()) {
        echo "<h2 style='color: green; text-align: center; margin-top: 50px;'>✅ Admin user created successfully!</h2>";
        echo "<div style='text-align: center; margin-top: 20px; font-size: 18px;'>";
        echo "<p><strong>Email:</strong> admin@travelindia.com</p>";
        echo "<p><strong>Password:</strong> admin123</p>";
        echo "<p><a href='login.php' style='color: blue;'>Click here to login</a></p>";
        echo "</div>";
    } else {
        echo "<h2 style='color: red; text-align: center; margin-top: 50px;'>❌ Error creating admin user: " . $stmt->error . "</h2>";
    }
    $stmt->close();
} else {
    echo "<h2 style='color: orange; text-align: center; margin-top: 50px;'>ℹ️ Admin user already exists!</h2>";
    echo "<div style='text-align: center; margin-top: 20px; font-size: 18px;'>";
    echo "<p><strong>Email:</strong> admin@travelindia.com</p>";
    echo "<p><strong>Password:</strong> admin123</p>";
    echo "<p><a href='login.php' style='color: blue;'>Click here to login</a></p>";
    echo "</div>";
}

$check->close();
$conn->close();
?>
