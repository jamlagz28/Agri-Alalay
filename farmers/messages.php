<?php
include '../config/database.php';
if($_SESSION['user_role'] != 'farmer') header('Location: ../login.php');

// Send message
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
    $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $_POST['receiver_id'], $_POST['message']]);
}

// Get conversations
$stmt = $pdo->prepare("SELECT DISTINCT 
                        CASE 
                            WHEN sender_id = ? THEN receiver_id 
                            ELSE sender_id 
                        END as other_user_id,
                        u.name as other_user_name,
                        MAX(created_at) as last_message
                       FROM messages 
                       JOIN users u ON (CASE WHEN sender_id = ? THEN receiver_id ELSE sender_id END) = u.id
                       WHERE sender_id = ? OR receiver_id = ?
                       GROUP BY other_user_id
                       ORDER BY last_message DESC");
$stmt->execute([$_SESSION['user_id'], $_SESSION['user_id'], $_SESSION['user_id'], $_SESSION['user_id']]);
$conversations = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Messages - Agri-Alalay</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="navbar">
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="messages.php">💬 Messages</a>
        <a href="../logout.php">🚪 Logout</a>
    </div>
    
    <div style="display: flex; padding: 20px;">
        <!-- Conversations List -->
        <div style="width: 30%; border-right: 1px solid #ddd;">
            <h3>Conversations</h3>
            <?php foreach($conversations as $conv): ?>
            <div class="card" onclick="loadChat(<?php echo $conv['other_user_id']; ?>)" style="cursor: pointer;">
                <strong><?php echo $conv['other_user_name']; ?></strong><br>
                <small><?php echo $conv['last_message']; ?></small>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Chat Area -->
        <div style="width: 70%; padding-left: 20px;">
            <div id="chat-messages" class="message-container">
                <!-- Messages will load here -->
            </div>
            
            <form method="POST" style="margin-top: 20px;">
                <input type="hidden" name="receiver_id" id="receiver_id">
                <div class="form-group">
                    <textarea name="message" rows="3" placeholder="Type your message here..." required></textarea>
                </div>
                <button type="submit" name="send_message" class="btn-primary">Send Message</button>
            </form>
        </div>
    </div>
    
    <script>
        function loadChat(userId) {
            document.getElementById('receiver_id').value = userId;
            fetch(`load_messages.php?user_id=${userId}`)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('chat-messages').innerHTML = data;
                });
        }
    </script>
</body>
</html>