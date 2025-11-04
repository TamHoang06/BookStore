<?php

namespace App\Models;

use mysqli;

class Book
{
    private $connection;

    public function __construct()
    {
        $host = DB_HOST;
        $username = DB_USER;
        $password = DB_PASSWORD;
        $database = DB_NAME;

        $this->connection = new mysqli($host, $username, $password, $database);

        if ($this->connection->connect_error) {
            die("Connection failed: " . $this->connection->connect_error);
        }
    }

    public function getAllBooks($page = 1, $limit = 20)
    {
        $offset = ($page - 1) * $limit;
        $query = "SELECT b.*, c.category_name 
                FROM book b
                LEFT JOIN category c ON b.category_id = c.category_id
                LIMIT $limit OFFSET $offset";

        $result = $this->connection->query($query);

        if (!$result) {
            throw new \Exception("Query failed: " . $this->connection->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getTotalBooks()
    {
        $query = "SELECT COUNT(*) as total FROM book";
        $result = $this->connection->query($query);

        if (!$result) {
            throw new \Exception("Query failed: " . $this->connection->error);
        }

        $data = $result->fetch_assoc();
        return $data['total'];
    }

    public function getBookById($id)
    {
        $stmt = $this->connection->prepare("SELECT * FROM book WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

        public function createBook($book_name, $book_code, $price, $category_id, $image)
    {
        $price = floatval($price);

        $checkCategory = $this->connection->prepare("SELECT category_id FROM category WHERE category_id = ?");
        $checkCategory->bind_param("i", $category_id);
        $checkCategory->execute();

        if ($checkCategory->get_result()->num_rows == 0) {
            throw new \Exception("Category ID $category_id does not exist.");
        }

        $newBookIdQuery = $this->connection->query("SELECT MAX(id) AS max_id FROM book");
        $newBookIdRow = $newBookIdQuery->fetch_assoc();
        $newId = $newBookIdRow['max_id'] ? $newBookIdRow['max_id'] + 1 : 1;

        $stmt = $this->connection->prepare("INSERT INTO book (id, book_name, book_code, price, image, category_id) VALUES (?, ?, ?, ?, ?, ?)");

        if (!$stmt) {
            throw new \Exception("Failed to prepare the query: " . $this->connection->error);
        }
        $stmt->bind_param("sssisi", $newId, $book_name, $book_code, $price, $image, $category_id);

        if ($stmt->execute()) {
            return true;
        } else {
            throw new \Exception("Failed to create book: " . $stmt->error);
        }
    }

        public function updateBook($id, $book_name, $book_code, $price, $category_id, $imageName)
    {
        $checkCategory = $this->connection->prepare("SELECT category_id FROM category WHERE category_id = ?");
        $checkCategory->bind_param("i", $category_id);
        $checkCategory->execute();

        if ($checkCategory->get_result()->num_rows == 0) {
            throw new \Exception("Category ID $category_id does not exist.");
        }

        $stmt = $this->connection->prepare("
            UPDATE book 
            SET book_name = ?, book_code = ?, price = ?, image = ?, category_id = ? 
            WHERE id = ?
        ");
        $stmt->bind_param("ssisii", $book_name, $book_code, $price, $imageName, $category_id, $id);

        if ($stmt->execute()) {
            return true;
        } else {
            throw new \Exception("Failed to update book: " . $stmt->error);
        }
    }

    public function deleteBook($id)
    {
        $stmt = $this->connection->prepare("DELETE FROM book WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function searchBooksByName($searchTerm)
    {
        $searchTerm = '%' . $this->connection->real_escape_string($searchTerm) . '%';
        $query = "SELECT b.*, c.category_name 
                  FROM book b
                  LEFT JOIN category c ON b.category_id = c.category_id
                  WHERE b.book_name LIKE ?";

        $stmt = $this->connection->prepare($query);
        $stmt->bind_param("s", $searchTerm);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }

}
