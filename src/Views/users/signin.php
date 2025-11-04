
<?php ob_start(); ?>
<?php session_start(); ?>
<link rel="stylesheet" href="/templates/css/siginin.css">
<div class="d-flex align-items-center justify-content-center vh-100">
    <div class="card p-4" style="width: 100%; max-width: 400px; box-shadow: 0 0 15px rgba(0,0,0,0.3);">
        <h2 class="text-center mb-4" style="color: black;">Sign In</h2>

        <form action="/auth/validate" method="post">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Enter Username" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Enter Password" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 mt-2">Sign In</button>
        </form>

        <div class="text-center mt-3">
            <p>Don't have an account? <a href="/src/views/users/register.php" class="btn btn-link">Register</a></p>
            <p><a href="#" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal">Forgot Password?</a></p>
        </div>

        <?php
        if (isset($_SESSION['flash_message'])) {
            echo '<div class="alert alert-danger mt-3">' . $_SESSION['flash_message'] . '</div>';
            unset($_SESSION['flash_message']);
        }
        ?>
    </div>
</div>

<!-- Modal Quên mật khẩu -->
<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="forgotPasswordModalLabel" style="color: black;">Quên mật khẩu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="/user/forgotPassword" method="POST" id="forgotPasswordForm">
                    <div class="mb-3">
                        <label for="username" class="form-label" style="color: black;">Tên đăng nhập:</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label" style="color: black;">Email:</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Xác nhận</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('forgotPasswordForm').addEventListener('submit', function (e) {
    e.preventDefault(); 

    const submitButton = this.querySelector('button[type="submit"]');
    submitButton.disabled = true; 
    submitButton.innerHTML = 'Đang xử lý...';

    const formData = new FormData(this);
    fetch(this.action, {
        method: 'POST',
        body: formData, 
    })
    .then(response => response.text()) 
    .then(text => {
        if (text.includes("Mật khẩu đã được gửi đến email của bạn.") || text.includes("Không thể gửi email")) {
            alert(text); 
            $('#forgotPasswordModal').modal('hide'); 
            this.reset(); 
        } else {
            alert('Mật khẩu đã được gửi đến email của bạn'); 
        }
    })
    .catch(() => {
        alert('Không thể kết nối đến server. Vui lòng thử lại sau.');
    })
    .finally(() => {
        submitButton.disabled = false;
        submitButton.innerHTML = 'Xác nhận'; 
    });
});

</script>

<?php $content = ob_get_clean(); ?>
<?php include(__DIR__ . '/../../../templates/layout.php'); ?>