<?php
// contact.php - Enhanced Contact Form with Animations & Mobile Responsive
session_start();

$success_message = '';
$error_message = '';

// Process form when submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    $errors = [];
    
    if (empty($name)) $errors[] = 'Name is required';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
    if (empty($subject)) $errors[] = 'Subject is required';
    if (empty($message)) $errors[] = 'Message is required';
    
    if (empty($errors)) {
        $submissions_dir = __DIR__ . '/contact-submissions';
        if (!file_exists($submissions_dir)) {
            mkdir($submissions_dir, 0777, true);
        }
        
        $timestamp = date('Y-m-d_H-i-s');
        $filename = $submissions_dir . '/' . $timestamp . '_' . preg_replace('/[^a-z0-9]/i', '_', $name) . '.txt';
        
        $file_content = "========================================\n";
        $file_content .= "NEW CONTACT FORM SUBMISSION\n";
        $file_content .= "========================================\n\n";
        $file_content .= "Date: " . date('Y-m-d H:i:s') . "\n";
        $file_content .= "IP: " . $_SERVER['REMOTE_ADDR'] . "\n\n";
        $file_content .= "Name: $name\n";
        $file_content .= "Email: $email\n";
        $file_content .= "Phone: " . ($phone ?: 'Not provided') . "\n";
        $file_content .= "Subject: $subject\n\n";
        $file_content .= "Message:\n$message\n\n";
        $file_content .= "========================================\n";
        
        $saved = file_put_contents($filename, $file_content);
        
        if ($saved !== false) {
            $success_message = "✅ Thank you, $name! Your message has been sent successfully. We'll respond within 24 hours.";
        } else {
            $error_message = "❌ Failed to save message. Please try again.";
        }
    } else {
        $error_message = "❌ " . implode('<br>❌ ', $errors);
    }
}

// Check if admin is logged in
$is_admin = isset($_SESSION['partner_admin']) && $_SESSION['partner_admin'] === true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Golden SHE - Contact Us</title>
    <meta name="description" content="Get in touch with Golden SHE. We'd love to hear from you about our products, partnerships, or any questions.">
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Poppins', sans-serif; 
            color: #2D2D2D; 
            line-height: 1.6; 
            overflow-x: hidden; 
            background: linear-gradient(135deg, #fce4ec 0%, #f8bbd0 100%);
            min-height: 100vh;
        }
        :root { 
            --deep-pink: #C2185B; 
            --light-pink: #F8BBD0;
            --soft-pink: #FCE4EC;
            --gold: #D4AF37; 
            --dark: #2D2D2D;
            --gray: #666666;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 10px; }
        ::-webkit-scrollbar-track { background: var(--soft-pink); }
        ::-webkit-scrollbar-thumb { background: var(--deep-pink); border-radius: 5px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--gold); }

        /* Preloader */
        .preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--soft-pink) 0%, var(--light-pink) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.5s, visibility 0.5s;
        }
        .preloader.hide { opacity: 0; visibility: hidden; }
        .loader .heart { font-size: 60px; animation: heartbeat 1.5s infinite; }
        @keyframes heartbeat { 0%,100% { transform: scale(1); } 50% { transform: scale(1.3); } }

        /* Navigation */
        .navbar { 
            background: rgba(255,255,255,0.95); 
            backdrop-filter: blur(10px); 
            box-shadow: 0 2px 20px rgba(0,0,0,0.05); 
            position: fixed; 
            width: 100%; 
            top: 0; 
            z-index: 1000; 
            transition: all 0.3s ease; 
        }
        .navbar.scrolled { 
            background: white; 
            box-shadow: 0 5px 30px rgba(0,0,0,0.12); 
        }
        .nav-container { 
            max-width: 1200px; 
            margin: 0 auto; 
            padding: 15px 20px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
        }
        .logo h1 { 
            color: var(--deep-pink); 
            font-size: 24px; 
            font-family: 'Playfair Display', serif; 
            transition: transform 0.3s ease; 
        }
        .logo:hover h1 { transform: scale(1.02); }
        .logo p { 
            font-size: 10px; 
            color: var(--gold); 
            font-style: italic; 
            letter-spacing: 1px; 
        }
        .nav-links { 
            display: flex; 
            list-style: none; 
            gap: 25px; 
            align-items: center; 
        }
        .nav-links a { 
            text-decoration: none; 
            color: var(--dark); 
            font-weight: 500; 
            font-size: 14px;
            transition: all 0.3s ease; 
            position: relative; 
        }
        .nav-links a::after { 
            content: ''; 
            position: absolute; 
            bottom: -5px; 
            left: 0; 
            width: 0; 
            height: 2px; 
            background: var(--deep-pink); 
            transition: width 0.3s ease; 
        }
        .nav-links a:hover::after, .nav-links a.active::after { width: 100%; }
        .nav-links a:hover { color: var(--deep-pink); transform: translateY(-2px); }
        .btn-primary { 
            background: var(--deep-pink); 
            color: white; 
            padding: 8px 22px; 
            border-radius: 30px; 
            transition: all 0.3s ease; 
            display: inline-block;
        }
        .btn-primary:hover { 
            background: var(--gold); 
            transform: translateY(-3px) scale(1.05); 
            color: var(--dark);
            box-shadow: 0 8px 25px rgba(194,24,91,0.3);
        }
        .btn-primary::after { display: none; }
        
        /* Mobile Menu */
        .menu-toggle { 
            display: none; 
            font-size: 28px; 
            cursor: pointer; 
            background: none; 
            border: none; 
            color: var(--deep-pink); 
            padding: 8px 12px; 
            transition: color 0.3s, transform 0.3s; 
            z-index: 1001; 
        }
        .menu-toggle:hover { color: var(--gold); transform: rotate(90deg); }
        
        /* Contact Section */
        .contact-section { 
            padding: 140px 20px 80px; 
            max-width: 1200px; 
            margin: 0 auto; 
        }
        
        .contact-header { 
            text-align: center; 
            margin-bottom: 50px; 
        }
        .contact-header h1 { 
            font-size: 52px; 
            color: var(--deep-pink); 
            font-family: 'Playfair Display', serif; 
            margin-bottom: 15px;
            animation: fadeInDown 1s ease;
        }
        .contact-header p { 
            font-size: 18px; 
            color: var(--gray); 
            max-width: 600px; 
            margin: 0 auto;
            animation: fadeInUp 1s ease 0.3s both;
        }
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Contact Wrapper */
        .contact-wrapper { 
            display: grid; 
            grid-template-columns: 1fr 1fr; 
            gap: 50px; 
            background: white; 
            border-radius: 30px; 
            overflow: hidden; 
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
            transition: transform 0.5s ease;
        }
        .contact-wrapper:hover { transform: translateY(-5px); }
        
        /* Contact Info Side */
        .contact-info { 
            background: linear-gradient(135deg, var(--deep-pink) 0%, #8E1A4F 100%); 
            padding: 50px 40px; 
            color: white; 
            position: relative;
            overflow: hidden;
        }
        .contact-info::before {
            content: '💛';
            position: absolute;
            font-size: 200px;
            opacity: 0.05;
            bottom: -60px;
            right: -60px;
            animation: float 6s infinite;
        }
        .contact-info::after {
            content: '👑';
            position: absolute;
            font-size: 150px;
            opacity: 0.05;
            top: -40px;
            left: -40px;
            animation: float 8s infinite reverse;
        }
        @keyframes float { 0%,100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-20px) rotate(5deg); } }
        
        .contact-info h2 { 
            font-size: 28px; 
            margin-bottom: 15px; 
            font-family: 'Playfair Display', serif; 
            position: relative;
            z-index: 1;
        }
        .contact-info > p { 
            color: rgba(255,255,255,0.8); 
            margin-bottom: 35px; 
            position: relative;
            z-index: 1;
        }
        .info-item { 
            display: flex; 
            align-items: center; 
            gap: 15px; 
            margin-bottom: 25px; 
            transition: transform 0.3s ease;
            position: relative;
            z-index: 1;
        }
        .info-item:hover { transform: translateX(5px); }
        .info-icon { 
            width: 50px; 
            height: 50px; 
            background: rgba(255,255,255,0.15); 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 20px;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }
        .info-item:hover .info-icon { 
            background: var(--gold); 
            transform: scale(1.1) rotate(10deg);
            color: var(--dark);
        }
        .info-text h4 { font-size: 15px; font-weight: 600; }
        .info-text p, .info-text a { 
            color: rgba(255,255,255,0.8); 
            text-decoration: none; 
            font-size: 14px;
            transition: color 0.3s ease;
        }
        .info-text a:hover { color: var(--gold); }
        
        .social-links-contact { 
            display: flex; 
            gap: 15px; 
            margin-top: 35px; 
            position: relative;
            z-index: 1;
        }
        .social-links-contact a { 
            width: 45px; 
            height: 45px; 
            background: rgba(255,255,255,0.12); 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            color: white; 
            font-size: 20px; 
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-decoration: none;
        }
        .social-links-contact a:hover { 
            background: var(--gold); 
            transform: translateY(-8px) rotate(360deg) scale(1.1);
            color: var(--dark);
        }
        
        /* Contact Form Side */
        .contact-form { 
            padding: 50px 40px; 
            background: white; 
            position: relative;
        }
        .contact-form h2 { 
            font-size: 28px; 
            color: var(--deep-pink); 
            margin-bottom: 8px; 
            font-family: 'Playfair Display', serif; 
        }
        .contact-form > p { 
            color: var(--gray); 
            margin-bottom: 25px; 
            font-size: 14px;
        }
        .form-group { margin-bottom: 20px; }
        .form-group label { 
            display: block; 
            margin-bottom: 8px; 
            font-weight: 600; 
            color: var(--dark); 
            font-size: 14px;
        }
        .form-group label .required { color: var(--deep-pink); margin-left: 2px; }
        .form-group input, .form-group select, .form-group textarea { 
            width: 100%; 
            padding: 12px 15px; 
            border: 2px solid #e8e8e8; 
            border-radius: 12px; 
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            background: #fafafa;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { 
            outline: none; 
            border-color: var(--deep-pink); 
            box-shadow: 0 0 0 3px rgba(194,24,91,0.1);
            background: white;
            transform: scale(1.01);
        }
        .form-group input:hover, .form-group select:hover, .form-group textarea:hover {
            border-color: var(--deep-pink);
        }
        .form-group select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23666' stroke-width='2' fill='none'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 15px center; }
        
        .submit-btn { 
            width: 100%; 
            padding: 14px; 
            background: linear-gradient(135deg, var(--deep-pink) 0%, #8E1A4F 100%); 
            color: white; 
            border: none; 
            border-radius: 50px; 
            font-size: 16px; 
            font-weight: 600; 
            cursor: pointer; 
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            position: relative;
            overflow: hidden;
        }
        .submit-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        .submit-btn:hover::before { width: 300px; height: 300px; }
        .submit-btn:hover { 
            background: linear-gradient(135deg, var(--gold) 0%, var(--deep-pink) 100%); 
            transform: translateY(-5px) scale(1.02); 
            box-shadow: 0 10px 35px rgba(194,24,91,0.4);
            color: var(--dark);
        }
        .submit-btn:active { transform: scale(0.95); }
        .submit-btn i { transition: transform 0.5s ease; }
        .submit-btn:hover i { transform: translateX(5px); }
        
        .alert { 
            padding: 15px 20px; 
            border-radius: 12px; 
            margin-bottom: 20px; 
            display: flex; 
            align-items: center; 
            gap: 10px;
            animation: slideIn 0.5s ease;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .alert-success { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .alert-success i { color: #28a745; font-size: 20px; }
        .alert-error { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }
        .alert-error i { color: #dc3545; font-size: 20px; }
        
        /* Admin Link */
        .admin-link { 
            position: fixed; 
            bottom: 20px; 
            left: 20px; 
            background: linear-gradient(135deg, #C2185B, #8E1A4F);
            color: white; 
            padding: 10px 20px; 
            border-radius: 30px; 
            font-size: 13px; 
            text-decoration: none; 
            z-index: 999;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(194,24,91,0.4);
            animation: pulseGlow 2s infinite;
        }
        @keyframes pulseGlow {
            0%, 100% { box-shadow: 0 4px 15px rgba(194,24,91,0.4); }
            50% { box-shadow: 0 4px 30px rgba(194,24,91,0.7); transform: scale(1.02); }
        }
        .admin-link:hover { 
            background: var(--gold); 
            transform: translateY(-5px) scale(1.05);
            color: var(--dark);
            box-shadow: 0 8px 30px rgba(0,0,0,0.3);
        }
        .admin-link i { transition: transform 0.5s; }
        .admin-link:hover i { transform: rotate(360deg); }
        
        /* Footer */
        .footer { 
            background: #1a1a2e; 
            color: #999; 
            text-align: center; 
            padding: 50px 20px 30px; 
            margin-top: 50px; 
        }
        .footer a { color: var(--gold); text-decoration: none; transition: all 0.3s; }
        .footer a:hover { color: white; transform: translateX(3px); }
        .footer-grid { 
            max-width: 1200px; 
            margin: 0 auto; 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 40px; 
            text-align: left; 
            margin-bottom: 40px; 
        }
        .footer-col h4 { 
            color: var(--gold); 
            margin-bottom: 20px; 
            font-family: 'Playfair Display', serif; 
            position: relative;
            display: inline-block;
        }
        .footer-col h4::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 30px;
            height: 2px;
            background: var(--gold);
            transition: width 0.3s;
        }
        .footer-col:hover h4::after { width: 60px; }
        .footer-col ul { list-style: none; }
        .footer-col li { margin-bottom: 8px; transition: transform 0.3s; }
        .footer-col li:hover { transform: translateX(5px); }
        .footer-col li i { width: 20px; color: var(--gold); }
        .social-links { 
            display: flex; 
            gap: 15px; 
            margin-top: 20px; 
        }
        .social-links a { 
            width: 40px; 
            height: 40px; 
            background: rgba(255,255,255,0.1); 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .social-links a:hover { 
            background: var(--gold); 
            transform: translateY(-5px) rotate(360deg) scale(1.1);
        }
        .copyright { border-top: 1px solid #333; padding-top: 30px; }
        .powered { margin-top: 15px; font-size: 12px; opacity: 0.7; }
        
        /* Back to Top */
        .back-to-top { 
            position: fixed; 
            bottom: 30px; 
            right: 30px; 
            width: 50px; 
            height: 50px; 
            background: var(--deep-pink); 
            color: white; 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            cursor: pointer; 
            opacity: 0; 
            visibility: hidden; 
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
            z-index: 999; 
            border: none; 
            font-size: 20px; 
            box-shadow: 0 4px 15px rgba(194,24,91,0.3);
        }
        .back-to-top.show { 
            opacity: 1; 
            visibility: visible; 
            animation: bounceIn 0.5s ease;
        }
        @keyframes bounceIn {
            0% { opacity: 0; transform: scale(0.5); }
            60% { opacity: 1; transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        .back-to-top:hover { 
            background: var(--gold); 
            transform: translateY(-5px) scale(1.1);
            color: var(--dark);
        }
        
        .whatsapp-btn { 
            position: fixed; 
            bottom: 100px; 
            right: 20px; 
            background: #25D366; 
            color: white; 
            width: 55px; 
            height: 55px; 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 28px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.2); 
            z-index: 999; 
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
            text-decoration: none;
            animation: whatsappPulse 2s infinite;
        }
        @keyframes whatsappPulse {
            0%, 100% { box-shadow: 0 4px 15px rgba(37,211,102,0.3); }
            50% { box-shadow: 0 4px 30px rgba(37,211,102,0.6); transform: scale(1.05); }
        }
        .whatsapp-btn:hover { 
            transform: scale(1.15) rotate(10deg);
            box-shadow: 0 8px 30px rgba(37,211,102,0.5);
        }
        
        /* Mobile Responsive */
        @media (max-width: 992px) {
            .contact-wrapper { grid-template-columns: 1fr; }
            .contact-header h1 { font-size: 40px; }
            .contact-info, .contact-form { padding: 40px 30px; }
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
            
            .contact-section { padding: 110px 15px 60px; }
            .contact-header h1 { font-size: 32px; }
            .contact-header p { font-size: 15px; }
            .contact-wrapper { border-radius: 20px; gap: 0; }
            .contact-info, .contact-form { padding: 30px 20px; }
            .contact-info h2, .contact-form h2 { font-size: 24px; }
            .info-item { gap: 12px; margin-bottom: 18px; }
            .info-icon { width: 42px; height: 42px; font-size: 16px; }
            .social-links-contact { gap: 10px; }
            .social-links-contact a { width: 40px; height: 40px; font-size: 17px; }
            
            .admin-link { 
                bottom: 80px; 
                left: 15px; 
                font-size: 11px; 
                padding: 8px 15px; 
            }
            
            .footer-grid { text-align: center; grid-template-columns: 1fr; gap: 30px; }
            .social-links { justify-content: center; }
            .footer-col h4::after { left: 50%; transform: translateX(-50%); }
            .footer-col li:hover { transform: translateX(0); }
        }
        
        @media (max-width: 480px) {
            .contact-section { padding: 100px 12px 40px; }
            .contact-header h1 { font-size: 26px; }
            .contact-header p { font-size: 13px; }
            .contact-info, .contact-form { padding: 25px 16px; }
            .contact-info h2, .contact-form h2 { font-size: 20px; }
            .info-item { gap: 10px; margin-bottom: 14px; }
            .info-icon { width: 36px; height: 36px; font-size: 14px; }
            .info-text h4 { font-size: 13px; }
            .info-text p, .info-text a { font-size: 12px; }
            .form-group input, .form-group select, .form-group textarea { padding: 10px 12px; font-size: 13px; }
            .submit-btn { font-size: 14px; padding: 12px; }
            .social-links-contact a { width: 36px; height: 36px; font-size: 15px; }
            .back-to-top { width: 40px; height: 40px; font-size: 16px; bottom: 20px; right: 20px; }
            .whatsapp-btn { width: 45px; height: 45px; font-size: 22px; bottom: 80px; right: 15px; }
            .admin-link { bottom: 70px; left: 12px; font-size: 10px; padding: 6px 12px; }
        }
    </style>
</head>
<body>

    <!-- Preloader -->
    <div class="preloader" id="preloader">
        <div class="loader">
            <div class="heart">💛</div>
            <p style="color: var(--deep-pink); font-weight: 600;">Golden SHE</p>
            <p style="font-size: 12px; color: var(--gray);">Empowering Her Every Cycle...</p>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <div class="logo">
                <h1>Golden SHE</h1>
                <p>Because SHE is Strong & Secure</p>
            </div>
            <button class="menu-toggle" id="mobileMenuToggle">☰</button>
            <ul class="nav-links" id="navLinks">
                <li><a href="index.html">Home</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="products.html">Products</a></li>
                <li><a href="impact.html">Impact</a></li>
                <li><a href="distributors.php">Partners</a></li>
                <li><a href="blog.php">Blog</a></li>
                <li><a href="contact.php" class="active">Contact</a></li>
                <li><a href="investors.html" class="btn-primary">Invest</a></li>
            </ul>
        </div>
    </nav>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="contact-header" data-aos="fade-up">
            <h1>📞 Get In Touch</h1>
            <p>We'd love to hear from you. Send us a message and we'll respond within 24 hours.</p>
        </div>
        
        <div class="contact-wrapper" data-aos="fade-up" data-aos-delay="100">
            <!-- Contact Info Side -->
            <div class="contact-info" data-aos="fade-right" data-aos-delay="200">
                <h2>💛 Connect With Us</h2>
                <p>Have questions? Reach out through any of these channels.</p>
                
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="info-text">
                        <h4>Visit Us</h4>
                        <p>Maseru, Lesotho</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-phone"></i></div>
                    <div class="info-text">
                        <h4>Call Us</h4>
                        <p><a href="tel:+26662790939">+266 6279 0939</a></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-envelope"></i></div>
                    <div class="info-text">
                        <h4>Email Us</h4>
                        <p><a href="mailto:sales@goldenshe.co.ls">sales@goldenshe.co.ls</a></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-clock"></i></div>
                    <div class="info-text">
                        <h4>Business Hours</h4>
                        <p>Monday - Friday: 9:00 AM - 5:00 PM</p>
                    </div>
                </div>
                
                <div class="social-links-contact">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            
            <!-- Contact Form Side -->
            <div class="contact-form" data-aos="fade-left" data-aos-delay="200">
                <h2>📋 Send Us a Message</h2>
                <p>Fill out the form below and we'll get back to you soon.</p>
                
                <?php if ($success_message): ?>
                    <div class="alert alert-success" data-aos="fade-down">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo $success_message; ?></span>
                    </div>
                <?php endif; ?>
                
                <?php if ($error_message): ?>
                    <div class="alert alert-error" data-aos="fade-down">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?php echo $error_message; ?></span>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-group" data-aos="fade-right" data-aos-delay="100">
                        <label>Your Full Name <span class="required">*</span></label>
                        <input type="text" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" placeholder="Enter your full name" required>
                    </div>
                    
                    <div class="form-group" data-aos="fade-left" data-aos-delay="150">
                        <label>Email Address <span class="required">*</span></label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" placeholder="you@example.com" required>
                    </div>
                    
                    <div class="form-group" data-aos="fade-right" data-aos-delay="200">
                        <label>Phone Number</label>
                        <input type="tel" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" placeholder="+266 1234 5678">
                    </div>
                    
                    <div class="form-group" data-aos="fade-left" data-aos-delay="250">
                        <label>Subject <span class="required">*</span></label>
                        <select name="subject" required>
                            <option value="">-- Select an option --</option>
                            <option value="Product Inquiry" <?php echo (($_POST['subject'] ?? '') == 'Product Inquiry') ? 'selected' : ''; ?>>Product Inquiry</option>
                            <option value="Wholesale / Bulk Order" <?php echo (($_POST['subject'] ?? '') == 'Wholesale / Bulk Order') ? 'selected' : ''; ?>>Wholesale / Bulk Order</option>
                            <option value="Partnership Opportunity" <?php echo (($_POST['subject'] ?? '') == 'Partnership Opportunity') ? 'selected' : ''; ?>>Partnership Opportunity</option>
                            <option value="Investment Inquiry" <?php echo (($_POST['subject'] ?? '') == 'Investment Inquiry') ? 'selected' : ''; ?>>Investment Inquiry</option>
                            <option value="General Question" <?php echo (($_POST['subject'] ?? '') == 'General Question') ? 'selected' : ''; ?>>General Question</option>
                        </select>
                    </div>
                    
                    <div class="form-group" data-aos="fade-up" data-aos-delay="300">
                        <label>Your Message <span class="required">*</span></label>
                        <textarea name="message" rows="6" placeholder="Write your message here..." required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                    </div>
                    
                    <button type="submit" class="submit-btn" data-aos="zoom-in" data-aos-delay="400">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-grid">
            <div class="footer-col" data-aos="fade-up" data-aos-delay="100">
                <h4>Golden SHE</h4>
                <p>Because SHE is Strong & Secure</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="footer-col" data-aos="fade-up" data-aos-delay="200">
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
            <div class="footer-col" data-aos="fade-up" data-aos-delay="300">
                <h4>Get Involved</h4>
                <ul>
                    <li><a href="distributors.php">Become a Partner</a></li>
                    <li><a href="distributors.php">Become a Distributor</a></li>
                    <li><a href="investors.html">Invest in Impact</a></li>
                </ul>
            </div>
            <div class="footer-col" data-aos="fade-up" data-aos-delay="400">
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

    <!-- Admin Link -->
    <a href="admin-submissions.php" class="admin-link" target="_blank">
        <i class="fas fa-user-shield"></i> Admin Panel
    </a>

    <!-- Back to Top Button -->
    <button class="back-to-top" id="backToTop"><i class="fas fa-arrow-up"></i></button>

    <!-- WhatsApp Button -->
    <a href="https://wa.me/26662790939?text=Hello%20Golden%20SHE%2C%20I%20have%20a%20question" target="_blank" class="whatsapp-btn"><i class="fab fa-whatsapp"></i></a>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({ 
            duration: 800, 
            once: false, 
            offset: 100,
            easing: 'ease-in-out',
            mirror: true
        });
        
        // Preloader
        window.addEventListener('load', function() {
            setTimeout(function() {
                document.getElementById('preloader').classList.add('hide');
            }, 800);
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
        
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
            
            // Back to top button
            const backBtn = document.getElementById('backToTop');
            if (window.scrollY > 300) {
                backBtn.classList.add('show');
            } else {
                backBtn.classList.remove('show');
            }
        });
        
        // Back to top click
        document.getElementById('backToTop').addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    </script>
</body>
</html>