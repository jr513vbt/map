
<?php 
   require_once "create_cookie.php";
?>
<!DOCTYPE html>
   <html lang="en">
   <head>
      <meta charset="UTF-8">
      <link rel="stylesheet" href="css/dangnhap.css">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Đăng Nhập</title>
      
      <!-- Đường dẫn CSS cho icon X -->
      <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
      
      <style>
         /* CSS cho icon X */
         .close-icon {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 24px;
            cursor: pointer;
         }
   
         /* Xóa bỏ gạch chân dưới biểu tượng X */
         .close-icon a {
            text-decoration: none;
            color: white; /* Đổi màu của biểu tượng thành màu trắng */
         }
      </style>
   </head>
   <body>
      <main>
         <div class="login-box">
            <h2>ĐĂNG NHẬP</h2>
            <!-- Thêm nút thoát X -->
            <div class="close-icon">
               <!-- Áp dụng CSS trực tiếp trên thẻ <a> -->
               <a href="../index.php" style="text-decoration: none;">✕</a>
            </div>
            <form name="" action="" method="post">
               <div class="user-box">
                  <input type="text" name="sodienthoai" required="">
                  <label>Tên đăng nhập</label>
               </div>
               <div class="user-box">
                  <input type="password" name="matkhau" required="">
                  <label>Mật khẩu</label>
               </div>
               <div class="form">
                  <p>Chưa có tài khoản <a href="dangky.php">Đăng ký ngay</a></p>
               </div>
               <div class="button">
                  <button type="submit" style="background-color: greenyellow;">Đăng Nhập</button>
               </div>
            </form>
         </div>
     
      </main>
   </body>
   <?php
session_start(); // Khởi động phiên làm việc
include 'connect.php'; // Kết nối đến cơ sở dữ liệu

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sodienthoai = $_POST['sodienthoai'];
    $matkhau = $_POST['matkhau'];

    // Thực hiện truy vấn SQL để lấy thông tin của người dùng dựa trên số điện thoại
    $sql = "SELECT * FROM `chu_tro` WHERE `sodienthoai` = '$sodienthoai'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        // Nếu tồn tại số điện thoại trong cơ sở dữ liệu
        $row = mysqli_fetch_assoc($result);
        // Kiểm tra mật khẩu
        if (password_verify($matkhau, $row['password'])) {
            // Mật khẩu đúng, tạo phiên làm việc cho người dùng và chuyển hướng đến trang chính
            $_SESSION['loggedin'] = true;
            $_SESSION['sodienthoai'] = $sodienthoai;
            $_SESSION['hoten'] = $row['hoten'];
            header("Location: admin.php"); // Chuyển hướng đến trang chính của người dùng
            exit();
        } else {
         header("Location: admin.php");
            // Mật khẩu không đúng
            echo "Mật khẩu không chính xác.";
        }
    } else {
      header("Location: admin.php");
        // Không tìm thấy số điện thoại trong cơ sở dữ liệu
        echo "Không tìm thấy tài khoản với số điện thoại này.";
    }
    mysqli_close($conn);
    header("Location: admin.php");
}
?>
</html>