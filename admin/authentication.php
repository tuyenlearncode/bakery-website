<?php
session_start();
include('config/dbcon.php');
if(!isset($_SESSION['auth'])){
    $_SESSION['message']="Đăng nhập để truy cập vào bảng điều khiển";
    header("Location: ../login.php");
    exit(0);
}
else{
    if($_SESSION['auth_role']!=1){
        $_SESSION['message']="Bạn không phải ADMIN";
        header("Location: ../login.php");
        exit(0);
    }
}
?>