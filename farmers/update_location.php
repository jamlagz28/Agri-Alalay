<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../config/database.php';
if($_SESSION['user_role'] != 'farmer') header('Location: ../login.php');

$farmer_id = $_SESSION['user_id'];
$message = '';

// Update location
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $farm_name = $_POST['farm_name'];
    
    $stmt = $pdo->prepare("UPDATE users SET latitude = ?, longitude = ?, farm_name = ? WHERE id = ?");
    if($stmt->execute([$latitude, $longitude, $farm_name, $farmer_id])) {
        $message = '<div class="message success">✅ Farm location updated successfully!</div>';
    } else {
        $message = '<div class="message error">❌ Failed to update location.</div>';
    }
}

// Get current location
$stmt = $pdo->prepare("SELECT latitude, longitude, farm_name FROM users WHERE id = ?");
$stmt->execute([$farmer_id]);
$farmer = $stmt->fetch();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Farm Location - Agri-Alalay</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #locationMap {
            height: 400px;
            width: 100%;
            border-radius: 10px;
            margin: 20px 0;
        }
        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="../index.php">🏠 Home</a>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="map_view.php">🗺️ View Locations</a>
        <a href="../logout.php">🚪 Logout</a>
    </div>
    
    <div style="max-width: 800px; margin: 40px auto;">
        <div class="card">
            <h2>📍 Set Your Farm Location</h2>
            <?php echo $message; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Farm Name</label>
                    <input type="text" name="farm_name" required value="<?php echo htmlspecialchars($farmer['farm_name'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label>Latitude</label>
                    <input type="text" name="latitude" id="latitude" required readonly value="<?php echo $farmer['latitude'] ?? ''; ?>">
                </div>
                
                <div class="form-group">
                    <label>Longitude</label>
                    <input type="text" name="longitude" id="longitude" required readonly value="<?php echo $farmer['longitude'] ?? ''; ?>">
                </div>
                
                <div id="locationMap"></div>
                
                <button type="button" class="btn-primary" onclick="getCurrentLocation()">📍 Get My Current Location</button>
                <button type="submit" class="btn-primary">💾 Save Farm Location</button>
            </form>
        </div>
    </div>
    
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        var map = L.map('locationMap').setView([8.3699, 124.8649], 14);
        
        L.tileLayer('https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
        }).addTo(map);
        
        var marker;
        
        function getCurrentLocation() {
            if(navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    var lat = position.coords.latitude;
                    var lng = position.coords.longitude;
                    
                    document.getElementById('latitude').value = lat;
                    document.getElementById('longitude').value = lng;
                    
                    if(marker) {
                        map.removeLayer(marker);
                    }
                    
                    marker = L.marker([lat, lng]).addTo(map);
                    map.setView([lat, lng], 16);
                    marker.bindPopup("Your Farm Location").openPopup();
                });
            }
        }
        
        <?php if($farmer['latitude'] && $farmer['longitude']): ?>
            var lat = <?php echo $farmer['latitude']; ?>;
            var lng = <?php echo $farmer['longitude']; ?>;
            marker = L.marker([lat, lng]).addTo(map);
            map.setView([lat, lng], 16);
        <?php endif; ?>
    </script>
</body>
</html>