<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../config/database.php';

if($_SESSION['user_role'] != 'trucker') header('Location: ../login.php');
$trucker_id = $_SESSION['user_id'];

// Get trucker info
$stmt = $pdo->prepare("SELECT * FROM truckers WHERE trucker_id = ?");
$stmt->execute([$trucker_id]);
$trucker = $stmt->fetch();

// Get bookings for this trucker
$stmt = $pdo->prepare("SELECT b.*, u.name as farmer_name, u.phone as farmer_phone, u.address as farm_address
                       FROM bookings b 
                       JOIN users u ON b.farmer_id = u.id 
                       WHERE b.trucker_id = ? 
                       ORDER BY b.created_at DESC 
                       LIMIT 10");
$stmt->execute([$trucker_id]);
$bookings = $stmt->fetchAll();

// Get statistics
$total_deliveries = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE trucker_id = ?");
$total_deliveries->execute([$trucker_id]);
$total_deliveries_count = $total_deliveries->fetchColumn();

$completed_deliveries = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE trucker_id = ? AND status = 'completed'");
$completed_deliveries->execute([$trucker_id]);
$completed_deliveries_count = $completed_deliveries->fetchColumn();

$total_cargo = $pdo->prepare("SELECT SUM(quantity_kg) FROM bookings WHERE trucker_id = ? AND status = 'completed'");
$total_cargo->execute([$trucker_id]);
$total_cargo_delivered = $total_cargo->fetchColumn();

// Check today's availability
$today = date('Y-m-d');
$stmt = $pdo->prepare("SELECT * FROM availability WHERE user_id = ? AND available_date = ?");
$stmt->execute([$trucker_id, $today]);
$available_today = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trucker Dashboard - Agri-Alalay</title>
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
            background: linear-gradient(135deg, var(--soil-brown), var(--dark-brown));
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
        
        .availability-card {
            background: #f9f9f9;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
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
        
        .booking-item {
            border-bottom: 1px solid #ddd;
            padding: 15px;
            transition: all 0.3s;
        }
        
        .booking-item:hover {
            background: #f5f5f5;
        }
        
        .delivery-card {
            background: white;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .today-status {
            font-size: 18px;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .btn-success {
            background: #4caf50;
            color: white;
            padding: 10px 20px;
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
        <a href="../index.php">🏠 Home</a>
        <a href="../announcements.php">📢 Announcements</a>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="messages.php">💬 Messages</a>
        <a href="set_availability.php">📅 Set Availability</a>
        <a href="update_password.php">🔑 Update Password</a>
        <a href="../logout.php">🚪 Logout</a>
    </div>
    
    <div style="padding: 20px;">
        <h1>Welcome, <?php echo $_SESSION['user_name']; ?>! 🚛</h1>
        <p style="color: #666; margin-bottom: 30px;">Manage your deliveries, track bookings, and connect with farmers.</p>
        
        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3 style="color: white;">📦 Total Deliveries</h3>
                <div class="number"><?php echo $total_deliveries_count; ?></div>
            </div>
            <div class="stat-card">
                <h3 style="color: white;">✅ Completed Trips</h3>
                <div class="number"><?php echo $completed_deliveries_count; ?></div>
            </div>
            <div class="stat-card">
                <h3 style="color: white;">🌾 Cargo Delivered (kg)</h3>
                <div class="number"><?php echo number_format($total_cargo_delivered ?: 0); ?></div>
            </div>
        </div>
        
        <div class="dashboard-grid">
            <!-- Truck Information -->
            <div class="card">
                <h3>🚛 My Truck Information</h3>
                <?php if($trucker): ?>
                    <div style="background: #f9f9f9; border-radius: 10px; padding: 15px;">
                        <p><strong>Vehicle Type:</strong> <?php echo $trucker['vehicle_type']; ?></p>
                        <p><strong>Capacity:</strong> <?php echo number_format($trucker['capacity_kg']); ?> kg</p>
                        <p><strong>Rate per Trip:</strong> ₱<?php echo number_format($trucker['price_per_trip'], 2); ?></p>
                        <div class="action-buttons" style="margin-top: 15px;">
                            <a href="update_truck_info.php" class="btn-secondary">✏️ Update Info</a>
                        </div>
                    </div>
                <?php else: ?>
                    <p>No truck information set yet.</p>
                    <a href="setup_truck.php" class="btn-primary">Setup Truck Info</a>
                <?php endif; ?>
            </div>
            
            <!-- Today's Availability -->
            <div class="card">
                <h3>📅 Today's Availability</h3>
                <div class="availability-card">
                    <?php if($available_today && $available_today['is_available']): ?>
                        <div class="today-status" style="color: #4caf50;">✅ Available for Deliveries Today</div>
                        <p>You are marked as available. Farmers can book you today.</p>
                    <?php else: ?>
                        <div class="today-status" style="color: #f44336;">❌ Not Available Today</div>
                        <p>Mark yourself available to receive booking requests.</p>
                        <a href="set_availability.php" class="btn-success">Set Availability →</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Today's Deliveries -->
        <div class="card" style="margin-top: 20px;">
            <h3>📋 Today's Scheduled Deliveries</h3>
            <?php
            $stmt = $pdo->prepare("SELECT b.*, u.name as farmer_name, u.phone as farmer_phone, u.address as farm_address
                                   FROM bookings b 
                                   JOIN users u ON b.farmer_id = u.id 
                                   WHERE b.trucker_id = ? AND b.booking_date = ? AND b.status != 'cancelled'
                                   ORDER BY b.created_at DESC");
            $stmt->execute([$trucker_id, $today]);
            $today_deliveries = $stmt->fetchAll();
            ?>
            
            <?php if(count($today_deliveries) > 0): ?>
                <?php foreach($today_deliveries as $delivery): ?>
                <div class="delivery-card">
                    <div style="display: flex; justify-content: space-between; align-items: start;">
                        <div>
                            <strong>Booking #: <?php echo $delivery['booking_no']; ?></strong>
                            <span class="status-badge status-<?php echo $delivery['status']; ?>" style="margin-left: 10px;">
                                <?php echo strtoupper($delivery['status']); ?>
                            </span>
                        </div>
                        <a href="../farmers/get_directions.php?lat=<?php echo $delivery['latitude']; ?>&lng=<?php echo $delivery['longitude']; ?>" 
                           class="btn-primary" style="padding: 5px 15px; font-size: 12px;">🗺️ Navigate</a>
                    </div>
                    <div style="margin-top: 10px;">
                        <p><strong>Farmer:</strong> <?php echo $delivery['farmer_name']; ?> (<?php echo $delivery['farmer_phone']; ?>)</p>
                        <p><strong>Farm Location:</strong> <?php echo $delivery['farm_address']; ?></p>
                        <p><strong>Crop:</strong> <?php echo $delivery['crop_type']; ?> | 
                           <strong>Quantity:</strong> <?php echo number_format($delivery['quantity_kg']); ?> kg</p>
                        <p><strong>Delivery Date:</strong> <?php echo date('F d, Y', strtotime($delivery['booking_date'])); ?></p>
                    </div>
                    <div class="action-buttons" style="margin-top: 10px;">
                        <a href="update_delivery_status.php?id=<?php echo $delivery['id']; ?>" class="btn-secondary">Update Status</a>
                        <a href="messages.php" class="btn-primary">💬 Message Farmer</a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center; padding: 40px; color: #666;">No deliveries scheduled for today.</p>
                <p style="text-align: center;">
                    <a href="set_availability.php" class="btn-primary" style="display: inline-block;">Set Future Availability →</a>
                </p>
            <?php endif; ?>
        </div>
        
        <!-- Upcoming Deliveries -->
        <div class="card" style="margin-top: 20px;">
            <h3>📅 Upcoming Deliveries</h3>
            <?php
            $stmt = $pdo->prepare("SELECT b.*, u.name as farmer_name, u.phone as farmer_phone
                                   FROM bookings b 
                                   JOIN users u ON b.farmer_id = u.id 
                                   WHERE b.trucker_id = ? AND b.booking_date > ? AND b.status != 'cancelled'
                                   ORDER BY b.booking_date ASC 
                                   LIMIT 5");
            $stmt->execute([$trucker_id, $today]);
            $upcoming_deliveries = $stmt->fetchAll();
            ?>
            
            <?php if(count($upcoming_deliveries) > 0): ?>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead style="background: var(--soil-brown); color: white;">
                        <tr>
                            <th style="padding: 10px;">Date</th>
                            <th>Farmer</th>
                            <th>Crop</th>
                            <th>Qty (kg)</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($upcoming_deliveries as $delivery): ?>
                        <tr class="booking-item">
                            <td style="padding: 10px;"><?php echo date('M d, Y', strtotime($delivery['booking_date'])); ?></td>
                            <td><?php echo $delivery['farmer_name']; ?></td>
                            <td><?php echo $delivery['crop_type']; ?></td>
                            <td><?php echo number_format($delivery['quantity_kg']); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $delivery['status']; ?>">
                                    <?php echo strtoupper($delivery['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; padding: 20px; color: #666;">No upcoming deliveries scheduled.</p>
            <?php endif; ?>
        </div>
        
        <!-- Recent Deliveries History -->
        <div class="card" style="margin-top: 20px;">
            <h3>📜 Recent Deliveries History</h3>
            <?php if(count($bookings) > 0): ?>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead style="background: #ddd;">
                        <tr>
                            <th style="padding: 10px;">Booking #</th>
                            <th>Farmer</th>
                            <th>Crop</th>
                            <th>Qty</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($bookings as $booking): ?>
                        <tr class="booking-item">
                            <td style="padding: 10px;"><?php echo $booking['booking_no']; ?></td>
                            <td><?php echo $booking['farmer_name']; ?></td>
                            <td><?php echo $booking['crop_type']; ?></td>
                            <td><?php echo number_format($booking['quantity_kg']); ?> kg</td>
                            <td><?php echo date('M d, Y', strtotime($booking['booking_date'])); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $booking['status']; ?>">
                                    <?php echo strtoupper($booking['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; padding: 20px; color: #666;">No delivery history yet.</p>
            <?php endif; ?>
        </div>
        
        <!-- Quick Tips -->
        <div class="card" style="background: linear-gradient(135deg, var(--soil-brown), var(--dark-brown)); color: white; margin-top: 20px;">
            <h3 style="color: white;">💡 Trucker Tips</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; margin-top: 15px;">
                <div>✓ Mark your availability at least 3 days in advance</div>
                <div>✓ Communicate with farmers about pickup times</div>
                <div>✓ Update delivery status as you complete trips</div>
                <div>✓ Keep your vehicle information up to date</div>
            </div>
        </div>
    </div>
</body>
</html>