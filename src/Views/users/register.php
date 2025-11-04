<?php ob_start(); ?>
<?php session_start(); ?>
<link rel="stylesheet" href="/templates/css/siginin.css">
<div class="d-flex align-items-center justify-content-center vh-100">
    <div class="card p-4" style="width: 100%; max-width: 400px; box-shadow: 0 0 15px rgba(0,0,0,0.3);">
        <h2 class="text-center mb-4">Register</h2>

        <!-- Form Register -->
        <form action="/src/controllers/register_validate.php" method="POST">
            <input type="text" name="username" class="form-control mt-2" placeholder="Username" required>
            <input type="text" name="firstname" class="form-control mt-2" placeholder="First Name" required>
            <input type="text" name="lastname" class="form-control mt-2" placeholder="Last Name" required>
            <input type="email" name="email" class="form-control mt-2" placeholder="Email" required>
            <input type="password" name="password" class="form-control mt-2" placeholder="Password" required>
            <input type="password" name="password_check" class="form-control mt-2" placeholder="Confirm Password" required>

            <button type="submit" class="btn btn-primary mt-3 w-100">Register</button>
        </form>

        <?php
        if (isset($_SESSION['flash_message'])) {
            echo '<div class="alert alert-danger mt-3">' . $_SESSION['flash_message'] . '</div>';
            unset($_SESSION['flash_message']);
        }
        ?>

        <div class="text-center mt-3">
            <p>Already have an account? <a href="/src/views/users/signin.php" class="btn btn-link">Sign In</a></p>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); ?>
<?php include(__DIR__ . '/../../../templates/layout.php'); ?>
