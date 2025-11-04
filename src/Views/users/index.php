<?php ob_start(); ?>

<h2 class="text-center mt-4 mb-4" style="color: white;">Quản lý người dùng</h2>

<!-- Include CSS -->
<link rel="stylesheet" href="/templates/css/user.css">

<!-- Search Form -->
<form class="search-form" action="/user/index.php" method="GET">
    <input type="text" name="search" class="search-input" placeholder="Search users..." style="width: calc(100% - 100px); padding: 10px; border: 1px solid #ccc; border-radius: 4px; color: black;">
    <button type="submit" class="search-btn" style="background-color: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer;">Search</button>
</form>

<a href="/user/create.php" class="add-user-button" style="display: inline-block; margin-top: 20px; background-color: #007bff; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none;">Thêm người dùng</a>

<?php
session_start();
require_once(__DIR__ . '/../../../vendor/autoload.php');
require_once(__DIR__ . '/../../../config/credentials.php');

$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';

if (isset($_SESSION['currentUser']['role']) && $_SESSION['currentUser']['role'] === 'admin') {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASSWORD);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        if (isset($_SESSION['flash_message'])) {
            echo '<div class="alert alert-info">' . $_SESSION['flash_message'] . '</div>';
            unset($_SESSION['flash_message']);
        }

        $sql = "SELECT id, username, firstname, lastname, email, password_input, role FROM users";
        if ($searchTerm) {
            $sql .= " WHERE username LIKE :search OR firstname LIKE :search OR lastname LIKE :search";
        }
        $stmt = $pdo->prepare($sql);

        if ($searchTerm) {
            $stmt->bindValue(':search', '%' . $searchTerm . '%');
        }

        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo '<div class="container" style="overflow-x:auto;">';
        echo '<table class="user-list-table">';
        echo '<thead>';
        echo '<tr>
                <th>Username</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Password</th>
                <th>Role</th>
                <th>Actions</th>
              </tr>';
        echo '</thead>';
        echo '<tbody>';

        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>{$user['username']}</td>";
            echo "<td>{$user['firstname']}</td>";
            echo "<td>{$user['lastname']}</td>";
            echo "<td>{$user['email']}</td>";
            echo "<td>{$user['password_input']}</td>";
            echo "<td>{$user['role']}</td>";
            echo "<td>
                    <a href='/user/update/{$user['id']}' title='Edit' class='action-icon'>
                        <i class='fas fa-edit'></i>
                    </a>
                    <a href='#' onclick=\"confirmDelete('{$user['username']}', '/user/delete/{$user['id']}')\" title='Delete' class='action-icon delete-icon'>
                        <i class='fas fa-trash'></i>
                    </a>
                  </td>";
            echo "</tr>";
        }

        echo '</tbody>';
        echo '</table>';
        echo '</div>';
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Database connection failed: " . $e->getMessage() . "</div>";
    }
} else {
    echo "<p style='color: black;'>Chỉ admin mới có thể xem danh sách người dùng.</p>";
}
?>

<!-- Load Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<!-- JavaScript Confirm Delete -->
<script>
    function confirmDelete(username, url) {
        if (confirm(`Are you sure you want to delete the user: ${username}?`)) {
            window.location.href = url;
        }
    }
</script>

<?php $content = ob_get_clean(); ?>
<?php include(__DIR__ . '/../../../templates/layout.php'); ?>
