<?php
    include('authentication.php');
    include('includes/header.php');
?>
<div class="container-fluid px-4">
    <h1 class="mt-4">USERS</h1>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Chỉnh sửa User</h4>
                </div>
                <div class="card-body">
                    <?php
                        if(isset($_GET['id'])){
                            $user_id=$_GET['id'];
                            $users="SELECT * FROM users WHERE id='$user_id'";
                            $user_run=mysqli_query($conn,$users);

                            if(mysqli_num_rows($user_run)>0){
                                foreach($user_run as $user){
                                    ?>

                            <form action="code.php" method="POST">
                                <input type="hidden" name="user_id" value="<?=$user['id'];?>">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="">Họ</label>
                                        <input type="text" name="fname" value="<?=$user['fname'];?>" class="form-control" >
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="">Tên</label>
                                        <input type="text" name="lname" value="<?=$user['lname'];?>" class="form-control">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="">Email</label>
                                        <input type="text" name="email" value="<?=$user['email'];?>" class="form-control">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="">Mật khẩu</label>
                                        <input type="password" name="password" value="<?=$user['password'];?>" class="form-control">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="">Vai trò</label>
                                        <select name="role_as" required class="form-control">
                                            <option value="" >Lựa chọn</option>
                                            <option value="1"<?= $user['role_as']==1 ? 'selected':''?>>Admin</option>
                                            <option value="0"<?= $user['role_as']==0 ? 'selected':''?>>User</option>
                                        </select>                            
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="">Trạng thái</label>
                                        <input type="checkbox" name="status" <?= $user['status']==1 ? 'checked':''?> width="70px" height="70px">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <button type="submit" name="update_user" class="btn btn-primary">Cập nhật User</button>
                                    </div>
                                </div>
                                
                            </form>
                    <?php
                                }
                            }else{
                                ?>
                                <h4>No record Found</h4>
                                <?php
                            }
                        }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
    include('includes/footer.php');
    include('includes/scripts.php');
?>