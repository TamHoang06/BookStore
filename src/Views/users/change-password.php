<?php ob_start(); ?>

<h1 class="text-center mt-4 mb-4" style="text-align: center;">Đổi mật khẩu</h1>
<link rel="stylesheet" href="/templates/css/change-password.css">

<?php if (isset($error)): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php elseif (isset($success)): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($success) ?>
    </div>
<?php endif; ?>

<form action="/user/change-password" method="POST" class="w-50 mx-auto">
    <div class="mb-3">
        <label for="current_password" class="form-label">Mật khẩu cũ</label>
        <input type="password" class="form-control" id="current_password" name="current_password" required>
    </div>
    <div class="mb-3">
        <label for="new_password" class="form-label">Mật khẩu mới</label>
        <input type="password" class="form-control" id="new_password" name="new_password" required>
    </div>
    <div class="mb-3">
        <label for="confirm_password" class="form-label">Xác nhận mật khẩu mới</label>
        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
    </div>
    <button type="submit" class="btn btn-primary">Đổi mật khẩu</button>
</form>

<?php $content = ob_get_clean(); ?>

<?php include(__DIR__ . '/../../../templates/layout.php'); ?>
