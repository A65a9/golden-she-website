<?php
// debug-image.php - Check image upload status
echo "<h1>🔍 Image Debugger</h1>";

// Check blog-images folder
$images_dir = __DIR__ . '/blog-images/';
echo "<h2>📁 Blog Images Folder</h2>";
echo "Path: " . $images_dir . "<br>";
echo "Exists: " . (file_exists($images_dir) ? '✅ YES' : '❌ NO') . "<br>";

if (file_exists($images_dir)) {
    echo "<h3>🖼️ Files in blog-images:</h3>";
    $files = scandir($images_dir);
    $has_files = false;
    foreach ($files as $file) {
        if ($file != '.' && $file != '..') {
            $has_files = true;
            $file_path = $images_dir . $file;
            echo "<div style='border:1px solid #ccc; padding:10px; margin:10px; display:inline-block; text-align:center;'>";
            echo "<strong>" . $file . "</strong><br>";
            echo "<img src='blog-images/" . $file . "' style='max-width:150px; max-height:150px;'><br>";
            echo "Size: " . round(filesize($file_path) / 1024, 2) . " KB";
            echo "</div>";
        }
    }
    if (!$has_files) {
        echo "❌ No images found in blog-images folder";
    }
}

// Check JSON files for image references
$posts_dir = __DIR__ . '/blog-posts/';
echo "<h2>📄 Blog Posts JSON Files</h2>";

if (file_exists($posts_dir)) {
    $files = glob($posts_dir . '*.json');
    foreach ($files as $file) {
        $content = file_get_contents($file);
        $data = json_decode($content, true);
        echo "<div style='border:1px solid #ccc; margin:10px; padding:10px;'>";
        echo "<strong>File:</strong> " . basename($file) . "<br>";
        echo "<strong>Title:</strong> " . ($data['title'] ?? 'N/A') . "<br>";
        echo "<strong>Image in JSON:</strong> '" . ($data['image'] ?? 'NO IMAGE') . "'<br>";
        
        if (!empty($data['image'])) {
            $full_path = $images_dir . $data['image'];
            echo "<strong>Image exists on server:</strong> " . (file_exists($full_path) ? '✅ YES' : '❌ NO') . "<br>";
            if (file_exists($full_path)) {
                echo "<img src='blog-images/" . $data['image'] . "' style='max-width:200px; margin-top:10px;'><br>";
            }
        }
        echo "</div>";
    }
}

// Check folder permissions
echo "<h2>🔧 Permissions</h2>";
echo "blog-images folder writable: " . (is_writable($images_dir) ? '✅ YES' : '❌ NO') . "<br>";
echo "blog-posts folder writable: " . (is_writable($posts_dir) ? '✅ YES' : '❌ NO') . "<br>";
?>