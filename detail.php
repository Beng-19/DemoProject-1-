<?php
// Bắt đầu phiên làm việc
session_start();

// Yêu cầu các file cần thiết
// Đảm bảo đường dẫn này đúng
require_once("model/connect.php"); 
// Header của trang
include 'model/header.php'; 

// Bật báo cáo lỗi tốt hơn (nên tắt trong môi trường production)
error_reporting(E_ALL); 

// Lấy ID sản phẩm từ URL và đảm bảo nó là số nguyên
$product_id = intval($_GET['id'] ?? 0); 

// 1. CHUẨN BỊ LỆNH SQL
// Sử dụng Prepared Statement để ngăn chặn SQL Injection
$sql = "SELECT id, image, name, price, saleprice FROM products WHERE id = :id";

try {
    $stmt = $conn->prepare($sql);
    
    // 2. BIND THAM SỐ VÀ THỰC THI
    // Truyền giá trị ID vào placeholder :id
    $stmt->execute([':id' => $product_id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        // Dọn dẹp dữ liệu để ngăn XSS
        $name_safe = htmlspecialchars($row['name']);
        $image_safe = htmlspecialchars($row['image'] ?? '');
        $id_safe = htmlspecialchars($row['id']);
        $original_price_raw = $row['price'];
        $saleprice_raw = $row['saleprice'];
        $original_price = number_format($original_price_raw, 0, ',', '.'); // Định dạng tiền tệ VNĐ
        
        // ***************************************************
        // *********** LOGIC TÍNH GIÁ ĐÃ ĐƯỢC SỬA ***********
        // Giả định: saleprice_raw LÀ GIÁ BÁN CUỐI CÙNG
        // ***************************************************
        
        $price_html = '';
        
        // Kiểm tra nếu có giá sale VÀ giá sale nhỏ hơn giá gốc (để đảm bảo giảm giá)
        if ($saleprice_raw > 0 && $saleprice_raw < $original_price_raw) {
            
            $sale_price_calc = $saleprice_raw; // Giá bán đã giảm chính là giá trị saleprice từ DB
            $sale_price_formatted = number_format($sale_price_calc, 0, ',', '.');
            
            $price_html = '
                <p class="price">Giá gốc: <s>' . $original_price . '</s><sup>đ</sup></p>
                <p class="price">Giá giảm: <span class="sale-price">' . $sale_price_formatted . '</span><sup>đ</sup></p>
            ';
        } else {
            // Không có sale hoặc dữ liệu saleprice không hợp lệ
            $price_html = '
                <p class="price">Giá sản phẩm: <span class="regular-price">' . $original_price . '</span><sup>đ</sup></p>
            ';
        }
?>
    <style>
        /* --- CHUNG (CONTAINER VÀ DETAIL PRODUCT) --- */
        .container {
            padding-top: 30px; 
            padding-bottom: 50px; 
        }

        .detail-product {
            border: 1px solid #e0e0e0; 
            border-radius: 8px; 
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); 
            background-color: #ffffff; 
        }

        /* --- KHU VỰC HÌNH ẢNH (LEFT SIDE) --- */
        .product-frame {
            text-align: center;
        }

        .product-frame img {
            width: 100%; 
            height: auto; 
            max-height: 450px; 
            object-fit: contain; 
            border-radius: 6px;
            border: 1px solid #f0f0f0;
        }

        /* --- KHU VỰC THÔNG TIN (RIGHT SIDE) --- */
        .col-md-7 h2 {
            color: #333333;
            font-size: 28px;
            font-weight: 700;
            margin-top: 0;
            margin-bottom: 10px;
        }

        .col-md-7 hr {
            border-top: 1px solid #eeeeee;
            margin-top: 15px;
            margin-bottom: 15px;
        }

        /* --- PHẦN GIÁ CẢ --- */
        .price {
            font-size: 18px;
            margin-bottom: 5px;
            color: #555555;
            font-weight: 500;
        }

        .price s {
            color: #999999; 
            font-weight: 400;
            text-decoration: line-through; 
        }
        
        /* Màu cho giá sale */
        .price .sale-price {
            font-size: 24px; 
            font-weight: 700;
            color: #e60000 !important; 
        }
        
        /* Màu cho giá thường */
        .price .regular-price {
            font-size: 22px; 
            font-weight: 700;
            color: #008000; /* Màu xanh lá cho giá thường */
        }

        .price sup {
            font-size: 12px; 
            vertical-align: top;
            margin-left: 2px;
        }

        /* --- NÚT ĐẶT MUA --- */
        .button-order {
            margin-top: 20px;
        }

        .btn-warning {
            background-color: #ff9900; 
            border-color: #ff9900;
            color: #ffffff;
            font-size: 18px;
            padding: 10px 30px;
            border-radius: 50px; 
            font-weight: 600;
            transition: background-color 0.3s ease;
        }

        .btn-warning:hover {
            background-color: #e68a00; 
            border-color: #e68a00;
        }

        /* --- RESPONSIVE CHO MÀN HÌNH NHỎ HƠN --- */
        @media (max-width: 767px) {
            .detail-product {
                padding: 15px;
            }
            
            .col-md-7 h2 {
                font-size: 24px;
                margin-top: 15px; 
            }
            
            .product-frame img {
                max-height: 300px; 
            }
            
            .button-order .row {
                text-align: center; 
            }
            
            .btn-warning {
                width: 100%; 
                margin-top: 10px;
            }
        }
    </style>

    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="detail-product">
                    <div class="row">
                        <div class="col-md-5 col-sm-6 col-xs-12">
                            <div class="product-frame">
                                <div style="margin-bottom: 20px; margin-top: 10px;">
                                    <img src="<?php echo $image_safe; ?>" alt="<?php echo $name_safe; ?>">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7 col-xs-6 col-xs-12">
                            <h2><?php echo $name_safe; ?></h2>
                            <hr>
                            <?php echo $price_html; ?>
                            <hr>
                            <div class="button-order">
                                <div class="row">
                                    <div class="col-md-6">
                                        <a href="addcart.php?id=<?php echo $id_safe; ?>">
                                            <button class="btn btn-warning btn-md"> Đặt mua </button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php
    } else {
        // Xử lý khi không tìm thấy sản phẩm
        echo '<div class="container"><div class="alert alert-danger">Không tìm thấy sản phẩm này.</div></div>';
    }

} catch (PDOException $e) {
    // Ghi lại lỗi để debug (không nên hiển thị lỗi chi tiết cho người dùng)
    error_log("Lỗi PDO: " . $e->getMessage());
    echo '<div class="container"><div class="alert alert-danger">Đã xảy ra lỗi trong quá trình truy xuất dữ liệu. Vui lòng thử lại sau.</div></div>';
}

// Footer của trang
include 'model/footer.php';
?>