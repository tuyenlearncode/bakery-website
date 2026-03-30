<?php
    // include('authentication.php');
    include('config.php');
?>
<?php
$sql_lietke_sp="SELECT * FROM tbl_sanpham,tbl_danhmuc WHERE tbl_sanpham.id_danhmuc=tbl_danhmuc.id_danhmuc ORDER BY id_sanpham DESC";
$query_lietke_sp=mysqli_query($mysqli,$sql_lietke_sp);
?>
<div class="container-fluid px-4">
    <h1 class="mt-4">Quản lý sản phẩm</h1>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Sản phẩm
                    <a href="themsp.php" class="btn btn-primary float-end">Thêm sản phẩm</a>
                    </h4>
                </div>
                <div class="card-body">
                        <table id="myDataTable" class="table table-bordered">
                          <tr>
                            <th> Id </th>
                            <th> Tên sản phẩm </th>
                            <th> Hình ảnh </th>
                            <th> Giá sp </th>
                            <th> Số lượng </th>
                            <th> Danh mục </th>
                            <th> Mã sp </th>
                            <th> Tóm tắt </th>
                            <th> Trạng thái </th>
                            <th> Quản lý </th>
                          </tr>
                          <?php
                            $i=0;
                            while ($row = mysqli_fetch_array($query_lietke_sp)){
                            $i++;
                            ?>
                          <tr>
                            <td><?php echo $i ?></td>
                            <td><?php echo $row['tensanpham'] ?></td>
                            <td><img src="modules/quanlysp/uploads/<?php echo $row['hinhanh'] ?>" width="100px"></td>
                            <td><?php echo $row['giasp'] ?></td>
                            <td><?php echo $row['soluong'] ?></td>
                            <td><?php echo $row['tendanhmuc'] ?></td>
                            <td><?php echo $row['masp'] ?></td>
                            <td><?php echo $row['tomtat'] ?></td>
                            <td><?php if($row['tinhtrang']==1){
                              echo 'Kich hoat';
                            }else{
                              echo 'An';
                            } ?></td>
                          
                            <td>
                                <a class="btn btn-danger" href="modules/quanlysp/xuly.php?idsanpham=<?php echo $row['id_sanpham'] ?>">Xóa</a>  <a class="btn btn-success" href="?action=quanlysanpham&query=sua&idsanpham=<?php echo $row['id_sanpham'] ?>">Sửa</a>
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
    <?php    
    // include("modules/main.php");
    ?>
</div>

