<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh Toán</title>
    <link rel="stylesheet" href="/templates/css/checkout.css">
</head>
<body>


<?php
echo '<div class="form-container">';
echo '<h3 class="text-center">Thông tin thanh toán</h3>';


echo '<div class="payment-methods">';
echo '<img src="/public/img/visa.png" alt="Visa">';
echo '<img src="/public/img/mastercard.png" alt="Mastercard">';
echo '<img src="/public/img/paypal.png" alt="PayPal">';
echo '</div>';


echo '<form method="POST" action="/book/payment">';
echo '<label for="name" class="form-label">Họ và Tên</label>';
echo '<input type="text" id="name" name="name" required>';


echo '<label for="cardNumber" class="form-label">Số thẻ</label>';
echo '<input type="text" id="cardNumber" name="cardNumber" required>';


echo '<label for="expiryDate" class="form-label">Ngày hết hạn</label>';
echo '<input type="text" id="expiryDate" name="expiryDate" required>';


echo '<label for="cvv" class="form-label">Mã CVV</label>';
echo '<input type="text" id="cvv" name="cvv" required>';


echo '<label for="gmail" class="form-label">Gmail</label>';
echo '<input type="text" id="gmail" name="gmail" required>';


echo '<button type="submit">Thanh toán ' . number_format($totalPrice, 3, ',', '.') . '₫</button>';
echo '</form>';


echo '<div class="back-to-cart" style="margin-top: 20px; text-align: center;">';
echo '<a href="/book/cart" class="btn btn-secondary" style="padding: 10px 20px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 5px;">← Trở lại giỏ hàng</a>';
echo '</div>';


echo '</div>';
?>


<?php $content = ob_get_clean(); ?>
<?php include(__DIR__ . '/../../../templates/layout.php'); ?>
</body>
</html>