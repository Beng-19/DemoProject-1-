<?php
    // Bỏ dòng error_reporting(E_ALL ^ E_DEPRECATED); nếu bạn đang dùng PHP 7+ và PDO
    
    // 1. KẾT NỐI DATABASE
    // File này được giả định là tạo đối tượng PDO và gán vào biến $conn
    require_once 'model/connect.php'; 

    // Bắt đầu khối TRY để xử lý lỗi nếu có vấn đề trong quá trình thực thi code PHP
    try {
        if (isset($_POST['sendcontact'])) 
        {
            // 2. LẤY DỮ LIỆU TỪ FORM
            $namect = $_POST['contact-name'];
            $emailct = $_POST['contact-email'];
            $subject = $_POST['contact-subject'];
            $contentct = $_POST['contact-content'];

            
            // 3. CHUẨN BỊ VÀ THỰC THI TRUY VẤN (Prepared Statement của PDO)
            // Cú pháp PDO AN TOÀN: Dùng dấu ? làm placeholder
            $sql = "INSERT INTO contacts(name, email, title, contents, created) VALUES(?, ?, ?, ?, NOW())";
            
            // Chuẩn bị câu lệnh (sử dụng đối tượng $conn là PDO)
            $stmt = $conn->prepare($sql); 
            
            // Thực thi câu lệnh, truyền dữ liệu qua mảng.
            // Biến $result sẽ là TRUE nếu thành công, FALSE nếu thất bại.
            $result = $stmt->execute([$namect, $emailct, $subject, $contentct]);
            
            
            // 4. XỬ LÝ KẾT QUẢ VÀ CHUYỂN HƯỚNG
            if ($result) 
            {
                // Thành công
                header("location:lienhe.php?cs=success");
            } 
            else 
            {
                // Thất bại (Lỗi hiếm khi xảy ra nếu không có lỗi DB)
                header("location:lienhe.php?cf=failed");
            }
            exit();
        }

    } catch (PDOException $e) {
        // Bắt lỗi nếu có vấn đề nghiêm trọng khi kết nối hoặc thực thi DB
        // Ghi lại lỗi $e->getMessage() để debug
        // Sau đó chuyển hướng người dùng
        error_log("Lỗi DB trong lienhe-back.php: " . $e->getMessage()); 
        header("location:lienhe.php?cf=failed_db_error");
        exit();
    }
?>