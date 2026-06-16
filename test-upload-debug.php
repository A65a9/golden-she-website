<?php
// test-upload-debug.php - Test document upload
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Document Upload</title>
    <style>
        body { font-family: Arial; padding: 50px; }
        .success { background: #d4edda; color: #155724; padding: 15px; margin: 10px 0; border-radius: 8px; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; margin: 10px 0; border-radius: 8px; }
        pre { background: #f5f5f5; padding: 10px; overflow: auto; }
    </style>
</head>
<body>
    <h1>📄 Test Document Upload</h1>
    
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        echo "<h2>Upload Results:</h2>";
        
        // Check if files were uploaded
        if (isset($_FILES['test_doc']) && $_FILES['test_doc']['error'] === UPLOAD_ERR_OK) {
            echo "<div class='success'>✅ File received!</div>";
            
            $documents_dir = __DIR__ . '/blog-documents/';
            
            // Create folder if needed
            if (!file_exists($documents_dir)) {
                mkdir($documents_dir, 0777, true);
                echo "<p>Created blog-documents folder</p>";
            }
            
            $file_name = $_FILES['test_doc']['name'];
            $file_tmp = $_FILES['test_doc']['tmp_name'];
            $file_size = round($_FILES['test_doc']['size'] / 1024, 2);
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            $new_name = time() . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', pathinfo($file_name, PATHINFO_FILENAME)) . '.' . $file_ext;
            $destination = $documents_dir . '/' . $new_name;
            
            echo "<p><strong>Original name:</strong> " . htmlspecialchars($file_name) . "</p>";
            echo "<p><strong>New name:</strong> " . $new_name . "</p>";
            echo "<p><strong>Size:</strong> " . $file_size . " KB</p>";
            echo "<p><strong>Destination:</strong> " . $destination . "</p>";
            
            if (move_uploaded_file($file_tmp, $destination)) {
                echo "<div class='success'>✅ File saved successfully!</div>";
                echo "<p><strong>Download link:</strong> <a href='/blog-documents/" . $new_name . "' target='_blank'>/blog-documents/" . $new_name . "</a></p>";
                
                // Also create a test JSON
                $test_json = [
                    'title' => 'Test Upload ' . date('H:i:s'),
                    'documents' => [[
                        'name' => $file_name,
                        'file' => $new_name,
                        'size' => $file_size,
                        'ext' => strtoupper($file_ext)
                    ]]
                ];
                $json_file = __DIR__ . '/blog-posts/test_upload.json';
                file_put_contents($json_file, json_encode($test_json, JSON_PRETTY_PRINT));
                echo "<p>✅ Test JSON created at: blog-posts/test_upload.json</p>";
            } else {
                echo "<div class='error'>❌ Failed to save file. Check folder permissions.</div>";
            }
        } else {
            $error_code = $_FILES['test_doc']['error'] ?? 'No file';
            echo "<div class='error'>❌ Upload error. Code: " . $error_code . "</div>";
        }
    }
    ?>
    
    <h2>Test Upload Form</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="test_doc" accept=".pdf,.doc,.docx,.txt" required>
        <button type="submit">Upload Test Document</button>
    </form>
    
    <hr>
    
    <h2>Current Files in blog-documents:</h2>
    <?php
    $doc_dir = __DIR__ . '/blog-documents/';
    if (file_exists($doc_dir)) {
        $files = scandir($doc_dir);
        foreach ($files as $file) {
            if ($file != '.' && $file != '..') {
                echo "<div><a href='/blog-documents/" . $file . "' target='_blank'>📎 " . $file . "</a></div>";
            }
        }
    } else {
        echo "<p>blog-documents folder does not exist yet.</p>";
    }
    ?>
    
    <hr>
    
    <h2>Folder Permissions:</h2>
    <p>blog-documents exists: <?php echo file_exists(__DIR__ . '/blog-documents/') ? 'YES' : 'NO'; ?></p>
    <p>blog-documents writable: <?php echo is_writable(__DIR__ . '/blog-documents/') ? 'YES' : 'NO'; ?></p>
    <p>Current directory: <?php echo __DIR__; ?></p>
</body>
</html>