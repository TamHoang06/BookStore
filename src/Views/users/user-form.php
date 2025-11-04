<?php ob_start(); ?>

<h2 class="text-center mt-4 mb-4">Quản lý người dùng</h2>

<!-- Include CSS -->
<link rel="stylesheet" href="/templates/css/user-form.css">

<?php
session_start();
require_once(__DIR__ . '/../../../vendor/autoload.php');
require_once(__DIR__ . '/../../../config/credentials.php');

$user = $user ?? ['username' => '', 'email' => '', 'firstname' => '', 'lastname' => '', 'role' => 'user'];
?>

<div class="container">
    <form action="<?= isset($user['id']) ? "/user/update/{$user['id']}" : '/user/create' ?>" method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>

        <label for="firstname">First Name:</label>
        <input type="text" id="firstname" name="firstname" value="<?= htmlspecialchars($user['firstname']) ?>">

        <label for="lastname">Last Name:</label>
        <input type="text" id="lastname" name="lastname" value="<?= htmlspecialchars($user['lastname']) ?>">

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" placeholder="Enter password">

        <label for="password_check">Confirm Password:</label>
        <input type="password" id="password_check" name="password_check" placeholder="Confirm password">

        <label for="role">Role:</label>
        <select name="role" id="role">
            <option value="user" <?= $user['role'] == 'user' ? 'selected' : '' ?>>User</option>
            <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
        </select>

        <input type="submit" value="<?= isset($user['id']) ? 'Update' : 'Create' ?>">
    </form>

    <?php if (isset($user['id'])): ?>
        <form action="/user/delete/<?= $user['id'] ?>" method="POST" style="margin-top: 20px;">
    <input type="hidden" name="_method" value="DELETE"> <!-- Giả lập DELETE -->
    <input type="submit" value="Delete" style="background-color: red; color: white;">
</form>

    <?php endif; ?>

    <a href="/user/index">Trở về quản lí người dùng</a>
</div>

<?php $content = ob_get_clean(); ?>
<?php include(__DIR__ . '/../../../templates/layout.php'); ?>
