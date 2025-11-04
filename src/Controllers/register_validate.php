<?php
session_start();

try {
    $host = '127.0.0.1';
    $dbname = 'bookstore';
    $username_db = 'root';
    $password_db = '';
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username_db, $password_db);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username']);
        $firstname = trim($_POST['firstname']);
        $lastname = trim($_POST['lastname']);
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);
        $password_check = trim($_POST['password_check']);

        if (empty($username) || empty($firstname) || empty($lastname) || empty($email) || empty($password) || empty($password_check)) {
            $_SESSION['flash_message'] = "Please fill in all fields.";
            header('Location: /src/views/users/register.php');
            exit();
        }

        if ($password !== $password_check) {
            $_SESSION['flash_message'] = "Passwords do not match!";
            header('Location: /src/views/users/register.php');
            exit();
        }

        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->execute([':username' => $username]);

        if ($stmt->rowCount() > 0) {
            $_SESSION['flash_message'] = "Username already exists!";
            header('Location: /src/views/users/register.php');
            exit();
        }

        $insert_stmt = $pdo->prepare(
            "INSERT INTO users (username, firstname, lastname, email, password_input, role) 
             VALUES (:username, :firstname, :lastname, :email, :password_input, 'user')"
        );

        $insert_stmt->execute([
            ':username' => $username,
            ':firstname' => $firstname,
            ':lastname' => $lastname,
            ':email' => $email,
            ':password_input' => $password 
        ]);

        $_SESSION['flash_message'] = "Registration successful! Please sign in to continue.";
        header('Location: /src/views/users/signin.php');
        exit();
    }
} catch (PDOException $e) {
    $_SESSION['flash_message'] = "Database Error: " . $e->getMessage();
    header('Location: /src/views/users/register.php');
    exit();
}
?>
