<?php ob_start(); ?>

<h1 class="text-center mt-4 mb-4">Group 8 Book Store</h1>

<link rel="stylesheet" href="/templates/css/home.css">

<form method="get" action="/book/search" class="mb-4 search-form">
    <div class="input-group">
        <input type="text" class="form-control search-input" name="search" placeholder="Tìm kiếm sách..." value="<?= isset($searchTerm) ? htmlspecialchars($searchTerm) : '' ?>">
        <button class="btn btn-primary search-btn" type="submit">
            <i class="bi bi-search"></i>
        </button>
    </div>
</form>

<?php
session_start();
require_once(__DIR__ . '/../../../vendor/autoload.php');
require_once(__DIR__ . '/../../../config/credentials.php');

if (isset($_SESSION['message'])) {
    echo "<div class='alert alert-success' role='alert'>" . $_SESSION['message'] . "</div>";
    unset($_SESSION['message']);
}

if (empty($books)) {
    echo "<div class='alert alert-warning' role='alert'>Sách không tồn tại trong cửa hàng.</div>";
} else {
    echo '<div class="book-container d-flex flex-wrap">';
    foreach ($books as $book) {
        echo '<div class="book-card card m-2 p-3 text-white" style="width: 250px; padding: 15px; background-color: #000; box-shadow: 0 4px 8px rgba(0,0,0,0.5); border-radius: 10px; overflow: hidden; text-align: left;">';

        if (!empty($book['image'])) {
            echo "<img src='/public/img/{$book['image']}' alt='Book Image' class='img-fluid book-img' style='width: 80%; height: auto; margin-bottom: 15px;'>";
        } else {
            echo "<div class='book-img bg-secondary text-white' style='padding: 50px; margin-bottom: 15px;'>No Image</div>";
        }

        echo "<p>" . htmlspecialchars($book['book_name']) . "</p>";
        echo "<p><strong>Mã sách: </strong> " . htmlspecialchars($book['book_code']) . "</p>";
        echo "<p><strong>Thể loại: </strong> " . htmlspecialchars($book['category_name']) . "</p>";
        echo "<p><strong>Giá: </strong> " . number_format($book['price'], 3) . " ₫ </p>";

        echo '<div class="d-flex justify-content-around mt-3">';
        echo '<a href="/book/cart/add/' . $book['id'] . '" class="btn btn-primary btn-sm add-to-cart" data-book-id="' . $book['id'] . '"><i class="bi bi-cart"></i> Đặt hàng</a>';
        echo '<a href="/book/favorite/add/' . $book['id'] . '" class="btn btn-danger btn-sm add-to-favorite" data-book-id="' . $book['id'] . '"><i class="bi bi-heart"></i> Yêu thích</a>';
        echo '</div>';

        echo '</div>';
    }
    echo '</div>';

    // Pagination
    if ($totalPages > 1) {
        echo '<nav aria-label="Page navigation">';
        echo '<ul class="pagination justify-content-center">';

        if ($currentPage > 1) {
            echo '<li class="page-item"><a class="page-link" href="?page=' . ($currentPage - 1) . '">Previous</a></li>';
        }

        for ($i = 1; $i <= $totalPages; $i++) {
            echo '<li class="page-item ' . ($i == $currentPage ? 'active' : '') . '">';
            echo '<a class="page-link" href="?page=' . $i . '">' . $i . '</a>';
            echo '</li>';
        }

        if ($currentPage < $totalPages) {
            echo '<li class="page-item"><a class="page-link" href="?page=' . ($currentPage + 1) . '">Next</a></li>';
        }

        echo '</ul>';
        echo '</nav>';
    }
}
?>

<!-- Cart and Favorite Notifications -->
<div id="cart-notification" class="alert alert-success" style="display: none; position: fixed; top: 20%; left: 50%; transform: translateX(-50%); z-index: 9999; padding: 20px; max-width: 400px; background-color: #28a745; color: white; border-radius: 5px; text-align: center;"></div>

<div id="favorite-notification" class="alert alert-info" style="display: none; position: fixed; top: 20%; left: 50%; transform: translateX(-50%); z-index: 9999; padding: 20px; max-width: 400px; background-color: #17a2b8; color: white; border-radius: 5px; text-align: center;"></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add to Cart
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

    // Add to Favorite
    const addToFavoriteButtons = document.querySelectorAll('.add-to-favorite');
    addToFavoriteButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            e.preventDefault();

            const notification = document.getElementById('favorite-notification');
            notification.textContent = 'Sách đã được thêm vào danh sách yêu thích!';
            notification.style.display = 'block';

            setTimeout(function() {
                notification.style.display = 'none';
            }, 2000);

            const bookId = this.getAttribute('data-book-id');

            fetch('/book/favorite/add/' + bookId)
                .catch(error => console.error('Error:', error));
        });
    });
});
</script>

<?php $content = ob_get_clean(); ?>
<?php include(__DIR__ . '/../../../templates/layout.php'); ?>
