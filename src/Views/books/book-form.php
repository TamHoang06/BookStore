<?php ob_start(); ?>
<h2 class="text-center mt-4 mb-4">Quản lý sách</h2>

<!-- Include CSS -->
<link rel="stylesheet" href="/templates/css/book.css">

<h1><?= isset($book['id']) ? 'Edit Book Item' : 'Add New Book' ?></h1>

<form action="<?= isset($book['id']) ? "/book/update/{$book['id']}" : '/book/create' ?>" method="POST" enctype="multipart/form-data">
    <label for="book_name">Tên sách:</label>
    <input type="text" id="book_name" name="book_name" value="<?= htmlspecialchars($book['book_name'] ?? '') ?>" required><br>

    <label for="book_code">Mã sách:</label>
    <input type="text" id="book_code" name="book_code" value="<?= htmlspecialchars($book['book_code'] ?? '') ?>" required><br>

    <label for="category_id">Thể loại:</label>
    <select id="category_id" name="category_id" required>
        <option value="">-- Chọn thể loại --</option>
        <option value="1" <?= ($book['category_id'] ?? '') == '1' ? 'selected' : '' ?>>Thể loại 1</option>
        <option value="2" <?= ($book['category_id'] ?? '') == '2' ? 'selected' : '' ?>>Thể loại 2</option>
    </select><br>

    <label for="price">Giá:</label>
    <input type="number" id="price" name="price" step="0.01" value="<?= htmlspecialchars($book['price'] ?? '') ?>" required><br>

    <label for="image">Hình ảnh:</label>
    <input type="file" id="image" name="image"><br>

    <input type="hidden" name="current_image" value="<?= htmlspecialchars($book['image'] ?? '') ?>">

    <?php if (isset($book['image']) && !empty($book['image'])): ?>
        <div>
            <p>Current Image:</p>
            <img src="<?= htmlspecialchars("/public/img/{$book['image']}") ?>" alt="Book Image">
        </div>
    <?php endif; ?>

    <input type="submit" value="<?= isset($book['id']) ? 'Update' : 'Thêm sách' ?>"><br>

    <!-- Move the "Back" link here -->
    <a href="/book/index" style="text-decoration: none; color: #007bff; font-size: 16px;">Trở về quản lí sách</a>
</form>

<?php $content = ob_get_clean(); ?>
<?php include(__DIR__ . '/../../../templates/layout.php'); ?>
