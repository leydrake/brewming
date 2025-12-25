<?php
/**
 * Contact Page
 * Contact form that saves messages to database
 */

$success = false;
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize_input($_POST['full_name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $subject = sanitize_input($_POST['subject'] ?? '');
    $message = sanitize_input($_POST['message'] ?? '');
    
    // Validation
    if (empty($full_name) || empty($email) || empty($subject) || empty($message)) {
        $error = 'Please fill in all fields.';
    } elseif (!is_valid_email($email)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Connect to database
        $conn = get_db_connection();
        
        // Insert message using prepared statement
        $stmt = $conn->prepare("INSERT INTO messages (full_name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $full_name, $email, $subject, $message);
        
        if ($stmt->execute()) {
            $success = true;
            set_flash('success', 'Thank you! Your message has been sent successfully.');
            // Clear form fields
            $full_name = $email = $subject = $message = '';
        } else {
            $error = 'Sorry, there was an error sending your message. Please try again later.';
        }
        
        $stmt->close();
        $conn->close();
    }
}

// Get flash message if redirected
$flash = get_flash();
if ($flash) {
    if ($flash['type'] === 'success') {
        $success = true;
    } else {
        $error = $flash['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - <?php echo e(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?php echo asset_url('css/style.css'); ?>">
</head>
<body>
    <?php include __DIR__ . '/../includes/navbar.php'; ?>
    
    <main>
        <div class="container">
            <h1 class="page-title">Contact Us</h1>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    Thank you! Your message has been sent successfully. We'll get back to you soon.
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo e($error); ?>
                </div>
            <?php endif; ?>
            
            <div class="contact-container">
                <div class="contact-info">
                    <h2>Get in Touch</h2>
                    <p>Have a question or want to visit? Send us a message!</p>
                    <div class="contact-details">
                        <p><strong>Email:</strong> <?php echo e(ADMIN_EMAIL); ?></p>
                        <p><strong>Hours:</strong> Mon-Sat: 9am - 7pm</p>
                    </div>
                </div>
                
                <form method="POST" action="" class="contact-form">
                    <div class="form-group">
                        <label for="full_name">Full Name *</label>
                        <input type="text" id="full_name" name="full_name" required 
                               value="<?php echo e($full_name ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required 
                               value="<?php echo e($email ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <input type="text" id="subject" name="subject" required 
                               value="<?php echo e($subject ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" rows="6" required><?php echo e($message ?? ''); ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </main>
    
    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>

