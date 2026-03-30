<?php
    include('../../config.php');

    $tenloaisp = $_POST['tendanhmuc'];
    $thutu = $_POST['thutu'];
    if (isset($_POST['themdanhmuc'])){
        $sql_them="INSERT INTO tbl_danhmuc(tendanhmuc,thutu) VALUE('".$tenloaisp."','".$thutu."')";
        mysqli_query($mysqli,$sql_them);
        header('Location:../../lietke-danhmuc.php');
        exit(0);
    } elseif(isset($_POST['suadanhmuc'])){
        $sql_update="UPDATE tbl_danhmuc SET tendanhmuc='".$tenloaisp."',thutu='".$thutu."' WHERE id_danhmuc='$_GET[iddanhmuc]'";
        mysqli_query($mysqli,$sql_update);
        header('Location:../../lietke-danhmuc.php');
        exit(0);
    } else{
        $id=$_GET['iddanhmuc'];
        $sql_xoa = "DELETE FROM tbl_danhmuc WHERE id_danhmuc ='".$id."'";
        mysqli_query($mysqli,$sql_xoa);
        header('Location:../../lietke-danhmuc.php');
        exit(0);
    }
?>