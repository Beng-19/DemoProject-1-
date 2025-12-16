<?php
session_start();
require_once('model/connect.php');

// Đếm giỏ hàng
$prd = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

// Khởi tạo
$products = [];
$totalnumber = 0;
$searchKeyword = "";

// =====================
// 1. XỬ LÝ TÌM KIẾM
// =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search']) && trim($_POST['search']) !== '') {
    $searchTerm = '%' . trim($_POST['search']) . '%';
    $searchKeyword = htmlspecialchars(trim($_POST['search']));

    try {
        $sql = "SELECT id, image, name, price FROM products WHERE name LIKE :keyword";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':keyword' => $searchTerm]);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $totalnumber = count($products);
    } catch (PDOException $e) {
        $products = [];
        $totalnumber = 0;
    }
}

// =====================
// 2. LẤY ẢNH NỀN
// =====================
$bg_image = "";
try {
    $sql_bg = "SELECT image FROM slides ORDER BY id ASC LIMIT 1";
    $stmt_bg = $conn->query($sql_bg);
    $row_bg = $stmt_bg->fetch(PDO::FETCH_ASSOC);

    if ($row_bg) {
        $bg_image = htmlspecialchars($row_bg['image']);
    }
} catch (PDOException $e) {
    $bg_image = "";
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <title>Fashion MyLiShop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" href="images/logohong.png">
    <link rel="stylesheet" href="admin/bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="css/style.css">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.0/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</head>

<body>

<a href="#" class="back-to-top"><i class="fa fa-arrow-up"></i></a>

<?php include("model/header.php"); ?>

<!-- ẢNH NỀN -->
<div class="container-fluid" id="bg">
    <?php if (!empty($bg_image)) : ?>
        <img src="<?php echo $bg_image; ?>" width="100%" height="100%">
    <?php endif; ?>
</div>

<div class="container">
    <ul class="breadcrumb">
        <li><a href="index.php">Trang chủ</a></li>
        <li>Tìm kiếm sản phẩm</li>
    </ul>

    <div class="product-main">
        <div class="title-product-main">
            <h3 class="section-title">
                Kết Quả Tìm Kiếm
                <?php if (!empty($searchKeyword)) echo ' cho "' . $searchKeyword . '"'; ?>
            </h3>
            <p>Có <?php echo $totalnumber; ?> sản phẩm được tìm thấy</p>
        </div>

        <div class="content-product-main">
            <div class="row">

                <?php foreach ($products as $kq) : ?>
                    <div class="col-md-3 col-sm-6 text-center">
                        <div class="thumbnail">
                            <img src="<?php echo htmlspecialchars($kq['image']); ?>" height="300" width="100%">
                            <div class="name-product"><?php echo htmlspecialchars($kq['name']); ?></div>
                            <div class="price">
                                Giá: <?php echo number_format($kq['price']); ?> <sup>đ</sup>
                            </div>
                            <div class="product-info">
                                <a href="detail.php?id=<?php echo $kq['id']; ?>">
                                    <button class="btn btn-primary">
                                        <label style="color:red">&hearts;</label> Chi Tiết <label style="color:red">&hearts;</label>
                                    </button>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <!-- THÔNG BÁO LỖI -->
                <div class="error-search" style="color:red;font-weight:bold;margin-left:15px;">
                    <?php
                    if ($totalnumber <= 0 && !empty($searchKeyword)) {
                        echo "KÍNH CHÀO QUÝ KHÁCH, SẢN PHẨM BẠN TÌM KHÔNG TỒN TẠI!";
                    } else if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST['search'])) {
                        echo "VUI LÒNG NHẬP TỪ KHÓA ĐỂ TÌM KIẾM!";
                    }
                    ?>
                </div>

            </div>
        </div>
    </div>

    <?php include("model/partner.php"); ?>
</div>

<?php include("model/footer.php"); ?>

<script>
$(window).scroll(function() {
    if ($(this).scrollTop() > 200) {
        $('.back-to-top').fadeIn();
    } else {
        $('.back-to-top').fadeOut();
    }
});

$('.back-to-top').click(function() {
    $('html, body').animate({ scrollTop: 0 }, 600);
    return false;
});
</script>

</body>
</html>
