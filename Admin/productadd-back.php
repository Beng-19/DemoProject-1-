<?php
    session_start();

    // Bật báo cáo lỗi PHP để debug
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    // Yêu cầu file kết nối PDO ($conn) - ĐẢM BẢO ĐƯỜNG DẪN CHÍNH XÁC
    require_once('../model/connect.php'); 

    if (isset($_POST['addProduct']))
    {
        // 1. Lấy dữ liệu từ POST (Đã khớp với form product-add.php)
        $namePr = trim($_POST['txtName'] ?? '');
        $categoryPr = $_POST['category'] ?? 0;
        $pricePr = $_POST['txtPrice'] ?? 0;
        $salePricePr = $_POST['txtSalePrice'] ?? 0;
        $quantityPr = $_POST['txtNumber'] ?? 0;
        $keywordPr = trim($_POST['txtKeyword'] ?? '');
        $descriptPr = trim($_POST['txtDescript'] ?? '');
        $status = $_POST['status'] ?? 0; 
        $image = '';
        
        // 2. Kiểm tra dữ liệu bắt buộc (NOT NULL): Tên, Mã Danh Mục, Giá > 0
        if (empty($namePr) || $categoryPr <= 0 || $pricePr <= 0) {
             header("location:product-add.php?addpf=required_fields_missing");
             exit();
        }
        
        // 3. Xử lý Upload Ảnh
        $file_name = basename($_FILES["FileImage"]["name"] ?? '');
        
        // SỬA ĐƯỜNG DẪN ĐÍCH: 'images/' nằm ngang hàng với 'Admin/'
        $target_dir = "../images/"; 
        $target_file = $target_dir . $file_name;
        
        if (empty($file_name)) {
             header("location:product-add.php?addpf=no_image");
             exit();
        } else {
            // Kiểm tra file có phải là ảnh thật không
            $check = @getimagesize($_FILES["FileImage"]["tmp_name"] ?? '');
            if ($check === false) {
                 header("location:product-add.php?addpf=notimage");
                 exit();
            }

            // Di chuyển file
            if (move_uploaded_file($_FILES["FileImage"]["tmp_name"], $target_file)) {
                // LƯU ĐƯỜNG DẪN TƯƠNG ĐỐI TRÊN ROOT CỦA TRANG WEB ('images/...') vào CSDL
                $image = "images/" . $file_name;
            } else {
                 // LỖI QUYỀN GHI ĐÃ XẢY RA: CHUYỂN HƯỚNG BÁO LỖI
                 header("location:product-add.php?addpf=uploadfail");
                 exit();
            }
        }
        
        // 4. Truy vấn INSERT (Sử dụng 9 tham số cho 10 cột)
        // Lưu ý: Đảm bảo bảng products có đủ các cột: category_id, name, price, saleprice, quantity, keyword, status, image, description, created_at
        $sql = "INSERT INTO products (name, category_id, image, description, price, saleprice, created_at, quantity, keyword, status) 
                VALUES (?, ?, ?, ?, ?, ?, NOW(), ?, ?, ?)";
        
        try {
            $stmt = $conn->prepare($sql);
            
            // 9 tham số phải khớp 9 dấu ? theo thứ tự
            $success = $stmt->execute([
                $namePr,        // 1. name
                $categoryPr,    // 2. category_id
                $image,         // 3. image (đường dẫn mới: images/...)
                $descriptPr,    // 4. description
                $pricePr,       // 5. price
                $salePricePr,   // 6. saleprice
                $quantityPr,    // 7. quantity
                $keywordPr,     // 8. keyword
                $status         // 9. status
            ]);

            if ($success)
            {
                // Thêm thành công
                header("location:index.php?addps=success");
                exit();
            }
            else {
                // Thêm thất bại (rất hiếm khi xảy ra nếu không có lỗi DB)
                header("location:index.php?addpf=fail");
                exit();
            }

        } catch (PDOException $e) {
            // LỖI DB: HIỂN THỊ THÔNG BÁO LỖI CHI TIẾT
            echo "Lỗi Thêm Sản Phẩm (DB Error): ";
            die($e->getMessage()); 
        }

    } else {
        // Nếu truy cập trực tiếp
        header("location:index.php");
        exit();
    }
?>