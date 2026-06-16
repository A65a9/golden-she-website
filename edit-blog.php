<?php
// edit-blog.php - Handles editing blog posts with image updates
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin-login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: blog.php?error=" . urlencode("Invalid request method"));
    exit();
}

$filename = trim($_POST['filename'] ?? '');
$author = trim($_POST['author'] ?? '');
$email = trim($_POST['email'] ?? '');
$title = trim($_POST['title'] ?? '');
$content = trim($_POST['content'] ?? '');

$errors = [];
if (empty($filename)) $errors[] = 'Filename is required';
if (empty($author)) $errors[] = 'Name is required';
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
if (empty($title)) $errors[] = 'Title is required';
if (empty($content)) $errors[] = 'Content is required';

if (!empty($errors)) {
    header("Location: blog.php?error=" . urlencode(implode(', ', $errors)));
    exit();
}

$posts_dir = __DIR__ . '/blog-posts/';
$images_dir = __DIR__ . '/blog-images/';
$filepath = $posts_dir . $filename;

if (!file_exists($filepath)) {
    header("Location: blog.php?error=" . urlencode("Post not found"));
    exit();
}

$post_data = json_decode(file_get_contents($filepath), true);

// Handle new image upload
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    
    if (in_array($file_ext, $allowed)) {
        // Delete old image
        if (!empty($post_data['image']) && file_exists($images_dir . $post_data['image'])) {
            unlink($images_dir . $post_data['image']);
        }
        
        $new_image = time() . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $images_dir . $new_image);
        $post_data['image'] = $new_image;
    }
}

$post_data['author'] = $author;
$post_data['email'] = $email;
$post_data['title'] = $title;
$post_data['content'] = $content;
$post_data['last_edited'] = date('F j, Y');

$result = file_put_contents($filepath, json_encode($post_data, JSON_PRETTY_PRINT));

if ($result !== false) {
    header("Location: blog.php?updated=1");
} else {
    header("Location: blog.php?error=" . urlencode("Failed to save changes"));
}
exit();
?>