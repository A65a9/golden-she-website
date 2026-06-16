<?php
// submit-blog.php - FULLY UPDATED with views and likes support
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin-login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: blog.php?error=" . urlencode("Invalid request method"));
    exit();
}

$author = trim($_POST['author'] ?? '');
$email = trim($_POST['email'] ?? '');
$title = trim($_POST['title'] ?? '');
$content = trim($_POST['content'] ?? '');

$errors = [];
if (empty($author)) $errors[] = 'Name is required';
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
if (empty($title)) $errors[] = 'Title is required';
if (empty($content)) $errors[] = 'Content is required';

if (!empty($errors)) {
    header("Location: blog.php?error=" . urlencode(implode(', ', $errors)));
    exit();
}

// Create directories
$posts_dir = __DIR__ . '/blog-posts';
$images_dir = __DIR__ . '/blog-images';
$documents_dir = __DIR__ . '/blog-documents';

if (!file_exists($posts_dir)) mkdir($posts_dir, 0777, true);
if (!file_exists($images_dir)) mkdir($images_dir, 0777, true);
if (!file_exists($documents_dir)) mkdir($documents_dir, 0777, true);

// Handle image upload
$image_name = '';
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    if (in_array($file_ext, $allowed)) {
        $image_name = time() . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', pathinfo($_FILES['image']['name'], PATHINFO_FILENAME)) . '.' . $file_ext;
        move_uploaded_file($_FILES['image']['tmp_name'], $images_dir . '/' . $image_name);
    }
}

// Handle document upload
$document_names = [];

// Check if documents were uploaded
if (isset($_FILES['documents']) && $_FILES['documents']['error'] !== UPLOAD_ERR_NO_FILE) {
    // Make sure it's an array
    $doc_names = is_array($_FILES['documents']['name']) ? $_FILES['documents']['name'] : [$_FILES['documents']['name']];
    $doc_tmp_names = is_array($_FILES['documents']['tmp_name']) ? $_FILES['documents']['tmp_name'] : [$_FILES['documents']['tmp_name']];
    $doc_sizes = is_array($_FILES['documents']['size']) ? $_FILES['documents']['size'] : [$_FILES['documents']['size']];
    $doc_errors = is_array($_FILES['documents']['error']) ? $_FILES['documents']['error'] : [$_FILES['documents']['error']];
    
    for ($i = 0; $i < count($doc_names); $i++) {
        if ($doc_errors[$i] === UPLOAD_ERR_OK && !empty($doc_names[$i])) {
            $file_ext = strtolower(pathinfo($doc_names[$i], PATHINFO_EXTENSION));
            $allowed_docs = ['pdf', 'doc', 'docx', 'txt', 'rtf', 'odt', 'xls', 'xlsx', 'ppt', 'pptx'];
            
            if (in_array($file_ext, $allowed_docs)) {
                $safe_name = time() . '_' . $i . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', pathinfo($doc_names[$i], PATHINFO_FILENAME)) . '.' . $file_ext;
                $destination = $documents_dir . '/' . $safe_name;
                
                if (move_uploaded_file($doc_tmp_names[$i], $destination)) {
                    $document_names[] = [
                        'name' => $doc_names[$i],
                        'file' => $safe_name,
                        'size' => round($doc_sizes[$i] / 1024, 2),
                        'ext' => strtoupper($file_ext)
                    ];
                }
            }
        }
    }
}

// Create post data with views and likes support
$post_data = [
    'author' => $author,
    'email' => $email,
    'title' => $title,
    'content' => $content,
    'date' => date('F j, Y'),
    'timestamp' => time(),
    'image' => $image_name,
    'documents' => $document_names,
    'views' => 0,
    'likes' => 0,
    'liked_by' => []
];

$safe_title = preg_replace('/[^a-z0-9]/i', '_', $title);
$filename = $posts_dir . '/' . time() . '_' . $safe_title . '.json';
file_put_contents($filename, json_encode($post_data, JSON_PRETTY_PRINT));

header("Location: blog.php?success=1");
exit();
?>