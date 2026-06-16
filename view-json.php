<?php
// view-json.php - Check what's in your blog post JSON
$posts_dir = __DIR__ . '/blog-posts/';
$files = glob($posts_dir . '*.json');
rsort($files);

foreach ($files as $file) {
    $data = json_decode(file_get_contents($file), true);
    echo "<div style='border:1px solid #ccc; padding:15px; margin:15px; border-radius:10px;'>";
    echo "<strong>File:</strong> " . basename($file) . "<br>";
    echo "<strong>Title:</strong> " . ($data['title'] ?? 'N/A') . "<br>";
    echo "<strong>Author:</strong> " . ($data['author'] ?? 'N/A') . "<br>";
    echo "<strong>Image:</strong> " . ($data['image'] ?? 'No image') . "<br>";
    echo "<strong>Documents:</strong> ";
    if (!empty($data['documents'])) {
        echo "<pre>";
        print_r($data['documents']);
        echo "</pre>";
    } else {
        echo "NO DOCUMENTS FOUND IN THIS POST";
    }
    echo "</div>";
}
?>