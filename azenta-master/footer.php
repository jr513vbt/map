<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm"
    crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<!-- Property Section Begin -->
<section class="property-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="property-sidebar">
                    <h4>Tìm nhà trọ</h4>
                    
                    <form action="timtrotheokhoangcach.php" method="post" class="sidebar-search">
                        <ul class="dropdown-menu">
                            <?php
                            require_once "../connect.php"; // Adjust the path if necessary
                            $sql = "SELECT * FROM truonghoc";
                            $result = mysqli_query($conn, $sql);
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                     ?>
                                     <li>
                                        <a class="dropdown-item"
                                        href="index.php?th_id=<?php echo $row['th_id']; ?>"><?php echo $row['th_ten']; ?></a>
                                     </li>
                                     <?php
                                }
                            }
                            ?>
                        </ul>


                        <!-- <form method='post' action='infor.php'> -->
                            <select id="schoolSelect" name="schoolSelect">
                                <option value="">Chọn trường học</option>
                                <?php
                                // Fetch schools from the database
                                $sql = "SELECT * FROM truonghoc";
                                $result = $conn->query($sql);

                                // Display school options
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<option value='" . $row["th_ma"] . "'>" . $row["th_ten"] . "</option>";
                                    }
                                }
                                ?>
                            </select>

                            <select id="distanceSelect" name="distanceSelect">
                                <option values="">Chọn khoảng cách</option>
                                <option value="1">1 km</option>
                                <option value="2">2 km</option>
                                <option value="3">3 km</option>
                                <option value="7">7 km</option>
                            </select>
                            <button type="submit" name="submit" class="search-btn">Search Property</button>
                        <!-- </form> -->

                    </form>


                    <form action="timkiem.php" method="post" class="sidebar-search">
                        <!-- <ul class="dropdown-menu"> -->
                        <!-- <select id="schoolSelect" name="schoolSelect"> -->
                            <input type="text" name="key" class="" style="margin-bottom: 10px; min-width: 100%;">
                            <button type="submit" name="timkiem" class="search-btn">Tìm kiếm</button>
                        <!-- </select> -->
                        <!-- </ul> -->
                    </form>






                    <div class="best-agents">
                        <!-- <h4>Best Agents</h4>
                        <a href="#" class="ba-item">
                            <div class="ba-pic">
                                <img src="img/properties/best-agent-1.jpg" alt="">
                            </div>
                            <div class="ba-text">
                                <h5>Lester Bradley</h5>
                                <span>Company Agents</span>
                                <p class="property-items">6 property </p>
                            </div>
                        </a>
                        <a href="#" class="ba-item">
                            <div class="ba-pic">
                                <img src="img/properties/best-agent-2.jpg" alt="">
                            </div>
                            <div class="ba-text">
                                <h5>Janie Blair</h5>
                                <span>Company Agents</span>
                                <p class="property-items">6 property </p>
                            </div>
                        </a>
                        <a href="#" class="ba-item">
                            <div class="ba-pic">
                                <img src="img/properties/best-agent-3.jpg" alt="">
                            </div>
                            <div class="ba-text">
                                <h5>Sophia Cole</h5>
                                <span>Marketing & Ceo</span>
                                <p class="property-items">6 property </p>
                            </div>
                        </a> -->
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <h4 class="property-title">Danh sách nhà trọ</h4>
                <div class="property-list">


                    <?php
                    require_once "../connect.php";
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                        $th_ma = $_POST['schoolSelect'];
                        $khoangcach = $_POST['distanceSelect'];
                
                        if (isset($_POST['submit'])) {
                            // if (isset($_POST['distanceSelect']) && isset($_POST['schoolSelect'])) {
                            $query = "SELECT DISTINCT s.*
                        FROM nha_tro s
                        INNER JOIN khoangcach ON s.nt_id = khoangcach.nt_id
                        INNER JOIN truonghoc ON khoangcach.th_ma = truonghoc.th_ma
                        WHERE khoangcach.khoangcach < '$khoangcach' and truonghoc.th_ma='$th_ma'";

                        } else {
                            // $query = "SELECT DISTINCT * FROM nha_tro, phong WHERE nha_tro.nt_id=phong.nt_id GROUP BY phong.p_id having count(phong.p_id)>0";
                            $query = "SELECT DISTINCT nt.*, COUNT(p.p_id) AS so_phong_con_trong
                            FROM nha_tro AS nt
                            LEFT JOIN phong AS p ON nt.nt_id = p.nt_id
                            GROUP BY nt.nt_id
                            HAVING COUNT(p.p_id) > 0;";
                        }
                    } else {
                        $query = "SELECT DISTINCT nt.*, COUNT(p.p_id) AS so_phong_con_trong
                        FROM nha_tro AS nt
                        LEFT JOIN phong AS p ON nt.nt_id = p.nt_id
                        GROUP BY nt.nt_id
                        HAVING COUNT(p.p_id) > 0;";
                    }


                    $result = mysqli_query($conn, $query);
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $nt_ten = $row['nt_ten'];
                            $nt_image = $row['nt_image'];
                            $nt_diachi = $row['nt_diachi'];
                            ?>

                            <a href="chitietnhatro.php?nt_id=<?php echo $row['nt_id']?> && <? echo "$_POST[schoolSelect]" ?>
                                <div class="single-property-item">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="property-pic">
                                                <img src="img/<?php echo $nt_image; ?>" alt="Property Image">
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="property-text">
                                                <!-- <div class="s-text">For Rent</div> -->
                                                <h5 class="r-title"><?php echo $nt_ten; ?></h5>
                                                <div class="room-price">
                                                    <span>Start From:</span>
                                                    <!-- <h5>$<?php /*echo  $nt_giathue; */ ?></h5> -->
                                                </div>
                                                <div class="properties-location"><i class="icon_pin"></i>
                                                    <?php echo $nt_diachi; ?></div>
                                                <p>
                                                    <!-- Khoảng cách từ trường đến <?php echo " $nt_ten là $row[khoangcach]"?> -->

                                                </p>
                                                <ul class="room-features">
                                                    <li>
                                                        <i class="fa fa-arrows"></i>
                                                        <p>5201 sqft</p>
                                                    </li>
                                                    <li>
                                                        <i class="fa fa-bed"></i>
                                                        <p>8 Bed Room</p>
                                                    </li>
                                                    <li>
                                                        <i class="fa fa-bath"></i>
                                                        <p>7 Baths Bed</p>
                                                    </li>
                                                    <li>
                                                        <i class="fa fa-car"></i>
                                                        <p>1 Garage</p>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </a>

                            <?php
                        }
                    } else {
                        // Nếu không có dữ liệu trả về từ truy vấn
                        echo "Không tìm thấy nhà trọ nào";
                    }
                    ?>


                </div>
                <div class="property-pagination">
                    <a href="#">1</a>
                    <a href="#">2</a>
                    <a href="#">3</a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Property Section End -->

<!-- Partner Carousel Section Begin -->
<!-- <div class="partner-section">
    <div class="container">
        <div class="partner-carousel owl-carousel">
            <a href="#" class="partner-logo">
                <div class="partner-logo-tablecell">
                    <img src="img/partner/partner-1.png" alt="">
                </div>
            </a>
            <a href="#" class="partner-logo">
                <div class="partner-logo-tablecell">
                    <img src="img/partner/partner-2.png" alt="">
                </div>
            </a>
            <a href="#" class="partner-logo">
                <div class="partner-logo-tablecell">
                    <img src="img/partner/partner-3.png" alt="">
                </div>
            </a>
            <a href="#" class="partner-logo">
                <div class="partner-logo-tablecell">
                    <img src="img/partner/partner-4.png" alt="">
                </div>
            </a>
            <a href="#" class="partner-logo">
                <div class="partner-logo-tablecell">
                    <img src="img/partner/partner-5.png" alt="">
                </div>
            </a>
        </div>
    </div>
</div> -->
<!-- Partner Carousel Section End -->

<!-- Footer Section Begin -->
<footer class="footer-section set-bg" data-setbg="img/footer-bg.jpg">
    <div class="container">
        <div class="footer-text">
            <div class="row">
                <div class="col-lg-3">
                    <div class="footer-logo">
                        <div class="logo">
                            <a href="#"><img src="img/footer-logo.png" alt=""></a>
                        </div>
                        <p>Subscribe our newsletter gor get notification about new updates.</p>
                        <form action="#" class="newslatter-form">
                            <input type="text" placeholder="Enter your email...">
                            <button type="submit"><i class="fa fa-location-arrow"></i></button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-3 offset-lg-1">
                    <div class="footer-widget">
                        <h4>Property City</h4>
                        <ul>
                            <li><i class="fa fa-caret-right"></i> <a href="#">Florida</a></li>
                            <li><i class="fa fa-caret-right"></i> <a href="#">New York</a></li>
                            <li><i class="fa fa-caret-right"></i> <a href="#">Washington</a></li>
                            <li><i class="fa fa-caret-right"></i> <a href="#">Los Angeles</a></li>
                        </ul>
                        <ul>
                            <li><i class="fa fa-caret-right"></i> <a href="#">St Louis</a></li>
                            <li><i class="fa fa-caret-right"></i> <a href="#">Jacksonville</a></li>
                            <li><i class="fa fa-caret-right"></i> <a href="#">San Jose</a></li>
                            <li><i class="fa fa-caret-right"></i> <a href="#">San Diego</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="footer-widget">
                        <h4>Social</h4>
                        <ul class="social">
                            <li><i class="ti-facebook"></i> <a href="#">Facebook</a></li>
                            <li><i class="ti-instagram"></i> <a href="#">Instagram</a></li>
                            <li><i class="ti-twitter-alt"></i> <a href="#">Twitter</a></li>
                            <li><i class="ti-google"></i> <a href="#">Google+</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="footer-widget">
                        <h4>Contact Us</h4>
                        <ul class="contact-option">
                            <li><i class="fa fa-map-marker"></i> 16 Creek Ave. Farming, NY</li>
                            <li><i class="fa fa-phone"></i> (+88) 666 121 4321</li>
                            <li><i class="fa fa-envelope"></i> info.colorlib@gmail.com</li>
                            <li><i class="fa fa-clock-o"></i> Mon - Sat, 08 AM - 06 PM</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="copyright-text">
            <p>
            <p><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                Copyright &copy;
                <script>document.write(new Date().getFullYear());</script> All rights reserved | This template is made
                with <i class="ti-heart" aria-hidden="true"></i> by <a href="https://colorlib.com"
                    target="_blank">Colorlib</a>
                <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
            </p>
            </p>
        </div>
    </div>
</footer>
<!-- Footer Section End -->

<!-- Js Plugins -->
<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery.magnific-popup.min.js"></script>
<script src="js/jquery.nice-select.min.js"></script>
<script src="js/jquery.slicknav.js"></script>
<script src="js/jquery-ui.min.js"></script>
<script src="js/owl.carousel.min.js"></script>
<script src="js/main.js"></script>
</body>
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
        while ($row = $result->fetch_assoc()) {
            // Lấy thông tin từ cột trong dòng hiện tại
            $th_ma = $row["th_ma"];
            $th_ten = $row["th_ten"];
            $th_diachi = $row["th_diachi"];
            $th_kinhdo = $row["th_kinhdo"];
            $th_vido = $row["th_vido"];
            $th_image = $row["th_image"];
            ?>

            var marker<?php echo $th_ma ?> = L.marker([<?php echo $th_kinhdo ?>, <?php echo $th_vido ?>], { icon: greenIcon }).addTo(map).bindPopup('<h3><?php echo $th_ten ?></h3><p><?php echo $th_diachi ?></p><img src="<?php echo $th_image ?>" alt="<?php echo $th_ten ?>" style="width:100px;height:auto;">');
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
</script> -->

</html>