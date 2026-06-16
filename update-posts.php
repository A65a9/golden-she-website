<?php
// update-posts.php - Add views and likes to existing posts
$posts_dir = __DIR__ . '/blog-posts/';
$files = glob($posts_dir . '*.json');

$updated = 0;
foreach ($files as $file) {
    $data = json_decode(file_get_contents($file), true);
    $changed = false;
    
    if (!isset($data['views'])) {
        $data['views'] = rand(50, 500);
        $changed = true;
    }
    if (!isset($data['likes'])) {
        $data['likes'] = rand(10, 150);
        $changed = true;
    }
    if (!isset($data['liked_by'])) {
        $data['liked_by'] = [];
        $changed = true;
    }
    
    if ($changed) {
        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
        $updated++;
        echo "Updated: " . basename($file) . "<br>";
    }
}
echo "<br><strong>✅ Updated $updated posts with views and likes!</strong>";
?>