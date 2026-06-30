<?php
session_start();
require_once 'db.php'; // Ensure db.php is connected

// Hardcoded Credentials
$admin_user = 'posaresearch';
$admin_pass = 'posa@123';

// Handle Logout
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// Handle Login
$login_error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    if ($_POST['username'] === $admin_user && $_POST['password'] === $admin_pass) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $login_error = "Invalid Username or Password!";
    }
}

// Ensure FontAwesome is loaded for icons
$fa_cdn = '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">';

// --- LOGIN PAGE ---
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | POSA</title>
    <?= $fa_cdn ?>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0 8px 30px rgba(0,0,0,0.1); width: 100%; max-width: 380px; border-top: 5px solid #0056b3; margin: 20px; }
        .login-box h2 { margin-top: 0; text-align: center; color: #1a1a1a; font-size: 24px; margin-bottom: 30px; font-weight: 600; }
        .form-group { margin-bottom: 22px; position: relative; }
        .form-group label { display: block; margin-bottom: 8px; color: #4a4a4a; font-weight: 500; font-size: 14px; }
        .form-group input { width: 100%; padding: 14px 15px 14px 45px; border: 1px solid #dcdcdc; border-radius: 8px; box-sizing: border-box; font-size: 15px; transition: 0.3s; background-color: #fafafa; }
        .form-group input:focus { border-color: #0056b3; outline: none; background-color: #fff; box-shadow: 0 0 0 3px rgba(0,86,179,0.1); }
        .toggle-password { position: absolute; right: 15px; top: 40px; cursor: pointer; color: #888; font-size: 18px; transition: color 0.3s; }
        .toggle-password:hover { color: #333; }
        .btn { width: 100%; padding: 14px; background: #0056b3; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 600; transition: 0.3s; }
        .btn:hover { background: #004494; transform: translateY(-1px); }
        .error { color: #dc3545; text-align: center; margin-bottom: 20px; font-size: 14px; background: #f8d7da; padding: 12px; border-radius: 8px; border: 1px solid #f5c6cb; }
        .input-icon { position: absolute; left: 16px; top: 41px; color: #888; }
        
        /* Mobile Login Adjustments */
        @media (max-width: 480px) {
            .login-box { padding: 30px 20px; }
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2><i class="fa-solid fa-user-shield" style="color: #0056b3;"></i> POSA Admin</h2>
        <?php if ($login_error) echo "<div class='error'><i class='fa-solid fa-circle-exclamation'></i> $login_error</div>"; ?>
        <form method="POST" action="">
            <div class="form-group has-icon">
                <label>Username</label>
                <i class="fa-solid fa-user input-icon"></i>
                <input type="text" name="username" required placeholder="Enter username">
            </div>
            <div class="form-group has-icon">
                <label>Password</label>
                <i class="fa-solid fa-lock input-icon"></i>
                <input type="password" name="password" id="password" required placeholder="Enter password">
                <i class="fa-solid fa-eye toggle-password" id="togglePassword"></i>
            </div>
            <button type="submit" name="login" class="btn">Secure Login</button>
        </form>
    </div>
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');
        togglePassword.addEventListener('click', function () {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>
<?php
    exit;
}

// --- ADMIN DASHBOARD ---
$page = isset($_GET['page']) ? $_GET['page'] : 'knowledge';

// Handle Add Content (Knowledge)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_content'])) {
    
    $platform = $_POST['platform'];
    
    // Auto-map icons ONLY for the 3 required platforms
    $icon_map = [
        'YouTube' => 'fa-brands fa-youtube',
        'Instagram' => 'fa-brands fa-instagram',
        'Facebook' => 'fa-brands fa-facebook'
    ];
    $icon = isset($icon_map[$platform]) ? $icon_map[$platform] : 'fa-solid fa-link';

    // Handle Image Upload logic
    $thumbnail = '';
    if (isset($_FILES['thumbnail_file']) && $_FILES['thumbnail_file']['error'] == 0) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $filename = time() . '_' . basename($_FILES['thumbnail_file']['name']);
        $target_path = $upload_dir . $filename;
        
        if (move_uploaded_file($_FILES['thumbnail_file']['tmp_name'], $target_path)) {
            $thumbnail = $target_path; // Use uploaded file path
        }
    } else {
        $thumbnail = $_POST['thumbnail_url']; // Fallback to URL if no file uploaded
    }

    $stmt = $pdo->prepare("INSERT INTO knowledge_content (platform, icon, thumbnail, title, description, link, cta) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$platform, $icon, $thumbnail, $_POST['title'], $_POST['description'], $_POST['link'], $_POST['cta']]);
    header("Location: admin.php?page=knowledge&success=added");
    exit;
}

// Handle Delete Knowledge
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    // Optional: Delete physical file if it exists in uploads folder
    $get_thumb = $pdo->prepare("SELECT thumbnail FROM knowledge_content WHERE id = ?");
    $get_thumb->execute([$_GET['id']]);
    $thumb_data = $get_thumb->fetch();
    if($thumb_data && strpos($thumb_data['thumbnail'], 'uploads/') !== false && file_exists($thumb_data['thumbnail'])) {
        unlink($thumb_data['thumbnail']);
    }

    $stmt = $pdo->prepare("DELETE FROM knowledge_content WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    header("Location: admin.php?page=knowledge&success=deleted");
    exit;
}

// Handle Delete Inquiry
if (isset($_GET['action']) && $_GET['action'] == 'delete_inquiry' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM contact_inquiries WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    header("Location: admin.php?page=inquiries&success=deleted");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | POSA Admin</title>
    <?= $fa_cdn ?>
    <style>
        :root { --primary: #0056b3; --primary-hover: #004494; --sidebar: #1e2b3c; --sidebar-hover: #293a50; --bg: #f4f7fa; --card: #ffffff; --text: #333; --border: #e1e5eb; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: var(--bg); display: flex; height: 100vh; overflow: hidden; color: var(--text); }
        
        /* Sidebar Styles */
        .sidebar { width: 260px; background: var(--sidebar); color: #fff; display: flex; flex-direction: column; box-shadow: 2px 0 10px rgba(0,0,0,0.1); z-index: 10; }
        .sidebar .brand { padding: 25px 20px; background: rgba(0,0,0,0.2); text-align: left; font-size: 20px; font-weight: 700; letter-spacing: 0.5px; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .sidebar .brand i { color: #60a5fa; margin-right: 10px; font-size: 22px; vertical-align: middle; }
        .sidebar .nav-links { flex: 1; padding-top: 15px; }
        .sidebar a { color: #a0aec0; text-decoration: none; padding: 16px 25px; display: flex; align-items: center; font-size: 15px; font-weight: 500; border-left: 4px solid transparent; transition: all 0.2s ease; }
        .sidebar a:hover, .sidebar a.active { background: var(--sidebar-hover); color: #fff; border-left-color: #60a5fa; }
        .sidebar a i { width: 24px; font-size: 18px; margin-right: 12px; }
        .sidebar .logout { margin-bottom: 20px; padding: 0 15px; }
        .sidebar .logout a { border-radius: 6px; background: rgba(239, 68, 68, 0.1); color: #ef4444; border: none; justify-content: center; }
        .sidebar .logout a:hover { background: #ef4444; color: #fff; }

        /* Main Content Styles */
        .main-content { flex: 1; overflow-y: auto; padding: 40px; }
        .header-title { font-size: 26px; color: #1a202c; margin-top: 0; margin-bottom: 30px; font-weight: 700; }
        
        .card { background: var(--card); border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.02), 0 1px 3px rgba(0,0,0,0.05); border: 1px solid var(--border); padding: 30px; margin-bottom: 30px; }
        .card-header { border-bottom: 1px solid var(--border); padding-bottom: 18px; margin-bottom: 25px; color: #2d3748; font-size: 18px; font-weight: 600; display: flex; align-items: center; gap: 10px; }
        .card-header i { color: var(--primary); }
        
        /* Form Layout */
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px; }
        .form-row.single { grid-template-columns: 1fr; }
        .form-group { display: flex; flex-direction: column; }
        .form-group label { margin-bottom: 8px; font-size: 14px; font-weight: 600; color: #4a5568; }
        .form-control { padding: 12px 16px; border: 1px solid #cbd5e0; border-radius: 8px; font-size: 15px; font-family: inherit; outline: none; transition: 0.2s; background: #fff; width: 100%; }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(0,86,179,0.1); }
        
        /* Upload Section Special Styling */
        .upload-section { background: #f8fafc; border: 1px dashed #cbd5e0; border-radius: 8px; padding: 20px; display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .upload-divider { text-align: center; color: #718096; font-size: 13px; font-weight: 600; display: flex; align-items: center; justify-content: center; position: relative; }
        .upload-divider::before, .upload-divider::after { content: ""; flex: 1; border-top: 1px solid #cbd5e0; margin: 0 15px; }
        
        .file-upload-help { font-size: 12px; color: #718096; margin-top: 6px; display: block; }
        
        /* Buttons */
        .btn { padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; font-size: 15px; font-weight: 600; transition: 0.2s; display: inline-flex; align-items: center; justify-content: center; gap: 8px; font-family: inherit; }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-hover); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,86,179,0.2); }
        .btn-danger { background: #ef4444; color: #fff; padding: 8px 14px; text-decoration: none; font-size: 14px; border-radius: 6px; }
        .btn-danger:hover { background: #dc2626; }
        
        /* Table Styles */
        .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        table { width: 100%; border-collapse: collapse; white-space: nowrap; }
        th, td { padding: 16px 20px; border-bottom: 1px solid var(--border); text-align: left; font-size: 14px; }
        th { background: #f8fafc; color: #4a5568; font-weight: 600; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px; border-top: 1px solid var(--border); }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f8fafc; }
        
        .badge { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; border-radius: 20px; font-size: 13px; font-weight: 600; }
        .badge.youtube { background: #fee2e2; color: #dc2626; }
        .badge.instagram { background: #fce7f3; color: #db2777; }
        .badge.facebook { background: #dbeafe; color: #2563eb; }
        
        .alert { padding: 16px 20px; background: #dcfce7; color: #166534; border-radius: 8px; margin-bottom: 30px; border: 1px solid #bbf7d0; display: flex; align-items: center; gap: 12px; font-weight: 500; }

        /* ==================================================
           📱 MOBILE RESPONSIVENESS CSS
           ================================================== */
        @media (max-width: 768px) {
            body { 
                flex-direction: column; /* Stack sidebar and main content vertically */
                height: auto; 
                overflow-y: auto; 
            }
            
            /* Make Sidebar a Top Navigation Bar */
            .sidebar { 
                width: 100%; 
                height: auto; 
                box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
                position: sticky; 
                top: 0; 
                z-index: 100; 
            }
            .sidebar .brand { 
                text-align: center; 
                padding: 15px; 
            }
            .sidebar .nav-links { 
                display: flex; 
                flex-direction: row; 
                padding-top: 0; 
                overflow-x: auto; /* Allow horizontal scrolling for tabs */
                white-space: nowrap;
                background: var(--sidebar-hover);
            }
            .sidebar a { 
                flex: 1; 
                justify-content: center; 
                padding: 12px 15px; 
                border-left: none; 
                border-bottom: 3px solid transparent; 
                font-size: 14px; 
            }
            .sidebar a:hover, .sidebar a.active { 
                border-bottom-color: #60a5fa; 
                background: rgba(255,255,255,0.05); 
            }
            .sidebar .logout { 
                margin: 0; 
                padding: 15px; 
                background: var(--sidebar);
            }
            
            /* Main Content Adjustments */
            .main-content { 
                padding: 20px 15px; 
                overflow-y: visible; 
            }
            .header-title { 
                font-size: 22px; 
                margin-bottom: 20px; 
            }
            .card { 
                padding: 20px; 
                margin-bottom: 20px; 
            }
            
            /* Form Stacking */
            .form-row { 
                grid-template-columns: 1fr; /* 1 column on mobile */
                gap: 16px; 
            }
            .upload-section { 
                grid-template-columns: 1fr; 
                gap: 16px; 
                padding: 15px;
            }
            
            /* Button Adjustments */
            .btn { 
                width: 100%; 
                max-width: 100% !important; /* Force full width on mobile */
            }
            
            /* Table Adjustments */
            th, td { 
                padding: 12px 15px; 
            }
            .alert {
                padding: 15px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <div class="brand">
            <i class="fa-solid fa-chart-pie"></i> POSA Admin
        </div>
        <div class="nav-links">
            <a href="?page=knowledge" class="<?= $page == 'knowledge' ? 'active' : '' ?>">
                <i class="fa-solid fa-photo-film"></i> Knowledge Base
            </a>
            <a href="?page=inquiries" class="<?= $page == 'inquiries' ? 'active' : '' ?>">
                <i class="fa-solid fa-envelope-open-text"></i> Client Inquiries
            </a>
        </div>
        <div class="logout">
            <a href="admin.php?action=logout"><i class="fa-solid fa-right-from-bracket"></i> Logout Securely</a>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="main-content">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert"><i class="fa-solid fa-circle-check" style="font-size: 20px;"></i> Action completed successfully!</div>
        <?php endif; ?>

        <?php if ($page == 'knowledge'): ?>
            <!-- KNOWLEDGE CENTER TAB -->
            <h2 class="header-title">Manage Knowledge Center</h2>
            
            <div class="card">
                <div class="card-header"><i class="fa-solid fa-square-plus"></i> Publish New Educational Resource</div>
                <form method="POST" action="" enctype="multipart/form-data">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Target Platform <span style="color:red">*</span></label>
                            <!-- RESTRICTED TO 3 PLATFORMS ONLY -->
                            <select name="platform" class="form-control" required>
                                <option value="" disabled selected>Choose Platform...</option>
                                <option value="YouTube">YouTube</option>
                                <option value="Instagram">Instagram</option>
                                <option value="Facebook">Facebook</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Resource Title <span style="color:red">*</span></label>
                            <input type="text" name="title" class="form-control" required placeholder="e.g. Weekly Market Wrap-up">
                        </div>
                    </div>

                    <!-- Clean Thumbnail Upload Section -->
                    <div class="form-group" style="margin-bottom: 24px;">
                        <label>Thumbnail Media <span style="color:red">*</span></label>
                        <div class="upload-section">
                            <div class="form-group">
                                <label style="font-size: 13px;">Option A: Upload Image</label>
                                <input type="file" name="thumbnail_file" class="form-control" accept="image/*" style="padding: 9px;">
                                <span class="file-upload-help">Browse file from your computer</span>
                            </div>
                            <div class="form-group">
                                <label style="font-size: 13px;">Option B: Paste Image URL</label>
                                <input type="url" name="thumbnail_url" class="form-control" placeholder="https://domain.com/image.jpg">
                                <span class="file-upload-help">Use only if not uploading a file</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row single">
                        <div class="form-group">
                            <label>Brief Description <span style="color:red">*</span></label>
                            <textarea name="description" class="form-control" rows="3" required placeholder="Describe what investors will learn from this resource..."></textarea>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Destination Link (URL) <span style="color:red">*</span></label>
                            <input type="url" name="link" class="form-control" required placeholder="https://...">
                        </div>
                        <div class="form-group">
                            <label>Call to Action Button <span style="color:red">*</span></label>
                            <!-- DROPDOWN FOR CTA -->
                            <select name="cta" class="form-control" required>
                                <option value="" disabled selected>Select an action...</option>
                                <option value="Watch Video">Watch Video</option>
                                <option value="View Post">View Post</option>
                                <option value="Read Article">Read Article</option>
                                <option value="Learn More">Learn More</option>
                                <option value="Visit Link">Visit Link</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row single" style="margin-bottom: 0; margin-top: 10px;">
                        <button type="submit" name="add_content" class="btn btn-primary" style="width: 100%; max-width: 250px;">
                            <i class="fa-solid fa-paper-plane"></i> Publish to Website
                        </button>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-header"><i class="fa-solid fa-bars-staggered"></i> Live Resources Library</div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Platform</th>
                                <th>Thumbnail</th>
                                <th style="width: 100%;">Title</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            require __DIR__ . '/includes/db.php';

if (!isset($pdo)) {
    die('PDO connection not loaded. Check includes/db.php');
}
                            $stmt = $pdo->query("SELECT * FROM knowledge_content ORDER BY id DESC");
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): 
                                $badgeClass = strtolower($row['platform']);
                            ?>
                            <tr>
                                <td>
                                    <span class="badge <?= $badgeClass ?>">
                                        <i class="<?= htmlspecialchars($row['icon']) ?>"></i> <?= htmlspecialchars($row['platform']) ?>
                                    </span>
                                </td>
                                <td>
                                    <img src="<?= htmlspecialchars($row['thumbnail']) ?>" style="width: 80px; height: 50px; border-radius: 6px; object-fit: cover; border: 1px solid #e2e8f0; display: block;" alt="thumb">
                                </td>
                                <td><strong style="color: #2d3748;"><?= htmlspecialchars($row['title']) ?></strong></td>
                                <td>
                                    <a href="admin.php?action=delete&id=<?= $row['id'] ?>&page=knowledge" class="btn-danger" onclick="return confirm('Are you sure you want to remove this resource from the website?');" title="Delete Resource">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php elseif ($page == 'inquiries'): ?>
            <!-- INQUIRIES TAB -->
            <h2 class="header-title">Client Desk Inquiries</h2>

            <div class="card">
                <div class="card-header"><i class="fa-solid fa-inbox"></i> Latest Form Submissions</div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Client Details</th>
                                <th>Interested Plan</th>
                                <th>Message</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                 $stmt = $pdo->query("SELECT * FROM contact_inquiries ORDER BY created_at DESC");
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): 
                            ?>
                            <tr>
                                <td style="white-space: nowrap; color: #718096; font-size: 13px;"><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                                <td>
                                    <strong style="color: #2d3748; font-size: 15px;"><?= htmlspecialchars($row['name']) ?></strong><br>
                                    <a href="mailto:<?= htmlspecialchars($row['email']) ?>" style="color:#0056b3; text-decoration:none; font-size:13px; display: inline-block; margin-top: 4px;"><i class="fa-regular fa-envelope"></i> <?= htmlspecialchars($row['email']) ?></a><br>
                                    <span style="font-size:13px; color:#718096; display: inline-block; margin-top: 2px;"><i class="fa-solid fa-phone" style="font-size: 10px;"></i> <?= htmlspecialchars($row['phone']) ?></span>
                                </td>
                                <td>
                                    <span class="badge" style="background: #e2e8f0; color: #4a5568; border-radius: 4px;">
                                        <?= htmlspecialchars($row['selected_plan']) ?>
                                    </span>
                                </td>
                                <td style="max-width: 350px; white-space: normal; line-height: 1.5; color: #4a5568;">
                                    <?= nl2br(htmlspecialchars($row['message'])) ?>
                                </td>
                                <td>
                                    <a href="admin.php?action=delete_inquiry&id=<?= $row['id'] ?>&page=inquiries" class="btn-danger" onclick="return confirm('Delete this inquiry permanently?');">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

    </div>
</body>
</html>
