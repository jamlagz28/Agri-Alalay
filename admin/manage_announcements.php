<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

// Delete announcement
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Get image to delete
    $stmt = $pdo->prepare("SELECT image FROM announcements WHERE id = ?");
    $stmt->execute([$id]);
    $image = $stmt->fetch();
    
    if($image && $image['image']) {
        $image_path = '../uploads/announcements/' . $image['image'];
        if(file_exists($image_path)) {
            unlink($image_path);
        }
    }
    
    $stmt = $pdo->prepare("DELETE FROM announcements WHERE id = ?");
    $stmt->execute([$id]);
    $success = "Announcement deleted successfully!";
}

// Get all announcements
$announcements = $pdo->prepare("SELECT a.*, u.name as admin_name 
                                FROM announcements a 
                                JOIN users u ON a.admin_id = u.id 
                                ORDER BY a.created_at DESC");
$announcements->execute();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Announcements - Agri-Alalay Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .announcement-list {
            max-width: 900px;
            margin: 20px auto;
        }
        .announcement-item {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .announcement-image {
            max-width: 200px;
            margin-top: 10px;
            border-radius: 5px;
        }
        .delete-btn {
            background: #f44336;
            color: white;
            padding: 5px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .edit-btn {
            background: #ff9800;
            color: white;
            padding: 5px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="create_announcement.php">📢 Create Post</a>
        <a href="manage_announcements.php" style="background: var(--secondary-green);">📋 Manage Posts</a>
        <a href="../logout.php">🚪 Logout</a>
    </div>
    
    <div style="padding: 20px;">
        <h1>📋 Manage Announcements</h1>
        
        <?php if(isset($success)): ?>
            <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                ✅ <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <div class="announcement-list">
            <?php while($ann = $announcements->fetch()): ?>
                <div class="announcement-item">
                    <div style="display: flex; justify-content: space-between; align-items: start;">
                        <div>
                            <h3><?php echo htmlspecialchars($ann['title']); ?></h3>
                            <small>Posted by: <?php echo $ann['admin_name']; ?> | <?php echo date('F d, Y h:i A', strtotime($ann['created_at'])); ?></small>
                            <small class="category-tag" style="display: inline-block; margin-left: 10px; padding: 2px 10px; background: #2196f3; color: white; border-radius: 15px;">
                                <?php echo ucfirst($ann['category']); ?>
                            </small>
                        </div>
                        <div>
                            <a href="edit_announcement.php?id=<?php echo $ann['id']; ?>" class="edit-btn">✏️ Edit</a>
                            <a href="?delete=<?php echo $ann['id']; ?>" onclick="return confirm('Delete this announcement?')" class="delete-btn">🗑️ Delete</a>
                        </div>
                    </div>
                    <p style="margin-top: 10px;"><?php echo nl2br(htmlspecialchars(substr($ann['content'], 0, 200))); ?>...</p>
                    <?php if($ann['image']): ?>
                        <img src="../uploads/announcements/<?php echo $ann['image']; ?>" class="announcement-image">
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>