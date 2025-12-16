<?php
require_once('../model/header.php');
require_once('../model/connect.php'); // file connect PDO
error_reporting(2);

// --- XỬ LÝ THÔNG BÁO CHUNG ---
if (isset($_GET['ps'])) {
    echo "<script type=\"text/javascript\">alert(\"Bạn đã xóa sản phẩm thành công!\");</script>";
}
if (isset($_GET['pf'])) {
    echo "<script type=\"text/javascript\">alert(\"Không thể xóa sản phẩm!\");</script>";
}
if (isset($_GET['addps'])) {
    echo "<script type=\"text/javascript\">alert(\"Bạn đã thêm sản phẩm thành công!\");</script>";
}
if (isset($_GET['addpf'])) {
    echo "<script type=\"text/javascript\">alert(\"Thêm sản phẩm thất bại!\");</script>";
}
if (isset($_GET['dels'])) {
    echo "<script type=\"text/javascript\">alert(\"Bạn đã xóa đơn hàng thành công!\");</script>";
}
if (isset($_GET['delerr'])) {
    echo "<script type=\"text/javascript\">alert(\"Không thể xóa đơn hàng!\");</script>";
}
if (isset($_GET['upds'])) {
    echo "<script type=\"text/javascript\">alert(\"Cập nhật đơn hàng thành công!\");</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Admin - Dashboard</title>
    <link rel="stylesheet" href="./bower_components/bootstrap/dist/css/bootstrap.css">
    <link rel="stylesheet" href="./bower_components/bootstrap/dist/css/bootstrap-theme.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"> 
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.0/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    
    <style>
        .page-header {
            margin-top: 20px;
            padding-bottom: 9px;
            border-bottom: 1px solid #eee;
        }
        .panel-widget {
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px; 
        }
        .widget-icon {
            font-size: 50px;
            opacity: 0.5;
            float: right;
            margin-top: 5px;
        }
        .nav-tabs {
            margin-bottom: 15px;
        }
        .table-admin th {
            background-color: #f7f7f7;
        }
    </style>
</head>
<body>
    <div id="page-wrapper">
        <div class="container-fluid">
            
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h1 class="page-header">Dashboard Tổng quan</h1>
                </div>
            </div>

            <div class="row">
                <?php
                    // Thử lấy dữ liệu thống kê
                    $count_products = '...';
                    $count_orders = '...';
                    try {
                        $count_products = $conn->query("SELECT COUNT(id) FROM products")->fetchColumn();
                        $count_orders = $conn->query("SELECT COUNT(id) FROM orders")->fetchColumn();
                    } catch (PDOException $e) {
                        $count_products = 'Lỗi DB';
                        $count_orders = 'Lỗi DB';
                    }
                ?>
                
                <div class="col-lg-4 col-md-6">
                    <div class="panel panel-primary panel-widget">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3"><i class="fa fa-cubes widget-icon"></i></div>
                                <div class="col-xs-9 text-right">
                                    <div style="font-size: 30px; font-weight: bold;"><?php echo $count_products; ?></div>
                                    <div>Tổng Sản phẩm</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="panel panel-green panel-widget">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3"><i class="fa fa-shopping-cart widget-icon"></i></div>
                                <div class="col-xs-9 text-right">
                                    <div style="font-size: 30px; font-weight: bold;"><?php echo $count_orders; ?></div>
                                    <div>Tổng Đơn hàng</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <ul class="nav nav-tabs">
                        <li class="active"><a data-toggle="tab" href="#products">Danh sách Sản phẩm</a></li>
                        <li><a data-toggle="tab" href="#orders">Danh sách Đơn hàng</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="tab-content">
                
                <div id="products" class="tab-pane fade in active">
                    
                    <h2 style="float: left;">Sản phẩm</h2>
                    <a href="product-add.php" class="btn btn-success" style="float: right; margin-top: 20px;">
                        <i class="fa fa-plus-circle"></i> Thêm sản phẩm
                    </a>
                    <div class="clearfix"></div>

                    <div class="row" style="margin-bottom: 15px; margin-top: 15px;">
                        <div class="col-md-4">
                             <input type="text" class="form-control" id="productSearch" placeholder="Tìm kiếm theo Tên sản phẩm...">
                        </div>
                    </div>
                    <table class="table table-striped table-bordered table-hover table-admin" id="productTable">
                        <thead>
                            <tr align="center">
                                <th> ID </th>
                                <th> Tên sản phẩm </th>
                                <th> Mã danh mục </th>
                                <th> Hình ảnh </th>
                                <th> Giá </th>
                                <th> Giảm giá </th>
                                <th> Sửa </th>
                                <th> Xóa </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            try {
                                $sql = "SELECT id, name, category_id, image, price, saleprice FROM products ORDER BY id DESC";
                                $stmt = $conn->prepare($sql);
                                $stmt->execute();
                                $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                foreach ($products as $row) {
                                    $thumbImage = (!empty($row['image'])) ? "../" . $row['image'] : "";
                            ?>
                            <tr class="odd gradeX" align="center">
                                <td><?php echo htmlspecialchars($row['id']); ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['category_id']); ?></td>
                                <td>
                                    <img src="<?php echo htmlspecialchars($thumbImage); ?>" width="100px" height="100px">
                                </td>
                                <td><?php echo htmlspecialchars(number_format($row['price'])); ?> đ</td>
                                <td><?php echo htmlspecialchars(number_format($row['saleprice'])); ?> đ</td>

                                <td class="center">
                                    <a href="product-edit.php?idProduct=<?php echo $row['id']; ?>"><i
                                            class="fa fa-pencil fa-lg" title="Chỉnh sửa"></i> Sửa</a>
                                </td>
                                <td class="center">
                                    <a href="product-delete.php?idProducts=<?php echo $row['id']; ?>" onclick="return confirm('Bạn chắc chắn muốn xóa sản phẩm này?');"><i
                                            class="fa fa-trash-o fa-lg" title="Xóa"></i> Xóa</a>
                                </td>
                            </tr>
                            <?php
                                }
                            } catch (PDOException $e) {
                                // Hiển thị lỗi thân thiện hơn
                                echo '<tr><td colspan="8" class="text-center text-danger">Lỗi truy vấn sản phẩm: Vui lòng kiểm tra lại bảng `products`.</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div> <div id="orders" class="tab-pane fade">
                    <h2>Đơn hàng</h2>
                    <a href="order-add.php" class="btn btn-primary" style="float: right; margin-top: 20px; margin-left: 10px;">
                        <i class="fa fa-plus-circle"></i> Tạo Đơn hàng mới
                    </a>
                    <div class="clearfix"></div>

                    <table class="table table-striped table-bordered table-hover table-admin">
                        <thead>
                            <tr align="center">
                                <th> ID Đơn hàng </th>
                                <th> Tên khách hàng </th>
                                <th> Tổng tiền </th>
                                <th> Ngày đặt </th>
                                <th> Trạng thái </th>
                                <th> Chi tiết/Sửa </th>
                                <th> Xóa </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            try {
                                // *** LỖI ĐÃ ĐƯỢC KHẮC PHỤC: CHỈ TRUY VẤN CÁC CỘT ĐÃ XÁC NHẬN TỒN TẠI ***
                                $sql_orders = "SELECT id, fullname, total_price, created_at FROM orders ORDER BY id DESC";
                                $stmt_orders = $conn->prepare($sql_orders);
                                $stmt_orders->execute();
                                $orders = $stmt_orders->fetchAll(PDO::FETCH_ASSOC);
                                
                                if(empty($orders)) {
                                    echo '<tr><td colspan="7" class="text-center">Không có đơn hàng nào.</td></tr>';
                                }

                                foreach ($orders as $order) {
                            ?>
                            <tr class="odd gradeX" align="center">
                                <td><?php echo htmlspecialchars($order['id']); ?></td>
                                <td><?php echo htmlspecialchars($order['fullname']); ?></td>
                                <td><?php echo htmlspecialchars(number_format($order['total_price'])); ?> đ</td>
                                <td><?php echo htmlspecialchars($order['created_at']); ?></td>
                                
                                <td><span class="label label-warning">N/A</span></td> 

                                <td class="center">
                                    <a href="order-edit.php?id=<?php echo $order['id']; ?>"><i
                                            class="fa fa-pencil fa-lg" title="Chỉnh sửa"></i> Sửa/Xem</a>
                                </td>
                                <td class="center">
                                    <a href="order-delete.php?id=<?php echo $order['id']; ?>" onclick="return confirm('Bạn chắc chắn muốn xóa đơn hàng #<?php echo $order['id']; ?>?');"><i
                                            class="fa fa-trash-o fa-lg" title="Xóa"></i> Xóa</a>
                                </td>
                            </tr>
                            <?php
                                }
                            } catch (PDOException $e) {
                                // Nếu vẫn còn lỗi, hiển thị lỗi chi tiết (bạn có thể xóa sau khi debug)
                                // echo '<tr><td colspan="7" class="text-center text-danger">Lỗi CSDL: ' . $e->getMessage() . '</td></tr>';
                                
                                // Hiển thị thông báo lỗi cuối cùng
                                echo '<tr><td colspan="7" class="text-center text-danger">Đã xảy ra lỗi truy vấn. Vui lòng kiểm tra lại tên bảng `orders`.</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div> </div> </div></div><script>
        $(document).ready(function(){
            $("#productSearch").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                $("#productTable tbody tr").filter(function() {
                    // Lọc theo cột Tên sản phẩm (cột thứ 2, index 1)
                    $(this).toggle($(this).find("td:eq(1)").text().toLowerCase().indexOf(value) > -1)
                });
            });
        });
    </script>
    </body>
</html>