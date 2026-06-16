<?php
// simple-upload.php - Simple image upload test
session_start();

$message = '';
$uploaded_file = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $upload_dir = __DIR__ . '/blog-images/';
    
    // Create folder if it doesn't exist
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['image'];
        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($file_ext, $allowed)) {
            $new_name = time() . '.' . $file_ext;
            $destination = $upload_dir . $new_name;
            
            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $message = '✅ Image uploaded successfully!';
                $uploaded_file = $new_name;
            } else {
                $message = '❌ Failed to move uploaded file';
            }
        } else {
            $message = '❌ Invalid file type. Use JPG, PNG, or GIF';
        }
    } else {
        $message = '❌ No file uploaded or upload error';
    }
}

// Get existing images
$images = [];
if (file_exists(__DIR__ . '/blog-images/')) {
    $files = scandir(__DIR__ . '/blog-images/');
    foreach ($files as $file) {
        if ($file != '.' && $file != '..') {
            $images[] = $file;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Simple Image Upload Test</title>
    <style>
        body { font-family: Arial; padding: 50px; background: #f5f5f5; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 15px; }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; }
        img { max-width: 200px; margin: 10px; border: 1px solid #ddd; border-radius: 8px; }
        input, button { padding: 10px; margin: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📸 Image Upload Test</h1>
        
        <?php if ($message): ?>
            <div class="<?php echo strpos($message, '✅') !== false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
                <?php if ($uploaded_file): ?>
                    <br><br>
                    <img src="/blog-images/<?php echo $uploaded_file; ?>">
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="image" accept="image/*" required>
            <button type="submit">Upload Image</button>
        </form>
        
        <hr>
        
        <h3>Existing Images in blog-images:</h3>
        <?php if (empty($images)): ?>
            <p>No images found.</p>
        <?php else: ?>
            <?php foreach ($images as $img): ?>
                <div>
                    <img src="/blog-images/<?php echo $img; ?>">
                    <p><?php echo $img; ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <hr>
        
        <h3>Folder Info:</h3>
        <p>blog-images folder exists: <?php echo file_exists(__DIR__ . '/blog-images/') ? 'YES' : 'NO'; ?></p>
        <p>blog-images folder writable: <?php echo is_writable(__DIR__ . '/blog-images/') ? 'YES' : 'NO'; ?></p>
    </div>
</body>
</html>