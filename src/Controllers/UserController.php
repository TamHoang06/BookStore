<?php

namespace App\Controllers;

use App\Models\User;
use App\Controller;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class UserController extends Controller
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function index()
    {
        $this->render('users/index', []);
    }

    public function userList()
    {
        $users = $this->userModel->getAllUsers();
        $this->render('users/index', ['users' => $users]);
    }

    public function show($userId)
    {
        $user = $this->userModel->getUserById($userId);
        $this->render('users/user-form', ['user' => $user]);
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username     = $_POST['username'] ?? '';
            $password     = $_POST['password'] ?? '';
            $email        = $_POST['email'] ?? '';
            $firstname    = $_POST['firstname'] ?? '';
            $lastname     = $_POST['lastname'] ?? '';
            $password_check = $_POST['password_check'] ?? '';
            $role         = $_POST['role'] ?? 'user';

            if ($password !== $password_check) {
                $_SESSION['message'] = "Passwords do not match!";
                header('Location: /user/create');
                exit();
            }

            if ($this->userModel->createUser($username, $password, $email, $firstname, $lastname, $password_check, $role)) {
                $_SESSION['message'] = "User added successfully.";
                header('Location: /user/index');
                exit();
            } else {
                $_SESSION['message'] = "Database Error: " . $this->userModel->getMysqli()->error;
                header('Location: /user/create');
                exit();
            }
        } else {
            $this->render('users/user-form', []);
        }
    }

    public function update($userId)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username     = $_POST['username'];
            $password     = $_POST['password'];
            $email        = $_POST['email'];
            $firstname    = $_POST['firstname'];
            $lastname     = $_POST['lastname'];
            $password_check = $_POST['password_check'];
            $role         = $_POST['role'];

            if ($this->userModel->updateUser($userId, $username, $password, $email, $firstname, $lastname, $password_check, $role)) {
                header('Location: /user/index');
                exit();
            } else {
                echo "User update failed: " . $this->userModel->getMysqli()->error;
            }
        } else {
            $user = $this->userModel->getUserById($userId);
            $this->render('users/user-form', ['user' => $user]);
        }
    }

    public function delete($userId)
{
    if ($this->userModel->deleteUser($userId)) {
        $_SESSION['message'] = "User deleted successfully.";
    } else {
        $_SESSION['message'] = "Failed to delete user.";
    }
    header('Location: /user/index');
    exit();
}    

    public function signin()
    {
        $this->render('users/signin', []);
    }

    public function logout()
    {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'GET') {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION['currentUser'])) {
            unset($_SESSION['currentUser']);
        }
        session_unset();
        session_destroy();

        header("Location: /user/signin");
        exit();
        }
    }

    public function changePassword()
{
    session_start();
    $userId = $_SESSION['currentUser']['id'] ?? null;

    if (!$userId) {
        header('Location: /user/signin');
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $user = $this->userModel->getUserById($userId);

        if (!$user || $user['password_input'] !== $currentPassword) {
            $error = "Mật khẩu cũ không chính xác.";
        } elseif ($newPassword !== $confirmPassword) {
            $error = "Mật khẩu mới và xác nhận mật khẩu không khớp.";
        } else {
            if ($this->userModel->updatePassword($userId, $newPassword)) {
                $success = "Mật khẩu đã được thay đổi thành công.";
            } else {
                $error = "Có lỗi xảy ra khi cập nhật mật khẩu.";
            }
        }

        $this->render('users/change-password', [
            'error' => $error ?? null,
            'success' => $success ?? null,
        ]);
    } else {
        $this->render('users/change-password');
    }
}


    public function render($view, $data = [])
    {
        $viewPath = __DIR__ . '/../Views/' . $view . '.php';
        if (file_exists($viewPath)) {
            extract($data);
            include $viewPath;
        } else {
            die("Tệp view không tồn tại: $viewPath");
        }
    }


    public function forgotPassword()
{
    session_start();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'];
        $email = $_POST['email'];

        // Kiểm tra người dùng có tồn tại trong database hay không
        if ($this->isValidUser($username, $email)) {
            // Gửi email thông báo
            if ($this->sendForgotPasswordEmail($email, $username)) {
                $_SESSION['success_message'] = 'Mật khẩu đã được gửi đến email của bạn.';
                header('Location: /user/signin');
                exit();
            } else {
                $_SESSION['error_message'] = 'Không thể gửi email, vui lòng thử lại.';
                header('Location: /user/signin');
                exit();
            }
        } else {
            $_SESSION['error_message'] = 'Tên đăng nhập hoặc email không đúng.';
            header('Location: /user/signin');
            exit();
        }
    }
}

    private function isValidUser($username, $email)
    {
        return true;
    }

    private function sendForgotPasswordEmail($email, $username)
    {
        require 'vendor/autoload.php';

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'omngunge1@gmail.com';
            $mail->Password = 'tbtr orjy jmkv mgnc';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('omngunge1@gmail.com', 'Group 8 Books Store');
            $mail->addAddress($email, $username);

            $mail->isHTML(true);
            $mail->Subject = 'Khoi phuc mat khau - Group 8 Books Store';
            $mail->Body = "
                <h2>Chào $username,</h2>
                <p>Chúng tôi nhận được yêu cầu khôi phục mật khẩu cho tài khoản của bạn.</p>
                <p>Vui lòng liên hệ với chúng tôi để thiết lập lại mật khẩu.</p>
                <p>Cảm ơn bạn đã sử dụng dịch vụ của chúng tôi!</p>
            ";
            $mail->AltBody = "Chào $username, chúng tôi nhận được yêu cầu khôi phục mật khẩu cho tài khoản của bạn. Vui lòng liên hệ với chúng tôi.";

            $mail->send();
            return true;
        } catch (\Exception $e) {
            error_log("Không thể gửi email. Lỗi: {$mail->ErrorInfo}");
            return false;
        }
    }

}
?>
