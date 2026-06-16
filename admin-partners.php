<?php
// admin-partners.php - Real-time Partner Applications Dashboard
session_start();

$admin_password = 'GoldenSHE2026';

if (isset($_POST['password']) && $_POST['password'] === $admin_password) {
    $_SESSION['partner_admin'] = true;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin-partners.php');
    exit();
}

if (!isset($_SESSION['partner_admin'])) {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Admin Login - Partners</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { 
                font-family: 'Segoe UI', Arial, sans-serif; 
                background: linear-gradient(135deg, #C2185B 0%, #8E1A4F 100%); 
                display: flex; 
                justify-content: center; 
                align-items: center; 
                height: 100vh; 
                margin: 0;
            }
            .login-box { 
                background: white; 
                padding: 50px 40px; 
                border-radius: 30px; 
                text-align: center; 
                box-shadow: 0 25px 60px rgba(0,0,0,0.3);
                max-width: 400px;
                width: 90%;
                animation: fadeInUp 0.6s ease;
            }
            @keyframes fadeInUp {
                from { opacity: 0; transform: translateY(30px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .login-box h2 { 
                color: #C2185B; 
                margin-bottom: 10px;
                font-size: 28px;
            }
            .login-box p { 
                color: #666; 
                margin-bottom: 25px;
                font-size: 14px;
            }
            .login-box .lock-icon { 
                font-size: 60px; 
                margin-bottom: 15px; 
                display: block;
            }
            input { 
                padding: 14px 18px; 
                margin: 10px 0; 
                border: 2px solid #e0e0e0; 
                border-radius: 12px; 
                width: 100%;
                font-size: 16px;
                transition: all 0.3s;
            }
            input:focus {
                outline: none;
                border-color: #C2185B;
                box-shadow: 0 0 0 3px rgba(194,24,91,0.1);
            }
            button { 
                background: linear-gradient(135deg, #C2185B 0%, #8E1A4F 100%);
                color: white; 
                padding: 14px 30px; 
                border: none; 
                border-radius: 30px; 
                cursor: pointer;
                font-size: 16px;
                font-weight: 600;
                width: 100%;
                margin-top: 10px;
                transition: all 0.3s;
            }
            button:hover {
                transform: translateY(-3px);
                box-shadow: 0 8px 25px rgba(194,24,91,0.4);
            }
        </style>
    </head>
    <body>
        <div class="login-box">
            <span class="lock-icon">🔐</span>
            <h2>Admin Login</h2>
            <p>Enter your password to access partner applications</p>
            <form method="POST">
                <input type="password" name="password" placeholder="Enter password" required>
                <button type="submit">🔓 Login</button>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit();
}

$submissions_dir = __DIR__ . '/partners-submissions/';

// Get all files with their modification times
$files = glob($submissions_dir . '*.txt');
$files_data = [];
foreach ($files as $file) {
    $files_data[] = [
        'path' => $file,
        'name' => basename($file),
        'mtime' => filemtime($file)
    ];
}
// Sort by modification time (newest first)
usort($files_data, function($a, $b) {
    return $b['mtime'] - $a['mtime'];
});

if (isset($_GET['delete'])) {
    $file_to_delete = $submissions_dir . $_GET['delete'];
    if (file_exists($file_to_delete)) {
        unlink($file_to_delete);
        // Log the deletion
        error_log("Partner application deleted: " . $_GET['delete'] . " by " . $_SERVER['REMOTE_ADDR']);
    }
    header('Location: admin-partners.php');
    exit();
}

// Check for new files via AJAX
if (isset($_GET['check_new'])) {
    header('Content-Type: application/json');
    $current_files = glob($submissions_dir . '*.txt');
    $file_names = array_map('basename', $current_files);
    echo json_encode(['files' => $file_names, 'count' => count($file_names)]);
    exit();
}

// Get current file count
$current_count = count($files);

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
<html>
<head>
    <title>Partner Applications - Real-time Admin</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: #f0f2f5; 
            padding: 20px;
            min-height: 100vh;
        }
        .container { max-width: 1200px; margin: 0 auto; }
        
        /* Header */
        .header { 
            background: linear-gradient(135deg, #C2185B 0%, #8E1A4F 100%);
            color: white; 
            padding: 25px 30px; 
            border-radius: 20px; 
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 10px 30px rgba(194,24,91,0.3);
        }
        .header h1 { 
            font-size: 28px; 
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .header h1 i { font-size: 30px; }
        .header-right { display: flex; align-items: center; gap: 15px; flex-wrap: wrap; }
        .live-badge {
            background: rgba(255,255,255,0.2);
            padding: 8px 18px;
            border-radius: 30px;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .live-dot {
            width: 10px;
            height: 10px;
            background: #2ecc71;
            border-radius: 50%;
            animation: livePulse 1.5s infinite;
        }
        @keyframes livePulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.2); }
        }
        .logout-btn { 
            background: rgba(255,255,255,0.15); 
            color: white; 
            padding: 10px 25px; 
            border: none; 
            border-radius: 30px; 
            cursor: pointer; 
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .logout-btn:hover { 
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }
        
        /* Stats */
        .stats { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); 
            gap: 20px; 
            margin-bottom: 30px; 
        }
        .stat-card {
            background: white;
            padding: 25px 20px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            transition: all 0.3s;
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
        .stat-number { 
            font-size: 42px; 
            font-weight: 800; 
            color: #C2185B; 
            font-family: 'Playfair Display', serif; 
        }
        .stat-label { color: #888; font-size: 14px; margin-top: 5px; }
        .stat-icon { font-size: 28px; color: #C2185B; margin-bottom: 8px; display: block; }
        
        /* Auto-refresh indicator */
        .refresh-indicator {
            text-align: center;
            padding: 12px;
            background: white;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #888;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .refresh-indicator .count {
            font-weight: 700;
            color: #C2185B;
            font-size: 16px;
        }
        .refresh-indicator .time {
            color: #666;
        }
        .refresh-indicator .status {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .refresh-indicator .status .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #2ecc71;
            animation: livePulse 1.5s infinite;
        }
        
        /* Submissions */
        .submission { 
            background: white; 
            border-radius: 16px; 
            margin-bottom: 16px; 
            overflow: hidden; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            transition: all 0.3s;
            animation: fadeIn 0.5s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .submission.new { 
            border-left: 4px solid #2ecc71;
            animation: highlightNew 1s ease;
        }
        @keyframes highlightNew {
            0% { background: #d4edda; }
            100% { background: white; }
        }
        .submission:hover { 
            box-shadow: 0 8px 25px rgba(0,0,0,0.1); 
            transform: translateY(-2px);
        }
        .submission-header { 
            background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%);
            padding: 15px 20px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center;
            cursor: pointer;
            transition: background 0.3s;
            border-bottom: 1px solid #f0f0f0;
        }
        .submission-header:hover { background: #f8f9fa; }
        .submission-header .left {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        .submission-header .left .badge {
            background: #C2185B;
            color: white;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        .submission-header .left .badge.new-badge {
            background: #2ecc71;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        .submission-header .filename { 
            font-weight: 600; 
            color: #333;
            font-size: 14px;
        }
        .submission-header .time { 
            color: #999; 
            font-size: 12px; 
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .submission-header .actions { display: flex; gap: 8px; }
        .delete-btn { 
            background: #dc3545; 
            color: white; 
            border: none; 
            padding: 5px 15px; 
            border-radius: 20px; 
            cursor: pointer; 
            font-size: 12px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .delete-btn:hover { 
            background: #c82333; 
            transform: scale(1.05);
        }
        .view-btn {
            background: #17a2b8;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .view-btn:hover { 
            background: #138496; 
            transform: scale(1.05);
        }
        
        .submission-body { 
            padding: 20px; 
            display: none; 
            background: #fafafa;
            border-top: 1px solid #f0f0f0;
        }
        .submission-body.show { display: block; }
        .submission-body pre { 
            background: #f0f0f0; 
            padding: 15px; 
            border-radius: 10px; 
            white-space: pre-wrap;
            font-family: 'Courier New', monospace;
            font-size: 13px;
            line-height: 1.8;
            max-height: 400px;
            overflow-y: auto;
        }
        .submission-body .field {
            display: grid;
            grid-template-columns: 120px 1fr;
            gap: 10px;
            padding: 6px 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }
        .submission-body .field .label { font-weight: 600; color: #C2185B; }
        .submission-body .field .value { color: #333; }
        
        /* Empty state */
        .empty-state { 
            text-align: center; 
            padding: 80px 20px; 
            background: white; 
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }
        .empty-state i { 
            font-size: 64px; 
            color: #C2185B; 
            opacity: 0.3;
            margin-bottom: 20px;
        }
        .empty-state h3 { color: #333; margin-bottom: 10px; }
        .empty-state p { color: #999; }
        
        /* Notification toast */
        .toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #28a745;
            color: white;
            padding: 15px 25px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.5s ease;
            z-index: 999;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
        }
        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }
        .toast i { font-size: 22px; }
        
        @media (max-width: 768px) {
            body { padding: 10px; }
            .header { padding: 18px 20px; flex-direction: column; text-align: center; }
            .header h1 { font-size: 22px; }
            .header-right { justify-content: center; width: 100%; }
            .stats { grid-template-columns: 1fr 1fr; gap: 12px; }
            .stat-number { font-size: 32px; }
            .submission-header { flex-direction: column; gap: 10px; align-items: stretch; }
            .submission-header .left { flex-wrap: wrap; }
            .submission-header .actions { justify-content: flex-end; }
            .refresh-indicator { flex-direction: column; gap: 10px; text-align: center; }
            .submission-body .field { grid-template-columns: 1fr; gap: 2px; }
            .toast { bottom: 15px; right: 15px; left: 15px; padding: 12px 18px; font-size: 14px; }
        }
        @media (max-width: 480px) {
            .stats { grid-template-columns: 1fr; }
            .stat-number { font-size: 28px; }
            .submission-header .filename { font-size: 12px; }
            .delete-btn, .view-btn { padding: 4px 12px; font-size: 11px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-handshake"></i> Partner Applications</h1>
            <div class="header-right">
                <div class="live-badge">
                    <span class="live-dot"></span>
                    <span>Live</span>
                    <span id="liveCount">0</span>
                </div>
                <a href="?logout=1" class="logout-btn" onclick="return confirm('Logout?')">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
        
        <!-- Stats -->
        <div class="stats">
            <div class="stat-card">
                <span class="stat-icon"><i class="fas fa-file-alt"></i></span>
                <div class="stat-number" id="totalCount"><?php echo count($files); ?></div>
                <div class="stat-label">Total Applications</div>
            </div>
            <div class="stat-card">
                <span class="stat-icon"><i class="fas fa-calendar-today"></i></span>
                <div class="stat-number" id="todayCount">0</div>
                <div class="stat-label">Today's Applications</div>
            </div>
            <div class="stat-card">
                <span class="stat-icon"><i class="fas fa-clock"></i></span>
                <div class="stat-number" id="newCount">0</div>
                <div class="stat-label">New (Last 5 min)</div>
            </div>
            <div class="stat-card">
                <span class="stat-icon"><i class="fas fa-users"></i></span>
                <div class="stat-number"><?php echo count(array_unique(array_map(function($f) { return date('Y-m-d', filemtime($f)); }, $files))); ?></div>
                <div class="stat-label">Active Days</div>
            </div>
        </div>
        
        <!-- Auto-refresh Indicator -->
        <div class="refresh-indicator">
            <div class="status">
                <span class="dot"></span>
                <span>Auto-refresh enabled</span>
            </div>
            <div>
                <i class="fas fa-sync-alt" id="refreshIcon" style="animation: spin 2s infinite linear; display: none;"></i>
                <span>Checking for new applications every <strong>10 seconds</strong></span>
            </div>
            <div>
                <span class="count" id="fileCount"><?php echo count($files); ?></span>
                <span>applications</span>
            </div>
            <div class="time">
                <i class="far fa-clock"></i>
                <span id="lastUpdate">Just now</span>
            </div>
            <button onclick="manualRefresh()" style="background: #C2185B; color: white; border: none; padding: 5px 15px; border-radius: 20px; cursor: pointer; font-size: 12px;">
                <i class="fas fa-sync-alt"></i> Refresh Now
            </button>
        </div>
        
        <!-- Submissions List -->
        <div id="submissionsContainer">
            <?php if (empty($files_data)): ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h3>No applications yet</h3>
                    <p>Partner applications will appear here as they come in.</p>
                </div>
            <?php else: ?>
                <?php 
                $now = time();
                $today = date('Y-m-d');
                $today_count = 0;
                $new_count = 0;
                $last_5_min = $now - 300;
                ?>
                <?php foreach ($files_data as $index => $file_data): 
                    $content = file_get_contents($file_data['path']);
                    $filename = $file_data['name'];
                    $mtime = $file_data['mtime'];
                    $is_new = ($mtime > $last_5_min);
                    $is_today = (date('Y-m-d', $mtime) == $today);
                    if ($is_today) $today_count++;
                    if ($is_new) $new_count++;
                ?>
                    <div class="submission <?php echo $is_new ? 'new' : ''; ?>" id="submission-<?php echo $index; ?>">
                        <div class="submission-header" onclick="toggleSubmission(this)">
                            <div class="left">
                                <span class="badge <?php echo $is_new ? 'new-badge' : ''; ?>">
                                    <?php echo $is_new ? '🆕 New' : '📄'; ?>
                                </span>
                                <span class="filename"><?php echo htmlspecialchars($filename); ?></span>
                            </div>
                            <div class="left">
                                <span class="time">
                                    <i class="far fa-clock"></i>
                                    <?php echo date('M d, Y - H:i:s', $mtime); ?>
                                </span>
                                <span class="time">
                                    <i class="far fa-calendar-alt"></i>
                                    <?php echo $is_today ? 'Today' : date('M d', $mtime); ?>
                                </span>
                                <span class="time">
                                    <i class="far fa-hourglass"></i>
                                    <?php echo time_ago($mtime); ?>
                                </span>
                            </div>
                            <div class="actions">
                                <button class="view-btn" onclick="event.stopPropagation(); toggleSubmission(this.closest('.submission-header'))">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                <button class="delete-btn" onclick="event.stopPropagation(); confirmDelete('<?php echo urlencode($filename); ?>')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </div>
                        </div>
                        <div class="submission-body">
                            <pre><?php echo htmlspecialchars($content); ?></pre>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <script>
                    // Update stats with PHP values
                    document.getElementById('todayCount').textContent = <?php echo $today_count; ?>;
                    document.getElementById('newCount').textContent = <?php echo $new_count; ?>;
                    document.getElementById('liveCount').textContent = <?php echo count($files); ?>;
                </script>
            <?php endif; ?>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="toast" id="toast">
        <i class="fas fa-bell"></i>
        <span id="toastMessage">New application received!</span>
    </div>

    <script>
        let previousFileCount = <?php echo count($files); ?>;
        let previousFiles = [];
        let isChecking = false;
        let refreshInterval = setInterval(checkForNew, 10000); // Check every 10 seconds
        
        // Store initial file list
        <?php
        $initial_files = array_map('basename', $files);
        echo "previousFiles = " . json_encode($initial_files) . ";";
        ?>
        
        function toggleSubmission(header) {
            const body = header.nextElementSibling;
            body.classList.toggle('show');
            // Update button text
            const viewBtn = header.querySelector('.view-btn');
            if (body.classList.contains('show')) {
                viewBtn.innerHTML = '<i class="fas fa-eye-slash"></i> Hide';
            } else {
                viewBtn.innerHTML = '<i class="fas fa-eye"></i> View';
            }
        }
        
        function confirmDelete(filename) {
            if (confirm('⚠️ Delete this application? This action cannot be undone.')) {
                window.location.href = '?delete=' + filename;
            }
        }
        
        function showToast(message) {
            const toast = document.getElementById('toast');
            document.getElementById('toastMessage').textContent = message;
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 4000);
        }
        
        function manualRefresh() {
            checkForNew();
            // Show spinning icon
            const icon = document.getElementById('refreshIcon');
            icon.style.display = 'inline-block';
            setTimeout(() => { icon.style.display = 'none'; }, 2000);
        }
        
        function checkForNew() {
            if (isChecking) return;
            isChecking = true;
            
            fetch('?check_new=1')
                .then(response => response.json())
                .then(data => {
                    isChecking = false;
                    const currentFiles = data.files;
                    const newFiles = currentFiles.filter(f => !previousFiles.includes(f));
                    
                    if (newFiles.length > 0) {
                        // New files detected - reload the page
                        showToast('🆕 ' + newFiles.length + ' new application' + (newFiles.length > 1 ? 's' : '') + ' received!');
                        // Update counts
                        document.getElementById('fileCount').textContent = data.count;
                        document.getElementById('totalCount').textContent = data.count;
                        document.getElementById('liveCount').textContent = data.count;
                        document.getElementById('lastUpdate').textContent = 'Just now';
                        
                        // Reload after a short delay to show the toast
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        // No new files - update timestamp
                        document.getElementById('lastUpdate').textContent = 'Just now';
                        document.getElementById('fileCount').textContent = data.count;
                        document.getElementById('liveCount').textContent = data.count;
                    }
                    
                    // Update previous files list
                    previousFiles = currentFiles;
                })
                .catch(error => {
                    isChecking = false;
                    console.error('Error checking for new files:', error);
                });
        }
        
        // Update time display every minute
        setInterval(() => {
            const timeEl = document.getElementById('lastUpdate');
            timeEl.textContent = 'Just now';
        }, 60000);
        
        // Listen for page visibility change - resume checking when tab becomes active
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) {
                checkForNew();
            }
        });
        
        // Initial check after 2 seconds
        setTimeout(checkForNew, 2000);
    </script>
</body>
</html>

<?php
// Helper function for time ago
function time_ago($timestamp) {
    $diff = time() - $timestamp;
    
    if ($diff < 60) {
        return $diff . 's ago';
    } elseif ($diff < 3600) {
        return floor($diff / 60) . 'm ago';
    } elseif ($diff < 86400) {
        return floor($diff / 3600) . 'h ago';
    } elseif ($diff < 604800) {
        return floor($diff / 86400) . 'd ago';
    } else {
        return date('M d', $timestamp);
    }
}
?>