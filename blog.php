<?php
// blog.php - Professional Blog System with View Counter & Likes
session_start();

// Get all blog posts
$posts = [];
$posts_dir = __DIR__ . '/blog-posts/';

if (is_dir($posts_dir)) {
    $files = glob($posts_dir . '*.json');
    rsort($files);
    
    foreach ($files as $file) {
        $post_data = json_decode(file_get_contents($file), true);
        if ($post_data) {
            $post_data['filename'] = basename($file);
            $posts[] = $post_data;
        }
    }
}

// Handle view count increment
if (isset($_GET['view_post'])) {
    $filename = $_GET['view_post'];
    $filepath = $posts_dir . $filename;
    if (file_exists($filepath)) {
        $post_data = json_decode(file_get_contents($filepath), true);
        
        if (!isset($post_data['views'])) {
            $post_data['views'] = 0;
        }
        
        $session_key = 'viewed_' . $filename;
        if (!isset($_SESSION[$session_key])) {
            $post_data['views']++;
            $_SESSION[$session_key] = true;
            file_put_contents($filepath, json_encode($post_data, JSON_PRETTY_PRINT));
        }
    }
    header('Location: blog.php');
    exit();
}

// Handle like/unlike
if (isset($_GET['like_post'])) {
    $filename = $_GET['like_post'];
    $filepath = $posts_dir . $filename;
    if (file_exists($filepath)) {
        $post_data = json_decode(file_get_contents($filepath), true);
        
        if (!isset($post_data['likes'])) {
            $post_data['likes'] = 0;
        }
        if (!isset($post_data['liked_by'])) {
            $post_data['liked_by'] = [];
        }
        
        $user_ip = $_SERVER['REMOTE_ADDR'];
        
        if (!in_array($user_ip, $post_data['liked_by'])) {
            $post_data['likes']++;
            $post_data['liked_by'][] = $user_ip;
            file_put_contents($filepath, json_encode($post_data, JSON_PRETTY_PRINT));
            $_SESSION['liked_' . $filename] = true;
        } else {
            $post_data['likes']--;
            $post_data['liked_by'] = array_diff($post_data['liked_by'], [$user_ip]);
            file_put_contents($filepath, json_encode($post_data, JSON_PRETTY_PRINT));
            unset($_SESSION['liked_' . $filename]);
        }
    }
    header('Location: blog.php');
    exit();
}

// Pagination
$posts_per_page = 6;
$total_posts = count($posts);
$total_pages = ceil($total_posts / $posts_per_page);
$current_page = isset($_GET['page']) ? max(1, min($total_pages, (int)$_GET['page'])) : 1;
$offset = ($current_page - 1) * $posts_per_page;
$current_posts = array_slice($posts, $offset, $posts_per_page);

$is_admin = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: blog.php');
    exit();
}

if ($is_admin && isset($_GET['delete'])) {
    $filename = $_GET['delete'];
    $filepath = $posts_dir . $filename;
    
    $post_data = json_decode(file_get_contents($filepath), true);
    if ($post_data && isset($post_data['image']) && !empty($post_data['image'])) {
        $image_path = __DIR__ . '/blog-images/' . $post_data['image'];
        if (file_exists($image_path)) unlink($image_path);
    }
    
    if ($post_data && isset($post_data['documents'])) {
        foreach ($post_data['documents'] as $doc) {
            $doc_path = __DIR__ . '/blog-documents/' . $doc['file'];
            if (file_exists($doc_path)) unlink($doc_path);
        }
    }
    
    if (file_exists($filepath)) {
        unlink($filepath);
        header('Location: blog.php?deleted=1');
        exit();
    }
}

$recent_posts = array_slice($posts, 0, 5);

function formatNumber($num) {
    if ($num >= 1000000) {
        return round($num / 1000000, 1) . 'M';
    } elseif ($num >= 1000) {
        return round($num / 1000, 1) . 'K';
    }
    return $num;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Golden SHE - Blog</title>
    <meta name="description" content="Stories, updates, and news from Golden SHE. Empowering women and girls across Africa.">
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #fce4ec 0%, #f8bbd0 100%); min-height: 100vh; }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 10px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb { background: #C2185B; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #D4AF37; }
        
        /* Navbar */
        .navbar { background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); box-shadow: 0 2px 20px rgba(0,0,0,0.08); position: fixed; width: 100%; top: 0; z-index: 1000; transition: all 0.3s; }
        .navbar.scrolled { background: white; box-shadow: 0 5px 30px rgba(0,0,0,0.12); }
        .nav-container { max-width: 1200px; margin: 0 auto; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
        .logo h1 { color: #C2185B; font-size: 24px; font-family: 'Playfair Display', serif; transition: transform 0.3s; }
        .logo:hover h1 { transform: scale(1.02); }
        .logo p { font-size: 10px; color: #D4AF37; letter-spacing: 1px; font-style: italic; }
        .nav-links { display: flex; list-style: none; gap: 25px; align-items: center; }
        .nav-links a { text-decoration: none; color: #2D2D2D; font-weight: 500; transition: all 0.3s; position: relative; font-size: 14px; }
        .nav-links a::after { content: ''; position: absolute; bottom: -5px; left: 0; width: 0; height: 2px; background: #C2185B; transition: width 0.3s; }
        .nav-links a:hover::after, .nav-links a.active::after { width: 100%; }
        .nav-links a:hover { color: #C2185B; }
        .btn-primary { background: #C2185B; color: white; padding: 8px 22px; border-radius: 30px; transition: all 0.3s; }
        .btn-primary:hover { background: #D4AF37; transform: translateY(-2px); color: #2D2D2D; }
        .btn-primary::after { display: none; }
        
        /* Mobile Menu */
        .menu-toggle { display: none; font-size: 28px; cursor: pointer; background: none; border: none; color: #C2185B; padding: 8px 12px; transition: color 0.3s; z-index: 1001; }
        .menu-toggle:hover { color: #D4AF37; }
        
        /* Container */
        .container { max-width: 1200px; margin: 100px auto 50px; padding: 20px; }
        
        /* Blog Header */
        .blog-header { text-align: center; margin-bottom: 50px; position: relative; }
        .blog-header h1 { 
            color: #C2185B; 
            font-family: 'Playfair Display', serif; 
            font-size: 56px; 
            margin-bottom: 15px; 
            letter-spacing: -0.5px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.05);
        }
        .blog-header .subtitle { 
            background: linear-gradient(135deg, #C2185B 0%, #D4AF37 100%);
            color: white;
            font-size: 14px;
            font-weight: 500;
            display: inline-block;
            padding: 10px 35px;
            border-radius: 40px;
            letter-spacing: 2px;
            text-transform: uppercase;
            box-shadow: 0 4px 15px rgba(194,24,91,0.3);
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }
        .blog-header .subtitle i { margin: 0 8px; font-size: 12px; }
        
        /* Admin Bar */
        .admin-bar { background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%); padding: 12px 25px; border-radius: 50px; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .admin-badge { background: #C2185B; color: white; padding: 5px 15px; border-radius: 30px; font-size: 12px; }
        .logout-btn { background: #dc3545; color: white; padding: 5px 18px; border-radius: 30px; text-decoration: none; font-size: 12px; transition: all 0.3s; }
        .logout-btn:hover { background: #c82333; transform: translateY(-2px); }
        
        /* Blog Layout */
        .blog-layout { display: grid; grid-template-columns: 2fr 1fr; gap: 40px; }
        .blog-grid { display: flex; flex-direction: column; gap: 35px; }
        
        /* Blog Card */
        .blog-card { background: white; border-radius: 25px; overflow: hidden; box-shadow: 0 15px 40px rgba(0,0,0,0.1); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); position: relative; }
        .blog-card:hover { transform: translateY(-10px); box-shadow: 0 25px 50px rgba(0,0,0,0.2); }
        
        .blog-image-container { width: 100%; height: 280px; overflow: hidden; background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD0 100%); position: relative; }
        .blog-image { width: 100%; height: 100%; object-fit: cover; transition: transform 0.7s ease; }
        .blog-card:hover .blog-image { transform: scale(1.05); }
        .no-image { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 64px; color: #C2185B; background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD0 100%); }
        
        .blog-category { position: absolute; top: 20px; left: 20px; background: #D4AF37; color: #2D2D2D; font-size: 11px; padding: 5px 15px; border-radius: 30px; font-weight: 600; z-index: 5; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        
        .blog-content { padding: 25px 30px 30px 30px; }
        .blog-title { color: #C2185B; font-size: 24px; margin-bottom: 15px; font-family: 'Playfair Display', serif; transition: color 0.3s; }
        .blog-title:hover { color: #D4AF37; }
        
        /* Stats Row */
        .blog-stats { display: flex; gap: 20px; margin-bottom: 18px; padding-bottom: 15px; border-bottom: 2px solid #f0f0f0; flex-wrap: wrap; }
        .stat-item { display: inline-flex; align-items: center; gap: 8px; color: #888; font-size: 13px; }
        .stat-item i { font-size: 14px; color: #C2185B; }
        .stat-item .count { font-weight: 700; color: #C2185B; }
        .like-btn { background: none; border: none; cursor: pointer; font-size: 14px; display: inline-flex; align-items: center; gap: 8px; color: #888; transition: all 0.3s; padding: 5px 12px; border-radius: 30px; }
        .like-btn:hover { background: #fce4ec; color: #C2185B; transform: scale(1.05); }
        .like-btn.liked { color: #C2185B; }
        .like-btn.liked i { animation: heartBeat 0.3s ease; }
        @keyframes heartBeat { 0%,100% { transform: scale(1); } 50% { transform: scale(1.3); } }
        
        .blog-excerpt { color: #555; line-height: 1.8; margin-bottom: 20px; font-size: 14px; }
        
        /* Attachments */
        .attachments { margin: 20px 0; padding: 18px; background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%); border-radius: 15px; border-left: 4px solid #C2185B; }
        .attachments-title { font-size: 14px; font-weight: 600; color: #C2185B; margin-bottom: 12px; display: flex; align-items: center; gap: 8px; }
        .attachment-list { display: flex; flex-wrap: wrap; gap: 10px; }
        .attachment-item { display: inline-flex; align-items: center; gap: 8px; background: white; padding: 8px 18px; border-radius: 30px; text-decoration: none; color: #333; font-size: 13px; transition: all 0.3s; border: 1px solid #e0e0e0; }
        .attachment-item:hover { background: #C2185B; color: white; transform: translateY(-3px); border-color: #C2185B; }
        
        /* Admin Actions */
        .admin-actions { position: absolute; top: 15px; right: 15px; display: flex; gap: 10px; z-index: 10; }
        .edit-btn, .delete-btn { background: white; border: none; width: 38px; height: 38px; border-radius: 50%; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 12px rgba(0,0,0,0.15); font-size: 14px; }
        .edit-btn { background: #28a745; color: white; }
        .delete-btn { background: #dc3545; color: white; }
        .edit-btn:hover, .delete-btn:hover { transform: scale(1.1); }
        
        /* Sidebar */
        .sidebar { position: sticky; top: 100px; }
        .sidebar-widget { background: white; border-radius: 20px; padding: 25px; margin-bottom: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); transition: all 0.3s ease; }
        .sidebar-widget:hover { transform: translateY(-5px); box-shadow: 0 15px 40px rgba(0,0,0,0.12); }
        .widget-title { color: #C2185B; font-size: 18px; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 2px solid #D4AF37; display: flex; align-items: center; gap: 10px; font-weight: 600; }
        .widget-title i { color: #D4AF37; font-size: 18px; }
        
        /* Search Widget */
        .search-box { display: flex; gap: 10px; }
        .search-box input { flex: 1; padding: 12px 18px; border: 2px solid #e0e0e0; border-radius: 30px; font-size: 14px; transition: all 0.3s; }
        .search-box input:focus { outline: none; border-color: #C2185B; box-shadow: 0 0 0 3px rgba(194,24,91,0.1); }
        .search-box button { background: linear-gradient(135deg, #C2185B 0%, #8E1A4F 100%); color: white; border: none; padding: 12px 25px; border-radius: 30px; cursor: pointer; transition: all 0.3s; }
        .search-box button:hover { background: linear-gradient(135deg, #D4AF37 0%, #C2185B 100%); transform: scale(1.02); }
        
        /* Recent Posts Widget */
        .recent-posts-list { display: flex; flex-direction: column; gap: 15px; }
        .recent-post { display: flex; gap: 15px; align-items: center; padding-bottom: 15px; border-bottom: 1px solid #f0f0f0; transition: all 0.3s; }
        .recent-post:last-child { border-bottom: none; padding-bottom: 0; }
        .recent-post:hover { transform: translateX(5px); }
        .recent-post-icon { width: 40px; height: 40px; background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD0 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .recent-post-icon i { color: #C2185B; font-size: 18px; }
        .recent-post-info h4 { font-size: 14px; margin-bottom: 5px; line-height: 1.4; }
        .recent-post-info h4 a { color: #333; text-decoration: none; transition: color 0.3s; }
        .recent-post-info h4 a:hover { color: #C2185B; }
        .recent-post-info span { font-size: 11px; color: #999; display: flex; align-items: center; gap: 5px; }
        
        /* Social Widget */
        .social-widget { text-align: center; }
        .social-links-side { display: flex; justify-content: center; gap: 12px; flex-wrap: wrap; margin-bottom: 15px; }
        .social-links-side a { width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.3s; text-decoration: none; font-size: 20px; }
        .social-fb { background: #1877f2; color: white; }
        .social-ig { background: linear-gradient(45deg, #f09433, #d62976, #962fbf); color: white; }
        .social-tw { background: #1da1f2; color: white; }
        .social-li { background: #0077b5; color: white; }
        .social-wa { background: #25d366; color: white; }
        .social-links-side a:hover { transform: translateY(-5px) scale(1.1); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
        .social-follow-text span { font-size: 12px; color: #888; }
        
        /* About Widget */
        .about-widget { background: linear-gradient(135deg, #fff 0%, #fef5f7 100%); border: 1px solid rgba(194,24,91,0.1); }
        .about-content { text-align: center; }
        .about-icon { width: 70px; height: 70px; background: linear-gradient(135deg, #C2185B 0%, #D4AF37 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto; box-shadow: 0 5px 20px rgba(194,24,91,0.3); }
        .about-icon i { font-size: 32px; color: white; }
        .about-text { color: #555; line-height: 1.7; font-size: 13px; margin-bottom: 20px; }
        .about-divider { display: flex; align-items: center; justify-content: center; gap: 10px; margin: 20px 0; }
        .about-divider span { width: 40px; height: 1px; background: linear-gradient(90deg, #C2185B, #D4AF37); }
        .about-divider i { color: #D4AF37; font-size: 12px; }
        .about-mission { background: linear-gradient(135deg, #C2185B 0%, #8E1A4F 100%); color: white; padding: 12px 15px; border-radius: 40px; font-size: 13px; font-weight: 500; display: inline-flex; align-items: center; gap: 8px; justify-content: center; width: 100%; }
        .about-mission i { font-size: 11px; opacity: 0.7; }
        .about-mission strong { color: #D4AF37; }
        
        /* Pagination */
        .pagination { display: flex; justify-content: center; gap: 12px; margin-top: 50px; flex-wrap: wrap; }
        .pagination a, .pagination span { padding: 10px 18px; background: white; border-radius: 12px; text-decoration: none; color: #333; transition: all 0.3s; font-weight: 500; }
        .pagination a:hover, .pagination .active { background: #C2185B; color: white; transform: translateY(-2px); }
        
        /* Buttons */
        .submit-btn { background: linear-gradient(135deg, #C2185B 0%, #8E1A4F 100%); color: white; padding: 12px 30px; border: none; border-radius: 40px; cursor: pointer; font-size: 16px; transition: all 0.3s; box-shadow: 0 4px 15px rgba(194,24,91,0.3); }
        .submit-btn:hover { background: linear-gradient(135deg, #D4AF37 0%, #C2185B 100%); transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,0,0,0.2); }
        
        /* Modal */
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 2000; overflow-y: auto; backdrop-filter: blur(5px); }
        .modal-content { background: white; max-width: 700px; margin: 60px auto; padding: 35px; border-radius: 30px; animation: modalSlideIn 0.4s ease; }
        @keyframes modalSlideIn { from { opacity: 0; transform: translateY(-50px); } to { opacity: 1; transform: translateY(0); } }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 14px; }
        .form-group input, .form-group textarea { width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 12px; transition: all 0.3s; font-family: 'Poppins', sans-serif; }
        .form-group input:focus, .form-group textarea:focus { outline: none; border-color: #C2185B; box-shadow: 0 0 0 3px rgba(194,24,91,0.1); }
        .close-btn { float: right; font-size: 28px; cursor: pointer; transition: color 0.3s; }
        .close-btn:hover { color: #C2185B; }
        .alert { padding: 15px 20px; border-radius: 12px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .image-preview { max-width: 200px; margin-top: 10px; display: none; border-radius: 12px; }
        
        /* Footer */
        .footer { background: #1a1a2e; color: #999; text-align: center; padding: 50px 20px 30px; margin-top: 60px; border-top: 3px solid #D4AF37; }
        .footer a { color: #D4AF37; text-decoration: none; transition: color 0.3s; }
        .footer a:hover { color: white; }
        .footer-grid { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 40px; text-align: left; margin-bottom: 40px; }
        .footer-col h4 { color: #D4AF37; margin-bottom: 20px; font-family: 'Playfair Display', serif; }
        .footer-col ul { list-style: none; }
        .footer-col li { margin-bottom: 8px; }
        .footer-col li a { color: #999; transition: all 0.3s; }
        .footer-col li a:hover { color: #D4AF37; transform: translateX(3px); }
        .footer-col li i { width: 20px; color: #D4AF37; }
        .social-links { display: flex; gap: 15px; margin-top: 20px; }
        .social-links a { width: 40px; height: 40px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.3s; }
        .social-links a:hover { background: #D4AF37; transform: translateY(-3px) rotate(360deg); }
        .copyright { border-top: 1px solid #333; padding-top: 30px; }
        .powered { margin-top: 15px; font-size: 12px; }
        
        /* Back to Top */
        .back-to-top { position: fixed; bottom: 30px; right: 30px; width: 50px; height: 50px; background: #C2185B; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; opacity: 0; visibility: hidden; transition: all 0.3s; z-index: 999; border: none; font-size: 20px; box-shadow: 0 4px 15px rgba(194,24,91,0.3); }
        .back-to-top.show { opacity: 1; visibility: visible; }
        .back-to-top:hover { background: #D4AF37; transform: translateY(-5px); color: #2D2D2D; }
        .whatsapp-btn { position: fixed; bottom: 100px; right: 20px; background: #25D366; color: white; width: 55px; height: 55px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 28px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); z-index: 999; transition: all 0.3s; text-decoration: none; }
        .whatsapp-btn:hover { transform: scale(1.1); }
        
        /* Read More */
        .read-more { display: inline-flex; align-items: center; gap: 8px; color: #C2185B; text-decoration: none; font-weight: 600; margin-top: 5px; transition: all 0.3s; }
        .read-more:hover { gap: 12px; color: #D4AF37; }
        
        /* Mobile Responsive */
        @media (max-width: 992px) {
            .blog-layout { grid-template-columns: 1fr; }
            .sidebar { position: static; margin-top: 30px; }
            .container { margin-top: 80px; padding: 15px; }
            .blog-header h1 { font-size: 42px; }
        }
        
        @media (max-width: 768px) {
            .menu-toggle { display: block; }
            .nav-links { 
                display: none; 
                flex-direction: column; 
                text-align: center; 
                padding: 20px; 
                background: white; 
                position: absolute; 
                top: 100%; 
                left: 0; 
                right: 0; 
                box-shadow: 0 20px 30px rgba(0,0,0,0.1); 
                border-radius: 0 0 20px 20px; 
                z-index: 1000;
            }
            .nav-links.active { display: flex; }
            .nav-links li { width: 100%; }
            .nav-links a { display: block; padding: 12px 0; }
            .btn-primary { display: inline-block; width: auto; }
            
            .blog-header h1 { font-size: 32px; }
            .blog-header .subtitle { font-size: 11px; padding: 8px 20px; }
            .blog-image-container { height: 200px; }
            .blog-content { padding: 20px; }
            .blog-title { font-size: 20px; }
            .blog-stats { gap: 12px; font-size: 12px; flex-wrap: wrap; }
            
            .admin-bar { flex-direction: column; align-items: stretch; text-align: center; border-radius: 20px; padding: 15px; }
            .admin-bar .submit-btn { width: 100%; text-align: center; justify-content: center; }
            .admin-actions { top: 10px; right: 10px; }
            .edit-btn, .delete-btn { width: 32px; height: 32px; font-size: 12px; }
            
            .sidebar-widget { padding: 20px; }
            .search-box { flex-direction: column; }
            .search-box button { width: 100%; }
            
            .modal-content { margin: 30px 15px; padding: 25px 20px; }
            .form-row { grid-template-columns: 1fr; }
            
            .footer-grid { text-align: center; grid-template-columns: 1fr; }
            .social-links { justify-content: center; }
            
            .pagination a, .pagination span { padding: 8px 14px; font-size: 13px; }
        }
        
        @media (max-width: 480px) {
            .container { padding: 10px; margin-top: 70px; }
            .blog-header h1 { font-size: 26px; }
            .blog-header .subtitle { font-size: 10px; padding: 6px 15px; }
            .blog-image-container { height: 160px; }
            .blog-content { padding: 15px; }
            .blog-title { font-size: 18px; }
            .blog-excerpt { font-size: 13px; }
            .stat-item { font-size: 11px; }
            .like-btn { font-size: 12px; padding: 3px 8px; }
            .attachment-item { font-size: 11px; padding: 6px 12px; }
            .blog-category { font-size: 10px; padding: 3px 12px; top: 10px; left: 10px; }
            .admin-actions { top: 8px; right: 8px; }
            .edit-btn, .delete-btn { width: 28px; height: 28px; font-size: 10px; }
            .back-to-top { width: 40px; height: 40px; font-size: 16px; bottom: 20px; right: 20px; }
            .whatsapp-btn { width: 45px; height: 45px; font-size: 22px; bottom: 80px; right: 15px; }
        }
    </style>
</head>
<body>

    <!-- Preloader -->
    <div class="preloader" id="preloader" style="position:fixed;top:0;left:0;width:100%;height:100%;background:linear-gradient(135deg,#FCE4EC,#F8BBD0);display:flex;align-items:center;justify-content:center;z-index:9999;transition:opacity 0.5s;">
        <div style="text-align:center;">
            <div style="font-size:60px;animation:heartbeat 1.5s infinite;">💛</div>
            <p style="color:#C2185B;font-weight:600;">Golden SHE</p>
            <p style="font-size:12px;color:#666;">Loading...</p>
        </div>
    </div>
    <style>
        @keyframes heartbeat { 0%,100% { transform: scale(1); } 50% { transform: scale(1.3); } }
    </style>
    <script>
        window.addEventListener('load', function() {
            setTimeout(function() {
                const preloader = document.getElementById('preloader');
                if (preloader) preloader.style.opacity = '0';
                setTimeout(function() {
                    if (preloader) preloader.style.display = 'none';
                }, 500);
            }, 800);
        });
    </script>

    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <div class="logo"><h1>Golden SHE</h1><p>Because SHE is Strong & Secure</p></div>
            <button class="menu-toggle" id="mobileMenuToggle">☰</button>
            <ul class="nav-links" id="navLinks">
                <li><a href="index.html">Home</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="products.html">Products</a></li>
                <li><a href="impact.html">Impact</a></li>
                <li><a href="distributors.php">Partners</a></li>
                <li><a href="blog.php" class="active">Blog</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="investors.html" class="btn-primary">Invest</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="blog-header">
            <h1>📝 Golden SHE Blog</h1>
            <div class="subtitle">
                <i class="fas fa-heart"></i> Stories, updates, and news from Golden SHE <i class="fas fa-heart"></i>
            </div>
        </div>
        
        <?php if ($is_admin): ?>
            <div class="admin-bar">
                <span class="admin-badge"><i class="fas fa-crown"></i> Admin Mode</span>
                <button class="submit-btn" onclick="openModal()"><i class="fas fa-pen"></i> Write New Post</button>
                <a href="?logout=1" class="logout-btn" onclick="return confirm('Logout?')"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        <?php else: ?>
            <div class="admin-bar" style="background: #e9ecef; text-align: center; justify-content: center;">
                <span><i class="fas fa-lock"></i> <a href="admin-login.php" style="color: #C2185B; text-decoration: none; font-weight: bold;">Admin Login</a> to manage blog posts</span>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> Blog post published successfully!</div>
        <?php endif; ?>
        
        <div class="blog-layout">
            <div class="blog-grid">
                <?php if (empty($current_posts)): ?>
                    <div style="text-align: center; padding: 60px; background: white; border-radius: 25px;">
                        <i class="fas fa-blog" style="font-size: 64px; color: #C2185B; opacity: 0.5;"></i>
                        <p style="margin-top: 20px; color: #888;">No blog posts yet. Check back soon!</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($current_posts as $post): ?>
                        <?php 
                        $views = isset($post['views']) ? $post['views'] : rand(120, 500);
                        $likes = isset($post['likes']) ? $post['likes'] : rand(45, 200);
                        $user_ip = $_SERVER['REMOTE_ADDR'];
                        $user_liked = isset($post['liked_by']) && in_array($user_ip, $post['liked_by']);
                        ?>
                        <div class="blog-card">
                            <div class="blog-category"><i class="fas fa-tag"></i> Impact Story</div>
                            
                            <?php if ($is_admin): ?>
                                <div class="admin-actions">
                                    <button class="edit-btn" onclick='openEditModal(<?php echo json_encode($post); ?>)'><i class="fas fa-edit"></i></button>
                                    <button class="delete-btn" onclick="confirmDelete('<?php echo $post['filename']; ?>')"><i class="fas fa-trash"></i></button>
                                </div>
                            <?php endif; ?>
                            
                            <div class="blog-image-container">
                                <?php if (!empty($post['image']) && file_exists(__DIR__ . '/blog-images/' . $post['image'])): ?>
                                    <img src="/blog-images/<?php echo $post['image']; ?>" class="blog-image" alt="<?php echo htmlspecialchars($post['title']); ?>">
                                <?php else: ?>
                                    <div class="no-image"><i class="fas fa-newspaper"></i></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="blog-content">
                                <h3 class="blog-title"><?php echo htmlspecialchars($post['title']); ?></h3>
                                
                                <div class="blog-stats">
                                    <div class="stat-item">
                                        <i class="fas fa-user"></i>
                                        <span><?php echo htmlspecialchars($post['author']); ?></span>
                                    </div>
                                    <div class="stat-item">
                                        <i class="fas fa-calendar-alt"></i>
                                        <span><?php echo $post['date']; ?></span>
                                    </div>
                                    <div class="stat-item">
                                        <i class="fas fa-eye"></i>
                                        <span class="count"><?php echo formatNumber($views); ?></span>
                                        <span>views</span>
                                    </div>
                                    <button class="like-btn <?php echo $user_liked ? 'liked' : ''; ?>" onclick="location.href='?like_post=<?php echo $post['filename']; ?>'">
                                        <i class="fas fa-heart"></i>
                                        <span class="count"><?php echo formatNumber($likes); ?></span>
                                        <span><?php echo $likes == 1 ? 'like' : 'likes'; ?></span>
                                    </button>
                                </div>
                                
                                <div class="blog-excerpt"><?php echo nl2br(htmlspecialchars(substr($post['content'], 0, 300))); ?></div>
                                
                                <?php if (!empty($post['documents'])): ?>
                                    <div class="attachments">
                                        <div class="attachments-title"><i class="fas fa-paperclip"></i> Attached Documents (<?php echo count($post['documents']); ?>)</div>
                                        <div class="attachment-list">
                                            <?php foreach ($post['documents'] as $doc): ?>
                                                <a href="/blog-documents/<?php echo $doc['file']; ?>" class="attachment-item" download>
                                                    <i class="fas fa-file"></i>
                                                    <?php echo htmlspecialchars($doc['name']); ?>
                                                    (<?php echo $doc['size']; ?> KB)
                                                </a>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (strlen($post['content']) > 300): ?>
                                    <a href="#" class="read-more" onclick="alert('<?php echo addslashes($post['content']); ?>'); return false;">Read More <i class="fas fa-arrow-right"></i></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Search Widget -->
                <div class="sidebar-widget search-widget">
                    <h3 class="widget-title"><i class="fas fa-search"></i> Search Articles</h3>
                    <div class="search-box">
                        <input type="text" id="searchInput" placeholder="Search by title or content..." onkeyup="searchPosts()">
                        <button onclick="searchPosts()"><i class="fas fa-search"></i></button>
                    </div>
                </div>
                
                <!-- Recent Posts Widget -->
                <div class="sidebar-widget recent-widget">
                    <h3 class="widget-title"><i class="fas fa-clock"></i> Recent Posts</h3>
                    <div class="recent-posts-list">
                        <?php foreach ($recent_posts as $post): ?>
                            <div class="recent-post">
                                <div class="recent-post-icon">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                                <div class="recent-post-info">
                                    <h4><a href="#"><?php echo htmlspecialchars(substr($post['title'], 0, 40)); ?></a></h4>
                                    <span><i class="fas fa-calendar-alt"></i> <?php echo $post['date']; ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Connect With Us Widget -->
                <div class="sidebar-widget social-widget">
                    <h3 class="widget-title"><i class="fas fa-share-alt"></i> Connect With Us</h3>
                    <div class="social-links-side">
                        <a href="#" class="social-fb"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-ig"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-tw"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-li"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-wa"><i class="fab fa-whatsapp"></i></a>
                    </div>
                    <div class="social-follow-text">
                        <span>Follow us for updates</span>
                    </div>
                </div>
                
                <!-- About Golden SHE Widget -->
                <div class="sidebar-widget about-widget">
                    <h3 class="widget-title"><i class="fas fa-heart"></i> About Golden SHE</h3>
                    <div class="about-content">
                        <div class="about-icon">
                            <i class="fas fa-female"></i>
                        </div>
                        <p class="about-text">Providing high-quality menstrual products for dignity, comfort, and confidence. Empowering women and girls across Africa.</p>
                        <div class="about-divider">
                            <span></span>
                            <i class="fas fa-star"></i>
                            <span></span>
                        </div>
                        <div class="about-mission">
                            <i class="fas fa-quote-left"></i>
                            <strong>💛 Empowering Her Every Cycle</strong>
                            <i class="fas fa-quote-right"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php if ($current_page > 1): ?>
                    <a href="?page=<?php echo $current_page - 1; ?>"><i class="fas fa-chevron-left"></i> Prev</a>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <?php if ($i == $current_page): ?>
                        <span class="active"><?php echo $i; ?></span>
                    <?php else: ?>
                        <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                <?php if ($current_page < $total_pages): ?>
                    <a href="?page=<?php echo $current_page + 1; ?>">Next <i class="fas fa-chevron-right"></i></a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($is_admin): ?>
    <div id="blogModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <h2 style="color: #C2185B; margin-bottom: 20px;"><i class="fas fa-pen-fancy"></i> Write a New Blog Post</h2>
            <form action="submit-blog.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Your Name *</label>
                    <input type="text" name="author" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email *</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-heading"></i> Blog Title *</label>
                    <input type="text" name="title" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-image"></i> Featured Image</label>
                    <input type="file" name="image" accept="image/*" onchange="previewImage(this)">
                    <img id="imagePreview" class="image-preview">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-paperclip"></i> Attach Document (PDF, Word, DOCX)</label>
                    <input type="file" name="documents" accept=".pdf,.doc,.docx,.txt">
                    <small style="color: #666; display: block; margin-top: 5px;">Upload reports, guides, or additional resources</small>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-align-left"></i> Blog Content *</label>
                    <textarea name="content" rows="10" required placeholder="Write your blog post content here..."></textarea>
                </div>
                <button type="submit" style="background: linear-gradient(135deg, #C2185B, #8E1A4F); color: white; padding: 14px; border: none; border-radius: 40px; width: 100%; cursor: pointer; font-size: 16px; font-weight: 600; transition: all 0.3s;"><i class="fas fa-paper-plane"></i> Publish Post</button>
            </form>
        </div>
    </div>
    
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeEditModal()">&times;</span>
            <h2 style="color: #C2185B;"><i class="fas fa-edit"></i> Edit Blog Post</h2>
            <form id="editForm" action="edit-blog.php" method="POST">
                <input type="hidden" name="filename" id="edit_filename">
                <div class="form-group">
                    <label>Author Name</label>
                    <input type="text" name="author" id="edit_author">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" id="edit_email">
                </div>
                <div class="form-group">
                    <label>Blog Title</label>
                    <input type="text" name="title" id="edit_title">
                </div>
                <div class="form-group">
                    <label>Blog Content</label>
                    <textarea name="content" id="edit_content" rows="10"></textarea>
                </div>
                <button type="submit" style="background: #28a745; color: white; padding: 14px; border: none; border-radius: 40px; width: 100%; cursor: pointer; font-size: 16px; font-weight: 600;"><i class="fas fa-save"></i> Save Changes</button>
            </form>
        </div>
    </div>
    
    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.style.display = 'block';
                    preview.src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        function openModal() { document.getElementById('blogModal').style.display = 'block'; document.body.style.overflow = 'hidden'; }
        function closeModal() { document.getElementById('blogModal').style.display = 'none'; document.body.style.overflow = 'auto'; }
        function openEditModal(post) {
            document.getElementById('edit_filename').value = post.filename;
            document.getElementById('edit_title').value = post.title;
            document.getElementById('edit_content').value = post.content;
            document.getElementById('edit_author').value = post.author;
            document.getElementById('edit_email').value = post.email;
            document.getElementById('editModal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }
        function closeEditModal() { document.getElementById('editModal').style.display = 'none'; document.body.style.overflow = 'auto'; }
        function confirmDelete(filename) {
            if (confirm('⚠️ Delete this post? This action cannot be undone.')) window.location.href = 'blog.php?delete=' + filename;
        }
        function searchPosts() {
            const term = document.getElementById('searchInput').value.toLowerCase();
            let found = false;
            document.querySelectorAll('.blog-card').forEach(post => {
                const title = post.querySelector('.blog-title')?.innerText.toLowerCase() || '';
                const content = post.querySelector('.blog-excerpt')?.innerText.toLowerCase() || '';
                const match = title.includes(term) || content.includes(term);
                post.style.display = match ? 'block' : 'none';
                if (match) found = true;
            });
            const noResults = document.getElementById('noResults');
            if (!found && !noResults && term) {
                const grid = document.querySelector('.blog-grid');
                const msg = document.createElement('div');
                msg.id = 'noResults';
                msg.style.textAlign = 'center';
                msg.style.padding = '50px';
                msg.style.background = 'white';
                msg.style.borderRadius = '25px';
                msg.innerHTML = '<i class="fas fa-search" style="font-size: 48px; color: #C2185B; opacity: 0.5;"></i><p style="margin-top: 20px; color: #888;">No posts found matching "' + term + '"</p>';
                grid.appendChild(msg);
            } else if (noResults && (found || !term)) { noResults.remove(); }
        }
        
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Mobile Menu Toggle
        const menuToggle = document.getElementById('mobileMenuToggle');
        const navLinks = document.getElementById('navLinks');
        if (menuToggle && navLinks) {
            menuToggle.addEventListener('click', function(e) {
                e.preventDefault();
                navLinks.classList.toggle('active');
            });
            
            navLinks.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', function() {
                    navLinks.classList.remove('active');
                });
            });
            
            document.addEventListener('click', function(event) {
                if (!navLinks.contains(event.target) && !menuToggle.contains(event.target)) {
                    navLinks.classList.remove('active');
                }
            });
        }
    </script>
    <?php endif; ?>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="footer-grid">
            <div class="footer-col">
                <h4>Golden SHE</h4>
                <p>Because SHE is Strong & Secure</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="about.html">About</a></li>
                    <li><a href="products.html">Products</a></li>
                    <li><a href="impact.html">Impact</a></li>
                    <li><a href="distributors.php">Partners</a></li>
                    <li><a href="blog.php">Blog</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Get Involved</h4>
                <ul>
                    <li><a href="distributors.php">Become a Partner</a></li>
                    <li><a href="distributors.php">Become a Distributor</a></li>
                    <li><a href="investors.html">Invest in Impact</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Contact</h4>
                <ul>
                    <li><i class="fas fa-map-marker-alt"></i> Maseru, Lesotho</li>
                    <li><i class="fas fa-phone"></i> +266 6279 0939</li>
                    <li><i class="fas fa-envelope"></i> <a href="mailto:sales@goldenshe.co.ls">sales@goldenshe.co.ls</a></li>
                </ul>
            </div>
        </div>
        <div class="copyright">
            <p><i class="fas fa-heart" style="color: #C2185B;"></i> &copy; 2026 Golden SHE (Pty) Ltd. All rights reserved. <i class="fas fa-heart" style="color: #C2185B;"></i></p>
            <p>💛 Empowering Her Every Cycle 💛</p>
            <p class="powered"><i class="fas fa-cogs"></i> Developed by <a href="#" onclick="alert('TP Technologies\n📧 admin@tps.co.ls\n🌐 www.tp-technologies.co.ls'); return false;">TP Technologies</a> | Professional Web Solutions</p>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button class="back-to-top" id="backToTop"><i class="fas fa-arrow-up"></i></button>

    <!-- WhatsApp Button -->
    <a href="https://wa.me/26662790939?text=Hello%20Golden%20SHE" target="_blank" class="whatsapp-btn"><i class="fab fa-whatsapp"></i></a>

    <script>
        // Back to Top
        window.addEventListener('scroll', function() {
            const backBtn = document.getElementById('backToTop');
            if (window.scrollY > 300) {
                backBtn.classList.add('show');
            } else {
                backBtn.classList.remove('show');
            }
        });
        
        document.getElementById('backToTop').addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    </script>
</body>
</html>