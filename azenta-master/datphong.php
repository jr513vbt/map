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
    <link rel="stylesheet" href="admin/style.css">

</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">TRANG ĐẶT PHÒNG</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- <ul class="navbar-nav ml-auto">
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
                        <a class="nav-link" href="#">Logout</a>
                    </li>
                </ul> -->
            </div>
        </div>
    </nav>
    <!-- End Navbar -->

    <!-- Main Content -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-3">
                <div class="list-group" style="">
                    <!-- <a href="#" class="list-group-item list-group-item-action active">Danh mục</a>
                    <a href="#" class="list-group-item list-group-item-action">Quản lý nhà trọ</a>
                    <a href="#" class="list-group-item list-group-item-action">Quản lý trường học</a> -->

                </div>

                <!-- <div id="map" name="map" style="width: 400px; height: 550px; border: 1px solid black; margin-top: 20px;" ></div> -->
            </div>
            <div class="col-md-9">
                <div class="card">
                    <h5 class="card-header">PHIẾU THUÊ PHÒNG</h5>
                    <div class="card-body">
                        <form action="" method="post" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="nth_hoten">Họ tên người đặt phòng:</label>
                                <input type="text" id="nth_hoten" name="nth_hoten" required>
                            </div>
                            <div class="form-group">
                                <label for="nth_cccd">Căn cước công dân:</label>
                                <input type="text" id="nth_cccd" name="nth_cccd" required>
                            </div>
                            <div class="form-group">
                                <label>Giới tính:</label><br>
                                <input type="radio" id="nam" name="nth_gioitinh" value="Nam" required>
                                <label for="nam">Nam</label><br>
                                <input type="radio" id="nu" name="nth_gioitinh" value="Nữ" required>
                                <label for="nu">Nữ</label><br>
                            </div>
                            <div class="form-group">
                                <label for="nth_ngaysinh">Ngày sinh:</label>
                                <input type="date" id="nth_ngaysinh" name="nth_ngaysinh" required>
                            </div>
                            <div class="form-group">
                                <label for="nth_sodienthoai"> Số điện thoại:</label>
                                <input type="text" id="nth_sodienthoai" name="nth_sodienthoai" required>
                            </div>
                            <div class="form-group">
                                <label for="nth_diachi">Địa chỉ:</label>
                                <input type="text" id="nth_diachi" name="nth_diachi" required>
                            </div>



                            <div class="form-group">
                                <input type="submit" value="ĐẶT PHÒNG" name="btnSubmit">
                            </div>
                        </form>

                        <?php
                        if (isset($_POST['btnSubmit'])) {
                            $p_id = $_GET['p_id'];
                            $nth_cccd = $_POST['nth_cccd'];
                            $nth_hoten = $_POST['nth_hoten'];
                            $nth_ngaysinh = $_POST['nth_ngaysinh'];
                            $nth_diachi = $_POST['nth_diachi'];
                            $nth_sodienthoai = $_POST['nth_sodienthoai'];
                            $nth_gioitinh = $_POST['nth_gioitinh'];

                            // Thực hiện câu lệnh SQL
                            $sql = "INSERT INTO phieu_thue_phong (p_id, nth_cccd, nth_hoten, nth_ngaysinh, nth_diachi, nth_sodienthoai, nth_gioitinh)
                                                         VALUES ('$p_id', '$nth_cccd', '$nth_hoten', '$nth_ngaysinh', '$nth_diachi', '$nth_sodienthoai', '$nth_gioitinh')";
                            $sql_updatetrangthai = "update phong set phong.ttph_id='1' where p_id='$p_id'";

                            if (mysqli_query($conn, $sql) && mysqli_query($conn, $sql_updatetrangthai)) {
                                echo '<script>alert("Thêm thành công!");</script>';
                            } else {
                                echo '<script>alert("Thêm không thành công!");</script>';
                            }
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

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>