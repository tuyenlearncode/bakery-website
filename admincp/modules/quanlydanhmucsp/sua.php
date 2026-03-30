    <?php
    $sql_sua_danhmucsp="SELECT * FROM tbl_danhmuc WHERE id_danhmuc='$_GET[iddanhmuc]' LIMIT 1";
    $query_sua_danhmucsp=mysqli_query($mysqli,$sql_sua_danhmucsp);
    ?>
<div class="row">
<div class="col-md-8 " style="margin-left:200px;" >
    <div class="card">
        <div class="card-header">
            <h3 align=center>Sửa danh mục sản phẩm
            </h3>
            <br>
    <!-- <table class="table-danhmuc" border="1"> -->
    <form method="POST" action="modules/quanlydanhmucsp/xuly.php?iddanhmuc=<?php echo $_GET['iddanhmuc'] ?>">
    <?php
    while($dong=mysqli_fetch_array($query_sua_danhmucsp)){

    ?>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="">Tên danh mục </label>
            <input type="text" value="<?php echo $dong['tendanhmuc']?>" name="tendanhmuc">
        </div>
        <br>
        <div class="col-md-6 mb-3">
            <label for="">Thứ tự</label>
            <input type="text" value="<?php echo $dong['thutu']?>" name="thutu">        
        </div>
        <input class="btn btn-success" style="width: 200px; height:50px; margin-left: 20px;" type="submit" name="suadanhmuc" value="Sửa danh mục sản phẩm"></td>
    </div>
        <?php
    }
    ?>   
    </form>
    <!-- </table> -->