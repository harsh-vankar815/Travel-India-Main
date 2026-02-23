<?php
require_once 'config/database.php';

$redirect_admin = (isset($_GET['redirect']) && $_GET['redirect'] === 'admin') || (isset($_POST['redirect']) && $_POST['redirect'] === 'admin');
$base = getBasePath();

// If already logged in as admin, go to dashboard (or login form if they came for admin)
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
        header('Location: ' . $base . '/admin/dashboard.php');
        exit();
    }
    // Logged in as normal user but trying to access admin area - clear session so they can login as admin
    if ($redirect_admin) {
        $_SESSION = [];
        session_destroy();
        session_start();
    } else {
        header('Location: ' . $base . '/index.php');
        exit();
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($email && $password) {
        $conn = getDBConnection();
        $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                
                if (isset($_POST['remember'])) {
                    setcookie('user_email', $email, time() + (86400 * 30), '/');
                }
                
                if ($user['role'] === 'admin') {
                    header('Location: ' . getBasePath() . '/admin/dashboard.php');
                    exit();
                }
                if ($redirect_admin) {
                    $error = 'This account is not an admin. Please use admin credentials.';
                } else {
                    header('Location: ' . getBasePath() . '/index.php');
                    exit();
                }
            }
        }
        $stmt->close();
        $conn->close();
        $error = 'Invalid email or password';
    } else {
        $error = 'Please fill all fields';
    }
}

$pageTitle = "Login";
require_once 'includes/header.php';
?>

<section class="login-page">
    <div class="login-page-wrapper">
        <div class="login-page-content">
            <h1 class="login-title"><?php echo $redirect_admin ? 'Admin Login' : 'Welcome Back'; ?></h1>
            <p class="login-subtitle"><?php echo $redirect_admin ? 'Sign in with admin credentials to access the dashboard.' : 'Sign in to your account'; ?></p>
            <?php if ($redirect_admin): ?>
            <div class="alert" style="background: #e8f4ff; color: #004085; border: 1px solid #b8daff;">
                <i class="fas fa-shield-alt"></i> You need admin access. Use admin@travelindia.com / admin123
            </div>
            <?php endif; ?>
            
            <form action="login.php<?php echo $redirect_admin ? '?redirect=admin' : ''; ?>" method="POST" class="login-form-box">
                <?php if ($redirect_admin): ?><input type="hidden" name="redirect" value="admin"><?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" id="email" class="box" placeholder="Enter your email" required 
                        value="<?php echo isset($_COOKIE['user_email']) ? htmlspecialchars($_COOKIE['user_email']) : ''; ?>">
                </div>
                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" id="password" class="box" placeholder="Enter your password" required>
                </div>
                <div class="form-group remember-row">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Remember me</label>
                </div>
                <button type="submit" class="btn btn-login">Login</button>
                <div class="login-divider">
                    <span>or</span>
                </div>
                <div class="login-links">
                    <p>Don't have an account? <a href="register.php">Register now</a></p>
                    <p><a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Home</a></p>
                </div>
            </form>
            
            <div class="admin-login-info">
                <p><i class="fas fa-info-circle"></i> <strong>Admin Login:</strong> Use the same form with admin credentials</p>
                <p class="admin-cred">Email: admin@travelindia.com | Password: admin123 (run create-admin.php if login fails)</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
