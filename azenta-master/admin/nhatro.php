<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin Chủ Khu Trọ</title>
    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card">
                <h5 class="card-header">Thông tin Chủ Khu Trọ</h5>
                <div class="card-body">
                    <form action="" method="post">
                        <div class="form-group">
                            <label for="ct_cccd">CCCD:</label>
                            <input type="text" id="ct_cccd" name="ct_cccd" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="hoten">Họ và tên:</label>
                            <input type="text" id="hoten" name="hoten" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="ngaysinh">Ngày sinh:</label>
                            <input type="date" id="ngaysinh" name="ngaysinh" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="gioitinh">Giới tính:</label>
                            <select id="gioitinh" name="gioitinh" class="form-control" required>
                                <option value="Nam">Nam</option>
                                <option value="Nữ">Nữ</option>
                                <option value="Khác">Khác</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="sodienthoai">Số điện thoại:</label>
                            <input type="tel" id="sodienthoai" name="sodienthoai" class="form-control" required>
                        </div>
                        
                        <button type="submit" name="submitChuTro" class="btn btn-primary">Lưu thông tin</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
// Kết nối đến cơ sở dữ liệu
include "connect.php";

// Kiểm tra nút submit được nhấn hay chưa
if(isset($_POST['submitChuTro'])) {
    // Lấy dữ liệu từ form
    $ct_cccd = $_POST['ct_cccd'];
    $hoten = $_POST['hoten'];
    $ngaysinh = $_POST['ngaysinh'];
    $gioitinh = $_POST['gioitinh'];
    $sodienthoai = $_POST['sodienthoai'];

    // Thực hiện truy vấn để chèn dữ liệu vào bảng chu_tro
    $sql = "INSERT INTO chu_tro (ct_cccd, hoten, ngaysinh, gioitinh, sodienthoai) VALUES ('$ct_cccd', '$hoten', '$ngaysinh', '$gioitinh', '$sodienthoai')";

    // Thực thi truy vấn
    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Thêm thông tin chủ khu trọ thành công');</script>";
        
    } else {
        echo "<script>alert('Có lỗi xảy ra. Vui lòng thử lại sau');</script>";
    }
    
}

// Đóng kết nối đến cơ sở dữ liệu
mysqli_close($conn);
?>

</body>
</html>
