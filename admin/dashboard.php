<?php
include '../config/database.php';
if($_SESSION['user_role'] != 'admin') header('Location: ../login.php');

// Get statistics
$farmer_count = $pdo->query("SELECT COUNT(*) FROM users WHERE role='farmer'")->fetchColumn();
$buyer_count = $pdo->query("SELECT COUNT(*) FROM users WHERE role='buyer'")->fetchColumn();
$trucker_count = $pdo->query("SELECT COUNT(*) FROM users WHERE role='trucker'")->fetchColumn();
$booking_count = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Agri-Alalay</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="navbar">
        <a href="../index.php">🏠 Home</a>
        <a href="../announcements.php">📢 Announcements</a>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="register_user.php">➕ Register User</a>
        <a href="create_announcement.php">📝 Create Post</a>
        <a href="manage_announcements.php">📋 Manage Posts</a>
        <a href="monitor.php">👁️ Monitor Transactions</a>
        <a href="update_user.php">✏️ Update Users</a>
        <a href="update_password.php">🔑 Update Password</a>
        <a href="../logout.php">🚪 Logout</a>
    </div>
    
    <div style="padding: 20px;">
        <h1>Welcome, Admin! 🌾</h1>
        
        <div class="dashboard-grid">
            <div class="card">
                <h3>👨‍🌾 Total Farmers</h3>
                <p style="font-size: 48px;"><?php echo $farmer_count; ?></p>
            </div>
            <div class="card">
                <h3>🏪 Total Buyers</h3>
                <p style="font-size: 48px;"><?php echo $buyer_count; ?></p>
            </div>
            <div class="card">
                <h3>🚛 Total Truckers</h3>
                <p style="font-size: 48px;"><?php echo $trucker_count; ?></p>
            </div>
            <div class="card">
                <h3>📦 Total Bookings</h3>
                <p style="font-size: 48px;"><?php echo $booking_count; ?></p>
            </div>
        </div>
        
        <!-- Recent Bookings -->
        <div class="card">
            <h3>Recent Transactions</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th>Booking #</th>
                        <th>Farmer</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $bookings = $pdo->query("SELECT b.*, u.name as farmer_name FROM bookings b JOIN users u ON b.farmer_id = u.id ORDER BY b.created_at DESC LIMIT 10");
                    while($booking = $bookings->fetch()): ?>
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td><?php echo $booking['booking_no']; ?></td>
                        <td><?php echo $booking['farmer_name']; ?></td>
                        <td><?php echo $booking['status']; ?></td>
                        <td><?php echo $booking['booking_date']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>