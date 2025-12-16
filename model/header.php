<?php
// === PHẦN BẮT ĐẦU SESSION PHP ===
// Đảm bảo session đã được bắt đầu
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Giả định: 
// - $_SESSION['user'] được set khi người dùng ĐĂNG NHẬP thành công (thường là true hoặc ID user).
// - $_SESSION['user_name'] chứa tên người dùng để hiển thị (ví dụ: "Nguyễn Văn A").
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Header - MyLiShop</title>
    
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        /* CSS */
        .navbar {
            background-color: #fff;
            border: none;
            border-bottom: 3px solid #CC0000; /* Đỏ đậm cho đường viền dưới */
            margin-bottom: 0;
            border-radius: 0;
            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
            padding: 10px 15px;
        }

        .navbar-nav>li>a {
            font-size: 15px;
            font-weight: 500;
            color: #333 !important;
            padding: 10px 15px;
            transition: all 0.3s ease;
        }

        .navbar-nav>li>a:hover,
        .navbar-nav>li.active>a {
            color: #CC0000 !important; /* Màu đỏ đậm khi hover và active */
            background-color: transparent;
        }

        .navbar-nav .dropdown-menu {
            background-color: #fff;
            border: 1px solid #CC0000; /* Viền menu thả xuống màu đỏ */
            border-radius: 5px;
            padding: 0;
            min-width: 200px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .navbar-nav .dropdown-menu>li>a {
            padding: 10px 20px;
            color: #333 !important;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .navbar-nav .dropdown-menu>li>a:hover {
            background-color: #CC0000; /* Nền đỏ đậm khi hover */
            color: #fff !important;
        }

        .navbar-nav .dropdown-menu .divider {
            height: 1px;
            margin: 5px 0;
            overflow: hidden;
            background-color: #CC0000; /* Đường phân cách màu đỏ */
        }

        .navbar-toggle {
            border: none;
            background-color: #CC0000; /* Nền nút toggle màu đỏ */
        }

        .navbar-toggle .icon-bar {
            background-color: #fff;
        }

        .header-search {
            display: flex;
            margin-top: 5px;
        }

        .header-search input.form-control {
            border-radius: 20px 0 0 20px;
            border: 1px solid #ccc;
            padding: 6px 15px;
            font-size: 14px;
            width: 200px;
        }

        .header-search button.btn-search {
            border-radius: 0 20px 20px 0;
            border: 1px solid #CC0000; /* Viền nút tìm kiếm màu đỏ */
            background-color: #CC0000; /* Nền nút tìm kiếm màu đỏ */
            color: #fff;
            padding: 6px 12px;
            transition: 0.3s;
        }

        .header-search button.btn-search:hover {
            background-color: #990000; /* Đỏ tối hơn khi hover */
            color: #fff;
        }

        .btn.header-cart {
            background-color: #CC0000; /* Nền nút giỏ hàng màu đỏ */
            color: #fff;
            border-radius: 25px;
            font-weight: 600;
            padding: 6px 15px;
            transition: 0.3s;
        }

        .btn.header-cart:hover {
            background-color: #990000; /* Đỏ tối hơn khi hover */
            color: #fff;
        }

        #cart-total {
            font-weight: 700;
        }

        /* Style CHO NÚT USER (Đã tối ưu để hiển thị icon) */
        .user-menu .dropdown-toggle {
            padding-top: 10px !important; 
            padding-bottom: 10px !important;
            font-weight: 500;
            color: #333 !important; /* Màu chữ mặc định */
        }
        
        .user-menu .dropdown-toggle:hover {
            color: #CC0000 !important; /* Màu đỏ đậm khi hover */
        }
        
        .header-user-icon {
            font-size: 16px;
            color: #CC0000; /* Màu icon đỏ */
        }

        .user-menu .dropdown-toggle:hover .header-user-icon {
            color: #990000; /* Màu icon đỏ tối hơn khi hover */
        }
        
        .user-menu .dropdown-menu {
            right: 0;
            left: auto; 
        }

        @media (max-width: 768px) {
            .header-search input.form-control {
                width: 120px;
            }

            .header-search {
                flex-direction: column;
                margin-top: 5px;
            }
            
            .user-menu .dropdown-menu {
                right: auto;
                left: 0;
            }
        }

        @media (max-width: 480px) {
            .navbar-nav>li>a {
                padding: 8px 10px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

<header>
    <nav class="navbar navbar-default">
        <div class="container-fluid">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse"
                    data-target="#navbar-main">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="index.php" style="font-weight:bold; color:#CC0000; font-size:24px;">
                    MyBox-Shop
                </a>
            </div>

            <div class="collapse navbar-collapse" id="navbar-main">
                <ul class="nav navbar-nav">
                    <li><a href="index.php">Trang Chủ</a></li>
                    <li><a href="introduceshop.php">Dịch Vụ</a></li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            Sản Phẩm <b class="fa fa-caret-down"></b>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="fashionboy.php"><i class="fa fa-caret-right"></i> Thời Trang Nam</a></li>
                            <li class="divider"></li>
                            <li><a href="fashiongirl.php"><i class="fa fa-caret-right"></i> Thời Trang Nữ</a></li>
                            <li class="divider"></li>
                            <li><a href="newproduct.php"><i class="fa fa-caret-right"></i> Hàng Mới Về</a></li>
                        </ul>
                    </li>
                    <li><a href="lienhe.php">Liên Hệ</a></li>
                </ul>

                <ul class="nav navbar-nav navbar-right">
                    <li>
                        <form class="navbar-form" role="search" action="search.php" method="POST">
                            <div class="input-group header-search">
                                <input type="text" class="form-control" placeholder="Nhập từ khóa..." maxlength="50" name="search">
                                <span class="input-group-btn">
                                    <button class="btn btn-default btn-search" type="submit"><span class="fa fa-search"></span></button>
                                </span>
                            </div>
                        </form>
                    </li>
                    
                    <li class="dropdown user-menu">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" title="Tài khoản">
                            <span class="fa fa-user header-user-icon"></span> 
                            <?php if (isset($_SESSION['user_name'])) : // Hiển thị tên nếu có ?>
                                &nbsp;<?php echo htmlspecialchars($_SESSION['user_name']); ?>
                            <?php endif; ?>
                            <b class="fa fa-caret-down"></b>
                        </a>
                        
                        <ul class="dropdown-menu">
                            <?php if (isset($_SESSION['user'])) : // Đã đăng nhập ?>
                                <li><a href="users/logout.php"><i class="fa fa-sign-out"></i> Đăng xuất</a></li>
                                <li class="divider"></li>
                                <li><a href="#"><i class="fa fa-user-circle"></i> Hồ sơ của tôi</a></li>
                            <?php else : // Chưa đăng nhập ?>
                                <li><a href="users/login.php"><i class="fa fa-sign-in"></i> Đăng nhập</a></li>
                                <li class="divider"></li>
                                <li><a href="users/register.php"><i class="fa fa-user-plus"></i> Đăng ký</a></li>
                            <?php endif; ?>
                        </ul>
                    </li>
                    <li class="cart-total">
                        <a href="view-cart.php" title="Giỏ hàng">
                            <button type="button" class="btn header-cart">
                                <span class="fa fa-shopping-cart"></span>&nbsp;
                                <span id="cart-total">
                                    <?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>
                                </span> sản phẩm
                            </button>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> 

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

</body>
</html>