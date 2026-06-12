<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form type
    $form_type = isset($_POST['form_type']) ? trim($_POST['form_type']) : '';
    
    // Recipient email address
    $to = "info@treasureassured.ng";
    
    if ($form_type === 'booking') {
        $name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
        $phone = isset($_POST['phone']) ? htmlspecialchars(trim($_POST['phone'])) : '';
        $email = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
        $service = isset($_POST['service']) ? htmlspecialchars(trim($_POST['service'])) : '';
        $date = isset($_POST['date']) ? htmlspecialchars(trim($_POST['date'])) : '';
        $message = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';
        
        if (empty($name) || empty($phone) || empty($email) || empty($service) || empty($date)) {
            header("Location: index.php?error=missing_fields#book");
            exit;
        }
        
        $subject = "New Appointment Booking - Treasure Assured";
        
        // Email Body
        $email_content = "<h2>Appointment Booking Request</h2>";
        $email_content .= "<p><strong>Full Name:</strong> {$name}</p>";
        $email_content .= "<p><strong>Phone Number:</strong> {$phone}</p>";
        $email_content .= "<p><strong>Email Address:</strong> {$email}</p>";
        $email_content .= "<p><strong>Service Requested:</strong> {$service}</p>";
        $email_content .= "<p><strong>Preferred Date:</strong> {$date}</p>";
        $email_content .= "<p><strong>Message:</strong><br>" . nl2br($message) . "</p>";
        
    } elseif ($form_type === 'contact') {
        $name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
        $email = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
        $message = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';
        
        if (empty($name) || empty($email) || empty($message)) {
            header("Location: index.php?error=missing_fields#contact");
            exit;
        }
        
        $subject = "New Contact Message - Treasure Assured";
        
        // Email Body
        $email_content = "<h2>General Contact Inquiry</h2>";
        $email_content .= "<p><strong>Your Name:</strong> {$name}</p>";
        $email_content .= "<p><strong>Your Email:</strong> {$email}</p>";
        $email_content .= "<p><strong>Message:</strong><br>" . nl2br($message) . "</p>";
        
    } else {
        header("Location: index.php");
        exit;
    }
    
    // Set headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8" . "\r\n";
    $headers .= "From: Website Forms <noreply@treasureassured.ng>" . "\r\n";
    $headers .= "Reply-To: {$email}" . "\r\n";
    
    // Send email
    if (mail($to, $subject, $email_content, $headers)) {
        header("Location: index.php?success={$form_type}#{$form_type}");
    } else {
        header("Location: index.php?error=failed#{$form_type}");
    }
    exit;
} else {
    // Redirect if direct access
    header("Location: index.php");
    exit;
}
?>
