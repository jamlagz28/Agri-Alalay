<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

// Update booking status
if(isset($_POST['update_status'])) {
    $booking_id = $_POST['booking_id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE bookings SET status=? WHERE id=?");
    $stmt->execute([$status, $booking_id]);
    $success = "Booking status updated!";
}

// Get all bookings with details
$bookings = $pdo->query("
    SELECT b.*, 
           f.name as farmer_name,
           buyer.name as buyer_name,
           t.name as trucker_name
    FROM bookings b
    LEFT JOIN users f ON b.farmer_id = f.id
    LEFT JOIN users buyer ON b.buyer_id = buyer.id
    LEFT JOIN users t ON b.trucker_id = t.id
    ORDER BY b.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Bookings - Agri-Alalay Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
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
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="register_user.php">➕ Register User</a>
        <a href="manage_bookings.php" style="background: var(--secondary-green);">📦 Manage Bookings</a>
        <a href="../logout.php">🚪 Logout</a>
    </div>
    
    <div style="padding: 20px;">
        <h1>📦 Booking & Transaction Monitoring</h1>
        
        <?php if(isset($success)): ?>
            <div class="message success">✅ <?php echo $success; ?></div>
        <?php endif; ?>
        
        <div class="card">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: var(--primary-green); color: white;">
                    <tr>
                        <th style="padding: 10px;">Booking #</th>
                        <th>Farmer</th>
                        <th>Buyer</th>
                        <th>Trucker</th>
                        <th>Crop</th>
                        <th>Qty (kg)</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($booking = $bookings->fetch()): ?>
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 10px;"><?php echo $booking['booking_no']; ?></td>
                        <td><?php echo $booking['farmer_name']; ?></td>
                        <td><?php echo $booking['buyer_name'] ?: '-'; ?></td>
                        <td><?php echo $booking['trucker_name'] ?: '-'; ?></td>
                        <td><?php echo $booking['crop_type']; ?></td>
                        <td><?php echo number_format($booking['quantity_kg']); ?></td>
                        <td>₱<?php echo number_format($booking['total_price'], 2); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo $booking['status']; ?>">
                                <?php echo strtoupper($booking['status']); ?>
                            </span>
                        </td>
                        <td><?php echo $booking['booking_date']; ?></td>
                        <td>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                <select name="status" onchange="this.form.submit()">
                                    <option value="">Update Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="confirmed">Confirmed</option>
                                    <option value="completed">Completed</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                                <input type="hidden" name="update_status" value="1">
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>