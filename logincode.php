<?php
    session_start();
    include('admin/config/dbcon.php');
    if(isset($_POST['login_btn'])){
        
        $email=mysqli_real_escape_string($conn,$_POST['email']);
        $password=mysqli_real_escape_string($conn,$_POST['password']);

        $login_query="SELECT * FROM users WHERE email='$email' AND password='$password' LIMIT 1";
        $login_query_run=mysqli_query($conn,$login_query);

        if(mysqli_num_rows($login_query_run)>0){
            foreach($login_query_run as $data){
                $user_id=$data['id'];
                $user_name=$data['fname'].' '.$data['lname'];
                $user_email=$data['email'];
                $role_as=$data['role_as'];
            }
            
            $_SESSION['auth']=true;
            $_SESSION['auth_role']="$role_as";//1=admin, 0=user
            $_SESSION['auth_user']=[
                'user_id'=>$user_id,
                'user_name'=>$user_name,
                'user_email'=>$user_email,
            ];

            if($_SESSION['auth_role']==1){
                $_SESSION['message']="Chào mừng đến với bảng điểu khiển";
                header("Location: admin/index.php");
                exit(0);
            }elseif($_SESSION['auth_role']==0){
                $_SESSION['message']="Bạn đã đăng nhập";
                header("Location: index.php");
                exit(0);
            }
        }
        else{
            $_SESSION['message']="Email hoặc mật khẩu không hợp lệ";
            header("Location: login.php");
            exit(0);
        }
    }
    else{
        $_SESSION['message']="Bạn không được phép truy cập vào trang này";
        header("Location: login.php");
        exit(0);
    }
?>