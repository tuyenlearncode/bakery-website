<?php
    include('authentication.php');
    include('includes/header.php');
?>
<div class="container-fluid px-4">
    <h1 class="mt-4">USERS</h1>
    <div class="row">
        <div class="col-md-12">
            <?php include('message.php');?>
            <div class="card">
                <div class="card-header">
                    <h4>Đăng ký User
                    <a href="register-add.php" class="btn btn-primary float-end">Thêm Admin/User</a>
                    </h4>

                </div>
                <div class="card-body">
                        <table id="myDataTable" class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Họ</th>
                                    <th>Tên</th>
                                    <th>Email</th>
                                    <th>Vai trò</th>
                                    <th>Chỉnh sửa</th>
                                    <th>Xóa</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query="SELECT * FROM users";
                                $query_run=mysqli_query($conn,$query);
                                if(mysqli_num_rows($query_run) >0){
                                    foreach($query_run as $row){
                                        ?>
                                        <tr>
                                            <td><?= $row['id']; ?></td>
                                            <td><?= $row['fname']; ?></td>
                                            <td><?= $row['lname']; ?></td>
                                            <td><?= $row['email']; ?></td>
                                            <td>
                                                <?php
                                                    if($row['role_as']=='1'){
                                                        echo 'Admin';
                                                    }elseif($row['role_as']=='0'){
                                                        echo 'User';
                                                    }
                                                ?>
                                            </td>
                                            <td><a href="register-edit.php?id=<?= $row['id']; ?>" class="btn btn-success">Chỉnh sửa</a></td>
                                            <td>
                                                <form action="code.php" method="POST">
                                                    <button type="submit" class="btn btn-danger" name="user_delete" value="<?= $row['id']; ?>">Xóa</button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                }else{
                                }
                                ?>

                            </tbody>
                        </table>

                </div>
            </div>
        </div>
    </div>
</div>
<?php
    include('includes/footer.php');
    include('includes/scripts.php');
?>