<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $id => $quantity) {
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity'] = max(1, $quantity);
        }
    }
}

if (isset($_SESSION['success_message'])) {
    echo '<div class="alert alert-success text-center">' . $_SESSION['success_message'] . '</div>';
    unset($_SESSION['success_message']);
}

if (isset($_SESSION['error_message'])) {
    echo '<div class="alert alert-danger text-center">' . $_SESSION['error_message'] . '</div>';
    unset($_SESSION['error_message']);
}

$totalPrice = 0;

echo '<div class="cart-container">';
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    echo '<form method="POST" action="">';
    echo '<table class="cart-table">';
    echo '<thead>';
    echo '<tr>';
    echo '<th>Tên sản phẩm</th>';
    echo '<th>Giá</th>';
    echo '<th>Số lượng</th>';
    echo '<th>Tổng</th>';
    echo '<th>Xóa</th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';

    foreach ($_SESSION['cart'] as $id => $item) {
        $itemTotal = $item['price'] * $item['quantity'];
        $totalPrice += $itemTotal;

        echo '<tr>';
        echo '<td class="cart-product-name">' . htmlspecialchars($item['name'] ?? 'Không xác định') . '</td>';
        echo '<td class="cart-price">' . number_format($item['price'], 3, ',', '.') . '₫</td>';
        echo '<td class="cart-quantity">';
        echo '<input type="number" name="quantity[' . $id . ']" value="' . $item['quantity'] . '" min="1">';
        echo '</td>';
        echo '<td class="cart-total-item">' . number_format($itemTotal, 3, ',', '.') . '₫</td>';
        echo '<td class="cart-remove">';
        echo '<a href="/book/cart/remove/' . $id . '" class="btn-remove">&times;</a>';
        echo '</td>';
        echo '</tr>';
    }

    echo '</tbody>';
    echo '</table>';

    echo '<div class="cart-buttons">';
    echo '<button type="submit" name="update_cart" class="btn-update">Cập nhật giỏ hàng</button>';
    echo '<a href="/book" class="btn-continue">Tiếp tục mua hàng</a>';
    echo '</div>';

    echo '<div class="cart-total">';
    echo '<p class="total-price">Tổng tiền: <span>' . number_format($totalPrice, 3, ',', '.') . '₫</span></p>';
    echo '<a href="/book/checkout" class="btn-checkout">Thanh Toán</a>';
    echo '</div>';

    echo '</form>';
} else {
    echo '<div class="cart-empty">';
    echo '<img src="/public/img/enmtycart.png" alt="emptycart">';
    echo '<p>Giỏ hàng của bạn hiện đang trống.</p>';
    echo '</div>';
}

echo '</div>';
?>

<?php $content = ob_get_clean(); ?>
<?php include(__DIR__ . '/../../../templates/layout.php'); ?>
