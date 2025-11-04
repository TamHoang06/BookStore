<?php

namespace App\Controllers;

use App\Models\Category;
use App\Controller;

class CategoryController extends Controller
{
    private $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new Category();
    }

    public function getBooksInCategory1()
    {
        $books = $this->categoryModel->getBooksByCategory(1);
        $this->render('category/webtoon', ['books' => $books]);
    }

    public function getBooksInCategory2()
    {
        $books = $this->categoryModel->getBooksByCategory(2);
        $this->render('category/novel', ['books' => $books]);
    }
}
?>
