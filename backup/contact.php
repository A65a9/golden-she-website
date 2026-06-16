<?php
// contact.php - SIMPLE WORKING VERSION

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject_type = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    $errors = [];
    
    // Validation
    if (empty($name) || strlen($name) < 2) {
        $errors[] = 'Please enter your full name.';
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    
    if (empty($subject_type)) {
        $errors[] = 'Please select a subject.';
    }
    
    if (empty($message) || strlen($message) < 10) {
        $errors[] = 'Please enter a message (at least 10 characters).';
    }
    
    // Subject mapping
    $subject_map = [
        'product' => 'Product Inquiry',
        'wholesale' => 'Wholesale / Bulk Order',
        'partnership' => 'Partnership Opportunity',
        'investment' => 'Investment Inquiry',
        'general' => 'General Question'
    ];
    
    $subject = $subject_map[$subject_type] ?? 'General Inquiry';
    
    if (empty($errors)) {
        // Send email to your test address
        $to = 'tsepomarakabei7@gmail.com';
        $email_subject = "Golden SHE Contact: $subject from $name";
        
        $email_body = "Name: $name\n";
        $email_body .= "Email: $email\n";
        $email_body .= "Phone: " . ($phone ?: 'Not provided') . "\n";
        $email_body .= "Subject: $subject\n";
        $email_body .= "Message:\n$message\n";
        
        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";
        
        if (mail($to, $email_subject, $email_body, $headers)) {
            $success_message = "Thank you, $name! Your message has been sent successfully.";
        } else {
            $error_message = "Sorry, there was an error sending your message. Please try again.";
        }
    } else {
        $error_message = implode('<br>', $errors);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Golden SHE - Contact Us</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; line-height: 1.6; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { color: #C2185B; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        button { background: #C2185B; color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #D4AF37; }
        .alert-success { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Contact Golden SHE</h1>
        
        <?php if ($success_message): ?>
            <div class="alert-success">✅ <?php echo $success_message; ?></div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="alert-error">❌ <?php echo $error_message; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Your Name *</label>
                <input type="text" name="name" required>
            </div>
            
            <div class="form-group">
                <label>Your Email *</label>
                <input type="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" name="phone">
            </div>
            
            <div class="form-group">
                <label>Subject *</label>
                <select name="subject" required>
                    <option value="">Select an option</option>
                    <option value="product">Product Inquiry</option>
                    <option value="wholesale">Wholesale / Bulk Order</option>
                    <option value="partnership">Partnership Opportunity</option>
                    <option value="investment">Investment Inquiry</option>
                    <option value="general">General Question</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Message *</label>
                <textarea name="message" rows="5" required></textarea>
            </div>
            
            <button type="submit">Send Message</button>
        </form>
    </div>
</body>
</html>