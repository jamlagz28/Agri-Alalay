<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../config/database.php';
if($_SESSION['user_role'] != 'farmer') header('Location: ../login.php');

// Get all buyer bodegas with their locations
$stmt = $pdo->query("SELECT bb.*, u.name as buyer_name, u.phone as buyer_phone, u.email as buyer_email 
                     FROM buyer_bodegas bb 
                     JOIN users u ON bb.buyer_id = u.id 
                     WHERE bb.latitude IS NOT NULL AND bb.longitude IS NOT NULL");
$buyers = $stmt->fetchAll();

// Get truckers with locations
$stmt_truckers = $pdo->query("SELECT t.*, u.name as trucker_name, u.phone as trucker_phone 
                              FROM truckers t 
                              JOIN users u ON t.trucker_id = u.id");
$truckers = $stmt_truckers->fetchAll();

// Get farmer's location if available
$farmer_id = $_SESSION['user_id'];
$stmt_farmer = $pdo->prepare("SELECT latitude, longitude, farm_name FROM users WHERE id = ?");
$stmt_farmer->execute([$farmer_id]);
$farmer = $stmt_farmer->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buyer & Trucker Locations - Agri-Alalay</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css" />
    <style>
        .map-container {
            width: 100%;
            height: 550px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            margin: 20px 0;
        }
        
        .buyer-list {
            max-height: 400px;
            overflow-y: auto;
        }
        
        .buyer-item {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .buyer-item:hover {
            background: #f0f0f0;
        }
        
        .buyer-item.selected {
            background: var(--secondary-green);
            color: white;
        }
        
        .buyer-item.selected h4 {
            color: white;
        }
        
        .route-panel {
            background: white;
            padding: 15px;
            border-radius: 10px;
            margin-top: 15px;
        }
        
        .btn-route {
            background: var(--primary-green);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            margin-top: 10px;
        }
        
        .legend {
            background: white;
            padding: 10px 15px;
            border-radius: 10px;
            position: absolute;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            font-size: 12px;
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            margin: 5px 0;
        }
        
        .legend-color {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            margin-right: 8px;
        }
        
        .legend-color.buyer { background: #ff4444; }
        .legend-color.trucker { background: #2196f3; }
        .legend-color.farmer { background: #4caf50; }
        
        .location-status {
            background: #f9f9f9;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 15px;
        }
        
        @media (max-width: 768px) {
            .map-container {
                height: 400px;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="../index.php">🏠 Home</a>
        <a href="../announcements.php">📢 Announcements</a>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="map_view.php" style="background: var(--secondary-green);">🗺️ View Locations</a>
        <a href="book_buyer.php">📦 Book Buyer</a>
        <a href="book_trucker.php">🚛 Book Trucker</a>
        <a href="messages.php">💬 Messages</a>
        <a href="update_password.php">🔑 Update Password</a>
        <a href="../logout.php">🚪 Logout</a>
    </div>
    
    <div style="padding: 20px;">
        <h1>🗺️ Buyer & Trucker Locations</h1>
        <p>View all buyers and truckers on the map. Click on markers to book transactions or get directions.</p>
        
        <!-- Location Status -->
        <div class="location-status">
            <?php if($farmer && $farmer['latitude'] && $farmer['longitude']): ?>
                <span style="color: green;">✅ Your farm location is set!</span>
                <a href="update_location.php" class="btn-secondary" style="margin-left: 10px;">✏️ Update Location</a>
            <?php else: ?>
                <span style="color: orange;">⚠️ Your farm location is not set. </span>
                <a href="update_location.php" class="btn-primary" style="margin-left: 10px;">📍 Set Your Farm Location</a>
            <?php endif; ?>
        </div>
        
        <div class="dashboard-grid">
            <!-- Map Section -->
            <div style="grid-column: span 2;">
                <div id="map" class="map-container"></div>
            </div>
            
            <!-- Buyer List Section -->
            <div class="card">
                <h3>🏪 Buyers & Bodegas</h3>
                <div class="buyer-list">
                    <?php if(count($buyers) > 0): ?>
                        <?php foreach($buyers as $buyer): ?>
                            <div class="buyer-item" onclick="focusOnBuyer(<?php echo $buyer['latitude']; ?>, <?php echo $buyer['longitude']; ?>, <?php echo $buyer['buyer_id']; ?>)">
                                <h4>🏪 <?php echo htmlspecialchars($buyer['bodega_name']); ?></h4>
                                <p><strong>Buyer:</strong> <?php echo htmlspecialchars($buyer['buyer_name']); ?></p>
                                <p><strong>Crop:</strong> <?php echo htmlspecialchars($buyer['crop_type']); ?> | 
                                   <strong>Price:</strong> ₱<?php echo number_format($buyer['price_per_kg'], 2); ?>/kg</p>
                                <p><strong>Contact:</strong> <?php echo htmlspecialchars($buyer['buyer_phone']); ?></p>
                                <div style="margin-top: 5px;">
                                    <button onclick="event.stopPropagation(); window.location.href='get_directions.php?lat=<?php echo $buyer['latitude']; ?>&lng=<?php echo $buyer['longitude']; ?>&type=buyer'" 
                                            class="btn-primary" style="padding: 5px 10px; font-size: 12px;">🗺️ Directions</button>
                                    <button onclick="event.stopPropagation(); window.location.href='book_buyer.php?buyer_id=<?php echo $buyer['buyer_id']; ?>'" 
                                            class="btn-secondary" style="padding: 5px 10px; font-size: 12px;">📦 Book Now</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No buyers registered yet.</p>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Trucker List Section -->
            <div class="card">
                <h3>🚛 Available Truckers</h3>
                <div class="buyer-list">
                    <?php if(count($truckers) > 0): ?>
                        <?php foreach($truckers as $trucker): ?>
                            <div class="buyer-item" onclick="focusOnTrucker(<?php echo $trucker['trucker_id']; ?>)">
                                <h4>🚛 <?php echo htmlspecialchars($trucker['trucker_name']); ?></h4>
                                <p><strong>Vehicle:</strong> <?php echo htmlspecialchars($trucker['vehicle_type']); ?></p>
                                <p><strong>Capacity:</strong> <?php echo number_format($trucker['capacity_kg']); ?> kg</p>
                                <p><strong>Rate:</strong> ₱<?php echo number_format($trucker['price_per_trip'], 2); ?>/trip</p>
                                <p><strong>Contact:</strong> <?php echo htmlspecialchars($trucker['trucker_phone']); ?></p>
                                <div style="margin-top: 5px;">
                                    <button onclick="event.stopPropagation(); window.location.href='messages.php?trucker_id=<?php echo $trucker['trucker_id']; ?>'" 
                                            class="btn-primary" style="padding: 5px 10px; font-size: 12px;">💬 Message</button>
                                    <button onclick="event.stopPropagation(); window.location.href='book_trucker.php?trucker_id=<?php echo $trucker['trucker_id']; ?>'" 
                                            class="btn-secondary" style="padding: 5px 10px; font-size: 12px;">📦 Book</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No truckers registered yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Route Panel -->
        <div class="route-panel" id="routePanel" style="display: none;">
            <h3>🗺️ Route Information</h3>
            <div id="routeInfo"></div>
            <button class="btn-route" onclick="clearRoute()">Clear Route</button>
        </div>
    </div>
    
    <!-- Leaflet JavaScript -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>
    
    <script>
        // Initialize map centered on Manolo Fortich
        var map = L.map('map').setView([8.3699, 124.8649], 13);
        
        // Add Satellite Tile Layer
        L.tileLayer('https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
            attribution: '&copy; <a href="https://www.google.com/maps">Google Satellite</a> | Agri-Alalay'
        }).addTo(map);
        
        // Custom icons
        var buyerIcon = L.divIcon({
            className: 'custom-div-icon',
            html: '<div style="background-color: #ff4444; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.3);"><span style="color: white; font-size: 18px;">🏪</span></div>',
            iconSize: [35, 35],
            popupAnchor: [0, -17]
        });
        
        var truckerIcon = L.divIcon({
            className: 'custom-div-icon',
            html: '<div style="background-color: #2196f3; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.3);"><span style="color: white; font-size: 18px;">🚛</span></div>',
            iconSize: [35, 35],
            popupAnchor: [0, -17]
        });
        
        var farmerIcon = L.divIcon({
            className: 'custom-div-icon',
            html: '<div style="background-color: #4caf50; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.3);"><span style="color: white; font-size: 18px;">🌾</span></div>',
            iconSize: [35, 35],
            popupAnchor: [0, -17]
        });
        
        // Store markers and routing control
        var buyerMarkers = [];
        var truckerMarkers = [];
        var routingControl = null;
        
        // Buyer data from PHP
        var buyers = <?php echo json_encode($buyers); ?>;
        
        // Add buyer markers
        buyers.forEach(function(buyer) {
            if(buyer.latitude && buyer.longitude) {
                var marker = L.marker([parseFloat(buyer.latitude), parseFloat(buyer.longitude)], {icon: buyerIcon})
                    .bindPopup(`
                        <div style="min-width: 250px;">
                            <h4 style="color: #2E7D32; margin: 0 0 10px 0;">🏪 ${buyer.bodega_name}</h4>
                            <p style="margin: 5px 0;"><strong>Buyer:</strong> ${buyer.buyer_name}</p>
                            <p style="margin: 5px 0;"><strong>Crop Buying:</strong> ${buyer.crop_type}</p>
                            <p style="margin: 5px 0;"><strong>Price:</strong> ₱${parseFloat(buyer.price_per_kg).toLocaleString()}/kg</p>
                            <p style="margin: 5px 0;"><strong>Contact:</strong> ${buyer.buyer_phone || 'N/A'}</p>
                            <hr>
                            <button onclick="window.location.href='book_buyer.php?buyer_id=${buyer.buyer_id}'" 
                                    style="background: #4CAF50; color: white; border: none; padding: 8px 12px; border-radius: 5px; cursor: pointer; margin: 5px;">
                                📦 Book Transaction
                            </button>
                            <button onclick="getDirectionsTo(${buyer.latitude}, ${buyer.longitude})" 
                                    style="background: #2196f3; color: white; border: none; padding: 8px 12px; border-radius: 5px; cursor: pointer; margin: 5px;">
                                🗺️ Get Directions
                            </button>
                        </div>
                    `)
                    .addTo(map);
                buyerMarkers.push(marker);
            }
        });
        
        // Add farmer location marker if available
        <?php if($farmer && $farmer['latitude'] && $farmer['longitude']): ?>
            var farmerLat = <?php echo $farmer['latitude']; ?>;
            var farmerLng = <?php echo $farmer['longitude']; ?>;
            var farmerMarker = L.marker([farmerLat, farmerLng], {icon: farmerIcon})
                .bindPopup(`
                    <div>
                        <h4>🌾 Your Farm</h4>
                        <p><?php echo htmlspecialchars($farmer['farm_name'] ?: 'My Farm'); ?></p>
                        <button onclick="window.location.href='update_location.php'" style="background: #4CAF50; color: white; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer;">
                            ✏️ Update Location
                        </button>
                    </div>
                `)
                .addTo(map);
        <?php endif; ?>
        
        // Add scale bar
        L.control.scale({metric: true, imperial: false}).addTo(map);
        
        // Add search control
        var geocoder = L.Control.geocoder({
            defaultMarkGeocode: false,
            placeholder: 'Search Manolo Fortich...',
            errorMessage: 'Location not found'
        }).on('markgeocode', function(e) {
            var center = e.geocode.center;
            map.setView(center, 15);
            L.marker(center).addTo(map)
                .bindPopup(e.geocode.name)
                .openPopup();
        }).addTo(map);
        
        // Add legend
        var legend = L.control({position: 'bottomright'});
        legend.onAdd = function(map) {
            var div = L.DomUtil.create('div', 'legend');
            div.innerHTML = `
                <div style="background: white; padding: 10px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
                    <strong>📍 Legend</strong>
                    <div class="legend-item"><div class="legend-color buyer"></div> Buyers/Bodegas</div>
                    <div class="legend-item"><div class="legend-color trucker"></div> Truckers</div>
                    <div class="legend-item"><div class="legend-color farmer"></div> Your Farm</div>
                    <hr>
                    <small>Click on markers for details</small>
                </div>
            `;
            return div;
        };
        legend.addTo(map);
        
        // Function to focus on a buyer
        function focusOnBuyer(lat, lng, buyerId) {
            map.setView([lat, lng], 16);
            // Find and open popup for this buyer
            buyerMarkers.forEach(function(marker) {
                var markerLatLng = marker.getLatLng();
                if(markerLatLng.lat === lat && markerLatLng.lng === lng) {
                    marker.openPopup();
                }
            });
        }
        
        // Function to get directions
        function getDirectionsTo(destLat, destLng) {
            <?php if($farmer && $farmer['latitude'] && $farmer['longitude']): ?>
                var startLat = <?php echo $farmer['latitude']; ?>;
                var startLng = <?php echo $farmer['longitude']; ?>;
                
                // Remove existing routing control
                if(routingControl) {
                    map.removeControl(routingControl);
                }
                
                // Add new routing control
                routingControl = L.Routing.control({
                    waypoints: [
                        L.latLng(startLat, startLng),
                        L.latLng(destLat, destLng)
                    ],
                    routeWhileDragging: true,
                    showAlternatives: true,
                    lineOptions: {
                        styles: [{color: '#2E7D32', weight: 6, opacity: 0.8}]
                    },
                    altLineOptions: {
                        styles: [{color: '#8D6E63', weight: 4, opacity: 0.6}]
                    }
                }).addTo(map);
                
                document.getElementById('routePanel').style.display = 'block';
                document.getElementById('routeInfo').innerHTML = '<p>✅ Route calculated! Follow the highlighted path.</p>';
                
                // Fit bounds to show the entire route
                setTimeout(function() {
                    var bounds = L.latLngBounds([startLat, startLng], [destLat, destLng]);
                    map.fitBounds(bounds);
                }, 500);
                
            <?php else: ?>
                alert('Please set your farm location first in your profile!');
                window.location.href = 'update_location.php';
            <?php endif; ?>
        }
        
        // Function to clear route
        function clearRoute() {
            if(routingControl) {
                map.removeControl(routingControl);
                routingControl = null;
            }
            document.getElementById('routePanel').style.display = 'none';
        }
        
        // Trucker data
        var truckers = <?php echo json_encode($truckers); ?>;
        var truckerMarkersList = [];
        
        // Add trucker markers (note: truckers may not have coordinates in this version)
        // For truckers without coordinates, just show in list
        console.log('Map loaded with ' + buyerMarkers.length + ' buyers');
    </script>
</body>
</html>