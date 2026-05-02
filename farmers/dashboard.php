<?php
include '../config/database.php';
if($_SESSION['user_role'] != 'farmer') header('Location: ../login.php');
$farmer_id = $_SESSION['user_id'];

// Get farmer's bookings
$stmt = $pdo->prepare("SELECT * FROM bookings WHERE farmer_id = ? ORDER BY created_at DESC");
$stmt->execute([$farmer_id]);
$bookings = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Farmer Dashboard - Agri-Alalay</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .booking-item {
            transition: all 0.3s;
        }
        .booking-item:hover {
            background: #f5f5f5;
            transform: translateX(5px);
        }
        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
        }
        .status-pending { background: #ff9800; color: white; }
        .status-confirmed { background: #2196f3; color: white; }
        .status-completed { background: #4caf50; color: white; }
        .status-cancelled { background: #f44336; color: white; }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="../index.php">🏠 Home</a>
        <a href="../announcements.php">📢 Announcements</a>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="map_view.php">🗺️ View Buyer Locations</a>
        <a href="book_buyer.php">📦 Book Buyer</a>
        <a href="book_trucker.php">🚛 Book Trucker</a>
        <a href="messages.php">💬 Messages</a>
        <a href="update_password.php">🔑 Update Password</a>
        <a href="../logout.php">🚪 Logout</a>
    </div>
    
    <div style="padding: 20px;">
        <h1>Welcome, <?php echo $_SESSION['user_name']; ?>! 🌾</h1>
        <p style="color: #666; margin-bottom: 20px;">Manage your harvest sales, book buyers and truckers, and track your transactions.</p>
        
        <div class="dashboard-grid">
            <div class="card">
                <h3>⚡ Quick Actions</h3>
                <a href="book_buyer.php" class="btn-primary" style="display: block; margin: 10px 0; text-align: center;">+ Book Buyer Now</a>
                <a href="book_trucker.php" class="btn-secondary" style="display: block; text-align: center;">+ Book Trucker</a>
                <hr style="margin: 15px 0;">
                <a href="map_view.php" style="display: block; text-align: center; color: var(--primary-green);">🗺️ View Buyers on Map →</a>
            </div>
            
            <div class="card">
                <h3>📦 My Recent Transactions</h3>
                <?php if(count($bookings) > 0): ?>
                    <?php foreach($bookings as $booking): ?>
                    <div class="booking-item" style="border-bottom: 1px solid #ddd; padding: 10px;">
                        <strong>Booking #: <?php echo $booking['booking_no']; ?></strong>
                        <span class="status-badge status-<?php echo $booking['status']; ?>" style="float: right;">
                            <?php echo strtoupper($booking['status']); ?>
                        </span>
                        <br>
                        <strong>Crop:</strong> <?php echo $booking['crop_type']; ?> | 
                        <strong>Qty:</strong> <?php echo number_format($booking['quantity_kg']); ?> kg<br>
                        <strong>Total:</strong> ₱<?php echo number_format($booking['total_price'], 2); ?> | 
                        <strong>Date:</strong> <?php echo date('M d, Y', strtotime($booking['booking_date'])); ?>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align: center; padding: 20px; color: #666;">No transactions yet.</p>
                    <p style="text-align: center;">
                        <a href="book_buyer.php" class="btn-primary" style="display: inline-block;">Start Your First Booking →</a>
                    </p>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Quick Tips Card -->
        <div class="card" style="background: linear-gradient(135deg, var(--primary-green), var(--secondary-green)); color: white;">
            <h3 style="color: white;">💡 Quick Tips for Farmers</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 15px;">
                <div>✓ Book buyers at least 2 days in advance</div>
                <div>✓ Use Google Maps for accurate navigation</div>
                <div>✓ Chat with buyers to negotiate prices</div>
                <div>✓ Check announcements for price updates</div>
            </div>
        </div>
    </div>
</body>
</html>