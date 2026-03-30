<?php
    session_start();
    if(isset($_SESSION['auth'])){
        if(!isset($_SESSION['message'])){
            $_SESSION['message']="Bạn đã đăng nhập";
        }
        header("Location: index.php");
        exit(0);
    }
    include('includes/header.php');
    include('includes/navbar.php');
?>
<div class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <?php include('message.php');?>
                <div class="card">
                    <div class="card-header">
                        <h4>Đăng ký</h4>
                    </div>
                    <div class="card-body">
                        <form action="registercode.php" method="POST">
                            <div class="form-group mb-3">
                                    <label for="">Họ</label>
                                    <input required type="text" name="fname" placeholder="Nhập họ của bạn" class="form-control">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="">Tên</label>
                                    <input required type="text" name="lname" placeholder="Nhập tên của bạn" class="form-control">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="">Email</label>
                                    <input required type="email" name="email" placeholder="Nhập Email" class="form-control">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="">Mật khẩu</label>
                                    <input required type="password" name="password" placeholder="Nhập mật khẩu" class="form-control">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="">Xác nhận mật khẩu</label>
                                    <input required type="password" name="cpassword" placeholder="Nhập mật khẩu" class="form-control">
                                </div>
                                <div class="form-group mb-3">
                                    <button type="submit" name="register_btn" class="btn btn-primary">Đăng Ký</button>
                                </div>
                            </div>
                        </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include('includes/footer.php');
?>