<?php
// model/banner.php
require_once("connect.php");
?>
<div class="container-fluid">
    <div class="banner-wrapper wow lightSpeedIn">
        <div class="row">
            <?php
            // Kiểm tra kết nối PDO
            if (!isset($conn)) {
                echo "<h3 style='color: red; text-align: center;'>Lỗi: Biến kết nối PDO (\$conn) chưa được khởi tạo.</h3>";
                exit();
            }

            // Truy vấn lấy TỐI ĐA 4 banner có position = 1 từ bảng banners
            // (Chúng ta vẫn cần lấy 'title' nếu bạn muốn dùng nó làm alt text cho SEO, nhưng sẽ không hiển thị)
            $sql = "SELECT image, title FROM banners WHERE position = :pos LIMIT 4";

            try {
                $stmt = $conn->prepare($sql);
                $stmt->execute(['pos' => 1]); 
                $results = $stmt->fetchAll(PDO::FETCH_ASSOC); 

                if ($results) {
                    foreach ($results as $kq) {
                        // Lấy đường dẫn ảnh và tiêu đề từ database
                        $image_path = htmlspecialchars($kq['image']);
                        $banner_title = htmlspecialchars($kq['title']);
                        
                        $image_src_final = ltrim($image_path, '/');
                    ?>
                        
                        <div class="col-6 col-md-3 p-0"> 
                            <div class="banner-overlay" style="
                                position: relative;
                                height: 250px;
                                overflow: hidden;
                                background-color: #333;
                            ">
                                <img src="<?php echo $image_src_final; ?>"
                                    alt="<?php echo $banner_title; ?>"
                                    class="img-fluid"
                                    style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        </div>
                    <?php
                    } // Kết thúc vòng lặp foreach
                } else {
                    echo "<p class='text-center text-muted'>Chưa có banner nào ở vị trí 1 trong bảng banners.</p>";
                }
            } catch (PDOException $e) {
                echo "<p class='text-center' style='color: red;'>Lỗi truy vấn cơ sở dữ liệu: " . $e->getMessage() . "</p>";
            }
            ?>
        </div>
    </div>
</div>