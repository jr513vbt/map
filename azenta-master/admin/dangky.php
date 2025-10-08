đăng ký 
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <link rel="stylesheet" href="css/dangnhap.css">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Đăng Nhập</title>
</head>
<body>
   <main>
      <div class="login-box">
         <h2>ĐĂNG KÝ THÀNH VIÊN</h2>
         <form action="" method="post" enctype="multipart/form-data">
         <div class="user-box">
               <input type="text" name="kh_cccd" required>
               <label>CCCD</label>
            </div>
            <div class="user-box">
               <input type="text" name="kh_ten" required>
               <label>Họ tên</label>
            </div>
            <div class="user-box">
               <input type="date" name="kh_namsinh" required><br>
               <!-- <label>Năm sinh</label> -->
            </div>
            <div class="user-box">
               <input type="text" name="kh_sodienthoai" required>
               <label>Số điện thoại</label>
            </div>
            <!-- <div class="user-box">
               <input type="file" name="image" required>
               <input type="hidden" name="size" value="1000000">
               <label>Ảnh đại diện</label>
            </div> -->
            
            
            <div class="user-box">
               <input type="password" name="kh_matkhau1" required>
               <label>Mật khẩu</label>
            </div>
            <div class="user-box">
               <input type="password" name="kh_matkhau2" required>
               <label>Xác nhận mật khẩu</label>
            </div>
            <div class="form-group">
               <label for="kh_gioitinh">Giới tính:</label>
               <input type="radio" id="nam" name="kh_gioitinh" value="Nam">
               <label for="nam">Nam</label>
               <input type="radio" id="nu" name="kh_gioitinh" value="Nữ">
               <label for="nu">Nữ</label><br>
            </div>
            <div class="form-group">
               <input type="checkbox" name="chinhsachbaomat" id="" required>
               <p>Đồng ý <a href="#">Chính sách bảo mật</a></p>
            </div>



            <div class="form">
               <p>Đã có tài khoản <a href="dangnhap.php">Đăng nhập ngay</a></p>
            </div>
            <div class="button">
               <button type="submit" style="background-color: greenyellow;">Đăng Ký</button>
            </div>
         </form>
      </div>
   </main>
      
   </body>
</html>


<?php
include 'connect.php';
session_start(); // Khởi động phiên làm việc
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kh_ten = $_POST["kh_ten"];
    $kh_cccd = $_POST["kh_cccd"];
    $kh_gioitinh = $_POST['kh_gioitinh'];
    $kh_namsinh = $_POST['kh_namsinh'];
    $kh_sodienthoai = $_POST['kh_sodienthoai'];
$kh_matkhau = $_POST['kh_matkhau2']; // Lấy mật khẩu từ trường nhập liệu

    // Kiểm tra tính hợp lệ của ngày sinh
    if (!checkAge($kh_namsinh)) {
        echo "Bạn phải đủ 18 tuổi để đăng ký.";
        exit();
    }

    // Kiểm tra tính hợp lệ của các trường dữ liệu khác nếu cần
    // Ví dụ: kiểm tra số điện thoại có đúng định dạng không

    // Mã hóa mật khẩu
    $kh_matkhau_hash = password_hash($kh_matkhau, PASSWORD_DEFAULT);

    // Thực hiện truy vấn SQL để chèn dữ liệu vào bảng chu_tro
    $sql = "INSERT INTO `chu_tro` (`ct_cccd`, `hoten`, `ngaysinh`, `gioitinh`, `sodienthoai`, `password`)
            VALUES ('$kh_cccd', '$kh_ten', '$kh_namsinh', '$kh_gioitinh', '$kh_sodienthoai', '$kh_matkhau_hash')";
    if (mysqli_query($conn, $sql)) {
        echo "Đã đăng ký thành công.";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    mysqli_close($conn);
}

// Hàm kiểm tra tuổi
function checkAge($kh_namsinh) {
    $dob_timestamp = strtotime($kh_namsinh);
    $now_timestamp = time();
    $diff = date_diff(date_create($kh_namsinh), date_create("today"));
    if ($diff->y >= 18) {
        return true;
    } else {
        return false;
    }
}
?>