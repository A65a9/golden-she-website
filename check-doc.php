<?php
// check-doc.php - Check if documents exist
echo "<h1>Document Check</h1>";

$doc_dir = __DIR__ . '/blog-documents/';
echo "<p>Document folder: " . $doc_dir . "</p>";
echo "<p>Folder exists: " . (file_exists($doc_dir) ? '✅ YES' : '❌ NO') . "</p>";

if (file_exists($doc_dir)) {
    echo "<h2>Files in blog-documents:</h2>";
    $files = scandir($doc_dir);
    foreach ($files as $file) {
        if ($file != '.' && $file != '..') {
            echo "<div style='border:1px solid #ccc; padding:10px; margin:5px;'>";
            echo "<strong>📎 " . $file . "</strong><br>";
            echo "<a href='/blog-documents/" . $file . "' target='_blank'>Try to open directly</a><br>";
            echo "Full URL: https://www.goldenshe.co.ls/blog-documents/" . $file;
            echo "</div>";
        }
    }
}

// Also check JSON files for document references
echo "<h2>Blog Posts JSON Check:</h2>";
$posts_dir = __DIR__ . '/blog-posts/';
$json_files = glob($posts_dir . '*.json');
foreach ($json_files as $file) {
    $data = json_decode(file_get_contents($file), true);
    if (!empty($data['documents'])) {
        echo "<div style='border:1px solid green; padding:10px; margin:5px;'>";
        echo "<strong>Post: " . ($data['title'] ?? 'Unknown') . "</strong><br>";
        echo "Documents in JSON: ";
        foreach ($data['documents'] as $doc) {
            echo "<br>- " . $doc['name'] . " → " . $doc['file'];
        }
        echo "</div>";
    }
}
?>