<?php
session_start();
require_once('model/connect.php');

// Nếu giỏ hàng tồn tại thì lấy, không thì tạo mảng rỗng
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
?>

<?php include 'model/header.php'; ?>

<div class="container" style="margin-top: 30px;">
    <h2 class="text-center" style="color:#ff0066; font-weight:700;">Giỏ Hàng Của Bạn</h2>
    <hr>

    <?php if (empty($cart)) : ?>
        <div class="alert alert-info text-center">
            Giỏ hàng trống. <a href="index.php" style="color:#ff0066; font-weight:600;">Mua sắm ngay!</a>
        </div>
    <?php else : ?>
        <table class="table table-bordered table-hover">
            <thead style="background-color:#ff0066; color:#fff;">
                <tr>
                    <th>Hình ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Tổng</th>
                    <th style="width: 100px;">Xóa</th>
                </tr>
            </thead>
            <tbody>

                <?php 
                $total = 0;
                foreach ($cart as $key => $item) : 
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                ?>
                <tr>
                    <td><img src="<?php echo $item['image']; ?>" width="70" height="70" style="object-fit:cover;"></td>
                    <td><?php echo $item['name']; ?></td>
                    <td><?php echo number_format($item['price']); ?>₫</td>

                    <!-- SỐ LƯỢNG CÓ INPUT + NÚT CẬP NHẬT -->
                    <td style="width:150px;">
                        <form action="update-cart.php" method="POST" style="display:flex; gap:5px; align-items:center;">
                            <input type="hidden" name="id" value="<?php echo $key; ?>">

                            <input type="number" 
                                   name="quantity" 
                                   value="<?php echo $item['quantity']; ?>" 
                                   min="1"
                                   class="form-control"
                                   style="width:70px; text-align:center;">

                            <button type="submit" class="btn btn-primary btn-sm">
                                Lưu
                            </button>
                        </form>
                    </td>

                    <td><?php echo number_format($subtotal); ?>₫</td>

                    <td class="text-center">
                        <a href="remove-item.php?id=<?php echo $key; ?>" 
                           class="btn btn-danger btn-sm">
                            <span class="fa fa-trash"></span>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>

            </tbody>
        </table>

        <h3 class="text-right" style="font-weight:700; color:#e6005c;">
            Tổng cộng: <?php echo number_format($total); ?>₫
        </h3>

        <div class="text-right">
            <a href="checkout.php" class="btn btn-success btn-lg" style="background:#ff0066; border:none;">
                Tiến hành thanh toán
            </a>
        </div>

    <?php endif; ?>
</div>

</body>
</html>
