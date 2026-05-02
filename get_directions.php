<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$lat = isset($_GET['lat']) ? $_GET['lat'] : 0;
$lng = isset($_GET['lng']) ? $_GET['lng'] : 0;
$type = isset($_GET['type']) ? $_GET['type'] : 'buyer';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Get Directions - Agri-Alalay</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { margin: 0; padding: 0; }
        #map { height: 100vh; width: 100%; }
        .directions-panel {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 1000;
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            max-width: 300px;
        }
        .back-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            z-index: 1000;
            background: var(--primary-green);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
    </style>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css" />
</head>
<body>
    <a href="javascript:history.back()" class="back-btn">← Back</a>
    <div id="map"></div>
    
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>
    
    <script>
        var map = L.map('map').setView([8.3699, 124.8649], 13);
        
        L.tileLayer('https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
        }).addTo(map);
        
        // Get user's location
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var userLat = position.coords.latitude;
                var userLng = position.coords.longitude;
                var destLat = <?php echo $lat; ?>;
                var destLng = <?php echo $lng; ?>;
                
                // Add routing control
                L.Routing.control({
                    waypoints: [
                        L.latLng(userLat, userLng),
                        L.latLng(destLat, destLng)
                    ],
                    routeWhileDragging: true,
                    showAlternatives: true,
                    lineOptions: {
                        styles: [{color: '#2E7D32', weight: 6}]
                    }
                }).addTo(map);
                
                // Add markers
                L.marker([userLat, userLng]).bindPopup('Your Location').addTo(map);
                L.marker([destLat, destLng]).bindPopup('Destination').addTo(map);
                
                map.fitBounds([[userLat, userLng], [destLat, destLng]]);
            });
        }
    </script>
</body>
</html>