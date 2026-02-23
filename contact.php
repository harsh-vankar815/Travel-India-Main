<?php
$pageTitle = "Contact Us";
require_once 'includes/header.php';
require_once 'config/database.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $msg = $_POST['message'] ?? '';
    
    if ($name && $email && $msg) {
        $conn = getDBConnection();
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $phone, $subject, $msg);
        
        if ($stmt->execute()) {
            $message = "Thank you for contacting us! We will get back to you soon.";
            $messageType = 'success';
        } else {
            $message = "Error sending message. Please try again.";
            $messageType = 'error';
        }
        $stmt->close();
        $conn->close();
    } else {
        $message = "Please fill all required fields.";
        $messageType = 'error';
    }
}
?>

<section class="contact" id="contact">
    <h1 class="heading"><span>CONTACT US</span></h1>
    <br />
    <?php if ($message): ?>
        <div class="alert alert-<?php echo $messageType; ?>" style="max-width: 800px; margin: 0 auto 2rem;">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>
    <div class="row">
        <div class="map">
            <iframe frameborder="0" scrolling="no" marginheight="0" marginwidth="0"
                src="https://maps.google.com/maps?width=100%25&amp;height=600&amp;hl=en&amp;q=Himmatnagar%20Bus%20Stand,%20Sabarkantha,%20Gujarat+(Sabarkantha%20Tours%20%26%20Travels)&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed">
                <a href="https://www.gps.ie/car-satnav-gps/">View on map</a>
            </iframe>
        </div>
        <form action="contact.php" method="POST">
            <div class="inputBox">
                <input type="text" name="name" placeholder="Name" required>
                <input type="tel" name="phone" placeholder="Phone No">
            </div>
            <div class="inputBox">
                <input type="email" name="email" placeholder="Email" required>
                <input type="text" name="subject" placeholder="Subject">
            </div>
            <textarea placeholder="Message" name="message" id="" cols="30" rows="10" required></textarea>
            <input type="submit" class="btn" value="Send Message>>>">
        </form>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
