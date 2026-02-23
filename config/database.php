<?php
// Database configuration - lightweight, no connection until needed
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'travel_india');

// Base path for redirects (works when project is in subfolder or root)
function getBasePath() {
    $script = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '';
    if (strpos($script, '\\') !== false) $script = str_replace('\\', '/', $script);
    // If we're inside /admin/, base is one level up; else base is directory of current script
    $path = (strpos($script, '/admin/') !== false) ? dirname(dirname($script)) : dirname($script);
    return rtrim($path, '/');
}

function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $conn->set_charset("utf8mb4");
    return $conn;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
