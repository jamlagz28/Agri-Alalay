<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category = $_POST['category'];
    $target_role = $_POST['target_role'];
    
    // Handle image upload
    $image_name = '';
    if(isset($_FILES['announcement_image']) && $_FILES['announcement_image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['announcement_image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if(in_array($ext, $allowed)) {
            $image_name = time() . '_' . uniqid() . '.' . $ext;
            $upload_path = '../uploads/announcements/' . $image_name;
            
            // Create directory if not exists
            if(!is_dir('../uploads/announcements')) {
                mkdir('../uploads/announcements', 0777, true);
            }
            
            if(move_uploaded_file($_FILES['announcement_image']['tmp_name'], $upload_path)) {
                // Image uploaded successfully
            } else {
                $error = "Failed to upload image.";
            }
        } else {
            $error = "Invalid file type. Allowed: jpg, jpeg, png, gif, webp";
        }
    }
    
    if(empty($error)) {
        $stmt = $pdo->prepare("INSERT INTO announcements (admin_id, title, content, image, category, target_role) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $title, $content, $image_name, $category, $target_role]);
        $success = "Announcement published successfully!";
        
        // Clear form
        $_POST = array();
    }
}

// Get recent announcements
$recent = $pdo->prepare("SELECT a.*, u.name as admin_name 
                         FROM announcements a 
                         JOIN users u ON a.admin_id = u.id 
                         ORDER BY a.created_at DESC 
                         LIMIT 10");
$recent->execute();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Announcement - Agri-Alalay Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .form-container {
            max-width: 800px;
            margin: 20px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .image-preview {
            margin-top: 10px;
            max-width: 300px;
            display: none;
        }
        
        .image-preview img {
            width: 100%;
            border-radius: 10px;
            border: 2px solid var(--secondary-green);
        }
        
        .recent-announcements {
            max-width: 800px;
            margin: 20px auto;
        }
        
        .announcement-preview {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .announcement-image {
            max-width: 100%;
            margin: 10px 0;
            border-radius: 10px;
        }
        
        .category-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 12px;
            margin-right: 10px;
        }
        
        .category-all { background: #2196f3; color: white; }
        .category-farmers { background: #4caf50; color: white; }
        .category-buyers { background: #ff9800; color: white; }
        .category-truckers { background: #9c27b0; color: white; }
        
        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .char-counter {
            font-size: 12px;
            color: #666;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="register_user.php">➕ Register User</a>
        <a href="create_announcement.php" style="background: var(--secondary-green);">📢 Create Post</a>
        <a href="manage_announcements.php">📋 Manage Posts</a>
        <a href="monitor.php">👁️ Monitor</a>
        <a href="update_user.php">✏️ Update Users</a>
        <a href="../logout.php">🚪 Logout</a>
    </div>
    
    <div style="padding: 20px;">
        <h1>📢 Create Announcement Post</h1>
        <p>Create news, updates, or announcements for farmers, buyers, and truckers</p>
        
        <!-- Create Post Form -->
        <div class="form-container">
            <h2>📝 Create New Post</h2>
            
            <?php if($success): ?>
                <div class="message success">✅ <?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if($error): ?>
                <div class="message error">❌ <?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data" id="announcementForm">
                <div class="form-group">
                    <label>Announcement Title *</label>
                    <input type="text" name="title" required 
                           value="<?php echo isset($_POST['title']) ? $_POST['title'] : ''; ?>"
                           placeholder="e.g., Rice Price Update for This Week">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Target Audience *</label>
                        <select name="category" required>
                            <option value="all" <?php echo (isset($_POST['category']) && $_POST['category'] == 'all') ? 'selected' : ''; ?>>📢 Everyone (All Users)</option>
                            <option value="farmers" <?php echo (isset($_POST['category']) && $_POST['category'] == 'farmers') ? 'selected' : ''; ?>>👨‍🌾 Farmers Only</option>
                            <option value="buyers" <?php echo (isset($_POST['category']) && $_POST['category'] == 'buyers') ? 'selected' : ''; ?>>🏪 Buyers Only</option>
                            <option value="truckers" <?php echo (isset($_POST['category']) && $_POST['category'] == 'truckers') ? 'selected' : ''; ?>>🚛 Truckers Only</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Specific Role (Optional)</label>
                        <select name="target_role">
                            <option value="all">All Roles</option>
                            <option value="farmer">Farmers</option>
                            <option value="buyer">Buyers</option>
                            <option value="trucker">Truckers</option>
                            <option value="admin">Admins</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Description / Content *</label>
                    <textarea name="content" rows="6" required 
                              placeholder="Write your announcement here... You can include important details like dates, prices, locations, emergency alerts, etc."
                              onkeyup="updateCharCount()"><?php echo isset($_POST['content']) ? $_POST['content'] : ''; ?></textarea>
                    <div class="char-counter">
                        <span id="charCount">0</span> characters
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Upload Image (Optional)</label>
                    <input type="file" name="announcement_image" accept="image/*" onchange="previewImage(this)">
                    <small>Supported formats: JPG, PNG, GIF, WEBP (Max 5MB)</small>
                    <div id="imagePreview" class="image-preview">
                        <img id="previewImg" src="" alt="Preview">
                        <button type="button" onclick="removeImage()" class="btn-small" style="margin-top: 5px;">Remove Image</button>
                    </div>
                </div>
                
                <button type="submit" class="btn-primary" style="width: 100%;">📢 Publish Announcement</button>
            </form>
        </div>
        
        <!-- Recent Posts Preview -->
        <div class="recent-announcements">
            <h3>📋 Recent Posts</h3>
            <?php while($announcement = $recent->fetch()): ?>
            <div class="announcement-preview">
                <span class="category-badge category-<?php echo $announcement['category']; ?>">
                    <?php echo ucfirst($announcement['category']); ?>
                </span>
                <small style="color: #666;">Posted by: <?php echo $announcement['admin_name']; ?> | <?php echo date('F d, Y h:i A', strtotime($announcement['created_at'])); ?></small>
                <h3 style="margin: 10px 0;"><?php echo htmlspecialchars($announcement['title']); ?></h3>
                <p><?php echo nl2br(htmlspecialchars(substr($announcement['content'], 0, 150))); ?>...</p>
                <?php if($announcement['image']): ?>
                    <img src="../uploads/announcements/<?php echo $announcement['image']; ?>" class="announcement-image" style="max-width: 200px;">
                <?php endif; ?>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    
    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            const previewImg = document.getElementById('previewImg');
            
            if(input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        function removeImage() {
            document.querySelector('input[name="announcement_image"]').value = '';
            document.getElementById('imagePreview').style.display = 'none';
            document.getElementById('previewImg').src = '';
        }
        
        function updateCharCount() {
            const content = document.querySelector('textarea[name="content"]').value;
            document.getElementById('charCount').innerText = content.length;
        }
        
        // Initialize char count
        updateCharCount();
    </script>
</body>
</html>