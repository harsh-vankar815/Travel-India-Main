<?php
require_once 'config/database.php';

$_SESSION = [];
session_destroy();
setcookie('user_email', '', time() - 3600, '/');

header('Location: index.php');
exit();
?>
