<?php
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $destination = $_POST['destination'] ?? '';
    $persons = intval($_POST['persons'] ?? 0);
    $phone = $_POST['phone'] ?? '';
    $arrival_date = $_POST['arrival_date'] ?? '';
    $departure_date = $_POST['departure_date'] ?? '';
    
    // Find matching package
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT id, discount_price FROM packages WHERE location LIKE ? AND status='active' LIMIT 1");
    $search_term = "%$destination%";
    $stmt->bind_param("s", $search_term);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $package_id = null;
    $total_amount = 0;
    
    if ($result->num_rows > 0) {
        $package = $result->fetch_assoc();
        $package_id = $package['id'];
        $total_amount = $package['discount_price'] * $persons;
    } else {
        // Fallback to first available package when destination doesn't match
        $stmt = $conn->prepare("SELECT id, discount_price FROM packages WHERE status='active' LIMIT 1");
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $package = $result->fetch_assoc();
            $package_id = $package['id'];
            $total_amount = $package['discount_price'] * $persons;
        } else {
            header('Location: index.php?error=No packages available. Please contact us.');
            exit();
        }
    }
    $stmt->close();
    
    // Insert booking
    $stmt = $conn->prepare("INSERT INTO bookings (user_id, package_id, destination, no_of_persons, phone, arrival_date, departure_date, total_amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iississd", $user_id, $package_id, $destination, $persons, $phone, $arrival_date, $departure_date, $total_amount);
    
    if ($stmt->execute()) {
        header('Location: my-bookings.php?success=Booking successful!');
    } else {
        header('Location: index.php?error=Booking failed. Please try again.');
    }
    $stmt->close();
    $conn->close();
} else {
    header('Location: index.php');
}
exit();
?>
