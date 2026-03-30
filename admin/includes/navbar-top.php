<nav class="sb-topnav navbar navbar-expand navbar-dark" style="background-color: #343a40">
            <!-- Navbar Brand-->
            <a class="navbar-brand w-100 ps-3"href="index.html"><h2>CAKE</h2></a>
            <!-- Sidebar Toggle-->
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!">
                <i class="fas fa-bars"></i>
            </button>
            <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user fa-fw"></i><?= $_SESSION['auth_user']['user_name'];?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li>              
                            <form action="../allcode.php" method="POST">
                                <button name="logout_btn" type="submit" class="dropdown-item">Đăng xuất</button>
                            </form>
                        </li>
                    </ul>
            </ul>
        </nav>