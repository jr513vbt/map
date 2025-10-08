<?php 
include "header.php";
require_once "connect.php";
$query_ten = "SELECT DISTINCT *
FROM phong, nha_tro, chu_tro
WHERE phong.nt_id = nha_tro.nt_id and nha_tro.ct_cccd = chu_tro.ct_cccd and 
nha_tro.nt_id = '$_GET[nt_id]'";
$result_ten = mysqli_query($conn, $query_ten);
$row_ten = mysqli_fetch_assoc($result_ten);
$tennhatro = $row_ten['nt_ten'];
?>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm"
    crossorigin="anonymous"></script>


<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<? echo "$_POST[schoolSelect] "?>
<!-- Property Section Begin -->
<section class="property-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="property-sidebar">
                    <h4 style="text-align: center;">THÔNG TIN</h4>
                    <div class="sidebar-search">
                        <?php echo " <h3>$row_ten[nt_ten]</h3>";?>
                        <?php echo "Địa chỉ: <p>$row_ten[nt_diachi]</p>";?>
                        <?php echo "Số điện thoại:<p>$row_ten[sodienthoai]</p>";?>

                    </div>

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
                <h4 class="property-title">DANH SÁCH PHÒNG</h4>
                <div class="property-list">


                    <?php
                    require_once "connect.php";
                         $query = "SELECT DISTINCT *
                         FROM phong
                         JOIN loai_phong ON phong.lp_id = loai_phong.lp_id
                         JOIN chi_tiet_loai_phong ON phong.nt_id = chi_tiet_loai_phong.nt_id AND chi_tiet_loai_phong.lp_id = loai_phong.lp_id
                         JOIN tinh_trang_phong ON phong.ttph_id = tinh_trang_phong.ttph_id
                         JOIN nha_tro ON nha_tro.nt_id = chi_tiet_loai_phong.nt_id
                         WHERE nha_tro.nt_id = '$_GET[nt_id]'";
                    
                    $result = mysqli_query($conn, $query);
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $p_id = $row['p_id'];
                            $p_ten = $row['p_ten'];
                            $lp_ten = $row['lp_ten'];
                            $nt_diachi = $row['nt_diachi'];
                            $ctlp_songuoitoida = $row['ctlp_songuoitoida'];
                            $ttph_ten = $row['ttph_ten'];
                            $ctlp_giathuehientai = $row['ctlp_giathuehientai'];
                            $format_ctlp_giathuehientai = number_format($ctlp_giathuehientai, 0, ',', '.');
                            $ctlp_dientich = $row['ctlp_dientich'];
                            $format_ctlp_dientich = floor($ctlp_dientich);
                            $p_image = $row['p_image'];
                            ?>

                            <!-- <a href="chitietnhatro.php?nt_id=<?php echo $row['nt_id']?>"> -->
                                <div class="single-property-item">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="property-pic">
                                                <img src="img/<?php echo $p_image; ?>" alt="Property Image">
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="property-text">
                                                <!-- <div class="s-text">For Rent</div> -->
                                                <h5 class="r-title"><?php echo "PHÒNG $p_ten"; ?></h5>
                                                <div class="room-price">
                                                    <span>Start From:</span>
                                                    <!-- <h5>$<?php /*echo  $nt_giathue; */ ?></h5> -->
                                                </div>
                                                <div class="properties-location"><i class="icon_pin"></i>
                                                    <?php echo $nt_diachi; ?>
                                                </div>
                                                <div class="properties-location">
                                                    <?php 
                                                    if ($row['ttph_id']==1) {
                                                        echo "Đã có người đặt";
                                                    }
                                                    if ($row['ttph_id']==2) {
                                                        echo "<a href='datphong.php?p_id=$p_id' class='btn' style='background-color: #EEC900;'>ĐẶT PHÒNG</a>";
                                                    }
                                                    if ($row['ttph_id']==3) {
                                                        echo "Đã có người ở";
                                                    }
                                                    ?>
                                                    
                                                    
                                                </div>
                                                <p><?php echo "$format_ctlp_giathuehientai VNĐ/tháng"; ?></p>
                                                <ul class="room-features">
                                                    <li>
                                                        <!-- <i class="fa fa-arrows"></i>
                                                        <p>5201 sqft</p> -->
                                                        <p>Loại phòng</p>
                                                        <?php echo " $lp_ten "; ?>
                                                    </li>
                                                    <li>
                                                        <!-- <i class="fa fa-bed"></i>
                                             -->
                                                        <p>Só người tối đa</p>
                                                        <?php echo " $ctlp_songuoitoida "; ?>
                                                        
                                                    </li>
                                                    <li>
                                                        <!-- <i class="fa fa-bath"></i>
                                                        <p>7 Baths Bed</p> -->
                                                        <p>Tình trạng phòng:</p>
                                                        <?php echo " $ttph_ten "; ?>
                                                    </li>
                                                    <li>
                                                        <p>Diện tích:</p>
                                                        <?php echo "$format_ctlp_dientich m²"; ?>
                                                        <!-- <i class="fa fa-car"></i>
                                                        <p>1 Garage</p> -->
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            <!-- </a> -->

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
<div class="partner-section">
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
</div>
<!-- Partner Carousel Section End -->

<div class="map" id="map" style="margin-top:20px;"></div>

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





    <?php
// Kết nối đến cơ sở dữ liệu

require_once "connect.php";
// Truy vấn dữ liệu từ bảng `nha_tro`
$nt_sql = "SELECT * FROM nha_tro WHERE nt_id = '$_GET[nt_id]'"; // Thay thế 1 bằng nt_id của nhà trọ mong muốn
$nt_result = $conn->query($nt_sql);
$nt_row = $nt_result->fetch_assoc();

// Truy vấn dữ liệu từ bảng `truonghoc`
if(!isset($_GET['th_ma'])){
    $_GET['th_ma'] = '1';
}
$th_sql = "SELECT * FROM truonghoc WHERE th_ma = '$_GET[th_ma]'"; // Thay thế 1 bằng th_ma của trường học mong muốn
$th_result = $conn->query($th_sql);
$th_row = $th_result->fetch_assoc();

$conn->close();
?>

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
        var map = L.map('map').setView([<?php echo $nt_row['nt_kinhdo']; ?>, <?php echo $nt_row['nt_vido']; ?>], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
        }).addTo(map);

        var nhatroMarker = L.marker([<?php echo $nt_row['nt_kinhdo']; ?>, <?php echo $nt_row['nt_vido']; ?>]).addTo(map)
            .bindPopup('<b>Nhà Trọ</b>');
        
        var truongMarker = L.marker([<?php echo $th_row['th_kinhdo']; ?>, <?php echo $th_row['th_vido']; ?>]).addTo(map)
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

</html>







































