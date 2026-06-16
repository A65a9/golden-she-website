<?php
// test-folder.php - Check if folder is writable
$folder = __DIR__ . '/contact-submissions';
echo "<h1>Folder Test</h1>";
echo "Path: " . $folder . "<br>";
echo "Folder exists: " . (file_exists($folder) ? 'YES' : 'NO') . "<br>";

if (!file_exists($folder)) {
    echo "Creating folder...<br>";
    mkdir($folder, 0777, true);
    echo "Folder created!<br>";
}

echo "Folder writable: " . (is_writable($folder) ? 'YES' : 'NO') . "<br>";

// Test writing a file
$test_file = $folder . '/test.txt';
if (file_put_contents($test_file, "Test file created at " . date('Y-m-d H:i:s'))) {
    echo "✅ Successfully wrote test file!<br>";
    echo "File content: " . file_get_contents($test_file);
} else {
    echo "❌ Failed to write test file";
}
?>