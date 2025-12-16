<?php 
// 1. Kết nối cơ sở dữ liệu (Đảm bảo $conn là đối tượng PDO)
require_once('model/connect.php'); 

// 2. Xử lý logic PHP bằng PDO
$bg_image = 'images/background.jpg'; // Giá trị mặc định

// Lấy Ảnh nền (slides WHERE id=1) bằng PDO
try {
    $sql_bg = "SELECT image FROM slides WHERE id=1 LIMIT 1";
    // Sử dụng prepare/execute/fetch cho an toàn, hoặc query cho truy vấn đơn giản
    $stmt_bg = $conn->query($sql_bg); 
    $row_bg = $stmt_bg->fetch(PDO::FETCH_ASSOC);

    if ($row_bg) {
        $bg_image = htmlspecialchars($row_bg['image']); 
    }
} catch (PDOException $e) {
    // Nếu có lỗi, giữ nguyên ảnh mặc định hoặc ghi log lỗi
    // error_log("Lỗi lấy ảnh nền: " . $e->getMessage());
}

// Lấy danh sách sản phẩm Thời trang nam (category_id=1)
$products_boy = [];
try {
    $sql_products = "SELECT id, image, name, price FROM products WHERE category_id = :cat_id ORDER BY id DESC";
    $stmt_products = $conn->prepare($sql_products);
    
    // Giả định category_id cho thời trang nam là 1
    $stmt_products->execute([':cat_id' => 1]); 
    $products_boy = $stmt_products->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    // error_log("Lỗi lấy sản phẩm: " . $e->getMessage());
    // Giữ products_boy là mảng rỗng nếu có lỗi
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Thời Trang Nam - MyLiShop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="Fashion MyLiShop - fashion mylishop"/>
    <meta name="description" content="Fashion MyLiShop - fashion mylishop" />
    <meta name="keywords" content="Fashion MyLiShop - fashion mylishop" />
    <meta name="author" content="Hôih My" />
    <meta name="author" content="Y Blir" />
    <link rel="icon" type="image/png" href="images/logohong.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.0/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css'>
    <script src='js/wow.js'></script>
    <script type="text/javascript" src="js/mylishop.js"></script>
    <link rel="stylesheet" type="text/css" href="css/style.css">

</head>
<body>
    <a href="#" class="back-to-top"><i class="fa fa-arrow-up"></i></a>
    
    <div class="container-fluid">
        <div id="bg">
            <img width="100%" height="100%" src="<?php echo $bg_image; ?>" alt="Background MyLiShop">
        </div>
    </div><?php include("model/header.php"); ?>
    <div class="main">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="product-main">
                        <div class="title-product-main">
                            <h3 class="section-title">Thời Trang Nam</h3>
                        </div>
                        <div class="content-product-main">
                            <div class="row">
                                <?php
                                // Vòng lặp hiển thị sản phẩm từ mảng $products_boy đã lấy bằng PDO
                                foreach ($products_boy as $kq) {
                                ?> 
                                    <div class="col-md-3 col-sm-6 text-center">
                                        <div class="thumbnail">
                                            <div class="hoverimage1">
                                                <img src= "<?php echo htmlspecialchars($kq['image']); ?>" alt="<?php echo htmlspecialchars($kq['name']); ?>" width="100%" height="300">
                                            </div>
                                            <div class="name-product">
                                                <?php echo htmlspecialchars($kq['name']); ?>
                                            </div>
                                            <div class="price">
                                                Giá: <?php echo number_format($kq['price'], 0, ',', '.'). ' đ'; ?>
                                            </div>
                                            <div class="product-info">
                                                <a href="addcart.php?id=<?php echo $kq['id']; ?>">
                                                    <button type="button" class="btn btn-primary">
                                                        <label style="color: red;">&hearts;</label> Mua hàng <label style="color: red;">&hearts;</label>
                                                    </button>
                                                </a>
                                                <a href="detail.php?id=<?php echo $kq['id']; ?>">
                                                    <button type="button" class="btn btn-primary">
                                                        <label style="color: red;">&hearts;</label> Chi Tiết <label style="color: red;">&hearts;</label>
                                                    </button>
                                                </a>
                                            </div></div></div><?php } ?>
                            </div></div></div> </div> </div></div></div>
    <div class="container">
        <div class="title-product-main">
            <h3 class="section-title">Hãng Thời Trang Nổi Tiếng</h3>
        </div>
        <?php include("model/partner.php"); ?>
    </div>
    <div class="container">
        <?php include("model/footer.php"); ?>
    </div>
    <script>
    new WOW().init();
</script>
</body>
</html>