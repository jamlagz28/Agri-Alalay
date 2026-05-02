<?php
session_start();
include '../config/database.php';

// Check if user is admin
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = md5($_POST['password']);
    $role = $_POST['role'];
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    
    // Additional fields based on role
    $farm_name = isset($_POST['farm_name']) ? trim($_POST['farm_name']) : null;
    $vehicle_type = isset($_POST['vehicle_type']) ? trim($_POST['vehicle_type']) : null;
    $capacity_kg = isset($_POST['capacity_kg']) ? $_POST['capacity_kg'] : null;
    
    // Check if email already exists
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);
    if($check->rowCount() > 0) {
        $error = "Email already exists!";
    } else {
        try {
            $pdo->beginTransaction();
            
            // Insert into users table
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, phone, address, farm_name, created_at) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$name, $email, $password, $role, $phone, $address, $farm_name]);
            $user_id = $pdo->lastInsertId();
            
            // Insert role-specific data
            if($role == 'buyer') {
                $bodega_name = trim($_POST['bodega_name']);
                $latitude = $_POST['latitude'];
                $longitude = $_POST['longitude'];
                $crop_type = trim($_POST['crop_type']);
                $price_per_kg = $_POST['price_per_kg'];
                
                $stmt2 = $pdo->prepare("INSERT INTO buyer_bodegas (buyer_id, bodega_name, latitude, longitude, crop_type, price_per_kg) 
                                        VALUES (?, ?, ?, ?, ?, ?)");
                $stmt2->execute([$user_id, $bodega_name, $latitude, $longitude, $crop_type, $price_per_kg]);
            }
            
            if($role == 'trucker') {
                $price_per_trip = $_POST['price_per_trip'];
                
                $stmt2 = $pdo->prepare("INSERT INTO truckers (trucker_id, vehicle_type, capacity_kg, price_per_trip) 
                                        VALUES (?, ?, ?, ?)");
                $stmt2->execute([$user_id, $vehicle_type, $capacity_kg, $price_per_trip]);
            }
            
            $pdo->commit();
            $success = "User registered successfully! Password: " . $_POST['password'];
            
            // Clear form data
            $_POST = array();
            
        } catch(Exception $e) {
            $pdo->rollBack();
            $error = "Registration failed: " . $e->getMessage();
        }
    }
}

// Get statistics
$total_farmers = $pdo->query("SELECT COUNT(*) FROM users WHERE role='farmer'")->fetchColumn();
$total_buyers = $pdo->query("SELECT COUNT(*) FROM users WHERE role='buyer'")->fetchColumn();
$total_truckers = $pdo->query("SELECT COUNT(*) FROM users WHERE role='trucker'")->fetchColumn();
$total_admins = $pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Users - Agri-Alalay Admin</title>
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
        
        .stat-card h3 {
            color: white;
            margin: 0;
            font-size: 14px;
        }
        
        .stat-card .number {
            font-size: 36px;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .role-fields {
            display: none;
            margin-top: 20px;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 10px;
        }
        
        .role-fields.active {
            display: block;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 15px;
        }
        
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
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="register_user.php" style="background: var(--secondary-green);">➕ Register User</a>
        <a href="create_announcement.php">📢 Announcement</a>
        <a href="monitor.php">👁️ Monitor</a>
        <a href="update_user.php">✏️ Update Users</a>
        <a href="manage_bookings.php">📦 Manage Bookings</a>
        <a href="../logout.php">🚪 Logout</a>
    </div>
    
    <div style="padding: 20px;">
        <h1>👥 User Registration System</h1>
        <p>Register new Farmers, Buyers, Truckers, or Admin Staff</p>
        
        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>👨‍🌾 Total Farmers</h3>
                <div class="number"><?php echo $total_farmers; ?></div>
            </div>
            <div class="stat-card">
                <h3>🏪 Total Buyers</h3>
                <div class="number"><?php echo $total_buyers; ?></div>
            </div>
            <div class="stat-card">
                <h3>🚛 Total Truckers</h3>
                <div class="number"><?php echo $total_truckers; ?></div>
            </div>
            <div class="stat-card">
                <h3>👑 Admin Staff</h3>
                <div class="number"><?php echo $total_admins; ?></div>
            </div>
        </div>
        
        <!-- Registration Form -->
        <div class="form-container">
            <h2>📝 Register New User</h2>
            
            <?php if($success): ?>
                <div class="message success">✅ <?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if($error): ?>
                <div class="message error">❌ <?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" id="registerForm">
                <!-- Basic Information -->
                <h3>Basic Information</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="name" required value="<?php echo isset($_POST['name']) ? $_POST['name'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Email Address *</label>
                        <input type="email" name="email" required value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Password *</label>
                        <input type="text" name="password" required value="<?php echo isset($_POST['password']) ? $_POST['password'] : 'password123'; ?>">
                        <small>Default: password123</small>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" name="phone" value="<?php echo isset($_POST['phone']) ? $_POST['phone'] : ''; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" rows="2"><?php echo isset($_POST['address']) ? $_POST['address'] : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Select Role *</label>
                    <select name="role" id="role" required>
                        <option value="">-- Select User Role --</option>
                        <option value="farmer" <?php echo (isset($_POST['role']) && $_POST['role'] == 'farmer') ? 'selected' : ''; ?>>👨‍🌾 Farmer</option>
                        <option value="buyer" <?php echo (isset($_POST['role']) && $_POST['role'] == 'buyer') ? 'selected' : ''; ?>>🏪 Buyer/Bodega</option>
                        <option value="trucker" <?php echo (isset($_POST['role']) && $_POST['role'] == 'trucker') ? 'selected' : ''; ?>>🚛 Trucker</option>
                        <option value="admin" <?php echo (isset($_POST['role']) && $_POST['role'] == 'admin') ? 'selected' : ''; ?>>👑 Admin Staff</option>
                    </select>
                </div>
                
                <!-- Farmer Specific Fields -->
                <div id="farmer-fields" class="role-fields">
                    <h3>🌾 Farmer Information</h3>
                    <div class="form-group">
                        <label>Farm Name</label>
                        <input type="text" name="farm_name" value="<?php echo isset($_POST['farm_name']) ? $_POST['farm_name'] : ''; ?>">
                    </div>
                </div>
                
                <!-- Buyer Specific Fields -->
                <div id="buyer-fields" class="role-fields">
                    <h3>🏪 Bodega/Buyer Information</h3>
                    <div class="form-group">
                        <label>Bodega/Store Name *</label>
                        <input type="text" name="bodega_name" id="bodega_name">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Latitude *</label>
                            <input type="text" name="latitude" id="latitude" placeholder="e.g., 8.3699">
                        </div>
                        <div class="form-group">
                            <label>Longitude *</label>
                            <input type="text" name="longitude" id="longitude" placeholder="e.g., 124.8649">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Crop Type Buying *</label>
                            <input type="text" name="crop_type" id="crop_type" placeholder="e.g., Rice, Corn, Banana">
                        </div>
                        <div class="form-group">
                            <label>Price per KG (₱) *</label>
                            <input type="number" step="0.01" name="price_per_kg" id="price_per_kg">
                        </div>
                    </div>
                    <button type="button" class="btn-secondary" onclick="getCurrentLocation()">📍 Use Current Location</button>
                </div>
                
                <!-- Trucker Specific Fields -->
                <div id="trucker-fields" class="role-fields">
                    <h3>🚛 Trucker Information</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Vehicle Type *</label>
                            <select name="vehicle_type" id="vehicle_type">
                                <option value="">Select vehicle</option>
                                <option value="6 Wheeler">6 Wheeler</option>
                                <option value="10 Wheeler">10 Wheeler</option>
                                <option value="Wing Van">Wing Van</option>
                                <option value="Pickup">Pickup Truck</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Capacity (KG) *</label>
                            <input type="number" name="capacity_kg" id="capacity_kg" placeholder="e.g., 5000">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Price per Trip (₱) *</label>
                        <input type="number" step="0.01" name="price_per_trip" id="price_per_trip">
                    </div>
                </div>
                
                <!-- Admin Fields -->
                <div id="admin-fields" class="role-fields">
                    <h3>👑 Admin Staff Information</h3>
                    <div class="form-group">
                        <label>Admin Position</label>
                        <select name="admin_position">
                            <option value="Agriculture Officer">Agriculture Officer</option>
                            <option value="Admin Assistant">Admin Assistant</option>
                            <option value="Coordinator">Coordinator</option>
                            <option value="Super Admin">Super Admin</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="btn-primary" style="width: 100%; margin-top: 20px;">✅ Register User</button>
            </form>
        </div>
        
        <!-- Recently Registered Users -->
        <div class="form-container">
            <h3>📋 Recently Registered Users</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: var(--primary-green); color: white;">
                    <tr>
                        <th style="padding: 10px;">Name</th>
                        <th>Role</th>
                        <th>Email</th>
                        <th>Registered</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $recent = $pdo->query("SELECT name, role, email, created_at FROM users ORDER BY created_at DESC LIMIT 10");
                    while($user = $recent->fetch()):
                    ?>
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 10px;"><?php echo $user['name']; ?></td>
                        <td>
                            <?php
                            $role_icon = [
                                'farmer' => '👨‍🌾',
                                'buyer' => '🏪',
                                'trucker' => '🚛',
                                'admin' => '👑'
                            ];
                            echo $role_icon[$user['role']] . ' ' . ucfirst($user['role']);
                            ?>
                        </td>
                        <td><?php echo $user['email']; ?></td>
                        <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
        // Show/hide role-specific fields
        const roleSelect = document.getElementById('role');
        const farmerFields = document.getElementById('farmer-fields');
        const buyerFields = document.getElementById('buyer-fields');
        const truckerFields = document.getElementById('trucker-fields');
        const adminFields = document.getElementById('admin-fields');
        
        roleSelect.addEventListener('change', function() {
            // Hide all
            farmerFields.classList.remove('active');
            buyerFields.classList.remove('active');
            truckerFields.classList.remove('active');
            adminFields.classList.remove('active');
            
            // Show selected
            if(this.value === 'farmer') {
                farmerFields.classList.add('active');
                setRequired('farmer', true);
            } else if(this.value === 'buyer') {
                buyerFields.classList.add('active');
                setRequired('buyer', true);
            } else if(this.value === 'trucker') {
                truckerFields.classList.add('active');
                setRequired('trucker', true);
            } else if(this.value === 'admin') {
                adminFields.classList.add('active');
                setRequired('admin', true);
            } else {
                setRequired('none', false);
            }
        });
        
        function setRequired(role, required) {
            const buyerInputs = ['bodega_name', 'latitude', 'longitude', 'crop_type', 'price_per_kg'];
            const truckerInputs = ['vehicle_type', 'capacity_kg', 'price_per_trip'];
            
            if(role === 'buyer') {
                buyerInputs.forEach(id => {
                    document.getElementById(id).required = required;
                });
            } else if(role === 'trucker') {
                truckerInputs.forEach(id => {
                    document.getElementById(id).required = required;
                });
            } else {
                buyerInputs.forEach(id => {
                    document.getElementById(id).required = false;
                });
                truckerInputs.forEach(id => {
                    document.getElementById(id).required = false;
                });
            }
        }
        
        // Get current location for buyer bodega
        function getCurrentLocation() {
            if(navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    document.getElementById('latitude').value = position.coords.latitude;
                    document.getElementById('longitude').value = position.coords.longitude;
                    alert('Location captured!');
                }, function(error) {
                    alert('Error getting location: ' + error.message);
                });
            } else {
                alert('Geolocation not supported');
            }
        }
        
        // Trigger change on page load
        if(roleSelect.value) {
            roleSelect.dispatchEvent(new Event('change'));
        }
    </script>
</body>
</html>