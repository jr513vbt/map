<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Map</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        #map {
            height: 500px;
        }
    </style>
</head>
<body>
    <div id="map"></div>

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        var map = L.map('map').setView([10.030007, 105.770602], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
        }).addTo(map);

        var nhatroMarker = L.marker([10.0, 105.77]).addTo(map)
            .bindPopup('<b>Nhà Trọ</b>');
        
        var truongMarker = L.marker([10.02, 105.775]).addTo(map)
            .bindPopup('<b>Trường</b>');

        // Function to find route
        function findRoute() {
            var waypoints = [
                nhatroMarker.getLatLng(), // Nhà trọ
                truongMarker.getLatLng() // Trường
            ];

            L.Routing.control({
                waypoints: waypoints,
                routeWhileDragging: true
            }).addTo(map);
        }

        // Call findRoute function to draw route
        findRoute();
    </script>
</body>
</html> -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Map</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet-routing-machine/3.2.12/leaflet-routing-machine.css" />
    <style>
        #map {
            height: 500px;
        }
    </style>
</head>
<body>
    <div id="map"></div>

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet-routing-machine/3.2.12/leaflet-routing-machine.js"></script>
    <script>
        var map = L.map('map').setView([10.030007, 105.770602], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
        }).addTo(map);

        var nhatroMarker = L.marker([10.0, 105.77]).addTo(map)
            .bindPopup('<b>Nhà Trọ</b>');
        
        var truongMarker = L.marker([10.02, 105.775]).addTo(map)
            .bindPopup('<b>Trường</b>');

        // Function to find route
        function findRoute() {
            var waypoints = [
                nhatroMarker.getLatLng(), // Nhà trọ
                truongMarker.getLatLng() // Trường
            ];

            L.Routing.control({
                waypoints: waypoints,
                routeWhileDragging: true
            }).addTo(map);
        }

        // Call findRoute function to draw route
        findRoute();
    </script>
</body>
</html>

