<?php ob_start(); ?>

<h1>Danh sách Sách</h1>

<?php
session_start();
require_once(__DIR__ . '/../../../vendor/autoload.php');
require_once(__DIR__ . '/../../../config/credentials.php');

if (isset($_SESSION['currentUser']['role']) && $_SESSION['currentUser']['role'] === 'admin') {
    echo '<a href="/book/book-list.php" class="btn btn-primary">Quản lý sách</a>';
} else {
    echo "<p>Chỉ admin mới có thể quản lý sách.</p>";
}

$content = ob_get_clean();
include(__DIR__ . '/../../../templates/layout.php');
?>
