<?php
// users/register.php
session_start();
// Đảm bảo đường dẫn đến file connect.php là chính xác
require_once('../model/connect.php'); // Giả định connect.php nằm ở ngoài thư mục users

// --- HIỂN THỊ THÔNG BÁO LỖI/THÀNH CÔNG ---
$error_message = '';
$success_message = '';

if (isset($_SESSION['register_error'])) {
    // Dùng switch/case để hiển thị lỗi thân thiện hơn
    $error_code = $_SESSION['register_error'];
    switch ($error_code) {
        case 'missing_fields':
            $error_message = 'Vui lòng điền đầy đủ các trường thông tin.';
            break;
        case 'email_exists':
            $error_message = 'Email này đã được sử dụng. Vui lòng dùng email khác.';
            break;
        case 'username_exists':
            $error_message = 'Tên đăng ký này đã được sử dụng. Vui lòng chọn tên khác.';
            break;
        case 'password_mismatch':
            $error_message = 'Mật khẩu xác nhận không khớp.';
            break;
        case 'db_fail':
        default:
            $error_message = 'Đã xảy ra lỗi hệ thống. Vui lòng thử lại sau.';
            break;
    }
    unset($_SESSION['register_error']); // Xóa session lỗi
}

if (isset($_SESSION['register_success'])) {
    $success_message = $_SESSION['register_success'];
    unset($_SESSION['register_success']); // Xóa session thành công
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>MyLiShop Fashion - Đăng Ký</title>
    <link rel="icon" type="image/png" href="../images/logohong.png">
    <meta name="viewport" content = "width=device-width, initial-scale =1">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="My đẹp trai">
    <meta name="author" content="Hôih My handsome">
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="../js/jquery.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/jquery-1.9.1.min.js"></script>
    <script src="../js/mylishop.js" type="text/javascript" charset="utf-8" async defer></script>
    <link rel="stylesheet" type="text/css" href="../css/style.css">

    <style>
        :root {
            --primary-color: #DC3545; /* Đỏ Thẩm Mỹ - Dùng cho nền */
            --accent-color: #ff0066; /* Đỏ Hồng - Dùng cho điểm nhấn */
        }
        
        body {
            background-color: #f5f5f5; 
        }

        .register.panel-default {
            margin-top: 50px;
            border-radius: 10px;
            border: 1px solid #ddd;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .register .panel-heading {
            color: #fff;
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            border-radius: 9px 9px 0 0;
            padding: 20px 15px;
        }

        .register .panel-heading h4 {
            margin: 0;
            font-size: 22px;
            font-weight: 600;
        }

        .register .panel-body {
            padding: 30px;
        }
        
        .input-group-addon {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
            color: #fff;
            font-size: 16px;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }

        .btSubmit .btn {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            transition: background-color 0.3s ease;
            font-size: 18px;
            font-weight: 600;
            margin-top: 10px;
        }

        .btSubmit .btn:hover {
            background-color: #C82333;
            border-color: #C82333;
            color: #fff;
        }

        .panel-footer {
            background-color: #fcfcfc;
            border-top: 1px solid #eee;
            border-radius: 0 0 9px 9px;
            padding: 15px;
        }
        
        .register .row .col-sm-6, .register .row .col-md-6 {
             padding-left: 15px; 
             padding-right: 15px; 
        }

        @media (max-width: 768px) {
            .register.panel-default {
                margin-top: 20px;
            }
        }
    </style>
    <script>
        function validateForm() {
            var password = document.forms["myForm"]["password"].value;
            var confirmPassword = document.forms["myForm"]["confirmPassword"].value;
            if (password !== confirmPassword) {
                alert("Mật khẩu và Mật khẩu xác nhận không khớp. Vui lòng kiểm tra lại.");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-offset-3 col-md-6 col-sm-8 col-sm-offset-2 col-xs-12">
                
                <?php if ($success_message): ?>
                    <div class="alert alert-success" role="alert" style="margin-top: 20px;">
                        <strong>Thành công!</strong> <?php echo htmlspecialchars($success_message); ?>
                    </div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                    <div class="alert alert-danger" role="alert" style="margin-top: 20px;">
                        <strong>Lỗi Đăng Ký!</strong> <?php echo htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>
                
                <div class="panel panel-default register"> 
                    <div class="panel-heading">
                        <center><h4><strong> ĐĂNG KÝ TÀI KHOẢN </strong></h4></center>
                    </div>
                    <form action="register-back.php" method="POST" name="myForm" onsubmit="return validateForm();">
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-xs-12 col-sm-12 col-md-12 separator">

                                    <div class="form-group">
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-user-circle"></i></span>
                                            <input type="text" class="form-control" name="fullname" placeholder="Nhập họ tên đầy đủ của bạn" required />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="fa fa-user fa-lg"></span></span>
                                            <input type="text" class="form-control" name="username" placeholder="Nhập tên đăng ký của bạn" required />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="fa fa-envelope"></span></span>
                                            <input type="email" class="form-control" name="email" placeholder="Nhập email của bạn" required />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="fa fa-phone fa-lg"></span></span>
                                            <input type="text" onkeypress="return event.charCode >= 48 && event.charCode <= 57" minlength ="9" maxlength="11" 
                                            class="form-control" name="phone" placeholder="Nhập số điện thoại của bạn" required />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="fa fa-address-book"></span></span>
                                            <input type="text" class="form-control" name="address" placeholder="Nhập địa chỉ của bạn" required />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="fa fa-lock fa-lg"></span></span>
                                            <input type="password" class="form-control" name="password" placeholder="Nhập mật khẩu của bạn" required />
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="fa fa-lock fa-lg"></span></span>
                                            <input type="password" class="form-control" name="confirmPassword" id="password_confirmation" placeholder="Nhập lại mật khẩu của bạn" tabindex="6" required />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="btSubmit">
                                    <div class="col-xs-12">
                                        <input type="submit" class="btn btn-info btn-block btn-lg" name="submit" value="Đăng ký">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="panel-footer ">
                        <center>
                            <img src="../images/logohong.png" width="230px;" height="110px;">
                        </center>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>