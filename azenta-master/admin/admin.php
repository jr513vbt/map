<?php include "connect.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">

</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Admin Panel</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item active">
                        <a class="nav-link" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Thêm nhà trọ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Thêm trường học</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- End Navbar -->

    <!-- Main Content -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-3">
                <div class="list-group" style="">
                    <a href="#" class="list-group-item list-group-item-action active">Danh mục</a>
                    <a href="#" class="list-group-item list-group-item-action">Quản lý nhà trọ</a>
                    <a href="#" class="list-group-item list-group-item-action">Quản lý trường học</a>
                    
                </div>

                <!-- <div id="map" name="map" style="width: 400px; height: 550px; border: 1px solid black; margin-top: 20px;" ></div> -->
            </div>
            <div class="col-md-9" >
                <div class="card" >
                    <h5 class="card-header">Thêm trường học</h5>
                    <div class="card-body">
                        <form action="" method="post" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="tenTruong">Tên trường:</label>
                                <input type="text" id="tenTruong" name="th_ten" required>
                            </div>
                            <div class="form-group">
                                <label for="diaChi">Địa chỉ:</label>
                                <input type="text" id="diaChi" name="th_diachi" required>
                            </div>
                            <div class="form-group">
                                <label for="latitude">Latitude:</label>
                                <input type="text" id="latitude" name="th_kinhdo" required>
                            </div>
                            <div class="form-group">
                                <label for="longitude">Longitude:</label>
                                <input type="text" id="longitude" name="th_vido" required>
                            </div>
                            <div class="form-group">
                                <label for="map">Chọn vị trí trên bản đồ:</label>
                                <div id="map" name ="map" style="height: 300px;"></div>
                            </div>
                            <div class="form-group">
                                <label for="icon">Icon đại diện:</label>
                                <!-- Display the image here -->
                                <span id="preview">
                                    <img src="" alt="Chọn hình ảnh" width="50px" height="50px">
                                </span>
                                <input type="file" id="icon" name="hinhanh" accept="image/*" onchange="previewImage(event)">
                            </div>
                            <div class="form-group">
                                <input type="submit" value="Thêm mới trường" name="btnSubmit">
                            </div>
                        </form>


                                                
                        <script>
                            var map = L.map('map').setView([10.030007, 105.770602], 13);
                            var marker;

                            L.tileLayer('http://{s}.google.com/vt?lyrs=s,h&x={x}&y={y}&z={z}', {
                                maxZoom: 20,
                                subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
                            }).addTo(map);

                            map.on('click', function(e) {
                                if (marker) {
                                    map.removeLayer(marker);
                                }
                                marker = L.marker(e.latlng).addTo(map);
                                document.getElementById('latitude').value = e.latlng.lat.toFixed(6);
                                document.getElementById('longitude').value = e.latlng.lng.toFixed(6);
                            });

                            // Function to preview image
                            function previewImage(event) {
                                var reader = new FileReader();
                                reader.onload = function() {
                                    var output = document.getElementById('preview');
                                    output.innerHTML = '<img src="' + reader.result + '" width="50px" height="50px">';
                                };
                                reader.readAsDataURL(event.target.files[0]);
                            }
                        </script>

                        <?php 
                            if(isset($_POST['btnSubmit'])){
                                $name = $_POST['th_ten'];
                                $diachi = $_POST['th_diachi'];
                                $latitude = $_POST['th_kinhdo'];
                                $longitude = $_POST['th_vido'];
                                $img = $_FILES['hinhanh']['name']; // Lấy tên của file ảnh
                                $image_tmp_name = $_FILES['hinhanh']['tmp_name'];
                                // Thực hiện câu lệnh SQL
                                $sql = "INSERT INTO truonghoc (x_id, th_ten, th_diachi, th_kinhdo, th_vido, th_image)
                                        VALUES (1, '$name', '$diachi', '$latitude', '$longitude', '$img')";
                                mysqli_query($conn, $sql);
                                move_uploaded_file($image_tmp_name,'../img/'. $img);
                                require_once "";
                                // move_uploaded_file($image_tmp_name,'image/'. $img)
                            }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Main Content -->

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <span>&copy; 2024 Admin Panel</span>
        </div>
    </footer>
    <!-- End Footer -->

    <!-- Bootstrap JS and jQuery (required for Bootstrap) -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>



    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Include Leaflet plugins -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
    <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

    <!-- Include Leaflet Routing Machine -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css" />
    <script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>

    <!-- Include Leaflet Locate Control -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet.locatecontrol@v0.79.0/dist/L.Control.Locate.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/leaflet.locatecontrol@v0.79.0/dist/L.Control.Locate.min.js"
        charset="utf-8"></script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">

    <!-- Custom JavaScript -->
    <script src="custom.geo.js" charset="utf-8"></script>
<!-- </head>
<body>
<?php include "connect.php"; ?> -->

<!-- <div id="map" style="width: 600px; height: 400px; margin-left: 200px"></div> -->



<script>
    var map = L.map('map').setView([10.030007, 105.770602], 13);
    var marker;

    L.tileLayer('http://{s}.google.com/vt?lyrs=s,h&x={x}&y={y}&z={z}', {
        maxZoom: 20,
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
    }).addTo(map);

    map.on('click', function(e) {
        if (marker) {
            map.removeLayer(marker);
        }
        marker = L.marker(e.latlng).addTo(map);
        document.getElementById('latitude').value = e.latlng.lat.toFixed(6);
        document.getElementById('longitude').value = e.latlng.lng.toFixed(6);
    });

    // Function to preview image
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function() {
            var output = document.getElementById('preview');
            output.innerHTML = '<img src="' + reader.result + '" width="50px" height="50px">';
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>


