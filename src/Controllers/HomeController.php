<?php

namespace App\Controllers;

use App\Models\Book;
use App\Controller;

class HomeController extends Controller
{
    private $bookModel;

    public function __construct()
    {
        $this->bookModel = new Book();
    }

    public function index()
    {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 20;
        try {
            $books = $this->bookModel->getAllBooks($page, $limit);

            $totalBooks = $this->bookModel->getTotalBooks();
            $totalPages = ceil($totalBooks / $limit);
        } catch (\Exception $e) {
            echo "Lỗi: " . $e->getMessage();
            exit;
        }

        $this->render('home/index', [
            'books' => $books,
            'currentPage' => $page,
            'totalPages' => $totalPages,
        ]);
    }

    public function search()
    {
        $searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';
        $books = [];

        if (!empty($searchTerm)) {
            $books = $this->bookModel->searchBooksByName($searchTerm);
        }

        $this->render('home/index', ['books' => $books, 'searchTerm' => $searchTerm]);
    }
}
