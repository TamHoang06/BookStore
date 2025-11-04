<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Group 8 Book Store</title>

    <!-- Include Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="/templates/css/style.css">
</head>

<body>

    <!-- Sidebar -->
<div class="sidebar col-2 d-flex flex-column min-vh-100">

    <?php 
        $currentUrl = $_SERVER['REQUEST_URI']; 
    ?>

    <!-- Kiểm tra nếu người dùng đã đăng nhập -->
    <?php if (isset($_SESSION['currentUser'])): ?>

        <!-- Hiển thị tên người dùng -->
        <p class="text-center mb-4" style="color: #FF5733; font-size: 20px;">
            Hello, <?= htmlspecialchars($_SESSION['currentUser']['username']); ?>!
        </p>

        <!-- Link Sidebar -->
        <a href="/home/index" class="d-flex align-items-center mb-2 <?= ($currentUrl == '/home/index') ? 'active' : '' ?>">
            <i class="bi bi-house-fill me-2"></i> Trang chủ
        </a>

    <!-- Hiển thị các thể loại -->
        <div class="mb-3">
            <p class="text-white mb-2" style="font-weight: bold;">Thể loại</p>
            <a href="/category/webtoon" class="btn btn-category ml-3 mt-2">Webtoon</a>
            <a href="/category/novel" class="btn btn-category ml-3 mt-2">Novel</a>
        </div>

        <a href="/book/cart" class="d-flex align-items-center mb-2 <?= ($currentUrl == '/book/cart') ? 'active' : '' ?>">
            <i class="bi bi-cart me-2"></i> Giỏ hàng
        </a>

        <a href="/book/favorite" class="d-flex align-items-center mb-2 <?= ($currentUrl == '/book/favorite') ? 'active' : '' ?>">
            <i class="bi bi-heart me-2"></i> Yêu thích
        </a>

        <!-- Trang Admin -->
        <?php if ($_SESSION['currentUser']['role'] === 'admin'): ?>
            <a href="/book/index" class="d-flex align-items-center mb-2 <?= ($currentUrl == '/book/index') ? 'active' : '' ?>">
                <i class="bi bi-book-half me-2"></i> Quản lý sách
            </a>

            <a href="/user/index" class="d-flex align-items-center mb-2 <?= ($currentUrl == '/user/index') ? 'active' : '' ?>">
                <i class="bi bi-person-gear me-2"></i> Quản lý người dùng
            </a>
        <?php else: ?>
            <p class="text-danger mb-2 mt-3">Không có quyền quản lý</p>
        <?php endif; ?>

        <a href="/user/change-password" class="d-flex align-items-center mb-2 <?= ($currentUrl == '/user/change-password') ? 'active' : '' ?>">
        <i class="bi bi-key me-2"></i> Đổi mật khẩu
        </a>

        <a href="/user/logout" class="d-flex align-items-center mb-2 <?= ($currentUrl == '/user/logout') ? 'active' : '' ?>">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
        </a>

    <?php else: ?>

        <!-- Hiển thị Guest -->
        <p class="text-center mb-4" style="color: #FF5733; font-size: 20px;">
            Hello, Guest!
        </p>

        <a href="/user/signin" class="d-flex align-items-center mb-2 <?= ($currentUrl == '/user/signin') ? 'active' : '' ?>">
            <i class="bi bi-person-fill me-2"></i> Login
        </a>

    <?php endif; ?>
    </div>

    <script>
    function filterCategory() {
        const categoryId = document.getElementById('category-select').value;
        if (categoryId) {
            window.location.href = `/category/index/${categoryId}`;
        }
    }
    </script>

    <!-- Main Content -->
    <div class="main-content col-10">
        <?= $content ?>
    </div>

    <!-- Include Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    const navLinks = document.querySelectorAll('.sidebar a');

    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            navLinks.forEach(nav => nav.classList.remove('active'));

            link.classList.add('active');
        });
    });
</script>
<link rel="stylesheet" href="/templates/css/cart.css">
</body>
</html>
