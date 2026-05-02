<?php
include '../config/database.php';
if($_SESSION['user_role'] != 'farmer') header('Location: ../login.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $booking_no = 'AGRI-' . time() . rand(100, 999);
    $stmt = $pdo->prepare("INSERT INTO bookings (booking_no, farmer_id, buyer_id, crop_type, quantity_kg, total_price, booking_date) 
                           VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $booking_no,
        $_SESSION['user_id'],
        $_POST['buyer_id'],
        $_POST['crop_type'],
        $_POST['quantity'],
        $_POST['total_price'],
        $_POST['booking_date']
    ]);
    
    $success = "Booking successful! Your booking number is: " . $booking_no;
}

$stmt = $pdo->query("SELECT u.id, u.name, bb.crop_type, bb.price_per_kg 
                     FROM users u 
                     JOIN buyer_bodegas bb ON u.id = bb.buyer_id 
                     WHERE u.role = 'buyer'");
$buyers = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Buyer - Agri-Alalay</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="navbar">
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="book_buyer.php">📦 Book Buyer</a>
        <a href="book_trucker.php">🚛 Book Trucker</a>
        <a href="../logout.php">🚪 Logout</a>
    </div>
    
    <div style="max-width: 600px; margin: 40px auto;">
        <div class="card">
            <h2>📦 Book a Buyer Transaction</h2>
            <?php if(isset($success)) echo "<p style='color: green;'>{$success}</p>"; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Select Buyer</label>
                    <select name="buyer_id" required>
                        <option value="">Choose a buyer...</option>
                        <?php foreach($buyers as $buyer): ?>
                        <option value="<?php echo $buyer['id']; ?>">
                            <?php echo $buyer['name']; ?> - <?php echo $buyer['crop_type']; ?> (₱<?php echo $buyer['price_per_kg']; ?>/kg)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Crop Type</label>
                    <input type="text" name="crop_type" required>
                </div>
                
                <div class="form-group">
                    <label>Quantity (kg)</label>
                    <input type="number" name="quantity" id="quantity" required onchange="calculateTotal()">
                </div>
                
                <div class="form-group">
                    <label>Price per kg</label>
                    <input type="text" id="price_per_kg" readonly>
                </div>
                
                <div class="form-group">
                    <label>Total Price</label>
                    <input type="text" name="total_price" id="total_price" readonly>
                </div>
                
                <div class="form-group">
                    <label>Booking Date</label>
                    <input type="date" name="booking_date" required>
                </div>
                
                <button type="submit" class="btn-primary">Confirm Booking</button>
            </form>
        </div>
    </div>
    
    <script>
        function calculateTotal() {
            let qty = document.getElementById('quantity').value;
            let price = document.getElementById('price_per_kg').value;
            document.getElementById('total_price').value = qty * price;
        }
    </script>
</body>
</html>