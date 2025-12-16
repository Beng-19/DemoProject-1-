<?php
// model/partner.php
include "connect.php"; // kết nối DB
?>
<div class="container">
    <h3 class="title text-center" style="margin-bottom:20px; color:#ff0066; font-weight:700;">
        PARTNER
    </h3>
    <div class="row">
        <?php
        // Sửa truy vấn: Dùng bảng partners và lấy tất cả mục có status = 1
        $sql = "SELECT image, name, link FROM partners WHERE status = 1 ORDER BY id ASC";
        
        try {
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $rows = [];
            // Nếu có lỗi DB, bạn có thể in ra để debug
            // echo '<p style="color:red;">Lỗi DB: ' . $e->getMessage() . '</p>'; 
        }

        if (!empty($rows)) {
            foreach ($rows as $kq) {
                // Sửa lỗi đường dẫn: KHÔNG thêm "../" nữa vì file partner.php nằm trong model/,
                // mà ảnh images/ nằm ngang hàng với model/, nên chỉ cần $kq['image']
                $imagePath = htmlspecialchars($kq['image']); 
        ?>
                <div class="col-md-2 col-sm-4 col-xs-6 text-center" style="margin-bottom:15px;">
                    <a href="<?php echo htmlspecialchars($kq['link']); ?>" target="_blank">
                        <div class="thumbnail" style="padding:5px; border:1px solid #eee; background:#fff; height:180px;">
                            <img src="<?php echo $imagePath; ?>"
                                alt="<?php echo htmlspecialchars($kq['name']); ?>"
                                class="img-responsive"
                                style="width:100%; height:100%; object-fit:contain;">
                        </div>
                    </a>
                </div>
        <?php
            }
        } else {
            echo '<div class="col-12 text-center"><p>Không có đối tác nào đang hoạt động.</p></div>';
        }
        ?>
    </div>
</div>