<?php
    session_start();
    
    // Bật báo lỗi trong quá trình phát triển
    error_reporting(E_ALL); 
    ini_set('display_errors', 1);

    require_once('../model/connect.php'); 

    // Tên cột mô tả chính xác trong database (đã thống nhất là 'description')
    const DESCRIPTION_COLUMN = 'description'; 

    if (isset($_POST['editProduct']))
    {
        // 1. Lấy ID sản phẩm
        if (!isset($_GET['idProduct'])) {
            header("location:index.php?ef=noid"); 
            exit();
        }
        $idProduct = $_GET['idProduct'];

        // 2. Lấy dữ liệu từ POST
        $namePr = trim($_POST['txtName'] ?? '');
        $categoryPr = $_POST['category'] ?? 0;
        $pricePr = $_POST['txtPrice'] ?? 0;
        $salePricePr = $_POST['txtSalePrice'] ?? 0;
        $quantityPr = $_POST['txtNumber'] ?? 0;
        $keywordPr = trim($_POST['txtKeyword'] ?? '');
        $descriptPr = trim($_POST['txtDescript'] ?? '');
        $status = $_POST['status'] ?? 0; 
        $image_old = $_POST['image_old'] ?? ''; 
        $image = $image_old; 

        // 3. Xử lý Upload Ảnh Mới
        $file_name = basename($_FILES["FileImage"]["name"] ?? '');
        
        if (!empty($file_name)) {
            $target_dir = "../public/images/"; 
            $target_file = $target_dir . $file_name;
            
            $check = @getimagesize($_FILES["FileImage"]["tmp_name"] ?? '');
            if ($check === false) {
                 header("location:product-edit.php?idProduct=$idProduct&ef=notimage"); 
                 exit();
            }

            if (move_uploaded_file($_FILES["FileImage"]["tmp_name"], $target_file)) {
                $image = "public/images/" . $file_name; 
            } else {
                 header("location:product-edit.php?idProduct=$idProduct&ef=uploadfail");
                 exit();
            }
        }
        
        // 4. Truy vấn UPDATE - Đảm bảo các cột này đã được thêm vào DB
        $sql = "UPDATE products SET 
                name = ?, 
                category_id = ?, 
                image = ?, 
                " . DESCRIPTION_COLUMN . " = ?,  
                price = ?, 
                saleprice = ?, 
                quantity = ?, 
                keyword = ?, 
                status = ?
                WHERE id = ?";
        
        try {
            $stmt = $conn->prepare($sql);
            
            // THỨ TỰ THAM SỐ PHẢI KHỚP HOÀN TOÀN THỨ TỰ TRONG CÂU SQL
            $success = $stmt->execute([
                $namePr,        // 1
                $categoryPr,    // 2
                $image,         // 3
                $descriptPr,    // 4. description
                $pricePr,       // 5
                $salePricePr,   // 6
                $quantityPr,    // 7. quantity
                $keywordPr,     // 8. keyword
                $status,        // 9. status
                $idProduct      // 10. id (WHERE condition)
            ]);

            // 5. Kiểm tra rowCount() để đảm bảo dữ liệu thực sự được thay đổi
            if ($success)
            {
                if ($stmt->rowCount() > 0) {
                     header("location:product-edit.php?idProduct=$idProduct&es=success"); // Có thay đổi
                     exit();
                } else {
                     // Dữ liệu không đổi, vẫn báo thành công (coi là không lỗi)
                     header("location:product-edit.php?idProduct=$idProduct&es=success"); 
                     exit();
                }
            }
            else {
                 header("location:product-edit.php?idProduct=$idProduct&ef=fail");
                 exit();
            }

        } catch (PDOException $e) {
             // Hiển thị lỗi CSDL nếu cần debug, sau đó chuyển hướng
             // die($e->getMessage()); 
             header("location:product-edit.php?idProduct=$idProduct&ef=db_error");
             exit();
        }

    } else {
        header("location:index.php");
        exit();
    }
?>