<?php
    include('authentication.php');
    include('includes/header.php');

?>
<?php
$sql_lietke_danhmucsp="SELECT * FROM tbl_danhmuc ORDER BY thutu DESC";
$query_lietke_danhmucsp=mysqli_query($mysqli,$sql_lietke_danhmucsp);
?>
<div class="container-fluid px-4">
    <h1 class="mt-4">Quản lý danh mục sản phẩm</h1>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Danh mục sản phẩm
                    <a href="modules/quanlydanhmucsp/them.php" class="btn btn-primary float-end">Thêm danh mục sản phẩm</a>
                    </h4>

                </div>
                <div class="card-body">
                        <table id="myDataTable" class="table table-bordered">
                                <tr>
                                    <th> Id </th>
                                    <th> Tên danh mục </th>
                                    <th> Chỉnh sửa </th>
                                    <th> Xóa </th>
                                </tr>
                            <?php
                                $i=0;
                                while ($row = mysqli_fetch_array($query_lietke_danhmucsp)){
                                $i++;
                                ?>
                                        <tr>
                                            <td><?php echo $i ?></td>
                                            <td><?php echo $row['tendanhmuc'] ?></td>
                                            <td>
                                                <form action="?action=quanlydanhmucsanpham&query=sua&iddanhmuc=<?php echo $row['id_danhmuc'] ?>" method="POST">
                                                    <button type="submit" class="btn btn-success" name="user_delete">Chỉnh sửa</button>
                                                </form>
                                            </td>
                                            <td>
                                                <form action="./modules/quanlydanhmucsp/xuly.php?iddanhmuc=<?php echo $row['id_danhmuc'] ?>" method="POST">
                                                    <button type="submit" class="btn btn-danger" name="user_delete">Xóa</button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                ?>
                        </table>

                </div>
            </div>
        </div>
    </div>
    <br>
    <?php    include("modules/main.php");?>
</div>
<?php
    include('includes/footer.php');
    include('includes/scripts.php');
?>