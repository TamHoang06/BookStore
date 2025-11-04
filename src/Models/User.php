<?php

namespace App\Models;

class User
{
    private $mysqli;

    public function __construct()
    {
        $host = DB_HOST;
        $username = DB_USER;
        $password = DB_PASSWORD;
        $database = DB_NAME;

        $this->mysqli = new \mysqli($host, $username, $password, $database);

        if ($this->mysqli->connect_error) {
            die("Connection failed: " . $this->mysqli->connect_error);
        }
    }

    public function getMysqli()
    {
        return $this->mysqli;
    }

    public function getAllUsers()
    {
        $result = $this->mysqli->query("SELECT * FROM users");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getUserById($userId)
    {
        $userId = $this->mysqli->real_escape_string($userId);
        $result = $this->mysqli->query("SELECT * FROM users WHERE id = $userId");
        return $result->fetch_assoc();
    }

    public function getUserByUsername($username)
    {
        $username = $this->mysqli->real_escape_string($username);
        $result = $this->mysqli->query("SELECT * FROM users WHERE username = '$username'");
        return $result->fetch_assoc();
    }

    public function createUser($username, $password, $email, $firstname, $lastname, $password_check, $role = 'user')
    {
        $username = $this->mysqli->real_escape_string($username);
        $password = $this->mysqli->real_escape_string($password);
        $email = $this->mysqli->real_escape_string($email);
        $firstname = $this->mysqli->real_escape_string($firstname);
        $lastname = $this->mysqli->real_escape_string($lastname);
        $password_check = $this->mysqli->real_escape_string($password_check);
        $role = $this->mysqli->real_escape_string($role);

        return $this->mysqli->query(
            "INSERT INTO users (username, password_input, password_check, email, firstname, lastname, role) 
             VALUES ('$username', '$password', '$password_check', '$email', '$firstname', '$lastname', '$role')"
        );
    }

    public function updateUser($userId, $username, $password, $email, $firstname, $lastname, $password_check, $role)
    {
        $userId = $this->mysqli->real_escape_string($userId);
        $username = $this->mysqli->real_escape_string($username);
        $password = $this->mysqli->real_escape_string($password);
        $email = $this->mysqli->real_escape_string($email);
        $firstname = $this->mysqli->real_escape_string($firstname);
        $lastname = $this->mysqli->real_escape_string($lastname);
        $password_check = $this->mysqli->real_escape_string($password_check);
        $role = $this->mysqli->real_escape_string($role);

        return $this->mysqli->query(
            "UPDATE users SET 
                username='$username',
                password_input='$password',
                password_check='$password_check',
                email='$email',
                firstname='$firstname',
                lastname='$lastname',
                role='$role' 
             WHERE id=$userId"
        );
    }

    public function deleteUser($userId)
{
    $userId = $this->mysqli->real_escape_string($userId);
    return $this->mysqli->query("DELETE FROM users WHERE id = $userId");
}

public function updatePassword($userId, $newPassword)
{
    $userId = $this->mysqli->real_escape_string($userId);
    $newPassword = $this->mysqli->real_escape_string($newPassword);

    return $this->mysqli->query(
        "UPDATE users SET password_input = '$newPassword' WHERE id = $userId"
    );
}


}
?>
