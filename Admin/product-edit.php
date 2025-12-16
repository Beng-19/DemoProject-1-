<?php 
    session_start(); 
    
    // Đảm bảo đường dẫn file là chính xác
    require_once("../model/header.php"); 
    require_once("../model/connect.php"); 

    $product_row = null;
    $category_list = [];
    $idProduct = null;

    if (isset($_GET['idProduct']))
    {
        $idProduct = $_GET['idProduct'];

        // --- HIỂN THỊ THÔNG BÁO ---
        if (isset($_GET['es'])) {
            echo "<script type=\"text/javascript\">alert(\"Bạn đã sửa sản phẩm thành công!\");</script>";
        }
        if (isset($_GET['ef'])) {
             // Hiển thị thông báo lỗi chi tiết hơn
             $error_msg = match($_GET['ef']){
                 'db_error' => "Sửa sản phẩm thất bại! Lỗi cơ sở dữ liệu.",
                 'notimage' => "Lỗi: File tải lên không phải là ảnh hợp lệ!",
                 'uploadfail' => "Lỗi: Không thể di chuyển file ảnh. Kiểm tra quyền ghi.",
                 'fail' => "Cập nhật sản phẩm thất bại.",
                 default => "Sửa sản phẩm thất bại!"
             };
            echo "<script type=\"text/javascript\">alert(\"" . htmlspecialchars($error_msg) . "\");</script>";
        }
        
        // --- TRUY VẤN SẢN PHẨM ---
        $sql_product = "SELECT * FROM products WHERE id = ?";
        try {
            $stmt_product = $conn->prepare($sql_product);
            $stmt_product->execute([$idProduct]);
            $product_row = $stmt_product->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("<div class='container-fluid'>Lỗi truy vấn sản phẩm: " . $e->getMessage() . "</div>");
        }

        if (!$product_row) {
            die("<div class='container-fluid'>Không tìm thấy sản phẩm có ID: " . htmlspecialchars($idProduct) . ".</div>");
        }
        
        $thumImage = "../" . ($product_row['image'] ?? ''); 
        
        // --- TRUY VẤN DANH MỤC ---
        $sql_categories = "SELECT id, name FROM categories ORDER BY name ASC";
        try {
            $stmt_categories = $conn->query($sql_categories);
            $category_list = $stmt_categories->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("<div class='container-fluid'>Lỗi truy vấn danh mục: " . $e->getMessage() . "</div>");
        }
        
?>

<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"> Chỉnh sửa sản phẩm </h1>
            </div>
            <div class="col-lg-7" style="padding-bottom:120px">
                
                <form action="productedit-back.php?idProduct=<?php echo htmlspecialchars($product_row['id']); ?>" method="POST" enctype="multipart/form-data">
                    
                    <div class="form-group">
                        <label> Tên sản phẩm </label>
                        <input type="text" class="form-control" name="txtName" value="<?php echo htmlspecialchars($product_row['name'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label> Danh mục sản phẩm </label>
                        <select class="form-control" name="category">
                            <?php
                                $currentCategoryId = $product_row['category_id'] ?? 0;
                                if (!empty($category_list)) {
                                    foreach ($category_list as $rowCate)
                                    {
                                        $selected = ($rowCate['id'] == $currentCategoryId) ? 'selected' : '';
                            ?>
                                        <option value="<?php echo htmlspecialchars($rowCate['id']); ?>" <?php echo $selected; ?>>
                                            <?php echo htmlspecialchars($rowCate['name']); ?>
                                        </option>
                            <?php
                                    }
                                } else {
                                    echo '<option value="">(Chưa có danh mục)</option>';
                                }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label> Chọn hình ảnh sản phẩm </label>
                        <input type="file" name="FileImage">
                        <img src="<?php echo htmlspecialchars($thumImage); ?>" width="150px" height="150px" style="margin-top: 5px; display: block;">
                        <input type="hidden" name="image_old" value="<?php echo htmlspecialchars($product_row['image'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label> Mô tả sản phẩm </label>
                        <textarea class="form-control" rows="3" name="txtDescript"><?php echo htmlspecialchars($product_row['description'] ?? ''); ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label> Giá sản phẩm </label>
                                <input type="number" class="form-control" name="txtPrice" value="<?php echo htmlspecialchars($product_row['price'] ?? 0); ?>" required min="0">
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label> Phần trăm giảm (nếu có) </label>
                                <input type="number" class="form-control" name="txtSalePrice" value="<?php echo htmlspecialchars($product_row['saleprice'] ?? 0); ?>" min="0" max="100">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label> Số lượng sản phẩm </label>
                        <input type="number" class="form-control" name="txtNumber" value="<?php echo htmlspecialchars($product_row['quantity'] ?? 0); ?>" min="0">
                    </div>

                    <div class="form-group">
                        <label> Nhập từ khóa cho khách hàng tìm kiếm </label>
                        <input class="form-control" name="txtKeyword" value="<?php echo htmlspecialchars($product_row['keyword'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label> Tình trạng sản phẩm </label>
                        <?php 
                            $status = $product_row['status'] ?? 0; 
                        ?>
                        <label class="radio-inline">
                            <input name="status" value="0" type="radio" <?php if ($status == 0) echo 'checked'; ?>> Còn hàng
                        </label>
                        <label class="radio-inline">
                            <input name="status" value="1" type="radio" <?php if ($status == 1) echo 'checked'; ?>> Hết hàng
                        </label>
                    </div>
                    
                    <button type="submit" name="editProduct" class="btn btn-warning btn-lg">Chỉnh sửa sản phẩm</button>
                    <button type="reset" class="btn btn-default btn-lg">Hủy</button>

                </form>
            </div>
        </div>
    </div>
</div>

<?php
    require_once("../model/footer.php"); 
    } else {
        echo "<div class='container-fluid'>Vui lòng chọn sản phẩm để chỉnh sửa.</div>";
    }
?>