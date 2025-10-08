<?php 
$error='';
   if($_SERVER["REQUEST_METHOD"] == "POST") {
      $sodienthoai = $_POST['matkhau'];
      $matkhau = md5($_POST['matkhau']);
      if(empty($matkhau) || empty($sodienthoai)) {
         $error = "Bạn cần nhập tên đăng nhập và mật khẩu";
      }
      if(empty($error)) {
         require "connect.php";        

         $sql = "SELECT * FROM chu_tro WHERE sodienthoai ='$sodienthoai' and password='$matkhau'";
         $result = mysqli_query($conn,$sql);
         //Kiểm tra xem kết quả trả về trống hay không
         if(mysqli_num_rows($result)==1){
            $row = mysqli_fetch_assoc($result);
            // setcookie("kh_tendangnhap",$kh_tendangnhap,time()+30810672000);
            setcookie("ct_cccd",$row['ct_cccd'],time()+30810672000);
            setcookie("password",$row['password'],time()+30810672000);
            setcookie("sodienthoai",$row['sodienthoai'],time()+30810672000);
            header("location: admin.php");
         }else {
            $error = "Tên đăng nhập hoặc mật khẩu không hợp lệ";
            header("location: dangnhap.php");
         }

      }
   }

?>