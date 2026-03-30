<?php
   session_start();
?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>
    <?php
    include("admincp/config.php");
    include('admin/config/dbcon.php');
    ?>
    <div class="main">
    <div class="banner">
            <span>CAKE</span>
            <p>Uy tín - Tận tâm - Hài lòng</p>           
    </div>
    <div class="menu">
                <a href="index.php">Trang chủ</a>
                <a href="">Giới thiệu</a>
                <a href="">Dịch vụ</a>
                <a href="">Sản phẩm</a>
                <a href="">Liên hệ</a>
                <div class="search-bar">
                    <div class="find-sp">
                        <form action="index.php?quanly=timkiem" method="POST">
                        <input type="text" placeholder="Tìm kiếm sản phẩm" name="tukhoa">
                        <input type="submit" name="timkiem" value="Tìm">

                        </form>
                        
                    </div>
                    <?php if(isset($_SESSION['auth_user'])) : ?>
                <div class="dropdown">
                    <a href="" class="dropbtn" style="">            
                        <?= $_SESSION['auth_user']['user_name'];?></a>
                    <div class="dropdown-content">  
                        <!-- <li> -->
                            <form action="allcode.php" method="POST">
                                <button name="logout_btn" type="submit" class="dropdown-item">Đăng xuất</button>
                            </form>
                        <!-- </li> -->
                    </div>
                </div>
                <?php else :?>
                    <!-- <li class="nav-item"> -->
                <a class="nav-link" style=" float:right;"  href="login.php">Đăng Nhập</a>
                    <!-- </li> -->
                    <?php endif; ?>
                </div>
                <style>
                    .search-bar {
                    display: flex;
                    justify-content: flex-end;
                    align-items: center;
                    height: 100%;
                    }
                    .find-sp {
                    display: flex;
                    }
                </style>
                
        <style>
            .dropbtn{
                padding-top:10px;
                color: rgb(113, 38, 10);
            }
            .dropdown-item{
                padding:10px;
                background-color:white;
                color:black;
            }
            .dropdown {
                position: relative;
                display: inline-block;
            }
            /* Dropdown Content (Hidden by Default) */
            .dropdown-content {
                margin-top:35px;
                /* margin-left:280px; */
                display: none;
                position: absolute;
                background-color: #f9f9f9;
                box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
                /* z-index: 1; */
            }
            
            /* Links inside the dropdown */
            .dropdown-content a {
                color: black;
                text-decoration: none;
                display: block;
            }
            /* Change color of dropdown links on hover */
            .dropdown-content a:hover {background-color: #f1f1f1}
            
            /* Show the dropdown menu on hover */
            .dropdown:hover .dropdown-content {
                display: block;
            }
        </style>
        <div class="clear">

        </div>
        </div>
      
<div class="clear">

</div>
<?php
    include("pages/menu.php");
?>
        
        <div class="phai">
            <div class="slide"><img src="./HinhAnh/back_ground.jpg" width="770px" alt=""></div>
            <div class="sanpham">
            

<?php
include("pages/main.php");

?>
<div class="clear">
            
</div>   

            
            </div>
        </div>
<div class="clear">
            
</div>    
        <?php
        include("pages/footer.php");
        ?>
    </div>
</body>
</html>