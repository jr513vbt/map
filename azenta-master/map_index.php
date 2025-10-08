<script>
        // Create map
        var mapOptions = {
            center: [10.030007, 105.770602],
            zoom: 13
        };

        var map = new L.map('map', mapOptions);
        // var layer = new L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        //     maxZoom: 20
        // });
        var layer = new L.tileLayer('http://{s}.google.com/vt?lyrs=s,h&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
        });
        var greenIcon = L.icon({
            iconUrl: 'img/nhatro.png',
            iconSize: [20, 30]
        });

        map.addLayer(layer);

        // Adding different map layers
        var baseMaps = {
            "Đường": layer,
            "Địa hình": L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
                maxZoom: 17,
                attribution: '© OpenTopoMap contributors'
            }),
            "Bản đồ chuẩn": L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap contributors'
            }),
            "Bản đồ chu kỳ": L.tileLayer('https://{s}.tile.thunderforest.com/cycle/{z}/{x}/{y}.png', {
                maxZoom: 18,
                attribution: '&copy; <a href="https://www.opencyclemap.org/">OpenCycleMap</a>, &copy; <a href="https://www.thunderforest.com/">Thunderforest</a>'
            }),
            "Bản đồ giao thông": L.tileLayer('https://{s}.tile.thunderforest.com/transport/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.opencyclemap.org/">OpenCycleMap</a>, &copy; <a href="https://www.thunderforest.com/">Thunderforest</a>'
    })
        };

        // Adding layer control
        L.control.layers(baseMaps).addTo(map);

        L.control.locate().addTo(map);
        L.Control.geocoder().addTo(map);

        // Function to display destination info in the left panel
        function displayDestinationInfo(info) {
            document.getElementById("left").innerHTML = info;
        }

        // Variable to store routing control
        var routingControl;

        // Function to handle map click event
        map.on('click', function (e) {
            var lat = e.latlng.lat;
            var lng = e.latlng.lng;

            var info = '<h2>Thông tin điểm đến</h2>';
            info += '<p><b>Kinh độ:</b> ' + lat + '</p>';
            info += '<p><b>Vĩ độ:</b> ' + lng + '</p>';
            info += '<button id="findRoute">Tìm đường đi</button>';
            info += '<button id="closeInfo">Đóng</button>';

            displayDestinationInfo(info);

            document.getElementById("findRoute").addEventListener("click", function () {
                map.locate({
                    setView: true,
                    maxZoom: 15
                });

                map.once('locationfound', function (e) {
                    // Clear any existing routing control
                    if (routingControl) {
                        map.removeControl(routingControl);
                    }

                    routingControl = L.Routing.control({
                        waypoints: [
                            e.latlng, // User's location
                            L.latLng(lat, lng) // Clicked location on map
                        ],
                        routeWhileDragging: true
                    }).addTo(map);
                });
            });

            document.getElementById("closeInfo").addEventListener("click", function () {
                document.getElementById("left").innerHTML = "";
                if (routingControl) {
                    map.removeControl(routingControl);
                }
            });

            map.locate({
                setView: true,
                maxZoom: 15
            });
        });


        <?php
// Kết nối đến cơ sở dữ liệu
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "httt_dialy";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Truy vấn dữ liệu từ bảng `truonghoc`
$sql = "SELECT * FROM truonghoc";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Duyệt qua từng dòng dữ liệu
    while($row = $result->fetch_assoc()) {
        // Lấy thông tin từ cột trong dòng hiện tại
        $th_ma = $row["th_ma"];
        $th_ten = $row["th_ten"];
        $th_diachi = $row["th_diachi"];
        $th_kinhdo = $row["th_kinhdo"];
        $th_vido = $row["th_vido"];
        $th_image = $row["th_image"];
        ?>
        
        var marker<?php echo $th_ma ?> = L.marker([<?php echo $th_kinhdo ?>, <?php echo $th_vido ?>], {icon: greenIcon}).addTo(map);
        addMarkerInfo(marker<?php echo $th_ma ?>, <?php echo $th_kinhdo ?>, <?php echo $th_vido ?>, "<?php echo $th_ten ?>", "<?php echo $th_diachi ?>", "", "<?php echo $th_image ?>");
        
        // Tạo marker và thêm vào bản đồ
        <?php
    }
} else {
    echo "0 results";
}
$conn->close();
?>

// Function to add marker information and events
function addMarkerInfo(marker, lat, lng, title, address, website, imageSrc) {
            marker.on('click', function (e) {
                var info = '<h2>Thông tin điểm đến</h2>';
                info += '<p><b>Tiêu đề:</b> ' + title + '</p>';
                info += '<p><b>Địa chỉ:</b> ' + address + '</p>';
                info += '<p><b>Website:</b> <a href="' + website + '">' + website + '</a></p>';
                info += '<div><img style="width:100%" src="' + imageSrc + '" alt="' + title + '"></div>';
                info += '<button id="closeInfo">Đóng</button>'; // Add close button
                info += '<button id="findRoute">Tìm đường đi</button>'; // Add route button
                displayDestinationInfo(info);

                // Event listener for closing info window
                document.getElementById("closeInfo").addEventListener("click", function () {
                    document.getElementById("left").innerHTML = "";
                    if (routingControl) {
                        map.removeControl(routingControl);
                    }
                });

                // Event listener for finding route
                document.getElementById("findRoute").addEventListener("click", function () {
                    map.locate({
                        setView: true,
                        maxZoom: 15
                    });

                    map.once('locationfound', function (e) {
                        // Clear any existing routing control
                        if (routingControl) {
                            map.removeControl(routingControl);
                        }

                        routingControl = L.Routing.control({
                            waypoints: [
                                e.latlng, // User's location
                                marker.getLatLng() // Marker's location
                            ],
                            routeWhileDragging: true
                        }).addTo(map);
                    });
                });
            });
        }
</script>