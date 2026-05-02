<?php
// Start session only if needed for this page
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agri-Alalay - Agricultural Marketing Platform | Manolo Fortich, Bukidnon</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
    <style>
        :root {
            --primary-green: #2E7D32;
            --secondary-green: #4CAF50;
            --soil-brown: #8D6E63;
            --dark-brown: #5D4037;
            --cream: #FFF3E0;
            --leaf-accent: #81C784;
            --warning-red: #f44336;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Open Sans', 'Lato', sans-serif;
            background: var(--cream);
            color: #333;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', 'Montserrat', sans-serif;
            color: var(--primary-green);
        }
        
        .btn-primary {
            background: var(--primary-green);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.3s, background 0.3s;
        }
        
        .btn-primary:hover {
            background: var(--secondary-green);
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: var(--soil-brown);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        
        .card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-left: 5px solid var(--secondary-green);
            transition: transform 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .navbar {
            background: var(--primary-green);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .navbar .logo {
            color: white;
            font-size: 24px;
            font-weight: bold;
            text-decoration: none;
        }
        
        .navbar .nav-links {
            display: flex;
            gap: 20px;
        }
        
        .navbar a {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .navbar a:hover {
            background: var(--secondary-green);
        }
        
        .hero {
            min-height: 400px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        
        .announcement {
            transition: all 0.3s;
        }
        
        .announcement:hover {
            background: #f5f5f5;
            padding-left: 15px;
        }
        
        footer {
            background: var(--dark-brown);
            color: white;
            text-align: center;
            padding: 30px;
            margin-top: 40px;
        }
        
        /* Map Container Styles */
        .map-container {
            width: 100%;
            height: 500px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            margin: 20px 0;
        }
        
        .map-section {
            background: white;
            padding: 30px 20px;
            margin: 20px 0;
        }
        
        .map-header {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .map-stats {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .map-stat-item {
            background: var(--primary-green);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 14px;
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
        .legend-color.farmer { background: #4caf50; }
        .legend-color.trucker { background: #2196f3; }
        
        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            .navbar {
                flex-direction: column;
                gap: 10px;
            }
            .hero h1 {
                font-size: 32px;
            }
            .map-container {
                height: 400px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <div class="navbar">
        <a href="index.php" class="logo">🌾 Agri-Alalay</a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="#about">About</a>
            <a href="#features">Features</a>
            <a href="#map-section">Map</a>
            <a href="announcements.php">Announcements</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <?php if($_SESSION['user_role'] == 'farmer'): ?>
                    <a href="farmers/dashboard.php">Dashboard</a>
                <?php elseif($_SESSION['user_role'] == 'buyer'): ?>
                    <a href="buyers/dashboard.php">Dashboard</a>
                <?php elseif($_SESSION['user_role'] == 'trucker'): ?>
                    <a href="truckers/dashboard.php">Dashboard</a>
                <?php elseif($_SESSION['user_role'] == 'admin'): ?>
                    <a href="admin/dashboard.php">Admin Panel</a>
                <?php endif; ?>
                <a href="logout.php">Logout (<?php echo $_SESSION['user_name']; ?>)</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="landing-page">
        <!-- Hero Section -->
        <div class="hero" style="background: linear-gradient(135deg, var(--primary-green), var(--secondary-green)); color: white;">
            <h1 style="color: white; font-size: 48px; margin-bottom: 20px;">🌾 Agri-Alalay</h1>
            <p style="font-size: 24px; margin: 20px 0;">Connecting Farmers, Buyers & Truckers in Manolo Fortich, Bukidnon</p>
            <p style="font-size: 18px; margin-bottom: 30px;">An internet-based marketing solution for convenient harvest disposal</p>
            <a href="login.php" class="btn-primary" style="display: inline-block; margin: 10px;">🚀 Get Started</a>
            <a href="#features" class="btn-secondary" style="display: inline-block; margin: 10px;">Learn More</a>
        </div>

        <!-- Map Section with Leaflet Satellite -->
        <div id="map-section" class="map-section">
            <div class="map-header">
                <h2 style="font-size: 36px; margin-bottom: 10px;">🗺️ Agricultural Map of Manolo Fortich</h2>
                <p>View locations of buyers, farmers, and truckers in real-time</p>
            </div>
            <div class="map-stats">
                <div class="map-stat-item">🏪 Buyers: <span id="buyerCount">0</span></div>
                <div class="map-stat-item">👨‍🌾 Active Farmers: <span id="farmerCount">0</span></div>
                <div class="map-stat-item">🚛 Available Truckers: <span id="truckerCount">0</span></div>
            </div>
            <div id="map" class="map-container"></div>
            <div style="text-align: center; margin-top: 15px;">
                <p>📍 <strong>Manolo Fortich, Bukidnon</strong> - Agricultural Hub | Click on markers for details</p>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="<?php echo $_SESSION['user_role']; ?>/map_view.php" class="btn-primary" style="margin-top: 10px;">🗺️ Open Detailed Map →</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Features Section -->
        <div id="features" style="padding: 50px 20px; text-align: center;">
            <h2 style="font-size: 36px; margin-bottom: 40px;">✨ Key Features</h2>
            <div class="dashboard-grid">
                <div class="card">
                    <div style="font-size: 48px;">🗺️</div>
                    <h3>Satellite Map Navigation</h3>
                    <p>View real-time locations of buyers, farmers, and truckers on high-resolution satellite maps</p>
                </div>
                <div class="card">
                    <div style="font-size: 48px;">📦</div>
                    <h3>Easy Booking System</h3>
                    <p>Book buyer and trucker transactions in advance with digital receipts</p>
                </div>
                <div class="card">
                    <div style="font-size: 48px;">💬</div>
                    <h3>Built-in Messaging</h3>
                    <p>Communicate directly with buyers and truckers like Messenger</p>
                </div>
                <div class="card">
                    <div style="font-size: 48px;">📢</div>
                    <h3>Real-time Updates</h3>
                    <p>Receive announcements from Municipal Agriculture Office</p>
                </div>
            </div>
        </div>

        <!-- Agricultural Dashboard -->
        <div style="background: white; padding: 50px 20px;">
            <h2 style="text-align: center; font-size: 36px; margin-bottom: 40px;">📊 Agricultural Dashboard</h2>
            <div class="dashboard-grid">
                <div class="card">
                    <h3>📊 Today's Market Prices</h3>
                    <?php
                    // Check if database connection exists
                    try {
                        include 'config/database.php';
                        $stmt = $pdo->query("SELECT crop_type, price_per_kg FROM buyer_bodegas GROUP BY crop_type LIMIT 5");
                        if($stmt->rowCount() > 0) {
                            while($row = $stmt->fetch()) {
                                echo "<p><strong>{$row['crop_type']}</strong>: ₱" . number_format($row['price_per_kg'], 2) . "/kg</p>";
                            }
                        } else {
                            echo "<p>📭 No market prices available yet.</p>";
                            echo "<p><small>Buyers will post their prices here.</small></p>";
                        }
                    } catch(Exception $e) {
                        echo "<p>🔧 Market prices will be displayed here once available.</p>";
                    }
                    ?>
                </div>
                <div class="card">
                    <h3>🚛 Active Truckers Today</h3>
                    <?php
                    try {
                        $stmt = $pdo->query("SELECT COUNT(DISTINCT trucker_id) as count FROM truckers");
                        $count = $stmt->fetch();
                        echo "<p style='font-size: 48px; color: var(--primary-green);'>{$count['count']}</p>";
                        echo "<p>Truckers ready for delivery</p>";
                    } catch(Exception $e) {
                        echo "<p style='font-size: 48px; color: var(--primary-green);'>0</p>";
                        echo "<p>No truckers registered yet.</p>";
                    }
                    ?>
                </div>
                <div class="card">
                    <h3>👨‍🌾 Registered Farmers</h3>
                    <?php
                    try {
                        $stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE role='farmer'");
                        $count = $stmt->fetch();
                        echo "<p style='font-size: 48px; color: var(--primary-green);'>{$count['count']}</p>";
                        echo "<p>Farmers in Manolo Fortich</p>";
                    } catch(Exception $e) {
                        echo "<p style='font-size: 48px; color: var(--primary-green);'>0</p>";
                    }
                    ?>
                </div>
                <div class="card">
                    <h3>📈 Harvest vs Sold (30 days)</h3>
                    <canvas id="harvestChart" style="max-height: 200px; width: 100%;"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Announcements -->
        <div style="padding: 50px 20px;">
            <h2 style="text-align: center; font-size: 36px; margin-bottom: 40px;">📢 Municipal Agriculture Office Updates</h2>
            <div class="card" style="max-width: 800px; margin: 0 auto;">
                <?php
                try {
                    $stmt = $pdo->query("SELECT * FROM announcements ORDER BY created_at DESC LIMIT 5");
                    if($stmt->rowCount() > 0) {
                        while($announcement = $stmt->fetch()) {
                            echo "<div class='announcement' style='border-left: 3px solid var(--secondary-green); padding: 15px; margin: 15px 0; background: #f9f9f9; border-radius: 5px;'>";
                            echo "<h4 style='color: var(--primary-green);'>📢 {$announcement['title']}</h4>";
                            echo "<p>{$announcement['content']}</p>";
                            echo "<small style='color: #666;'>📅 Posted: " . date('F d, Y h:i A', strtotime($announcement['created_at'])) . "</small>";
                            echo "</div>";
                        }
                    } else {
                        echo "<div style='text-align: center; padding: 40px;'>";
                        echo "<p>📭 No announcements yet. Check back later!</p>";
                        echo "<p><small>Municipal Agriculture Office will post updates here.</small></p>";
                        echo "</div>";
                    }
                } catch(Exception $e) {
                    echo "<p>🔧 Announcements will appear here once the system is set up.</p>";
                }
                ?>
            </div>
        </div>

        <!-- About Section -->
        <div id="about" style="background: var(--primary-green); color: white; padding: 50px 20px;">
            <div style="max-width: 800px; margin: 0 auto; text-align: center;">
                <h2 style="color: white; font-size: 36px; margin-bottom: 20px;">About Agri-Alalay</h2>
                <p style="font-size: 18px; line-height: 1.8;">Agri-Alalay is an internet-based marketing solution designed to help farmers in Manolo Fortich, Bukidnon dispose their harvests more conveniently. The system brings together farmers, buyers, truckers, and the Municipal Agriculture Office in one integrated platform.</p>
                <br>
                <p style="font-size: 16px;">✅ Crop Posting & Booking | ✅ Real-time Pricing | ✅ Google Maps Navigation | ✅ Built-in Messaging | ✅ Digital Receipts</p>
            </div>
        </div>

        <!-- Emergency Support Banner -->
        <div style="background: var(--warning-red); color: white; padding: 30px; text-align: center;">
            <h3 style="color: white;">🚨 Emergency Support</h3>
            <p style="margin: 10px 0;">For urgent issues (transport delays, accidents, sudden buyer closures):</p>
            <p><strong>📞 Municipal Agriculture Hotline: (088) 123-4567</strong></p>
            <p><strong>📱 Emergency Mobile: 0912-345-6789</strong></p>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 Agri-Alalay - Agricultural Marketing Platform | Manolo Fortich, Bukidnon</p>
        <p style="margin-top: 10px;">🌾 Helping Farmers Thrive, One Harvest at a Time 🌾</p>
    </footer>

    <!-- Leaflet JavaScript -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // Initialize map centered on Manolo Fortich, Bukidnon
        var map = L.map('map').setView([8.3699, 124.8649], 13);
        
        // Add Satellite Tile Layer (High resolution satellite imagery)
        L.tileLayer('https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
            attribution: '&copy; <a href="https://www.google.com/maps">Google Satellite</a> | Agri-Alalay'
        }).addTo(map);
        
        // Alternative: OpenStreetMap + Satellite hybrid (uncomment if Google doesn't work)
        // L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        //     attribution: '© OpenStreetMap contributors',
        //     maxZoom: 19
        // }).addTo(map);
        
        // Custom icons for different roles
        var buyerIcon = L.divIcon({
            className: 'custom-div-icon',
            html: '<div style="background-color: #ff4444; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.3);"><span style="color: white; font-size: 16px;">🏪</span></div>',
            iconSize: [30, 30],
            popupAnchor: [0, -15]
        });
        
        var farmerIcon = L.divIcon({
            className: 'custom-div-icon',
            html: '<div style="background-color: #4caf50; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.3);"><span style="color: white; font-size: 16px;">🌾</span></div>',
            iconSize: [30, 30],
            popupAnchor: [0, -15]
        });
        
        var truckerIcon = L.divIcon({
            className: 'custom-div-icon',
            html: '<div style="background-color: #2196f3; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.3);"><span style="color: white; font-size: 16px;">🚛</span></div>',
            iconSize: [30, 30],
            popupAnchor: [0, -15]
        });
        
        // Store markers for counting
        var buyerMarkers = [];
        var farmerMarkers = [];
        var truckerMarkers = [];
        
        // Fetch and display buyer bodegas
        <?php
        try {
            include 'config/database.php';
            
            // Get buyers with bodegas
            $buyers = $pdo->query("SELECT bb.*, u.name as buyer_name, u.phone FROM buyer_bodegas bb JOIN users u ON bb.buyer_id = u.id WHERE bb.latitude IS NOT NULL AND bb.longitude IS NOT NULL");
            $buyerData = [];
            while($buyer = $buyers->fetch()) {
                $buyerData[] = $buyer;
            }
            
            // Get farmers with locations
            $farmers = $pdo->query("SELECT id, name, farm_name, latitude, longitude, phone FROM users WHERE role='farmer' AND latitude IS NOT NULL AND longitude IS NOT NULL");
            $farmerData = [];
            while($farmer = $farmers->fetch()) {
                $farmerData[] = $farmer;
            }
            
            // Get truckers
            $truckers = $pdo->query("SELECT t.*, u.name as trucker_name, u.phone FROM truckers t JOIN users u ON t.trucker_id = u.id");
            $truckerData = [];
            while($trucker = $truckers->fetch()) {
                $truckerData[] = $trucker;
            }
        } catch(Exception $e) {
            $buyerData = [];
            $farmerData = [];
            $truckerData = [];
        }
        ?>
        
        // Buyer locations
        var buyers = <?php echo json_encode($buyerData); ?>;
        buyers.forEach(function(buyer) {
            if(buyer.latitude && buyer.longitude) {
                var marker = L.marker([parseFloat(buyer.latitude), parseFloat(buyer.longitude)], {icon: buyerIcon})
                    .bindPopup(`
                        <div style="min-width: 200px;">
                            <h4 style="color: #2E7D32; margin: 0 0 5px 0;">🏪 ${buyer.bodega_name}</h4>
                            <p style="margin: 5px 0;"><strong>Buyer:</strong> ${buyer.buyer_name}</p>
                            <p style="margin: 5px 0;"><strong>Crop:</strong> ${buyer.crop_type}</p>
                            <p style="margin: 5px 0;"><strong>Price:</strong> ₱${parseFloat(buyer.price_per_kg).toLocaleString()}/kg</p>
                            <p style="margin: 5px 0;"><strong>Contact:</strong> ${buyer.phone || 'N/A'}</p>
                            <hr>
                            <?php if(isset($_SESSION['user_id'])): ?>
                                <button onclick="window.location.href='farmers/book_buyer.php?buyer_id=${buyer.buyer_id}'" style="background: #4CAF50; color: white; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer; margin-top: 5px;">
                                    📦 Book Transaction
                                </button>
                                <button onclick="window.location.href='get_directions.php?lat=${buyer.latitude}&lng=${buyer.longitude}&type=buyer'" style="background: #2196f3; color: white; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer; margin-top: 5px;">
                                    🗺️ Get Directions
                                </button>
                            <?php else: ?>
                                <p><small><a href="login.php">Login to book</a></small></p>
                            <?php endif; ?>
                        </div>
                    `)
                    .addTo(map);
                buyerMarkers.push(marker);
            }
        });
        
        // Farmer locations
        var farmers = <?php echo json_encode($farmerData); ?>;
        farmers.forEach(function(farmer) {
            if(farmer.latitude && farmer.longitude) {
                var marker = L.marker([parseFloat(farmer.latitude), parseFloat(farmer.longitude)], {icon: farmerIcon})
                    .bindPopup(`
                        <div style="min-width: 200px;">
                            <h4 style="color: #2E7D32; margin: 0 0 5px 0;">🌾 ${farmer.name}</h4>
                            <p style="margin: 5px 0;"><strong>Farm:</strong> ${farmer.farm_name || 'Not specified'}</p>
                            <p style="margin: 5px 0;"><strong>Contact:</strong> ${farmer.phone || 'N/A'}</p>
                            <?php if(isset($_SESSION['user_id']) && $_SESSION['user_role'] == 'buyer'): ?>
                                <hr>
                                <button onclick="window.location.href='messages.php?farmer_id=${farmer.id}'" style="background: #4CAF50; color: white; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer;">
                                    💬 Message Farmer
                                </button>
                            <?php endif; ?>
                        </div>
                    `)
                    .addTo(map);
                farmerMarkers.push(marker);
            }
        });
        
        // Update counts
        document.getElementById('buyerCount').innerText = buyerMarkers.length;
        document.getElementById('farmerCount').innerText = farmerMarkers.length;
        document.getElementById('truckerCount').innerText = <?php echo count($truckerData); ?>;
        
        // Add scale bar
        L.control.scale({metric: true, imperial: false}).addTo(map);
        
        // Add search control
        var geocoder = L.Control.geocoder({
            defaultMarkGeocode: false,
            placeholder: 'Search Manolo Fortich...',
            errorMessage: 'Location not found',
            showResultIcons: true
        }).on('markgeocode', function(e) {
            var bbox = e.geocode.bbox;
            var center = e.geocode.center;
            map.fitBounds(bbox);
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
                    <div class="legend-item"><div class="legend-color farmer"></div> Farmers</div>
                    <div class="legend-item"><div class="legend-color trucker"></div> Truckers</div>
                    <hr>
                    <small>Click on markers for details</small>
                </div>
            `;
            return div;
        };
        legend.addTo(map);
        
        // Chart configuration
        const ctx = document.getElementById('harvestChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                datasets: [{
                    label: 'Harvest (kg)',
                    data: [1250, 1480, 1120, 1790],
                    backgroundColor: '#4CAF50',
                    borderRadius: 5
                }, {
                    label: 'Sold (kg)',
                    data: [980, 1320, 890, 1610],
                    backgroundColor: '#8D6E63',
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
        
        // Add zoom controls
        map.zoomControl.setPosition('topleft');
        
        console.log('Map loaded with ' + buyerMarkers.length + ' buyers, ' + farmerMarkers.length + ' farmers');
    </script>
</body>
</html>