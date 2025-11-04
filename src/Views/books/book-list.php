<?php ob_start(); ?>

<h1 class="text-center mt-4 mb-4">Book List</h1>

<link rel="stylesheet" href="/templates/css/home.css">

<a href="/book/create" class="btn btn-success mb-3 mt-3">+ Thêm sách mới </a>

<?php
require_once(__DIR__ . '/../../../vendor/autoload.php');
require_once(__DIR__ . '/../../../config/credentials.php');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASSWORD);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("SELECT id, book_name, book_code, price, category_id, image FROM book ORDER BY book_code ASC");
    $books = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!empty($books)) {
        echo '<div class="book-container d-flex flex-wrap justify-content-left">';
        
        foreach ($books as $book) {
            echo '<div class="book-card card m-2 p-3 text-white" 
                    style="width: 250px; padding: 15px; background-color: #000; 
                    box-shadow: 0 4px 8px rgba(0,0,0,0.5); border-radius: 10px; 
                    overflow: hidden; text-align: left;">';

            if (!empty($book['image'])) {
                echo "<img src='/public/img/{$book['image']}' alt='Book Image' class='img-fluid book-img' style='width: 80%; height: auto; margin-bottom: 15px;'>";
            } else {
                echo "<div class='book-img bg-secondary text-white' style='padding: 50px; margin-bottom: 15px;'>No Image</div>";
            }

            echo "<p><a href='/book/update/{$book['id']}' class='text-decoration-none text-white'>
                    <strong>" . htmlspecialchars($book['book_name']) . "</strong>
                </a></p>";

            echo "<p><strong>Mã sách:</strong> " . htmlspecialchars($book['book_code']) . "</p>";

            echo "<p><strong>Thể loại:</strong> " . htmlspecialchars($book['category_id']) . "</p>";

            echo "<p><strong>Price:</strong> " . number_format($book['price'], 3) . " ₫</p>";

            echo "<a href='/book/delete/{$book['id']}' class='btn btn-danger btn-sm mt-2' 
                    onclick=\"return confirm('Are you sure you want to delete this book?')\">
                    Delete
                </a>";

            echo '</div>'; 
        }
        
        echo '</div>';
    } else {
        echo "<p><strong>No books found. <a href='/book/create' class='btn btn-success mt-2'>Add New Book</a></strong></p>";
    }
} catch (PDOException $e) {
    echo "<p>Database Error: " . $e->getMessage() . "</p>";
}
?>

<?php $content = ob_get_clean(); ?>
<?php include(__DIR__ . '/../../../templates/layout.php'); ?>
