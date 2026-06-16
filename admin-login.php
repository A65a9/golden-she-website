<?php
// admin-login.php - Professional admin login page with TPS support
session_start();

// Set your admin password (CHANGE THIS TO YOUR OWN PASSWORD)
$admin_password = 'GoldenSHE2026';  // Change this!

// If already logged in, go to blog
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: blog.php');
    exit();
}

// Handle login form submission
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    
    if ($password === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: blog.php');
        exit();
    } else {
        $error = 'Incorrect password. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Golden SHE Blog</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #C2185B 0%, #8E1A4F 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; }
        .login-container { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); max-width: 400px; width: 90%; }
        h1 { color: #C2185B; font-size: 28px; margin-bottom: 10px; text-align: center; font-family: 'Playfair Display', serif; }
        .logo { text-align: center; font-size: 50px; margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #333; }
        input { width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 16px; }
        input:focus { outline: none; border-color: #C2185B; }
        button { background: #C2185B; color: white; padding: 12px; border: none; border-radius: 8px; width: 100%; cursor: pointer; font-size: 16px; font-weight: bold; transition: all 0.3s; }
        button:hover { background: #D4AF37; color: #2D2D2D; }
        .error { background: #f8d7da; color: #721c24; padding: 12px; border-radius: 8px; margin-bottom: 20px; text-align: center; }
        .info { text-align: center; margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee; font-size: 12px; color: #999; }
        .info a { color: #C2185B; text-decoration: none; }
        .info a:hover { text-decoration: underline; }
        .powered { margin-top: 15px; font-size: 11px; color: #bbb; text-align: center; }
        .powered a { color: #D4AF37; text-decoration: none; }
        .support-email { font-family: monospace; background: #f5f5f5; padding: 2px 6px; border-radius: 4px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">👑</div>
        <h1>Golden SHE Admin</h1>
        <p style="text-align: center; color: #666; margin-bottom: 30px;">Please login to manage the blog</p>
        
        <?php if ($error): ?>
            <div class="error">❌ <?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Admin Password</label>
                <input type="password" name="password" required autofocus>
            </div>
            <button type="submit">Login →</button>
        </form>
        
        <div class="info">
            🔒 <a href="#" onclick="alert('Please contact TP Technologies for password recovery:\n\n📧 admin@tps.co.ls'); return false;">Forgot password?</a>
        </div>
        
        <div class="powered">
            🔧 Website developed & maintained by <a href="#" onclick="alert('TP Technologies\n📧 admin@tps.co.ls\n🌐 www.tp-technologies.co.ls'); return false;">TP Technologies</a>
        </div>
    </div>
</body>
</html>