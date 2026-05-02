<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config/database.php';

// Get user role for filtering
$user_role = isset($_SESSION['user_role']) ? $_SESSION['user_role'] : 'guest';

// Handle likes
if(isset($_POST['like_announcement']) && isset($_SESSION['user_id'])) {
    $announcement_id = $_POST['announcement_id'];
    $check = $pdo->prepare("SELECT * FROM announcement_likes WHERE announcement_id = ? AND user_id = ?");
    $check->execute([$announcement_id, $_SESSION['user_id']]);
    
    if($check->rowCount() == 0) {
        $stmt = $pdo->prepare("INSERT INTO announcement_likes (announcement_id, user_id) VALUES (?, ?)");
        $stmt->execute([$announcement_id, $_SESSION['user_id']]);
    }
    header("Location: announcements.php");
    exit();
}

// Handle comments
if(isset($_POST['post_comment']) && isset($_SESSION['user_id'])) {
    $announcement_id = $_POST['announcement_id'];
    $comment = trim($_POST['comment']);
    
    if(!empty($comment)) {
        $stmt = $pdo->prepare("INSERT INTO announcement_comments (announcement_id, user_id, comment) VALUES (?, ?, ?)");
        $stmt->execute([$announcement_id, $_SESSION['user_id'], $comment]);
    }
    header("Location: announcements.php");
    exit();
}

// Get announcements filtered by user role
if($user_role == 'guest') {
    $stmt = $pdo->prepare("SELECT a.*, u.name as admin_name,
                           (SELECT COUNT(*) FROM announcement_likes WHERE announcement_id = a.id) as like_count,
                           (SELECT COUNT(*) FROM announcement_comments WHERE announcement_id = a.id) as comment_count
                           FROM announcements a 
                           JOIN users u ON a.admin_id = u.id 
                           WHERE a.category = 'all'
                           ORDER BY a.created_at DESC");
} else {
    $stmt = $pdo->prepare("SELECT a.*, u.name as admin_name,
                           (SELECT COUNT(*) FROM announcement_likes WHERE announcement_id = a.id) as like_count,
                           (SELECT COUNT(*) FROM announcement_comments WHERE announcement_id = a.id) as comment_count,
                           (SELECT COUNT(*) FROM announcement_likes WHERE announcement_id = a.id AND user_id = ?) as user_liked
                           FROM announcements a 
                           JOIN users u ON a.admin_id = u.id 
                           WHERE a.category = 'all' OR a.category = ? OR a.target_role = ? OR a.target_role = 'all'
                           ORDER BY a.created_at DESC");
    $stmt->execute([$_SESSION['user_id'], $user_role . 's', $user_role]);
}
$announcements = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements - Agri-Alalay</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .announcements-container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
        }
        
        .announcement-post {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .announcement-post:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        
        .post-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .post-author {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .author-avatar {
            width: 50px;
            height: 50px;
            background: var(--primary-green);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
        }
        
        .author-info h3 {
            margin: 0;
            font-size: 18px;
        }
        
        .author-info p {
            margin: 0;
            font-size: 12px;
            color: #666;
        }
        
        .category-tag {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .post-title {
            font-size: 24px;
            margin: 15px 0;
            color: var(--primary-green);
        }
        
        .post-content {
            line-height: 1.8;
            margin: 20px 0;
            color: #333;
        }
        
        .post-image {
            width: 100%;
            max-height: 500px;
            object-fit: cover;
            border-radius: 10px;
            margin: 15px 0;
        }
        
        .post-actions {
            display: flex;
            gap: 20px;
            margin: 20px 0;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }
        
        .action-btn {
            background: none;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 8px 15px;
            border-radius: 20px;
            transition: background 0.3s;
            font-size: 14px;
        }
        
        .action-btn:hover {
            background: #f0f0f0;
        }
        
        .action-btn.liked {
            color: #2196f3;
        }
        
        .comments-section {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        
        .comment {
            background: #f9f9f9;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 10px;
        }
        
        .comment strong {
            color: var(--primary-green);
        }
        
        .comment-form {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        
        .comment-form input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 20px;
        }
        
        .comment-form button {
            padding: 10px 20px;
            background: var(--primary-green);
            color: white;
            border: none;
            border-radius: 20px;
            cursor: pointer;
        }
        
        .no-announcements {
            text-align: center;
            padding: 50px;
            background: white;
            border-radius: 10px;
        }
        
        @media (max-width: 768px) {
            .announcements-container {
                padding: 10px;
            }
            .post-title {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <div class="navbar">
        <a href="index.php">🏠 Home</a>
        <a href="announcements.php" style="background: var(--secondary-green);">📢 Announcements</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <?php if($_SESSION['user_role'] == 'farmer'): ?>
                <a href="farmers/dashboard.php">👨‍🌾 Farmer Dashboard</a>
            <?php elseif($_SESSION['user_role'] == 'buyer'): ?>
                <a href="buyers/dashboard.php">🏪 Buyer Dashboard</a>
            <?php elseif($_SESSION['user_role'] == 'trucker'): ?>
                <a href="truckers/dashboard.php">🚛 Trucker Dashboard</a>
            <?php elseif($_SESSION['user_role'] == 'admin'): ?>
                <a href="admin/dashboard.php">👑 Admin Panel</a>
            <?php endif; ?>
            <a href="logout.php">🚪 Logout (<?php echo $_SESSION['user_name']; ?>)</a>
        <?php else: ?>
            <a href="login.php">🔐 Login</a>
        <?php endif; ?>
    </div>
    
    <div class="announcements-container">
        <h1 style="text-align: center; margin-bottom: 30px;">📢 Municipal Announcements</h1>
        
        <?php if(count($announcements) > 0): ?>
            <?php foreach($announcements as $announcement): ?>
            <div class="announcement-post">
                <div class="post-header">
                    <div class="post-author">
                        <div class="author-avatar">
                            👑
                        </div>
                        <div class="author-info">
                            <h3><?php echo htmlspecialchars($announcement['admin_name']); ?></h3>
                            <p>Municipal Agriculture Office</p>
                        </div>
                    </div>
                    <div>
                        <span class="category-tag" style="background: <?php 
                            echo $announcement['category'] == 'all' ? '#2196f3' : 
                                ($announcement['category'] == 'farmers' ? '#4caf50' : 
                                ($announcement['category'] == 'buyers' ? '#ff9800' : '#9c27b0')); 
                        ?>; color: white;">
                            <?php echo ucfirst($announcement['category']); ?>
                        </span>
                    </div>
                </div>
                
                <h2 class="post-title"><?php echo htmlspecialchars($announcement['title']); ?></h2>
                
                <?php if($announcement['image']): ?>
                    <img src="uploads/announcements/<?php echo $announcement['image']; ?>" class="post-image" alt="Announcement image">
                <?php endif; ?>
                
                <div class="post-content">
                    <?php echo nl2br(htmlspecialchars($announcement['content'])); ?>
                </div>
                
                <div class="post-actions">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="announcement_id" value="<?php echo $announcement['id']; ?>">
                            <button type="submit" name="like_announcement" class="action-btn <?php echo isset($announcement['user_liked']) && $announcement['user_liked'] > 0 ? 'liked' : ''; ?>">
                                👍 <?php echo $announcement['like_count']; ?> Likes
                            </button>
                        </form>
                    <?php else: ?>
                        <span class="action-btn">👍 <?php echo $announcement['like_count']; ?> Likes</span>
                    <?php endif; ?>
                    
                    <button class="action-btn" onclick="toggleComments(<?php echo $announcement['id']; ?>)">
                        💬 <?php echo $announcement['comment_count']; ?> Comments
                    </button>
                    
                    <span class="action-btn">
                        📅 <?php echo date('F d, Y', strtotime($announcement['created_at'])); ?>
                    </span>
                </div>
                
                <!-- Comments Section -->
                <div id="comments-<?php echo $announcement['id']; ?>" class="comments-section" style="display: none;">
                    <?php
                    $comments = $pdo->prepare("SELECT c.*, u.name as user_name FROM announcement_comments c 
                                               JOIN users u ON c.user_id = u.id 
                                               WHERE c.announcement_id = ? 
                                               ORDER BY c.created_at DESC");
                    $comments->execute([$announcement['id']]);
                    ?>
                    
                    <?php while($comment = $comments->fetch()): ?>
                        <div class="comment">
                            <strong><?php echo htmlspecialchars($comment['user_name']); ?></strong>
                            <small style="color: #666;"> - <?php echo date('M d, h:i A', strtotime($comment['created_at'])); ?></small>
                            <p style="margin-top: 5px;"><?php echo nl2br(htmlspecialchars($comment['comment'])); ?></p>
                        </div>
                    <?php endwhile; ?>
                    
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <form method="POST" class="comment-form">
                            <input type="hidden" name="announcement_id" value="<?php echo $announcement['id']; ?>">
                            <input type="text" name="comment" placeholder="Write a comment..." required>
                            <button type="submit" name="post_comment">Post</button>
                        </form>
                    <?php else: ?>
                        <p><a href="login.php">Login to comment</a></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-announcements">
                <p style="font-size: 48px;">📭</p>
                <h3>No Announcements Yet</h3>
                <p>Check back later for updates from the Municipal Agriculture Office.</p>
                <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>
                    <a href="admin/create_announcement.php" class="btn-primary" style="display: inline-block; margin-top: 20px;">Create First Announcement</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <script>
        function toggleComments(announcementId) {
            const commentsDiv = document.getElementById('comments-' + announcementId);
            if(commentsDiv.style.display === 'none') {
                commentsDiv.style.display = 'block';
            } else {
                commentsDiv.style.display = 'none';
            }
        }
    </script>
</body>
</html>