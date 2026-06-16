<?php
// admin-submissions.php - View all contact form submissions
session_start();

$admin_password = 'GoldenSHE2026';

// Handle login
if (isset($_POST['password']) && $_POST['password'] === $admin_password) {
    $_SESSION['contact_admin'] = true;
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin-submissions.php');
    exit();
}

// Check if logged in
if (!isset($_SESSION['contact_admin'])) {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Admin Login - Contact Submissions</title>
        <style>
            body {
                font-family: 'Poppins', Arial, sans-serif;
                background: linear-gradient(135deg, #C2185B, #8E1A4F);
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
            }
            .login-box {
                background: white;
                padding: 40px;
                border-radius: 20px;
                text-align: center;
                box-shadow: 0 20px 40px rgba(0,0,0,0.2);
                width: 350px;
            }
            .login-box h2 {
                color: #C2185B;
                margin-bottom: 20px;
            }
            .login-box input {
                width: 100%;
                padding: 12px;
                margin: 10px 0;
                border: 2px solid #e0e0e0;
                border-radius: 10px;
                font-size: 14px;
            }
            .login-box button {
                background: #C2185B;
                color: white;
                padding: 12px 30px;
                border: none;
                border-radius: 30px;
                cursor: pointer;
                font-size: 16px;
                width: 100%;
                margin-top: 10px;
            }
            .login-box button:hover {
                background: #D4AF37;
                color: #333;
            }
        </style>
    </head>
    <body>
        <div class="login-box">
            <h2>🔐 Admin Login</h2>
            <form method="POST">
                <input type="password" name="password" placeholder="Enter admin password" required>
                <button type="submit">Login</button>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit();
}

// Get all submissions
$submissions_dir = __DIR__ . '/contact-submissions/';
$files = glob($submissions_dir . '*.txt');
rsort($files);

// Handle delete
if (isset($_GET['delete'])) {
    $file_to_delete = $submissions_dir . $_GET['delete'];
    if (file_exists($file_to_delete)) {
        unlink($file_to_delete);
        $delete_success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Submissions - Golden SHE Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f5f5f5; padding: 30px; }
        .container { max-width: 1200px; margin: 0 auto; }
        h1 { color: #C2185B; margin-bottom: 10px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px; }
        .stats { background: white; padding: 20px 25px; border-radius: 15px; margin-bottom: 30px; display: flex; gap: 40px; flex-wrap: wrap; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .stat { text-align: center; }
        .stat-number { font-size: 36px; font-weight: bold; color: #C2185B; }
        .stat-label { color: #666; font-size: 14px; }
        .logout-btn { background: #dc3545; color: white; padding: 10px 25px; border: none; border-radius: 30px; cursor: pointer; text-decoration: none; display: inline-block; font-size: 14px; }
        .logout-btn:hover { background: #c82333; }
        .submission { background: white; border-radius: 15px; margin-bottom: 20px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .submission-header { background: linear-gradient(135deg, #C2185B, #8E1A4F); color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; cursor: pointer; flex-wrap: wrap; gap: 10px; }
        .submission-header:hover { opacity: 0.9; }
        .submission-title { display: flex; align-items: center; gap: 15px; flex-wrap: wrap; }
        .submission-title strong { font-size: 16px; }
        .submission-date { font-size: 12px; opacity: 0.8; }
        .delete-btn { background: rgba(255,255,255,0.2); color: white; border: none; padding: 5px 15px; border-radius: 20px; cursor: pointer; font-size: 12px; transition: all 0.3s; }
        .delete-btn:hover { background: #dc3545; transform: scale(1.05); }
        .submission-body { padding: 20px; display: none; background: #fafafa; border-top: 1px solid #eee; }
        .submission-body.show { display: block; }
        .field { margin-bottom: 15px; }
        .field-label { font-weight: bold; color: #C2185B; display: inline-block; width: 100px; }
        .field-value { color: #333; }
        .message-content { background: #f0f0f0; padding: 15px; border-radius: 10px; margin-top: 10px; white-space: pre-wrap; font-family: monospace; font-size: 14px; }
        .empty-state { background: white; padding: 60px; text-align: center; border-radius: 15px; color: #999; }
        .refresh-btn { background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 30px; cursor: pointer; }
        .refresh-btn:hover { background: #218838; }
        @media (max-width: 768px) { body { padding: 15px; } .stats { gap: 20px; } .stat-number { font-size: 28px; } .field-label { width: 100%; margin-bottom: 5px; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1><i class="fas fa-envelope"></i> Contact Submissions</h1>
                <p style="color: #666;">View and manage all messages sent through the contact form</p>
            </div>
            <div style="display: flex; gap: 10px;">
                <button class="refresh-btn" onclick="location.reload()"><i class="fas fa-sync-alt"></i> Refresh</button>
                <a href="?logout=1" class="logout-btn" onclick="return confirm('Logout?')"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        
        <?php if (isset($delete_success)): ?>
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                <i class="fas fa-check-circle"></i> Submission deleted successfully!
            </div>
        <?php endif; ?>
        
        <div class="stats">
            <div class="stat"><div class="stat-number"><?php echo count($files); ?></div><div class="stat-label">Total Submissions</div></div>
            <div class="stat"><div class="stat-number"><?php echo date('M Y'); ?></div><div class="stat-label">Current Month</div></div>
            <div class="stat"><div class="stat-number"><?php echo count($files); ?></div><div class="stat-label">All Time</div></div>
        </div>
        
        <?php if (empty($files)): ?>
            <div class="empty-state">
                <i class="fas fa-inbox" style="font-size: 64px; margin-bottom: 20px; opacity: 0.5;"></i>
                <p>No submissions yet. Check back later.</p>
            </div>
        <?php else: ?>
            <?php foreach ($files as $file): ?>
                <?php
                $content = file_get_contents($file);
                $filename = basename($file);
                
                // Extract data
                preg_match('/Name: (.+)/', $content, $name_match);
                preg_match('/Email: (.+)/', $content, $email_match);
                preg_match('/Subject: (.+)/', $content, $subject_match);
                preg_match('/Date: (.+)/', $content, $date_match);
                preg_match('/Phone: (.+)/', $content, $phone_match);
                preg_match('/Message:\n(.+)/s', $content, $message_match);
                
                $display_name = $name_match[1] ?? 'Unknown';
                $display_email = $email_match[1] ?? 'Unknown';
                $display_subject = $subject_match[1] ?? 'No subject';
                $display_date = $date_match[1] ?? 'Unknown date';
                $display_phone = $phone_match[1] ?? 'Not provided';
                $display_message = trim($message_match[1] ?? 'No message');
                ?>
                <div class="submission">
                    <div class="submission-header" onclick="toggleSubmission(this)">
                        <div class="submission-title">
                            <strong><i class="fas fa-user"></i> <?php echo htmlspecialchars($display_name); ?></strong>
                            <span style="font-size: 13px;"><i class="fas fa-tag"></i> <?php echo htmlspecialchars($display_subject); ?></span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
                            <span class="submission-date"><i class="fas fa-calendar"></i> <?php echo htmlspecialchars($display_date); ?></span>
                            <button class="delete-btn" onclick="event.stopPropagation(); if(confirm('Delete this submission?')) window.location.href='?delete=<?php echo urlencode($filename); ?>'">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                    <div class="submission-body">
                        <div class="field">
                            <span class="field-label"><i class="fas fa-user"></i> Name:</span>
                            <span class="field-value"><?php echo htmlspecialchars($display_name); ?></span>
                        </div>
                        <div class="field">
                            <span class="field-label"><i class="fas fa-envelope"></i> Email:</span>
                            <span class="field-value"><a href="mailto:<?php echo htmlspecialchars($display_email); ?>"><?php echo htmlspecialchars($display_email); ?></a></span>
                        </div>
                        <div class="field">
                            <span class="field-label"><i class="fas fa-phone"></i> Phone:</span>
                            <span class="field-value"><?php echo htmlspecialchars($display_phone); ?></span>
                        </div>
                        <div class="field">
                            <span class="field-label"><i class="fas fa-tag"></i> Subject:</span>
                            <span class="field-value"><?php echo htmlspecialchars($display_subject); ?></span>
                        </div>
                        <div class="field">
                            <span class="field-label"><i class="fas fa-comment"></i> Message:</span>
                            <div class="message-content"><?php echo nl2br(htmlspecialchars($display_message)); ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <script>
        function toggleSubmission(element) {
            const body = element.nextElementSibling;
            body.classList.toggle('show');
        }
    </script>
</body>
</html>