<?php

namespace App\Controllers;

use App\Models\User;

class AuthenticationController
{
    public function authenticate()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $password = $_POST['password'];

            if (empty($username) || empty($password)) {
                $_SESSION['flash_message'] = "Username and password are required.";
                header("Location: /user/signin");
                exit();
            }

            $userModel = new User();
            $user = $userModel->getUserByUsername($username);

            if ($user && $password === $user['password_input']) {
                $_SESSION['currentUser'] = [
                    'id'       => $user['id'],
                    'username' => $user['username'],
                    'role'     => $user['role']  
                ];

                header("Location: /home/index");
                exit();

            } else {
                $_SESSION['flash_message'] = "Invalid username or password.";
                header("Location: /user/signin");
                exit();
            }
        }
    }
}
