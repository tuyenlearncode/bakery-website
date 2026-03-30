
<?php
    include('includes/header.php');
?>
<div class="container-fluid px-4">
    <h1 class="mt-4">Danh mục</h1>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Thêm danh mục
                    <a href="lietke-danhmuc.php" class="btn btn-danger float-end">Quay lại</a>                    </h4>
                    <div class="col-md-8">
                    <table class="table-danhmuc table table-bordered" border="1">
 <form method="POST" action="modules/quanlydanhmucsp/xuly.php">
    <tr>
        <td> Tên danh mục </td>
        <td><input type="text" name="tendanhmuc"></td>
    
    </tr>
    <tr>
        <td> Thứ tự </td>
        <td><input type="text" name="thutu"></td>
    </tr>
    <tr>
        <td colspan="2"><input class="btn btn-success" type="submit" name="themdanhmuc" value="Thêm danh mục sản phẩm"></td>
    </tr>
 </form>
</table>
</div>



