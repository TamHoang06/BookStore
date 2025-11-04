<?php ob_start(); ?> 
<link rel="stylesheet" href="/templates/css/home.css">
<?php
session_start();

if (isset($_SESSION['message'])) {
    echo "<div class='alert alert-success' role='alert'>" . $_SESSION['message'] . "</div>";
    unset($_SESSION['message']);
}

if (isset($_SESSION['favorites']) && !empty($_SESSION['favorites'])) {
    echo '<h1 class="text-center mt-4 mb-4">Danh sách yêu thích</h1>';

    if (isset($_SESSION['success_message'])) {
        echo '<div class="alert alert-success text-center">' . $_SESSION['success_message'] . '</div>';
        unset($_SESSION['success_message']);
    }
    if (isset($_SESSION['error_message'])) {
        echo '<div class="alert alert-danger text-center">' . $_SESSION['error_message'] . '</div>';
        unset($_SESSION['error_message']);
    }

    echo '<div class="book-container d-flex flex-wrap">';
    foreach ($_SESSION['favorites'] as $id => $favorite) {
        echo '<div class="book-card card m-2 p-3 text-white" style="width: 250px; padding: 15px; background-color: #000; box-shadow: 0 4px 8px rgba(0,0,0,0.5); border-radius: 10px; overflow: hidden; text-align: center;">';

        if (!empty($favorite['image'])) {
            echo "<img src='/public/img/{$favorite['image']}' alt='Book Image' class='img-fluid book-img' style='width: 100%; height: auto;'>";
        } else {
            echo "<div class='book-img bg-secondary text-white' style='padding: 50px;'>No Image</div>";
        }

        echo "<p><strong>Tên sách: </strong> " . htmlspecialchars($favorite['name']) . "</p>";
        echo "<p><strong>Giá: </strong> " . number_format($favorite['price'], 3) . " ₫ </p>";

        echo '<div class="d-flex justify-content-around mt-3">';
        echo '<a href="/book/cart/add/' . $id . '" class="btn btn-primary btn-sm add-to-cart" data-book-id="' . $id . '"><i class="bi bi-cart"></i> Đặt hàng</a>';

        echo '<a href="/book/favorite/remove/' . $id . '" class="btn btn-danger btn-sm"><i class="bi bi-heart-fill"></i> Bỏ thích</a>';

        echo '</div>';
        echo '</div>';
    }
    echo '</div>';
} else {
    echo '<div class="cart-empty">';
echo '<img src="/public/img/pngegg.png" alt="emptyfavorite" width="200" height="200">';
echo '<p>Trang yêu thích của bạn hiện đang trống!.</p>';
echo '</div>';


}

?>
<!-- Thông báo giỏ hàng -->
<div id="cart-notification" class="alert alert-success" style="display: none; position: fixed; top: 20%; left: 50%; transform: translateX(-50%); z-index: 9999; padding: 20px; max-width: 400px; background-color: #28a745; color: white; border-radius: 5px; text-align: center;"></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Thêm sách vào giỏ hàng
    const addToCartButtons = document.querySelectorAll('.add-to-cart');
    addToCartButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const bookId = this.getAttribute('data-book-id');

            fetch('/book/cart/add/' + bookId)
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        const notification = document.getElementById('cart-notification');
                        notification.textContent = data.message;
                        notification.style.display = 'block';
                        setTimeout(function() {
                            notification.style.display = 'none';
                        }, 3000);
                    } else {
                        console.error('Error:', data.message);
                    }
                })
                .catch(error => console.error('Error:', error));
        });
    });
});
</script>

<?php $content = ob_get_clean(); ?>
<?php include(__DIR__ . '/../../../templates/layout.php'); ?>
