<?php
    // product-delete.php
    
    // Bắt đầu session (thường cần thiết cho các hoạt động admin)
    session_start();
    
    // Yêu cầu file kết nối PDO ($conn)
    require_once '../model/connect.php'; 

    // Kiểm tra xem ID sản phẩm có được truyền qua URL không
    if (isset($_GET['idProducts']))
    {
        $idProduct = $_GET['idProducts'];

        try {
            // Bắt đầu giao dịch (Transaction): Nếu bất kỳ lệnh xóa nào thất bại, tất cả sẽ bị hủy (RollBack)
            $conn->beginTransaction(); 
            
            // --- BƯỚC 1: XÓA CÁC BẢN GHI LIÊN QUAN (Khắc phục lỗi Foreign Key) ---
            
            // Giả định: Xóa sản phẩm khỏi bảng chi tiết đơn hàng (order_details)
            // Thay đổi 'order_details' và 'product_id' cho phù hợp với cấu trúc DB của bạn
            $sql_related_details = "DELETE FROM order_details WHERE product_id = ?";
            $stmt_related_details = $conn->prepare($sql_related_details);
            $stmt_related_details->execute([$idProduct]); 
            
            // Giả định: Xóa sản phẩm khỏi bảng giỏ hàng (carts) nếu có
            // $sql_carts = "DELETE FROM carts WHERE product_id = ?";
            // $stmt_carts = $conn->prepare($sql_carts);
            // $stmt_carts->execute([$idProduct]); 
            
            // --- BƯỚC 2: XÓA SẢN PHẨM KHỎI BẢNG CHÍNH (products) ---
            
            $sql_product = "DELETE FROM products WHERE id = ?";
            $stmt_product = $conn->prepare($sql_product);
            $success = $stmt_product->execute([$idProduct]); 

            // Kết thúc giao dịch và lưu thay đổi vào DB
            $conn->commit(); 

            // Kiểm tra số lượng hàng bị ảnh hưởng để xác nhận sản phẩm đã tồn tại
            if ($stmt_product->rowCount() > 0)
            {
                // Xóa thành công
                header("location:index.php?ps=success");
                exit();
            } else {
                // Xóa thất bại (Sản phẩm không tồn tại hoặc không có gì bị thay đổi)
                header("location:index.php?pf=not_found");
                exit();
            }

        } catch (PDOException $e) {
            // Nếu có lỗi DB (như lỗi Foreign Key chưa được xử lý hết, hoặc lỗi khác)
            if ($conn->inTransaction()) {
                $conn->rollBack(); // Hoàn tác các lệnh xóa đã thực hiện
            }
            
            // DỪNG CHƯƠNG TRÌNH VÀ HIỂN THỊ LỖI CHI TIẾT
            // LỖI NÀY SẼ CHO CHÚNG TA BIẾT TÊN BẢNG ĐANG GÂY RA KHÓA NGOẠI
            echo "Lỗi Xóa Sản Phẩm (DB Error): ";
            die($e->getMessage()); 
            
            // KHÔNG CHUYỂN HƯỚNG NỮA
            // header("location:product-list.php?pf=db_error"); 
            // exit();
        }

    } else {
        // Nếu không có ID sản phẩm được truyền
        header("location:index.php?pf=noid");
        exit();
    }
?>