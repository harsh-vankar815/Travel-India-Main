<?php
$pageTitle = "Register";
require_once 'includes/header.php';
require_once 'config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if ($name && $email && $password && $confirm_password) {
        if ($password !== $confirm_password) {
            $error = "Passwords do not match!";
        } else {
            $conn = getDBConnection();
            
            // Check if email already exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $error = "Email already registered!";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $name, $email, $phone, $hashed_password);
                
                if ($stmt->execute()) {
                    $success = "Registration successful! You can now login.";
                } else {
                    $error = "Registration failed. Please try again.";
                }
            }
            $stmt->close();
            $conn->close();
        }
    } else {
        $error = "Please fill all required fields!";
    }
}
?>

<section class="register-page">
    <div class="register-page-wrapper">
        <div class="register-page-content">
            <h1 class="register-title">Create Account</h1>
            <p class="register-subtitle">Join TravelIndia and start exploring</p>
            <form action="register.php" method="POST" class="register-form-box">
            <?php if ($error): ?>
                <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            <div class="inputBox">
                <h3><i class="fas fa-user"></i> Full Name</h3>
                <input type="text" name="name" placeholder="Enter your full name" required>
            </div>
            <div class="inputBox">
                <h3><i class="fas fa-envelope"></i> Email</h3>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="inputBox">
                <h3><i class="fas fa-phone-alt"></i> Phone Number</h3>
                <input type="tel" name="phone" placeholder="Enter your phone number">
            </div>
            <div class="inputBox">
                <h3><i class="fas fa-lock"></i> Password</h3>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>
            <div class="inputBox">
                <h3><i class="fas fa-lock"></i> Confirm Password</h3>
                <input type="password" name="confirm_password" placeholder="Confirm your password" required>
            </div>
            <button type="submit" class="btn btn-login">Register Now</button>
            <p class="register-login-link">
                Already have an account? <a href="login.php">Login here</a>
            </p>
        </form>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
