<?php

use App\Controllers\AuthenticationController;
use App\Controllers\UserController;
use App\Controllers\BookController;
use App\Controllers\HomeController;
use App\Controllers\CategoryController;
use App\Router;

$router = new Router();

// Routes cho User
$router->addRoute('/\/user\/signin/', [new UserController(), 'signin']);
$router->addRoute('/\/user\/logout/', [new UserController(), 'logout']);
$router->addRoute('/\/user\/change-password/', [new UserController(), 'changePassword']);
$router->addRoute('/\/user\/index/', [new UserController(), 'userList']);
$router->addRoute('/\/user\/create/', [new UserController(), 'create']);
$router->addRoute('/\/user\/update\/(\d+)/', [new UserController(), 'update']);
$router->addRoute('/\/user\/delete\/(\d+)/', [new UserController(), 'delete']);
$router->addRoute('/\/user\/show\/(\d+)/', [new UserController(), 'show']);

// Routes cho Book
$router->addRoute('/\/book\/index/', [new BookController(), 'index']);
$router->addRoute('/\/book\/show\/(\d+)/', [new BookController(), 'show']);
$router->addRoute('/\/book\/create/', [new BookController(), 'create']);
$router->addRoute('/\/book\/update\/(\d+)/', [new BookController(), 'update']);
$router->addRoute('/\/book\/delete\/(\d+)/', [new BookController(), 'delete']);
$router->addRoute('/\/book\/cart/', [new BookController(), 'cart']);
$router->addRoute('/\/book\/favorite/', [new BookController(), 'favorite']);
$router->addRoute('/\/book\/cart\/remove\/(\d+)/', [new BookController(), 'removecart']);
$router->addRoute('/\/book\/cart\/add\/(\d+)/', [new BookController(), 'addbook']);
$router->addRoute('/\/book\/favorite\/add\/(\d+)/', [new BookController(), 'addfavorite']);
$router->addRoute('/\/book\/favorite\/remove\/(\d+)/', [new BookController(), 'removefavorite']);
$router->addRoute('/\/book\/checkout/', [new BookController(), 'checkout']);
$router->addRoute('/\/book\/payment/', [new BookController(), 'payment']);

// Routes cho Category
$router->addRoute('/\/category\/webtoon/', [new CategoryController(), 'getBooksInCategory1']);
$router->addRoute('/\/category\/novel/', [new CategoryController(), 'getBooksInCategory2']);

// Routes cho HomeController
$router->addRoute('/', [new HomeController(), 'index']);
$router->addRoute('/home\/index/', [new HomeController(), 'index']);
$router->addRoute('/\/book\/search/', [new HomeController(), 'search']);

// Default route
$router->addRoute('/\//', [new BookController(), 'index']);

// Routes cho AuthenticationController
$router->addRoute('/\/auth\/validate/', [new AuthenticationController(), 'authenticate']);
?>
