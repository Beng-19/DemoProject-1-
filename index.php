<?php

// ĐẢM BẢO ĐƯỜNG DẪN ĐẾN connect.php LÀ CHÍNH XÁC
require_once('model/connect.php'); 

session_start();

$prd = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

// --- LOGIC XỬ LÝ LỌC SẢN PHẨM ---
$filter_mode_new = $_GET['mode_new'] ?? 'newest'; 

$sql_new = "SELECT id, image, name, price, saleprice, quantity, status FROM products WHERE status = 0";
$params_new = [];
$filter_description_new = "SẢN PHẨM PHỔ BIẾN";

switch ($filter_mode_new) {
    case 'sale':
        // Lọc theo giá sale > 0
        $sql_new .= " AND saleprice > 0 AND price > saleprice"; 
        $filter_description_new = "LỌC THEO GIÁ SALE";
        $sql_new .= " ORDER BY (price - saleprice) DESC"; 
        break;
        
    case 'newest':
        // Lọc theo sản phẩm mới nhất
        $filter_description_new = "LỌC THEO SẢN PHẨM MỚI NHẤT";
        $sql_new .= " ORDER BY created_at DESC";
        break;
        
    case 'top_selling':
        // Lọc theo top bán chạy (Dùng ID DESC làm giả lập)
        $filter_description_new = "LỌC THEO TOP BÁN CHẠY (Demo)";
        $sql_new .= " ORDER BY id DESC"; 
        break;
        
    case 'low_stock':
        // Lọc theo sản phẩm sắp hết hàng (số lượng từ 1 đến 10)
        $sql_new .= " AND quantity > 0 AND quantity <= 10"; 
        $filter_description_new = "LỌC THEO SẢN PHẨM SẮP HẾT HÀNG";
        $sql_new .= " ORDER BY quantity ASC"; 
        break;
        
    default:
        $filter_description_new = "LỌC THEO SẢN PHẨM MỚI NHẤT";
        $sql_new .= " ORDER BY created_at DESC";
}

$stmt_new = $conn->prepare($sql_new);
$stmt_new->execute($params_new);
$products_filtered = $stmt_new->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Fashion MyLiShop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/png" href="images/logohong.png">
    <link rel="stylesheet" href="admin/bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="css/style.css">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.0/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script src="js/wow.js"></script>
    <script src="js/mylishop.js"></script>

<style>
        /* CSS mới với màu đỏ chủ đạo */
        body {
            background: #f5f5f5; /* Giữ nền sáng */
            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
            margin: 0;
        }

        .main {
            margin-top: 20px;
        }

        .back-to-top {
            position: fixed;
            bottom: 25px;
            right: 25px;
            background: #CC0000; /* Đỏ đậm */
            color: #fff;
            padding: 12px 16px;
            border-radius: 50%;
            display: none;
            font-size: 20px;
            z-index: 999;
            transition: 0.3s;
        }

        .back-to-top:hover {
            background: #990000; /* Đỏ tối hơn khi di chuột */
            text-decoration: none;
        }

        .carousel .item img {
            width: 100%;
            height: 500px;
            object-fit: cover;
            border-radius: 10px;
        }

        .carousel {
            overflow: hidden;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .banner-container {
            margin: 30px 0;
        }

        .product-main .section-title {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 25px;
            border-bottom: 3px solid #CC0000; /* Đỏ cho đường viền */
            display: inline-block;
            padding-bottom: 5px;
            color: #333;
        }

        .thumbnail {
            border: none;
            border-radius: 15px;
            background: #fff;
            margin-bottom: 30px;
            overflow: hidden;
            transition: 0.3s;
        }

        .thumbnail:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .thumbnail img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            transition: 0.3s;
        }

        .thumbnail:hover img {
            transform: scale(1.05);
        }

        .name-product {
            font-size: 18px;
            font-weight: 500;
            margin: 10px 0 5px;
            color: #333;
        }

        .price {
            font-size: 17px;
            color: #CC0000; /* Đỏ cho giá */
            margin-bottom: 10px;
            font-weight: 600;
        }

        .product-info {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .product-info button {
            border-radius: 25px;
            font-weight: 600;
            padding: 6px 15px;
            transition: 0.3s;
            /* Có thể thêm background: #FF3333; nếu muốn nút nổi bật */
        }

        .product-info button:hover {
            opacity: 0.9;
        }

        .product-info button label {
            color: #CC0000; /* Đỏ cho nhãn bên trong nút */
        }

        @media (max-width: 768px) {
            .thumbnail img {
                height: 250px;
            }
        }

        @media (max-width: 480px) {
            .thumbnail img {
                height: 200px;
            }

            .product-info {
                flex-direction: column;
            }
        }
        
        /* CSS cho thanh Lọc (Đã tối giản) */
        .filter-controls { 
            background: #fff; 
            padding: 15px; 
            border-radius: 8px; 
            margin-bottom: 20px; 
            box-shadow: 0 1px 5px rgba(0,0,0,0.05); 
            display: flex; 
            justify-content: flex-end; /* Căn phải để gọn hơn */
            align-items: center; 
            flex-wrap: wrap;
        }
        .filter-controls h4 {
            /* Ẩn tiêu đề số lượng */
            display: none; 
        }
        .filter-controls select {
             border-color: #CC0000; /* Đỏ cho viền select */
        }
    </style>

</head>

<body>

    <a href="#" class="back-to-top"><i class="fa fa-arrow-up"></i></a>

    <?php include("model/header.php"); ?>

    <div class="main container">

        <div class="row">
            <div class="col-md-12">
                <?php include("model/slide.php"); ?>
            </div>
        </div>

        <div class="row banner-container">
            <div class="col-md-12">
                <?php include("model/banner.php"); ?>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-12">
                <div class="title-product-main">
                    <h3 class="section-title"><?php echo htmlspecialchars($filter_description_new); ?></h3>
                </div>
                
                <div class="filter-controls">
                    <form method="GET" action="index.php" style="margin: 0;">
                        <label for="filter_mode_new" style="font-weight: 600; margin-right: 10px;">Lọc:</label>
                        <select name="mode_new" id="filter_mode_new" onchange="this.form.submit()" class="form-control" style="display: inline-block; width: auto;">
                            <option value="sale" <?php echo ($filter_mode_new == 'sale' ? 'selected' : ''); ?>> giá sale</option>
                            <option value="newest" <?php echo ($filter_mode_new == 'newest' ? 'selected' : ''); ?>> sản phẩm mới nhất</option>
                            <option value="top_selling" <?php echo ($filter_mode_new == 'top_selling' ? 'selected' : ''); ?>> top bán chạy</option>
                            <option value="low_stock" <?php echo ($filter_mode_new == 'low_stock' ? 'selected' : ''); ?>> sản phẩm sắp hết hàng</option>
                        </select>
                    </form>
                </div>
            </div>
        </div>

        <div class="product-main">
            <div class="content-product-main">
                <?php if (count($products_filtered) > 0) : ?>
                    <div class="row">
                        <?php foreach ($products_filtered as $kq) : ?>
                            <div class="col-md-3 col-sm-6 text-center">
                                <div class="thumbnail">
                                    <div class="hoverimage1">
                                        <img src="<?php echo htmlspecialchars($kq['image']); ?>" alt="<?php echo htmlspecialchars($kq['name']); ?>" height="300">
                                    </div>
                                    <div class="name-product"><?php echo htmlspecialchars($kq['name']); ?></div>
                                    
                                    <?php 
                                    $has_sale = $kq['saleprice'] > 0 && $kq['saleprice'] < $kq['price'];
                                    ?>
                                    
                                    <div class="price">
                                        <?php if ($has_sale) : ?>
                                            <span style="color: #ff0066; font-weight: 600;"><?php echo number_format($kq['saleprice']); ?> <sup>đ</sup></span>
                                            <del style="color: #999; margin-left: 10px; font-weight: normal; font-size: 15px;"><?php echo number_format($kq['price']); ?> <sup>đ</sup></del>
                                        <?php else : ?>
                                            Giá: <?php echo number_format($kq['price']); ?> <sup>đ</sup>
                                        <?php endif; ?>
                                    </div>

                                    <div class="product-info">
                                        <a href="addcart.php?id=<?php echo $kq['id']; ?>">
                                            <button class="btn btn-primary">
                                                Mua hàng
                                            </button>
                                        </a>
                                        <a href="detail.php?id=<?php echo $kq['id']; ?>">
                                            <button class="btn btn-info">
                                                Chi Tiết
                                            </button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else : ?>
                    <div class="alert alert-warning text-center">
                        <h4>Không tìm thấy sản phẩm nào phù hợp với tiêu chí lọc.</h4>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="product-main">

            <?php
            // Định nghĩa các danh mục cũ
            $categories = [
                ['name' => 'Sản phẩm mới', 'category_id' => 3, 'limit' => null],
                ['name' => 'Thời Trang Nam', 'category_id' => 1, 'limit' => 8],
                ['name' => 'Thời Trang Nữ', 'category_id' => 2, 'limit' => 8],
            ];

            foreach ($categories as $cat) :
                $sql = "SELECT id, image, name, price, saleprice FROM products WHERE category_id = :catid";
                if ($cat['limit']) $sql .= " LIMIT " . intval($cat['limit']);
                $stmt = $conn->prepare($sql);
                $stmt->execute([':catid' => $cat['category_id']]);
                $products_old = $stmt->fetchAll(PDO::FETCH_ASSOC); 
            ?>
                <div class="title-product-main">
                    <h3 class="section-title"><?php echo $cat['name']; ?></h3>
                </div>
                <div class="content-product-main">
                    <div class="row">
                        <?php foreach ($products_old as $kq) : ?>
                            <div class="col-md-3 col-sm-6 text-center">
                                <div class="thumbnail">
                                    <div class="hoverimage1">
                                        <img src="<?php echo $kq['image']; ?>" alt="<?php echo $kq['name']; ?>" height="300">
                                    </div>
                                    <div class="name-product"><?php echo $kq['name']; ?></div>
                                    <?php 
                                    $has_sale_old = $kq['saleprice'] > 0 && $kq['saleprice'] < $kq['price'];
                                    ?>
                                    <div class="price">
                                        <?php if ($has_sale_old) : ?>
                                            <span style="color: #ff0066; font-weight: 600;"><?php echo number_format($kq['saleprice']); ?> <sup>đ</sup></span>
                                            <del style="color: #999; margin-left: 10px; font-weight: normal; font-size: 15px;"><?php echo number_format($kq['price']); ?> <sup>đ</sup></del>
                                        <?php else : ?>
                                            Giá: <?php echo number_format($kq['price']); ?> <sup>đ</sup>
                                        <?php endif; ?>
                                    </div>
                                    <div class="product-info">
                                        <a href="addcart.php?id=<?php echo $kq['id']; ?>">
                                            <button class="btn btn-primary">
                                                <label>&hearts;</label> Mua hàng <label>&hearts;</label>
                                            </button>
                                        </a>
                                        <a href="detail.php?id=<?php echo $kq['id']; ?>">
                                            <button class="btn btn-info">
                                                <label>&hearts;</label> Chi Tiết <label>&hearts;</label>
                                            </button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>


        </div>
        </div>
    
    <?php include("model/partner.php"); ?>
    <?php include("model/footer.php"); ?>

    <script>
        $(window).scroll(function() {
            if ($(this).scrollTop() > 200) {
                $('.back-to-top').fadeIn();
            } else {
                $('.back-to-top').fadeOut();
            }
        });

        $('.back-to-top').click(function() {
            $('html, body').animate({
                scrollTop: 0
            }, 600);
            return false;
        });
    </script>

</body>

</html>