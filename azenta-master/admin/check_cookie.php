<?php
   //Kiểm tra xem cookie có tồn tại không
   if(!isset($_COOKIE['ct_cccd']) || !isset($_COOKIE['password']) || $_COOKIE['sodienthoai']) {
      echo"err";
      header("location: dangnhap.php");
   }
?>