<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../config/database.php';

if($_SESSION['user_role'] != 'buyer') header('Location: ../login.php');
$buyer_id = $_SESSION['user_id'];

// Get buyer's bodega info
$stmt = $pdo->prepare("SELECT * FROM buyer_bodegas WHERE buyer_id = ?");
$stmt->execute([$buyer_id]);
$bodega = $stmt->fetch();

// Get bookings made to this buyer
$stmt = $pdo->prepare("SELECT b.*, u.name as farmer_name, u.phone as farmer_phone 
                       FROM bookings b 
                       JOIN users u ON b.farmer_id = u.id 
                       WHERE b.buyer_id = ? 
                       ORDER BY b.created_at DESC 
                       LIMIT 10");
$stmt->execute([$buyer_id]);
$bookings = $stmt->fetchAll();

// Get total statistics
$total_bookings = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE buyer_id = ?");
$total_bookings->execute([$buyer_id]);
$total_bookings_count = $total_bookings->fetchColumn();

$total_completed = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE buyer_id = ? AND status = 'completed'");
$total_completed->execute([$buyer_id]);
$total_completed_count = $total_completed->fetchColumn();

$total_quantity = $pdo->prepare("SELECT SUM(quantity_kg) FROM bookings WHERE buyer_id = ? AND status = 'completed'");
$total_quantity->execute([$buyer_id]);
$total_quantity_bought = $total_quantity->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buyer Dashboard - Agri-Alalay</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        
        .stat-card .number {
            font-size: 32px;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .booking-item {
            border-bottom: 1px solid #ddd;
            padding: 15px;
            transition: all 0.3s;
        }
        
        .booking-item:hover {
            background: #f5f5f5;
        }
        
        .status-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: bold;
        }
        
        .status-pending { background: #ff9800; color: white; }
        .status-confirmed { background: #2196f3; color: white; }
        .status-completed { background: #4caf50; color: white; }
        .status-cancelled { background: #f44336; color: white; }
        
        .bodega-info {
            background: #f9f9f9;
            border-radius: 10px;
            padding: 15px;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        
        .btn-warning {
            background: #ff9800;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        
        .availability-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .available { background: #4caf50; color: white; }
        .unavailable { background: #f44336; color: white; }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="../index.php">🏠 Home</a>
        <a href="../announcements.php">📢 Announcements</a>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="messages.php">💬 Messages</a>
        <a href="set_availability.php">📅 Set Availability</a>
        <a href="update_password.php">🔑 Update Password</a>
        <a href="../logout.php">🚪 Logout</a>
    </div>
    
    <div style="padding: 20px;">
        <h1>Welcome, <?php echo $_SESSION['user_name']; ?>! 🏪</h1>
        <p style="color: #666; margin-bottom: 30px;">Manage your bodega, track purchases, and connect with farmers.</p>
        
        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3 style="color: white;">📦 Total Bookings</h3>
                <div class="number"><?php echo $total_bookings_count; ?></div>
            </div>
            <div class="stat-card">
                <h3 style="color: white;">✅ Completed Orders</h3>
                <div class="number"><?php echo $total_completed_count; ?></div>
            </div>
            <div class="stat-card">
                <h3 style="color: white;">🌾 Total Purchased (kg)</h3>
                <div class="number"><?php echo number_format($total_quantity_bought ?: 0); ?></div>
            </div>
        </div>
        
        <div class="dashboard-grid">
            <!-- Bodega Information -->
            <div class="card">
                <h3>🏪 My Bodega Information</h3>
                <?php if($bodega): ?>
                    <div class="bodega-info">
                        <p><strong>Bodega Name:</strong> <?php echo $bodega['bodega_name']; ?></p>
                        <p><strong>Crop Buying:</strong> <?php echo $bodega['crop_type']; ?></p>
                        <p><strong>Price per KG:</strong> ₱<?php echo number_format($bodega['price_per_kg'], 2); ?></p>
                        <p><strong>Location:</strong> <?php echo $bodega['latitude']; ?>, <?php echo $bodega['longitude']; ?></p>
                        <div class="action-buttons">
                            <a href="set_availability.php" class="btn-secondary">✏️ Update Info</a>
                            <a href="../farmers/map_view.php" class="btn-primary">🗺️ View on Map</a>
                        </div>
                    </div>
                <?php else: ?>
                    <p>No bodega information set yet.</p>
                    <a href="setup_bodega.php" class="btn-primary">Setup Bodega</a>
                <?php endif; ?>
            </div>
            
            <!-- Quick Actions -->
            <div class="card">
                <h3>⚡ Quick Actions</h3>
                <a href="messages.php" class="btn-primary" style="display: block; margin: 10px 0; text-align: center;">💬 Message Farmers</a>
                <a href="set_availability.php" class="btn-secondary" style="display: block; margin: 10px 0; text-align: center;">📅 Set Calendar Availability</a>
                <a href="../farmers/map_view.php" class="btn-warning" style="display: block; text-align: center;">🗺️ View Farmer Locations</a>
            </div>
        </div>
        
        <!-- Recent Bookings -->
        <div class="card" style="margin-top: 20px;">
            <h3>📋 Recent Farmer Bookings</h3>
            <?php if(count($bookings) > 0): ?>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead style="background: var(--primary-green); color: white;">
                        <tr>
                            <th style="padding: 10px;">Booking #</th>
                            <th>Farmer</th>
                            <th>Crop</th>
                            <th>Qty (kg)</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($bookings as $booking): ?>
                        <tr class="booking-item">
                            <td style="padding: 10px;"><?php echo $booking['booking_no']; ?></td>
                            <td>
                                <?php echo $booking['farmer_name']; ?><br>
                                <small><?php echo $booking['farmer_phone']; ?></small>
                            </td>
                            <td><?php echo $booking['crop_type']; ?></td>
                            <td><?php echo number_format($booking['quantity_kg']); ?></td>
                            <td>₱<?php echo number_format($booking['total_price'], 2); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $booking['status']; ?>">
                                    <?php echo strtoupper($booking['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="view_booking.php?id=<?php echo $booking['id']; ?>" style="color: var(--primary-green);">View →</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; padding: 40px; color: #666;">No bookings yet from farmers.</p>
                <p style="text-align: center;">
                    <a href="set_availability.php" class="btn-primary" style="display: inline-block;">Set Availability to Receive Orders →</a>
                </p>
            <?php endif; ?>
        </div>
        
        <!-- Quick Tips -->
        <div class="card" style="background: linear-gradient(135deg, #2196f3, #1976d2); color: white; margin-top: 20px;">
            <h3 style="color: white;">💡 Buyer Tips</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; margin-top: 15px;">
                <div>✓ Update your availability calendar daily</div>
                <div>✓ Respond to farmer messages promptly</div>
                <div>✓ Keep your crop prices competitive</div>
                <div>✓ Confirm bookings within 24 hours</div>
            </div>
        </div>
    </div>
</body>
</html>