<?php
require_once '../config/database.php';

$is_admin = isset($_SESSION['user_id']) && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';

if (!$is_admin) {
    $base = getBasePath();
    $login_url = $base . '/login.php?redirect=admin';
    header('Location: ' . $login_url);
    exit();
}
?>
