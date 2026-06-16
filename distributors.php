<?php
// distributors.php - Partners page with admin link (ALWAYS VISIBLE)
session_start();

// ALWAYS show admin link (remove this line when done testing)
$is_admin = true;

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $org_name = trim($_POST['org_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $partner_type = trim($_POST['partner_type'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    $errors = [];
    
    if (empty($full_name)) $errors[] = 'Full name is required';
    if (empty($org_name)) $errors[] = 'Organization name is required';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
    if (empty($phone)) $errors[] = 'Phone number is required';
    if (empty($partner_type)) $errors[] = 'Partner type is required';
    if (empty($location)) $errors[] = 'Location is required';
    
    if (empty($errors)) {
        $submissions_dir = __DIR__ . '/partners-submissions';
        if (!file_exists($submissions_dir)) {
            mkdir($submissions_dir, 0777, true);
        }
        
        $timestamp = date('Y-m-d_H-i-s');
        $filename = $submissions_dir . '/' . $timestamp . '_' . preg_replace('/[^a-z0-9]/i', '_', $org_name) . '.txt';
        
        $file_content = "========================================\n";
        $file_content .= "NEW PARTNER APPLICATION\n";
        $file_content .= "========================================\n\n";
        $file_content .= "Date: " . date('Y-m-d H:i:s') . "\n";
        $file_content .= "IP: " . $_SERVER['REMOTE_ADDR'] . "\n\n";
        $file_content .= "Full Name: $full_name\n";
        $file_content .= "Organization: $org_name\n";
        $file_content .= "Email: $email\n";
        $file_content .= "Phone: $phone\n";
        $file_content .= "Partner Type: $partner_type\n";
        $file_content .= "Location: $location\n\n";
        $file_content .= "Message:\n$message\n\n";
        $file_content .= "========================================\n";
        
        if (file_put_contents($filename, $file_content)) {
            $success_message = "✅ Thank you, $full_name! Your partner application has been submitted successfully. We'll contact you within 24 hours.";
        } else {
            $error_message = "❌ Failed to save application. Please try again.";
        }
    } else {
        $error_message = "❌ " . implode('<br>❌ ', $errors);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Golden SHE - Partners & Distributors</title>
    <meta name="description" content="Join Golden SHE as a partner or distributor. Help us empower women and girls across Lesotho.">
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; color: #2D2D2D; line-height: 1.6; overflow-x: hidden; }
        :root { --deep-pink: #C2185B; --light-pink: #F8BBD0; --soft-pink: #FCE4EC; --gold: #D4AF37; --dark: #2D2D2D; --gray: #666666; }
        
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
            transition: opacity 0.5s;
        }
        .preloader.hide { opacity: 0; visibility: hidden; }
        .loader .heart { font-size: 60px; animation: heartbeat 1.5s infinite; }
        @keyframes heartbeat { 0%,100% { transform: scale(1); } 50% { transform: scale(1.3); } }

        /* Navigation */
        .navbar { background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); box-shadow: 0 2px 20px rgba(0,0,0,0.05); position: fixed; width: 100%; top: 0; z-index: 1000; transition: all 0.3s; }
        .navbar.scrolled { background: white; box-shadow: 0 5px 30px rgba(0,0,0,0.1); }
        .nav-container { max-width: 1200px; margin: 0 auto; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
        .logo h1 { color: var(--deep-pink); font-size: 24px; font-family: 'Playfair Display', serif; transition: transform 0.3s; }
        .logo:hover h1 { transform: scale(1.05); }
        .logo p { font-size: 10px; color: var(--gold); font-style: italic; letter-spacing: 1px; }
        .nav-links { display: flex; list-style: none; gap: 25px; align-items: center; }
        .nav-links a { text-decoration: none; color: var(--dark); font-weight: 500; transition: all 0.3s; position: relative; }
        .nav-links a::after { content: ''; position: absolute; bottom: -5px; left: 0; width: 0; height: 2px; background: var(--deep-pink); transition: width 0.3s; }
        .nav-links a:hover::after, .nav-links a.active::after { width: 100%; }
        .nav-links a:hover { color: var(--deep-pink); transform: translateY(-2px); }
        .btn-primary { background: var(--deep-pink); color: white; padding: 8px 22px; border-radius: 30px; transition: all 0.3s; }
        .btn-primary:hover { background: var(--gold); transform: translateY(-3px) scale(1.05); color: var(--dark); box-shadow: 0 8px 25px rgba(194,24,91,0.3); }
        .btn-primary::after { display: none; }
        
        /* Mobile Menu */
        .menu-toggle { display: none; font-size: 28px; cursor: pointer; background: none; border: none; color: var(--deep-pink); padding: 8px 12px; transition: color 0.3s; z-index: 1001; line-height: 1; }
        .menu-toggle:hover { color: var(--gold); transform: rotate(90deg); }
        
        /* Admin Link - Animated */
        .admin-link { 
            position: fixed; 
            bottom: 20px; 
            left: 20px; 
            background: linear-gradient(135deg, #C2185B, #8E1A4F);
            color: white; 
            padding: 12px 22px; 
            border-radius: 30px; 
            font-size: 14px; 
            text-decoration: none; 
            z-index: 999;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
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
        
        /* Page Header - Enhanced */
        .page-header { 
            background: linear-gradient(135deg, var(--soft-pink) 0%, var(--light-pink) 100%); 
            padding: 140px 20px 80px; 
            text-align: center; 
            position: relative; 
            overflow: hidden; 
        }
        .page-header::before { content: '🤝'; position: absolute; font-size: 250px; opacity: 0.1; bottom: -80px; right: -80px; animation: float 6s infinite; }
        .page-header::after { content: '💛'; position: absolute; font-size: 180px; opacity: 0.08; top: -60px; left: -60px; animation: float 8s infinite reverse; }
        @keyframes float { 0%,100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-20px) rotate(5deg); } }
        .page-header h1 { 
            font-size: 48px; 
            color: var(--deep-pink); 
            font-family: 'Playfair Display', serif; 
            margin-bottom: 15px; 
            animation: fadeInDown 1s ease;
        }
        .page-header p { 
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
        
        .section { padding: 80px 20px; max-width: 1200px; margin: 0 auto; }
        .section-pink { background: linear-gradient(135deg, var(--soft-pink) 0%, var(--light-pink) 100%); border-radius: 40px; margin: 20px auto; transition: transform 0.5s; }
        .section-pink:hover { transform: scale(1.01); }
        .section-title { 
            text-align: center; 
            font-size: 42px; 
            color: var(--deep-pink); 
            font-family: 'Playfair Display', serif; 
            margin-bottom: 15px; 
            position: relative;
        }
        .section-title::after { 
            content: ''; 
            display: block; 
            width: 80px; 
            height: 3px; 
            background: linear-gradient(90deg, var(--deep-pink), var(--gold)); 
            margin: 15px auto 0; 
            border-radius: 2px;
            animation: expandWidth 2s infinite;
        }
        @keyframes expandWidth {
            0%, 100% { width: 80px; }
            50% { width: 120px; }
        }
        
        /* Partner Cards - Enhanced */
        .partner-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px; margin-top: 40px; }
        .partner-card { 
            background: white; 
            padding: 40px 30px; 
            border-radius: 20px; 
            text-align: center; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.08); 
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
            border-bottom: 3px solid var(--gold);
            position: relative;
            overflow: hidden;
        }
        .partner-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(194,24,91,0.05), transparent);
            transition: left 0.6s;
        }
        .partner-card:hover::before { left: 100%; }
        .partner-card:hover { 
            transform: translateY(-15px) scale(1.02); 
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }
        .partner-icon { 
            font-size: 50px; 
            margin-bottom: 20px; 
            display: inline-block;
            transition: transform 0.5s ease;
        }
        .partner-card:hover .partner-icon { transform: scale(1.2) rotate(10deg); }
        .partner-card h3 { 
            color: var(--deep-pink); 
            font-size: 24px; 
            margin-bottom: 15px; 
            font-family: 'Playfair Display', serif; 
            transition: color 0.3s;
        }
        .partner-card:hover h3 { color: var(--gold); }
        .partner-card p { color: var(--gray); }
        
        /* Benefits Cards - Enhanced */
        .benefits-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin-top: 40px; }
        .benefit-card { 
            background: white; 
            padding: 30px; 
            border-radius: 20px; 
            text-align: center; 
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
            border-left: 3px solid var(--gold);
            position: relative;
            overflow: hidden;
        }
        .benefit-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--deep-pink), var(--gold));
            transition: width 0.6s ease;
        }
        .benefit-card:hover::after { width: 100%; }
        .benefit-card:hover { 
            transform: translateY(-10px) scale(1.02); 
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .benefit-icon { 
            font-size: 45px; 
            margin-bottom: 15px; 
            display: inline-block;
            transition: transform 0.5s ease;
        }
        .benefit-card:hover .benefit-icon { transform: scale(1.2) rotate(5deg); }
        .benefit-card h4 { 
            color: var(--deep-pink); 
            font-size: 20px; 
            margin-bottom: 10px; 
            transition: color 0.3s;
        }
        .benefit-card:hover h4 { color: var(--gold); }
        .benefit-card p { color: var(--gray); }
        
        /* Steps Section - Enhanced */
        .steps-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; margin-top: 40px; }
        .step-card { 
            background: white; 
            padding: 30px; 
            border-radius: 20px; 
            text-align: center; 
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
            position: relative;
        }
        .step-card:hover { 
            transform: translateY(-10px) scale(1.03); 
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .step-number { 
            background: linear-gradient(135deg, var(--deep-pink), #8E1A4F); 
            color: white; 
            width: 50px; 
            height: 50px; 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            margin: 0 auto 15px; 
            font-weight: bold; 
            font-size: 22px; 
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .step-card:hover .step-number { 
            transform: scale(1.2) rotate(360deg); 
            background: var(--gold); 
            color: var(--dark);
        }
        .step-card h4 { 
            color: var(--deep-pink); 
            font-size: 18px; 
            margin-bottom: 10px; 
            transition: color 0.3s;
        }
        .step-card:hover h4 { color: var(--gold); }
        .step-card p { color: var(--gray); }
        
        /* Form Container - Enhanced */
        .form-container { 
            background: white; 
            border-radius: 30px; 
            padding: 50px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.1); 
            margin-top: 40px;
            border: 1px solid rgba(194,24,91,0.1);
            transition: all 0.5s ease;
            position: relative;
            overflow: hidden;
        }
        .form-container::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, var(--deep-pink), var(--gold), var(--deep-pink));
            border-radius: 32px;
            z-index: -1;
            opacity: 0;
            transition: opacity 0.5s;
        }
        .form-container:hover::before { opacity: 0.3; }
        .form-container:hover { transform: translateY(-5px); }
        .form-container h2 { 
            text-align: center; 
            color: var(--deep-pink); 
            margin-bottom: 30px; 
            font-family: 'Playfair Display', serif; 
            font-size: 32px; 
        }
        .form-container h2::after { 
            content: ''; 
            display: block; 
            width: 60px; 
            height: 3px; 
            background: linear-gradient(90deg, var(--deep-pink), var(--gold)); 
            margin: 10px auto 0; 
            border-radius: 2px;
            animation: expandWidth 2s infinite;
        }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { 
            display: block; 
            margin-bottom: 8px; 
            font-weight: 600; 
            color: var(--dark); 
            font-size: 14px; 
            transition: color 0.3s;
        }
        .form-group label .required { color: var(--deep-pink); margin-left: 2px; }
        .form-group input, .form-group select, .form-group textarea { 
            width: 100%; 
            padding: 12px 15px; 
            border: 2px solid #e8e8e8; 
            border-radius: 12px; 
            font-size: 14px; 
            transition: all 0.3s ease; 
            font-family: 'Poppins', sans-serif;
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
        .submit-btn i { 
            font-size: 18px; 
            transition: transform 0.5s;
        }
        .submit-btn:hover i { transform: translateX(5px); }
        
        /* Success Alert - Enhanced with celebration */
        .alert { 
            padding: 15px 20px; 
            border-radius: 12px; 
            margin-bottom: 20px; 
            display: flex; 
            align-items: center; 
            gap: 10px;
            animation: slideIn 0.5s ease;
        }
        .alert-success { 
            background: #d4edda; 
            color: #155724; 
            border-left: 4px solid #28a745;
            animation: successPop 0.6s ease;
        }
        .alert-success i { color: #28a745; font-size: 24px; }
        .alert-error { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }
        .alert-error i { color: #dc3545; font-size: 20px; }
        
        @keyframes successPop {
            0% { transform: scale(0.8); opacity: 0; }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); opacity: 1; }
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Footer - Enhanced */
        .footer { background: #1a1a2e; color: #999; text-align: center; padding: 50px 20px 30px; margin-top: 50px; }
        .footer a { color: var(--gold); text-decoration: none; transition: all 0.3s; }
        .footer a:hover { color: white; transform: translateX(3px); }
        .footer-grid { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 40px; text-align: left; margin-bottom: 40px; }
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
        .social-links { display: flex; gap: 15px; margin-top: 20px; }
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
        
        /* Back to Top - Enhanced */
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
            .page-header h1 { font-size: 38px; }
            .section-title { font-size: 34px; }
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
            .nav-links a { display: block; padding: 12px 0; font-size: 15px; }
            .btn-primary { display: inline-block; width: auto; }
            
            .page-header { padding: 120px 20px 60px; }
            .page-header h1 { font-size: 32px; }
            .page-header p { font-size: 15px; }
            .section { padding: 50px 15px; }
            .section-title { font-size: 28px; }
            .section-pink { border-radius: 25px; margin: 15px auto; }
            
            .form-container { padding: 30px 20px; }
            .form-row { grid-template-columns: 1fr; gap: 0; }
            .form-group { margin-bottom: 15px; }
            .form-group input, .form-group select, .form-group textarea { padding: 10px 12px; font-size: 13px; }
            .submit-btn { font-size: 14px; padding: 12px; }
            
            .partner-grid { gap: 25px; }
            .partner-card { padding: 30px 20px; }
            .benefits-grid { gap: 20px; }
            .steps-grid { gap: 20px; }
            .step-card { padding: 25px 20px; }
            
            .footer-grid { text-align: center; grid-template-columns: 1fr; gap: 30px; }
            .social-links { justify-content: center; }
            .footer-col h4::after { left: 50%; transform: translateX(-50%); }
            .footer-col li:hover { transform: translateX(0); }
            
            .admin-link { 
                bottom: 80px; 
                left: 20px; 
                font-size: 12px; 
                padding: 10px 16px; 
            }
            .back-to-top { width: 42px; height: 42px; font-size: 17px; }
            .whatsapp-btn { width: 48px; height: 48px; font-size: 24px; bottom: 80px; }
        }
        
        @media (max-width: 480px) {
            .page-header { padding: 100px 15px 40px; }
            .page-header h1 { font-size: 26px; }
            .page-header p { font-size: 13px; }
            .section-title { font-size: 22px; }
            .section { padding: 35px 12px; }
            
            .form-container { padding: 20px 15px; border-radius: 20px; }
            .form-container h2 { font-size: 22px; }
            .form-group input, .form-group select, .form-group textarea { font-size: 12px; padding: 8px 10px; }
            .submit-btn { font-size: 13px; padding: 10px; }
            
            .partner-card { padding: 25px 15px; }
            .partner-card h3 { font-size: 20px; }
            .partner-icon { font-size: 40px; }
            .benefit-card { padding: 20px 15px; }
            .benefit-icon { font-size: 35px; }
            .step-card { padding: 20px 15px; }
            .step-number { width: 40px; height: 40px; font-size: 18px; }
            
            .admin-link { 
                bottom: 70px; 
                left: 12px; 
                font-size: 10px; 
                padding: 8px 12px; 
                gap: 6px;
            }
            .back-to-top { width: 36px; height: 36px; font-size: 14px; bottom: 20px; right: 15px; }
            .whatsapp-btn { width: 42px; height: 42px; font-size: 20px; bottom: 70px; right: 12px; }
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

    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <div class="logo"><h1>Golden SHE</h1><p>Because SHE is Strong & Secure</p></div>
            <button class="menu-toggle" id="mobileMenuToggle">☰</button>
            <ul class="nav-links" id="navLinks">
                <li><a href="index.html">Home</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="products.html">Products</a></li>
                <li><a href="impact.html">Impact</a></li>
                <li><a href="distributors.php" class="active">Partners</a></li>
                <li><a href="blog.php">Blog</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="investors.html" class="btn-primary">Invest</a></li>
            </ul>
        </div>
    </nav>

    <!-- Admin Link - ALWAYS VISIBLE with animation -->
    <a href="admin-partners.php" class="admin-link" target="_blank">
        <i class="fas fa-user-shield"></i> 🔐 Admin Panel
    </a>

    <section class="page-header">
        <h1 data-aos="fade-down" data-aos-duration="1000">Become a Partner or Distributor</h1>
        <p data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">Join us in empowering women and girls across Lesotho.</p>
    </section>

    <!-- Benefits Section -->
    <section class="section" data-aos="fade-up" data-aos-duration="800">
        <h2 class="section-title" data-aos="fade-up">Benefits of Partnering</h2>
        <div class="benefits-grid">
            <div class="benefit-card" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="100">
                <div class="benefit-icon">💰</div>
                <h4>Competitive Pricing</h4>
                <p>Attractive wholesale rates for bulk orders</p>
            </div>
            <div class="benefit-card" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="200">
                <div class="benefit-icon">📢</div>
                <h4>Marketing Support</h4>
                <p>Co-branded materials and promotional resources</p>
            </div>
            <div class="benefit-card" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="300">
                <div class="benefit-icon">⭐</div>
                <h4>Brand Recognition</h4>
                <p>Trusted impact-driven brand with loyal customers</p>
            </div>
            <div class="benefit-card" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="400">
                <div class="benefit-icon">💛</div>
                <h4>Community Impact</h4>
                <p>Help provide menstrual products to those in need</p>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="section section-pink" data-aos="fade-up" data-aos-duration="800">
        <h2 class="section-title" data-aos="fade-up">How It Works</h2>
        <div class="steps-grid">
            <div class="step-card" data-aos="fade-right" data-aos-duration="600" data-aos-delay="100">
                <div class="step-number">1</div>
                <h4>Apply</h4>
                <p>Fill out the application form below</p>
            </div>
            <div class="step-card" data-aos="fade-up" data-aos-duration="600" data-aos-delay="200">
                <div class="step-number">2</div>
                <h4>Review</h4>
                <p>Our team reviews your application</p>
            </div>
            <div class="step-card" data-aos="fade-down" data-aos-duration="600" data-aos-delay="300">
                <div class="step-number">3</div>
                <h4>Connect</h4>
                <p>We discuss terms and partnership details</p>
            </div>
            <div class="step-card" data-aos="fade-left" data-aos-duration="600" data-aos-delay="400">
                <div class="step-number">4</div>
                <h4>Launch</h4>
                <p>Start distributing products and making impact!</p>
            </div>
        </div>
    </section>

    <!-- Partnership Opportunities -->
    <section class="section" data-aos="fade-up" data-aos-duration="800">
        <h2 class="section-title" data-aos="fade-up">Partnership Opportunities</h2>
        <div class="partner-grid">
            <div class="partner-card" data-aos="flip-left" data-aos-duration="600" data-aos-delay="100">
                <div class="partner-icon">🏪</div>
                <h3>Retail Partners</h3>
                <p>Stock Golden SHE products in your store and provide affordable menstrual health options to your community.</p>
            </div>
            <div class="partner-card" data-aos="flip-left" data-aos-duration="600" data-aos-delay="200">
                <div class="partner-icon">📚</div>
                <h3>School Partners</h3>
                <p>Partner with us to provide menstrual health education and products to girls in schools.</p>
            </div>
            <div class="partner-card" data-aos="flip-left" data-aos-duration="600" data-aos-delay="300">
                <div class="partner-icon">🤝</div>
                <h3>NGO Partners</h3>
                <p>Collaborate on community outreach, distribution, and impact programs.</p>
            </div>
            <div class="partner-card" data-aos="flip-left" data-aos-duration="600" data-aos-delay="400">
                <div class="partner-icon">🚚</div>
                <h3>Distributors</h3>
                <p>Become an authorized distributor and help us reach more communities across Lesotho.</p>
            </div>
            <div class="partner-card" data-aos="flip-left" data-aos-duration="600" data-aos-delay="500">
                <div class="partner-icon">⚕️</div>
                <h3>Clinic Partners</h3>
                <p>Provide patients with access to quality menstrual products and health information.</p>
            </div>
            <div class="partner-card" data-aos="flip-left" data-aos-duration="600" data-aos-delay="600">
                <div class="partner-icon">💼</div>
                <h3>Corporate Partners</h3>
                <p>Sponsor our programs and support menstrual health initiatives in your community.</p>
            </div>
        </div>
    </section>

    <!-- Application Form -->
    <section class="section" data-aos="fade-up" data-aos-duration="800">
        <div class="form-container" data-aos="zoom-in" data-aos-duration="800">
            <h2 data-aos="fade-up">📋 Partner Application Form</h2>
            
            <?php if ($success_message): ?>
                <div class="alert alert-success" data-aos="fade-down" data-aos-duration="500">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo $success_message; ?></span>
                </div>
            <?php endif; ?>
            
            <?php if ($error_message): ?>
                <div class="alert alert-error" data-aos="fade-down" data-aos-duration="500">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo $error_message; ?></span>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-row">
                    <div class="form-group" data-aos="fade-right" data-aos-duration="500" data-aos-delay="100">
                        <label>Full Name <span class="required">*</span></label>
                        <input type="text" name="full_name" value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>" placeholder="Enter your full name" required>
                    </div>
                    
                    <div class="form-group" data-aos="fade-left" data-aos-duration="500" data-aos-delay="150">
                        <label>Organization Name <span class="required">*</span></label>
                        <input type="text" name="org_name" value="<?php echo htmlspecialchars($_POST['org_name'] ?? ''); ?>" placeholder="Enter your organization name" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group" data-aos="fade-right" data-aos-duration="500" data-aos-delay="200">
                        <label>Email Address <span class="required">*</span></label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" placeholder="you@example.com" required>
                    </div>
                    
                    <div class="form-group" data-aos="fade-left" data-aos-duration="500" data-aos-delay="250">
                        <label>Phone Number <span class="required">*</span></label>
                        <input type="tel" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" placeholder="+266 1234 5678" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group" data-aos="fade-right" data-aos-duration="500" data-aos-delay="300">
                        <label>Partner Type <span class="required">*</span></label>
                        <select name="partner_type" required>
                            <option value="">-- Select one --</option>
                            <option value="Retail Partner" <?php echo (($_POST['partner_type'] ?? '') == 'Retail Partner') ? 'selected' : ''; ?>>Retail Partner</option>
                            <option value="School Partner" <?php echo (($_POST['partner_type'] ?? '') == 'School Partner') ? 'selected' : ''; ?>>School Partner</option>
                            <option value="NGO Partner" <?php echo (($_POST['partner_type'] ?? '') == 'NGO Partner') ? 'selected' : ''; ?>>NGO Partner</option>
                            <option value="Distributor" <?php echo (($_POST['partner_type'] ?? '') == 'Distributor') ? 'selected' : ''; ?>>Distributor</option>
                            <option value="Clinic Partner" <?php echo (($_POST['partner_type'] ?? '') == 'Clinic Partner') ? 'selected' : ''; ?>>Clinic Partner</option>
                            <option value="Corporate Partner" <?php echo (($_POST['partner_type'] ?? '') == 'Corporate Partner') ? 'selected' : ''; ?>>Corporate Partner</option>
                        </select>
                    </div>
                    
                    <div class="form-group" data-aos="fade-left" data-aos-duration="500" data-aos-delay="350">
                        <label>Location <span class="required">*</span></label>
                        <input type="text" name="location" value="<?php echo htmlspecialchars($_POST['location'] ?? ''); ?>" placeholder="City, District, Country" required>
                    </div>
                </div>
                
                <div class="form-group" data-aos="fade-up" data-aos-duration="500" data-aos-delay="400">
                    <label>Tell us about your organization</label>
                    <textarea name="message" rows="5" placeholder="Please describe your organization, mission, and how you'd like to partner with Golden SHE"><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                </div>
                
                <button type="submit" class="submit-btn" data-aos="zoom-in" data-aos-duration="500" data-aos-delay="500">
                    <i class="fas fa-paper-plane"></i> Submit Application
                </button>
            </form>
        </div>
    </section>

    <footer class="footer">
        <div class="footer-grid">
            <div class="footer-col" data-aos="fade-up" data-aos-duration="500" data-aos-delay="100">
                <h4>Golden SHE</h4>
                <p>Because SHE is Strong & Secure</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="footer-col" data-aos="fade-up" data-aos-duration="500" data-aos-delay="200">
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
            <div class="footer-col" data-aos="fade-up" data-aos-duration="500" data-aos-delay="300">
                <h4>Get Involved</h4>
                <ul>
                    <li><a href="distributors.php">Become a Partner</a></li>
                    <li><a href="distributors.php">Become a Distributor</a></li>
                    <li><a href="investors.html">Invest in Impact</a></li>
                </ul>
            </div>
            <div class="footer-col" data-aos="fade-up" data-aos-duration="500" data-aos-delay="400">
                <h4>Contact</h4>
                <ul>
                    <li><i class="fas fa-map-marker-alt"></i> Maseru, Lesotho</li>
                    <li><i class="fas fa-phone"></i> +266 6279 0939</li>
                    <li><i class="fas fa-envelope"></i> <a href="mailto:sales@goldenshe.co.ls">sales@goldenshe.co.ls</a></li>
                </ul>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; 2026 Golden SHE (Pty) Ltd. All rights reserved.</p>
            <p>💛 Golden SHE is building confidence, protecting dignity, creating opportunity, supporting education, and empowering women and girls to thrive every day of every month. 💛</p>
            <p class="powered">Powered by TP Technologies</p>
        </div>
    </footer>

    <button class="back-to-top" id="backToTop"><i class="fas fa-arrow-up"></i></button>
    <a href="https://wa.me/26662790939?text=Hello%20Golden%20SHE" target="_blank" class="whatsapp-btn"><i class="fab fa-whatsapp"></i></a>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS with enhanced settings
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
                link.addEventListener('click', () => navLinks.classList.remove('active'));
            });
            
            document.addEventListener('click', function(event) {
                if (!navLinks.contains(event.target) && !menuToggle.contains(event.target)) {
                    navLinks.classList.remove('active');
                }
            });
        }
        
        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
            
            const backBtn = document.getElementById('backToTop');
            if (window.scrollY > 300) {
                backBtn.classList.add('show');
            } else {
                backBtn.classList.remove('show');
            }
        });
        
        // Back to top
        document.getElementById('backToTop').addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    </script>
</body>
</html>