<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Sản Phẩm Mới</title>
    <style>
        /* CSS styling */
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .container { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
        h2 { text-align: center; color: #333; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input[type="text"], input[type="number"], input[type="file"], textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box; 
        }
        textarea { resize: vertical; height: 100px; }
        button {
            background-color: #5cb85c;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 20px;
            width: 100%;
            font-size: 16px;
        }
        button:hover { background-color: #4cae4c; }
        .error { color: red; font-weight: bold; margin-bottom: 15px; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <h2>🛍️ Thêm Sản Phẩm Mới</h2>
        
        <?php
        // --- Hiển thị thông báo lỗi trên form nếu có ---
        if (isset($_GET['addpf'])) {
            $error_message = "Lỗi thêm sản phẩm không xác định.";
            $error_code = $_GET['addpf'];
            if ($error_code == 'required_fields_missing') {
                $error_message = "Vui lòng nhập đầy đủ Tên, Mã Danh Mục và Giá Gốc (phải lớn hơn 0).";
            } elseif ($error_code == 'no_image') {
                $error_message = "Vui lòng chọn ảnh cho sản phẩm.";
            } elseif ($error_code == 'notimage') {
                $error_message = "File tải lên không phải là hình ảnh hợp lệ.";
            } elseif ($error_code == 'uploadfail') {
                $error_message = "Lỗi khi tải lên file. Kiểm tra quyền ghi thư mục ../public/images/.";
            }
            echo '<div class="error">❌ ' . htmlspecialchars($error_message) . '</div>';
        }
        ?>

        <form action="productadd-back.php" method="POST" enctype="multipart/form-data">
            
            <label for="category">Mã Danh Mục (category_id):</label>
            <input type="number" id="category" name="category" required min="1" step="1">

            <label for="name">Tên Sản Phẩm (name):</label>
            <input type="text" id="name" name="txtName" required>

            <label for="price">Giá Gốc (price):</label>
            <input type="number" id="price" name="txtPrice" required min="0" step="1000">
            
            <label for="saleprice">Giá Khuyến Mãi (saleprice):</label>
            <input type="number" id="saleprice" name="txtSalePrice" value="0" min="0" step="1000">

            <label for="quantity">Số lượng (quantity):</label>
            <input type="number" id="quantity" name="txtNumber" value="0" min="0" step="1">

            <label for="keyword">Từ khóa (keyword):</label>
            <input type="text" id="keyword" name="txtKeyword">
            
            <label for="hinh_anh">Hình Ảnh Sản Phẩm (image):</label>
            <input type="file" id="hinh_anh" name="FileImage" required>

            <label for="mota">Mô Tả (description):</label>
            <textarea id="mota" name="txtDescript"></textarea>
            
            <label style="font-weight: bold; margin-top: 15px;">Tình trạng:</label>
            <label style="display: inline-block;"><input name="status" value="0" type="radio" checked> Còn hàng</label>
            <label style="display: inline-block;"><input name="status" value="1" type="radio"> Hết hàng</label>

            <button type="submit" name="addProduct">Thêm Sản Phẩm</button>
        </form>
    </div>
</body>
</html>